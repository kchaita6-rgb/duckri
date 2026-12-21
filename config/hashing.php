<?php

/*
|--------------------------------------------------------------------------
| การตั้งค่าการเข้ารหัสรหัสผ่านแบบ Hash (config/hashing.php)
|--------------------------------------------------------------------------
| ใช้ bcrypt เป็นค่าเริ่มต้น (ปรับ cost ได้ผ่าน BCRYPT_ROUNDS ใน .env)
| รองรับการสลับเป็น argon/argon2id ได้ถ้าเซิร์ฟเวอร์มี extension รองรับ
| ข้อควรระวัง: ค่า rounds สูงขึ้นจะปลอดภัยขึ้นแต่ใช้ CPU มากขึ้นตอน login/register
*/

return [

    /*
    |--------------------------------------------------------------------------
    | Default Hash Driver
    |--------------------------------------------------------------------------
    |
    | This option controls the default hash driver that will be used to hash
    | passwords for your application. By default, the bcrypt algorithm is
    | used; however, you remain free to modify this option if you wish.
    |
    | Supported: "bcrypt", "argon", "argon2id"
    |
    */

    'driver' => 'bcrypt',

    /*
    |--------------------------------------------------------------------------
    | Bcrypt Options
    |--------------------------------------------------------------------------
    |
    | Here you may specify the configuration options that should be used when
    | passwords are hashed using the Bcrypt algorithm. This will allow you
    | to control the amount of time it takes to hash the given password.
    |
    */

    'bcrypt' => [
        'rounds' => env('BCRYPT_ROUNDS', 10),
    ],

    /*
    |--------------------------------------------------------------------------
    | Argon Options
    |--------------------------------------------------------------------------
    |
    | Here you may specify the configuration options that should be used when
    | passwords are hashed using the Argon algorithm. These will allow you
    | to control the amount of time it takes to hash the given password.
    |
    */

    'argon' => [
        'memory' => 1024,
        'threads' => 2,
        'time' => 2,
    ],

];
