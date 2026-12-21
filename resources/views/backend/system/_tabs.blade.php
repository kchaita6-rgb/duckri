{{--
  ไฟล์: resources/views/backend/system/_tabs.blade.php
  หน้าที่: Partial แถบแท็บย่อยของหมวดตั้งค่าระบบ เนื้อหา และการสื่อสาร (Articles, Contacts, Link Program, Mail, Staff, Audit Logs, Profile)
  สิทธิ์การเข้าถึง: ตรวจสอบผ่าน BackendRole::canAccess() ตามบทบาทผู้ใช้ใน Session
--}}
@php
  use App\Support\BackendRole;

  $currentRole = BackendRole::currentFromSession();
  $isArticles = request()->is('backend/list_article*', 'backend/add_article*', 'backend/edit_article*', 'backend/add_img_article*');
  $isContacts = request()->is('backend/contacts*');
  $isLinks = request()->is('backend/link_program*', 'backend/add_link_program*', 'backend/edit_link_program*');
  $isMail = request()->is('backend/mail*');
  $isStaff = request()->is('backend/staff') || request()->is('backend/staff/*');
  $isAudit = request()->is('backend/audit-logs*');
  $isProfile = request()->is('backend/staff_profile*');
@endphp

<div class="dr-subtabs">
  @if(BackendRole::canAccess($currentRole, 'content'))
    <a href="/backend/list_article" class="dr-subtab {{ $isArticles ? 'is-active' : '' }}">บทความ &amp; ข่าวสาร (Articles)</a>
    <a href="/backend/contacts" class="dr-subtab {{ $isContacts ? 'is-active' : '' }}">ข้อความติดต่อ (Contacts)</a>
    <a href="/backend/link_program" class="dr-subtab {{ $isLinks ? 'is-active' : '' }}">ลิงก์โปรแกรม (Link Program)</a>
    <a href="/backend/mail" class="dr-subtab {{ $isMail ? 'is-active' : '' }}">ส่งอีเมล (Mail)</a>
  @endif
  @if(BackendRole::canAccess($currentRole, 'staff'))
    <a href="/backend/staff" class="dr-subtab {{ $isStaff ? 'is-active' : '' }}">ผู้ใช้งานหลังบ้าน (Backend Staff)</a>
  @endif
  @if(BackendRole::canAccess($currentRole, 'audit'))
    <a href="/backend/audit-logs" class="dr-subtab {{ $isAudit ? 'is-active' : '' }}">บันทึกการใช้งาน (Audit Logs)</a>
  @endif
  <a href="/backend/staff_profile" class="dr-subtab {{ $isProfile ? 'is-active' : '' }}">โปรไฟล์พนักงาน (Staff Profile)</a>
</div>
