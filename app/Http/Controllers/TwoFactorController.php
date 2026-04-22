<?php

namespace App\Http\Controllers;

use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use PragmaRX\Google2FAQRCode\Google2FA;

class TwoFactorController extends Controller
{
    private Google2FA $google2fa;

    public function __construct()
    {
        $this->google2fa = new Google2FA();
    }

    public function setup()
    {
        $user   = auth()->user();
        $secret = $user->two_factor_secret ?? $this->google2fa->generateSecretKey();

        if (!$user->two_factor_secret) {
            $user->update(['two_factor_secret' => $secret]);
        }

        $qrCode = $this->google2fa->getQRCodeInline(
            config('app.name'),
            $user->email,
            $secret
        );

        return view('2fa.setup', compact('secret', 'qrCode'));
    }

    public function enable(Request $request)
    {
        $request->validate(['code' => 'required|string|size:6']);

        $user  = auth()->user();
        $valid = $this->google2fa->verifyKey($user->two_factor_secret, $request->code);

        if (!$valid) {
            return back()->withErrors(['code' => 'Invalid verification code.']);
        }

        $recoveryCodes = collect(range(1, 8))->map(fn() => strtoupper(substr(md5(random_bytes(16)), 0, 10)));

        $user->update([
            'two_factor_enabled'       => true,
            'two_factor_recovery_codes'=> $recoveryCodes->join(','),
        ]);

        ActivityLogger::auth('2fa_enabled', '2FA was enabled for the account');

        return redirect()->route('profile.edit')->with('success', '2FA enabled. Save your recovery codes: ' . $recoveryCodes->join(', '));
    }

    public function disable(Request $request)
    {
        $request->validate(['password' => 'required|current_password']);

        auth()->user()->update([
            'two_factor_enabled'        => false,
            'two_factor_secret'         => null,
            'two_factor_recovery_codes' => null,
        ]);

        ActivityLogger::auth('2fa_disabled', '2FA was disabled for the account');

        return back()->with('success', '2FA has been disabled.');
    }

    public function challenge()
    {
        if (!session()->has('2fa_user_id')) {
            return redirect()->route('login');
        }
        return view('2fa.challenge');
    }

    public function verify(Request $request)
    {
        $request->validate(['code' => 'required|string']);

        $userId = session('2fa_user_id');
        $user   = \App\Models\User::findOrFail($userId);

        $code  = preg_replace('/\s+/', '', $request->code);
        $valid = false;

        // Check TOTP
        if (strlen($code) === 6 && ctype_digit($code)) {
            $valid = $this->google2fa->verifyKey($user->two_factor_secret, $code);
        }

        // Check recovery code
        if (!$valid) {
            $codes = explode(',', $user->two_factor_recovery_codes ?? '');
            if (in_array(strtoupper($code), $codes)) {
                $newCodes = array_filter($codes, fn($c) => strtoupper($c) !== strtoupper($code));
                $user->update(['two_factor_recovery_codes' => implode(',', $newCodes)]);
                $valid = true;
            }
        }

        if (!$valid) {
            return back()->withErrors(['code' => 'Invalid code. Try again.']);
        }

        auth()->loginUsingId($userId);
        session()->forget('2fa_user_id');

        return redirect()->intended(route('dashboard'));
    }
}
