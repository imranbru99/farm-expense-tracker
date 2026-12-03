<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\FarmExpenseTrackerRecord;
use App\Models\FarmExpenseTrackerParty;
use App\Models\FarmExpenseTrackerCash;
use App\Models\FarmExpenseTrackerCrew;
use App\Models\FarmExpenseTrackerSupply;
use App\Models\FarmExpenseTrackerDiary;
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
                'name' => 'Lumenpost Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+6300000504',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@farm-expense-tracker.test'],
            [
                'name' => 'Hana Chen Lumenpost',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+63000005041',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@farm-expense-tracker.test'],
            [
                'name' => 'Kenji Wong Lumenpost',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+63000005042',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Lumenpost',
            'legal_name' => 'Lumenpost Farm Expense Tracker',
            'tagline' => 'Farm Expense Tracker in Manila',
            'brand_color' => '#3f6212',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Philippines',
            'city' => 'Manila',
            'currency' => 'PHP',
            'address' => '604 Ayala Avenue, Manila, Philippines',
            'timezone' => 'Asia/Manila',
            'locale' => 'en_PH',
            'company_phone' => '+6300000504',
            'company_email' => 'hello@farm-expense-tracker.test',
            'whatsapp' => '6300000504',
            'service_area' => 'Manila, Philippines',
            'tax_name' => 'VAT',
            'tax_rate' => '12',
            'invoice_prefix' => 'LUME-0504',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                FarmExpenseTrackerRecord::query()->updateOrCreate(
            ['field_code' => 'Farm Expense Tracker record 1 · Hana Chen Lumenpost · Lumenpost'],
            [
                'field_code' => 'Farm Expense Tracker record 1 · Hana Chen Lumenpost · Lumenpost',
                'crop_name' => 'Hana Chen Lumenpost',
                'irrigated' => true,
                'channel_name' => 'Hana Chen Lumenpost',
                'handler_name' => 'Hana Chen Lumenpost',
                'external_ref' => 'Manila External reference 1'
            ]
        );
        FarmExpenseTrackerRecord::query()->updateOrCreate(
            ['field_code' => 'Farm Expense Tracker record 2 · Kenji Wong Lumenpost · Lumenpost'],
            [
                'field_code' => 'Farm Expense Tracker record 2 · Kenji Wong Lumenpost · Lumenpost',
                'crop_name' => 'Kenji Wong Lumenpost',
                'irrigated' => false,
                'channel_name' => 'Kenji Wong Lumenpost',
                'handler_name' => 'Kenji Wong Lumenpost',
                'external_ref' => 'Manila External reference 2'
            ]
        );
        FarmExpenseTrackerRecord::query()->updateOrCreate(
            ['field_code' => 'Farm Expense Tracker record 3 · Mei Chen Lumenpost · Lumenpost'],
            [
                'field_code' => 'Farm Expense Tracker record 3 · Mei Chen Lumenpost · Lumenpost',
                'crop_name' => 'Mei Chen Lumenpost',
                'irrigated' => true,
                'channel_name' => 'Mei Chen Lumenpost',
                'handler_name' => 'Mei Chen Lumenpost',
                'external_ref' => 'Manila External reference 3'
            ]
        );
        FarmExpenseTrackerRecord::query()->updateOrCreate(
            ['field_code' => 'Farm Expense Tracker record 4 · Sora Wong Lumenpost · Lumenpost'],
            [
                'field_code' => 'Farm Expense Tracker record 4 · Sora Wong Lumenpost · Lumenpost',
                'crop_name' => 'Sora Wong Lumenpost',
                'irrigated' => false,
                'channel_name' => 'Sora Wong Lumenpost',
                'handler_name' => 'Sora Wong Lumenpost',
                'external_ref' => 'Manila External reference 4'
            ]
        );
        FarmExpenseTrackerParty::query()->updateOrCreate(
            ['account_name' => 'Farm Expense Tracker party 1 · Minh Chen Lumenpost · Lumenpost'],
            [
                'account_name' => 'Farm Expense Tracker party 1 · Minh Chen Lumenpost · Lumenpost',
                'contact_name' => 'Minh Chen Lumenpost',
                'credit_ok' => true,
                'quantity_count' => 56,
                'money_amount' => 4827.00,
                'tax_amount' => 4827.00
            ]
        );
        FarmExpenseTrackerParty::query()->updateOrCreate(
            ['account_name' => 'Farm Expense Tracker party 2 · Aya Wong Lumenpost · Lumenpost'],
            [
                'account_name' => 'Farm Expense Tracker party 2 · Aya Wong Lumenpost · Lumenpost',
                'contact_name' => 'Aya Wong Lumenpost',
                'credit_ok' => false,
                'quantity_count' => 61,
                'money_amount' => 51.00,
                'tax_amount' => 51.00
            ]
        );
        FarmExpenseTrackerParty::query()->updateOrCreate(
            ['account_name' => 'Farm Expense Tracker party 3 · Wei Chen Lumenpost · Lumenpost'],
            [
                'account_name' => 'Farm Expense Tracker party 3 · Wei Chen Lumenpost · Lumenpost',
                'contact_name' => 'Wei Chen Lumenpost',
                'credit_ok' => true,
                'quantity_count' => 66,
                'money_amount' => 75.00,
                'tax_amount' => 75.00
            ]
        );
        FarmExpenseTrackerParty::query()->updateOrCreate(
            ['account_name' => 'Farm Expense Tracker party 4 · Haruto Wong Lumenpost · Lumenpost'],
            [
                'account_name' => 'Farm Expense Tracker party 4 · Haruto Wong Lumenpost · Lumenpost',
                'contact_name' => 'Haruto Wong Lumenpost',
                'credit_ok' => false,
                'quantity_count' => 71,
                'money_amount' => 99.00,
                'tax_amount' => 99.00
            ]
        );
        FarmExpenseTrackerCash::query()->updateOrCreate(
            ['money_title' => 'Farm Expense Tracker cash 1 · Linh Chen Lumenpost · Lumenpost'],
            [
                'money_title' => 'Farm Expense Tracker cash 1 · Linh Chen Lumenpost · Lumenpost',
                'payer_name' => 'Linh Chen Lumenpost',
                'paid_amount' => 4838.00,
                'method_name' => 'cash',
                'chase_on' => '2026-12-19',
                'currency_code' => 'Manila Currency 1'
            ]
        );
        FarmExpenseTrackerCash::query()->updateOrCreate(
            ['money_title' => 'Farm Expense Tracker cash 2 · Jiwoo Wong Lumenpost · Lumenpost'],
            [
                'money_title' => 'Farm Expense Tracker cash 2 · Jiwoo Wong Lumenpost · Lumenpost',
                'payer_name' => 'Jiwoo Wong Lumenpost',
                'paid_amount' => 62.00,
                'method_name' => 'card',
                'chase_on' => '2026-12-20',
                'currency_code' => 'Manila Currency 2'
            ]
        );
        FarmExpenseTrackerCash::query()->updateOrCreate(
            ['money_title' => 'Farm Expense Tracker cash 3 · An Chen Lumenpost · Lumenpost'],
            [
                'money_title' => 'Farm Expense Tracker cash 3 · An Chen Lumenpost · Lumenpost',
                'payer_name' => 'An Chen Lumenpost',
                'paid_amount' => 86.00,
                'method_name' => 'transfer',
                'chase_on' => '2026-12-21',
                'currency_code' => 'Manila Currency 3'
            ]
        );
        FarmExpenseTrackerCash::query()->updateOrCreate(
            ['money_title' => 'Farm Expense Tracker cash 4 · Riku Wong Lumenpost · Lumenpost'],
            [
                'money_title' => 'Farm Expense Tracker cash 4 · Riku Wong Lumenpost · Lumenpost',
                'payer_name' => 'Riku Wong Lumenpost',
                'paid_amount' => 110.00,
                'method_name' => 'credit',
                'chase_on' => '2026-12-22',
                'currency_code' => 'Manila Currency 4'
            ]
        );
        FarmExpenseTrackerCrew::query()->updateOrCreate(
            ['crew_name' => 'Farm Expense Tracker crew 1 · Hana Chen Lumenpost · Lumenpost'],
            [
                'crew_name' => 'Farm Expense Tracker crew 1 · Hana Chen Lumenpost · Lumenpost',
                'role_title' => 'Manila Role title 1',
                'station_name' => 'Hana Chen Lumenpost',
                'skill_name' => 'Hana Chen Lumenpost',
                'overtime_ok' => true,
                'badge_code' => 'Manila Badge 1'
            ]
        );
        FarmExpenseTrackerCrew::query()->updateOrCreate(
            ['crew_name' => 'Farm Expense Tracker crew 2 · Kenji Wong Lumenpost · Lumenpost'],
            [
                'crew_name' => 'Farm Expense Tracker crew 2 · Kenji Wong Lumenpost · Lumenpost',
                'role_title' => 'Manila Role title 2',
                'station_name' => 'Kenji Wong Lumenpost',
                'skill_name' => 'Kenji Wong Lumenpost',
                'overtime_ok' => false,
                'badge_code' => 'Manila Badge 2'
            ]
        );
        FarmExpenseTrackerCrew::query()->updateOrCreate(
            ['crew_name' => 'Farm Expense Tracker crew 3 · Mei Chen Lumenpost · Lumenpost'],
            [
                'crew_name' => 'Farm Expense Tracker crew 3 · Mei Chen Lumenpost · Lumenpost',
                'role_title' => 'Manila Role title 3',
                'station_name' => 'Mei Chen Lumenpost',
                'skill_name' => 'Mei Chen Lumenpost',
                'overtime_ok' => true,
                'badge_code' => 'Manila Badge 3'
            ]
        );
        FarmExpenseTrackerCrew::query()->updateOrCreate(
            ['crew_name' => 'Farm Expense Tracker crew 4 · Sora Wong Lumenpost · Lumenpost'],
            [
                'crew_name' => 'Farm Expense Tracker crew 4 · Sora Wong Lumenpost · Lumenpost',
                'role_title' => 'Manila Role title 4',
                'station_name' => 'Sora Wong Lumenpost',
                'skill_name' => 'Sora Wong Lumenpost',
                'overtime_ok' => false,
                'badge_code' => 'Manila Badge 4'
            ]
        );
        FarmExpenseTrackerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Farm Expense Tracker supply 1 · Minh Chen Lumenpost · Lumenpost'],
            [
                'supplier_name' => 'Farm Expense Tracker supply 1 · Minh Chen Lumenpost · Lumenpost',
                'sku_code' => 'Manila Supplier SKU 1',
                'pack_qty' => 56,
                'lead_days' => 56,
                'preferred' => true,
                'contract_until' => '2026-12-19'
            ]
        );
        FarmExpenseTrackerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Farm Expense Tracker supply 2 · Aya Wong Lumenpost · Lumenpost'],
            [
                'supplier_name' => 'Farm Expense Tracker supply 2 · Aya Wong Lumenpost · Lumenpost',
                'sku_code' => 'Manila Supplier SKU 2',
                'pack_qty' => 61,
                'lead_days' => 61,
                'preferred' => false,
                'contract_until' => '2026-12-20'
            ]
        );
        FarmExpenseTrackerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Farm Expense Tracker supply 3 · Wei Chen Lumenpost · Lumenpost'],
            [
                'supplier_name' => 'Farm Expense Tracker supply 3 · Wei Chen Lumenpost · Lumenpost',
                'sku_code' => 'Manila Supplier SKU 3',
                'pack_qty' => 66,
                'lead_days' => 66,
                'preferred' => true,
                'contract_until' => '2026-12-21'
            ]
        );
        FarmExpenseTrackerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Farm Expense Tracker supply 4 · Haruto Wong Lumenpost · Lumenpost'],
            [
                'supplier_name' => 'Farm Expense Tracker supply 4 · Haruto Wong Lumenpost · Lumenpost',
                'sku_code' => 'Manila Supplier SKU 4',
                'pack_qty' => 71,
                'lead_days' => 71,
                'preferred' => false,
                'contract_until' => '2026-12-22'
            ]
        );
        FarmExpenseTrackerDiary::query()->updateOrCreate(
            ['entry_title' => 'Farm Expense Tracker diary 1 · Linh Chen Lumenpost · Lumenpost'],
            [
                'entry_title' => 'Farm Expense Tracker diary 1 · Linh Chen Lumenpost · Lumenpost',
                'happened_at' => '2026-12-19 08:15:00',
                'owner_name' => 'Linh Chen Lumenpost',
                'witness_name' => 'Linh Chen Lumenpost',
                'public_flag' => true,
                'next_step' => 'Manila Next step 1'
            ]
        );
        FarmExpenseTrackerDiary::query()->updateOrCreate(
            ['entry_title' => 'Farm Expense Tracker diary 2 · Jiwoo Wong Lumenpost · Lumenpost'],
            [
                'entry_title' => 'Farm Expense Tracker diary 2 · Jiwoo Wong Lumenpost · Lumenpost',
                'happened_at' => '2026-12-20 09:15:00',
                'owner_name' => 'Jiwoo Wong Lumenpost',
                'witness_name' => 'Jiwoo Wong Lumenpost',
                'public_flag' => false,
                'next_step' => 'Manila Next step 2'
            ]
        );
        FarmExpenseTrackerDiary::query()->updateOrCreate(
            ['entry_title' => 'Farm Expense Tracker diary 3 · An Chen Lumenpost · Lumenpost'],
            [
                'entry_title' => 'Farm Expense Tracker diary 3 · An Chen Lumenpost · Lumenpost',
                'happened_at' => '2026-12-21 10:15:00',
                'owner_name' => 'An Chen Lumenpost',
                'witness_name' => 'An Chen Lumenpost',
                'public_flag' => true,
                'next_step' => 'Manila Next step 3'
            ]
        );
        FarmExpenseTrackerDiary::query()->updateOrCreate(
            ['entry_title' => 'Farm Expense Tracker diary 4 · Riku Wong Lumenpost · Lumenpost'],
            [
                'entry_title' => 'Farm Expense Tracker diary 4 · Riku Wong Lumenpost · Lumenpost',
                'happened_at' => '2026-12-22 11:15:00',
                'owner_name' => 'Riku Wong Lumenpost',
                'witness_name' => 'Riku Wong Lumenpost',
                'public_flag' => false,
                'next_step' => 'Manila Next step 4'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'farm-expense-tracker-open'],
            [
                'title' => 'How Lumenpost opens Farm Expense Tracker',
                'excerpt' => 'For agriculture in Manila, Lumenpost uses Farm Expense Tracker instead of a notebook, a spreadsheet, and a separate till.',
                'body' => 'Lumenpost in Manila runs Farm Expense Tracker from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'farm-expense-tracker-monday'],
            [
                'title' => 'Farm Expense Tracker Monday checklist',
                'category' => 'agriculture',
                'body' => 'Open Farm Expense Tracker, then Money · Lumenpost, then Diary · Lumenpost. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
