<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\RetailIntegrationHubRecord;
use App\Models\RetailIntegrationHubParty;
use App\Models\RetailIntegrationHubCash;
use App\Models\RetailIntegrationHubCrew;
use App\Models\RetailIntegrationHubSupply;
use App\Models\RetailIntegrationHubDiary;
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
                'name' => 'Beaconworks Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+23300000078',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@retail-integration-hub.test'],
            [
                'name' => 'Amara Bello Beaconworks',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+233000000781',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@retail-integration-hub.test'],
            [
                'name' => 'Chika Diallo Beaconworks',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+233000000782',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Beaconworks',
            'legal_name' => 'Beaconworks Retail Integration Hub',
            'tagline' => 'Retail Integration Hub in Accra',
            'brand_color' => '#1d4ed8',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Ghana',
            'city' => 'Accra',
            'currency' => 'GHS',
            'address' => '178 Oxford Street, Accra, Ghana',
            'timezone' => 'Africa/Accra',
            'locale' => 'en_GH',
            'company_phone' => '+23300000078',
            'company_email' => 'hello@retail-integration-hub.test',
            'whatsapp' => '23300000078',
            'service_area' => 'Accra, Ghana',
            'tax_name' => 'VAT',
            'tax_rate' => '15',
            'invoice_prefix' => 'BEAC-0078',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                RetailIntegrationHubRecord::query()->updateOrCreate(
            ['counter_name' => 'Retail Integration Hub record 1 · Amara Bello · Beaconworks'],
            [
                'counter_name' => 'Retail Integration Hub record 1 · Amara Bello · Beaconworks',
                'sku_code' => 'Accra SKU 1',
                'aisle_code' => 'Accra Aisle 1',
                'reference_code' => 'Accra Reference 1',
                'tax_amount' => 1522.00,
                'sequence_no' => 80
            ]
        );
        RetailIntegrationHubRecord::query()->updateOrCreate(
            ['counter_name' => 'Retail Integration Hub record 2 · Chika Diallo · Beaconworks'],
            [
                'counter_name' => 'Retail Integration Hub record 2 · Chika Diallo · Beaconworks',
                'sku_code' => 'Accra SKU 2',
                'aisle_code' => 'Accra Aisle 2',
                'reference_code' => 'Accra Reference 2',
                'tax_amount' => 1546.00,
                'sequence_no' => 85
            ]
        );
        RetailIntegrationHubRecord::query()->updateOrCreate(
            ['counter_name' => 'Retail Integration Hub record 3 · Kwame Bello · Beaconworks'],
            [
                'counter_name' => 'Retail Integration Hub record 3 · Kwame Bello · Beaconworks',
                'sku_code' => 'Accra SKU 3',
                'aisle_code' => 'Accra Aisle 3',
                'reference_code' => 'Accra Reference 3',
                'tax_amount' => 1570.00,
                'sequence_no' => 90
            ]
        );
        RetailIntegrationHubRecord::query()->updateOrCreate(
            ['counter_name' => 'Retail Integration Hub record 4 · Amina Diallo · Beaconworks'],
            [
                'counter_name' => 'Retail Integration Hub record 4 · Amina Diallo · Beaconworks',
                'sku_code' => 'Accra SKU 4',
                'aisle_code' => 'Accra Aisle 4',
                'reference_code' => 'Accra Reference 4',
                'tax_amount' => 1594.00,
                'sequence_no' => 5
            ]
        );
        RetailIntegrationHubParty::query()->updateOrCreate(
            ['shopper_name' => 'Retail Integration Hub party 1 · Jelani Bello · Beaconworks'],
            [
                'shopper_name' => 'Retail Integration Hub party 1 · Jelani Bello · Beaconworks',
                'loyalty_code' => 'Accra Loyalty code 1',
                'visit_count' => 80,
                'opted_in' => true,
                'account_name' => 'Jelani Bello',
                'handler_name' => 'Jelani Bello'
            ]
        );
        RetailIntegrationHubParty::query()->updateOrCreate(
            ['shopper_name' => 'Retail Integration Hub party 2 · Zuri Diallo · Beaconworks'],
            [
                'shopper_name' => 'Retail Integration Hub party 2 · Zuri Diallo · Beaconworks',
                'loyalty_code' => 'Accra Loyalty code 2',
                'visit_count' => 85,
                'opted_in' => false,
                'account_name' => 'Zuri Diallo',
                'handler_name' => 'Zuri Diallo'
            ]
        );
        RetailIntegrationHubParty::query()->updateOrCreate(
            ['shopper_name' => 'Retail Integration Hub party 3 · Kofi Bello · Beaconworks'],
            [
                'shopper_name' => 'Retail Integration Hub party 3 · Kofi Bello · Beaconworks',
                'loyalty_code' => 'Accra Loyalty code 3',
                'visit_count' => 90,
                'opted_in' => true,
                'account_name' => 'Kofi Bello',
                'handler_name' => 'Kofi Bello'
            ]
        );
        RetailIntegrationHubParty::query()->updateOrCreate(
            ['shopper_name' => 'Retail Integration Hub party 4 · Ayo Diallo · Beaconworks'],
            [
                'shopper_name' => 'Retail Integration Hub party 4 · Ayo Diallo · Beaconworks',
                'loyalty_code' => 'Accra Loyalty code 4',
                'visit_count' => 5,
                'opted_in' => false,
                'account_name' => 'Ayo Diallo',
                'handler_name' => 'Ayo Diallo'
            ]
        );
        RetailIntegrationHubCash::query()->updateOrCreate(
            ['money_title' => 'Retail Integration Hub cash 1 · Imani Bello · Beaconworks'],
            [
                'money_title' => 'Retail Integration Hub cash 1 · Imani Bello · Beaconworks',
                'issued_on' => '2026-12-25',
                'paid_amount' => 1544.00,
                'chase_on' => '2026-12-25',
                'receipt_sent' => true,
                'late_fee' => 1544.00
            ]
        );
        RetailIntegrationHubCash::query()->updateOrCreate(
            ['money_title' => 'Retail Integration Hub cash 2 · Thabo Diallo · Beaconworks'],
            [
                'money_title' => 'Retail Integration Hub cash 2 · Thabo Diallo · Beaconworks',
                'issued_on' => '2026-12-26',
                'paid_amount' => 1568.00,
                'chase_on' => '2026-12-26',
                'receipt_sent' => false,
                'late_fee' => 1568.00
            ]
        );
        RetailIntegrationHubCash::query()->updateOrCreate(
            ['money_title' => 'Retail Integration Hub cash 3 · Nia Bello · Beaconworks'],
            [
                'money_title' => 'Retail Integration Hub cash 3 · Nia Bello · Beaconworks',
                'issued_on' => '2026-12-27',
                'paid_amount' => 1592.00,
                'chase_on' => '2026-12-27',
                'receipt_sent' => true,
                'late_fee' => 1592.00
            ]
        );
        RetailIntegrationHubCash::query()->updateOrCreate(
            ['money_title' => 'Retail Integration Hub cash 4 · Sefu Diallo · Beaconworks'],
            [
                'money_title' => 'Retail Integration Hub cash 4 · Sefu Diallo · Beaconworks',
                'issued_on' => '2026-12-01',
                'paid_amount' => 1616.00,
                'chase_on' => '2026-12-01',
                'receipt_sent' => false,
                'late_fee' => 1616.00
            ]
        );
        RetailIntegrationHubCrew::query()->updateOrCreate(
            ['crew_name' => 'Retail Integration Hub crew 1 · Amara Bello Beaconworks · Beaconworks'],
            [
                'crew_name' => 'Retail Integration Hub crew 1 · Amara Bello Beaconworks · Beaconworks',
                'shift_name' => 'open',
                'review_on' => '2026-12-25',
                'overtime_ok' => true,
                'badge_code' => 'Accra Badge 1',
                'emergency_name' => 'Amara Bello Beaconworks'
            ]
        );
        RetailIntegrationHubCrew::query()->updateOrCreate(
            ['crew_name' => 'Retail Integration Hub crew 2 · Chika Diallo Beaconworks · Beaconworks'],
            [
                'crew_name' => 'Retail Integration Hub crew 2 · Chika Diallo Beaconworks · Beaconworks',
                'shift_name' => 'mid',
                'review_on' => '2026-12-26',
                'overtime_ok' => false,
                'badge_code' => 'Accra Badge 2',
                'emergency_name' => 'Chika Diallo Beaconworks'
            ]
        );
        RetailIntegrationHubCrew::query()->updateOrCreate(
            ['crew_name' => 'Retail Integration Hub crew 3 · Kwame Bello Beaconworks · Beaconworks'],
            [
                'crew_name' => 'Retail Integration Hub crew 3 · Kwame Bello Beaconworks · Beaconworks',
                'shift_name' => 'close',
                'review_on' => '2026-12-27',
                'overtime_ok' => true,
                'badge_code' => 'Accra Badge 3',
                'emergency_name' => 'Kwame Bello Beaconworks'
            ]
        );
        RetailIntegrationHubCrew::query()->updateOrCreate(
            ['crew_name' => 'Retail Integration Hub crew 4 · Amina Diallo Beaconworks · Beaconworks'],
            [
                'crew_name' => 'Retail Integration Hub crew 4 · Amina Diallo Beaconworks · Beaconworks',
                'shift_name' => 'night',
                'review_on' => '2026-12-01',
                'overtime_ok' => false,
                'badge_code' => 'Accra Badge 4',
                'emergency_name' => 'Amina Diallo Beaconworks'
            ]
        );
        RetailIntegrationHubSupply::query()->updateOrCreate(
            ['supplier_name' => 'Retail Integration Hub supply 1 · Jelani Bello Beaconworks · Beaconworks'],
            [
                'supplier_name' => 'Retail Integration Hub supply 1 · Jelani Bello Beaconworks · Beaconworks',
                'pack_qty' => 80,
                'last_cost' => 1566.00,
                'contact_name' => 'Jelani Bello Beaconworks',
                'contract_until' => '2026-12-25',
                'supply_note' => 'Retail Integration Hub supply 1 · Jelani Bello Beaconworks · Beaconworks is a retail row for Beaconworks in Accra, Ghana. The amount on this row is 1566.00 GHS. It belongs on the Suppliers · Retail Integration Hub book and is not reused by another application.'
            ]
        );
        RetailIntegrationHubSupply::query()->updateOrCreate(
            ['supplier_name' => 'Retail Integration Hub supply 2 · Zuri Diallo Beaconworks · Beaconworks'],
            [
                'supplier_name' => 'Retail Integration Hub supply 2 · Zuri Diallo Beaconworks · Beaconworks',
                'pack_qty' => 85,
                'last_cost' => 1590.00,
                'contact_name' => 'Zuri Diallo Beaconworks',
                'contract_until' => '2026-12-26',
                'supply_note' => 'Retail Integration Hub supply 2 · Zuri Diallo Beaconworks · Beaconworks is a retail row for Beaconworks in Accra, Ghana. The amount on this row is 1590.00 GHS. It belongs on the Suppliers · Retail Integration Hub book and is not reused by another application.'
            ]
        );
        RetailIntegrationHubSupply::query()->updateOrCreate(
            ['supplier_name' => 'Retail Integration Hub supply 3 · Kofi Bello Beaconworks · Beaconworks'],
            [
                'supplier_name' => 'Retail Integration Hub supply 3 · Kofi Bello Beaconworks · Beaconworks',
                'pack_qty' => 90,
                'last_cost' => 1614.00,
                'contact_name' => 'Kofi Bello Beaconworks',
                'contract_until' => '2026-12-27',
                'supply_note' => 'Retail Integration Hub supply 3 · Kofi Bello Beaconworks · Beaconworks is a retail row for Beaconworks in Accra, Ghana. The amount on this row is 1614.00 GHS. It belongs on the Suppliers · Retail Integration Hub book and is not reused by another application.'
            ]
        );
        RetailIntegrationHubSupply::query()->updateOrCreate(
            ['supplier_name' => 'Retail Integration Hub supply 4 · Ayo Diallo Beaconworks · Beaconworks'],
            [
                'supplier_name' => 'Retail Integration Hub supply 4 · Ayo Diallo Beaconworks · Beaconworks',
                'pack_qty' => 5,
                'last_cost' => 1638.00,
                'contact_name' => 'Ayo Diallo Beaconworks',
                'contract_until' => '2026-12-01',
                'supply_note' => 'Retail Integration Hub supply 4 · Ayo Diallo Beaconworks · Beaconworks is a retail row for Beaconworks in Accra, Ghana. The amount on this row is 1638.00 GHS. It belongs on the Suppliers · Retail Integration Hub book and is not reused by another application.'
            ]
        );
        RetailIntegrationHubDiary::query()->updateOrCreate(
            ['entry_title' => 'Retail Integration Hub diary 1 · Imani Bello Beaconworks · Beaconworks'],
            [
                'entry_title' => 'Retail Integration Hub diary 1 · Imani Bello Beaconworks · Beaconworks',
                'owner_name' => 'Imani Bello Beaconworks',
                'follow_up_on' => '2026-12-25',
                'severity' => 'info',
                'public_flag' => true,
                'diary_note' => 'Retail Integration Hub diary 1 · Imani Bello Beaconworks · Beaconworks is a retail row for Beaconworks in Accra, Ghana. The amount on this row is 1577.00 GHS. It belongs on the Diary · Beaconworks book and is not reused by another application.'
            ]
        );
        RetailIntegrationHubDiary::query()->updateOrCreate(
            ['entry_title' => 'Retail Integration Hub diary 2 · Thabo Diallo Beaconworks · Beaconworks'],
            [
                'entry_title' => 'Retail Integration Hub diary 2 · Thabo Diallo Beaconworks · Beaconworks',
                'owner_name' => 'Thabo Diallo Beaconworks',
                'follow_up_on' => '2026-12-26',
                'severity' => 'watch',
                'public_flag' => false,
                'diary_note' => 'Retail Integration Hub diary 2 · Thabo Diallo Beaconworks · Beaconworks is a retail row for Beaconworks in Accra, Ghana. The amount on this row is 1601.00 GHS. It belongs on the Diary · Beaconworks book and is not reused by another application.'
            ]
        );
        RetailIntegrationHubDiary::query()->updateOrCreate(
            ['entry_title' => 'Retail Integration Hub diary 3 · Nia Bello Beaconworks · Beaconworks'],
            [
                'entry_title' => 'Retail Integration Hub diary 3 · Nia Bello Beaconworks · Beaconworks',
                'owner_name' => 'Nia Bello Beaconworks',
                'follow_up_on' => '2026-12-27',
                'severity' => 'act',
                'public_flag' => true,
                'diary_note' => 'Retail Integration Hub diary 3 · Nia Bello Beaconworks · Beaconworks is a retail row for Beaconworks in Accra, Ghana. The amount on this row is 1625.00 GHS. It belongs on the Diary · Beaconworks book and is not reused by another application.'
            ]
        );
        RetailIntegrationHubDiary::query()->updateOrCreate(
            ['entry_title' => 'Retail Integration Hub diary 4 · Sefu Diallo Beaconworks · Beaconworks'],
            [
                'entry_title' => 'Retail Integration Hub diary 4 · Sefu Diallo Beaconworks · Beaconworks',
                'owner_name' => 'Sefu Diallo Beaconworks',
                'follow_up_on' => '2026-12-01',
                'severity' => 'stop',
                'public_flag' => false,
                'diary_note' => 'Retail Integration Hub diary 4 · Sefu Diallo Beaconworks · Beaconworks is a retail row for Beaconworks in Accra, Ghana. The amount on this row is 1649.00 GHS. It belongs on the Diary · Beaconworks book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'retail-integration-hub-open'],
            [
                'title' => 'How Beaconworks opens Retail Integration Hub',
                'excerpt' => 'Accra is where Beaconworks put Retail Integration Hub. The desk covers the sale, the work, the stock, and the staff rota.',
                'body' => 'Beaconworks in Accra runs Retail Integration Hub from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'retail-integration-hub-monday'],
            [
                'title' => 'Retail Integration Hub Monday checklist',
                'category' => 'retail',
                'body' => 'Open Retail Integration Hub, then Money · Beaconworks, then Diary · Beaconworks. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
