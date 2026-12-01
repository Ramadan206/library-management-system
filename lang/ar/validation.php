<?php

return [
    'required' => 'حقل :attribute مطلوب.',
    'string' => 'حقل :attribute يجب أن يكون نصاً.',
    'email' => 'يجب إدخال بريد إلكتروني صحيح في حقل :attribute.',
    'integer' => 'حقل :attribute يجب أن يكون رقماً صحيحاً.',
    'unique' => 'قيمة :attribute مسجلة من قبل.',
    'exists' => 'قيمة :attribute المختارة غير موجودة.',
    'confirmed' => 'تأكيد :attribute غير متطابق.',
    'min' => [
        'numeric' => 'حقل :attribute يجب ألا يقل عن :min.',
        'string' => 'حقل :attribute يجب ألا يقل عن :min حرفاً.',
    ],
    'max' => [
        'numeric' => 'حقل :attribute يجب ألا يزيد عن :max.',
        'string' => 'حقل :attribute يجب ألا يزيد عن :max حرفاً.',
    ],
    'attributes' => [
        'student_id' => 'كود الطالب',
        'name' => 'الاسم',
        'email' => 'البريد الإلكتروني',
        'phone' => 'الهاتف',
        'password' => 'كلمة المرور',
        'password_confirmation' => 'تأكيد كلمة المرور',
        'current_password' => 'كلمة المرور الحالية',
        'title' => 'عنوان الكتاب',
        'author' => 'المؤلف',
        'category' => 'التصنيف',
        'quantity' => 'عدد النسخ',
        'book_id' => 'الكتاب',
        'note' => 'السبب',
    ],
];
