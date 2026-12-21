
/**
 * สคริปต์เริ่มต้นแผนที่ Google Maps (ไฟล์ต้นแบบจากเทมเพลต)
 * หมายเหตุ: พิกัดและที่อยู่ปัจจุบันยังเป็นค่าเริ่มต้น (New York) จากเทมเพลตเดิม
 * หากต้องการใช้กับหน้าติดต่อ Duckriders จริง ให้ปรับพิกัดและใช้ HTTPS API Key แทน
 */

var google;

function init() {
    // ตั้งค่าพิกัดจุดกึ่งกลางเริ่มต้นของแผนที่
    // var myLatlng = new google.maps.LatLng(40.71751, -73.990922);
    var myLatlng = new google.maps.LatLng(40.69847032728747, -73.9514422416687);
    // 39.399872
    // -8.224454
    
    var mapOptions = {
        // ระดับการซูมเริ่มต้นของแผนที่ (จำเป็นต้องระบุ)
        zoom: 7,

        // พิกัดละติจูด/ลองจิจูดกึ่งกลางแผนที่ (จำเป็นต้องระบุ)
        center: myLatlng,

        // ปิดการซูมด้วยลูกกลิ้งเมาส์เพื่อไม่ให้รบกวนการเลื่อนหน้าเว็บ และกำหนดสไตล์เส้นประเทศ
        scrollwheel: false,
        styles: [
            {
                "featureType": "administrative.country",
                "elementType": "geometry",
                "stylers": [
                    {
                        "visibility": "simplified"
                    },
                    {
                        "hue": "#ff0000"
                    }
                ]
            }
        ]
    };

    

    // ค้นหา element <div id="map"> สำหรับวาดแผนที่
    var mapElement = document.getElementById('map');

    // สร้างแผนที่ Google Map ด้วย element และตัวเลือกด้านบน
    var map = new google.maps.Map(mapElement, mapOptions);
    
    // รายชื่อที่อยู่ที่จะแปลงเป็นพิกัด (Geocoding) แล้วปักหมุด
    var addresses = ['New York'];

    for (var x = 0; x < addresses.length; x++) {
        $.getJSON('http://maps.googleapis.com/maps/api/geocode/json?address='+addresses[x]+'&sensor=false', null, function (data) {
            var p = data.results[0].geometry.location
            var latlng = new google.maps.LatLng(p.lat, p.lng);
            new google.maps.Marker({
                position: latlng,
                map: map,
                icon: '/frontend/images/loc.png'
            });

        });
    }
    
}
// รันฟังก์ชัน init() หลังจากหน้าเว็บโหลดเสร็จสมบูรณ์
google.maps.event.addDomListener(window, 'load', init);