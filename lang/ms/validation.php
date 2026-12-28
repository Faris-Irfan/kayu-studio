<?php

return [
    'required' => 'Medan :attribute wajib diisi.',
    'email' => 'Format :attribute tidak sah.',
    'integer' => ':attribute mestilah nombor bulat.',
    'min' => [
        'numeric' => ':attribute mestilah sekurang-kurangnya :min.',
    ],
    'max' => [
        'numeric' => ':attribute tidak boleh melebihi :max.',
        'string' => ':attribute tidak boleh melebihi :max aksara.',
    ],
    'in' => 'Pilihan :attribute tidak sah.',
    'custom' => [
        'customer_name' => [
            'required' => 'Sila masukkan nama penuh anda.',
        ],
        'customer_phone' => [
            'required' => 'Sila masukkan nombor telefon anda.',
        ],
        'customer_email' => [
            'email' => 'Sila masukkan alamat emel yang sah.',
        ],
        'quantity' => [
            'min' => 'Kuantiti mestilah sekurang-kurangnya 1.',
            'max' => 'Kuantiti tidak boleh melebihi 10 unit.',
        ],
    ],
    'attributes' => [
        'customer_name' => 'nama penuh',
        'customer_phone' => 'no. telefon',
        'customer_email' => 'emel',
        'notes' => 'nota',
        'quantity' => 'kuantiti',
        'locale' => 'bahasa',
    ],
];
