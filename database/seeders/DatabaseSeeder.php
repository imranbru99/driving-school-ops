<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\DrivingSchoolOpsRecord;
use App\Models\DrivingSchoolOpsParty;
use App\Models\DrivingSchoolOpsCash;
use App\Models\DrivingSchoolOpsCrew;
use App\Models\DrivingSchoolOpsSupply;
use App\Models\DrivingSchoolOpsDiary;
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
                'name' => 'Stonehall Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+25100000862',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@driving-school-ops.test'],
            [
                'name' => 'Amara Mensah Stonehall',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+251000008621',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@driving-school-ops.test'],
            [
                'name' => 'Chika Nkrumah Stonehall',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+251000008622',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Stonehall',
            'legal_name' => 'Stonehall Driving School',
            'tagline' => 'Driving School in Addis Ababa',
            'brand_color' => '#0e7490',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Ethiopia',
            'city' => 'Addis Ababa',
            'currency' => 'ETB',
            'address' => '962 Bole Road, Addis Ababa, Ethiopia',
            'timezone' => 'Africa/Addis_Ababa',
            'locale' => 'en_ET',
            'company_phone' => '+25100000862',
            'company_email' => 'hello@driving-school-ops.test',
            'whatsapp' => '25100000862',
            'service_area' => 'Addis Ababa, Ethiopia',
            'tax_name' => 'VAT',
            'tax_rate' => '15',
            'invoice_prefix' => 'STON-0862',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                DrivingSchoolOpsRecord::query()->updateOrCreate(
            ['job_title' => 'Driving School record 1 · Amara Mensah Stonehall · Stonehall'],
            [
                'job_title' => 'Driving School record 1 · Amara Mensah Stonehall · Stonehall',
                'booked_for' => '2026-12-26 08:15:00',
                'charge_amt' => 2018.00,
                'finished' => true,
                'desk_note' => 'Driving School record 1 · Amara Mensah Stonehall · Stonehall is a local business row for Stonehall in Addis Ababa, Ethiopia. The amount on this row is 2018.00 ETB. It belongs on the Driving School book and is not reused by another application.',
                'quantity_count' => 54
            ]
        );
        DrivingSchoolOpsRecord::query()->updateOrCreate(
            ['job_title' => 'Driving School record 2 · Chika Nkrumah Stonehall · Stonehall'],
            [
                'job_title' => 'Driving School record 2 · Chika Nkrumah Stonehall · Stonehall',
                'booked_for' => '2026-12-27 09:15:00',
                'charge_amt' => 2042.00,
                'finished' => false,
                'desk_note' => 'Driving School record 2 · Chika Nkrumah Stonehall · Stonehall is a local business row for Stonehall in Addis Ababa, Ethiopia. The amount on this row is 2042.00 ETB. It belongs on the Driving School book and is not reused by another application.',
                'quantity_count' => 59
            ]
        );
        DrivingSchoolOpsRecord::query()->updateOrCreate(
            ['job_title' => 'Driving School record 3 · Kwame Mensah Stonehall · Stonehall'],
            [
                'job_title' => 'Driving School record 3 · Kwame Mensah Stonehall · Stonehall',
                'booked_for' => '2026-12-01 10:15:00',
                'charge_amt' => 2066.00,
                'finished' => true,
                'desk_note' => 'Driving School record 3 · Kwame Mensah Stonehall · Stonehall is a local business row for Stonehall in Addis Ababa, Ethiopia. The amount on this row is 2066.00 ETB. It belongs on the Driving School book and is not reused by another application.',
                'quantity_count' => 64
            ]
        );
        DrivingSchoolOpsRecord::query()->updateOrCreate(
            ['job_title' => 'Driving School record 4 · Amina Nkrumah Stonehall · Stonehall'],
            [
                'job_title' => 'Driving School record 4 · Amina Nkrumah Stonehall · Stonehall',
                'booked_for' => '2026-12-02 11:15:00',
                'charge_amt' => 2090.00,
                'finished' => false,
                'desk_note' => 'Driving School record 4 · Amina Nkrumah Stonehall · Stonehall is a local business row for Stonehall in Addis Ababa, Ethiopia. The amount on this row is 2090.00 ETB. It belongs on the Driving School book and is not reused by another application.',
                'quantity_count' => 69
            ]
        );
        DrivingSchoolOpsParty::query()->updateOrCreate(
            ['account_name' => 'Driving School party 1 · Jelani Mensah Stonehall · Stonehall'],
            [
                'account_name' => 'Driving School party 1 · Jelani Mensah Stonehall · Stonehall',
                'contact_name' => 'Jelani Mensah Stonehall',
                'window_start' => '2026-12-26 08:15:00',
                'tax_amount' => 2029.00,
                'balance_due' => 2029.00,
                'approved_flag' => true
            ]
        );
        DrivingSchoolOpsParty::query()->updateOrCreate(
            ['account_name' => 'Driving School party 2 · Zuri Nkrumah Stonehall · Stonehall'],
            [
                'account_name' => 'Driving School party 2 · Zuri Nkrumah Stonehall · Stonehall',
                'contact_name' => 'Zuri Nkrumah Stonehall',
                'window_start' => '2026-12-27 09:15:00',
                'tax_amount' => 2053.00,
                'balance_due' => 2053.00,
                'approved_flag' => false
            ]
        );
        DrivingSchoolOpsParty::query()->updateOrCreate(
            ['account_name' => 'Driving School party 3 · Kofi Mensah Stonehall · Stonehall'],
            [
                'account_name' => 'Driving School party 3 · Kofi Mensah Stonehall · Stonehall',
                'contact_name' => 'Kofi Mensah Stonehall',
                'window_start' => '2026-12-01 10:15:00',
                'tax_amount' => 2077.00,
                'balance_due' => 2077.00,
                'approved_flag' => true
            ]
        );
        DrivingSchoolOpsParty::query()->updateOrCreate(
            ['account_name' => 'Driving School party 4 · Ayo Nkrumah Stonehall · Stonehall'],
            [
                'account_name' => 'Driving School party 4 · Ayo Nkrumah Stonehall · Stonehall',
                'contact_name' => 'Ayo Nkrumah Stonehall',
                'window_start' => '2026-12-02 11:15:00',
                'tax_amount' => 2101.00,
                'balance_due' => 2101.00,
                'approved_flag' => false
            ]
        );
        DrivingSchoolOpsCash::query()->updateOrCreate(
            ['reference_code' => 'Driving School cash 1 · Imani Mensah Stonehall · Stonehall'],
            [
                'reference_code' => 'Driving School cash 1 · Imani Mensah Stonehall · Stonehall',
                'chase_on' => '2026-12-26',
                'approved_flag' => true,
                'due_on' => '2026-12-26',
                'paid_amount' => 2040.00,
                'money_state' => 'draft'
            ]
        );
        DrivingSchoolOpsCash::query()->updateOrCreate(
            ['reference_code' => 'Driving School cash 2 · Thabo Nkrumah Stonehall · Stonehall'],
            [
                'reference_code' => 'Driving School cash 2 · Thabo Nkrumah Stonehall · Stonehall',
                'chase_on' => '2026-12-27',
                'approved_flag' => false,
                'due_on' => '2026-12-27',
                'paid_amount' => 2064.00,
                'money_state' => 'sent'
            ]
        );
        DrivingSchoolOpsCash::query()->updateOrCreate(
            ['reference_code' => 'Driving School cash 3 · Nia Mensah Stonehall · Stonehall'],
            [
                'reference_code' => 'Driving School cash 3 · Nia Mensah Stonehall · Stonehall',
                'chase_on' => '2026-12-01',
                'approved_flag' => true,
                'due_on' => '2026-12-01',
                'paid_amount' => 2088.00,
                'money_state' => 'partial'
            ]
        );
        DrivingSchoolOpsCash::query()->updateOrCreate(
            ['reference_code' => 'Driving School cash 4 · Sefu Nkrumah Stonehall · Stonehall'],
            [
                'reference_code' => 'Driving School cash 4 · Sefu Nkrumah Stonehall · Stonehall',
                'chase_on' => '2026-12-02',
                'approved_flag' => false,
                'due_on' => '2026-12-02',
                'paid_amount' => 2112.00,
                'money_state' => 'paid'
            ]
        );
        DrivingSchoolOpsCrew::query()->updateOrCreate(
            ['emergency_name' => 'Driving School crew 1 · Amara Mensah Stonehall · Stonehall'],
            [
                'emergency_name' => 'Driving School crew 1 · Amara Mensah Stonehall · Stonehall',
                'language_name' => 'Amara Mensah Stonehall',
                'hourly_rate' => 2051.00,
                'active_crew' => true,
                'review_on' => '2026-12-26',
                'crew_note' => 'Driving School crew 1 · Amara Mensah Stonehall · Stonehall is a local business row for Stonehall in Addis Ababa, Ethiopia. The amount on this row is 2051.00 ETB. It belongs on the Crew · Addis Ababa book and is not reused by another application.'
            ]
        );
        DrivingSchoolOpsCrew::query()->updateOrCreate(
            ['emergency_name' => 'Driving School crew 2 · Chika Nkrumah Stonehall · Stonehall'],
            [
                'emergency_name' => 'Driving School crew 2 · Chika Nkrumah Stonehall · Stonehall',
                'language_name' => 'Chika Nkrumah Stonehall',
                'hourly_rate' => 2075.00,
                'active_crew' => false,
                'review_on' => '2026-12-27',
                'crew_note' => 'Driving School crew 2 · Chika Nkrumah Stonehall · Stonehall is a local business row for Stonehall in Addis Ababa, Ethiopia. The amount on this row is 2075.00 ETB. It belongs on the Crew · Addis Ababa book and is not reused by another application.'
            ]
        );
        DrivingSchoolOpsCrew::query()->updateOrCreate(
            ['emergency_name' => 'Driving School crew 3 · Kwame Mensah Stonehall · Stonehall'],
            [
                'emergency_name' => 'Driving School crew 3 · Kwame Mensah Stonehall · Stonehall',
                'language_name' => 'Kwame Mensah Stonehall',
                'hourly_rate' => 2099.00,
                'active_crew' => true,
                'review_on' => '2026-12-01',
                'crew_note' => 'Driving School crew 3 · Kwame Mensah Stonehall · Stonehall is a local business row for Stonehall in Addis Ababa, Ethiopia. The amount on this row is 2099.00 ETB. It belongs on the Crew · Addis Ababa book and is not reused by another application.'
            ]
        );
        DrivingSchoolOpsCrew::query()->updateOrCreate(
            ['emergency_name' => 'Driving School crew 4 · Amina Nkrumah Stonehall · Stonehall'],
            [
                'emergency_name' => 'Driving School crew 4 · Amina Nkrumah Stonehall · Stonehall',
                'language_name' => 'Amina Nkrumah Stonehall',
                'hourly_rate' => 2123.00,
                'active_crew' => false,
                'review_on' => '2026-12-02',
                'crew_note' => 'Driving School crew 4 · Amina Nkrumah Stonehall · Stonehall is a local business row for Stonehall in Addis Ababa, Ethiopia. The amount on this row is 2123.00 ETB. It belongs on the Crew · Addis Ababa book and is not reused by another application.'
            ]
        );
        DrivingSchoolOpsSupply::query()->updateOrCreate(
            ['warehouse_name' => 'Driving School supply 1 · Jelani Mensah Stonehall · Stonehall'],
            [
                'warehouse_name' => 'Driving School supply 1 · Jelani Mensah Stonehall · Stonehall',
                'tax_number' => 'Addis Ababa Tax number 1',
                'last_cost' => 2062.00,
                'lead_days' => 54,
                'next_delivery' => '2026-12-26',
                'contract_until' => '2026-12-26'
            ]
        );
        DrivingSchoolOpsSupply::query()->updateOrCreate(
            ['warehouse_name' => 'Driving School supply 2 · Zuri Nkrumah Stonehall · Stonehall'],
            [
                'warehouse_name' => 'Driving School supply 2 · Zuri Nkrumah Stonehall · Stonehall',
                'tax_number' => 'Addis Ababa Tax number 2',
                'last_cost' => 2086.00,
                'lead_days' => 59,
                'next_delivery' => '2026-12-27',
                'contract_until' => '2026-12-27'
            ]
        );
        DrivingSchoolOpsSupply::query()->updateOrCreate(
            ['warehouse_name' => 'Driving School supply 3 · Kofi Mensah Stonehall · Stonehall'],
            [
                'warehouse_name' => 'Driving School supply 3 · Kofi Mensah Stonehall · Stonehall',
                'tax_number' => 'Addis Ababa Tax number 3',
                'last_cost' => 2110.00,
                'lead_days' => 64,
                'next_delivery' => '2026-12-01',
                'contract_until' => '2026-12-01'
            ]
        );
        DrivingSchoolOpsSupply::query()->updateOrCreate(
            ['warehouse_name' => 'Driving School supply 4 · Ayo Nkrumah Stonehall · Stonehall'],
            [
                'warehouse_name' => 'Driving School supply 4 · Ayo Nkrumah Stonehall · Stonehall',
                'tax_number' => 'Addis Ababa Tax number 4',
                'last_cost' => 2134.00,
                'lead_days' => 69,
                'next_delivery' => '2026-12-02',
                'contract_until' => '2026-12-02'
            ]
        );
        DrivingSchoolOpsDiary::query()->updateOrCreate(
            ['location_name' => 'Driving School diary 1 · Imani Mensah Stonehall · Stonehall'],
            [
                'location_name' => 'Driving School diary 1 · Imani Mensah Stonehall · Stonehall',
                'follow_up_on' => '2026-12-26',
                'attachment_ref' => 'Addis Ababa File reference 1',
                'minutes_spent' => 54,
                'next_step' => 'Addis Ababa Next step 1',
                'diary_note' => 'Driving School diary 1 · Imani Mensah Stonehall · Stonehall is a local business row for Stonehall in Addis Ababa, Ethiopia. The amount on this row is 2073.00 ETB. It belongs on the Diary · Stonehall book and is not reused by another application.'
            ]
        );
        DrivingSchoolOpsDiary::query()->updateOrCreate(
            ['location_name' => 'Driving School diary 2 · Thabo Nkrumah Stonehall · Stonehall'],
            [
                'location_name' => 'Driving School diary 2 · Thabo Nkrumah Stonehall · Stonehall',
                'follow_up_on' => '2026-12-27',
                'attachment_ref' => 'Addis Ababa File reference 2',
                'minutes_spent' => 59,
                'next_step' => 'Addis Ababa Next step 2',
                'diary_note' => 'Driving School diary 2 · Thabo Nkrumah Stonehall · Stonehall is a local business row for Stonehall in Addis Ababa, Ethiopia. The amount on this row is 2097.00 ETB. It belongs on the Diary · Stonehall book and is not reused by another application.'
            ]
        );
        DrivingSchoolOpsDiary::query()->updateOrCreate(
            ['location_name' => 'Driving School diary 3 · Nia Mensah Stonehall · Stonehall'],
            [
                'location_name' => 'Driving School diary 3 · Nia Mensah Stonehall · Stonehall',
                'follow_up_on' => '2026-12-01',
                'attachment_ref' => 'Addis Ababa File reference 3',
                'minutes_spent' => 64,
                'next_step' => 'Addis Ababa Next step 3',
                'diary_note' => 'Driving School diary 3 · Nia Mensah Stonehall · Stonehall is a local business row for Stonehall in Addis Ababa, Ethiopia. The amount on this row is 2121.00 ETB. It belongs on the Diary · Stonehall book and is not reused by another application.'
            ]
        );
        DrivingSchoolOpsDiary::query()->updateOrCreate(
            ['location_name' => 'Driving School diary 4 · Sefu Nkrumah Stonehall · Stonehall'],
            [
                'location_name' => 'Driving School diary 4 · Sefu Nkrumah Stonehall · Stonehall',
                'follow_up_on' => '2026-12-02',
                'attachment_ref' => 'Addis Ababa File reference 4',
                'minutes_spent' => 69,
                'next_step' => 'Addis Ababa Next step 4',
                'diary_note' => 'Driving School diary 4 · Sefu Nkrumah Stonehall · Stonehall is a local business row for Stonehall in Addis Ababa, Ethiopia. The amount on this row is 2145.00 ETB. It belongs on the Diary · Stonehall book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'driving-school-ops-open'],
            [
                'title' => 'How Stonehall opens Driving School',
                'excerpt' => 'Addis Ababa is where Stonehall put Driving School. The desk covers the sale, the work, the stock, and the staff rota.',
                'body' => 'Stonehall in Addis Ababa runs Driving School from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'driving-school-ops-monday'],
            [
                'title' => 'Driving School Monday checklist',
                'category' => 'local business',
                'body' => 'Open Driving School, then Money · Stonehall, then Diary · Stonehall. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
