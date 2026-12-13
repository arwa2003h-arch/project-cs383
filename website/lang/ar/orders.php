<?php

// صفحات الطلبات (ماريه)
return [
    // titles
    'my_orders'        => 'طلباتي',
    'my_orders_sub'    => 'تابعي طلبات الغسيل وشوفي حالتها',
    'manage_title'     => 'إدارة الطلبات',
    'manage_sub'       => 'كل طلبات العملاء، غيّري الحالة وعدّلي عدد القطع',
    'new_order'        => 'طلب جديد',
    'new_order_sub'    => 'اختاري الخدمة واتركي الباقي علينا',
    'edit_order'       => 'تعديل الطلب #:id',

    // cards
    'total_orders'     => 'إجمالي الطلبات',

    // table
    'customer'         => 'العميل',
    'service'          => 'الخدمة',
    'items'            => 'عدد القطع',
    'total'            => 'الإجمالي',
    'status'           => 'الحالة',
    'actions'          => 'الإجراءات',
    'change_status'    => 'تغيير الحالة',
    'date'             => 'التاريخ',
    'no_orders'        => 'لا توجد طلبات حتى الآن',
    'no_orders_found'  => 'لا توجد طلبات',
    'sar'              => 'ريال',

    // form
    'number_of_items'  => 'عدد القطع',
    'choose_service'   => 'اختاري الخدمة',
    'no_services'      => 'لا توجد خدمات متاحة حالياً.',
    'save_order'       => 'حفظ الطلب',
    'save_changes'     => 'حفظ التعديلات',
    'back'             => 'رجوع',
    'edit'             => 'تعديل',
    'cancel'           => 'إلغاء',
    'update'           => 'تحديث',
    'filter'           => 'تصفية',
    'all_statuses'     => 'كل الحالات',
    'confirm_cancel'   => 'هل أنتِ متأكدة من إلغاء الطلب؟',
    'only_pending_note'=> 'تقدرين تعدلين أو تلغين الطلب فقط إذا كانت حالته قيد الانتظار.',

    // statuses
    'statuses' => [
        'Pending'          => 'قيد الانتظار',
        'In Progress'      => 'قيد التنفيذ',
        'Ready for Pickup' => 'جاهز للاستلام',
        'Completed'        => 'مكتمل',
        'Cancelled'        => 'ملغي',
    ],

    // messages
    'created'           => 'تم إنشاء الطلب بنجاح.',
    'updated'           => 'تم تعديل الطلب بنجاح.',
    'cancelled'         => 'تم إلغاء الطلب.',
    'status_updated'    => 'تم تحديث الطلب.',
    'failed'            => 'حدث خطأ. حاولي مرة أخرى.',
    'create_failed'     => 'تعذّر إنشاء الطلب.',
    'update_failed'     => 'تعذّر تعديل الطلب.',
    'cancel_failed'     => 'تعذّر إلغاء الطلب.',
    'status_failed'     => 'تعذّر تحديث الحالة.',
    'not_found'         => 'الطلب غير موجود.',
    'only_pending_edit' => 'يمكن تعديل الطلبات قيد الانتظار فقط.',
    'service_down'      => 'خدمة الطلبات غير متاحة حالياً. حاولي لاحقاً.',
    'session_expired'   => 'انتهت الجلسة. الرجاء تسجيل الدخول مرة أخرى.',
    'not_allowed'       => 'ليس لديك صلاحية لهذا الإجراء.',
    'login_first'       => 'الرجاء تسجيل الدخول أولاً.',
];
