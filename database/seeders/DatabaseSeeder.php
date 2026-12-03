<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ProfessionalBusinessHubRecord;
use App\Models\ProfessionalBusinessHubParty;
use App\Models\ProfessionalBusinessHubCash;
use App\Models\ProfessionalBusinessHubCrew;
use App\Models\ProfessionalBusinessHubSupply;
use App\Models\ProfessionalBusinessHubDiary;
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
                'name' => 'Driftfield Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+8200000680',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@professional-business-hub.test'],
            [
                'name' => 'Hana Pham Driftfield',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+82000006801',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@professional-business-hub.test'],
            [
                'name' => 'Kenji Tan Driftfield',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+82000006802',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Driftfield',
            'legal_name' => 'Driftfield Professional Business Hub',
            'tagline' => 'Professional Business Hub in Busan',
            'brand_color' => '#334155',
            'logo_path' => 'brand/logo.svg',
            'country' => 'South Korea',
            'city' => 'Busan',
            'currency' => 'KRW',
            'address' => '780 Haeundae Beach Road, Busan, South Korea',
            'timezone' => 'Asia/Seoul',
            'locale' => 'ko_KR',
            'company_phone' => '+8200000680',
            'company_email' => 'hello@professional-business-hub.test',
            'whatsapp' => '8200000680',
            'service_area' => 'Busan, South Korea',
            'tax_name' => 'VAT',
            'tax_rate' => '10',
            'invoice_prefix' => 'DRIF-0680',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                ProfessionalBusinessHubRecord::query()->updateOrCreate(
            ['matter_code' => 'Professional Business Hub record 1 · Hana Pham Driftfield · Driftfield'],
            [
                'matter_code' => 'Professional Business Hub record 1 · Hana Pham Driftfield · Driftfield',
                'opened_on' => '2026-12-06',
                'hours_logged' => 3360.00,
                'owner_name' => 'Hana Pham Driftfield',
                'money_amount' => 3360.00,
                'tax_amount' => 3360.00
            ]
        );
        ProfessionalBusinessHubRecord::query()->updateOrCreate(
            ['matter_code' => 'Professional Business Hub record 2 · Kenji Tan Driftfield · Driftfield'],
            [
                'matter_code' => 'Professional Business Hub record 2 · Kenji Tan Driftfield · Driftfield',
                'opened_on' => '2026-12-07',
                'hours_logged' => 3384.00,
                'owner_name' => 'Kenji Tan Driftfield',
                'money_amount' => 3384.00,
                'tax_amount' => 3384.00
            ]
        );
        ProfessionalBusinessHubRecord::query()->updateOrCreate(
            ['matter_code' => 'Professional Business Hub record 3 · Mei Pham Driftfield · Driftfield'],
            [
                'matter_code' => 'Professional Business Hub record 3 · Mei Pham Driftfield · Driftfield',
                'opened_on' => '2026-12-08',
                'hours_logged' => 3408.00,
                'owner_name' => 'Mei Pham Driftfield',
                'money_amount' => 3408.00,
                'tax_amount' => 3408.00
            ]
        );
        ProfessionalBusinessHubRecord::query()->updateOrCreate(
            ['matter_code' => 'Professional Business Hub record 4 · Sora Tan Driftfield · Driftfield'],
            [
                'matter_code' => 'Professional Business Hub record 4 · Sora Tan Driftfield · Driftfield',
                'opened_on' => '2026-12-09',
                'hours_logged' => 3432.00,
                'owner_name' => 'Sora Tan Driftfield',
                'money_amount' => 3432.00,
                'tax_amount' => 3432.00
            ]
        );
        ProfessionalBusinessHubParty::query()->updateOrCreate(
            ['account_name' => 'Professional Business Hub party 1 · Minh Pham Driftfield · Driftfield'],
            [
                'account_name' => 'Professional Business Hub party 1 · Minh Pham Driftfield · Driftfield',
                'contact_name' => 'Minh Pham Driftfield',
                'owner_name' => 'Minh Pham Driftfield',
                'money_amount' => 3371.00,
                'handler_name' => 'Minh Pham Driftfield',
                'approved_flag' => true
            ]
        );
        ProfessionalBusinessHubParty::query()->updateOrCreate(
            ['account_name' => 'Professional Business Hub party 2 · Aya Tan Driftfield · Driftfield'],
            [
                'account_name' => 'Professional Business Hub party 2 · Aya Tan Driftfield · Driftfield',
                'contact_name' => 'Aya Tan Driftfield',
                'owner_name' => 'Aya Tan Driftfield',
                'money_amount' => 3395.00,
                'handler_name' => 'Aya Tan Driftfield',
                'approved_flag' => false
            ]
        );
        ProfessionalBusinessHubParty::query()->updateOrCreate(
            ['account_name' => 'Professional Business Hub party 3 · Wei Pham Driftfield · Driftfield'],
            [
                'account_name' => 'Professional Business Hub party 3 · Wei Pham Driftfield · Driftfield',
                'contact_name' => 'Wei Pham Driftfield',
                'owner_name' => 'Wei Pham Driftfield',
                'money_amount' => 3419.00,
                'handler_name' => 'Wei Pham Driftfield',
                'approved_flag' => true
            ]
        );
        ProfessionalBusinessHubParty::query()->updateOrCreate(
            ['account_name' => 'Professional Business Hub party 4 · Haruto Tan Driftfield · Driftfield'],
            [
                'account_name' => 'Professional Business Hub party 4 · Haruto Tan Driftfield · Driftfield',
                'contact_name' => 'Haruto Tan Driftfield',
                'owner_name' => 'Haruto Tan Driftfield',
                'money_amount' => 3443.00,
                'handler_name' => 'Haruto Tan Driftfield',
                'approved_flag' => false
            ]
        );
        ProfessionalBusinessHubCash::query()->updateOrCreate(
            ['payer_name' => 'Professional Business Hub cash 1 · Linh Pham Driftfield · Driftfield'],
            [
                'payer_name' => 'Professional Business Hub cash 1 · Linh Pham Driftfield · Driftfield',
                'due_on' => '2026-12-06',
                'net_amount' => 3382.00,
                'paid_amount' => 3382.00,
                'late_fee' => 3382.00,
                'money_note' => 'Professional Business Hub cash 1 · Linh Pham Driftfield · Driftfield is a professional services row for Driftfield in Busan, South Korea. The amount on this row is 3382.00 KRW. It belongs on the Money · Driftfield book and is not reused by another application.'
            ]
        );
        ProfessionalBusinessHubCash::query()->updateOrCreate(
            ['payer_name' => 'Professional Business Hub cash 2 · Jiwoo Tan Driftfield · Driftfield'],
            [
                'payer_name' => 'Professional Business Hub cash 2 · Jiwoo Tan Driftfield · Driftfield',
                'due_on' => '2026-12-07',
                'net_amount' => 3406.00,
                'paid_amount' => 3406.00,
                'late_fee' => 3406.00,
                'money_note' => 'Professional Business Hub cash 2 · Jiwoo Tan Driftfield · Driftfield is a professional services row for Driftfield in Busan, South Korea. The amount on this row is 3406.00 KRW. It belongs on the Money · Driftfield book and is not reused by another application.'
            ]
        );
        ProfessionalBusinessHubCash::query()->updateOrCreate(
            ['payer_name' => 'Professional Business Hub cash 3 · An Pham Driftfield · Driftfield'],
            [
                'payer_name' => 'Professional Business Hub cash 3 · An Pham Driftfield · Driftfield',
                'due_on' => '2026-12-08',
                'net_amount' => 3430.00,
                'paid_amount' => 3430.00,
                'late_fee' => 3430.00,
                'money_note' => 'Professional Business Hub cash 3 · An Pham Driftfield · Driftfield is a professional services row for Driftfield in Busan, South Korea. The amount on this row is 3430.00 KRW. It belongs on the Money · Driftfield book and is not reused by another application.'
            ]
        );
        ProfessionalBusinessHubCash::query()->updateOrCreate(
            ['payer_name' => 'Professional Business Hub cash 4 · Riku Tan Driftfield · Driftfield'],
            [
                'payer_name' => 'Professional Business Hub cash 4 · Riku Tan Driftfield · Driftfield',
                'due_on' => '2026-12-09',
                'net_amount' => 3454.00,
                'paid_amount' => 3454.00,
                'late_fee' => 3454.00,
                'money_note' => 'Professional Business Hub cash 4 · Riku Tan Driftfield · Driftfield is a professional services row for Driftfield in Busan, South Korea. The amount on this row is 3454.00 KRW. It belongs on the Money · Driftfield book and is not reused by another application.'
            ]
        );
        ProfessionalBusinessHubCrew::query()->updateOrCreate(
            ['role_title' => 'Professional Business Hub crew 1 · Hana Pham Driftfield · Driftfield'],
            [
                'role_title' => 'Professional Business Hub crew 1 · Hana Pham Driftfield · Driftfield',
                'hourly_rate' => 3393.00,
                'hired_on' => '2026-12-06',
                'active_crew' => true,
                'skill_name' => 'Hana Pham Driftfield',
                'badge_code' => 'Busan Badge 1'
            ]
        );
        ProfessionalBusinessHubCrew::query()->updateOrCreate(
            ['role_title' => 'Professional Business Hub crew 2 · Kenji Tan Driftfield · Driftfield'],
            [
                'role_title' => 'Professional Business Hub crew 2 · Kenji Tan Driftfield · Driftfield',
                'hourly_rate' => 3417.00,
                'hired_on' => '2026-12-07',
                'active_crew' => false,
                'skill_name' => 'Kenji Tan Driftfield',
                'badge_code' => 'Busan Badge 2'
            ]
        );
        ProfessionalBusinessHubCrew::query()->updateOrCreate(
            ['role_title' => 'Professional Business Hub crew 3 · Mei Pham Driftfield · Driftfield'],
            [
                'role_title' => 'Professional Business Hub crew 3 · Mei Pham Driftfield · Driftfield',
                'hourly_rate' => 3441.00,
                'hired_on' => '2026-12-08',
                'active_crew' => true,
                'skill_name' => 'Mei Pham Driftfield',
                'badge_code' => 'Busan Badge 3'
            ]
        );
        ProfessionalBusinessHubCrew::query()->updateOrCreate(
            ['role_title' => 'Professional Business Hub crew 4 · Sora Tan Driftfield · Driftfield'],
            [
                'role_title' => 'Professional Business Hub crew 4 · Sora Tan Driftfield · Driftfield',
                'hourly_rate' => 3465.00,
                'hired_on' => '2026-12-09',
                'active_crew' => false,
                'skill_name' => 'Sora Tan Driftfield',
                'badge_code' => 'Busan Badge 4'
            ]
        );
        ProfessionalBusinessHubSupply::query()->updateOrCreate(
            ['item_name' => 'Professional Business Hub supply 1 · Minh Pham Driftfield · Driftfield'],
            [
                'item_name' => 'Professional Business Hub supply 1 · Minh Pham Driftfield · Driftfield',
                'pack_qty' => 52,
                'next_delivery' => '2026-12-06',
                'min_order' => 52,
                'quality_ok' => true,
                'tax_number' => 'Busan Tax number 1'
            ]
        );
        ProfessionalBusinessHubSupply::query()->updateOrCreate(
            ['item_name' => 'Professional Business Hub supply 2 · Aya Tan Driftfield · Driftfield'],
            [
                'item_name' => 'Professional Business Hub supply 2 · Aya Tan Driftfield · Driftfield',
                'pack_qty' => 57,
                'next_delivery' => '2026-12-07',
                'min_order' => 57,
                'quality_ok' => false,
                'tax_number' => 'Busan Tax number 2'
            ]
        );
        ProfessionalBusinessHubSupply::query()->updateOrCreate(
            ['item_name' => 'Professional Business Hub supply 3 · Wei Pham Driftfield · Driftfield'],
            [
                'item_name' => 'Professional Business Hub supply 3 · Wei Pham Driftfield · Driftfield',
                'pack_qty' => 62,
                'next_delivery' => '2026-12-08',
                'min_order' => 62,
                'quality_ok' => true,
                'tax_number' => 'Busan Tax number 3'
            ]
        );
        ProfessionalBusinessHubSupply::query()->updateOrCreate(
            ['item_name' => 'Professional Business Hub supply 4 · Haruto Tan Driftfield · Driftfield'],
            [
                'item_name' => 'Professional Business Hub supply 4 · Haruto Tan Driftfield · Driftfield',
                'pack_qty' => 67,
                'next_delivery' => '2026-12-09',
                'min_order' => 67,
                'quality_ok' => false,
                'tax_number' => 'Busan Tax number 4'
            ]
        );
        ProfessionalBusinessHubDiary::query()->updateOrCreate(
            ['owner_name' => 'Professional Business Hub diary 1 · Linh Pham Driftfield · Driftfield'],
            [
                'owner_name' => 'Professional Business Hub diary 1 · Linh Pham Driftfield · Driftfield',
                'witness_name' => 'Linh Pham Driftfield',
                'minutes_spent' => 52,
                'cost_impact' => 3415.00,
                'diary_note' => 'Professional Business Hub diary 1 · Linh Pham Driftfield · Driftfield is a professional services row for Driftfield in Busan, South Korea. The amount on this row is 3415.00 KRW. It belongs on the Diary · Driftfield book and is not reused by another application.',
                'happened_on' => '2026-12-06'
            ]
        );
        ProfessionalBusinessHubDiary::query()->updateOrCreate(
            ['owner_name' => 'Professional Business Hub diary 2 · Jiwoo Tan Driftfield · Driftfield'],
            [
                'owner_name' => 'Professional Business Hub diary 2 · Jiwoo Tan Driftfield · Driftfield',
                'witness_name' => 'Jiwoo Tan Driftfield',
                'minutes_spent' => 57,
                'cost_impact' => 3439.00,
                'diary_note' => 'Professional Business Hub diary 2 · Jiwoo Tan Driftfield · Driftfield is a professional services row for Driftfield in Busan, South Korea. The amount on this row is 3439.00 KRW. It belongs on the Diary · Driftfield book and is not reused by another application.',
                'happened_on' => '2026-12-07'
            ]
        );
        ProfessionalBusinessHubDiary::query()->updateOrCreate(
            ['owner_name' => 'Professional Business Hub diary 3 · An Pham Driftfield · Driftfield'],
            [
                'owner_name' => 'Professional Business Hub diary 3 · An Pham Driftfield · Driftfield',
                'witness_name' => 'An Pham Driftfield',
                'minutes_spent' => 62,
                'cost_impact' => 3463.00,
                'diary_note' => 'Professional Business Hub diary 3 · An Pham Driftfield · Driftfield is a professional services row for Driftfield in Busan, South Korea. The amount on this row is 3463.00 KRW. It belongs on the Diary · Driftfield book and is not reused by another application.',
                'happened_on' => '2026-12-08'
            ]
        );
        ProfessionalBusinessHubDiary::query()->updateOrCreate(
            ['owner_name' => 'Professional Business Hub diary 4 · Riku Tan Driftfield · Driftfield'],
            [
                'owner_name' => 'Professional Business Hub diary 4 · Riku Tan Driftfield · Driftfield',
                'witness_name' => 'Riku Tan Driftfield',
                'minutes_spent' => 67,
                'cost_impact' => 3487.00,
                'diary_note' => 'Professional Business Hub diary 4 · Riku Tan Driftfield · Driftfield is a professional services row for Driftfield in Busan, South Korea. The amount on this row is 3487.00 KRW. It belongs on the Diary · Driftfield book and is not reused by another application.',
                'happened_on' => '2026-12-09'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'professional-business-hub-open'],
            [
                'title' => 'How Driftfield opens Professional Business Hub',
                'excerpt' => 'Driftfield in Busan: For professional services in Busan, Driftfield uses Professional Business Hub instead of a notebook, a spreadsheet, and a separate till.',
                'body' => 'Driftfield in Busan runs Professional Business Hub from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'professional-business-hub-monday'],
            [
                'title' => 'Professional Business Hub Monday checklist',
                'category' => 'professional services',
                'body' => 'Open Professional Business Hub, then Money · Driftfield, then Diary · Driftfield. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
