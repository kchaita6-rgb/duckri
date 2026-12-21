const mix = require('laravel-mix');

/*
 |--------------------------------------------------------------------------
 | การตั้งค่า Laravel Mix สำหรับ Build ไฟล์ Frontend Asset
 |--------------------------------------------------------------------------
 |
 | ใช้คอมไพล์ซอร์สโค้ด JavaScript และ Sass จากโฟลเดอร์ resources/
 | ออกไปยังโฟลเดอร์ public/ เพื่อให้เบราว์เซอร์นำไปใช้งานได้
 | คำสั่งใช้งาน: `npm run dev` (พัฒนา) หรือ `npm run prod` (production)
 |
 */

mix.js('resources/js/app.js', 'public/js')
    .sass('resources/sass/app.scss', 'public/css');
