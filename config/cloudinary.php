<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Cloudinary Configuration
    |--------------------------------------------------------------------------
    |
    | Credentials for Cloudinary image hosting.
    | Set in your .env file:
    | CLOUDINARY_CLOUD_NAME=
    | CLOUDINARY_API_KEY=
    | CLOUDINARY_API_SECRET=
    |
    */

    'cloud_name' => env('CLOUDINARY_CLOUD_NAME'),
    'api_key' => env('CLOUDINARY_API_KEY'),
    'api_secret' => env('CLOUDINARY_API_SECRET'),
    'upload_preset' => env('CLOUDINARY_UPLOAD_PRESET'),
    'folder' => env('CLOUDINARY_FOLDER', 'rn_enterprises_vehicles'),
];
