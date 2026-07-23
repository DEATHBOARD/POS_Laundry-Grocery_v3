<?php
return [
  'app_name' => 'Pharmacy & Grocery',
  'base_url' => '/pos', // if folder is /htdocs/pos
  'uploads_dir' => __DIR__ . '/../public/uploads',
  // For QR payments in Banking System. If account is not a full URL, this base is used.
  'payment_qr_base_url' => '',
  // QR image generator endpoint (append URL-encoded payment URL).
  'qr_image_base_url' => 'https://api.qrserver.com/v1/create-qr-code/?size=180x180&data=',
];
