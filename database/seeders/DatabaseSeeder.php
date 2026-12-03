<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\DeliveryRoutePlannerOpsRecord;
use App\Models\DeliveryRoutePlannerOpsParty;
use App\Models\DeliveryRoutePlannerOpsCash;
use App\Models\DeliveryRoutePlannerOpsCrew;
use App\Models\DeliveryRoutePlannerOpsSupply;
use App\Models\DeliveryRoutePlannerOpsDiary;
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
                'name' => 'Lumenline Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+6000000454',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@delivery-route-planner-ops.test'],
            [
                'name' => 'Hana Chen Lumenline',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+60000004541',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@delivery-route-planner-ops.test'],
            [
                'name' => 'Kenji Wong Lumenline',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+60000004542',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Lumenline',
            'legal_name' => 'Lumenline Delivery Route Planner',
            'tagline' => 'Delivery Route Planner in Penang',
            'brand_color' => '#0e7490',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Malaysia',
            'city' => 'Penang',
            'currency' => 'MYR',
            'address' => '554 George Town, Penang, Malaysia',
            'timezone' => 'Asia/Kuala_Lumpur',
            'locale' => 'en_MY',
            'company_phone' => '+6000000454',
            'company_email' => 'hello@delivery-route-planner-ops.test',
            'whatsapp' => '6000000454',
            'service_area' => 'Penang, Malaysia',
            'tax_name' => 'SST',
            'tax_rate' => '8',
            'invoice_prefix' => 'LUME-0454',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                DeliveryRoutePlannerOpsRecord::query()->updateOrCreate(
            ['stop_name' => 'Delivery Route Planner record 1 · Hana Chen Lumenline · Lumenline'],
            [
                'stop_name' => 'Delivery Route Planner record 1 · Hana Chen Lumenline · Lumenline',
                'route_code' => 'Penang Route 1',
                'stop_seq' => 6,
                'trip_cost' => 3866.00,
                'departed_at' => '2026-12-23 08:15:00',
                'condition_note' => 'Delivery Route Planner record 1 · Hana Chen Lumenline · Lumenline is a transport row for Lumenline in Penang, Malaysia. The amount on this row is 3866.00 MYR. It belongs on the Delivery Route Planner book and is not reused by another application.'
            ]
        );
        DeliveryRoutePlannerOpsRecord::query()->updateOrCreate(
            ['stop_name' => 'Delivery Route Planner record 2 · Kenji Wong Lumenline · Lumenline'],
            [
                'stop_name' => 'Delivery Route Planner record 2 · Kenji Wong Lumenline · Lumenline',
                'route_code' => 'Penang Route 2',
                'stop_seq' => 11,
                'trip_cost' => 3890.00,
                'departed_at' => '2026-12-24 09:15:00',
                'condition_note' => 'Delivery Route Planner record 2 · Kenji Wong Lumenline · Lumenline is a transport row for Lumenline in Penang, Malaysia. The amount on this row is 3890.00 MYR. It belongs on the Delivery Route Planner book and is not reused by another application.'
            ]
        );
        DeliveryRoutePlannerOpsRecord::query()->updateOrCreate(
            ['stop_name' => 'Delivery Route Planner record 3 · Mei Chen Lumenline · Lumenline'],
            [
                'stop_name' => 'Delivery Route Planner record 3 · Mei Chen Lumenline · Lumenline',
                'route_code' => 'Penang Route 3',
                'stop_seq' => 16,
                'trip_cost' => 3914.00,
                'departed_at' => '2026-12-25 10:15:00',
                'condition_note' => 'Delivery Route Planner record 3 · Mei Chen Lumenline · Lumenline is a transport row for Lumenline in Penang, Malaysia. The amount on this row is 3914.00 MYR. It belongs on the Delivery Route Planner book and is not reused by another application.'
            ]
        );
        DeliveryRoutePlannerOpsRecord::query()->updateOrCreate(
            ['stop_name' => 'Delivery Route Planner record 4 · Sora Wong Lumenline · Lumenline'],
            [
                'stop_name' => 'Delivery Route Planner record 4 · Sora Wong Lumenline · Lumenline',
                'route_code' => 'Penang Route 4',
                'stop_seq' => 21,
                'trip_cost' => 3938.00,
                'departed_at' => '2026-12-26 11:15:00',
                'condition_note' => 'Delivery Route Planner record 4 · Sora Wong Lumenline · Lumenline is a transport row for Lumenline in Penang, Malaysia. The amount on this row is 3938.00 MYR. It belongs on the Delivery Route Planner book and is not reused by another application.'
            ]
        );
        DeliveryRoutePlannerOpsParty::query()->updateOrCreate(
            ['account_name' => 'Delivery Route Planner party 1 · Minh Chen Lumenline · Lumenline'],
            [
                'account_name' => 'Delivery Route Planner party 1 · Minh Chen Lumenline · Lumenline',
                'contact_name' => 'Minh Chen Lumenline',
                'credit_ok' => true,
                'reference_code' => 'Penang Reference 1',
                'owner_name' => 'Minh Chen Lumenline',
                'handler_name' => 'Minh Chen Lumenline'
            ]
        );
        DeliveryRoutePlannerOpsParty::query()->updateOrCreate(
            ['account_name' => 'Delivery Route Planner party 2 · Aya Wong Lumenline · Lumenline'],
            [
                'account_name' => 'Delivery Route Planner party 2 · Aya Wong Lumenline · Lumenline',
                'contact_name' => 'Aya Wong Lumenline',
                'credit_ok' => false,
                'reference_code' => 'Penang Reference 2',
                'owner_name' => 'Aya Wong Lumenline',
                'handler_name' => 'Aya Wong Lumenline'
            ]
        );
        DeliveryRoutePlannerOpsParty::query()->updateOrCreate(
            ['account_name' => 'Delivery Route Planner party 3 · Wei Chen Lumenline · Lumenline'],
            [
                'account_name' => 'Delivery Route Planner party 3 · Wei Chen Lumenline · Lumenline',
                'contact_name' => 'Wei Chen Lumenline',
                'credit_ok' => true,
                'reference_code' => 'Penang Reference 3',
                'owner_name' => 'Wei Chen Lumenline',
                'handler_name' => 'Wei Chen Lumenline'
            ]
        );
        DeliveryRoutePlannerOpsParty::query()->updateOrCreate(
            ['account_name' => 'Delivery Route Planner party 4 · Haruto Wong Lumenline · Lumenline'],
            [
                'account_name' => 'Delivery Route Planner party 4 · Haruto Wong Lumenline · Lumenline',
                'contact_name' => 'Haruto Wong Lumenline',
                'credit_ok' => false,
                'reference_code' => 'Penang Reference 4',
                'owner_name' => 'Haruto Wong Lumenline',
                'handler_name' => 'Haruto Wong Lumenline'
            ]
        );
        DeliveryRoutePlannerOpsCash::query()->updateOrCreate(
            ['reference_code' => 'Delivery Route Planner cash 1 · Linh Chen Lumenline · Lumenline'],
            [
                'reference_code' => 'Delivery Route Planner cash 1 · Linh Chen Lumenline · Lumenline',
                'chase_on' => '2026-12-23',
                'receipt_sent' => true,
                'late_fee' => 3888.00,
                'money_note' => 'Delivery Route Planner cash 1 · Linh Chen Lumenline · Lumenline is a transport row for Lumenline in Penang, Malaysia. The amount on this row is 3888.00 MYR. It belongs on the Money · Lumenline book and is not reused by another application.',
                'method_name' => 'cash'
            ]
        );
        DeliveryRoutePlannerOpsCash::query()->updateOrCreate(
            ['reference_code' => 'Delivery Route Planner cash 2 · Jiwoo Wong Lumenline · Lumenline'],
            [
                'reference_code' => 'Delivery Route Planner cash 2 · Jiwoo Wong Lumenline · Lumenline',
                'chase_on' => '2026-12-24',
                'receipt_sent' => false,
                'late_fee' => 3912.00,
                'money_note' => 'Delivery Route Planner cash 2 · Jiwoo Wong Lumenline · Lumenline is a transport row for Lumenline in Penang, Malaysia. The amount on this row is 3912.00 MYR. It belongs on the Money · Lumenline book and is not reused by another application.',
                'method_name' => 'card'
            ]
        );
        DeliveryRoutePlannerOpsCash::query()->updateOrCreate(
            ['reference_code' => 'Delivery Route Planner cash 3 · An Chen Lumenline · Lumenline'],
            [
                'reference_code' => 'Delivery Route Planner cash 3 · An Chen Lumenline · Lumenline',
                'chase_on' => '2026-12-25',
                'receipt_sent' => true,
                'late_fee' => 3936.00,
                'money_note' => 'Delivery Route Planner cash 3 · An Chen Lumenline · Lumenline is a transport row for Lumenline in Penang, Malaysia. The amount on this row is 3936.00 MYR. It belongs on the Money · Lumenline book and is not reused by another application.',
                'method_name' => 'transfer'
            ]
        );
        DeliveryRoutePlannerOpsCash::query()->updateOrCreate(
            ['reference_code' => 'Delivery Route Planner cash 4 · Riku Wong Lumenline · Lumenline'],
            [
                'reference_code' => 'Delivery Route Planner cash 4 · Riku Wong Lumenline · Lumenline',
                'chase_on' => '2026-12-26',
                'receipt_sent' => false,
                'late_fee' => 3960.00,
                'money_note' => 'Delivery Route Planner cash 4 · Riku Wong Lumenline · Lumenline is a transport row for Lumenline in Penang, Malaysia. The amount on this row is 3960.00 MYR. It belongs on the Money · Lumenline book and is not reused by another application.',
                'method_name' => 'credit'
            ]
        );
        DeliveryRoutePlannerOpsCrew::query()->updateOrCreate(
            ['crew_name' => 'Delivery Route Planner crew 1 · Hana Chen Lumenline · Lumenline'],
            [
                'crew_name' => 'Delivery Route Planner crew 1 · Hana Chen Lumenline · Lumenline',
                'role_title' => 'Penang Role title 1',
                'shift_name' => 'open',
                'phone_no' => 'Penang Phone 1',
                'active_crew' => true,
                'skill_name' => 'Hana Chen Lumenline'
            ]
        );
        DeliveryRoutePlannerOpsCrew::query()->updateOrCreate(
            ['crew_name' => 'Delivery Route Planner crew 2 · Kenji Wong Lumenline · Lumenline'],
            [
                'crew_name' => 'Delivery Route Planner crew 2 · Kenji Wong Lumenline · Lumenline',
                'role_title' => 'Penang Role title 2',
                'shift_name' => 'mid',
                'phone_no' => 'Penang Phone 2',
                'active_crew' => false,
                'skill_name' => 'Kenji Wong Lumenline'
            ]
        );
        DeliveryRoutePlannerOpsCrew::query()->updateOrCreate(
            ['crew_name' => 'Delivery Route Planner crew 3 · Mei Chen Lumenline · Lumenline'],
            [
                'crew_name' => 'Delivery Route Planner crew 3 · Mei Chen Lumenline · Lumenline',
                'role_title' => 'Penang Role title 3',
                'shift_name' => 'close',
                'phone_no' => 'Penang Phone 3',
                'active_crew' => true,
                'skill_name' => 'Mei Chen Lumenline'
            ]
        );
        DeliveryRoutePlannerOpsCrew::query()->updateOrCreate(
            ['crew_name' => 'Delivery Route Planner crew 4 · Sora Wong Lumenline · Lumenline'],
            [
                'crew_name' => 'Delivery Route Planner crew 4 · Sora Wong Lumenline · Lumenline',
                'role_title' => 'Penang Role title 4',
                'shift_name' => 'night',
                'phone_no' => 'Penang Phone 4',
                'active_crew' => false,
                'skill_name' => 'Sora Wong Lumenline'
            ]
        );
        DeliveryRoutePlannerOpsSupply::query()->updateOrCreate(
            ['supplier_name' => 'Delivery Route Planner supply 1 · Minh Chen Lumenline · Lumenline'],
            [
                'supplier_name' => 'Delivery Route Planner supply 1 · Minh Chen Lumenline · Lumenline',
                'item_name' => 'Minh Chen Lumenline',
                'sku_code' => 'Penang Supplier SKU 1',
                'preferred' => true,
                'contract_until' => '2026-12-23',
                'supply_note' => 'Delivery Route Planner supply 1 · Minh Chen Lumenline · Lumenline is a transport row for Lumenline in Penang, Malaysia. The amount on this row is 3910.00 MYR. It belongs on the Suppliers · Delivery Route Planner book and is not reused by another application.'
            ]
        );
        DeliveryRoutePlannerOpsSupply::query()->updateOrCreate(
            ['supplier_name' => 'Delivery Route Planner supply 2 · Aya Wong Lumenline · Lumenline'],
            [
                'supplier_name' => 'Delivery Route Planner supply 2 · Aya Wong Lumenline · Lumenline',
                'item_name' => 'Aya Wong Lumenline',
                'sku_code' => 'Penang Supplier SKU 2',
                'preferred' => false,
                'contract_until' => '2026-12-24',
                'supply_note' => 'Delivery Route Planner supply 2 · Aya Wong Lumenline · Lumenline is a transport row for Lumenline in Penang, Malaysia. The amount on this row is 3934.00 MYR. It belongs on the Suppliers · Delivery Route Planner book and is not reused by another application.'
            ]
        );
        DeliveryRoutePlannerOpsSupply::query()->updateOrCreate(
            ['supplier_name' => 'Delivery Route Planner supply 3 · Wei Chen Lumenline · Lumenline'],
            [
                'supplier_name' => 'Delivery Route Planner supply 3 · Wei Chen Lumenline · Lumenline',
                'item_name' => 'Wei Chen Lumenline',
                'sku_code' => 'Penang Supplier SKU 3',
                'preferred' => true,
                'contract_until' => '2026-12-25',
                'supply_note' => 'Delivery Route Planner supply 3 · Wei Chen Lumenline · Lumenline is a transport row for Lumenline in Penang, Malaysia. The amount on this row is 3958.00 MYR. It belongs on the Suppliers · Delivery Route Planner book and is not reused by another application.'
            ]
        );
        DeliveryRoutePlannerOpsSupply::query()->updateOrCreate(
            ['supplier_name' => 'Delivery Route Planner supply 4 · Haruto Wong Lumenline · Lumenline'],
            [
                'supplier_name' => 'Delivery Route Planner supply 4 · Haruto Wong Lumenline · Lumenline',
                'item_name' => 'Haruto Wong Lumenline',
                'sku_code' => 'Penang Supplier SKU 4',
                'preferred' => false,
                'contract_until' => '2026-12-26',
                'supply_note' => 'Delivery Route Planner supply 4 · Haruto Wong Lumenline · Lumenline is a transport row for Lumenline in Penang, Malaysia. The amount on this row is 3982.00 MYR. It belongs on the Suppliers · Delivery Route Planner book and is not reused by another application.'
            ]
        );
        DeliveryRoutePlannerOpsDiary::query()->updateOrCreate(
            ['entry_title' => 'Delivery Route Planner diary 1 · Linh Chen Lumenline · Lumenline'],
            [
                'entry_title' => 'Delivery Route Planner diary 1 · Linh Chen Lumenline · Lumenline',
                'happened_on' => '2026-12-23',
                'owner_name' => 'Linh Chen Lumenline',
                'follow_up_on' => '2026-12-23',
                'closed_flag' => true,
                'next_step' => 'Penang Next step 1'
            ]
        );
        DeliveryRoutePlannerOpsDiary::query()->updateOrCreate(
            ['entry_title' => 'Delivery Route Planner diary 2 · Jiwoo Wong Lumenline · Lumenline'],
            [
                'entry_title' => 'Delivery Route Planner diary 2 · Jiwoo Wong Lumenline · Lumenline',
                'happened_on' => '2026-12-24',
                'owner_name' => 'Jiwoo Wong Lumenline',
                'follow_up_on' => '2026-12-24',
                'closed_flag' => false,
                'next_step' => 'Penang Next step 2'
            ]
        );
        DeliveryRoutePlannerOpsDiary::query()->updateOrCreate(
            ['entry_title' => 'Delivery Route Planner diary 3 · An Chen Lumenline · Lumenline'],
            [
                'entry_title' => 'Delivery Route Planner diary 3 · An Chen Lumenline · Lumenline',
                'happened_on' => '2026-12-25',
                'owner_name' => 'An Chen Lumenline',
                'follow_up_on' => '2026-12-25',
                'closed_flag' => true,
                'next_step' => 'Penang Next step 3'
            ]
        );
        DeliveryRoutePlannerOpsDiary::query()->updateOrCreate(
            ['entry_title' => 'Delivery Route Planner diary 4 · Riku Wong Lumenline · Lumenline'],
            [
                'entry_title' => 'Delivery Route Planner diary 4 · Riku Wong Lumenline · Lumenline',
                'happened_on' => '2026-12-26',
                'owner_name' => 'Riku Wong Lumenline',
                'follow_up_on' => '2026-12-26',
                'closed_flag' => false,
                'next_step' => 'Penang Next step 4'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'delivery-route-planner-ops-open'],
            [
                'title' => 'How Lumenline opens Delivery Route Planner',
                'excerpt' => 'Penang is where Lumenline put Delivery Route Planner. The desk covers the sale, the work, the stock, and the staff rota.',
                'body' => 'Lumenline in Penang runs Delivery Route Planner from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'delivery-route-planner-ops-monday'],
            [
                'title' => 'Delivery Route Planner Monday checklist',
                'category' => 'transport',
                'body' => 'Open Delivery Route Planner, then Money · Lumenline, then Diary · Lumenline. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
