// Payment Gateway Configuration
$config = [
    'stripe_public_key' => 'your_stripe_public_key', // For card payments
    'stripe_secret_key' => 'your_stripe_secret_key',
    'mtn_momo' => [
        'primary_key' => 'your_mtn_primary_key',
        'callback_host' => 'https://yourdomain.com',
        'environment' => 'sandbox' // or 'live'
    ],
    'airtel_money' => [
        'client_id' => 'your_airtel_client_id',
        'client_secret' => 'your_airtel_client_secret'
    ]
];