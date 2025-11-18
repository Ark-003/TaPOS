<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class RatePlansSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();

        DB::table('rate_plans')->insert([
            // ============================
            // COWORKING – WALK-IN
            // ============================

            // Walk-in Student – Per Hour (Php 60)
            [
                'workspace_type_id'        => 2,                   // Coworking Space
                'name'                     => 'Walk-in Student Hourly',
                'billing_type'             => 'hourly',            // e.g. 'hourly' / 'daily' / 'package'
                'customer_category'        => 'walk-in',           // 'walk-in' or 'member'
                'person_category'          => 'student',           // 'student' or 'regular'
                'base_hours'               => 1,
                'base_price'               => 60.00,
                'additional_hour_price'    => 60.00,
                'min_people'               => 1,
                'max_people'               => 1,
                'extra_person_rate_percent'=> 0,
                'wifi_voucher'             => true,
                'wifi_voucher_count'       => 1,
                'wifi_minutes_per_voucher' => 60,                  // 1 hour wifi
                'unlimited_wifi'           => false,
                'is_active'                => true,
                'created_at'               => $now,
                'updated_at'               => $now,
            ],

            // Walk-in Student – Daily (8hrs = Php 450)
            [
                'workspace_type_id'        => 2,
                'name'                     => 'Walk-in Student Daily',
                'billing_type'             => 'daily',
                'customer_category'        => 'walk-in',
                'person_category'          => 'student',
                'base_hours'               => 8,
                'base_price'               => 450.00,
                'additional_hour_price'    => 60.00,              // after 8 hrs, still 60/hr
                'min_people'               => 1,
                'max_people'               => 1,
                'extra_person_rate_percent'=> 0,
                'wifi_voucher'             => true,
                'wifi_voucher_count'       => 1,
                'wifi_minutes_per_voucher' => 8 * 60,
                'unlimited_wifi'           => false,
                'is_active'                => true,
                'created_at'               => $now,
                'updated_at'               => $now,
            ],

            // Walk-in Regular – Per Hour (Php 80)
            [
                'workspace_type_id'        => 2,
                'name'                     => 'Walk-in Regular Hourly',
                'billing_type'             => 'hourly',
                'customer_category'        => 'walk-in',
                'person_category'          => 'regular',
                'base_hours'               => 1,
                'base_price'               => 80.00,
                'additional_hour_price'    => 80.00,
                'min_people'               => 1,
                'max_people'               => 1,
                'extra_person_rate_percent'=> 0,
                'wifi_voucher'             => true,
                'wifi_voucher_count'       => 1,
                'wifi_minutes_per_voucher' => 60,
                'unlimited_wifi'           => false,
                'is_active'                => true,
                'created_at'               => $now,
                'updated_at'               => $now,
            ],

            // Walk-in Regular – Daily (8hrs = Php 600)
            [
                'workspace_type_id'        => 2,
                'name'                     => 'Walk-in Regular Daily',
                'billing_type'             => 'daily',
                'customer_category'        => 'walk-in',
                'person_category'          => 'regular',
                'base_hours'               => 8,
                'base_price'               => 600.00,
                'additional_hour_price'    => 80.00,
                'min_people'               => 1,
                'max_people'               => 1,
                'extra_person_rate_percent'=> 0,
                'wifi_voucher'             => true,
                'wifi_voucher_count'       => 1,
                'wifi_minutes_per_voucher' => 8 * 60,
                'unlimited_wifi'           => false,
                'is_active'                => true,
                'created_at'               => $now,
                'updated_at'               => $now,
            ],

            // ============================
            // COWORKING – MEMBERS
            // ============================

            // Member Student – Per Hour (Php 50)
            [
                'workspace_type_id'        => 2,
                'name'                     => 'Member Student Hourly',
                'billing_type'             => 'hourly',
                'customer_category'        => 'member',
                'person_category'          => 'student',
                'base_hours'               => 1,
                'base_price'               => 50.00,
                'additional_hour_price'    => 50.00,
                'min_people'               => 1,
                'max_people'               => 1,
                'extra_person_rate_percent'=> 0,
                'wifi_voucher'             => true,
                'wifi_voucher_count'       => 1,
                'wifi_minutes_per_voucher' => 60,
                'unlimited_wifi'           => false,
                'is_active'                => true,
                'created_at'               => $now,
                'updated_at'               => $now,
            ],

            // Member Student – Daily (8hrs = Php 360)
            [
                'workspace_type_id'        => 2,
                'name'                     => 'Member Student Daily',
                'billing_type'             => 'daily',
                'customer_category'        => 'member',
                'person_category'          => 'student',
                'base_hours'               => 8,
                'base_price'               => 360.00,
                'additional_hour_price'    => 50.00,
                'min_people'               => 1,
                'max_people'               => 1,
                'extra_person_rate_percent'=> 0,
                'wifi_voucher'             => true,
                'wifi_voucher_count'       => 1,
                'wifi_minutes_per_voucher' => 8 * 60,
                'unlimited_wifi'           => false,
                'is_active'                => true,
                'created_at'               => $now,
                'updated_at'               => $now,
            ],

            // Member Regular – Per Hour (Php 65)
            [
                'workspace_type_id'        => 2,
                'name'                     => 'Member Regular Hourly',
                'billing_type'             => 'hourly',
                'customer_category'        => 'member',
                'person_category'          => 'regular',
                'base_hours'               => 1,
                'base_price'               => 65.00,
                'additional_hour_price'    => 65.00,
                'min_people'               => 1,
                'max_people'               => 1,
                'extra_person_rate_percent'=> 0,
                'wifi_voucher'             => true,
                'wifi_voucher_count'       => 1,
                'wifi_minutes_per_voucher' => 60,
                'unlimited_wifi'           => false,
                'is_active'                => true,
                'created_at'               => $now,
                'updated_at'               => $now,
            ],

            // Member Regular – Daily (8hrs = Php 480)
            [
                'workspace_type_id'        => 2,
                'name'                     => 'Member Regular Daily',
                'billing_type'             => 'daily',
                'customer_category'        => 'member',
                'person_category'          => 'regular',
                'base_hours'               => 8,
                'base_price'               => 480.00,
                'additional_hour_price'    => 65.00,
                'min_people'               => 1,
                'max_people'               => 1,
                'extra_person_rate_percent'=> 0,
                'wifi_voucher'             => true,
                'wifi_voucher_count'       => 1,
                'wifi_minutes_per_voucher' => 8 * 60,
                'unlimited_wifi'           => false,
                'is_active'                => true,
                'created_at'               => $now,
                'updated_at'               => $now,
            ],

            // ============================
            // PRIVATE ROOMS
            // ============================

            // Discussion Room – First hour 500, additional 100/hr, good for 6 pax
            [
                'workspace_type_id'        => 3,  // Discussion Room
                'name'                     => 'Discussion Room Package',
                'billing_type'             => 'hourly',
                'customer_category'        => 'any',
                'person_category'          => 'any',
                'base_hours'               => 1,
                'base_price'               => 500.00,
                'additional_hour_price'    => 100.00,
                'min_people'               => 1,
                'max_people'               => 6,
                'extra_person_rate_percent'=> 0,        // or use another rule/table for extra pax
                'wifi_voucher'             => true,
                'wifi_voucher_count'       => 1,        // “1 Internet voucher only”
                'wifi_minutes_per_voucher' => 60,
                'unlimited_wifi'           => false,
                'is_active'                => true,
                'created_at'               => $now,
                'updated_at'               => $now,
            ],

            // Conference Room – First 2 hrs 2500, +500/hr, good for 10 pax
            [
                'workspace_type_id'        => 4,  // Conference Room
                'name'                     => 'Conference Room Package',
                'billing_type'             => 'package',
                'customer_category'        => 'any',
                'person_category'          => 'any',
                'base_hours'               => 2,
                'base_price'               => 2500.00,
                'additional_hour_price'    => 500.00,
                'min_people'               => 1,
                'max_people'               => 10,
                'extra_person_rate_percent'=> 10,       // “10% per additional person” up to 14 pax
                'wifi_voucher'             => true,
                'wifi_voucher_count'       => 10,       // internet for all guests (base 10)
                'wifi_minutes_per_voucher' => 2 * 60,   // 2-hour initial package, adjust if needed
                'unlimited_wifi'           => true,     // or false if you want to strictly limit
                'is_active'                => true,
                'created_at'               => $now,
                'updated_at'               => $now,
            ],

            // Phone Booth – short use, per hour or fraction
            [
                'workspace_type_id'        => 5,  // Phone Booth
                'name'                     => 'Phone Booth Hourly',
                'billing_type'             => 'hourly',
                'customer_category'        => 'any',
                'person_category'          => 'any',
                'base_hours'               => 1,
                'base_price'               => 120.00,   // sample rate; adjust to actual
                'additional_hour_price'    => 120.00,
                'min_people'               => 1,
                'max_people'               => 1,
                'extra_person_rate_percent'=> 0,
                'wifi_voucher'             => true,
                'wifi_voucher_count'       => 1,
                'wifi_minutes_per_voucher' => 60,
                'unlimited_wifi'           => false,
                'is_active'                => true,
                'created_at'               => $now,
                'updated_at'               => $now,
            ],
        ]);
    }
}
