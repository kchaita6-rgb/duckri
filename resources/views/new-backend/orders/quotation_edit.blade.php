@extends('new-backend.layouts.app')

@section('title', 'แก้ไขใบเสนอราคา #QT-' . str_pad((string)$quotation->id, 5, '0', STR_PAD_LEFT) . ' — Duckriders')

@section('content')
  <div class="nb-page-head">
    <div>
      <h1 class="nb-page-title">แก้ไขใบเสนอราคา #QT-{{ str_pad((string)$quotation->id, 5, '0', STR_PAD_LEFT) }}</h1>
      <p class="nb-page-sub">ปรับปรุงข้อมูลผู้ขอ รายการสินค้า/เครื่องจักร และสถานะใบเสนอราคา</p>
    </div>
    <div class="nb-head-tools">
      <a href="{{ route('new-backend.quotations.show', $quotation->id) }}" class="nb-btn">ดูรายละเอียด</a>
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

  @php
    $quoteType = old('quote_type', $quotation->quote_type ?: (!empty($quoteItems) ? 'product' : 'solution'));
    $formItems = old('items', !empty($quoteItems) ? $quoteItems : [['id' => '', 'amount' => 1]]);
  @endphp

  <form method="POST" action="{{ route('new-backend.quotations.update', $quotation->id) }}">
    @csrf
    @method('PUT')
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px;">
      <div class="nb-card">
        <h2 style="font-size:17px;font-weight:700;margin:0 0 14px;">ข้อมูลผู้ขอใบเสนอราคา</h2>
        <div class="nb-form-grid">
          <div class="nb-field nb-form-full">
            <label for="user_id">ผูกกับบัญชีสมาชิก (ถ้ามี)</label>
            <select id="user_id" name="user_id">
              <option value="0">-- ไม่ระบุสมาชิก --</option>
              @foreach($customers as $c)
                <option value="{{ $c->id }}" {{ (int)old('user_id', $quotation->user_id) === (int)$c->id ? 'selected' : '' }}>
                  #{{ str_pad((string)$c->id, 5, '0', STR_PAD_LEFT) }} — {{ trim($c->firstname . ' ' . $c->surname) ?: $c->username }}
                </option>
              @endforeach
            </select>
          </div>
          <div class="nb-field">
            <label for="name">ชื่อผู้ติดต่อ *</label>
            <input type="text" id="name" name="name" maxlength="256" value="{{ old('name', $quotation->name) }}" required>
          </div>
          <div class="nb-field">
            <label for="company">บริษัท / หน่วยงาน</label>
            <input type="text" id="company" name="company" maxlength="255" value="{{ old('company', $quotation->company) }}">
          </div>
          <div class="nb-field">
            <label for="email">อีเมล *</label>
            <input type="email" id="email" name="email" maxlength="256" value="{{ old('email', $quotation->email) }}" required>
          </div>
          <div class="nb-field">
            <label for="phone">เบอร์โทรศัพท์</label>
            <input type="text" id="phone" name="phone" maxlength="64" value="{{ old('phone', $quotation->phone) }}">
          </div>
          <div class="nb-field nb-form-full">
            <label for="status">สถานะใบเสนอราคา *</label>
            <select id="status" name="status" required>
              <option value="0" {{ (int)old('status', $quotation->status) === 0 ? 'selected' : '' }}>รอดำเนินการ</option>
              <option value="1" {{ (int)old('status', $quotation->status) === 1 ? 'selected' : '' }}>ส่งใบเสนอราคาแล้ว</option>
              <option value="2" {{ (int)old('status', $quotation->status) === 2 ? 'selected' : '' }}>ยกเลิก</option>
            </select>
          </div>
        </div>
      </div>

      <div class="nb-card">
        <h2 style="font-size:17px;font-weight:700;margin:0 0 14px;">ประเภทใบเสนอราคา & หมายเหตุ</h2>
        <div class="nb-form-grid">
          <div class="nb-field nb-form-full">
            <label for="quote_type">ประเภทคำขอ *</label>
            <select id="quote_type" name="quote_type" required>
              <option value="solution" {{ $quoteType === 'solution' ? 'selected' : '' }}>เครื่องจักร / Solution</option>
              <option value="product" {{ $quoteType === 'product' ? 'selected' : '' }}>รายการสินค้า (Product)</option>
            </select>
          </div>

          <div class="nb-field nb-form-full" id="solutionSection">
            <label for="solution_id">เลือกเครื่องจักร / Solution *</label>
            <select id="solution_id" name="solution_id">
              <option value="">-- เลือกเครื่องจักร / Solution --</option>
              @foreach($solutions as $sol)
                <option value="{{ $sol->id }}" {{ (string)old('solution_id', $quotation->solution_id) === (string)$sol->id ? 'selected' : '' }}>
                  {{ $sol->name }} (฿{{ number_format((float)$sol->price, 2) }})
                </option>
              @endforeach
            </select>
          </div>

          <div class="nb-field nb-form-full">
            <label for="detail">รายละเอียดเพิ่มเติม / หมายเหตุ</label>
            <textarea id="detail" name="detail" rows="5" maxlength="5000">{{ old('detail', $quotation->detail) }}</textarea>
          </div>
        </div>
      </div>
    </div>

    <div class="nb-card" id="productSection" style="margin-bottom:16px;">
      <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;margin-bottom:14px;">
        <h2 style="font-size:17px;font-weight:700;margin:0;">รายการสินค้าที่ขอใบเสนอราคา</h2>
        <button type="button" class="nb-btn nb-btn-forest" id="addQuoteItemBtn">+ เพิ่มสินค้า</button>
      </div>

      <div class="nb-table-wrap">
        <table class="nb-table">
          <thead>
            <tr>
              <th>สินค้า *</th>
              <th style="width:140px;">จำนวน *</th>
              <th style="width:90px;">ลบ</th>
            </tr>
          </thead>
          <tbody id="quoteItemsBody">
            @foreach($formItems as $idx => $item)
              <tr class="quote-item-row">
                <td>
                  <select name="items[{{ $idx }}][id]" class="q-item-product" style="width:100%;padding:8px 10px;border-radius:10px;border:1px solid var(--border-subtle);background:var(--bg-subtle);font-family:inherit;">
                    <option value="">-- เลือกสินค้า --</option>
                    @foreach($products as $p)
                      <option value="{{ $p->id }}" {{ (string)($item['id'] ?? '') === (string)$p->id ? 'selected' : '' }}>
                        {{ $p->name }} {{ $p->model_name ? '(' . $p->model_name . ')' : '' }}
                      </option>
                    @endforeach
                  </select>
                </td>
                <td>
                  <input type="number" name="items[{{ $idx }}][amount]" class="q-item-amount" min="1" value="{{ $item['amount'] ?? 1 }}" style="width:100%;padding:8px 10px;border-radius:10px;border:1px solid var(--border-subtle);background:var(--bg-subtle);font-family:inherit;">
                </td>
                <td>
                  <button type="button" class="nb-btn remove-q-item-btn" style="height:32px;padding:0 10px;font-size:12px;color:#B91C1C;">ลบ</button>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>

    <div style="display:flex;justify-content:flex-end;gap:10px;">
      <a href="{{ route('new-backend.quotations.show', $quotation->id) }}" class="nb-btn">ยกเลิก</a>
      <button type="submit" class="nb-btn nb-btn-primary">บันทึกการแก้ไข</button>
    </div>
  </form>
@endsection

@push('scripts')
<script>
  (function () {
    var typeSelect = document.getElementById('quote_type');
    var solSec = document.getElementById('solutionSection');
    var prodSec = document.getElementById('productSection');
    var solInput = document.getElementById('solution_id');
    var body = document.getElementById('quoteItemsBody');
    var addBtn = document.getElementById('addQuoteItemBtn');
    var nextIdx = body ? body.querySelectorAll('.quote-item-row').length : 1;

    function syncQuoteType() {
      var isProduct = typeSelect && typeSelect.value === 'product';
      if (solSec) solSec.style.display = isProduct ? 'none' : '';
      if (solInput) solInput.disabled = isProduct;
      if (prodSec) prodSec.style.display = isProduct ? '' : 'none';
      if (body) {
        body.querySelectorAll('select, input').forEach(function (el) {
          el.disabled = !isProduct;
        });
      }
    }

    function bindRow(row) {
      var rem = row.querySelector('.remove-q-item-btn');
      if (rem) {
        rem.addEventListener('click', function () {
          if (body.querySelectorAll('.quote-item-row').length <= 1) return;
          row.remove();
        });
      }
    }

    if (body) body.querySelectorAll('.quote-item-row').forEach(bindRow);

    if (addBtn && body) {
      addBtn.addEventListener('click', function () {
        var first = body.querySelector('.quote-item-row');
        if (!first) return;
        var clone = first.cloneNode(true);
        var idx = nextIdx++;
        var sel = clone.querySelector('.q-item-product');
        var amt = clone.querySelector('.q-item-amount');
        sel.name = 'items[' + idx + '][id]';
        sel.value = '';
        sel.disabled = false;
        amt.name = 'items[' + idx + '][amount]';
        amt.value = '1';
        amt.disabled = false;
        body.appendChild(clone);
        bindRow(clone);
      });
    }

    if (typeSelect) {
      typeSelect.addEventListener('change', syncQuoteType);
      syncQuoteType();
    }
  })();
</script>
@endpush
