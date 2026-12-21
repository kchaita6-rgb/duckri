{{--
  ไฟล์: resources/views/backend/goods/_type_style_editor.blade.php
  หน้าที่: Partial ตัวแก้ไขชื่อและพื้นหลัง Sidebar หน้า /products แบบ Visual Studio (รองรับโหมดค่าเริ่มต้น/สีเดียว/ไล่เฉดสี Gradient, ชุดสีสำเร็จรูป Presets, Color Picker HSV/RGB/HEX, แก้ไขโค้ด CSS ตรง และ Preview แบบเรียลไทม์)
  ใช้งานร่วมกับ: manage_type_product.blade.php (editorMode='create') และ edit_type_product.blade.php (editorMode='edit')
  ตัวแปรที่รับเข้ามา: $editorMode, $formAction, $typeItem, $allTypes
--}}
@push('styles')
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Prompt:wght@400;500;600;700&display=swap">
@endpush
@php
  $editorMode = $editorMode ?? 'create';
  $isEdit = ($editorMode === 'edit');
  $typeItem = $typeItem ?? null;
  $allTypes = $allTypes ?? collect();
  $initialName = old('name', $isEdit && $typeItem ? ($typeItem->name ?? '') : '');
  $defaultEffectiveStyle = ($isEdit && $typeItem && method_exists($typeItem, 'effectiveSidebarStyle'))
    ? $typeItem->effectiveSidebarStyle()
    : '';
  $initialStyle = old('sidebar_style', $defaultEffectiveStyle);
@endphp

{{-- โครงสร้าง 2 คอลัมน์: ซ้าย=ฟอร์มตั้งชื่อและตัวแต่งสี/Gradient, ขวา=ตัวอย่าง Sidebar หน้า /products แบบเรียลไทม์ --}}
<div class="row dr-type-studio-grid">
  <!-- LEFT: Name + Background / Gradient / Color Picker / Code Editor -->
  <div class="col-lg-7">
    <form action="{{ $formAction }}" method="post" id="drTypeStyleForm">
      @csrf
      @if($isEdit && $typeItem)
        <input type="hidden" name="id" value="{{ $typeItem->id }}">
      @endif

      <div class="dr-studio-panel mb-3">
        <div class="dr-studio-panel-head">
          <span class="dr-studio-step">1</span>
          <div>
            <div class="dr-studio-title">{{ $isEdit ? 'แก้ไขชื่อประเภทสินค้า' : 'ชื่อประเภทสินค้าใหม่' }}</div>
            <div class="dr-studio-sub">ข้อความจะแสดงบนแถบเมนู Sidebar ในหน้า <code class="dr-code">/products</code> (ตัวพิมพ์ใหญ่ตามสไตล์หน้าเว็บ)</div>
          </div>
        </div>
        <div class="form-group mb-0">
          <input
            type="text"
            class="form-control dr-name-input"
            id="drTypeNameInput"
            name="name"
            maxlength="64"
            value="{{ $initialName }}"
            placeholder="เช่น Sensor & Vision, Pneumatics, Robotic Arm..."
            required>
        </div>
      </div>

      <div class="dr-studio-panel mb-3">
        <div class="dr-studio-panel-head">
          <span class="dr-studio-step">2</span>
          <div>
            <div class="dr-studio-title">ตั้งค่าพื้นหลัง Sidebar (Background &amp; Gradient)</div>
            <div class="dr-studio-sub">เลือกสีเดียว (Paint Bucket), ไล่เฉดสี (Linear Gradient) หรือปรับโค้ด CSS เองได้ทันที</div>
          </div>
        </div>

        <!-- Tool / Mode Switcher (Photoshop-style) -->
        <div class="dr-tool-switcher mb-3" role="group" aria-label="โหมดพื้นหลัง">
          <button type="button" class="dr-tool-btn" data-mode="default" id="drModeDefaultBtn">
            <i class="fa-solid fa-ban"></i>
            <span>ค่าเริ่มต้น (เทา)</span>
          </button>
          <button type="button" class="dr-tool-btn" data-mode="solid" id="drModeSolidBtn">
            <i class="fa-solid fa-fill-drip"></i>
            <span>สีเดียว (Paint Bucket)</span>
          </button>
          <button type="button" class="dr-tool-btn" data-mode="gradient" id="drModeGradientBtn">
            <i class="fa-solid fa-sliders"></i>
            <span>ไล่เฉดสี (Linear Gradient)</span>
          </button>
        </div>

        <!-- Preset Swatches (DefaultGradient style) -->
        <div class="mb-3">
          <div class="dr-mini-label mb-2">
            <span>ชุดสีสำเร็จรูป (Presets)</span>
            <span class="text-muted" style="font-weight: 400;">คลิกเพื่อใช้งานทันที</span>
          </div>
          <div class="dr-preset-grid" id="drPresetGrid">
            <button type="button" class="dr-preset-chip" data-style="background: linear-gradient(90deg, #d8ccff 0%, #d0e4ff 50%, #c4f0fb 100%) !important; color: #1a1a1a;" title="FujiMAC Gradient">
              <span class="dr-preset-swatch" style="background: linear-gradient(90deg, #d8ccff 0%, #d0e4ff 50%, #c4f0fb 100%);"></span>
              <span class="dr-preset-name">FujiMAC</span>
            </button>
            <button type="button" class="dr-preset-chip" data-style="background: linear-gradient(90deg, #ffe0cc 0%, #ffd0b0 50%, #ffc499 100%) !important; color: #1a1a1a;" title="TOYO Robotics Gradient">
              <span class="dr-preset-swatch" style="background: linear-gradient(90deg, #ffe0cc 0%, #ffd0b0 50%, #ffc499 100%);"></span>
              <span class="dr-preset-name">TOYO</span>
            </button>
            <button type="button" class="dr-preset-chip" data-style="background: linear-gradient(90deg, #d1fae5 0%, #a7f3d0 100%) !important; color: #111c15;" title="Emerald Mint">
              <span class="dr-preset-swatch" style="background: linear-gradient(90deg, #d1fae5 0%, #a7f3d0 100%);"></span>
              <span class="dr-preset-name">Mint</span>
            </button>
            <button type="button" class="dr-preset-chip" data-style="background: linear-gradient(90deg, #e0f2fe 0%, #bae6fd 50%, #c7d2fe 100%) !important; color: #1a1a1a;" title="Sky Ice">
              <span class="dr-preset-swatch" style="background: linear-gradient(90deg, #e0f2fe 0%, #bae6fd 50%, #c7d2fe 100%);"></span>
              <span class="dr-preset-name">Sky Ice</span>
            </button>
            <button type="button" class="dr-preset-chip" data-style="background: linear-gradient(90deg, #fef3c7 0%, #fde68a 100%) !important; color: #1a1a1a;" title="Warm Gold">
              <span class="dr-preset-swatch" style="background: linear-gradient(90deg, #fef3c7 0%, #fde68a 100%);"></span>
              <span class="dr-preset-name">Gold</span>
            </button>
            <button type="button" class="dr-preset-chip" data-style="background: linear-gradient(90deg, #ffe4e6 0%, #fecdd3 100%) !important; color: #1a1a1a;" title="Soft Rose">
              <span class="dr-preset-swatch" style="background: linear-gradient(90deg, #ffe4e6 0%, #fecdd3 100%);"></span>
              <span class="dr-preset-name">Rose</span>
            </button>
            <button type="button" class="dr-preset-chip" data-style="background: linear-gradient(90deg, #005f2e 0%, #0d7a3e 100%) !important; color: #ffffff;" title="DRD Emerald">
              <span class="dr-preset-swatch" style="background: linear-gradient(90deg, #005f2e 0%, #0d7a3e 100%);"></span>
              <span class="dr-preset-name">DRD Green</span>
            </button>
            <button type="button" class="dr-preset-chip" data-style="background: linear-gradient(90deg, #1e293b 0%, #334155 100%) !important; color: #ffffff;" title="Dark Slate">
              <span class="dr-preset-swatch" style="background: linear-gradient(90deg, #1e293b 0%, #334155 100%);"></span>
              <span class="dr-preset-name">Slate</span>
            </button>
            <button type="button" class="dr-preset-chip" data-style="background: #e8611a !important; color: #ffffff;" title="Solid Orange">
              <span class="dr-preset-swatch" style="background: #e8611a;"></span>
              <span class="dr-preset-name">Orange</span>
            </button>
            <button type="button" class="dr-preset-chip" data-style="background: #e0f2fe !important; color: #1a1a1a;" title="Solid Ice Blue">
              <span class="dr-preset-swatch" style="background: #e0f2fe;"></span>
              <span class="dr-preset-name">Ice Blue</span>
            </button>
          </div>
        </div>

        <!-- Solid Color Controls -->
        <div id="drSolidPanel" class="dr-subpanel mb-3" style="display: none;">
          <div class="d-flex flex-wrap align-items-center justify-content-between" style="gap: 10px;">
            <div class="d-flex align-items-center" style="gap: 10px;">
              <button type="button" class="dr-color-badge-btn is-target" id="drSolidTargetBtn" title="คลิกเพื่อเลือกสีพื้นหลัง">
                <span class="dr-color-dot" id="drSolidSwatch"></span>
                <span>สีพื้นหลัง: <code class="dr-code" id="drSolidHexLabel">#d8ccff</code></span>
              </button>
            </div>
            <div class="text-muted" style="font-size: 12px;">ใช้ถาดสีด้านล่างเพื่อปรับสีที่ต้องการ</div>
          </div>
        </div>

        <!-- Linear Gradient Editor (Photoshop Gradient Editor style) -->
        <div id="drGradientPanel" class="dr-subpanel mb-3" style="display: none;">
          <div class="d-flex flex-wrap align-items-center justify-content-between mb-2" style="gap: 8px;">
            <div class="dr-mini-label mb-0">Gradient Editor (คลิกหรือลากจุดสีบนแถบ / ดับเบิลคลิกเพื่อเพิ่มจุดสี)</div>
            <div class="d-flex align-items-center" style="gap: 6px;">
              <button type="button" class="btn btn-xs btn-outline-secondary" id="drAddStopBtn">
                <i class="fa-solid fa-plus"></i> เพิ่มจุดสี
              </button>
              <button type="button" class="btn btn-xs btn-outline-secondary" id="drReverseStopsBtn" title="สลับทิศทางสี">
                <i class="fa-solid fa-right-left"></i> Reverse
              </button>
            </div>
          </div>

          <!-- Gradient Bar + Draggable Stop Handles -->
          <div class="dr-grad-editor-box mb-3">
            <div class="dr-grad-bar" id="drGradBar" title="คลิกบนแถบเพื่อเพิ่มจุดสี"></div>
            <div class="dr-grad-stops-track" id="drGradStopsTrack"></div>
          </div>

          <!-- Selected Stop & Angle Controls -->
          <div class="row align-items-center" style="row-gap: 8px;">
            <div class="col-md-7">
              <div class="dr-stop-inspector">
                <span class="dr-mini-label mb-0" id="drSelectedStopLabel">จุดสี #1</span>
                <button type="button" class="dr-stop-color-trigger" id="drStopColorTrigger" title="เลือกสีของจุดนี้">
                  <span class="dr-color-dot" id="drSelectedStopDot"></span>
                  <code class="dr-code" id="drSelectedStopHex">#d8ccff</code>
                </button>
                <div class="input-group input-group-sm" style="width: 102px;">
                  <input type="number" class="form-control" id="drStopPosInput" min="0" max="100" value="0">
                  <div class="input-group-append"><span class="input-group-text">%</span></div>
                </div>
                <button type="button" class="btn btn-xs btn-outline-danger" id="drDeleteStopBtn" title="ลบจุดสีนี้">
                  <i class="fa-solid fa-trash"></i>
                </button>
              </div>
            </div>
            <div class="col-md-5">
              <div class="d-flex align-items-center justify-content-md-end" style="gap: 6px; flex-wrap: wrap;">
                <span class="dr-mini-label mb-0">มุม:</span>
                <div class="btn-group btn-group-sm" role="group">
                  <button type="button" class="btn btn-outline-secondary dr-angle-preset" data-angle="0">0°</button>
                  <button type="button" class="btn btn-outline-secondary dr-angle-preset" data-angle="45">45°</button>
                  <button type="button" class="btn btn-outline-secondary dr-angle-preset" data-angle="90">90°</button>
                  <button type="button" class="btn btn-outline-secondary dr-angle-preset" data-angle="135">135°</button>
                  <button type="button" class="btn btn-outline-secondary dr-angle-preset" data-angle="180">180°</button>
                </div>
                <div class="input-group input-group-sm" style="width: 88px;">
                  <input type="number" class="form-control" id="drAngleInput" min="0" max="360" value="90">
                  <div class="input-group-append"><span class="input-group-text">deg</span></div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Text Color & Photoshop Color Picker -->
        <div id="drColorPickerPanel" class="dr-subpanel mb-3" style="display: none;">
          <div class="d-flex flex-wrap align-items-center justify-content-between mb-2" style="gap: 8px;">
            <div class="d-flex align-items-center" style="gap: 6px; flex-wrap: wrap;">
              <span class="dr-mini-label mb-0">กำลังเลือกสีให้:</span>
              <button type="button" class="dr-target-pill is-active" data-target="bg" id="drTargetBgBtn">
                <span class="dr-color-dot" id="drTargetBgDot"></span>
                <span>สีพื้นหลัง</span>
              </button>
              <button type="button" class="dr-target-pill" data-target="text" id="drTargetTextBtn">
                <span class="dr-color-dot" id="drTargetTextDot"></span>
                <span>สีตัวอักษร (<code class="dr-code" id="drTextHexLabel">#1a1a1a</code>)</span>
              </button>
            </div>
            <div class="d-flex align-items-center" style="gap: 4px;">
              <button type="button" class="btn btn-xs btn-outline-secondary" id="drQuickTextDarkBtn">อักษรเข้ม (#1a1a1a)</button>
              <button type="button" class="btn btn-xs btn-outline-secondary" id="drQuickTextLightBtn">อักษรขาว (#ffffff)</button>
            </div>
          </div>

          <div class="dr-ps-picker">
            <div class="dr-ps-canvases">
              <div class="dr-ps-sb-wrap" id="drSbWrap">
                <canvas id="drSbCanvas" width="220" height="150"></canvas>
                <span class="dr-ps-reticle" id="drSbReticle"></span>
              </div>
              <div class="dr-ps-hue-wrap" id="drHueWrap">
                <canvas id="drHueCanvas" width="22" height="150"></canvas>
                <span class="dr-ps-hue-thumb" id="drHueThumb"></span>
              </div>
            </div>

            <div class="dr-ps-fields">
              <div class="d-flex align-items-center mb-2" style="gap: 8px;">
                <div class="dr-ps-preview-box" id="drPickerPreviewBox"></div>
                <div class="flex-fill">
                  <div class="input-group input-group-sm">
                    <div class="input-group-prepend"><span class="input-group-text">#</span></div>
                    <input type="text" class="form-control font-mono-code" id="drPickerHexInput" maxlength="7" value="d8ccff" aria-label="Hex color">
                    <div class="input-group-append">
                      <input type="color" id="drNativeColorInput" value="#d8ccff" title="เปิดตัวเลือกสีระบบ" style="width: 34px; height: 31px; padding: 2px; border: 1px solid #ced4da; border-left: 0; background: #fff; cursor: pointer;">
                    </div>
                  </div>
                </div>
              </div>

              <div class="dr-rgb-row mb-2">
                <div class="input-group input-group-sm">
                  <div class="input-group-prepend"><span class="input-group-text">R</span></div>
                  <input type="number" class="form-control" id="drPickerR" min="0" max="255" value="216">
                </div>
                <div class="input-group input-group-sm">
                  <div class="input-group-prepend"><span class="input-group-text">G</span></div>
                  <input type="number" class="form-control" id="drPickerG" min="0" max="255" value="204">
                </div>
                <div class="input-group input-group-sm">
                  <div class="input-group-prepend"><span class="input-group-text">B</span></div>
                  <input type="number" class="form-control" id="drPickerB" min="0" max="255" value="255">
                </div>
              </div>

              <div class="dr-mini-label mb-1">ถาดสี (Color Swatches)</div>
              <div class="dr-swatches-grid" id="drColorSwatches"></div>
            </div>
          </div>
        </div>

        <!-- Direct CSS Code Editor (Bi-directional auto-sync) -->
        <div class="dr-code-editor-box">
          <div class="d-flex flex-wrap align-items-center justify-content-between mb-1" style="gap: 6px;">
            <label for="drSidebarStyleCode" class="dr-mini-label mb-0">
              <i class="fa-solid fa-code mr-1"></i> โค้ด CSS (อัพเดตอัตโนมัติ / ปรับโค้ดเองได้)
            </label>
            <div class="d-flex align-items-center" style="gap: 6px;">
              <button type="button" class="btn btn-xs btn-outline-secondary" id="drApplyExampleBtn">ใช้ตัวอย่าง FujiMAC</button>
              <button type="button" class="btn btn-xs btn-outline-secondary" id="drCopyCssBtn">คัดลอก</button>
              <button type="button" class="btn btn-xs btn-outline-secondary" id="drResetCssBtn">ล้าง</button>
            </div>
          </div>
          <textarea
            class="form-control font-mono-code dr-css-textarea"
            id="drSidebarStyleCode"
            name="sidebar_style"
            rows="3"
            placeholder="เช่น background: linear-gradient(90deg, #d8ccff 0%, #d0e4ff 50%, #c4f0fb 100%) !important; color: #1a1a1a;">{{ $initialStyle }}</textarea>
          <div class="d-flex align-items-center justify-content-between mt-1" style="font-size: 11.5px; color: var(--dr-ink-muted);">
            <span id="drCodeSyncHint">ค่าว่าง = ใช้สีเทาค่าเริ่มต้นของระบบ (#bebebe57)</span>
            <span id="drCopyFeedback" style="color: var(--dr-emerald); font-weight: 600; display: none;">คัดลอกแล้ว!</span>
          </div>
        </div>
      </div>

      <div class="d-flex align-items-center justify-content-between flex-wrap" style="gap: 10px;">
        <a href="{{ $isEdit ? '/backend/manage_type_product' : '/backend/newproduct' }}" class="btn btn-secondary">
          <i class="fa-solid fa-arrow-left mr-1"></i> กลับ
        </a>
        <button type="submit" class="btn btn-primary">
          @if($isEdit)
            <i class="fa-solid fa-pen-to-square mr-1"></i> บันทึกการแก้ไข
          @else
            <i class="fa-solid fa-square-plus mr-1"></i> เพิ่มประเภทใหม่
          @endif
        </button>
      </div>
    </form>
  </div>

  <!-- RIGHT: Live Preview of /products Sidebar -->
  <div class="col-lg-5 mt-4 mt-lg-0">
    <div class="dr-preview-sticky">
      <div class="dr-preview-card">
        <div class="dr-preview-head">
          <div>
            <div class="dr-preview-title">
              <span class="dr-live-dot"></span>
              Preview หน้าเว็บ <code class="dr-code">/products</code> (Sidebar)
            </div>
            <div class="dr-preview-sub">จำลองแถบหมวดหมู่ด้านซ้ายของหน้าสินค้าแบบเรียลไทม์</div>
          </div>
          <button type="button" class="btn btn-xs btn-outline-secondary" id="drPreviewToggleActiveBtn" title="สลับสถานะ Active/Hover บนรายการที่กำลังแต่ง">
            ทดสอบ Active
          </button>
        </div>

        <div class="dr-preview-viewport">
          <div class="dr-products-preview-wrap" id="drProductsSidebarPreview">
            <!-- สินค้าทั้งหมด -->
            <div class="pv-sidebar-box-2">
              <h4 class="pv-heading" data-pv-item="all">
                <div class="d-flex align-items-center justify-content-between w-100">
                  <div class="pr-2" style="min-width: 0; flex: 1;">สินค้าทั้งหมด</div>
                  <div class="pv-head-menu"><span>แสดง</span></div>
                </div>
              </h4>
            </div>

            @php
              $fujimacRow = $allTypes->first(function ($t) {
                  return strtolower(trim((string) ($t->name ?? ''))) === 'fujimac';
              });
              $toyoRow = $allTypes->first(function ($t) {
                  return stripos((string) ($t->name ?? ''), 'toyo') !== false;
              });
              $editingFujimac = $isEdit && $typeItem && strtolower(trim((string) ($typeItem->name ?? ''))) === 'fujimac';
              $editingToyo = $isEdit && $typeItem && stripos((string) ($typeItem->name ?? ''), 'toyo') !== false;

              $fujimacStyle = $fujimacRow
                ? $fujimacRow->effectiveSidebarStyle()
                : \App\Models\product_type::DEFAULT_FUJIMAC_STYLE;
              $toyoStyle = $toyoRow
                ? $toyoRow->effectiveSidebarStyle()
                : \App\Models\product_type::DEFAULT_TOYO_STYLE;
            @endphp

            <!-- FujiMAC (Always pinned top on /products) -->
            <div class="pv-sidebar-box-2">
              <h4
                class="pv-heading {{ $editingFujimac ? 'is-editing-target' : '' }}"
                @if($editingFujimac) id="drPreviewTargetHeading" @endif
                style="{{ $fujimacStyle }}">
                <div class="d-flex align-items-center justify-content-between w-100">
                  <div class="pr-2" style="min-width: 0; flex: 1; color: inherit;">
                    <div class="font-weight-bold" style="font-size: 0.95rem; letter-spacing: 0.5px;">
                      <span @if($editingFujimac) id="drPreviewTargetLabel" @endif>{{ $editingFujimac ? ($initialName ?: 'FUJIMAC') : 'FUJIMAC' }}</span>
                      @if($editingFujimac)<span class="dr-editing-pill">กำลังแก้ไข</span>@endif
                    </div>
                    <div style="font-size: 0.72rem; opacity: 0.85; line-height: 1.25; margin-top: 2px; font-weight: 500;">
                      ปั๊มเติมอากาศ ยี่ห้อ ฟูจิแมค
                    </div>
                  </div>
                  <div class="pv-head-menu"><span>แสดง</span></div>
                </div>
              </h4>
            </div>

            <!-- TOYO Robotics (Pinned second on /products) -->
            <div class="pv-sidebar-box-2">
              <h4
                class="pv-heading {{ $editingToyo ? 'is-editing-target' : '' }}"
                @if($editingToyo) id="drPreviewTargetHeading" @endif
                style="{{ $toyoStyle }}">
                <div class="d-flex align-items-center justify-content-between w-100">
                  <div class="pr-2" style="min-width: 0; flex: 1; color: inherit;">
                    <div class="font-weight-bold" style="font-size: 0.95rem; letter-spacing: 0.5px;">
                      <span @if($editingToyo) id="drPreviewTargetLabel" @endif>{{ $editingToyo ? ($initialName ?: 'TOYO ROBOTICS') : 'TOYO ROBOTICS' }}</span>
                      @if($editingToyo)<span class="dr-editing-pill">กำลังแก้ไข</span>@endif
                    </div>
                    <div style="font-size: 0.72rem; opacity: 0.85; line-height: 1.25; margin-top: 2px; font-weight: 500;">
                      ELECTRIC ACTUATORS ยี่ห้อ TOYO ROBOTICS
                    </div>
                  </div>
                  <div class="pv-head-menu"><span>แสดง</span></div>
                </div>
              </h4>
            </div>

            <!-- Other DB Product Types -->
            @foreach($allTypes as $tRow)
              @php
                $rawTName = trim((string) ($tRow->name ?? ''));
                if ($rawTName === '' || $rawTName === 'ชื่อประเภทสินค้า' || strtolower($rawTName) === 'fujimac' || stripos($rawTName, 'toyo') !== false) {
                    continue;
                }
                $isCurrentEdit = $isEdit && $typeItem && ((int) $typeItem->id === (int) $tRow->id);
                $rowStyle = \App\Models\product_type::sanitizeSidebarStyle($tRow->sidebar_style ?? '');
              @endphp
              <div class="pv-sidebar-box-2">
                <h4
                  class="pv-heading {{ $isCurrentEdit ? 'is-editing-target' : '' }}"
                  @if($isCurrentEdit) id="drPreviewTargetHeading" @endif
                  @if($rowStyle !== '') style="{{ $rowStyle }}" @endif>
                  <div class="d-flex align-items-center justify-content-between w-100">
                    <div class="pr-2" style="min-width: 0; flex: 1; color: inherit;">
                      <span @if($isCurrentEdit) id="drPreviewTargetLabel" @endif>{{ $isCurrentEdit ? ($initialName ?: $rawTName) : $rawTName }}</span>
                      @if($isCurrentEdit)<span class="dr-editing-pill">กำลังแก้ไข</span>@endif
                    </div>
                    <div class="pv-head-menu"><span>แสดง</span></div>
                  </div>
                </h4>
              </div>
            @endforeach

            <!-- Live New Type Row (Create Mode) -->
            @if(!$isEdit)
              <div class="pv-sidebar-box-2" id="drPreviewNewRowWrap">
                <h4 class="pv-heading is-editing-target" id="drPreviewTargetHeading">
                  <div class="d-flex align-items-center justify-content-between w-100">
                    <div class="pr-2" style="min-width: 0; flex: 1; color: inherit;">
                      <span id="drPreviewTargetLabel">{{ $initialName !== '' ? $initialName : 'ประเภทสินค้าใหม่' }}</span>
                      <span class="dr-editing-pill">รายการใหม่</span>
                    </div>
                    <div class="pv-head-menu"><span>แสดง</span></div>
                  </div>
                </h4>
              </div>
            @endif
          </div>
        </div>

        <div class="dr-preview-foot">
          <i class="fa-solid fa-circle-info mr-1"></i>
          คลิกที่แถบตัวอย่างเพื่อดูสถานะ Active (สีส้ม <code class="dr-code">#ffa45c</code> จะถูกแทนที่เมื่อใส่ <code class="dr-code">!important</code>)
        </div>
      </div>
    </div>
  </div>
</div>

{{-- สไตล์ CSS สำหรับตัวแต่งสี Gradient, Swatches, Color Picker และกล่อง Preview --}}
<style>
  .dr-studio-panel {
    background: var(--dr-surface, #ffffff);
    border: 1px solid var(--dr-border, #d9e2da);
    border-radius: 12px;
    padding: 16px;
  }
  .dr-studio-panel-head {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    margin-bottom: 12px;
  }
  .dr-studio-step {
    width: 24px;
    height: 24px;
    border-radius: 999px;
    background: var(--dr-emerald, #005f2e);
    color: #fff;
    font-size: 12px;
    font-weight: 700;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    margin-top: 2px;
  }
  .dr-studio-title {
    font-size: 14px;
    font-weight: 700;
    color: var(--dr-ink, #111c15);
  }
  .dr-studio-sub {
    font-size: 12px;
    color: var(--dr-ink-muted, #5b6b60);
  }
  .dr-mini-label {
    display: flex;
    align-items: center;
    justify-content: space-between;
    font-size: 12px;
    font-weight: 700;
    color: var(--dr-ink-sec, #2f3f34);
  }

  /* Tool Switcher */
  .dr-tool-switcher {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 8px;
  }
  .dr-tool-btn {
    border: 1px solid var(--dr-border, #d9e2da);
    background: var(--dr-subtle, #f1f4f2);
    color: var(--dr-ink-sec, #2f3f34);
    border-radius: 9px;
    padding: 9px 10px;
    font-size: 12.5px;
    font-weight: 600;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    cursor: pointer;
    transition: all 0.15s ease;
  }
  .dr-tool-btn:hover {
    border-color: var(--dr-emerald, #005f2e);
    background: #fff;
  }
  .dr-tool-btn.is-active {
    background: var(--dr-sage-soft, #e5f4ea);
    border-color: var(--dr-emerald, #005f2e);
    color: var(--dr-emerald, #005f2e);
    box-shadow: 0 0 0 2px rgba(0, 95, 46, 0.12);
  }

  /* Presets */
  .dr-preset-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(105px, 1fr));
    gap: 7px;
  }
  .dr-preset-chip {
    border: 1px solid var(--dr-border, #d9e2da);
    background: #fff;
    border-radius: 8px;
    padding: 4px 6px;
    display: flex;
    align-items: center;
    gap: 6px;
    cursor: pointer;
    font-size: 11.5px;
    font-weight: 600;
    color: var(--dr-ink, #111c15);
    transition: transform 0.12s ease, border-color 0.12s ease;
  }
  .dr-preset-chip:hover {
    border-color: var(--dr-emerald, #005f2e);
    transform: translateY(-1px);
  }
  .dr-preset-swatch {
    width: 20px;
    height: 16px;
    border-radius: 4px;
    border: 1px solid rgba(0, 0, 0, 0.12);
    flex-shrink: 0;
  }
  .dr-preset-name {
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
  }

  .dr-subpanel {
    background: var(--dr-canvas, #f8faf9);
    border: 1px solid var(--dr-border, #d9e2da);
    border-radius: 10px;
    padding: 12px;
  }

  /* Gradient Bar & Stops */
  .dr-grad-editor-box {
    position: relative;
    padding-bottom: 20px;
  }
  .dr-grad-bar {
    height: 28px;
    border-radius: 6px;
    border: 1px solid rgba(0, 0, 0, 0.2);
    cursor: copy;
    box-shadow: inset 0 1px 2px rgba(0, 0, 0, 0.08);
  }
  .dr-grad-stops-track {
    position: relative;
    height: 18px;
    margin-top: 2px;
  }
  .dr-grad-stop-handle {
    position: absolute;
    top: 2px;
    transform: translateX(-50%);
    width: 16px;
    height: 16px;
    border-radius: 3px;
    border: 2px solid #fff;
    box-shadow: 0 1px 4px rgba(0, 0, 0, 0.45);
    cursor: ew-resize;
    padding: 0;
  }
  .dr-grad-stop-handle::before {
    content: '';
    position: absolute;
    top: -6px;
    left: 50%;
    transform: translateX(-50%);
    border-left: 4px solid transparent;
    border-right: 4px solid transparent;
    border-bottom: 5px solid #334155;
  }
  .dr-grad-stop-handle.is-selected {
    outline: 2px solid var(--dr-emerald, #005f2e);
    transform: translateX(-50%) scale(1.12);
    z-index: 3;
  }

  .dr-stop-inspector {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
  }
  .dr-stop-color-trigger,
  .dr-color-badge-btn,
  .dr-target-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    border: 1px solid var(--dr-border-strong, #bfc9bd);
    background: #fff;
    border-radius: 7px;
    padding: 4px 8px;
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
  }
  .dr-target-pill.is-active,
  .dr-color-badge-btn.is-target {
    border-color: var(--dr-emerald, #005f2e);
    background: var(--dr-sage-soft, #e5f4ea);
    color: var(--dr-emerald, #005f2e);
  }
  .dr-color-dot {
    width: 14px;
    height: 14px;
    border-radius: 4px;
    border: 1px solid rgba(0, 0, 0, 0.25);
    display: inline-block;
    flex-shrink: 0;
  }

  /* Photoshop Color Picker */
  .dr-ps-picker {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    align-items: flex-start;
  }
  .dr-ps-canvases {
    display: flex;
    gap: 8px;
    align-items: stretch;
  }
  .dr-ps-sb-wrap {
    position: relative;
    width: 220px;
    height: 150px;
    border-radius: 6px;
    overflow: hidden;
    border: 1px solid rgba(0, 0, 0, 0.2);
    cursor: crosshair;
    user-select: none;
  }
  .dr-ps-sb-wrap canvas {
    display: block;
    width: 220px;
    height: 150px;
  }
  .dr-ps-reticle {
    position: absolute;
    width: 12px;
    height: 12px;
    border-radius: 999px;
    border: 2px solid #fff;
    box-shadow: 0 0 0 1px rgba(0, 0, 0, 0.65);
    transform: translate(-50%, -50%);
    pointer-events: none;
  }
  .dr-ps-hue-wrap {
    position: relative;
    width: 22px;
    height: 150px;
    border-radius: 6px;
    overflow: hidden;
    border: 1px solid rgba(0, 0, 0, 0.2);
    cursor: ns-resize;
    user-select: none;
  }
  .dr-ps-hue-wrap canvas {
    display: block;
    width: 22px;
    height: 150px;
  }
  .dr-ps-hue-thumb {
    position: absolute;
    left: 0;
    right: 0;
    height: 4px;
    background: #fff;
    border-top: 1px solid #000;
    border-bottom: 1px solid #000;
    transform: translateY(-50%);
    pointer-events: none;
  }
  .dr-ps-fields {
    flex: 1;
    min-width: 190px;
  }
  .dr-ps-preview-box {
    width: 34px;
    height: 31px;
    border-radius: 6px;
    border: 1px solid rgba(0, 0, 0, 0.25);
    flex-shrink: 0;
  }
  .dr-rgb-row {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 6px;
  }
  .dr-swatches-grid {
    display: grid;
    grid-template-columns: repeat(9, 1fr);
    gap: 5px;
  }
  .dr-swatch-cell {
    width: 100%;
    height: 20px;
    border-radius: 4px;
    border: 1px solid rgba(0, 0, 0, 0.2);
    cursor: pointer;
    padding: 0;
    transition: transform 0.1s ease;
  }
  .dr-swatch-cell:hover {
    transform: scale(1.12);
  }

  /* CSS Code Box */
  .dr-css-textarea {
    font-size: 12.5px;
    line-height: 1.5;
    background: #0f172a;
    color: #e2e8f0;
    border: 1px solid #334155;
    border-radius: 8px;
    resize: vertical;
  }
  .dr-css-textarea:focus {
    background: #0f172a;
    color: #f8fafc;
    border-color: var(--dr-emerald, #005f2e);
    box-shadow: 0 0 0 2px rgba(0, 95, 46, 0.2);
  }

  /* Right Preview: /products Sidebar */
  .dr-preview-sticky {
    position: sticky;
    top: 78px;
  }
  .dr-preview-card {
    background: #fff;
    border: 1px solid var(--dr-border, #d9e2da);
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 6px 20px rgba(17, 28, 21, 0.06);
  }
  .dr-preview-head {
    padding: 12px 14px;
    background: var(--dr-subtle, #f1f4f2);
    border-bottom: 1px solid var(--dr-border, #d9e2da);
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
  }
  .dr-preview-title {
    font-size: 13px;
    font-weight: 700;
    color: var(--dr-ink, #111c15);
    display: flex;
    align-items: center;
    gap: 7px;
  }
  .dr-live-dot {
    width: 8px;
    height: 8px;
    border-radius: 999px;
    background: #16a34a;
    display: inline-block;
    box-shadow: 0 0 0 3px rgba(22, 163, 74, 0.18);
  }
  .dr-preview-sub {
    font-size: 11.5px;
    color: var(--dr-ink-muted, #5b6b60);
  }
  .dr-preview-viewport {
    padding: 16px;
    background: #f8f9fa;
    max-height: 580px;
    overflow-y: auto;
  }
  .dr-preview-foot {
    padding: 9px 14px;
    font-size: 11.5px;
    color: var(--dr-ink-muted, #5b6b60);
    background: #fff;
    border-top: 1px solid var(--dr-border, #d9e2da);
  }

  /* Authentic /products Sidebar Replica (.pv-*) */
  .dr-products-preview-wrap {
    max-width: 285px;
    margin: 0 auto;
    font-family: 'Prompt', 'Noto Sans Thai', sans-serif;
  }
  .pv-sidebar-box-2 {
    display: block;
    width: 100%;
    margin-bottom: 18px;
  }
  .pv-sidebar-box-2:last-child {
    margin-bottom: 0;
  }
  .pv-sidebar-box-2 .pv-heading {
    cursor: pointer;
    font-size: 15px;
    font-weight: 400;
    line-height: 1.4;
    text-transform: uppercase;
    border-radius: 6px;
    padding: 8px 12px !important;
    margin: 0;
    background-color: #bebebe57;
    color: #1a1a1a;
    overflow: hidden;
    transition: box-shadow 0.15s ease;
  }
  .pv-sidebar-box-2 .pv-heading.active,
  .pv-sidebar-box-2 .pv-heading:hover {
    background-color: #ffa45c !important;
  }
  .pv-sidebar-box-2 .pv-heading.is-editing-target {
    box-shadow: 0 0 0 2px #005f2e, 0 4px 12px rgba(0, 95, 46, 0.16);
  }
  .pv-head-menu {
    padding: 0;
    flex-shrink: 0;
    margin-left: 8px;
  }
  .pv-head-menu span {
    display: inline-block;
    border-radius: 6px;
    background: #f5f5f5;
    color: #222;
    padding: 4px 10px;
    font-size: 0.8rem;
    line-height: 1.4;
    white-space: nowrap;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.14);
    text-transform: none;
  }
  .dr-editing-pill {
    display: inline-block;
    margin-left: 5px;
    padding: 1px 6px;
    font-size: 10px;
    font-weight: 700;
    border-radius: 999px;
    background: rgba(0, 95, 46, 0.14);
    color: #005f2e;
    border: 1px solid rgba(0, 95, 46, 0.25);
    vertical-align: middle;
    text-transform: none;
  }
  .btn-xs {
    padding: 2px 8px;
    font-size: 11.5px;
    line-height: 1.5;
    border-radius: 6px;
  }

  @media (max-width: 767.98px) {
    .dr-tool-switcher {
      grid-template-columns: 1fr;
    }
  }
</style>

{{-- สคริปต์ควบคุมโหมดสีเดียว/ไล่เฉดสี, วาด Canvas HSV/Hue Picker, ซิงก์โค้ด CSS และอัปเดต Preview แบบเรียลไทม์ --}}
<script>
(function () {
  var SWATCH_COLORS = [
    '#ffffff', '#f8fafc', '#e2e8f0', '#94a3b8', '#475569', '#1a1a1a', '#005f2e', '#0d7a3e', '#e8611a',
    '#d8ccff', '#d0e4ff', '#c4f0fb', '#ffe0cc', '#ffd0b0', '#ffc499', '#d1fae5', '#fef3c7', '#ffe4e6'
  ];

  var state = {
    mode: 'default', // 'default' | 'solid' | 'gradient'
    solidColor: '#d8ccff',
    angle: 90,
    stops: [
      { color: '#d8ccff', pos: 0 },
      { color: '#c4f0fb', pos: 100 }
    ],
    selectedStopIndex: 0,
    textColor: '#1a1a1a',
    pickerTarget: 'bg', // 'bg' | 'text'
    hsv: { h: 254, s: 20, v: 100 }
  };

  var els = {
    nameInput: document.getElementById('drTypeNameInput'),
    codeInput: document.getElementById('drSidebarStyleCode'),
    codeHint: document.getElementById('drCodeSyncHint'),
    copyFeedback: document.getElementById('drCopyFeedback'),
    modeBtns: document.querySelectorAll('.dr-tool-btn'),
    solidPanel: document.getElementById('drSolidPanel'),
    gradientPanel: document.getElementById('drGradientPanel'),
    pickerPanel: document.getElementById('drColorPickerPanel'),
    solidSwatch: document.getElementById('drSolidSwatch'),
    solidHexLabel: document.getElementById('drSolidHexLabel'),
    solidTargetBtn: document.getElementById('drSolidTargetBtn'),
    gradBar: document.getElementById('drGradBar'),
    gradTrack: document.getElementById('drGradStopsTrack'),
    selectedStopLabel: document.getElementById('drSelectedStopLabel'),
    selectedStopDot: document.getElementById('drSelectedStopDot'),
    selectedStopHex: document.getElementById('drSelectedStopHex'),
    stopColorTrigger: document.getElementById('drStopColorTrigger'),
    stopPosInput: document.getElementById('drStopPosInput'),
    deleteStopBtn: document.getElementById('drDeleteStopBtn'),
    addStopBtn: document.getElementById('drAddStopBtn'),
    reverseStopsBtn: document.getElementById('drReverseStopsBtn'),
    angleInput: document.getElementById('drAngleInput'),
    anglePresets: document.querySelectorAll('.dr-angle-preset'),
    targetBgBtn: document.getElementById('drTargetBgBtn'),
    targetTextBtn: document.getElementById('drTargetTextBtn'),
    targetBgDot: document.getElementById('drTargetBgDot'),
    targetTextDot: document.getElementById('drTargetTextDot'),
    textHexLabel: document.getElementById('drTextHexLabel'),
    quickTextDarkBtn: document.getElementById('drQuickTextDarkBtn'),
    quickTextLightBtn: document.getElementById('drQuickTextLightBtn'),
    sbWrap: document.getElementById('drSbWrap'),
    sbCanvas: document.getElementById('drSbCanvas'),
    sbReticle: document.getElementById('drSbReticle'),
    hueWrap: document.getElementById('drHueWrap'),
    hueCanvas: document.getElementById('drHueCanvas'),
    hueThumb: document.getElementById('drHueThumb'),
    pickerPreviewBox: document.getElementById('drPickerPreviewBox'),
    pickerHexInput: document.getElementById('drPickerHexInput'),
    nativeColorInput: document.getElementById('drNativeColorInput'),
    pickerR: document.getElementById('drPickerR'),
    pickerG: document.getElementById('drPickerG'),
    pickerB: document.getElementById('drPickerB'),
    swatchesGrid: document.getElementById('drColorSwatches'),
    applyExampleBtn: document.getElementById('drApplyExampleBtn'),
    copyCssBtn: document.getElementById('drCopyCssBtn'),
    resetCssBtn: document.getElementById('drResetCssBtn'),
    previewTargetHeading: document.getElementById('drPreviewTargetHeading'),
    previewTargetLabel: document.getElementById('drPreviewTargetLabel'),
    previewToggleActiveBtn: document.getElementById('drPreviewToggleActiveBtn'),
    previewWrap: document.getElementById('drProductsSidebarPreview')
  };

  function clamp(num, min, max) {
    return Math.min(max, Math.max(min, num));
  }

  function normalizeHex(hex) {
    if (!hex) return null;
    var clean = String(hex).trim().replace(/^#/, '');
    if (/^[0-9a-fA-F]{3}$/.test(clean)) {
      clean = clean.split('').map(function (c) { return c + c; }).join('');
    }
    if (/^[0-9a-fA-F]{6}$/.test(clean)) {
      return '#' + clean.toLowerCase();
    }
    return null;
  }

  function hexToRgb(hex) {
    var norm = normalizeHex(hex) || '#000000';
    return {
      r: parseInt(norm.slice(1, 3), 16),
      g: parseInt(norm.slice(3, 5), 16),
      b: parseInt(norm.slice(5, 7), 16)
    };
  }

  function rgbToHex(r, g, b) {
    return '#' + [r, g, b].map(function (v) {
      var h = clamp(Math.round(v), 0, 255).toString(16);
      return h.length === 1 ? '0' + h : h;
    }).join('');
  }

  function rgbToHsv(r, g, b) {
    r /= 255; g /= 255; b /= 255;
    var max = Math.max(r, g, b), min = Math.min(r, g, b);
    var d = max - min;
    var h = 0, s = max === 0 ? 0 : d / max, v = max;
    if (d !== 0) {
      if (max === r) h = ((g - b) / d + (g < b ? 6 : 0)) / 6;
      else if (max === g) h = ((b - r) / d + 2) / 6;
      else h = ((r - g) / d + 4) / 6;
    }
    return { h: Math.round(h * 360), s: Math.round(s * 100), v: Math.round(v * 100) };
  }

  function hsvToRgb(h, s, v) {
    h = ((h % 360) + 360) % 360;
    s /= 100;
    v /= 100;
    var c = v * s;
    var x = c * (1 - Math.abs((h / 60) % 2 - 1));
    var m = v - c;
    var r = 0, g = 0, b = 0;
    if (h < 60) { r = c; g = x; }
    else if (h < 120) { r = x; g = c; }
    else if (h < 180) { g = c; b = x; }
    else if (h < 240) { g = x; b = c; }
    else if (h < 300) { r = x; b = c; }
    else { r = c; b = x; }
    return {
      r: Math.round((r + m) * 255),
      g: Math.round((g + m) * 255),
      b: Math.round((b + m) * 255)
    };
  }

  function getActiveTargetColor() {
    if (state.pickerTarget === 'text') {
      return state.textColor;
    }
    if (state.mode === 'solid') {
      return state.solidColor;
    }
    var stop = state.stops[state.selectedStopIndex] || state.stops[0];
    return stop ? stop.color : '#d8ccff';
  }

  function setActiveTargetColor(hex, syncCode) {
    var norm = normalizeHex(hex);
    if (!norm) return;
    if (state.pickerTarget === 'text') {
      state.textColor = norm;
    } else if (state.mode === 'solid') {
      state.solidColor = norm;
    } else {
      if (!state.stops[state.selectedStopIndex]) {
        state.selectedStopIndex = 0;
      }
      state.stops[state.selectedStopIndex].color = norm;
    }
    var rgb = hexToRgb(norm);
    state.hsv = rgbToHsv(rgb.r, rgb.g, rgb.b);
    renderVisualControls();
    if (syncCode !== false) {
      writeCodeFromState();
    }
  }

  function loadColorIntoPicker(hex) {
    var norm = normalizeHex(hex) || '#ffffff';
    var rgb = hexToRgb(norm);
    state.hsv = rgbToHsv(rgb.r, rgb.g, rgb.b);
    renderPickerCanvasesAndInputs();
  }

  function drawHueCanvas() {
    if (!els.hueCanvas) return;
    var ctx = els.hueCanvas.getContext('2d');
    var w = els.hueCanvas.width, h = els.hueCanvas.height;
    var grad = ctx.createLinearGradient(0, 0, 0, h);
    grad.addColorStop(0, '#ff0000');
    grad.addColorStop(1 / 6, '#ffff00');
    grad.addColorStop(2 / 6, '#00ff00');
    grad.addColorStop(3 / 6, '#00ffff');
    grad.addColorStop(4 / 6, '#0000ff');
    grad.addColorStop(5 / 6, '#ff00ff');
    grad.addColorStop(1, '#ff0000');
    ctx.fillStyle = grad;
    ctx.fillRect(0, 0, w, h);
  }

  function drawSbCanvas() {
    if (!els.sbCanvas) return;
    var ctx = els.sbCanvas.getContext('2d');
    var w = els.sbCanvas.width, h = els.sbCanvas.height;
    var hueRgb = hsvToRgb(state.hsv.h, 100, 100);
    ctx.fillStyle = 'rgb(' + hueRgb.r + ',' + hueRgb.g + ',' + hueRgb.b + ')';
    ctx.fillRect(0, 0, w, h);

    var whiteGrad = ctx.createLinearGradient(0, 0, w, 0);
    whiteGrad.addColorStop(0, 'rgba(255,255,255,1)');
    whiteGrad.addColorStop(1, 'rgba(255,255,255,0)');
    ctx.fillStyle = whiteGrad;
    ctx.fillRect(0, 0, w, h);

    var blackGrad = ctx.createLinearGradient(0, 0, 0, h);
    blackGrad.addColorStop(0, 'rgba(0,0,0,0)');
    blackGrad.addColorStop(1, 'rgba(0,0,0,1)');
    ctx.fillStyle = blackGrad;
    ctx.fillRect(0, 0, w, h);
  }

  function renderPickerCanvasesAndInputs() {
    drawSbCanvas();
    var rgb = hsvToRgb(state.hsv.h, state.hsv.s, state.hsv.v);
    var hex = rgbToHex(rgb.r, rgb.g, rgb.b);

    if (els.sbReticle) {
      els.sbReticle.style.left = state.hsv.s + '%';
      els.sbReticle.style.top = (100 - state.hsv.v) + '%';
    }
    if (els.hueThumb) {
      els.hueThumb.style.top = (state.hsv.h / 360 * 100) + '%';
    }
    if (els.pickerPreviewBox) els.pickerPreviewBox.style.background = hex;
    if (els.pickerHexInput) els.pickerHexInput.value = hex.slice(1);
    if (els.nativeColorInput) els.nativeColorInput.value = hex;
    if (els.pickerR) els.pickerR.value = rgb.r;
    if (els.pickerG) els.pickerG.value = rgb.g;
    if (els.pickerB) els.pickerB.value = rgb.b;
  }

  function sortedStops() {
    return state.stops.slice().sort(function (a, b) { return a.pos - b.pos; });
  }

  function buildGradientCssValue() {
    var stops = sortedStops().map(function (st) {
      return st.color + ' ' + Math.round(st.pos) + '%';
    }).join(', ');
    return 'linear-gradient(' + Math.round(state.angle) + 'deg, ' + stops + ')';
  }

  function buildCssFromState() {
    if (state.mode === 'default') {
      return '';
    }
    if (state.mode === 'solid') {
      return 'background: ' + state.solidColor + ' !important; color: ' + state.textColor + ';';
    }
    return 'background: ' + buildGradientCssValue() + ' !important; color: ' + state.textColor + ';';
  }

  function writeCodeFromState() {
    var css = buildCssFromState();
    if (els.codeInput) {
      els.codeInput.value = css;
    }
    applyCssToPreview(css);
  }

  function applyCssToPreview(cssText) {
    if (!els.previewTargetHeading) return;
    var clean = String(cssText || '')
      .replace(/[\r\n]+/g, ' ')
      .replace(/\b(linear-gradient|radial-gradient|rgb|rgba|hsl|hsla)\s+\(/gi, '$1(')
      .trim();

    els.previewTargetHeading.setAttribute('style', clean);

    if (els.codeHint) {
      els.codeHint.textContent = clean === ''
        ? 'ค่าว่าง = ใช้สีเทาค่าเริ่มต้นของระบบ (#bebebe57)'
        : 'กำลังแสดงผลลัพธ์จากโค้ด CSS บน Sidebar /products แบบเรียลไทม์';
    }
  }

  function renderVisualControls() {
    els.modeBtns.forEach(function (btn) {
      btn.classList.toggle('is-active', btn.getAttribute('data-mode') === state.mode);
    });

    els.solidPanel.style.display = (state.mode === 'solid') ? 'block' : 'none';
    els.gradientPanel.style.display = (state.mode === 'gradient') ? 'block' : 'none';
    els.pickerPanel.style.display = (state.mode === 'default') ? 'none' : 'block';

    // Solid indicators
    els.solidSwatch.style.background = state.solidColor;
    els.solidHexLabel.textContent = state.solidColor;

    // Gradient bar + stop handles
    if (state.mode === 'gradient') {
      els.gradBar.style.background = buildGradientCssValue();
      els.gradTrack.innerHTML = '';
      state.stops.forEach(function (stop, idx) {
        var handle = document.createElement('button');
        handle.type = 'button';
        handle.className = 'dr-grad-stop-handle' + (idx === state.selectedStopIndex ? ' is-selected' : '');
        handle.style.left = clamp(stop.pos, 0, 100) + '%';
        handle.style.backgroundColor = stop.color;
        handle.title = 'จุดสี #' + (idx + 1) + ' (' + stop.color + ' @ ' + stop.pos + '%)';
        handle.addEventListener('mousedown', function (e) {
          e.preventDefault();
          state.selectedStopIndex = idx;
          state.pickerTarget = 'bg';
          loadColorIntoPicker(stop.color);
          renderVisualControls();

          var rect = els.gradTrack.getBoundingClientRect();
          function onMove(mv) {
            var pct = clamp(Math.round(((mv.clientX - rect.left) / rect.width) * 100), 0, 100);
            state.stops[idx].pos = pct;
            renderVisualControls();
            writeCodeFromState();
          }
          function onUp() {
            document.removeEventListener('mousemove', onMove);
            document.removeEventListener('mouseup', onUp);
          }
          document.addEventListener('mousemove', onMove);
          document.addEventListener('mouseup', onUp);
        });
        els.gradTrack.appendChild(handle);
      });

      var selStop = state.stops[state.selectedStopIndex] || state.stops[0];
      if (selStop) {
        els.selectedStopLabel.textContent = 'จุดสี #' + (state.selectedStopIndex + 1);
        els.selectedStopDot.style.background = selStop.color;
        els.selectedStopHex.textContent = selStop.color;
        els.stopPosInput.value = Math.round(selStop.pos);
      }
      els.deleteStopBtn.disabled = state.stops.length <= 2;
      els.angleInput.value = Math.round(state.angle);
      els.anglePresets.forEach(function (b) {
        b.classList.toggle('active', parseInt(b.getAttribute('data-angle'), 10) === Math.round(state.angle));
      });
    }

    // Target pills
    var activeBgColor = state.mode === 'solid'
      ? state.solidColor
      : ((state.stops[state.selectedStopIndex] || state.stops[0]).color);
    els.targetBgDot.style.background = activeBgColor;
    els.targetTextDot.style.background = state.textColor;
    els.textHexLabel.textContent = state.textColor;
    els.targetBgBtn.classList.toggle('is-active', state.pickerTarget === 'bg');
    els.targetTextBtn.classList.toggle('is-active', state.pickerTarget === 'text');
    els.solidTargetBtn.classList.toggle('is-target', state.pickerTarget === 'bg');
    els.stopColorTrigger.classList.toggle('is-target', state.pickerTarget === 'bg');

    renderPickerCanvasesAndInputs();
  }

  function parseCssToState(rawCss) {
    var css = String(rawCss || '')
      .replace(/[\r\n]+/g, ' ')
      .replace(/\b(linear-gradient|radial-gradient|rgb|rgba|hsl|hsla)\s+\(/gi, '$1(')
      .trim();

    if (css === '') {
      state.mode = 'default';
      renderVisualControls();
      return;
    }

    var colorMatch = css.match(/(?:^|;)\s*color\s*:\s*(#[0-9a-fA-F]{3,6})/i);
    if (colorMatch) {
      var parsedText = normalizeHex(colorMatch[1]);
      if (parsedText) state.textColor = parsedText;
    }

    var gradMatch = css.match(/linear-gradient\(\s*([0-9]+)\s*deg\s*,([^)]+)\)/i);
    if (gradMatch) {
      var angle = clamp(parseInt(gradMatch[1], 10), 0, 360);
      var parts = gradMatch[2].split(',');
      var parsedStops = [];
      parts.forEach(function (part, idx) {
        var hexM = part.match(/(#[0-9a-fA-F]{3,6})/);
        if (hexM) {
          var hex = normalizeHex(hexM[1]);
          var posM = part.match(/([0-9]+)\s*%/);
          var pos = posM
            ? clamp(parseInt(posM[1], 10), 0, 100)
            : (parts.length > 1 ? Math.round((idx / (parts.length - 1)) * 100) : 0);
          parsedStops.push({ color: hex, pos: pos });
        }
      });
      if (parsedStops.length >= 2) {
        state.mode = 'gradient';
        state.angle = angle;
        state.stops = parsedStops;
        state.selectedStopIndex = 0;
        loadColorIntoPicker(getActiveTargetColor());
        renderVisualControls();
        return;
      }
    }

    var solidMatch = css.match(/background(?:-color)?\s*:\s*(#[0-9a-fA-F]{3,6})/i);
    if (solidMatch) {
      var solidHex = normalizeHex(solidMatch[1]);
      if (solidHex) {
        state.mode = 'solid';
        state.solidColor = solidHex;
        loadColorIntoPicker(getActiveTargetColor());
        renderVisualControls();
      }
    }
  }

  // Build Swatch Palette
  SWATCH_COLORS.forEach(function (hex) {
    var btn = document.createElement('button');
    btn.type = 'button';
    btn.className = 'dr-swatch-cell';
    btn.style.backgroundColor = hex;
    btn.title = hex;
    btn.addEventListener('click', function () {
      setActiveTargetColor(hex, true);
    });
    els.swatchesGrid.appendChild(btn);
  });

  // Live Name Preview
  if (els.nameInput && els.previewTargetLabel) {
    els.nameInput.addEventListener('input', function () {
      var val = els.nameInput.value.trim();
      els.previewTargetLabel.textContent = val !== '' ? val : 'ประเภทสินค้าใหม่';
    });
  }

  // Mode Switcher
  els.modeBtns.forEach(function (btn) {
    btn.addEventListener('click', function () {
      state.mode = btn.getAttribute('data-mode');
      state.pickerTarget = 'bg';
      loadColorIntoPicker(getActiveTargetColor());
      renderVisualControls();
      writeCodeFromState();
    });
  });

  // Presets
  document.querySelectorAll('.dr-preset-chip').forEach(function (chip) {
    chip.addEventListener('click', function () {
      var css = chip.getAttribute('data-style') || '';
      els.codeInput.value = css;
      parseCssToState(css);
      applyCssToPreview(css);
    });
  });

  // Gradient Bar click to add stop
  els.gradBar.addEventListener('click', function (e) {
    var rect = els.gradBar.getBoundingClientRect();
    var pct = clamp(Math.round(((e.clientX - rect.left) / rect.width) * 100), 0, 100);
    var refColor = (state.stops[state.selectedStopIndex] || state.stops[0]).color;
    state.stops.push({ color: refColor, pos: pct });
    state.selectedStopIndex = state.stops.length - 1;
    state.pickerTarget = 'bg';
    loadColorIntoPicker(refColor);
    renderVisualControls();
    writeCodeFromState();
  });

  els.addStopBtn.addEventListener('click', function () {
    var refColor = (state.stops[state.selectedStopIndex] || state.stops[0]).color;
    state.stops.push({ color: refColor, pos: 50 });
    state.selectedStopIndex = state.stops.length - 1;
    state.pickerTarget = 'bg';
    loadColorIntoPicker(refColor);
    renderVisualControls();
    writeCodeFromState();
  });

  els.deleteStopBtn.addEventListener('click', function () {
    if (state.stops.length <= 2) return;
    state.stops.splice(state.selectedStopIndex, 1);
    state.selectedStopIndex = clamp(state.selectedStopIndex, 0, state.stops.length - 1);
    loadColorIntoPicker(getActiveTargetColor());
    renderVisualControls();
    writeCodeFromState();
  });

  els.reverseStopsBtn.addEventListener('click', function () {
    state.stops = state.stops.map(function (st) {
      return { color: st.color, pos: 100 - st.pos };
    }).reverse();
    state.selectedStopIndex = 0;
    loadColorIntoPicker(getActiveTargetColor());
    renderVisualControls();
    writeCodeFromState();
  });

  els.stopPosInput.addEventListener('input', function () {
    var val = clamp(parseInt(els.stopPosInput.value || 0, 10), 0, 100);
    if (state.stops[state.selectedStopIndex]) {
      state.stops[state.selectedStopIndex].pos = val;
      renderVisualControls();
      writeCodeFromState();
    }
  });

  els.angleInput.addEventListener('input', function () {
    state.angle = clamp(parseInt(els.angleInput.value || 0, 10), 0, 360);
    renderVisualControls();
    writeCodeFromState();
  });

  els.anglePresets.forEach(function (btn) {
    btn.addEventListener('click', function () {
      state.angle = parseInt(btn.getAttribute('data-angle'), 10);
      renderVisualControls();
      writeCodeFromState();
    });
  });

  // Target switching (bg vs text)
  function switchPickerTarget(target) {
    state.pickerTarget = target;
    loadColorIntoPicker(getActiveTargetColor());
    renderVisualControls();
  }
  els.targetBgBtn.addEventListener('click', function () { switchPickerTarget('bg'); });
  els.targetTextBtn.addEventListener('click', function () { switchPickerTarget('text'); });
  els.solidTargetBtn.addEventListener('click', function () { switchPickerTarget('bg'); });
  els.stopColorTrigger.addEventListener('click', function () { switchPickerTarget('bg'); });

  els.quickTextDarkBtn.addEventListener('click', function () {
    state.textColor = '#1a1a1a';
    if (state.pickerTarget === 'text') loadColorIntoPicker('#1a1a1a');
    renderVisualControls();
    writeCodeFromState();
  });
  els.quickTextLightBtn.addEventListener('click', function () {
    state.textColor = '#ffffff';
    if (state.pickerTarget === 'text') loadColorIntoPicker('#ffffff');
    renderVisualControls();
    writeCodeFromState();
  });

  // 2D SB Canvas Pointer Interaction
  function handleSbPointer(e) {
    var rect = els.sbWrap.getBoundingClientRect();
    var x = clamp(e.clientX - rect.left, 0, rect.width);
    var y = clamp(e.clientY - rect.top, 0, rect.height);
    state.hsv.s = Math.round((x / rect.width) * 100);
    state.hsv.v = Math.round(100 - (y / rect.height) * 100);
    var rgb = hsvToRgb(state.hsv.h, state.hsv.s, state.hsv.v);
    var hex = rgbToHex(rgb.r, rgb.g, rgb.b);
    if (state.pickerTarget === 'text') state.textColor = hex;
    else if (state.mode === 'solid') state.solidColor = hex;
    else state.stops[state.selectedStopIndex].color = hex;
    renderVisualControls();
    writeCodeFromState();
  }
  els.sbWrap.addEventListener('mousedown', function (e) {
    e.preventDefault();
    handleSbPointer(e);
    function onMove(mv) { handleSbPointer(mv); }
    function onUp() {
      document.removeEventListener('mousemove', onMove);
      document.removeEventListener('mouseup', onUp);
    }
    document.addEventListener('mousemove', onMove);
    document.addEventListener('mouseup', onUp);
  });

  // Hue Bar Pointer Interaction
  function handleHuePointer(e) {
    var rect = els.hueWrap.getBoundingClientRect();
    var y = clamp(e.clientY - rect.top, 0, rect.height);
    state.hsv.h = Math.round((y / rect.height) * 360);
    var rgb = hsvToRgb(state.hsv.h, state.hsv.s, state.hsv.v);
    var hex = rgbToHex(rgb.r, rgb.g, rgb.b);
    if (state.pickerTarget === 'text') state.textColor = hex;
    else if (state.mode === 'solid') state.solidColor = hex;
    else state.stops[state.selectedStopIndex].color = hex;
    renderVisualControls();
    writeCodeFromState();
  }
  els.hueWrap.addEventListener('mousedown', function (e) {
    e.preventDefault();
    handleHuePointer(e);
    function onMove(mv) { handleHuePointer(mv); }
    function onUp() {
      document.removeEventListener('mousemove', onMove);
      document.removeEventListener('mouseup', onUp);
    }
    document.addEventListener('mousemove', onMove);
    document.addEventListener('mouseup', onUp);
  });

  // Hex / RGB / Native Picker Inputs
  els.pickerHexInput.addEventListener('input', function () {
    var norm = normalizeHex(els.pickerHexInput.value);
    if (norm) setActiveTargetColor(norm, true);
  });
  els.nativeColorInput.addEventListener('input', function () {
    setActiveTargetColor(els.nativeColorInput.value, true);
  });
  [els.pickerR, els.pickerG, els.pickerB].forEach(function (inp) {
    inp.addEventListener('input', function () {
      var r = clamp(parseInt(els.pickerR.value || 0, 10), 0, 255);
      var g = clamp(parseInt(els.pickerG.value || 0, 10), 0, 255);
      var b = clamp(parseInt(els.pickerB.value || 0, 10), 0, 255);
      setActiveTargetColor(rgbToHex(r, g, b), true);
    });
  });

  // Direct Code Input (Manual edit syncs to Preview & Controls)
  els.codeInput.addEventListener('input', function () {
    var raw = els.codeInput.value;
    parseCssToState(raw);
    applyCssToPreview(raw);
  });

  els.applyExampleBtn.addEventListener('click', function () {
    var ex = 'background: linear-gradient(90deg, #d8ccff 0%, #d0e4ff 50%, #c4f0fb 100%) !important; color: #1a1a1a;';
    els.codeInput.value = ex;
    parseCssToState(ex);
    applyCssToPreview(ex);
  });

  els.resetCssBtn.addEventListener('click', function () {
    state.mode = 'default';
    els.codeInput.value = '';
    renderVisualControls();
    applyCssToPreview('');
  });

  els.copyCssBtn.addEventListener('click', function () {
    var val = els.codeInput.value || '';
    if (navigator.clipboard && navigator.clipboard.writeText) {
      navigator.clipboard.writeText(val);
    } else {
      els.codeInput.select();
      document.execCommand('copy');
    }
    els.copyFeedback.style.display = 'inline';
    setTimeout(function () { els.copyFeedback.style.display = 'none'; }, 1500);
  });

  // Interactive Preview click & Active toggle
  if (els.previewWrap) {
    els.previewWrap.querySelectorAll('.pv-heading').forEach(function (h) {
      h.addEventListener('click', function () {
        els.previewWrap.querySelectorAll('.pv-heading').forEach(function (other) {
          if (other !== h) other.classList.remove('active');
        });
        h.classList.toggle('active');
      });
    });
  }
  if (els.previewToggleActiveBtn && els.previewTargetHeading) {
    els.previewToggleActiveBtn.addEventListener('click', function () {
      els.previewTargetHeading.classList.toggle('active');
      els.previewToggleActiveBtn.classList.toggle('active');
    });
  }

  // Initialize
  drawHueCanvas();
  parseCssToState(els.codeInput ? els.codeInput.value : '');
  renderVisualControls();
  applyCssToPreview(els.codeInput ? els.codeInput.value : '');
})();
</script>
