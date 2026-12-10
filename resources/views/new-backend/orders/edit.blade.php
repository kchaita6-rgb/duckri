@extends('new-backend.layouts.app')

@section('title', 'แก้ไขคำสั่งซื้อ #' . ($order->order_number ?: $order->id) . ' — Duckriders')

@section('content')
  @php
    $displayOrderNo = $order->order_number ?: ('OR-' . str_pad((string)$order->id, 5, '0', STR_PAD_LEFT));
  @endphp

  <div class="nb-page-head">
    <div>
      <h1 class="nb-page-title">แก้ไขคำสั่งซื้อ #{{ $displayOrderNo }}</h1>
      <p class="nb-page-sub">ปรับปรุงข้อมูลลูกค้า ที่อยู่ รายการสินค้า และสถานะคำสั่งซื้อ</p>
    </div>
    <div class="nb-head-tools">
      <a href="{{ route('new-backend.orders.show', $order->id) }}" class="nb-btn">ดูรายละเอียด</a>
      <a href="{{ route('new-backend.orders') }}" class="nb-btn">กลับหน้ารายการ</a>
    </div>
  </div>

  @if($errors->any())
    <div class="nb-card" style="margin-bottom:16px;border-color:var(--status-danger);background:var(--status-danger-bg);color:#B91C1C;padding:14px 18px;">
      <strong>กรุณาตรวจสอบข้อมูล:</strong>
      <ul style="margin:6px 0 0;padding-left:18px;">
        @foreach($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <form method="POST" action="{{ route('new-backend.orders.update', $order->id) }}" id="orderEditForm">
    @csrf
    @method('PUT')
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px;">
      <div class="nb-card">
        <h2 style="font-size:17px;font-weight:700;margin:0 0 14px;">ข้อมูลลูกค้า & คำสั่งซื้อ</h2>
        <div class="nb-form-grid">
          <div class="nb-field">
            <label for="order_number">เลขที่ออเดอร์</label>
            <input type="text" id="order_number" name="order_number" maxlength="16" value="{{ old('order_number', $order->order_number) }}">
          </div>
          <div class="nb-field">
            <label for="status">สถานะคำสั่งซื้อ</label>
            <select id="status" name="status" required>
              @foreach($orderStatusConfig as $idx => $cfg)
                <option value="{{ $idx }}" {{ (int)old('status', $order->status) === (int)$idx ? 'selected' : '' }}>{{ $cfg['text'] }}</option>
              @endforeach
            </select>
          </div>
          <div class="nb-field nb-form-full">
            <label for="user_id">ผูกกับบัญชีสมาชิก (ถ้ามี)</label>
            <select id="user_id" name="user_id">
              <option value="0">-- ไม่ระบุสมาชิก / Guest --</option>
              @foreach($customers as $c)
                <option value="{{ $c->id }}" {{ (int)old('user_id', $order->user_id) === (int)$c->id ? 'selected' : '' }}>
                  #{{ str_pad((string)$c->id, 5, '0', STR_PAD_LEFT) }} — {{ trim($c->firstname . ' ' . $c->surname) ?: $c->username }}
                </option>
              @endforeach
            </select>
          </div>
          <div class="nb-field">
            <label for="first_name">ชื่อ *</label>
            <input type="text" id="first_name" name="first_name" maxlength="64" value="{{ old('first_name', $order->first_name) }}" required>
          </div>
          <div class="nb-field">
            <label for="last_name">นามสกุล *</label>
            <input type="text" id="last_name" name="last_name" maxlength="64" value="{{ old('last_name', $order->last_name) }}" required>
          </div>
          <div class="nb-field">
            <label for="phone">เบอร์โทรศัพท์ *</label>
            <input type="text" id="phone" name="phone" maxlength="20" value="{{ old('phone', $order->phone) }}" required>
          </div>
          <div class="nb-field">
            <label for="email">อีเมล *</label>
            <input type="email" id="email" name="email" maxlength="256" value="{{ old('email', $order->email) }}" required>
          </div>
        </div>
      </div>

      <div class="nb-card">
        <h2 style="font-size:17px;font-weight:700;margin:0 0 14px;">ที่อยู่จัดส่ง</h2>
        <div class="nb-form-grid">
          <div class="nb-field nb-form-full">
            <label for="address1">ที่อยู่บรรทัดที่ 1 *</label>
            <input type="text" id="address1" name="address1" maxlength="256" value="{{ old('address1', $order->address1) }}" required>
          </div>
          <div class="nb-field nb-form-full">
            <label for="address2">ที่อยู่บรรทัดที่ 2</label>
            <input type="text" id="address2" name="address2" maxlength="256" value="{{ old('address2', $order->address2) }}">
          </div>
          <div class="nb-field">
            <label for="address3">เขต/อำเภอ/จังหวัด</label>
            <input type="text" id="address3" name="address3" maxlength="256" value="{{ old('address3', $order->address3) }}">
          </div>
          <div class="nb-field">
            <label for="postcode">รหัสไปรษณีย์</label>
            <input type="text" id="postcode" name="postcode" maxlength="16" value="{{ old('postcode', $order->postcode) }}">
          </div>
        </div>
      </div>
    </div>

    <div class="nb-card">
      <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;margin-bottom:14px;">
        <h2 style="font-size:17px;font-weight:700;margin:0;">รายการสินค้า</h2>
        <button type="button" class="nb-btn nb-btn-forest" id="addItemBtn">+ เพิ่มรายการสินค้า</button>
      </div>

      <div class="nb-table-wrap">
        <table class="nb-table">
          <thead>
            <tr>
              <th>สินค้า *</th>
              <th style="width:130px;">จำนวน *</th>
              <th style="width:160px;">ราคาต่อหน่วย (฿)</th>
              <th style="width:150px;">รวม (฿)</th>
              <th style="width:80px;">ลบ</th>
            </tr>
          </thead>
          <tbody id="orderItemsBody">
            @php
              $existingItems = $items->map(function ($it) {
                  return [
                      'product_id' => $it->product_id,
                      'amount' => $it->amount,
                      'price' => $it->price,
                  ];
              })->all();
              $formItems = old('items', !empty($existingItems) ? $existingItems : [['product_id' => '', 'amount' => 1, 'price' => '']]);
            @endphp
            @foreach($formItems as $idx => $item)
              <tr class="order-item-row">
                <td>
                  <select name="items[{{ $idx }}][product_id]" class="item-product" required style="width:100%;padding:8px 10px;border-radius:10px;border:1px solid var(--border-subtle);background:var(--bg-subtle);font-family:inherit;">
                    <option value="">-- เลือกสินค้า --</option>
                    @foreach($products as $p)
                      <option value="{{ $p->id }}" data-price="{{ (float)$p->sale_price }}" {{ (string)($item['product_id'] ?? '') === (string)$p->id ? 'selected' : '' }}>
                        {{ $p->name }} {{ $p->model_name ? '(' . $p->model_name . ')' : '' }} — ฿{{ number_format((float)$p->sale_price, 2) }}
                      </option>
                    @endforeach
                  </select>
                </td>
                <td>
                  <input type="number" name="items[{{ $idx }}][amount]" class="item-amount" min="1" value="{{ $item['amount'] ?? 1 }}" required style="width:100%;padding:8px 10px;border-radius:10px;border:1px solid var(--border-subtle);background:var(--bg-subtle);font-family:inherit;">
                </td>
                <td>
                  <input type="number" step="0.01" min="0" name="items[{{ $idx }}][price]" class="item-price" value="{{ $item['price'] ?? '' }}" placeholder="ราคาตามสินค้า" style="width:100%;padding:8px 10px;border-radius:10px;border:1px solid var(--border-subtle);background:var(--bg-subtle);font-family:inherit;">
                </td>
                <td class="item-line-total" style="font-weight:700;">0.00</td>
                <td>
                  <button type="button" class="nb-btn remove-item-btn" style="height:32px;padding:0 10px;font-size:12px;color:#B91C1C;">ลบ</button>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>

      <div style="display:flex;justify-content:flex-end;margin-top:16px;">
        <div style="min-width:260px;background:var(--bg-subtle);border:1px solid var(--border-subtle);border-radius:14px;padding:14px 16px;">
          <div style="display:flex;justify-content:space-between;margin-bottom:6px;font-size:13.5px;">
            <span style="color:var(--ink-muted);">ยอดรวมสินค้า (Subtotal)</span>
            <strong id="previewSubTotal">฿{{ number_format((float)$order->sub_total, 2) }}</strong>
          </div>
          <div style="display:flex;justify-content:space-between;margin-bottom:6px;font-size:13.5px;">
            <span style="color:var(--ink-muted);">ภาษีมูลค่าเพิ่ม (7%)</span>
            <strong id="previewVat">฿{{ number_format((float)$order->vat, 2) }}</strong>
          </div>
          <div style="display:flex;justify-content:space-between;padding-top:8px;border-top:1px solid var(--border-subtle);font-size:16px;">
            <span>ยอดสุทธิ</span>
            <strong id="previewTotal" style="color:var(--brand-forest);">฿{{ number_format((float)$order->total_cost, 2) }}</strong>
          </div>
        </div>
      </div>

      <div style="margin-top:18px;display:flex;justify-content:flex-end;gap:10px;">
        <a href="{{ route('new-backend.orders.show', $order->id) }}" class="nb-btn">ยกเลิก</a>
        <button type="submit" class="nb-btn nb-btn-primary">บันทึกการแก้ไข</button>
      </div>
    </div>
  </form>
@endsection

@push('scripts')
<script>
  (function () {
    var body = document.getElementById('orderItemsBody');
    var addBtn = document.getElementById('addItemBtn');
    var nextIdx = body ? body.querySelectorAll('.order-item-row').length : 1;

    function formatMoney(v) {
      return Number(v || 0).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    function recalc() {
      var subTotal = 0;
      body.querySelectorAll('.order-item-row').forEach(function (row) {
        var sel = row.querySelector('.item-product');
        var amtEl = row.querySelector('.item-amount');
        var priceEl = row.querySelector('.item-price');
        var lineEl = row.querySelector('.item-line-total');

        var opt = sel && sel.selectedOptions ? sel.selectedOptions[0] : null;
        var defaultPrice = opt ? parseFloat(opt.getAttribute('data-price') || '0') : 0;
        var priceVal = priceEl && priceEl.value !== '' ? parseFloat(priceEl.value) : defaultPrice;
        var amtVal = amtEl ? parseInt(amtEl.value || '0', 10) : 0;
        if (isNaN(priceVal) || priceVal < 0) priceVal = 0;
        if (isNaN(amtVal) || amtVal < 0) amtVal = 0;

        var line = Math.round(priceVal * amtVal * 100) / 100;
        subTotal += line;
        if (lineEl) lineEl.textContent = formatMoney(line);
      });

      subTotal = Math.round(subTotal * 100) / 100;
      var vat = Math.round(subTotal * 0.07 * 100) / 100;
      var total = Math.round((subTotal + vat) * 100) / 100;

      document.getElementById('previewSubTotal').textContent = '฿' + formatMoney(subTotal);
      document.getElementById('previewVat').textContent = '฿' + formatMoney(vat);
      document.getElementById('previewTotal').textContent = '฿' + formatMoney(total);
    }

    function bindRow(row) {
      var sel = row.querySelector('.item-product');
      var priceEl = row.querySelector('.item-price');
      var amtEl = row.querySelector('.item-amount');
      var remBtn = row.querySelector('.remove-item-btn');

      if (sel) {
        sel.addEventListener('change', function () {
          var opt = sel.selectedOptions ? sel.selectedOptions[0] : null;
          if (opt && priceEl) {
            var dp = opt.getAttribute('data-price');
            if (dp !== null && dp !== '') priceEl.value = dp;
          }
          recalc();
        });
      }
      if (priceEl) priceEl.addEventListener('input', recalc);
      if (amtEl) amtEl.addEventListener('input', recalc);
      if (remBtn) {
        remBtn.addEventListener('click', function () {
          if (body.querySelectorAll('.order-item-row').length <= 1) return;
          row.remove();
          recalc();
        });
      }
    }

    if (body) {
      body.querySelectorAll('.order-item-row').forEach(bindRow);
      recalc();
    }

    if (addBtn && body) {
      addBtn.addEventListener('click', function () {
        var first = body.querySelector('.order-item-row');
        if (!first) return;
        var clone = first.cloneNode(true);
        var idx = nextIdx++;
        clone.querySelector('.item-product').name = 'items[' + idx + '][product_id]';
        clone.querySelector('.item-product').value = '';
        clone.querySelector('.item-amount').name = 'items[' + idx + '][amount]';
        clone.querySelector('.item-amount').value = '1';
        clone.querySelector('.item-price').name = 'items[' + idx + '][price]';
        clone.querySelector('.item-price').value = '';
        clone.querySelector('.item-line-total').textContent = '0.00';
        body.appendChild(clone);
        bindRow(clone);
        recalc();
      });
    }
  })();
</script>
@endpush
