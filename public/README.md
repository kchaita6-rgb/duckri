# `public/` — Web Root และไฟล์ Static

โฟลเดอร์นี้เป็น **Document Root** ที่เปิดให้เบราว์เซอร์เข้าถึงได้โดยตรง

---

## ไฟล์และโฟลเดอร์สำคัญ

| ชื่อ | ประเภท | หมายเหตุ |
|---|---|---|
| `index.php` | First-party | Front Controller หลักของ Laravel |
| `.htaccess` | First-party | กฎ Rewrite URL สำหรับ Apache |
| `sitemap.xml` | First-party | แผนผังเว็บไซต์สำหรับ SEO |
| `frontend/css/responsive-overrides.css` | First-party | ปรับแต่งหน้าจอมือถือ/แท็บเล็ต (< 992px) |
| `frontend/css/mobile-portrait-stitch.css` | First-party | สไตล์ UI มือถือแนวตั้ง (Stitch Mobile Portrait) |
| `frontend/css/style.css` | Compiled Base | CSS หลักจาก Bootstrap v4.2.1 + เทมเพลต |
| `frontend/js/main.js` | First-party | สคริปต์ UI หลักหน้าบ้าน (Carousel, Navbar, Popup, Animation) |
| `frontend/js/range.js` | First-party | สคริปต์แถบเลื่อนช่วงราคา |
| `frontend/js/google-map.js` | Template | สคริปต์แผนที่ Google Maps ตัวอย่างจากเทมเพลต |
| `css/app.css`, `js/app.js` | Compiled | ผลลัพธ์จากการ Build ด้วย `webpack.mix.js` |
| `vendor/`, `backend/plugins/`, `backend/dist/`, `phpMyAdmin/` | **Third-party** | ไลบรารีและเครื่องมือภายนอก **ไม่ควรแก้ไขโดยตรง** |

> หมายเหตุ: ไฟล์ `google*.html` ใช้ยืนยันสิทธิ์เว็บไซต์กับ Google Search Console ห้ามลบออก
