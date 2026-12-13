<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\Service;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $services = Service::all()->keyBy('name_en');

        if ($services->isEmpty()) {
            return;
        }

        $orders = [
            [
                'user_id'        => 1,
                'customer_name'  => 'Mariah Alharbi',
                'customer_email' => 'mariah1@example.com',
                'service_name'   => 'Wash and Iron',
                'item_count'     => 3,
                'status'         => 'Pending',
            ],
            [
                'user_id'        => 1,
                'customer_name'  => 'Mariah Alharbi',
                'customer_email' => 'mariah1@example.com',
                'service_name'   => 'Ironing Only',
                'item_count'     => 5,
                'status'         => 'In Progress',
            ],
            [
                'user_id'        => 2,
                'customer_name'  => 'Norah Saleh',
                'customer_email' => 'norah2@example.com',
                'service_name'   => 'Dry Cleaning',
                'item_count'     => 2,
                'status'         => 'Completed',
            ],
            [
                'user_id'        => 2,
                'customer_name'  => 'Norah Saleh',
                'customer_email' => 'norah2@example.com',
                'service_name'   => 'Thobe Wash and Iron',
                'item_count'     => 4,
                'status'         => 'Pending',
            ],
            [
                'user_id'        => 3,
                'customer_name'  => 'Layan Khalid',
                'customer_email' => 'layan3@example.com',
                'service_name'   => 'Wash and Iron',
                'item_count'     => 6,
                'status'         => 'In Progress',
            ],
            [
                'user_id'        => 3,
                'customer_name'  => 'Layan Khalid',
                'customer_email' => 'layan3@example.com',
                'service_name'   => 'Ironing Only',
                'item_count'     => 2,
                'status'         => 'Ready for Pickup',
            ],
            [
                'user_id'        => 4,
                'customer_name'  => 'Arwa Fahad',
                'customer_email' => 'arwa4@example.com',
                'service_name'   => 'Dry Cleaning',
                'item_count'     => 1,
                'status'         => 'Cancelled',
            ],
            [
                'user_id'        => 4,
                'customer_name'  => 'Arwa Fahad',
                'customer_email' => 'arwa4@example.com',
                'service_name'   => 'Thobe Wash and Iron',
                'item_count'     => 3,
                'status'         => 'Completed',
            ],
            [
                'user_id'        => 5,
                'customer_name'  => 'Sara Ahmed',
                'customer_email' => 'sara5@example.com',
                'service_name'   => 'Wash and Iron',
                'item_count'     => 4,
                'status'         => 'Ready for Pickup',
            ],
            [
                'user_id'        => 5,
                'customer_name'  => 'Sara Ahmed',
                'customer_email' => 'sara5@example.com',
                'service_name'   => 'Blankets',
                'item_count'     => 2,
                'status'         => 'Pending',
            ],
        ];

        foreach ($orders as $item) {
            $service = $services->get($item['service_name']) ?? $services->first();

            Order::updateOrCreate(
                [
                    'user_id'        => $item['user_id'],
                    'customer_email' => $item['customer_email'],
                    'service_id'     => $service->id,
                    'item_count'     => $item['item_count'],
                ],
                [
                    'customer_name'  => $item['customer_name'],
                    'service_name'   => $service->name_en,
                    'unit_price'     => $service->unit_price,
                    'total_price'    => $service->unit_price * $item['item_count'],
                    'status'         => $item['status'],
                ]
            );
        }
    }
}