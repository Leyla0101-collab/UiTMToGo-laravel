<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ServiceTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $now = Carbon::now();

        $serviceTypes = [
            [
                'type' => 'parcel_type', // Changed to parcel_type for backward compatibility
                'label' => 'Errand involving minor queuing',
                'value' => 'errand_queue',
                'service_rate' => 5.00, // RM 5.00 base charge
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'type' => 'parcel_type', // Changed to parcel_type for backward compatibility
                'label' => 'On campus food/item delivery',
                'value' => 'campus_delivery',
                'service_rate' => 3.00, // RM 3.00 base charge
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'type' => 'parcel_type', // Changed to parcel_type for backward compatibility
                'label' => 'Express delivery',
                'value' => 'express',
                'service_rate' => 8.00, // RM 8.00 base charge
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'type' => 'parcel_type', // Changed to parcel_type for backward compatibility
                'label' => 'Service outside main campus',
                'value' => 'outside_campus',
                'service_rate' => 10.00, // RM 10.00 base charge
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'type' => 'parcel_type', // Changed to parcel_type for backward compatibility
                'label' => 'Pickup and drop between blocks',
                'value' => 'block_to_block',
                'service_rate' => 2.00, // RM 2.00 base charge
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        DB::table('static_data')->insert($serviceTypes);

        $this->command->info('✅ Service types seeded successfully!');
        $this->command->info('Total service types added: ' . count($serviceTypes));
    }
}
