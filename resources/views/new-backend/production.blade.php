@extends('new-backend.layouts.app')

@section('title', 'โรงผลิต สต๊อก & แผนงานเครื่องจักร — Duckriders')

@push('styles')
<style>
  .subtab-bar {
    display: inline-flex;
    gap: 6px;
    background: var(--bg-surface);
    border: 1px solid var(--border-subtle);
    padding: 5px;
    border-radius: 999px;
    margin-bottom: 18px;
  }
  .subtab-btn {
    border: none;
    background: transparent;
    padding: 8px 18px;
    border-radius: 999px;
    font-family: inherit;
    font-size: 13.5px;
    font-weight: 600;
    color: var(--ink-muted);
    cursor: pointer;
    transition: all 0.22s var(--ease-spring);
  }
  .subtab-btn.active {
    background: var(--brand-forest);
    color: #fff;
  }
  .tab-pane { display: none; animation: pageFade 0.35s var(--ease-spring) both; }
  .tab-pane.active { display: block; }
  .progress-track {
    width: 100px;
    height: 7px;
    background: var(--bg-subtle);
    border-radius: 999px;
    overflow: hidden;
  }
  .progress-bar {
    height: 100%;
    background: var(--brand-forest);
    border-radius: 999px;
    transition: width 0.4s var(--ease-spring);
  }
  .inline-select {
    padding: 5px 10px;
    border-radius: 999px;
    border: 1px solid var(--border-subtle);
    background: var(--bg-subtle);
    font-family: inherit;
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
  }
</style>
@endpush

@section('content')
  <div class="nb-page-head">
    <div>
      <h1 class="nb-page-title">โรงผลิต สต๊อก & แผนงานเครื่องจักร</h1>
      <p class="nb-page-sub">แจ้งสถานะคิวงานโรงผลิต ตรวจสอบสต๊อกสินค้าคงเหลือ และวางแผนเดินเครื่องจักร</p>
    </div>
    <div class="nb-head-tools">
      <button type="button" class="nb-btn nb-btn-primary" onclick="openQueueModal()">+ เพิ่มคิวงานผลิต</button>
      <button type="button" class="nb-btn" onclick="openStockModal()">+ เพิ่มรายการสต๊อก</button>
      <button type="button" class="nb-btn nb-btn-forest" onclick="openMachineModal()">+ เพิ่มแผนเครื่องจักร</button>
    </div>
  </div>

  <div class="subtab-bar" role="tablist">
    <button type="button" class="subtab-btn active" data-tab="queues">คิวงานโรงผลิต ({{ $queues->count() }})</button>
    <button type="button" class="subtab-btn" data-tab="stock">สถานะสต๊อก ({{ $stocks->count() }})</button>
    <button type="button" class="subtab-btn" data-tab="machines">แผนงานเครื่องจักร ({{ $machines->count() }})</button>
  </div>

  <!-- TAB 1: PRODUCTION QUEUES -->
  <section class="tab-pane active nb-card" id="pane-queues">
    <div class="nb-table-wrap">
      <table class="nb-table">
        <thead>
          <tr>
            <th>รหัสคิว</th>
            <th>ชื่องานผลิต / ลูกค้า</th>
            <th>ความเร่งด่วน</th>
            <th>เครื่องจักร / ผู้รับผิดชอบ</th>
            <th>ความคืบหน้า</th>
            <th>กำหนดส่ง</th>
            <th>สถานะ</th>
            <th>จัดการ</th>
          </tr>
        </thead>
        <tbody>
          @foreach($queues as $q)
            @php
              $pct = $q->qty > 0 ? min(100, round(($q->completed_qty / $q->qty) * 100)) : 0;
              $prioCls = $q->priority === 'urgent' ? 'nb-badge-danger' : ($q->priority === 'high' ? 'nb-badge-amber' : 'nb-badge-neutral');
              $prioTxt = $q->priority === 'urgent' ? 'ด่วนที่สุด' : ($q->priority === 'high' ? 'เร่งด่วน' : 'ปกติ');
            @endphp
            <tr id="queue-row-{{ $q->id }}">
              <td><strong>{{ $q->queue_code }}</strong></td>
              <td>
                <div style="font-weight:600;">{{ $q->title }}</div>
                <div style="font-size:12px;color:var(--ink-muted);">{{ $q->customer_name ?: '-' }}</div>
              </td>
              <td><span class="nb-badge {{ $prioCls }}">{{ $prioTxt }}</span></td>
              <td>
                <div>{{ $q->machine_name ?: '-' }}</div>
                <div style="font-size:12px;color:var(--ink-muted);">{{ $q->assigned_to ?: '-' }}</div>
              </td>
              <td>
                <div style="display:flex;align-items:center;gap:8px;">
                  <div class="progress-track"><div class="progress-bar" style="width:{{ $pct }}%"></div></div>
                  <span style="font-size:12px;font-weight:600;">{{ $q->completed_qty }}/{{ $q->qty }}</span>
                </div>
              </td>
              <td>{{ $q->due_date ?: '-' }}</td>
              <td>
                <select class="inline-select" onchange="changeQueueStatus({{ $q->id }}, this.value)">
                  <option value="queued" {{ $q->status==='queued'?'selected':'' }}>รอคิวผลิต</option>
                  <option value="in_progress" {{ $q->status==='in_progress'?'selected':'' }}>กำลังผลิต</option>
                  <option value="qc" {{ $q->status==='qc'?'selected':'' }}>ตรวจสอบ QC</option>
                  <option value="completed" {{ $q->status==='completed'?'selected':'' }}>เสร็จสิ้น</option>
                  <option value="delayed" {{ $q->status==='delayed'?'selected':'' }}>ล่าช้า</option>
                </select>
              </td>
              <td>
                <button type="button" class="nb-btn" style="height:30px;padding:0 10px;font-size:12px;color:var(--status-danger);" onclick="deleteQueue({{ $q->id }})">ลบ</button>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </section>

  <!-- TAB 2: INVENTORY STOCK -->
  <section class="tab-pane nb-card" id="pane-stock">
    <div class="nb-table-wrap">
      <table class="nb-table">
        <thead>
          <tr>
            <th>SKU</th>
            <th>รายการสินค้า / วัตถุดิบ</th>
            <th>ตำแหน่งจัดเก็บ</th>
            <th>คงเหลือ</th>
            <th>เกณฑ์ขั้นต่ำ</th>
            <th>สถานะ</th>
            <th>ปรับสต๊อกด่วน</th>
          </tr>
        </thead>
        <tbody>
          @foreach($stocks as $s)
            @php $isLow = $s->current_qty <= $s->min_qty; @endphp
            <tr>
              <td><strong>{{ $s->sku }}</strong></td>
              <td>
                <div style="font-weight:600;">{{ $s->item_name }}</div>
                <div style="font-size:12px;color:var(--ink-muted);">{{ $s->category_name ?: '-' }}</div>
              </td>
              <td>{{ $s->location }}</td>
              <td><strong id="stock-qty-{{ $s->id }}">{{ $s->current_qty }}</strong> {{ $s->unit }}</td>
              <td>{{ $s->min_qty }} {{ $s->unit }}</td>
              <td>
                <span class="nb-badge {{ $isLow ? 'nb-badge-danger' : 'nb-badge-ok' }}" id="stock-badge-{{ $s->id }}">
                  {{ $isLow ? 'สต๊อกต่ำกว่าเกณฑ์' : 'พร้อมจ่าย' }}
                </span>
              </td>
              <td>
                <div style="display:flex;gap:6px;">
                  <button type="button" class="nb-btn" style="height:30px;padding:0 10px;font-size:12px;" onclick="adjustStock({{ $s->id }}, -1, {{ $s->min_qty }})">-1</button>
                  <button type="button" class="nb-btn nb-btn-forest" style="height:30px;padding:0 10px;font-size:12px;" onclick="adjustStock({{ $s->id }}, 5, {{ $s->min_qty }})">+5</button>
                  <button type="button" class="nb-btn" style="height:30px;padding:0 10px;font-size:12px;" onclick="adjustStock({{ $s->id }}, 20, {{ $s->min_qty }})">+20</button>
                </div>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </section>

  <!-- TAB 3: MACHINE PLAN -->
  <section class="tab-pane nb-card" id="pane-machines">
    <div class="nb-table-wrap">
      <table class="nb-table">
        <thead>
          <tr>
            <th>รหัสเครื่อง</th>
            <th>ชื่อเครื่องจักร</th>
            <th>แผนงาน / กิจกรรม</th>
            <th>ประเภท</th>
            <th>ผู้ควบคุม</th>
            <th>Utilization</th>
            <th>สถานะ</th>
            <th>จัดการ</th>
          </tr>
        </thead>
        <tbody>
          @foreach($machines as $m)
            <tr id="mc-row-{{ $m->id }}">
              <td><strong>{{ $m->machine_code }}</strong></td>
              <td>{{ $m->machine_name }}</td>
              <td>{{ $m->task_title }}</td>
              <td><span class="nb-badge nb-badge-neutral">{{ $m->task_type }}</span></td>
              <td>{{ $m->operator_name ?: '-' }}</td>
              <td><strong>{{ $m->utilization_pct }}%</strong></td>
              <td>
                <select class="inline-select" onchange="changeMachineStatus({{ $m->id }}, this.value)">
                  <option value="scheduled" {{ $m->status==='scheduled'?'selected':'' }}>ตามแผน</option>
                  <option value="running" {{ $m->status==='running'?'selected':'' }}>กำลังทำงาน</option>
                  <option value="maintenance" {{ $m->status==='maintenance'?'selected':'' }}>ซ่อมบำรุง</option>
                  <option value="paused" {{ $m->status==='paused'?'selected':'' }}>หยุดชั่วคราว</option>
                  <option value="completed" {{ $m->status==='completed'?'selected':'' }}>เสร็จสิ้น</option>
                </select>
              </td>
              <td>
                <button type="button" class="nb-btn" style="height:30px;padding:0 10px;font-size:12px;color:var(--status-danger);" onclick="deleteMachine({{ $m->id }})">ลบ</button>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </section>

  <!-- MODAL: ADD QUEUE -->
  <div class="nb-modal-backdrop" id="queueModal">
    <div class="nb-modal">
      <div class="nb-modal-head">
        <h3 class="nb-modal-title">เพิ่มคิวงานโรงผลิต</h3>
        <button type="button" class="nb-btn" style="height:32px;padding:0 12px;" onclick="closeModals()">ปิด</button>
      </div>
      <form id="queueForm" class="nb-form-grid">
        <div class="nb-field nb-form-full">
          <label>ชื่องานผลิต</label>
          <input type="text" name="title" required placeholder="เช่น ประกอบชุดเครื่องเติมอากาศ FujiMAC 40R2">
        </div>
        <div class="nb-field">
          <label>ชื่อลูกค้า / โครงการ</label>
          <input type="text" name="customer_name" placeholder="ชื่อลูกค้า">
        </div>
        <div class="nb-field">
          <label>จำนวน (ชิ้น/ชุด)</label>
          <input type="number" name="qty" min="1" value="10" required>
        </div>
        <div class="nb-field">
          <label>ความเร่งด่วน</label>
          <select name="priority">
            <option value="normal">ปกติ</option>
            <option value="high">เร่งด่วน</option>
            <option value="urgent">ด่วนที่สุด</option>
          </select>
        </div>
        <div class="nb-field">
          <label>สถานะเริ่มต้น</label>
          <select name="status">
            <option value="queued">รอคิวผลิต</option>
            <option value="in_progress">กำลังผลิต</option>
          </select>
        </div>
        <div class="nb-field">
          <label>ไลน์ผลิต / เครื่องจักร</label>
          <input type="text" name="machine_name" placeholder="เช่น Line A - CNC">
        </div>
        <div class="nb-field">
          <label>ผู้รับผิดชอบ</label>
          <input type="text" name="assigned_to" placeholder="ชื่อช่าง">
        </div>
        <div class="nb-field nb-form-full">
          <label>กำหนดส่ง</label>
          <input type="date" name="due_date" value="{{ date('Y-m-d', strtotime('+3 days')) }}">
        </div>
        <div class="nb-form-full" style="display:flex;justify-content:flex-end;gap:8px;margin-top:8px;">
          <button type="button" class="nb-btn" onclick="closeModals()">ยกเลิก</button>
          <button type="submit" class="nb-btn nb-btn-primary">บันทึกคิวงาน</button>
        </div>
      </form>
    </div>
  </div>

  <!-- MODAL: ADD STOCK -->
  <div class="nb-modal-backdrop" id="stockModal">
    <div class="nb-modal">
      <div class="nb-modal-head">
        <h3 class="nb-modal-title">เพิ่มรายการสต๊อกสินค้า</h3>
        <button type="button" class="nb-btn" style="height:32px;padding:0 12px;" onclick="closeModals()">ปิด</button>
      </div>
      <form id="stockForm" class="nb-form-grid">
        <div class="nb-field">
          <label>รหัส SKU</label>
          <input type="text" name="sku" required placeholder="DR-0099">
        </div>
        <div class="nb-field">
          <label>หมวดหมู่</label>
          <input type="text" name="category_name" placeholder="Air Pump">
        </div>
        <div class="nb-field nb-form-full">
          <label>ชื่อสินค้า / วัตถุดิบ</label>
          <input type="text" name="item_name" required>
        </div>
        <div class="nb-field">
          <label>จำนวนเริ่มต้น</label>
          <input type="number" name="current_qty" min="0" value="20" required>
        </div>
        <div class="nb-field">
          <label>เกณฑ์แจ้งเตือนขั้นต่ำ</label>
          <input type="number" name="min_qty" min="0" value="10" required>
        </div>
        <div class="nb-field">
          <label>หน่วยนับ</label>
          <input type="text" name="unit" value="ชิ้น" required>
        </div>
        <div class="nb-field">
          <label>คลัง / ตำแหน่งจัดเก็บ</label>
          <input type="text" name="location" value="คลังหลัก A1" required>
        </div>
        <div class="nb-form-full" style="display:flex;justify-content:flex-end;gap:8px;margin-top:8px;">
          <button type="button" class="nb-btn" onclick="closeModals()">ยกเลิก</button>
          <button type="submit" class="nb-btn nb-btn-forest">บันทึกรายการ</button>
        </div>
      </form>
    </div>
  </div>

  <!-- MODAL: ADD MACHINE SCHEDULE -->
  <div class="nb-modal-backdrop" id="machineModal">
    <div class="nb-modal">
      <div class="nb-modal-head">
        <h3 class="nb-modal-title">เพิ่มแผนงานเครื่องจักร</h3>
        <button type="button" class="nb-btn" style="height:32px;padding:0 12px;" onclick="closeModals()">ปิด</button>
      </div>
      <form id="machineForm" class="nb-form-grid">
        <div class="nb-field">
          <label>รหัสเครื่องจักร</label>
          <input type="text" name="machine_code" required placeholder="MC-05">
        </div>
        <div class="nb-field">
          <label>ชื่อเครื่องจักร</label>
          <input type="text" name="machine_name" required placeholder="CNC Milling #2">
        </div>
        <div class="nb-field nb-form-full">
          <label>รายละเอียดงาน / แผนงาน</label>
          <input type="text" name="task_title" required placeholder="กลึงชิ้นส่วน Batch #15">
        </div>
        <div class="nb-field">
          <label>ประเภทงาน</label>
          <select name="task_type">
            <option value="production">ผลิตสินค้า (Production)</option>
            <option value="maintenance">ซ่อมบำรุง (Maintenance)</option>
            <option value="calibration">สอบเทียบ (Calibration)</option>
            <option value="standby">เตรียมพร้อม (Standby)</option>
          </select>
        </div>
        <div class="nb-field">
          <label>สถานะ</label>
          <select name="status">
            <option value="scheduled">ตามแผน</option>
            <option value="running">กำลังทำงาน</option>
            <option value="maintenance">ซ่อมบำรุง</option>
          </select>
        </div>
        <div class="nb-field">
          <label>ผู้ควบคุม</label>
          <input type="text" name="operator_name" placeholder="ชื่อช่าง">
        </div>
        <div class="nb-field">
          <label>Utilization (%)</label>
          <input type="number" name="utilization_pct" min="0" max="100" value="85">
        </div>
        <div class="nb-form-full" style="display:flex;justify-content:flex-end;gap:8px;margin-top:8px;">
          <button type="button" class="nb-btn" onclick="closeModals()">ยกเลิก</button>
          <button type="submit" class="nb-btn nb-btn-forest">บันทึกแผนงาน</button>
        </div>
      </form>
    </div>
  </div>
@endsection

@push('scripts')
<script>
  (function () {
    function activateTab(tabName) {
      document.querySelectorAll('.subtab-btn').forEach(function (b) {
        b.classList.toggle('active', b.getAttribute('data-tab') === tabName);
      });
      document.querySelectorAll('.tab-pane').forEach(function (p) {
        p.classList.toggle('active', p.id === 'pane-' + tabName);
      });
    }

    document.querySelectorAll('.subtab-btn').forEach(function (btn) {
      btn.addEventListener('click', function () {
        var t = this.getAttribute('data-tab');
        activateTab(t);
        history.replaceState(null, '', '#' + t);
      });
    });

    var hash = window.location.hash.replace('#', '');
    if (['queues', 'stock', 'machines'].indexOf(hash) !== -1) {
      activateTab(hash);
    }

    document.getElementById('queueForm').addEventListener('submit', function (e) {
      e.preventDefault();
      var fd = Object.fromEntries(new FormData(this).entries());
      nbFetch('/new-backend/queue/save', 'POST', fd).then(function (r) {
        if (r.ok) { nbToast('เพิ่มคิวงานเรียบร้อย'); setTimeout(function () { location.reload(); }, 500); }
      });
    });

    document.getElementById('stockForm').addEventListener('submit', function (e) {
      e.preventDefault();
      var fd = Object.fromEntries(new FormData(this).entries());
      nbFetch('/new-backend/stock/save', 'POST', fd).then(function (r) {
        if (r.ok) { nbToast('เพิ่มรายการสต๊อกเรียบร้อย'); setTimeout(function () { location.hash = 'stock'; location.reload(); }, 500); }
      });
    });

    document.getElementById('machineForm').addEventListener('submit', function (e) {
      e.preventDefault();
      var fd = Object.fromEntries(new FormData(this).entries());
      nbFetch('/new-backend/machine/save', 'POST', fd).then(function (r) {
        if (r.ok) { nbToast('เพิ่มแผนเครื่องจักรเรียบร้อย'); setTimeout(function () { location.hash = 'machines'; location.reload(); }, 500); }
      });
    });
  })();

  function closeModals() {
    document.querySelectorAll('.nb-modal-backdrop').forEach(function (m) { m.classList.remove('open'); });
  }
  function openQueueModal() { closeModals(); document.getElementById('queueModal').classList.add('open'); }
  function openStockModal() { closeModals(); document.getElementById('stockModal').classList.add('open'); }
  function openMachineModal() { closeModals(); document.getElementById('machineModal').classList.add('open'); }

  function changeQueueStatus(id, status) {
    nbFetch('/new-backend/queue/' + id + '/status', 'POST', { status: status }).then(function (r) {
      if (r.ok) nbToast('อัปเดตสถานะคิวงานแล้ว');
    });
  }
  function deleteQueue(id) {
    if (!confirm('ยืนยันลบคิวงานนี้?')) return;
    nbFetch('/new-backend/queue/' + id, 'DELETE').then(function (r) {
      if (r.ok) {
        var row = document.getElementById('queue-row-' + id);
        if (row) row.remove();
        nbToast('ลบคิวงานแล้ว');
      }
    });
  }
  function adjustStock(id, delta, minQty) {
    nbFetch('/new-backend/stock/' + id + '/adjust', 'POST', { delta: delta }).then(function (r) {
      if (r.ok && r.stock) {
        var q = document.getElementById('stock-qty-' + id);
        var b = document.getElementById('stock-badge-' + id);
        if (q) q.textContent = r.stock.current_qty;
        if (b) {
          var low = r.stock.current_qty <= minQty;
          b.className = 'nb-badge ' + (low ? 'nb-badge-danger' : 'nb-badge-ok');
          b.textContent = low ? 'สต๊อกต่ำกว่าเกณฑ์' : 'พร้อมจ่าย';
        }
        nbToast('ปรับสต๊อกเรียบร้อย');
      }
    });
  }
  function changeMachineStatus(id, status) {
    nbFetch('/new-backend/machine/' + id + '/status', 'POST', { status: status }).then(function (r) {
      if (r.ok) nbToast('อัปเดตสถานะเครื่องจักรแล้ว');
    });
  }
  function deleteMachine(id) {
    if (!confirm('ยืนยันลบแผนงานเครื่องจักรนี้?')) return;
    nbFetch('/new-backend/machine/' + id, 'DELETE').then(function (r) {
      if (r.ok) {
        var row = document.getElementById('mc-row-' + id);
        if (row) row.remove();
        nbToast('ลบแผนงานเครื่องจักรแล้ว');
      }
    });
  }
</script>
@endpush
