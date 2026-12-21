/**
 * สคริปต์ซิงก์ค่าระหว่างแถบเลื่อนช่วงราคา (.range-slider) กับช่องกรอกตัวเลข
 * รับประกันว่าค่าต่ำสุดจะไม่เกินค่าสูงสุดเมื่อผู้ใช้เลื่อนหรือพิมพ์สลับฝั่ง
 */
(function() {

  var parent = document.querySelector(".range-slider");
  // ถ้าหน้านี้ไม่มีตัวกรองช่วงราคา ให้หยุดทำงานทันที
  if(!parent) return;

  var
    rangeS = parent.querySelectorAll("input[type=range]"),
    numberS = parent.querySelectorAll("input[type=number]");

  // เมื่อเลื่อนแถบ range ให้สลับค่าอัตโนมัติถ้าค่าซ้ายมากกว่าขวา แล้วอัปเดตช่องตัวเลข
  rangeS.forEach(function(el) {
    el.oninput = function() {
      var slide1 = parseFloat(rangeS[0].value),
        	slide2 = parseFloat(rangeS[1].value);

      if (slide1 > slide2) {
				[slide1, slide2] = [slide2, slide1];
        // var tmp = slide2;
        // slide2 = slide1;
        // slide1 = tmp;
      }

      numberS[0].value = slide1;
      numberS[1].value = slide2;
    }
  });

  // เมื่อพิมพ์ค่าในช่องตัวเลข ให้ซิงก์กลับไปที่แถบ range
  numberS.forEach(function(el) {
    el.oninput = function() {
			var number1 = parseFloat(numberS[0].value),
					number2 = parseFloat(numberS[1].value);
			
      if (number1 > number2) {
        var tmp = number1;
        numberS[0].value = number2;
        numberS[1].value = tmp;
      }

      rangeS[0].value = number1;
      rangeS[1].value = number2;

    }
  });

})();