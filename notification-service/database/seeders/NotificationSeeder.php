<?php

namespace Database\Seeders;

use App\Models\Notification;
use Illuminate\Database\Seeder;

// Sample notifications for the demo.
// user_id 2 = "Test Customer" from Norah's auth-service seeder (customer@freshlaundry.test)
class NotificationSeeder extends Seeder
{
    public function run(): void
    {
        // don't add them again if the seeder runs twice
        if (Notification::count() > 0) {
            return;
        }

        $notifications = [
            ['user_id' => 2, 'order_id' => 1, 'status' => 'Pending',          'message' => 'Order #1 was received. | تم استلام طلبك رقم 1',               'is_read' => true],
            ['user_id' => 2, 'order_id' => 1, 'status' => 'In Progress',      'message' => 'Order #1 is being washed. | طلبك رقم 1 قيد التنفيذ',          'is_read' => true],
            ['user_id' => 2, 'order_id' => 1, 'status' => 'Ready for Pickup', 'message' => 'Order #1 is ready for pickup. | طلبك رقم 1 جاهز للاستلام',    'is_read' => false],
            ['user_id' => 2, 'order_id' => 2, 'status' => 'Pending',          'message' => 'Order #2 was received. | تم استلام طلبك رقم 2',               'is_read' => true],
            ['user_id' => 2, 'order_id' => 2, 'status' => 'Completed',        'message' => 'Order #2 is completed. Thank you! | تم تسليم طلبك رقم 2، شكراً لك', 'is_read' => false],
            ['user_id' => 2, 'order_id' => 3, 'status' => 'Cancelled',        'message' => 'Order #3 was cancelled. | تم إلغاء طلبك رقم 3',               'is_read' => false],
        ];

        foreach ($notifications as $notification) {
            Notification::create($notification);
        }
    }
}
