<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\FreelancerInvoiceRecord;
use App\Models\FreelancerInvoiceParty;
use App\Models\FreelancerInvoiceCash;
use App\Models\FreelancerInvoiceCrew;
use App\Models\FreelancerInvoiceSupply;
use App\Models\FreelancerInvoiceDiary;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $owner = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Yarrowgate Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+100000650',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@freelancer-invoice.test'],
            [
                'name' => 'Mateo Cunha Yarrowgate',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+1000006501',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@freelancer-invoice.test'],
            [
                'name' => 'Sofia Duarte Yarrowgate',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+1000006502',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Yarrowgate',
            'legal_name' => 'Yarrowgate Freelancer Invoice',
            'tagline' => 'Freelancer Invoice in Austin',
            'brand_color' => '#14532d',
            'logo_path' => 'brand/logo.svg',
            'country' => 'United States',
            'city' => 'Austin',
            'currency' => 'USD',
            'address' => '750 Congress Avenue, Austin, United States',
            'timezone' => 'America/Chicago',
            'locale' => 'en_US',
            'company_phone' => '+100000650',
            'company_email' => 'hello@freelancer-invoice.test',
            'whatsapp' => '100000650',
            'service_area' => 'Austin, United States',
            'tax_name' => 'Sales tax',
            'tax_rate' => '8.25',
            'invoice_prefix' => 'YARR-0650',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                FreelancerInvoiceRecord::query()->updateOrCreate(
            ['invoice_no' => 'Freelancer Invoice record 1 · Mateo Cunha Yarrowgate · Yarrowgate'],
            [
                'invoice_no' => 'Freelancer Invoice record 1 · Mateo Cunha Yarrowgate · Yarrowgate',
                'bill_to' => 'Austin Bill to 1',
                'tax_amount' => 2790.00,
                'opened_on' => '2026-12-03',
                'priority_band' => 'low',
                'sequence_no' => 22
            ]
        );
        FreelancerInvoiceRecord::query()->updateOrCreate(
            ['invoice_no' => 'Freelancer Invoice record 2 · Sofia Duarte Yarrowgate · Yarrowgate'],
            [
                'invoice_no' => 'Freelancer Invoice record 2 · Sofia Duarte Yarrowgate · Yarrowgate',
                'bill_to' => 'Austin Bill to 2',
                'tax_amount' => 2814.00,
                'opened_on' => '2026-12-04',
                'priority_band' => 'normal',
                'sequence_no' => 27
            ]
        );
        FreelancerInvoiceRecord::query()->updateOrCreate(
            ['invoice_no' => 'Freelancer Invoice record 3 · Camila Cunha Yarrowgate · Yarrowgate'],
            [
                'invoice_no' => 'Freelancer Invoice record 3 · Camila Cunha Yarrowgate · Yarrowgate',
                'bill_to' => 'Austin Bill to 3',
                'tax_amount' => 2838.00,
                'opened_on' => '2026-12-05',
                'priority_band' => 'high',
                'sequence_no' => 32
            ]
        );
        FreelancerInvoiceRecord::query()->updateOrCreate(
            ['invoice_no' => 'Freelancer Invoice record 4 · Andre Duarte Yarrowgate · Yarrowgate'],
            [
                'invoice_no' => 'Freelancer Invoice record 4 · Andre Duarte Yarrowgate · Yarrowgate',
                'bill_to' => 'Austin Bill to 4',
                'tax_amount' => 2862.00,
                'opened_on' => '2026-12-06',
                'priority_band' => 'urgent',
                'sequence_no' => 37
            ]
        );
        FreelancerInvoiceParty::query()->updateOrCreate(
            ['account_name' => 'Freelancer Invoice party 1 · Lucia Cunha Yarrowgate · Yarrowgate'],
            [
                'account_name' => 'Freelancer Invoice party 1 · Lucia Cunha Yarrowgate · Yarrowgate',
                'contact_name' => 'Lucia Cunha Yarrowgate',
                'owner_name' => 'Lucia Cunha Yarrowgate',
                'opened_on' => '2026-12-03',
                'handler_name' => 'Lucia Cunha Yarrowgate',
                'sequence_no' => 22
            ]
        );
        FreelancerInvoiceParty::query()->updateOrCreate(
            ['account_name' => 'Freelancer Invoice party 2 · Diego Duarte Yarrowgate · Yarrowgate'],
            [
                'account_name' => 'Freelancer Invoice party 2 · Diego Duarte Yarrowgate · Yarrowgate',
                'contact_name' => 'Diego Duarte Yarrowgate',
                'owner_name' => 'Diego Duarte Yarrowgate',
                'opened_on' => '2026-12-04',
                'handler_name' => 'Diego Duarte Yarrowgate',
                'sequence_no' => 27
            ]
        );
        FreelancerInvoiceParty::query()->updateOrCreate(
            ['account_name' => 'Freelancer Invoice party 3 · Valentina Cunha Yarrowgate · Yarrowgate'],
            [
                'account_name' => 'Freelancer Invoice party 3 · Valentina Cunha Yarrowgate · Yarrowgate',
                'contact_name' => 'Valentina Cunha Yarrowgate',
                'owner_name' => 'Valentina Cunha Yarrowgate',
                'opened_on' => '2026-12-05',
                'handler_name' => 'Valentina Cunha Yarrowgate',
                'sequence_no' => 32
            ]
        );
        FreelancerInvoiceParty::query()->updateOrCreate(
            ['account_name' => 'Freelancer Invoice party 4 · Noah Duarte Yarrowgate · Yarrowgate'],
            [
                'account_name' => 'Freelancer Invoice party 4 · Noah Duarte Yarrowgate · Yarrowgate',
                'contact_name' => 'Noah Duarte Yarrowgate',
                'owner_name' => 'Noah Duarte Yarrowgate',
                'opened_on' => '2026-12-06',
                'handler_name' => 'Noah Duarte Yarrowgate',
                'sequence_no' => 37
            ]
        );
        FreelancerInvoiceCash::query()->updateOrCreate(
            ['payer_name' => 'Freelancer Invoice cash 1 · Isabella Cunha Yarrowgate · Yarrowgate'],
            [
                'payer_name' => 'Freelancer Invoice cash 1 · Isabella Cunha Yarrowgate · Yarrowgate',
                'issued_on' => '2026-12-03',
                'net_amount' => 2812.00,
                'paid_amount' => 2812.00,
                'reference_code' => 'Austin Reference 1',
                'approved_flag' => true
            ]
        );
        FreelancerInvoiceCash::query()->updateOrCreate(
            ['payer_name' => 'Freelancer Invoice cash 2 · Leo Duarte Yarrowgate · Yarrowgate'],
            [
                'payer_name' => 'Freelancer Invoice cash 2 · Leo Duarte Yarrowgate · Yarrowgate',
                'issued_on' => '2026-12-04',
                'net_amount' => 2836.00,
                'paid_amount' => 2836.00,
                'reference_code' => 'Austin Reference 2',
                'approved_flag' => false
            ]
        );
        FreelancerInvoiceCash::query()->updateOrCreate(
            ['payer_name' => 'Freelancer Invoice cash 3 · Maya Cunha Yarrowgate · Yarrowgate'],
            [
                'payer_name' => 'Freelancer Invoice cash 3 · Maya Cunha Yarrowgate · Yarrowgate',
                'issued_on' => '2026-12-05',
                'net_amount' => 2860.00,
                'paid_amount' => 2860.00,
                'reference_code' => 'Austin Reference 3',
                'approved_flag' => true
            ]
        );
        FreelancerInvoiceCash::query()->updateOrCreate(
            ['payer_name' => 'Freelancer Invoice cash 4 · Owen Duarte Yarrowgate · Yarrowgate'],
            [
                'payer_name' => 'Freelancer Invoice cash 4 · Owen Duarte Yarrowgate · Yarrowgate',
                'issued_on' => '2026-12-06',
                'net_amount' => 2884.00,
                'paid_amount' => 2884.00,
                'reference_code' => 'Austin Reference 4',
                'approved_flag' => false
            ]
        );
        FreelancerInvoiceCrew::query()->updateOrCreate(
            ['role_title' => 'Freelancer Invoice crew 1 · Mateo Cunha Yarrowgate · Yarrowgate'],
            [
                'role_title' => 'Freelancer Invoice crew 1 · Mateo Cunha Yarrowgate · Yarrowgate',
                'shift_name' => 'open',
                'hired_on' => '2026-12-03',
                'hours_week' => 22,
                'badge_code' => 'Austin Badge 1',
                'crew_note' => 'Freelancer Invoice crew 1 · Mateo Cunha Yarrowgate · Yarrowgate is a professional services row for Yarrowgate in Austin, United States. The amount on this row is 2823.00 USD. It belongs on the Crew · Austin book and is not reused by another application.'
            ]
        );
        FreelancerInvoiceCrew::query()->updateOrCreate(
            ['role_title' => 'Freelancer Invoice crew 2 · Sofia Duarte Yarrowgate · Yarrowgate'],
            [
                'role_title' => 'Freelancer Invoice crew 2 · Sofia Duarte Yarrowgate · Yarrowgate',
                'shift_name' => 'mid',
                'hired_on' => '2026-12-04',
                'hours_week' => 27,
                'badge_code' => 'Austin Badge 2',
                'crew_note' => 'Freelancer Invoice crew 2 · Sofia Duarte Yarrowgate · Yarrowgate is a professional services row for Yarrowgate in Austin, United States. The amount on this row is 2847.00 USD. It belongs on the Crew · Austin book and is not reused by another application.'
            ]
        );
        FreelancerInvoiceCrew::query()->updateOrCreate(
            ['role_title' => 'Freelancer Invoice crew 3 · Camila Cunha Yarrowgate · Yarrowgate'],
            [
                'role_title' => 'Freelancer Invoice crew 3 · Camila Cunha Yarrowgate · Yarrowgate',
                'shift_name' => 'close',
                'hired_on' => '2026-12-05',
                'hours_week' => 32,
                'badge_code' => 'Austin Badge 3',
                'crew_note' => 'Freelancer Invoice crew 3 · Camila Cunha Yarrowgate · Yarrowgate is a professional services row for Yarrowgate in Austin, United States. The amount on this row is 2871.00 USD. It belongs on the Crew · Austin book and is not reused by another application.'
            ]
        );
        FreelancerInvoiceCrew::query()->updateOrCreate(
            ['role_title' => 'Freelancer Invoice crew 4 · Andre Duarte Yarrowgate · Yarrowgate'],
            [
                'role_title' => 'Freelancer Invoice crew 4 · Andre Duarte Yarrowgate · Yarrowgate',
                'shift_name' => 'night',
                'hired_on' => '2026-12-06',
                'hours_week' => 37,
                'badge_code' => 'Austin Badge 4',
                'crew_note' => 'Freelancer Invoice crew 4 · Andre Duarte Yarrowgate · Yarrowgate is a professional services row for Yarrowgate in Austin, United States. The amount on this row is 2895.00 USD. It belongs on the Crew · Austin book and is not reused by another application.'
            ]
        );
        FreelancerInvoiceSupply::query()->updateOrCreate(
            ['item_name' => 'Freelancer Invoice supply 1 · Lucia Cunha Yarrowgate · Yarrowgate'],
            [
                'item_name' => 'Freelancer Invoice supply 1 · Lucia Cunha Yarrowgate · Yarrowgate',
                'sku_code' => 'Austin Supplier SKU 1',
                'next_delivery' => '2026-12-03',
                'contact_name' => 'Lucia Cunha Yarrowgate',
                'quality_ok' => true,
                'tax_number' => 'Austin Tax number 1'
            ]
        );
        FreelancerInvoiceSupply::query()->updateOrCreate(
            ['item_name' => 'Freelancer Invoice supply 2 · Diego Duarte Yarrowgate · Yarrowgate'],
            [
                'item_name' => 'Freelancer Invoice supply 2 · Diego Duarte Yarrowgate · Yarrowgate',
                'sku_code' => 'Austin Supplier SKU 2',
                'next_delivery' => '2026-12-04',
                'contact_name' => 'Diego Duarte Yarrowgate',
                'quality_ok' => false,
                'tax_number' => 'Austin Tax number 2'
            ]
        );
        FreelancerInvoiceSupply::query()->updateOrCreate(
            ['item_name' => 'Freelancer Invoice supply 3 · Valentina Cunha Yarrowgate · Yarrowgate'],
            [
                'item_name' => 'Freelancer Invoice supply 3 · Valentina Cunha Yarrowgate · Yarrowgate',
                'sku_code' => 'Austin Supplier SKU 3',
                'next_delivery' => '2026-12-05',
                'contact_name' => 'Valentina Cunha Yarrowgate',
                'quality_ok' => true,
                'tax_number' => 'Austin Tax number 3'
            ]
        );
        FreelancerInvoiceSupply::query()->updateOrCreate(
            ['item_name' => 'Freelancer Invoice supply 4 · Noah Duarte Yarrowgate · Yarrowgate'],
            [
                'item_name' => 'Freelancer Invoice supply 4 · Noah Duarte Yarrowgate · Yarrowgate',
                'sku_code' => 'Austin Supplier SKU 4',
                'next_delivery' => '2026-12-06',
                'contact_name' => 'Noah Duarte Yarrowgate',
                'quality_ok' => false,
                'tax_number' => 'Austin Tax number 4'
            ]
        );
        FreelancerInvoiceDiary::query()->updateOrCreate(
            ['witness_name' => 'Freelancer Invoice diary 1 · Isabella Cunha Yarrowgate · Yarrowgate'],
            [
                'witness_name' => 'Freelancer Invoice diary 1 · Isabella Cunha Yarrowgate · Yarrowgate',
                'attachment_ref' => 'Austin File reference 1',
                'cost_impact' => 2845.00,
                'public_flag' => true,
                'happened_on' => '2026-12-03',
                'happened_at' => '2026-12-03 08:15:00'
            ]
        );
        FreelancerInvoiceDiary::query()->updateOrCreate(
            ['witness_name' => 'Freelancer Invoice diary 2 · Leo Duarte Yarrowgate · Yarrowgate'],
            [
                'witness_name' => 'Freelancer Invoice diary 2 · Leo Duarte Yarrowgate · Yarrowgate',
                'attachment_ref' => 'Austin File reference 2',
                'cost_impact' => 2869.00,
                'public_flag' => false,
                'happened_on' => '2026-12-04',
                'happened_at' => '2026-12-04 09:15:00'
            ]
        );
        FreelancerInvoiceDiary::query()->updateOrCreate(
            ['witness_name' => 'Freelancer Invoice diary 3 · Maya Cunha Yarrowgate · Yarrowgate'],
            [
                'witness_name' => 'Freelancer Invoice diary 3 · Maya Cunha Yarrowgate · Yarrowgate',
                'attachment_ref' => 'Austin File reference 3',
                'cost_impact' => 2893.00,
                'public_flag' => true,
                'happened_on' => '2026-12-05',
                'happened_at' => '2026-12-05 10:15:00'
            ]
        );
        FreelancerInvoiceDiary::query()->updateOrCreate(
            ['witness_name' => 'Freelancer Invoice diary 4 · Owen Duarte Yarrowgate · Yarrowgate'],
            [
                'witness_name' => 'Freelancer Invoice diary 4 · Owen Duarte Yarrowgate · Yarrowgate',
                'attachment_ref' => 'Austin File reference 4',
                'cost_impact' => 2917.00,
                'public_flag' => false,
                'happened_on' => '2026-12-06',
                'happened_at' => '2026-12-06 11:15:00'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'freelancer-invoice-open'],
            [
                'title' => 'How Yarrowgate opens Freelancer Invoice',
                'excerpt' => 'In Austin, Yarrowgate runs Freelancer Invoice as the daily book of the office, from the first quote to the paid invoice.',
                'body' => 'Yarrowgate in Austin runs Freelancer Invoice from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'freelancer-invoice-monday'],
            [
                'title' => 'Freelancer Invoice Monday checklist',
                'category' => 'professional services',
                'body' => 'Open Freelancer Invoice, then Money · Yarrowgate, then Diary · Yarrowgate. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
