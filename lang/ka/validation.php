<?php

return [
    'required' => ':attribute სავალდებულოა.',
    'required_with' => ':attribute სავალდებულოა, როდესაც :values შევსებულია.',

    'email' => ':attribute უნდა იყოს სწორი ელ.ფოსტა.',
    'string' => ':attribute უნდა იყოს ტექსტი.',
    'date' => ':attribute უნდა იყოს სწორი თარიღი.',
    'image' => ':attribute უნდა იყოს სურათი.',
    'uploaded' => ':attribute ვერ აიტვირთა.',
    'regex' => ':attribute არასწორი ფორმატით არის შევსებული.',
    'current_password' => 'არსებული პაროლი არასწორია.',
    'same' => ':attribute უნდა ემთხვეოდეს :other-ს.',

    'min' => [
        'string' => ':attribute უნდა იყოს მინიმუმ :min სიმბოლო.',
        'numeric' => ':attribute უნდა იყოს მინიმუმ :min.',
        'file' => ':attribute უნდა იყოს მინიმუმ :min კილობაიტი.',
        'array' => ':attribute უნდა შეიცავდეს მინიმუმ :min ელემენტს.',
    ],

    'max' => [
        'string' => ':attribute არ უნდა აღემატებოდეს :max სიმბოლოს.',
        'numeric' => ':attribute არ უნდა აღემატებოდეს :max-ს.',
        'file' => ':attribute არ უნდა აღემატებოდეს :max კილობაიტს.',
        'array' => ':attribute არ უნდა შეიცავდეს :max-ზე მეტ ელემენტს.',
    ],

    'attributes' => [
        'email' => 'ელ.ფოსტა',

        'task_name_eng' => 'დავალების სახელი ინგლისურად',
        'task_name_geo' => 'დავალების სახელი ქართულად',
        'description_eng' => 'აღწერა ინგლისურად',
        'description_geo' => 'აღწერა ქართულად',
        'due_date' => 'შესრულების თარიღი',

        'current_password' => 'არსებული პაროლი',
        'new_password' => 'ახალი პაროლი',
        'retype_new_password' => 'გაიმეორე ახალი პაროლი',
        'upload_profile' => 'პროფილის ფოტო',
        'upload_cover' => 'cover ფოტო',
    ],
];
