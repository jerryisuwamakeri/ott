<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PasswordUpdateTest extends TestCase
{
    use RefreshDatabase;

    public function test_password_can_be_updated(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->from('/profile')->put('/password', [
            'current_password'      => 'Password1!',
            'password'              => 'NewPassword2@',
            'password_confirmation' => 'NewPassword2@',
        ])->assertSessionHasNoErrors()->assertRedirect('/profile');

        $this->assertTrue(Hash::check('NewPassword2@', $user->refresh()->password));
    }

    public function test_correct_password_must_be_provided_to_update_password(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->from('/profile')->put('/password', [
            'current_password'      => 'WrongPassword!',
            'password'              => 'NewPassword2@',
            'password_confirmation' => 'NewPassword2@',
        ])->assertSessionHasErrorsIn('updatePassword', 'current_password')->assertRedirect('/profile');
    }
}
