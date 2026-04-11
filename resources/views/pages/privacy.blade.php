@extends('layouts.app')

@section('title', 'Privacy Policy — OTT Order Through Trenz')
@section('meta_description', 'OTT Privacy Policy — how we collect, use, and protect your personal information.')

@section('content')

<section class="bg-white pt-16 pb-12 border-b border-gray-100">
    <div class="max-w-3xl mx-auto px-6">
        <p class="section-label">Legal</p>
        <h1 class="text-4xl font-bold text-gray-900 mb-3">Privacy Policy</h1>
        <p class="text-sm text-gray-400">Last updated: {{ date('F j, Y') }}</p>
    </div>
</section>

<section class="py-16 bg-white">
    <div class="max-w-3xl mx-auto px-6">
        <div class="space-y-10 text-gray-600 leading-relaxed text-sm">

            <div>
                <h2 class="text-lg font-semibold text-gray-900 mb-3">1. Introduction</h2>
                <p>OTT (Order Through Trenz) ("we", "our", "us") is committed to protecting your privacy. This Privacy Policy explains how we collect, use, disclose, and safeguard your information when you use our Platform.</p>
                <p class="mt-3">By using OTT, you consent to the data practices described in this policy.</p>
            </div>

            <div>
                <h2 class="text-lg font-semibold text-gray-900 mb-3">2. Information We Collect</h2>
                <h3 class="font-medium text-gray-800 mb-2">Information you provide directly:</h3>
                <ul class="list-disc pl-5 space-y-1 mb-4">
                    <li>Name and email address (registration)</li>
                    <li>Store name, description, and product details (sellers)</li>
                    <li>Chat messages exchanged with Admin</li>
                    <li>Bitcoin transaction hashes submitted as payment proof</li>
                    <li>FCM device tokens (for push notifications, if you opt in)</li>
                </ul>
                <h3 class="font-medium text-gray-800 mb-2">Information collected automatically:</h3>
                <ul class="list-disc pl-5 space-y-1">
                    <li>IP address and browser type</li>
                    <li>Pages visited and time spent on the Platform</li>
                    <li>Last seen timestamps</li>
                </ul>
            </div>

            <div>
                <h2 class="text-lg font-semibold text-gray-900 mb-3">3. How We Use Your Information</h2>
                <ul class="list-disc pl-5 space-y-1">
                    <li>To create and manage your account</li>
                    <li>To facilitate order coordination between buyers, Admin, and sellers</li>
                    <li>To process and verify Bitcoin payments</li>
                    <li>To send push notifications and order updates</li>
                    <li>To manage store subscriptions and verification badges</li>
                    <li>To improve the Platform and detect fraudulent activity</li>
                    <li>To comply with legal obligations</li>
                </ul>
            </div>

            <div>
                <h2 class="text-lg font-semibold text-gray-900 mb-3">4. Chat Messages and Order Data</h2>
                <p>All chat messages on OTT are stored on our servers and visible to Admin. This is necessary because Admin acts as the intermediary for all transactions. By using the chat system you acknowledge that your messages may be reviewed by Admin for order fulfillment and dispute resolution purposes.</p>
            </div>

            <div>
                <h2 class="text-lg font-semibold text-gray-900 mb-3">5. Bitcoin Transaction Information</h2>
                <p>Bitcoin transactions are recorded on a public blockchain. When you submit a transaction hash, we store it in our records to verify payment. We do not store your private keys or Bitcoin wallet credentials — only the public transaction hash you provide.</p>
            </div>

            <div>
                <h2 class="text-lg font-semibold text-gray-900 mb-3">6. Push Notifications</h2>
                <p>If you opt in to push notifications, we store your device's FCM token to send you order updates and messages. You can revoke notification permissions at any time through your browser or device settings. Revoking permissions does not delete your account or order history.</p>
            </div>

            <div>
                <h2 class="text-lg font-semibold text-gray-900 mb-3">7. Data Sharing</h2>
                <p>We do not sell your personal information. We may share information in the following limited circumstances:</p>
                <ul class="list-disc pl-5 mt-2 space-y-1">
                    <li><strong class="text-gray-900">Between buyers and sellers via Admin:</strong> Necessary order details (not contact info) are shared to fulfill orders</li>
                    <li><strong class="text-gray-900">Legal compliance:</strong> We may disclose information if required by law or to protect the rights and safety of OTT and its users</li>
                    <li><strong class="text-gray-900">Push notification services:</strong> FCM tokens are sent to Firebase/Google to deliver notifications</li>
                </ul>
            </div>

            <div>
                <h2 class="text-lg font-semibold text-gray-900 mb-3">8. Data Retention</h2>
                <p>We retain your account data for as long as your account is active. Order and chat records are retained indefinitely for dispute resolution purposes. You may request deletion of your account by contacting us, subject to legal retention requirements.</p>
            </div>

            <div>
                <h2 class="text-lg font-semibold text-gray-900 mb-3">9. Security</h2>
                <p>We implement industry-standard security measures including encrypted connections (HTTPS), hashed passwords, and access controls. However, no method of transmission over the internet is 100% secure. You use the Platform at your own risk.</p>
            </div>

            <div>
                <h2 class="text-lg font-semibold text-gray-900 mb-3">10. Your Rights</h2>
                <p>Depending on your jurisdiction, you may have rights to:</p>
                <ul class="list-disc pl-5 mt-2 space-y-1">
                    <li>Access the personal data we hold about you</li>
                    <li>Correct inaccurate data</li>
                    <li>Request deletion of your data</li>
                    <li>Object to certain processing of your data</li>
                </ul>
                <p class="mt-3">To exercise these rights, contact us through the <a href="{{ route('page.contact') }}" class="text-orange-500 hover:text-orange-600">Contact page</a>.</p>
            </div>

            <div>
                <h2 class="text-lg font-semibold text-gray-900 mb-3">11. Cookies</h2>
                <p>OTT uses session cookies for authentication and CSRF protection. These are essential for the Platform to function and cannot be disabled while using the service.</p>
            </div>

            <div>
                <h2 class="text-lg font-semibold text-gray-900 mb-3">12. Children's Privacy</h2>
                <p>OTT is not intended for users under the age of 18. We do not knowingly collect personal information from minors. If you believe a minor has registered, contact us and we will delete the account.</p>
            </div>

            <div>
                <h2 class="text-lg font-semibold text-gray-900 mb-3">13. Changes to This Policy</h2>
                <p>We may update this Privacy Policy from time to time. Changes will be posted on this page with an updated date. Your continued use of the Platform constitutes acceptance of the revised policy.</p>
            </div>

            <div>
                <h2 class="text-lg font-semibold text-gray-900 mb-3">14. Contact</h2>
                <p>For privacy-related questions or requests, use our <a href="{{ route('page.contact') }}" class="text-orange-500 hover:text-orange-600">Contact page</a>.</p>
            </div>
        </div>
    </div>
</section>

@endsection
