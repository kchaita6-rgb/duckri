{{-- Partial Modal เลือกรับรหัสของแถมฟรีเมื่อผู้เล่นผ่านครบทุกด่านของมินิเกม (โหลดสต็อกจาก API, ยินยอม PDPA และบันทึกสิทธิ์ผ่าน CSRF) --}}
<style>
  .drd-gift-backdrop {
    position: fixed;
    inset: 0;
    background: rgba(15, 23, 42, 0.72);
    backdrop-filter: blur(4px);
    display: none;
    align-items: center;
    justify-content: center;
    padding: 16px;
    z-index: 2000;
  }
  .drd-gift-backdrop.open {
    display: flex;
  }
  .drd-gift-card {
    width: 100%;
    max-width: 440px;
    background: #ffffff;
    color: #0f172a;
    border: 1px solid #d9e2da;
    border-radius: 16px;
    padding: 20px;
    box-shadow: 0 20px 50px rgba(0, 0, 0, 0.25);
    font-family: 'Noto Sans Thai', 'Kanit', 'Prompt', sans-serif;
    text-align: left;
  }
  .drd-gift-head {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 10px;
    margin-bottom: 12px;
  }
  .drd-gift-badge {
    display: inline-block;
    background: #dcfce7;
    color: #005f2e;
    font-size: 0.75rem;
    font-weight: 700;
    padding: 3px 10px;
    border-radius: 999px;
    margin-bottom: 4px;
  }
  .drd-gift-title {
    font-size: 1.15rem;
    font-weight: 700;
    color: #111c15;
    margin: 0;
  }
  .drd-gift-close {
    background: #f1f5f9;
    border: none;
    color: #475569;
    width: 30px;
    height: 30px;
    border-radius: 8px;
    font-size: 1.1rem;
    cursor: pointer;
    flex-shrink: 0;
  }
  .drd-gift-list {
    display: flex;
    flex-direction: column;
    gap: 8px;
    margin-bottom: 14px;
  }
  .drd-gift-option {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    border: 1.5px solid #d9e2da;
    border-radius: 10px;
    padding: 10px 12px;
    cursor: pointer;
    background: #f8faf9;
    font-size: 0.88rem;
  }
  .drd-gift-option input {
    margin-right: 8px;
    accent-color: #005f2e;
  }
  .drd-gift-stock {
    font-size: 0.75rem;
    font-weight: 700;
    color: #005f2e;
    background: #dcfce7;
    padding: 2px 8px;
    border-radius: 999px;
    white-space: nowrap;
  }
  .drd-gift-label {
    display: block;
    font-size: 0.84rem;
    font-weight: 600;
    color: #334155;
    margin-bottom: 5px;
  }
  .drd-gift-input {
    width: 100%;
    padding: 10px 12px;
    border: 1.5px solid #cbd5e1;
    border-radius: 10px;
    font-size: 0.92rem;
    font-family: inherit;
    margin-bottom: 12px;
  }
  .drd-gift-pdpa {
    display: flex;
    align-items: flex-start;
    gap: 8px;
    font-size: 0.78rem;
    color: #475569;
    line-height: 1.45;
    margin-bottom: 14px;
    cursor: pointer;
  }
  .drd-gift-pdpa input {
    margin-top: 3px;
    accent-color: #005f2e;
  }
  .drd-gift-error {
    display: none;
    background: #fee2e2;
    color: #991b1b;
    border: 1px solid #fecaca;
    border-radius: 8px;
    padding: 8px 10px;
    font-size: 0.82rem;
    margin-bottom: 12px;
  }
  .drd-gift-submit {
    width: 100%;
    border: none;
    border-radius: 10px;
    padding: 11px 16px;
    background: #e8611a;
    color: #ffffff;
    font-size: 0.95rem;
    font-weight: 700;
    font-family: inherit;
    cursor: pointer;
  }
  .drd-gift-submit:disabled {
    opacity: 0.65;
    cursor: not-allowed;
  }
  .drd-gift-code-box {
    background: #f0fdf4;
    border: 1.5px dashed #005f2e;
    border-radius: 12px;
    padding: 14px;
    text-align: center;
    margin: 12px 0;
  }
  .drd-gift-code-val {
    font-family: monospace;
    font-size: 1.35rem;
    font-weight: 800;
    color: #005f2e;
    letter-spacing: 0.05em;
  }
  .drd-gift-trigger-btn {
    width: 100%;
    border: none;
    border-radius: 10px;
    padding: 10px 14px;
    background: linear-gradient(135deg, #005f2e 0%, #0d7a3e 100%);
    color: #ffffff;
    font-size: 0.92rem;
    font-weight: 700;
    font-family: inherit;
    cursor: pointer;
    box-shadow: 0 4px 12px rgba(0, 95, 46, 0.25);
  }
</style>

<div id="drdGiftModal" class="drd-gift-backdrop" role="dialog" aria-modal="true" aria-labelledby="drdGiftTitle">
  <div class="drd-gift-card">
    <div class="drd-gift-head">
      <div>
        <span class="drd-gift-badge">🎉 ผ่านครบทุกด่านแล้ว!</span>
        <h3 id="drdGiftTitle" class="drd-gift-title">เลือกรับของแถมฟรีจาก DuckRiders</h3>
      </div>
      <button type="button" id="drdGiftCloseBtn" class="drd-gift-close" aria-label="ปิดหน้าต่าง">&times;</button>
    </div>

    <form id="drdGiftForm">
      <div id="drdGiftOptions" class="drd-gift-list">
        <div style="font-size:0.85rem; color:#64748b;">กำลังโหลดรายการของแถม...</div>
      </div>

      <label for="drdGiftContact" class="drd-gift-label">อีเมล หรือ เบอร์โทรศัพท์มือถือ (สำหรับผูกสิทธิ์ 1 ท่าน/สิทธิ์)</label>
      <input id="drdGiftContact" type="text" class="drd-gift-input" placeholder="เช่น name@company.co.th หรือ 0812345678" required />

      <label class="drd-gift-pdpa">
        <input id="drdGiftPdpa" type="checkbox" required />
        <span>
          ยินยอมให้ DuckRiders ใช้ข้อมูลติดต่อเพื่อออกรหัสรับของแถมและแนบส่งพร้อมคำสั่งซื้อ/ใบเสนอราคา ตาม <a href="{{ url('/privacy') }}" target="_blank" style="color:#005f2e; text-decoration:underline;">นโยบายความเป็นส่วนตัว (PDPA)</a> (1 สิทธิ์/ออเดอร์, ไม่สามารถแลกเป็นเงินสด)
        </span>
      </label>

      <div id="drdGiftError" class="drd-gift-error"></div>

      <button type="submit" id="drdGiftSubmitBtn" class="drd-gift-submit">ยืนยันรับรหัสของแถม</button>
    </form>

    <div id="drdGiftSuccess" style="display:none; text-align:center;">
      <p style="font-size:0.92rem; color:#334155; margin-bottom:6px;">
        บันทึกสิทธิ์ของแถม <strong id="drdGiftSuccessName"></strong> เรียบร้อยแล้ว
      </p>
      <div class="drd-gift-code-box">
        <div style="font-size:0.75rem; color:#475569; margin-bottom:4px;">รหัสรับของแถมของคุณ (ใช้ได้ถึง <span id="drdGiftSuccessExp"></span>)</div>
        <div id="drdGiftSuccessCode" class="drd-gift-code-val"></div>
      </div>
      <button type="button" id="drdGiftCopyBtn" class="drd-gift-submit" style="background:#005f2e; margin-bottom:8px;">📋 คัดลอกรหัสของแถม</button>
      <a href="{{ url('/request-quote') }}" style="display:block; font-size:0.86rem; color:#e8611a; font-weight:700; text-decoration:none; margin-top:6px;">นำไปแนบขอใบเสนอราคา / สั่งซื้อสินค้า ↗</a>
    </div>
  </div>
</div>

<script>
  (function() {
    var GAME_SLUG = @json($gameSlug ?? 'fujimac-air-flow');
    var CSRF_TOKEN = @json(csrf_token());
    var sessionToken = '';

    function initSession() {
      fetch('{{ url('/games/session') }}', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
          'X-CSRF-TOKEN': CSRF_TOKEN
        },
        body: JSON.stringify({ game_slug: GAME_SLUG })
      })
      .then(function(r) { return r.json(); })
      .then(function(data) {
        if (data && data.ok && data.session_token) {
          sessionToken = data.session_token;
        }
      })
      .catch(function() {});
    }

    function loadGifts() {
      var wrap = document.getElementById('drdGiftOptions');
      if (!wrap) return;
      fetch('{{ url('/games/gifts') }}', { headers: { 'Accept': 'application/json' } })
        .then(function(r) { return r.json(); })
        .then(function(data) {
          var gifts = (data && data.gifts) ? data.gifts : [];
          if (!gifts.length) {
            wrap.innerHTML = '<div style="font-size:0.85rem; color:#b91c1c;">ขณะนี้ของแถมหมดชั่วคราว</div>';
            return;
          }
          wrap.innerHTML = gifts.map(function(g, idx) {
            return '<label class="drd-gift-option">' +
              '<span><input type="radio" name="gift_id" value="' + g.id + '"' + (idx === 0 ? ' checked' : '') + '><strong>' + g.name_th + '</strong></span>' +
              '<span class="drd-gift-stock">เหลือ ' + g.stock_remaining + ' ชิ้น</span>' +
            '</label>';
          }).join('');
        })
        .catch(function() {
          wrap.innerHTML = '<div style="font-size:0.85rem; color:#b91c1c;">ไม่สามารถโหลดรายการของแถมได้</div>';
        });
    }

    window.drdSetFinalLevelWin = function(isFinal) {
      var wrap = document.getElementById('drdGiftTriggerWrap');
      if (wrap) {
        wrap.style.display = isFinal ? 'block' : 'none';
      }
    };

    window.drdOpenGiftClaimModal = function() {
      var modal = document.getElementById('drdGiftModal');
      if (!modal) return;
      loadGifts();
      modal.classList.add('open');
    };

    var closeBtn = document.getElementById('drdGiftCloseBtn');
    if (closeBtn) {
      closeBtn.addEventListener('click', function() {
        document.getElementById('drdGiftModal').classList.remove('open');
      });
    }

    var form = document.getElementById('drdGiftForm');
    if (form) {
      form.addEventListener('submit', function(e) {
        e.preventDefault();
        var errBox = document.getElementById('drdGiftError');
        var submitBtn = document.getElementById('drdGiftSubmitBtn');
        var selected = form.querySelector('input[name="gift_id"]:checked');
        var contact = (document.getElementById('drdGiftContact').value || '').trim();
        var pdpa = document.getElementById('drdGiftPdpa').checked;

        errBox.style.display = 'none';
        if (!selected) {
          errBox.textContent = 'กรุณาเลือกของแถมที่ต้องการ';
          errBox.style.display = 'block';
          return;
        }

        submitBtn.disabled = true;
        submitBtn.textContent = 'กำลังบันทึกสิทธิ์...';

        fetch('{{ url('/games/claim-gift') }}', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': CSRF_TOKEN
          },
          body: JSON.stringify({
            game_slug: GAME_SLUG,
            session_token: sessionToken,
            gift_id: parseInt(selected.value, 10),
            contact: contact,
            pdpa_consent: pdpa
          })
        })
        .then(function(r) { return r.json().then(function(d) { return { ok: r.ok, data: d }; }); })
        .then(function(res) {
          if (!res.ok || !res.data.ok) {
            errBox.textContent = (res.data && res.data.message) ? res.data.message : 'ไม่สามารถรับสิทธิ์ได้ กรุณาลองใหม่';
            errBox.style.display = 'block';
            submitBtn.disabled = false;
            submitBtn.textContent = 'ยืนยันรับรหัสของแถม';
            return;
          }
          form.style.display = 'none';
          document.getElementById('drdGiftSuccessName').textContent = res.data.gift_name;
          document.getElementById('drdGiftSuccessCode').textContent = res.data.claim_code;
          document.getElementById('drdGiftSuccessExp').textContent = res.data.expires_at;
          document.getElementById('drdGiftSuccess').style.display = 'block';
        })
        .catch(function() {
          errBox.textContent = 'เกิดข้อผิดพลาดในการเชื่อมต่อ กรุณาลองใหม่อีกครั้ง';
          errBox.style.display = 'block';
          submitBtn.disabled = false;
          submitBtn.textContent = 'ยืนยันรับรหัสของแถม';
        });
      });
    }

    var copyBtn = document.getElementById('drdGiftCopyBtn');
    if (copyBtn) {
      copyBtn.addEventListener('click', function() {
        var code = document.getElementById('drdGiftSuccessCode').textContent;
        if (navigator.clipboard && code) {
          navigator.clipboard.writeText(code).then(function() {
            copyBtn.textContent = '✓ คัดลอกรหัสแล้ว';
          });
        }
      });
    }

    initSession();
  })();
</script>
