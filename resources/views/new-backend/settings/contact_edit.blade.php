@extends('new-backend.layouts.app')

@section('title', 'แก้ไขผู้ติดต่อ — Duckriders')

@section('content')
  <div class="nb-page-head">
    <div>
      <h1 class="nb-page-title">แก้ไขผู้ติดต่อ #{{ $contact->id }}</h1>
      <p class="nb-page-sub">{{ $contact->name }}</p>
    </div>
    <div class="nb-head-tools">
      <a href="{{ route('new-backend.settings.contacts') }}" class="nb-btn">กลับรายชื่อผู้ติดต่อ</a>
    </div>
  </div>

  @include('new-backend.settings._alerts')

  <div class="nb-card" style="max-width:720px;">
    <form method="POST" action="{{ route('new-backend.settings.contacts.update', $contact->id) }}">
      @csrf
      @method('PUT')

      <div class="nb-form-grid">
        <div class="nb-field nb-form-full">
          <label for="name">ชื่อผู้ติดต่อ</label>
          <input type="text" id="name" name="name" value="{{ old('name', $contact->name) }}" maxlength="255" required>
        </div>

        <div class="nb-field">
          <label for="email">อีเมล</label>
          <input type="email" id="email" name="email" value="{{ old('email', $contact->email) }}" maxlength="255" required>
        </div>

        <div class="nb-field">
          <label for="phone">เบอร์โทรศัพท์</label>
          <input type="text" id="phone" name="phone" value="{{ old('phone', $contact->phone) }}" maxlength="255" required>
        </div>
      </div>

      <div style="margin-top:18px;display:flex;justify-content:flex-end;gap:10px;">
        <a href="{{ route('new-backend.settings.contacts') }}" class="nb-btn">ยกเลิก</a>
        <button type="submit" class="nb-btn nb-btn-forest">บันทึกการแก้ไข</button>
      </div>
    </form>
  </div>
@endsection
