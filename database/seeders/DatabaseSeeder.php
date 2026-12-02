<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\StoreDashboardRecord;
use App\Models\StoreDashboardParty;
use App\Models\StoreDashboardCash;
use App\Models\StoreDashboardCrew;
use App\Models\StoreDashboardSupply;
use App\Models\StoreDashboardDiary;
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
                'name' => 'Fieldlane Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+5200000008',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@store-dashboard.test'],
            [
                'name' => 'Mateo Fernandes Fieldlane',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+52000000081',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@store-dashboard.test'],
            [
                'name' => 'Sofia Ibarra Fieldlane',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+52000000082',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Fieldlane',
            'legal_name' => 'Fieldlane Store Dashboard',
            'tagline' => 'Store Dashboard in Mexico City',
            'brand_color' => '#334155',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Mexico',
            'city' => 'Mexico City',
            'currency' => 'MXN',
            'address' => '108 Avenida Reforma, Mexico City, Mexico',
            'timezone' => 'America/Mexico_City',
            'locale' => 'es_MX',
            'company_phone' => '+5200000008',
            'company_email' => 'hello@store-dashboard.test',
            'whatsapp' => '5200000008',
            'service_area' => 'Mexico City, Mexico',
            'tax_name' => 'IVA',
            'tax_rate' => '16',
            'invoice_prefix' => 'FIEL-0008',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                StoreDashboardRecord::query()->updateOrCreate(
            ['counter_name' => 'Store Dashboard record 1 · Mateo Fernandes · Fieldlane'],
            [
                'counter_name' => 'Store Dashboard record 1 · Mateo Fernandes · Fieldlane',
                'sku_code' => 'Mexico City SKU 1',
                'aisle_code' => 'Mexico City Aisle 1',
                'on_hand' => 10,
                'owner_name' => 'Mateo Fernandes',
                'condition_note' => 'Store Dashboard record 1 · Mateo Fernandes · Fieldlane is a retail row for Fieldlane in Mexico City, Mexico. The amount on this row is 192.00 MXN. It belongs on the Store Dashboard book and is not reused by another application.'
            ]
        );
        StoreDashboardRecord::query()->updateOrCreate(
            ['counter_name' => 'Store Dashboard record 2 · Sofia Ibarra · Fieldlane'],
            [
                'counter_name' => 'Store Dashboard record 2 · Sofia Ibarra · Fieldlane',
                'sku_code' => 'Mexico City SKU 2',
                'aisle_code' => 'Mexico City Aisle 2',
                'on_hand' => 15,
                'owner_name' => 'Sofia Ibarra',
                'condition_note' => 'Store Dashboard record 2 · Sofia Ibarra · Fieldlane is a retail row for Fieldlane in Mexico City, Mexico. The amount on this row is 216.00 MXN. It belongs on the Store Dashboard book and is not reused by another application.'
            ]
        );
        StoreDashboardRecord::query()->updateOrCreate(
            ['counter_name' => 'Store Dashboard record 3 · Camila Fernandes · Fieldlane'],
            [
                'counter_name' => 'Store Dashboard record 3 · Camila Fernandes · Fieldlane',
                'sku_code' => 'Mexico City SKU 3',
                'aisle_code' => 'Mexico City Aisle 3',
                'on_hand' => 20,
                'owner_name' => 'Camila Fernandes',
                'condition_note' => 'Store Dashboard record 3 · Camila Fernandes · Fieldlane is a retail row for Fieldlane in Mexico City, Mexico. The amount on this row is 240.00 MXN. It belongs on the Store Dashboard book and is not reused by another application.'
            ]
        );
        StoreDashboardRecord::query()->updateOrCreate(
            ['counter_name' => 'Store Dashboard record 4 · Andre Ibarra · Fieldlane'],
            [
                'counter_name' => 'Store Dashboard record 4 · Andre Ibarra · Fieldlane',
                'sku_code' => 'Mexico City SKU 4',
                'aisle_code' => 'Mexico City Aisle 4',
                'on_hand' => 25,
                'owner_name' => 'Andre Ibarra',
                'condition_note' => 'Store Dashboard record 4 · Andre Ibarra · Fieldlane is a retail row for Fieldlane in Mexico City, Mexico. The amount on this row is 264.00 MXN. It belongs on the Store Dashboard book and is not reused by another application.'
            ]
        );
        StoreDashboardParty::query()->updateOrCreate(
            ['shopper_name' => 'Store Dashboard party 1 · Lucia Fernandes · Fieldlane'],
            [
                'shopper_name' => 'Store Dashboard party 1 · Lucia Fernandes · Fieldlane',
                'loyalty_code' => 'Mexico City Loyalty code 1',
                'visit_count' => 10,
                'lifetime_spend' => 203.00,
                'since_on' => '2026-12-09',
                'channel_name' => 'Lucia Fernandes'
            ]
        );
        StoreDashboardParty::query()->updateOrCreate(
            ['shopper_name' => 'Store Dashboard party 2 · Diego Ibarra · Fieldlane'],
            [
                'shopper_name' => 'Store Dashboard party 2 · Diego Ibarra · Fieldlane',
                'loyalty_code' => 'Mexico City Loyalty code 2',
                'visit_count' => 15,
                'lifetime_spend' => 227.00,
                'since_on' => '2026-12-10',
                'channel_name' => 'Diego Ibarra'
            ]
        );
        StoreDashboardParty::query()->updateOrCreate(
            ['shopper_name' => 'Store Dashboard party 3 · Valentina Fernandes · Fieldlane'],
            [
                'shopper_name' => 'Store Dashboard party 3 · Valentina Fernandes · Fieldlane',
                'loyalty_code' => 'Mexico City Loyalty code 3',
                'visit_count' => 20,
                'lifetime_spend' => 251.00,
                'since_on' => '2026-12-11',
                'channel_name' => 'Valentina Fernandes'
            ]
        );
        StoreDashboardParty::query()->updateOrCreate(
            ['shopper_name' => 'Store Dashboard party 4 · Noah Ibarra · Fieldlane'],
            [
                'shopper_name' => 'Store Dashboard party 4 · Noah Ibarra · Fieldlane',
                'loyalty_code' => 'Mexico City Loyalty code 4',
                'visit_count' => 25,
                'lifetime_spend' => 275.00,
                'since_on' => '2026-12-12',
                'channel_name' => 'Noah Ibarra'
            ]
        );
        StoreDashboardCash::query()->updateOrCreate(
            ['money_title' => 'Store Dashboard cash 1 · Isabella Fernandes · Fieldlane'],
            [
                'money_title' => 'Store Dashboard cash 1 · Isabella Fernandes · Fieldlane',
                'payer_name' => 'Isabella Fernandes',
                'due_on' => '2026-12-09',
                'tax_amount' => 214.00,
                'currency_code' => 'Mexico City Currency 1',
                'approved_flag' => true
            ]
        );
        StoreDashboardCash::query()->updateOrCreate(
            ['money_title' => 'Store Dashboard cash 2 · Leo Ibarra · Fieldlane'],
            [
                'money_title' => 'Store Dashboard cash 2 · Leo Ibarra · Fieldlane',
                'payer_name' => 'Leo Ibarra',
                'due_on' => '2026-12-10',
                'tax_amount' => 238.00,
                'currency_code' => 'Mexico City Currency 2',
                'approved_flag' => false
            ]
        );
        StoreDashboardCash::query()->updateOrCreate(
            ['money_title' => 'Store Dashboard cash 3 · Maya Fernandes · Fieldlane'],
            [
                'money_title' => 'Store Dashboard cash 3 · Maya Fernandes · Fieldlane',
                'payer_name' => 'Maya Fernandes',
                'due_on' => '2026-12-11',
                'tax_amount' => 262.00,
                'currency_code' => 'Mexico City Currency 3',
                'approved_flag' => true
            ]
        );
        StoreDashboardCash::query()->updateOrCreate(
            ['money_title' => 'Store Dashboard cash 4 · Owen Ibarra · Fieldlane'],
            [
                'money_title' => 'Store Dashboard cash 4 · Owen Ibarra · Fieldlane',
                'payer_name' => 'Owen Ibarra',
                'due_on' => '2026-12-12',
                'tax_amount' => 286.00,
                'currency_code' => 'Mexico City Currency 4',
                'approved_flag' => false
            ]
        );
        StoreDashboardCrew::query()->updateOrCreate(
            ['crew_name' => 'Store Dashboard crew 1 · Mateo Fernandes Fieldlane · Fieldlane'],
            [
                'crew_name' => 'Store Dashboard crew 1 · Mateo Fernandes Fieldlane · Fieldlane',
                'role_title' => 'Mexico City Role title 1',
                'phone_no' => 'Mexico City Phone 1',
                'hired_on' => '2026-12-09',
                'hours_week' => 10,
                'crew_note' => 'Store Dashboard crew 1 · Mateo Fernandes Fieldlane · Fieldlane is a retail row for Fieldlane in Mexico City, Mexico. The amount on this row is 225.00 MXN. It belongs on the Crew · Mexico City book and is not reused by another application.'
            ]
        );
        StoreDashboardCrew::query()->updateOrCreate(
            ['crew_name' => 'Store Dashboard crew 2 · Sofia Ibarra Fieldlane · Fieldlane'],
            [
                'crew_name' => 'Store Dashboard crew 2 · Sofia Ibarra Fieldlane · Fieldlane',
                'role_title' => 'Mexico City Role title 2',
                'phone_no' => 'Mexico City Phone 2',
                'hired_on' => '2026-12-10',
                'hours_week' => 15,
                'crew_note' => 'Store Dashboard crew 2 · Sofia Ibarra Fieldlane · Fieldlane is a retail row for Fieldlane in Mexico City, Mexico. The amount on this row is 249.00 MXN. It belongs on the Crew · Mexico City book and is not reused by another application.'
            ]
        );
        StoreDashboardCrew::query()->updateOrCreate(
            ['crew_name' => 'Store Dashboard crew 3 · Camila Fernandes Fieldlane · Fieldlane'],
            [
                'crew_name' => 'Store Dashboard crew 3 · Camila Fernandes Fieldlane · Fieldlane',
                'role_title' => 'Mexico City Role title 3',
                'phone_no' => 'Mexico City Phone 3',
                'hired_on' => '2026-12-11',
                'hours_week' => 20,
                'crew_note' => 'Store Dashboard crew 3 · Camila Fernandes Fieldlane · Fieldlane is a retail row for Fieldlane in Mexico City, Mexico. The amount on this row is 273.00 MXN. It belongs on the Crew · Mexico City book and is not reused by another application.'
            ]
        );
        StoreDashboardCrew::query()->updateOrCreate(
            ['crew_name' => 'Store Dashboard crew 4 · Andre Ibarra Fieldlane · Fieldlane'],
            [
                'crew_name' => 'Store Dashboard crew 4 · Andre Ibarra Fieldlane · Fieldlane',
                'role_title' => 'Mexico City Role title 4',
                'phone_no' => 'Mexico City Phone 4',
                'hired_on' => '2026-12-12',
                'hours_week' => 25,
                'crew_note' => 'Store Dashboard crew 4 · Andre Ibarra Fieldlane · Fieldlane is a retail row for Fieldlane in Mexico City, Mexico. The amount on this row is 297.00 MXN. It belongs on the Crew · Mexico City book and is not reused by another application.'
            ]
        );
        StoreDashboardSupply::query()->updateOrCreate(
            ['supplier_name' => 'Store Dashboard supply 1 · Lucia Fernandes Fieldlane · Fieldlane'],
            [
                'supplier_name' => 'Store Dashboard supply 1 · Lucia Fernandes Fieldlane · Fieldlane',
                'item_name' => 'Lucia Fernandes Fieldlane',
                'last_cost' => 236.00,
                'min_order' => 10,
                'quality_ok' => true,
                'tax_number' => 'Mexico City Tax number 1'
            ]
        );
        StoreDashboardSupply::query()->updateOrCreate(
            ['supplier_name' => 'Store Dashboard supply 2 · Diego Ibarra Fieldlane · Fieldlane'],
            [
                'supplier_name' => 'Store Dashboard supply 2 · Diego Ibarra Fieldlane · Fieldlane',
                'item_name' => 'Diego Ibarra Fieldlane',
                'last_cost' => 260.00,
                'min_order' => 15,
                'quality_ok' => false,
                'tax_number' => 'Mexico City Tax number 2'
            ]
        );
        StoreDashboardSupply::query()->updateOrCreate(
            ['supplier_name' => 'Store Dashboard supply 3 · Valentina Fernandes Fieldlane · Fieldlane'],
            [
                'supplier_name' => 'Store Dashboard supply 3 · Valentina Fernandes Fieldlane · Fieldlane',
                'item_name' => 'Valentina Fernandes Fieldlane',
                'last_cost' => 284.00,
                'min_order' => 20,
                'quality_ok' => true,
                'tax_number' => 'Mexico City Tax number 3'
            ]
        );
        StoreDashboardSupply::query()->updateOrCreate(
            ['supplier_name' => 'Store Dashboard supply 4 · Noah Ibarra Fieldlane · Fieldlane'],
            [
                'supplier_name' => 'Store Dashboard supply 4 · Noah Ibarra Fieldlane · Fieldlane',
                'item_name' => 'Noah Ibarra Fieldlane',
                'last_cost' => 308.00,
                'min_order' => 25,
                'quality_ok' => false,
                'tax_number' => 'Mexico City Tax number 4'
            ]
        );
        StoreDashboardDiary::query()->updateOrCreate(
            ['entry_title' => 'Store Dashboard diary 1 · Isabella Fernandes Fieldlane · Fieldlane'],
            [
                'entry_title' => 'Store Dashboard diary 1 · Isabella Fernandes Fieldlane · Fieldlane',
                'happened_on' => '2026-12-09',
                'follow_up_on' => '2026-12-09',
                'attachment_ref' => 'Mexico City File reference 1',
                'minutes_spent' => 10,
                'diary_note' => 'Store Dashboard diary 1 · Isabella Fernandes Fieldlane · Fieldlane is a retail row for Fieldlane in Mexico City, Mexico. The amount on this row is 247.00 MXN. It belongs on the Diary · Fieldlane book and is not reused by another application.'
            ]
        );
        StoreDashboardDiary::query()->updateOrCreate(
            ['entry_title' => 'Store Dashboard diary 2 · Leo Ibarra Fieldlane · Fieldlane'],
            [
                'entry_title' => 'Store Dashboard diary 2 · Leo Ibarra Fieldlane · Fieldlane',
                'happened_on' => '2026-12-10',
                'follow_up_on' => '2026-12-10',
                'attachment_ref' => 'Mexico City File reference 2',
                'minutes_spent' => 15,
                'diary_note' => 'Store Dashboard diary 2 · Leo Ibarra Fieldlane · Fieldlane is a retail row for Fieldlane in Mexico City, Mexico. The amount on this row is 271.00 MXN. It belongs on the Diary · Fieldlane book and is not reused by another application.'
            ]
        );
        StoreDashboardDiary::query()->updateOrCreate(
            ['entry_title' => 'Store Dashboard diary 3 · Maya Fernandes Fieldlane · Fieldlane'],
            [
                'entry_title' => 'Store Dashboard diary 3 · Maya Fernandes Fieldlane · Fieldlane',
                'happened_on' => '2026-12-11',
                'follow_up_on' => '2026-12-11',
                'attachment_ref' => 'Mexico City File reference 3',
                'minutes_spent' => 20,
                'diary_note' => 'Store Dashboard diary 3 · Maya Fernandes Fieldlane · Fieldlane is a retail row for Fieldlane in Mexico City, Mexico. The amount on this row is 295.00 MXN. It belongs on the Diary · Fieldlane book and is not reused by another application.'
            ]
        );
        StoreDashboardDiary::query()->updateOrCreate(
            ['entry_title' => 'Store Dashboard diary 4 · Owen Ibarra Fieldlane · Fieldlane'],
            [
                'entry_title' => 'Store Dashboard diary 4 · Owen Ibarra Fieldlane · Fieldlane',
                'happened_on' => '2026-12-12',
                'follow_up_on' => '2026-12-12',
                'attachment_ref' => 'Mexico City File reference 4',
                'minutes_spent' => 25,
                'diary_note' => 'Store Dashboard diary 4 · Owen Ibarra Fieldlane · Fieldlane is a retail row for Fieldlane in Mexico City, Mexico. The amount on this row is 319.00 MXN. It belongs on the Diary · Fieldlane book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'store-dashboard-open'],
            [
                'title' => 'How Fieldlane opens Store Dashboard',
                'excerpt' => 'For retail in Mexico City, Fieldlane uses Store Dashboard instead of a notebook, a spreadsheet, and a separate till.',
                'body' => 'Fieldlane in Mexico City runs Store Dashboard from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'store-dashboard-monday'],
            [
                'title' => 'Store Dashboard Monday checklist',
                'category' => 'retail',
                'body' => 'Open Store Dashboard, then Money · Fieldlane, then Diary · Fieldlane. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
