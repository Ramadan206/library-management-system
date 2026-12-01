<?php

return [
    'required' => 'The :attribute field is required.',
    'string' => 'The :attribute field must be text.',
    'email' => 'The :attribute field must be a valid email address.',
    'integer' => 'The :attribute field must be a whole number.',
    'unique' => 'The :attribute has already been taken.',
    'exists' => 'The selected :attribute is invalid.',
    'confirmed' => 'The :attribute confirmation does not match.',
    'min' => [
        'numeric' => 'The :attribute field must be at least :min.',
        'string' => 'The :attribute field must be at least :min characters.',
    ],
    'max' => [
        'numeric' => 'The :attribute field must not be greater than :max.',
        'string' => 'The :attribute field must not be greater than :max characters.',
    ],
    'attributes' => [
        'student_id' => 'student ID',
        'name' => 'name',
        'email' => 'email',
        'phone' => 'phone',
        'password' => 'password',
        'password_confirmation' => 'password confirmation',
        'current_password' => 'current password',
        'title' => 'book title',
        'author' => 'author',
        'category' => 'category',
        'quantity' => 'copies',
        'book_id' => 'book',
        'note' => 'reason',
    ],
];
