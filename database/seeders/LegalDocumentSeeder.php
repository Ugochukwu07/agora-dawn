<?php

namespace Database\Seeders;

use App\Models\LegalDocument;
use Illuminate\Database\Seeder;

class LegalDocumentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        LegalDocument::firstOrCreate(
            ['slug' => LegalDocument::SLUG_PRIVACY_POLICY],
            [
                'title' => 'Privacy Policy',
                'body' => <<<'TEXT'
                    Hydrogen Tech Store ("we", "us", "our") respects your privacy. This policy explains what information we collect, how we use it, and the choices you have.

                    Information we collect

                    When you create an account, check out as a guest, or contact support, we collect information such as your name, email address, phone number, shipping address, and order history. We also collect basic technical information (like IP address and browser type) to keep the store secure and working correctly.

                    How we use your information

                    We use your information to process orders, communicate about purchases and shipments, provide customer support, and improve our products and services. We will only send you marketing or product-update emails if you have agreed to receive them.

                    Sharing your information

                    We share information with payment processors and shipping carriers only as needed to complete your order. We do not sell your personal information to third parties.

                    Data retention and security

                    We retain account and order information for as long as your account is active or as needed to comply with legal obligations. We use reasonable technical and organizational measures to protect your data.

                    Your rights

                    You may request access to, correction of, or deletion of your personal information at any time by contacting our support team.

                    Changes to this policy

                    We may update this policy from time to time. When we make material changes, customers who have consented to be contacted will be notified by email.
                    TEXT,
            ],
        );

        LegalDocument::firstOrCreate(
            ['slug' => LegalDocument::SLUG_TERMS_CONDITIONS],
            [
                'title' => 'Terms & Conditions',
                'body' => <<<'TEXT'
                    These Terms & Conditions govern your use of Hydrogen Tech Store and any purchases made through it. By creating an account or placing an order, you agree to these terms.

                    Orders and pricing

                    All orders are subject to product availability. Prices are shown in the store's listed currency and may change without notice, but the price charged will always be the price displayed at the time your order is placed.

                    Payment

                    Payment is processed securely through our supported payment gateways at the time of checkout. Orders are only confirmed once payment has been successfully verified.

                    Shipping and delivery

                    Estimated delivery times are provided for guidance only. Hydrogen Tech Store is not responsible for delays caused by shipping carriers or events outside our control.

                    Returns and cancellations

                    If you receive a damaged, defective, or incorrect item, please contact support so we can arrange a replacement, repair, or refund in line with applicable consumer protection law.

                    Account responsibilities

                    You are responsible for maintaining the confidentiality of your account credentials and for all activity that occurs under your account.

                    Limitation of liability

                    To the extent permitted by law, Hydrogen Tech Store is not liable for indirect or consequential losses arising from use of the store or its products.

                    Changes to these terms

                    We may update these Terms & Conditions periodically. Continued use of the store after changes take effect constitutes acceptance of the revised terms.
                    TEXT,
            ],
        );

        LegalDocument::firstOrCreate(
            ['slug' => LegalDocument::SLUG_ABOUT_HYDROGEN],
            [
                'title' => 'About Hydrogen',
                'body' => <<<'TEXT'
                    Hydrogen Tech Store is an online destination for technology products, built around clarity, reliability, and straightforward service.

                    We started Hydrogen with a simple goal: make it easy to find and buy quality tech, backed by honest product information and support that actually helps.

                    What we offer

                    From everyday accessories to essential hardware, we curate our catalogue to focus on products we'd genuinely recommend, with accurate stock levels and transparent pricing.

                    Our commitment

                    We aim to process orders quickly, communicate clearly at every step, and stand behind what we sell. If something goes wrong, our support team is here to make it right.

                    Get in touch

                    Have a question about a product or an order? Reach out through your account dashboard or the contact details in your order confirmation email.
                    TEXT,
            ],
        );
    }
}
