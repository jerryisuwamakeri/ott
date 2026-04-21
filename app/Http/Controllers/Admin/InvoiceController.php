<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\StoreSubscription;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function index()
    {
        $invoices = Invoice::with(['subscription.store', 'subscription.user'])
            ->orderByDesc('created_at')
            ->paginate(20);

        return view('admin.invoices.index', compact('invoices'));
    }

    public function show(Invoice $invoice)
    {
        $invoice->load(['subscription.store.user', 'subscription.user']);
        return view('admin.invoices.show', compact('invoice'));
    }

    public function generateForSubscription(StoreSubscription $subscription)
    {
        $existing = Invoice::where('subscription_id', $subscription->id)->first();
        if ($existing) {
            return redirect()->route('admin.invoices.show', $existing);
        }

        $invoice = Invoice::create([
            'subscription_id' => $subscription->id,
            'invoice_number'  => Invoice::generateNumber(),
            'amount'          => $subscription->amount,
            'currency'        => 'USD',
            'status'          => 'paid',
            'line_items'      => [
                [
                    'description' => ucfirst($subscription->type) . ' Subscription — ' . ($subscription->store->name ?? 'Unknown Store'),
                    'amount'      => $subscription->amount,
                    'currency'    => 'USD',
                ]
            ],
        ]);

        return redirect()->route('admin.invoices.show', $invoice)->with('success', 'Invoice generated.');
    }
}
