@extends('layouts.app')

@section('title', 'Terms of Service — OTT Order Through Trenz')
@section('meta_description', 'Read the Terms of Service for OTT (Order Through Trenz). Understand your rights and responsibilities as a buyer or seller on our platform.')

@section('content')

<section class="bg-white pt-16 pb-12 border-b border-gray-100">
    <div class="max-w-3xl mx-auto px-6">
        <p class="section-label">Legal</p>
        <h1 class="text-4xl font-bold text-gray-900 mb-3">Terms of Service</h1>
        <p class="text-sm text-gray-400">Last updated: {{ date('F j, Y') }}</p>
    </div>
</section>

<section class="py-16 bg-white">
    <div class="max-w-3xl mx-auto px-6 prose prose-gray prose-sm max-w-none">

        <div class="space-y-10 text-gray-600 leading-relaxed">

            <div>
                <h2 class="text-lg font-semibold text-gray-900 mb-3">1. Acceptance of Terms</h2>
                <p>By accessing or using OTT (Order Through Trenz) — accessible at this website (the "Platform") — you agree to be bound by these Terms of Service. If you do not agree, do not use the Platform.</p>
                <p class="mt-3">These terms apply to all users including buyers, sellers, and visitors.</p>
            </div>

            <div>
                <h2 class="text-lg font-semibold text-gray-900 mb-3">2. Description of Service</h2>
                <p>OTT is a personal marketplace platform where:</p>
                <ul class="list-disc pl-5 mt-2 space-y-1">
                    <li>Buyers browse products listed by verified sellers</li>
                    <li>Buyers communicate with the OTT Administrator ("Admin") to place orders</li>
                    <li>Admin coordinates with sellers on the buyer's behalf</li>
                    <li>Payment is made in Bitcoin to the Admin's wallet</li>
                    <li>Admin releases seller payment after delivery is confirmed, minus a platform fee</li>
                </ul>
                <p class="mt-3">OTT is not a traditional marketplace. The Admin acts as a human intermediary for all transactions.</p>
            </div>

            <div>
                <h2 class="text-lg font-semibold text-gray-900 mb-3">3. Accounts and Registration</h2>
                <p>To use the Platform you must create an account. You agree to:</p>
                <ul class="list-disc pl-5 mt-2 space-y-1">
                    <li>Provide accurate, current, and complete information</li>
                    <li>Maintain the security of your password</li>
                    <li>Not share your account with any third party</li>
                    <li>Notify us immediately of any unauthorized use of your account</li>
                </ul>
                <p class="mt-3">We reserve the right to suspend or terminate accounts that violate these Terms.</p>
            </div>

            <div>
                <h2 class="text-lg font-semibold text-gray-900 mb-3">4. Seller Subscriptions</h2>
                <p>To maintain an active store on OTT, sellers must maintain a valid subscription at the published monthly rate (${{ config('justinex.store_monthly_fee', 15) }}/month at the time of writing). Subscriptions are paid in Bitcoin. A store subscription does not guarantee any specific sales volume or Admin facilitation timeline.</p>
                <p class="mt-3">Subscriptions are non-refundable once confirmed by Admin, except in cases where the Platform is unable to fulfill its obligations.</p>
            </div>

            <div>
                <h2 class="text-lg font-semibold text-gray-900 mb-3">5. Platform Fee</h2>
                <p>OTT charges a platform fee of <strong class="text-gray-900">{{ config('justinex.platform_fee_percent', 10) }}%</strong> on every completed transaction. This fee is deducted from the seller payout. Buyers are not charged a platform fee on top of the agreed product price.</p>
            </div>

            <div>
                <h2 class="text-lg font-semibold text-gray-900 mb-3">6. Bitcoin Payments</h2>
                <p>All payments on OTT are made exclusively in Bitcoin (BTC). By using the Platform you acknowledge:</p>
                <ul class="list-disc pl-5 mt-2 space-y-1">
                    <li>Bitcoin transactions are irreversible once confirmed on the blockchain</li>
                    <li>OTT is not responsible for funds sent to incorrect wallet addresses by the user</li>
                    <li>Bitcoin exchange rates fluctuate; OTT prices are denominated in USD and converted to BTC at time of payment</li>
                    <li>Network transaction fees are the responsibility of the sender</li>
                </ul>
            </div>

            <div>
                <h2 class="text-lg font-semibold text-gray-900 mb-3">7. Prohibited Conduct</h2>
                <p>You agree not to:</p>
                <ul class="list-disc pl-5 mt-2 space-y-1">
                    <li>List illegal, counterfeit, or prohibited goods or services</li>
                    <li>Provide false transaction hashes or payment proofs</li>
                    <li>Attempt to circumvent the Admin intermediary to deal directly</li>
                    <li>Harass, threaten, or abuse other users or Admin</li>
                    <li>Use the Platform for money laundering or illegal financial activity</li>
                    <li>Attempt to access the Platform through automated means without permission</li>
                </ul>
            </div>

            <div>
                <h2 class="text-lg font-semibold text-gray-900 mb-3">8. Verification Badges</h2>
                <p>Verified badges are granted at the discretion of the Admin and do not constitute a guarantee of product quality or seller reliability. Badges may be revoked at any time if a seller violates these Terms.</p>
            </div>

            <div>
                <h2 class="text-lg font-semibold text-gray-900 mb-3">9. Disputes and Refunds</h2>
                <p>All disputes must be raised through the order chat with Admin. OTT will make reasonable efforts to mediate between buyers and sellers. Refunds are issued in Bitcoin at the discretion of Admin based on the circumstances of each case.</p>
                <p class="mt-3">OTT does not guarantee refunds in cases where the buyer's claim cannot be substantiated.</p>
            </div>

            <div>
                <h2 class="text-lg font-semibold text-gray-900 mb-3">10. Limitation of Liability</h2>
                <p>To the fullest extent permitted by applicable law, OTT and its operators shall not be liable for any indirect, incidental, special, or consequential damages arising from your use of the Platform, including but not limited to loss of Bitcoin, loss of profits, or loss of data.</p>
            </div>

            <div>
                <h2 class="text-lg font-semibold text-gray-900 mb-3">11. Modifications</h2>
                <p>We reserve the right to modify these Terms at any time. Changes will be posted on this page with an updated date. Continued use of the Platform after changes constitutes acceptance of the revised Terms.</p>
            </div>

            <div>
                <h2 class="text-lg font-semibold text-gray-900 mb-3">12. Contact</h2>
                <p>For questions about these Terms, contact us via the <a href="{{ route('page.contact') }}" class="text-orange-500 hover:text-orange-600">Contact page</a>.</p>
            </div>
        </div>

    </div>
</section>

@endsection
