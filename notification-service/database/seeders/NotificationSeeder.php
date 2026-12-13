<?php

namespace Database\Seeders;

use App\Models\Notification;
use Illuminate\Database\Seeder;

// Sample notifications for the demo.
// They match the orders in Mariah's OrderSeeder:
// customer 2 (customer@freshlaundry.test) has orders 3 and 4,
// customer 4 has orders 7 and 8, customer 5 has order 9.
class NotificationSeeder extends Seeder
{
    public function run(): void
    {
        // don't add them again if the seeder runs twice
        if (Notification::count() > 0) {
            return;
        }

        $notifications = [
            ['user_id' => 2, 'order_id' => 3, 'status' => 'Pending',          'message' => 'Order #3 was received. | تم استلام طلبك رقم 3',                  'is_read' => true],
            ['user_id' => 2, 'order_id' => 3, 'status' => 'In Progress',      'message' => 'Order #3 is being washed. | طلبك رقم 3 قيد التنفيذ',             'is_read' => true],
            ['user_id' => 2, 'order_id' => 3, 'status' => 'Ready for Pickup', 'message' => 'Order #3 is ready for pickup. | طلبك رقم 3 جاهز للاستلام',       'is_read' => true],
            ['user_id' => 2, 'order_id' => 3, 'status' => 'Completed',        'message' => 'Order #3 is completed. Thank you! | تم تسليم طلبك رقم 3، شكراً لك', 'is_read' => false],
            ['user_id' => 2, 'order_id' => 4, 'status' => 'Pending',          'message' => 'Order #4 was received. | تم استلام طلبك رقم 4',                  'is_read' => false],
            ['user_id' => 4, 'order_id' => 7, 'status' => 'Cancelled',        'message' => 'Order #7 was cancelled. | تم إلغاء طلبك رقم 7',                  'is_read' => true],
            ['user_id' => 4, 'order_id' => 8, 'status' => 'Completed',        'message' => 'Order #8 is completed. Thank you! | تم تسليم طلبك رقم 8، شكراً لك', 'is_read' => false],
            ['user_id' => 5, 'order_id' => 9, 'status' => 'Ready for Pickup', 'message' => 'Order #9 is ready for pickup. | طلبك رقم 9 جاهز للاستلام',       'is_read' => false],
        ];

        foreach ($notifications as $notification) {
            Notification::create($notification);
        }
    }
}
