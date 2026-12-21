// โหลด Lodash สำหรับฟังก์ชันช่วยจัดการข้อมูล (array/object/utility) ผ่าน window._
window._ = require('lodash');

/**
 * โหลดไลบรารี axios สำหรับยิง HTTP request ไปยังฝั่ง Laravel back-end
 * โดยจะแนบ CSRF token ให้อัตโนมัติจากค่าในคุกกี้ XSRF-TOKEN
 */

window.axios = require('axios');

// ระบุ header เริ่มต้นให้ Laravel รู้ว่าเป็นคำขอแบบ AJAX (XMLHttpRequest)
window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

/**
 * ส่วนตั้งค่า Laravel Echo และ Pusher สำหรับงานเรียลไทม์ (broadcasting)
 * ปัจจุบันปิดคอมเมนต์ไว้ หากต้องการใช้งาน event แบบเรียลไทม์สามารถเปิดใช้งานได้ที่นี่
 */

// import Echo from 'laravel-echo';

// window.Pusher = require('pusher-js');

// window.Echo = new Echo({
//     broadcaster: 'pusher',
//     key: process.env.MIX_PUSHER_APP_KEY,
//     cluster: process.env.MIX_PUSHER_APP_CLUSTER,
//     forceTLS: true
// });
