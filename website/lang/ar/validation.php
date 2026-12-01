<?php

// Arabic validation messages (only the rules we use; others fall back to English)
return [
    'required' => 'حقل :attribute مطلوب.',
    'string'   => 'حقل :attribute يجب أن يكون نصاً.',
    'numeric'  => 'حقل :attribute يجب أن يكون رقماً.',
    'min' => [
        'numeric' => 'حقل :attribute يجب أن يكون :min على الأقل.',
        'string'  => 'حقل :attribute يجب أن يكون :min حروف على الأقل.',
    ],
    'max' => [
        'numeric' => 'حقل :attribute يجب ألا يزيد عن :max.',
        'string'  => 'حقل :attribute يجب ألا يزيد عن :max حرفاً.',
    ],

    // field names shown inside the messages
    'attributes' => [
        'name_en'    => 'الاسم (إنجليزي)',
        'name_ar'    => 'الاسم (عربي)',
        'unit_price' => 'السعر',
    ],
];
