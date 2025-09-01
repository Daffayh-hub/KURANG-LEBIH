<?php
// Contoh insert customer ke tabel orders
DB::table('orders')->insert([
    'order_number' => 'ORD-' . date('YmdHis') . '-' . strtoupper(substr(uniqid(), -6)),
    'customer_name' => 'John Doe',
    'customer_email' => 'john.doe@example.com',
    'customer_phone' => '08123456789',
    'customer_address' => 'Jl. Contoh No. 123, Jakarta',
    'shipping_method' => 'regular',
    'payment_method' => 'transfer',
    'subtotal' => 100000,
    'shipping_cost' => 15000,
    'total_amount' => 115000,
    'status' => 'pending'
]);
?>
