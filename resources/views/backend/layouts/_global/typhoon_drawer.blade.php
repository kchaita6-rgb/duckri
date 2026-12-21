{{--
  ไฟล์: resources/views/backend/layouts/_global/typhoon_drawer.blade.php
  หน้าที่: Partial ปุ่มลอย (FAB) และหน้าต่างเลื่อน (Drawer) ผู้ช่วยร่างหมายเหตุด้วย Typhoon AI ใช้ได้ทุกหน้าหลังบ้านยกเว้นหน้า /backend/ai-assistant*
  API ที่เรียก: POST /backend/ai-assistant/draft-note (แนบ X-CSRF-TOKEN จาก meta csrf-token)
  การทำงาน: แทรกปุ่มช่วยร่างอัตโนมัติเหนือช่อง textarea (ยกเว้นช่องที่มี class .dr-no-ai) และติดตาม DOM ใหม่ด้วย MutationObserver
--}}
@if(!request()->is('backend/ai-assistant*'))
<style>
  .dr-ai-inline-wrap {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    margin-bottom: 6px;
  }

  .dr-ai-inline-btn {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 4px 10px;
    border-radius: 7px;
    border: 1px solid #B7DFC5;
    background: var(--dr-sage-soft, #E5F4EA);
    color: var(--dr-emerald, #005F2E);
    font-family: inherit;
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
    transition: background-color 0.15s ease, border-color 0.15s ease;
  }

  .dr-ai-inline-btn:hover {
    background: #D1ECD9;
    border-color: var(--dr-emerald, #005F2E);
  }

  .dr-ai-fab {
    position: fixed;
    right: 20px;
    bottom: 20px;
    z-index: 1030;
    display: inline-flex;
    align-items: center;
    gap: 7px;
    height: 40px;
    padding: 0 15px;
    border-radius: 9999px;
    border: 1px solid var(--dr-emerald, #005F2E);
    background: var(--dr-emerald, #005F2E);
    color: #FFFFFF;
    font-family: inherit;
    font-size: 12.5px;
    font-weight: 700;
    box-shadow: 0 8px 20px rgba(0, 95, 46, 0.24);
    cursor: pointer;
    transition: background-color 0.15s ease, transform 0.15s ease;
  }

  .dr-ai-fab:hover {
    background: var(--dr-emerald-dark, #004520);
    transform: translateY(-1px);
  }

  .dr-ai-drawer-backdrop {
    display: none;
    position: fixed;
    inset: 0;
    z-index: 2060;
    background: rgba(17, 28, 21, 0.45);
    justify-content: flex-end;
  }

  .dr-ai-drawer-backdrop.is-open {
    display: flex;
  }

  .dr-ai-drawer {
    width: min(460px, 100vw);
    height: 100%;
    background: var(--dr-surface, #FFFFFF);
    border-left: 1px solid var(--dr-border, #D9E2DA);
    display: flex;
    flex-direction: column;
    overflow: hidden;
  }

  .dr-ai-drawer-head {
    padding: 15px 18px;
    border-bottom: 1px solid var(--dr-border, #D9E2DA);
    background: var(--dr-sage-soft, #E5F4EA);
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
  }

  .dr-ai-drawer-head h3 {
    margin: 0;
    font-size: 15.5px;
    font-weight: 800;
    color: var(--dr-ink, #111C15);
    display: flex;
    align-items: center;
    gap: 7px;
  }

  .dr-ai-drawer-body {
    flex: 1;
    overflow-y: auto;
    padding: 16px 18px;
    display: flex;
    flex-direction: column;
    gap: 12px;
  }

  .dr-ai-drawer-ctx {
    padding: 9px 12px;
    border-radius: 9px;
    background: var(--dr-subtle, #F1F4F2);
    border: 1px solid var(--dr-border, #D9E2DA);
    font-size: 12px;
    color: var(--dr-ink-sec, #2F3F34);
  }

  .dr-ai-drawer-label {
    display: block;
    font-size: 12px;
    font-weight: 700;
    color: var(--dr-ink-sec, #2F3F34);
    margin-bottom: 5px;
  }

  .dr-ai-drawer-input,
  .dr-ai-drawer-select,
  .dr-ai-drawer-textarea {
    width: 100%;
    border: 1px solid var(--dr-border, #D9E2DA);
    border-radius: 8px;
    padding: 8px 10px;
    font-family: inherit;
    font-size: 13px;
    color: var(--dr-ink, #111C15);
    background: #FFFFFF;
  }

  .dr-ai-drawer-textarea {
    min-height: 150px;
    resize: vertical;
    line-height: 1.6;
  }

  .dr-ai-drawer-presets {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
  }

  .dr-ai-preset-chip {
    padding: 4px 9px;
    border-radius: 7px;
    border: 1px solid var(--dr-border, #D9E2DA);
    background: var(--dr-canvas, #F8FAF9);
    color: var(--dr-ink-sec, #2F3F34);
    font-size: 11.5px;
    font-weight: 600;
    cursor: pointer;
  }

  .dr-ai-preset-chip:hover {
    background: var(--dr-sage-soft, #E5F4EA);
    color: var(--dr-emerald, #005F2E);
  }

  .dr-ai-drawer-foot {
    padding: 12px 18px;
    border-top: 1px solid var(--dr-border, #D9E2DA);
    background: var(--dr-subtle, #F1F4F2);
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    flex-wrap: wrap;
  }

  @media (max-width: 600px) {
    .dr-ai-fab {
      right: 12px;
      bottom: 12px;
      height: 36px;
      padding: 0 12px;
      font-size: 11.5px;
    }
  }

  @media print {
    .dr-ai-inline-wrap,
    .dr-ai-fab,
    .dr-ai-drawer-backdrop {
      display: none !important;
    }
  }
</style>

{{-- ปุ่มลอยมุมขวาล่างสำหรับเปิดหน้าต่างผู้ช่วยร่างหมายเหตุ Typhoon AI --}}
<button type="button" id="drTyphoonFab" class="dr-ai-fab" title="เปิดผู้ช่วยร่างหมายเหตุด้วย Typhoon AI">
  <span>⚡ ร่างหมายเหตุด้วย Typhoon AI</span>
</button>

{{-- หน้าต่าง Drawer ผู้ช่วย Typhoon AI (เลือกโมเดล, โทนข้อความ, Preset, ช่องแสดงผล และปุ่มคัดลอก/แทรกลงช่องเดิม) --}}
<div id="drTyphoonDrawerBackdrop" class="dr-ai-drawer-backdrop" role="dialog" aria-modal="true" aria-labelledby="drTyphoonDrawerTitle" hidden>
  <div class="dr-ai-drawer">
    <div class="dr-ai-drawer-head">
      <h3 id="drTyphoonDrawerTitle">
        <span class="material-symbols-outlined" style="color:var(--dr-emerald);">auto_awesome</span>
        <span>ร่างหมายเหตุด้วย Typhoon AI</span>
      </h3>
      <button type="button" id="drTyphoonDrawerClose" class="dr-btn dr-btn-sm" aria-label="ปิดหน้าต่าง AI">×</button>
    </div>

    <div class="dr-ai-drawer-body">
      <div class="dr-ai-drawer-ctx" id="drTyphoonCtxBox">
        หน้าปัจจุบัน: <strong id="drTyphoonCtxPage">-</strong>
      </div>

      <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
        <div>
          <label class="dr-ai-drawer-label" for="drTyphoonDrawerModel">โมเดล Typhoon</label>
          <select id="drTyphoonDrawerModel" class="dr-ai-drawer-select">
            <option value="typhoon-v2.5-30b-a3b-instruct" selected>Typhoon v2.5 30B A3B Instruct</option>
          </select>
        </div>
        <div>
          <label class="dr-ai-drawer-label" for="drTyphoonDrawerTone">โทนข้อความ</label>
          <select id="drTyphoonDrawerTone" class="dr-ai-drawer-select">
            <option value="formal_b2b" selected>ทางการ B2B</option>
            <option value="concise">สั้น กระชับ</option>
            <option value="follow_up">ติดตาม/แจ้งสถานะ</option>
          </select>
        </div>
      </div>

      <div>
        <label class="dr-ai-drawer-label" for="drTyphoonDrawerPrompt">คำสั่งหรือคีย์เวิร์ดที่ต้องการให้ช่วยร่าง</label>
        <input type="text" id="drTyphoonDrawerPrompt" class="dr-ai-drawer-input" placeholder="เช่น แจ้งลูกค้าว่ากำลังจัดส่งวันนี้ เลขพัสดุรออัปเดตเย็นนี้">
        <div class="dr-ai-drawer-presets" style="margin-top:8px;">
          <button type="button" class="dr-ai-preset-chip" data-ai-preset="แจ้งยืนยันรับคำสั่งซื้อและกำลังเตรียมจัดส่งสินค้า">เตรียมจัดส่ง</button>
          <button type="button" class="dr-ai-preset-chip" data-ai-preset="แจ้งส่งใบเสนอราคาทางอีเมลเรียบร้อยแล้ว พร้อมนัดคุยสเปคเพิ่มเติม">ส่งใบเสนอราคาแล้ว</button>
          <button type="button" class="dr-ai-preset-chip" data-ai-preset="สรุปรายละเอียดงานและปัญหาที่ต้องติดตามต่อให้ทีม">สรุปรายละเอียดงาน</button>
        </div>
      </div>

      <div>
        <button type="button" id="drTyphoonDrawerGenerate" class="dr-btn dr-btn-primary" style="width:100%;">
          <span class="material-symbols-outlined" style="font-size:17px;">bolt</span>
          <span>ให้ Typhoon ร่างข้อความ</span>
        </button>
      </div>

      <div>
        <label class="dr-ai-drawer-label" for="drTyphoonDrawerOutput">ผลลัพธ์จาก Typhoon AI (ตรวจแก้ก่อนแทรกได้)</label>
        <textarea id="drTyphoonDrawerOutput" class="dr-ai-drawer-textarea dr-no-ai" placeholder="ข้อความที่ AI ร่างให้จะปรากฏที่นี่..."></textarea>
        <div id="drTyphoonDrawerStatus" style="font-size:12px;color:var(--dr-ink-muted);margin-top:5px;"></div>
      </div>
    </div>

    <div class="dr-ai-drawer-foot">
      <a href="/backend/ai-assistant" class="dr-btn dr-btn-sm">เปิดศูนย์ AI เต็มหน้าจอ</a>
      <div style="display:flex;gap:6px;">
        <button type="button" id="drTyphoonDrawerCopy" class="dr-btn dr-btn-sm">คัดลอก</button>
        <button type="button" id="drTyphoonDrawerInsert" class="dr-btn dr-btn-primary dr-btn-sm" style="display:none;">แทรกลงช่องข้อความ</button>
      </div>
    </div>
  </div>
</div>

{{-- สคริปต์ควบคุมการเปิด/ปิด Drawer, เรียก API /backend/ai-assistant/draft-note และแทรกปุ่มช่วยร่างใน textarea --}}
<script>
  (function () {
    var backdrop = document.getElementById('drTyphoonDrawerBackdrop');
    var closeBtn = document.getElementById('drTyphoonDrawerClose');
    var fabBtn = document.getElementById('drTyphoonFab');
    var genBtn = document.getElementById('drTyphoonDrawerGenerate');
    var insertBtn = document.getElementById('drTyphoonDrawerInsert');
    var copyBtn = document.getElementById('drTyphoonDrawerCopy');
    var promptInput = document.getElementById('drTyphoonDrawerPrompt');
    var outputArea = document.getElementById('drTyphoonDrawerOutput');
    var statusEl = document.getElementById('drTyphoonDrawerStatus');
    var ctxPageEl = document.getElementById('drTyphoonCtxPage');
    var modelSel = document.getElementById('drTyphoonDrawerModel');
    var toneSel = document.getElementById('drTyphoonDrawerTone');
    var activeTargetTextarea = null;

    if (!backdrop || !genBtn) return;

    function resolveFieldLabel(textarea) {
      if (!textarea) return 'หมายเหตุ / ข้อความ';
      var formGroup = textarea.closest('.form-group, div');
      if (formGroup) {
        var lbl = formGroup.querySelector('label');
        if (lbl && lbl.textContent.trim()) return lbl.textContent.trim();
      }
      return textarea.getAttribute('placeholder') || textarea.getAttribute('name') || 'หมายเหตุ';
    }

    function openTyphoonDrawer(targetTextarea) {
      activeTargetTextarea = targetTextarea || null;
      var pageTitle = document.title.replace(/\s*—\s*DuckRiders.*$/, '').trim() || window.location.pathname;
      if (ctxPageEl) {
        ctxPageEl.textContent = activeTargetTextarea
          ? (pageTitle + ' · ช่อง "' + resolveFieldLabel(activeTargetTextarea) + '"')
          : pageTitle;
      }
      if (insertBtn) {
        insertBtn.style.display = activeTargetTextarea ? 'inline-flex' : 'none';
      }
      if (statusEl) statusEl.textContent = '';
      syncOutputActionButtons();
      backdrop.hidden = false;
      backdrop.classList.add('is-open');
      if (promptInput) promptInput.focus();
    }

    function syncOutputActionButtons() {
      var hasText = Boolean(outputArea && outputArea.value.trim() !== '');
      if (insertBtn) insertBtn.disabled = !hasText;
      if (copyBtn) copyBtn.disabled = !hasText;
    }

    function closeTyphoonDrawer() {
      backdrop.classList.remove('is-open');
      backdrop.hidden = true;
    }

    function injectButtonsIntoTextareas(root) {
      var scope = root && root.querySelectorAll ? root : document;
      var areas = scope.querySelectorAll('textarea');
      areas.forEach(function (ta) {
        if (ta.classList.contains('dr-no-ai') || ta.closest('#drTyphoonDrawerBackdrop')) return;
        if (ta.dataset.drAiInjected === '1') return;
        if (ta.style.display === 'none' && !ta.nextElementSibling) return;

        ta.dataset.drAiInjected = '1';
        var wrap = document.createElement('div');
        wrap.className = 'dr-ai-inline-wrap';
        var btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'dr-ai-inline-btn';
        btn.textContent = '⚡ ร่างหมายเหตุด้วย Typhoon AI';
        btn.addEventListener('click', function () {
          openTyphoonDrawer(ta);
        });
        wrap.appendChild(btn);

        if (ta.parentNode) {
          ta.parentNode.insertBefore(wrap, ta);
        }
      });
    }

    if (fabBtn) {
      fabBtn.addEventListener('click', function () {
        var firstArea = document.querySelector('.dr-content-area textarea:not(.dr-no-ai)');
        openTyphoonDrawer(firstArea || null);
      });
    }

    if (closeBtn) closeBtn.addEventListener('click', closeTyphoonDrawer);
    backdrop.addEventListener('click', function (e) {
      if (e.target === backdrop) closeTyphoonDrawer();
    });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && backdrop.classList.contains('is-open')) closeTyphoonDrawer();
    });

    backdrop.querySelectorAll('[data-ai-preset]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        if (promptInput) {
          promptInput.value = btn.getAttribute('data-ai-preset') || '';
          promptInput.focus();
        }
      });
    });

    genBtn.addEventListener('click', function () {
      var csrfMeta = document.querySelector('meta[name="csrf-token"]');
      var csrfToken = csrfMeta ? csrfMeta.getAttribute('content') : '';

      var recType = activeTargetTextarea ? (activeTargetTextarea.getAttribute('data-ai-record-type') || 'general') : 'general';
      var recIdRaw = activeTargetTextarea ? activeTargetTextarea.getAttribute('data-ai-record-id') : '';
      var recId = recIdRaw ? Number(recIdRaw) : null;

      genBtn.disabled = true;
      genBtn.textContent = 'กำลังให้ Typhoon ร่างข้อความ...';
      if (statusEl) statusEl.textContent = 'กำลังเชื่อมต่อ Typhoon AI...';

      fetch('/backend/ai-assistant/draft-note', {
        method: 'POST',
        credentials: 'same-origin',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
          'X-CSRF-TOKEN': csrfToken
        },
        body: JSON.stringify({
          model: modelSel ? modelSel.value : 'typhoon-v2.5-30b-a3b-instruct',
          tone: toneSel ? toneSel.value : 'formal_b2b',
          record_type: recType,
          record_id: recId,
          field_label: resolveFieldLabel(activeTargetTextarea),
          page_title: document.title,
          page_path: window.location.pathname + window.location.search,
          existing_text: activeTargetTextarea ? String(activeTargetTextarea.value || '').slice(0, 600) : '',
          instruction: promptInput ? promptInput.value : ''
        })
      })
        .then(function (res) { return res.json().then(function (d) { return { ok: res.ok, data: d }; }); })
        .then(function (resp) {
          if (!resp.ok || !resp.data || !resp.data.ok) {
            throw new Error((resp.data && resp.data.message) || 'ไม่สามารถร่างข้อความได้');
          }
          if (outputArea) outputArea.value = resp.data.content || '';
          syncOutputActionButtons();
          if (statusEl) statusEl.textContent = 'สร้างข้อความสำเร็จด้วย ' + (resp.data.model || 'Typhoon');
        })
        .catch(function (err) {
          syncOutputActionButtons();
          if (statusEl) statusEl.textContent = 'ผิดพลาด: ' + err.message;
        })
        .finally(function () {
          genBtn.disabled = false;
          genBtn.innerHTML = '<span class="material-symbols-outlined" style="font-size:17px;">bolt</span><span>ให้ Typhoon ร่างข้อความ</span>';
        });
    });

    if (outputArea) {
      outputArea.addEventListener('input', syncOutputActionButtons);
    }

    if (insertBtn) {
      insertBtn.addEventListener('click', function () {
        if (!activeTargetTextarea || !outputArea || !outputArea.value.trim()) return;
        activeTargetTextarea.value = outputArea.value;
        activeTargetTextarea.dispatchEvent(new Event('input', { bubbles: true }));
        activeTargetTextarea.dispatchEvent(new Event('change', { bubbles: true }));
        closeTyphoonDrawer();
      });
    }

    if (copyBtn) {
      copyBtn.addEventListener('click', function () {
        if (!outputArea || !outputArea.value) return;
        if (navigator.clipboard && navigator.clipboard.writeText) {
          navigator.clipboard.writeText(outputArea.value);
        } else {
          outputArea.select();
          document.execCommand('copy');
        }
        if (statusEl) statusEl.textContent = 'คัดลอกข้อความเรียบร้อย';
      });
    }

    document.addEventListener('DOMContentLoaded', function () {
      injectButtonsIntoTextareas(document);
      if ('MutationObserver' in window) {
        var obs = new MutationObserver(function (mutations) {
          mutations.forEach(function (m) {
            m.addedNodes.forEach(function (node) {
              if (node && node.nodeType === 1) {
                injectButtonsIntoTextareas(node);
              }
            });
          });
        });
        obs.observe(document.body, { childList: true, subtree: true });
      }
    });
  })();
</script>
@endif
