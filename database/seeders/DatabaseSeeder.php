<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\RetailQuoteGeneratorRecord;
use App\Models\RetailQuoteGeneratorParty;
use App\Models\RetailQuoteGeneratorCash;
use App\Models\RetailQuoteGeneratorCrew;
use App\Models\RetailQuoteGeneratorSupply;
use App\Models\RetailQuoteGeneratorDiary;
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
                'name' => 'Mapleworks Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+4400000059',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@retail-quote-generator.test'],
            [
                'name' => 'Elena Costa Mapleworks',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+44000000591',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@retail-quote-generator.test'],
            [
                'name' => 'Jonas Moreau Mapleworks',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+44000000592',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Mapleworks',
            'legal_name' => 'Mapleworks Retail Quote Generator',
            'tagline' => 'Retail Quote Generator in London',
            'brand_color' => '#be123c',
            'logo_path' => 'brand/logo.svg',
            'country' => 'United Kingdom',
            'city' => 'London',
            'currency' => 'GBP',
            'address' => '159 High Street, London, United Kingdom',
            'timezone' => 'Europe/London',
            'locale' => 'en_GB',
            'company_phone' => '+4400000059',
            'company_email' => 'hello@retail-quote-generator.test',
            'whatsapp' => '4400000059',
            'service_area' => 'London, United Kingdom',
            'tax_name' => 'VAT',
            'tax_rate' => '20',
            'invoice_prefix' => 'MAPL-0059',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                RetailQuoteGeneratorRecord::query()->updateOrCreate(
            ['quote_no' => 'Retail Quote Generator record 1 · Elena Costa Mapleworks · Mapleworks'],
            [
                'quote_no' => 'Retail Quote Generator record 1 · Elena Costa Mapleworks · Mapleworks',
                'prospect_name' => 'Elena Costa Mapleworks',
                'valid_until' => '2026-12-06',
                'quote_state' => 'draft',
                'follow_up_on' => '2026-12-06',
                'condition_note' => 'Retail Quote Generator record 1 · Elena Costa Mapleworks · Mapleworks is a retail row for Mapleworks in London, United Kingdom. The amount on this row is 1161.00 GBP. It belongs on the Retail Quote Generator book and is not reused by another application.'
            ]
        );
        RetailQuoteGeneratorRecord::query()->updateOrCreate(
            ['quote_no' => 'Retail Quote Generator record 2 · Jonas Moreau Mapleworks · Mapleworks'],
            [
                'quote_no' => 'Retail Quote Generator record 2 · Jonas Moreau Mapleworks · Mapleworks',
                'prospect_name' => 'Jonas Moreau Mapleworks',
                'valid_until' => '2026-12-07',
                'quote_state' => 'sent',
                'follow_up_on' => '2026-12-07',
                'condition_note' => 'Retail Quote Generator record 2 · Jonas Moreau Mapleworks · Mapleworks is a retail row for Mapleworks in London, United Kingdom. The amount on this row is 1185.00 GBP. It belongs on the Retail Quote Generator book and is not reused by another application.'
            ]
        );
        RetailQuoteGeneratorRecord::query()->updateOrCreate(
            ['quote_no' => 'Retail Quote Generator record 3 · Ines Costa Mapleworks · Mapleworks'],
            [
                'quote_no' => 'Retail Quote Generator record 3 · Ines Costa Mapleworks · Mapleworks',
                'prospect_name' => 'Ines Costa Mapleworks',
                'valid_until' => '2026-12-08',
                'quote_state' => 'accepted',
                'follow_up_on' => '2026-12-08',
                'condition_note' => 'Retail Quote Generator record 3 · Ines Costa Mapleworks · Mapleworks is a retail row for Mapleworks in London, United Kingdom. The amount on this row is 1209.00 GBP. It belongs on the Retail Quote Generator book and is not reused by another application.'
            ]
        );
        RetailQuoteGeneratorRecord::query()->updateOrCreate(
            ['quote_no' => 'Retail Quote Generator record 4 · Hugo Moreau Mapleworks · Mapleworks'],
            [
                'quote_no' => 'Retail Quote Generator record 4 · Hugo Moreau Mapleworks · Mapleworks',
                'prospect_name' => 'Hugo Moreau Mapleworks',
                'valid_until' => '2026-12-09',
                'quote_state' => 'lost',
                'follow_up_on' => '2026-12-09',
                'condition_note' => 'Retail Quote Generator record 4 · Hugo Moreau Mapleworks · Mapleworks is a retail row for Mapleworks in London, United Kingdom. The amount on this row is 1233.00 GBP. It belongs on the Retail Quote Generator book and is not reused by another application.'
            ]
        );
        RetailQuoteGeneratorParty::query()->updateOrCreate(
            ['shopper_name' => 'Retail Quote Generator party 1 · Greta Costa Mapleworks · Mapleworks'],
            [
                'shopper_name' => 'Retail Quote Generator party 1 · Greta Costa Mapleworks · Mapleworks',
                'loyalty_code' => 'London Loyalty code 1',
                'visit_count' => 61,
                'last_visit_on' => '2026-12-06',
                'city_name' => 'Greta Costa Mapleworks',
                'renewal_on' => '2026-12-06'
            ]
        );
        RetailQuoteGeneratorParty::query()->updateOrCreate(
            ['shopper_name' => 'Retail Quote Generator party 2 · Luca Moreau Mapleworks · Mapleworks'],
            [
                'shopper_name' => 'Retail Quote Generator party 2 · Luca Moreau Mapleworks · Mapleworks',
                'loyalty_code' => 'London Loyalty code 2',
                'visit_count' => 66,
                'last_visit_on' => '2026-12-07',
                'city_name' => 'Luca Moreau Mapleworks',
                'renewal_on' => '2026-12-07'
            ]
        );
        RetailQuoteGeneratorParty::query()->updateOrCreate(
            ['shopper_name' => 'Retail Quote Generator party 3 · Freya Costa Mapleworks · Mapleworks'],
            [
                'shopper_name' => 'Retail Quote Generator party 3 · Freya Costa Mapleworks · Mapleworks',
                'loyalty_code' => 'London Loyalty code 3',
                'visit_count' => 71,
                'last_visit_on' => '2026-12-08',
                'city_name' => 'Freya Costa Mapleworks',
                'renewal_on' => '2026-12-08'
            ]
        );
        RetailQuoteGeneratorParty::query()->updateOrCreate(
            ['shopper_name' => 'Retail Quote Generator party 4 · Mateo Moreau Mapleworks · Mapleworks'],
            [
                'shopper_name' => 'Retail Quote Generator party 4 · Mateo Moreau Mapleworks · Mapleworks',
                'loyalty_code' => 'London Loyalty code 4',
                'visit_count' => 76,
                'last_visit_on' => '2026-12-09',
                'city_name' => 'Mateo Moreau Mapleworks',
                'renewal_on' => '2026-12-09'
            ]
        );
        RetailQuoteGeneratorCash::query()->updateOrCreate(
            ['money_title' => 'Retail Quote Generator cash 1 · Clara Costa Mapleworks · Mapleworks'],
            [
                'money_title' => 'Retail Quote Generator cash 1 · Clara Costa Mapleworks · Mapleworks',
                'issued_on' => '2026-12-06',
                'net_amount' => 1183.00,
                'tax_amount' => 1183.00,
                'reference_code' => 'London Reference 1',
                'late_fee' => 1183.00
            ]
        );
        RetailQuoteGeneratorCash::query()->updateOrCreate(
            ['money_title' => 'Retail Quote Generator cash 2 · Soren Moreau Mapleworks · Mapleworks'],
            [
                'money_title' => 'Retail Quote Generator cash 2 · Soren Moreau Mapleworks · Mapleworks',
                'issued_on' => '2026-12-07',
                'net_amount' => 1207.00,
                'tax_amount' => 1207.00,
                'reference_code' => 'London Reference 2',
                'late_fee' => 1207.00
            ]
        );
        RetailQuoteGeneratorCash::query()->updateOrCreate(
            ['money_title' => 'Retail Quote Generator cash 3 · Petra Costa Mapleworks · Mapleworks'],
            [
                'money_title' => 'Retail Quote Generator cash 3 · Petra Costa Mapleworks · Mapleworks',
                'issued_on' => '2026-12-08',
                'net_amount' => 1231.00,
                'tax_amount' => 1231.00,
                'reference_code' => 'London Reference 3',
                'late_fee' => 1231.00
            ]
        );
        RetailQuoteGeneratorCash::query()->updateOrCreate(
            ['money_title' => 'Retail Quote Generator cash 4 · Nolan Moreau Mapleworks · Mapleworks'],
            [
                'money_title' => 'Retail Quote Generator cash 4 · Nolan Moreau Mapleworks · Mapleworks',
                'issued_on' => '2026-12-09',
                'net_amount' => 1255.00,
                'tax_amount' => 1255.00,
                'reference_code' => 'London Reference 4',
                'late_fee' => 1255.00
            ]
        );
        RetailQuoteGeneratorCrew::query()->updateOrCreate(
            ['crew_name' => 'Retail Quote Generator crew 1 · Elena Costa Mapleworks · Mapleworks'],
            [
                'crew_name' => 'Retail Quote Generator crew 1 · Elena Costa Mapleworks · Mapleworks',
                'shift_name' => 'open',
                'phone_no' => 'London Phone 1',
                'overtime_ok' => true,
                'crew_note' => 'Retail Quote Generator crew 1 · Elena Costa Mapleworks · Mapleworks is a retail row for Mapleworks in London, United Kingdom. The amount on this row is 1194.00 GBP. It belongs on the Crew · London book and is not reused by another application.',
                'emergency_name' => 'Elena Costa Mapleworks'
            ]
        );
        RetailQuoteGeneratorCrew::query()->updateOrCreate(
            ['crew_name' => 'Retail Quote Generator crew 2 · Jonas Moreau Mapleworks · Mapleworks'],
            [
                'crew_name' => 'Retail Quote Generator crew 2 · Jonas Moreau Mapleworks · Mapleworks',
                'shift_name' => 'mid',
                'phone_no' => 'London Phone 2',
                'overtime_ok' => false,
                'crew_note' => 'Retail Quote Generator crew 2 · Jonas Moreau Mapleworks · Mapleworks is a retail row for Mapleworks in London, United Kingdom. The amount on this row is 1218.00 GBP. It belongs on the Crew · London book and is not reused by another application.',
                'emergency_name' => 'Jonas Moreau Mapleworks'
            ]
        );
        RetailQuoteGeneratorCrew::query()->updateOrCreate(
            ['crew_name' => 'Retail Quote Generator crew 3 · Ines Costa Mapleworks · Mapleworks'],
            [
                'crew_name' => 'Retail Quote Generator crew 3 · Ines Costa Mapleworks · Mapleworks',
                'shift_name' => 'close',
                'phone_no' => 'London Phone 3',
                'overtime_ok' => true,
                'crew_note' => 'Retail Quote Generator crew 3 · Ines Costa Mapleworks · Mapleworks is a retail row for Mapleworks in London, United Kingdom. The amount on this row is 1242.00 GBP. It belongs on the Crew · London book and is not reused by another application.',
                'emergency_name' => 'Ines Costa Mapleworks'
            ]
        );
        RetailQuoteGeneratorCrew::query()->updateOrCreate(
            ['crew_name' => 'Retail Quote Generator crew 4 · Hugo Moreau Mapleworks · Mapleworks'],
            [
                'crew_name' => 'Retail Quote Generator crew 4 · Hugo Moreau Mapleworks · Mapleworks',
                'shift_name' => 'night',
                'phone_no' => 'London Phone 4',
                'overtime_ok' => false,
                'crew_note' => 'Retail Quote Generator crew 4 · Hugo Moreau Mapleworks · Mapleworks is a retail row for Mapleworks in London, United Kingdom. The amount on this row is 1266.00 GBP. It belongs on the Crew · London book and is not reused by another application.',
                'emergency_name' => 'Hugo Moreau Mapleworks'
            ]
        );
        RetailQuoteGeneratorSupply::query()->updateOrCreate(
            ['supplier_name' => 'Retail Quote Generator supply 1 · Greta Costa Mapleworks · Mapleworks'],
            [
                'supplier_name' => 'Retail Quote Generator supply 1 · Greta Costa Mapleworks · Mapleworks',
                'sku_code' => 'London Supplier SKU 1',
                'next_delivery' => '2026-12-06',
                'preferred' => true,
                'contact_name' => 'Greta Costa Mapleworks',
                'supply_note' => 'Retail Quote Generator supply 1 · Greta Costa Mapleworks · Mapleworks is a retail row for Mapleworks in London, United Kingdom. The amount on this row is 1205.00 GBP. It belongs on the Suppliers · Retail Quote Generator book and is not reused by another application.'
            ]
        );
        RetailQuoteGeneratorSupply::query()->updateOrCreate(
            ['supplier_name' => 'Retail Quote Generator supply 2 · Luca Moreau Mapleworks · Mapleworks'],
            [
                'supplier_name' => 'Retail Quote Generator supply 2 · Luca Moreau Mapleworks · Mapleworks',
                'sku_code' => 'London Supplier SKU 2',
                'next_delivery' => '2026-12-07',
                'preferred' => false,
                'contact_name' => 'Luca Moreau Mapleworks',
                'supply_note' => 'Retail Quote Generator supply 2 · Luca Moreau Mapleworks · Mapleworks is a retail row for Mapleworks in London, United Kingdom. The amount on this row is 1229.00 GBP. It belongs on the Suppliers · Retail Quote Generator book and is not reused by another application.'
            ]
        );
        RetailQuoteGeneratorSupply::query()->updateOrCreate(
            ['supplier_name' => 'Retail Quote Generator supply 3 · Freya Costa Mapleworks · Mapleworks'],
            [
                'supplier_name' => 'Retail Quote Generator supply 3 · Freya Costa Mapleworks · Mapleworks',
                'sku_code' => 'London Supplier SKU 3',
                'next_delivery' => '2026-12-08',
                'preferred' => true,
                'contact_name' => 'Freya Costa Mapleworks',
                'supply_note' => 'Retail Quote Generator supply 3 · Freya Costa Mapleworks · Mapleworks is a retail row for Mapleworks in London, United Kingdom. The amount on this row is 1253.00 GBP. It belongs on the Suppliers · Retail Quote Generator book and is not reused by another application.'
            ]
        );
        RetailQuoteGeneratorSupply::query()->updateOrCreate(
            ['supplier_name' => 'Retail Quote Generator supply 4 · Mateo Moreau Mapleworks · Mapleworks'],
            [
                'supplier_name' => 'Retail Quote Generator supply 4 · Mateo Moreau Mapleworks · Mapleworks',
                'sku_code' => 'London Supplier SKU 4',
                'next_delivery' => '2026-12-09',
                'preferred' => false,
                'contact_name' => 'Mateo Moreau Mapleworks',
                'supply_note' => 'Retail Quote Generator supply 4 · Mateo Moreau Mapleworks · Mapleworks is a retail row for Mapleworks in London, United Kingdom. The amount on this row is 1277.00 GBP. It belongs on the Suppliers · Retail Quote Generator book and is not reused by another application.'
            ]
        );
        RetailQuoteGeneratorDiary::query()->updateOrCreate(
            ['entry_title' => 'Retail Quote Generator diary 1 · Clara Costa Mapleworks · Mapleworks'],
            [
                'entry_title' => 'Retail Quote Generator diary 1 · Clara Costa Mapleworks · Mapleworks',
                'happened_at' => '2026-12-06 08:15:00',
                'entry_body' => 'Retail Quote Generator diary 1 · Clara Costa Mapleworks · Mapleworks is a retail row for Mapleworks in London, United Kingdom. The amount on this row is 1216.00 GBP. It belongs on the Diary · Mapleworks book and is not reused by another application.',
                'minutes_spent' => 61,
                'next_step' => 'London Next step 1',
                'diary_note' => 'Retail Quote Generator diary 1 · Clara Costa Mapleworks · Mapleworks is a retail row for Mapleworks in London, United Kingdom. The amount on this row is 1216.00 GBP. It belongs on the Diary · Mapleworks book and is not reused by another application.'
            ]
        );
        RetailQuoteGeneratorDiary::query()->updateOrCreate(
            ['entry_title' => 'Retail Quote Generator diary 2 · Soren Moreau Mapleworks · Mapleworks'],
            [
                'entry_title' => 'Retail Quote Generator diary 2 · Soren Moreau Mapleworks · Mapleworks',
                'happened_at' => '2026-12-07 09:15:00',
                'entry_body' => 'Retail Quote Generator diary 2 · Soren Moreau Mapleworks · Mapleworks is a retail row for Mapleworks in London, United Kingdom. The amount on this row is 1240.00 GBP. It belongs on the Diary · Mapleworks book and is not reused by another application.',
                'minutes_spent' => 66,
                'next_step' => 'London Next step 2',
                'diary_note' => 'Retail Quote Generator diary 2 · Soren Moreau Mapleworks · Mapleworks is a retail row for Mapleworks in London, United Kingdom. The amount on this row is 1240.00 GBP. It belongs on the Diary · Mapleworks book and is not reused by another application.'
            ]
        );
        RetailQuoteGeneratorDiary::query()->updateOrCreate(
            ['entry_title' => 'Retail Quote Generator diary 3 · Petra Costa Mapleworks · Mapleworks'],
            [
                'entry_title' => 'Retail Quote Generator diary 3 · Petra Costa Mapleworks · Mapleworks',
                'happened_at' => '2026-12-08 10:15:00',
                'entry_body' => 'Retail Quote Generator diary 3 · Petra Costa Mapleworks · Mapleworks is a retail row for Mapleworks in London, United Kingdom. The amount on this row is 1264.00 GBP. It belongs on the Diary · Mapleworks book and is not reused by another application.',
                'minutes_spent' => 71,
                'next_step' => 'London Next step 3',
                'diary_note' => 'Retail Quote Generator diary 3 · Petra Costa Mapleworks · Mapleworks is a retail row for Mapleworks in London, United Kingdom. The amount on this row is 1264.00 GBP. It belongs on the Diary · Mapleworks book and is not reused by another application.'
            ]
        );
        RetailQuoteGeneratorDiary::query()->updateOrCreate(
            ['entry_title' => 'Retail Quote Generator diary 4 · Nolan Moreau Mapleworks · Mapleworks'],
            [
                'entry_title' => 'Retail Quote Generator diary 4 · Nolan Moreau Mapleworks · Mapleworks',
                'happened_at' => '2026-12-09 11:15:00',
                'entry_body' => 'Retail Quote Generator diary 4 · Nolan Moreau Mapleworks · Mapleworks is a retail row for Mapleworks in London, United Kingdom. The amount on this row is 1288.00 GBP. It belongs on the Diary · Mapleworks book and is not reused by another application.',
                'minutes_spent' => 76,
                'next_step' => 'London Next step 4',
                'diary_note' => 'Retail Quote Generator diary 4 · Nolan Moreau Mapleworks · Mapleworks is a retail row for Mapleworks in London, United Kingdom. The amount on this row is 1288.00 GBP. It belongs on the Diary · Mapleworks book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'retail-quote-generator-open'],
            [
                'title' => 'How Mapleworks opens Retail Quote Generator',
                'excerpt' => 'Mapleworks keeps Retail Quote Generator on one screen so a retail team in London can see jobs, stock, and cash together.',
                'body' => 'Mapleworks in London runs Retail Quote Generator from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'retail-quote-generator-monday'],
            [
                'title' => 'Retail Quote Generator Monday checklist',
                'category' => 'retail',
                'body' => 'Open Retail Quote Generator, then Money · Mapleworks, then Diary · Mapleworks. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
