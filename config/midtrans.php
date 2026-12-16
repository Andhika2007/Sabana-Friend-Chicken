<?php

return [
    'server_key' => env('MIDTRANS_SERVER_KEY', ''),
    'client_key' => env('MIDTRANS_CLIENT_KEY', ''),
    'sandbox' => true, // Paket ini sengaja khusus Sandbox, bukan pembayaran nyata.
    'snap_url' => 'https://app.sandbox.midtrans.com/snap/v1/transactions',
    'status_url' => 'https://api.sandbox.midtrans.com/v2',
    'snap_js' => 'https://app.sandbox.midtrans.com/snap/snap.js',
];
