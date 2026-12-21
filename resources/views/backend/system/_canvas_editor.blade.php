{{--
  ไฟล์: resources/views/backend/system/_canvas_editor.blade.php
  หน้าที่: Partial ตัวออกแบบบทความแบบ Canvas Drag & Drop (รองรับ 2 ภาษา ไทย/อังกฤษ, โหมด Canvas/HTML, กล่องข้อความ, รูปภาพ, วิดีโอ, ตาราง และภาพปก)
  ใช้งานร่วมกับ: add_article.blade.php (mode='create') และ edit_article.blade.php (mode='edit')
  ตัวแปรที่รับเข้ามา: $mode, $article
--}}
@php
  $isEdit = ($mode ?? 'create') === 'edit';
  $articleId = $article->id ?? null;

  $initialEnableEn = old('enable_en') !== null
    ? (string) old('enable_en') === '1'
    : (
        !empty($article->enable_en)
        || !empty($article->title_en)
        || !empty($article->description_en)
        || !empty($article->content_en)
        || !empty($article->canvas_json_en)
      );

  $initialStatus = (string) old('status', isset($article->status) ? $article->status : '1');

  $initialTitleTh = old('title', $article->title ?? '');
  $initialDescTh = old('description', $article->description ?? '');
  $initialContentTh = old('content', $article->content ?? '');
  $initialCanvasTh = old('canvas_json', $article->canvas_json ?? '');

  $initialTitleEn = old('title_en', $article->title_en ?? '');
  $initialDescEn = old('description_en', $article->description_en ?? '');
  $initialContentEn = old('content_en', $article->content_en ?? '');
  $initialCanvasEn = old('canvas_json_en', $article->canvas_json_en ?? '');

  $hasCanvasData = trim((string) $initialCanvasTh) !== '' || trim((string) $initialCanvasEn) !== '';
  $hasLegacyHtml = trim((string) $initialContentTh) !== '' || trim((string) $initialContentEn) !== '';
  $initialEditorMode = old('editor_mode', ($isEdit && !$hasCanvasData && $hasLegacyHtml) ? 'html' : 'canvas');
  if (!in_array($initialEditorMode, ['canvas', 'html'], true)) {
    $initialEditorMode = 'canvas';
  }

  $existingCoverUrl = (!empty($articleId) && !empty($article->img))
    ? '/backend/img/blogs/blog_' . $articleId . '/' . $article->img
    : '';
@endphp

{{-- สไตล์ CSS สำหรับพื้นที่ทำงาน Article Canvas Studio (Toolbar, Inspector, Palette, Preview) --}}
@push('styles')
<style>
  .drd-studio-shell {
    --st-bg: #F1F4F2;
    --st-surface: #FFFFFF;
    --st-border: #D9E2DA;
    --st-border-strong: #BFC9BD;
    --st-emerald: #005F2E;
    --st-emerald-soft: #E5F4EA;
    --st-orange: #E8611A;
    --st-orange-soft: #FFF1E8;
    --st-ink: #111C15;
    --st-muted: #5B6B60;
    --st-mono: 'Source Code Pro', ui-monospace, SFMono-Regular, Menlo, monospace;
    display: flex;
    flex-direction: column;
    gap: 14px;
  }

  .drd-studio-card {
    background: var(--st-surface);
    border: 1px solid var(--st-border);
    border-radius: 14px;
    box-shadow: 0 2px 10px rgba(17, 28, 21, 0.04);
  }

  /* Top Metadata & Bilingual Bar */
  .drd-meta-bar {
    padding: 16px 18px;
    display: flex;
    flex-direction: column;
    gap: 14px;
  }

  .drd-meta-top-row {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding-bottom: 12px;
    border-bottom: 1px solid var(--st-border);
  }

  .drd-studio-heading {
    display: flex;
    align-items: center;
    gap: 10px;
  }

  .drd-studio-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 5px 11px;
    border-radius: 999px;
    background: var(--st-emerald-soft);
    color: var(--st-emerald);
    font-size: 12px;
    font-weight: 700;
  }

  .drd-en-toggle-pill {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 7px 14px;
    border-radius: 10px;
    border: 1.5px solid var(--st-border-strong);
    background: #F8FAF9;
    cursor: pointer;
    user-select: none;
    transition: border-color 0.15s ease, background-color 0.15s ease;
    margin: 0;
  }

  .drd-en-toggle-pill.is-active {
    border-color: var(--st-emerald);
    background: var(--st-emerald-soft);
  }

  .drd-en-toggle-pill input[type="checkbox"] {
    width: 17px;
    height: 17px;
    accent-color: var(--st-emerald);
    cursor: pointer;
    margin: 0;
  }

  .drd-en-toggle-text {
    font-size: 13.5px;
    font-weight: 700;
    color: var(--st-ink);
  }

  .drd-lang-switcher {
    display: none;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    padding: 10px 14px;
    border-radius: 10px;
    background: #F8FAF9;
    border: 1px solid var(--st-border);
  }

  .drd-lang-switcher.is-visible {
    display: flex;
  }

  .drd-lang-tabs {
    display: inline-flex;
    gap: 6px;
    background: #E9EFEA;
    padding: 4px;
    border-radius: 10px;
  }

  .drd-lang-tab {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 7px 14px;
    border: 0;
    border-radius: 7px;
    background: transparent;
    color: var(--st-muted);
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.15s ease;
  }

  .drd-lang-tab.is-active {
    background: var(--st-surface);
    color: var(--st-emerald);
    box-shadow: 0 1px 4px rgba(17, 28, 21, 0.1);
  }

  .drd-lang-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #94A3B8;
  }
  .drd-lang-dot.is-ready { background: #16A34A; }
  .drd-lang-dot.is-warn { background: var(--st-orange); }

  .drd-meta-grid {
    display: grid;
    grid-template-columns: 1.3fr 1.5fr 260px;
    gap: 14px;
    align-items: start;
  }

  .drd-field label {
    display: flex;
    align-items: center;
    justify-content: space-between;
    font-size: 12.5px;
    font-weight: 700;
    color: var(--st-ink);
    margin-bottom: 5px;
  }

  .drd-field input[type="text"],
  .drd-field textarea,
  .drd-field select {
    width: 100%;
    padding: 8px 11px;
    border: 1px solid var(--st-border-strong);
    border-radius: 9px;
    font-size: 13.5px;
    color: var(--st-ink);
    background: #FFFFFF;
  }

  .drd-field input[type="text"]:focus,
  .drd-field textarea:focus,
  .drd-field select:focus {
    outline: none;
    border-color: var(--st-emerald);
    box-shadow: 0 0 0 3px rgba(0, 95, 46, 0.12);
  }

  .drd-cover-box {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 8px 10px;
    border: 1px dashed var(--st-border-strong);
    border-radius: 10px;
    background: #F8FAF9;
  }

  .drd-cover-thumb {
    width: 56px;
    height: 44px;
    border-radius: 7px;
    object-fit: cover;
    background: #E2E8E4;
    border: 1px solid var(--st-border);
    flex-shrink: 0;
  }

  /* 3-Zone Studio Workbench */
  .drd-workbench {
    display: grid;
    grid-template-columns: 230px minmax(0, 1fr) 280px;
    gap: 12px;
    align-items: stretch;
    min-height: 760px;
  }

  .drd-rail {
    background: var(--st-surface);
    border: 1px solid var(--st-border);
    border-radius: 14px;
    display: flex;
    flex-direction: column;
    overflow: hidden;
  }

  .drd-rail-head {
    padding: 11px 13px;
    border-bottom: 1px solid var(--st-border);
    font-size: 12.5px;
    font-weight: 800;
    color: var(--st-ink);
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: #FAFBF9;
  }

  .drd-rail-body {
    padding: 12px;
    overflow-y: auto;
    flex: 1;
    display: flex;
    flex-direction: column;
    gap: 12px;
  }

  /* Object Palette Tiles */
  .drd-palette-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 8px;
  }

  .drd-palette-tile {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 5px;
    padding: 12px 6px;
    border: 1.5px solid var(--st-border);
    border-radius: 11px;
    background: #FFFFFF;
    color: var(--st-ink);
    cursor: grab;
    transition: border-color 0.15s ease, background-color 0.15s ease, transform 0.12s ease;
    text-align: center;
    user-select: none;
  }

  .drd-palette-tile:hover {
    border-color: var(--st-emerald);
    background: var(--st-emerald-soft);
    transform: translateY(-1px);
  }

  .drd-palette-tile:active { cursor: grabbing; }

  .drd-palette-tile .material-symbols-outlined {
    font-size: 23px;
    color: var(--st-emerald);
  }

  .drd-palette-tile span.lbl {
    font-size: 12px;
    font-weight: 700;
    line-height: 1.2;
  }

  .drd-quick-presets {
    display: flex;
    flex-direction: column;
    gap: 5px;
  }

  .drd-preset-btn {
    display: flex;
    align-items: center;
    gap: 7px;
    width: 100%;
    padding: 7px 9px;
    border: 1px solid var(--st-border);
    border-radius: 8px;
    background: #F8FAF9;
    color: var(--st-ink);
    font-size: 12px;
    font-weight: 600;
    text-align: left;
    cursor: pointer;
  }

  .drd-preset-btn:hover {
    border-color: var(--st-emerald);
    background: var(--st-emerald-soft);
  }

  /* Layers List */
  .drd-layers-list {
    display: flex;
    flex-direction: column;
    gap: 5px;
  }

  .drd-layer-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 6px;
    padding: 7px 8px;
    border: 1px solid var(--st-border);
    border-radius: 8px;
    background: #FFFFFF;
    cursor: pointer;
    font-size: 12px;
  }

  .drd-layer-item.is-selected {
    border-color: var(--st-emerald);
    background: var(--st-emerald-soft);
    font-weight: 700;
  }

  .drd-layer-name {
    display: flex;
    align-items: center;
    gap: 6px;
    min-width: 0;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
  }

  .drd-layer-actions {
    display: inline-flex;
    align-items: center;
    gap: 2px;
    flex-shrink: 0;
  }

  .drd-icon-mini {
    width: 22px;
    height: 22px;
    border: 0;
    border-radius: 5px;
    background: transparent;
    color: var(--st-muted);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    padding: 0;
  }

  .drd-icon-mini:hover {
    background: #E2EAE4;
    color: var(--st-ink);
  }

  /* Center Canvas Stage */
  .drd-stage-wrap {
    background: var(--st-surface);
    border: 1px solid var(--st-border);
    border-radius: 14px;
    display: flex;
    flex-direction: column;
    overflow: hidden;
    min-width: 0;
  }

  .drd-stage-toolbar {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    padding: 9px 13px;
    border-bottom: 1px solid var(--st-border);
    background: #FAFBF9;
  }

  .drd-tool-group {
    display: inline-flex;
    align-items: center;
    gap: 4px;
  }

  .drd-tool-btn {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    height: 30px;
    padding: 0 9px;
    border: 1px solid var(--st-border);
    border-radius: 7px;
    background: #FFFFFF;
    color: var(--st-ink);
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
  }

  .drd-tool-btn:hover:not(:disabled) {
    border-color: var(--st-emerald);
    color: var(--st-emerald);
  }

  .drd-tool-btn.is-active {
    background: var(--st-emerald);
    border-color: var(--st-emerald);
    color: #FFFFFF;
  }

  .drd-tool-btn:disabled {
    opacity: 0.45;
    cursor: not-allowed;
  }

  .drd-stage-scroll {
    flex: 1;
    background: var(--st-bg);
    overflow: auto;
    padding: 24px 20px 36px;
    display: flex;
    flex-direction: column;
    align-items: center;
  }

  .drd-artboard-viewport {
    position: relative;
    transform-origin: top center;
  }

  .drd-artboard {
    position: relative;
    width: 960px;
    min-height: 760px;
    background: #FFFFFF;
    border: 1px solid #CBD5CE;
    box-shadow: 0 14px 36px rgba(17, 28, 21, 0.11);
    border-radius: 6px;
    overflow: hidden;
    user-select: none;
  }

  .drd-artboard.has-grid {
    background-image:
      linear-gradient(to right, rgba(0, 95, 46, 0.055) 1px, transparent 1px),
      linear-gradient(to bottom, rgba(0, 95, 46, 0.055) 1px, transparent 1px);
    background-size: 16px 16px;
  }

  .drd-artboard.is-dragover {
    outline: 3px dashed var(--st-emerald);
    outline-offset: -4px;
  }

  .drd-artboard-empty {
    position: absolute;
    inset: 0;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    padding: 32px;
    color: var(--st-muted);
    pointer-events: none;
  }

  .drd-artboard-empty-actions {
    margin-top: 14px;
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 8px;
    pointer-events: auto;
  }

  /* Snap Guides */
  .drd-guide-line {
    position: absolute;
    pointer-events: none;
    z-index: 9998;
    display: none;
  }
  .drd-guide-line.is-v {
    top: 0;
    bottom: 0;
    width: 1px;
    border-left: 1.5px dashed var(--st-orange);
  }
  .drd-guide-line.is-h {
    left: 0;
    right: 0;
    height: 1px;
    border-top: 1.5px dashed var(--st-orange);
  }

  /* Canvas Objects */
  .drd-cobj {
    position: absolute;
    box-sizing: border-box;
    cursor: move;
    border: 1px solid transparent;
    transition: box-shadow 0.1s ease;
  }

  .drd-cobj:hover {
    border-color: rgba(0, 95, 46, 0.45);
  }

  .drd-cobj.is-selected {
    border: 1.5px solid var(--st-emerald);
    box-shadow: 0 0 0 2px rgba(0, 95, 46, 0.14);
  }

  .drd-cobj.is-editing {
    cursor: text;
    border-color: var(--st-orange);
    box-shadow: 0 0 0 3px rgba(232, 97, 26, 0.16);
  }

  .drd-cobj.is-locked {
    cursor: not-allowed;
  }

  .drd-cobj.is-hidden-obj {
    opacity: 0.25;
  }

  .drd-cobj-inner {
    width: 100%;
    height: 100%;
    overflow: hidden;
    box-sizing: border-box;
  }

  .drd-cobj-text-body {
    width: 100%;
    height: 100%;
    outline: none;
    overflow-wrap: break-word;
    word-break: break-word;
    user-select: text;
  }

  .drd-cobj-text-body h2,
  .drd-cobj-text-body h3 {
    margin: 0 0 8px;
    color: #0D2240;
    font-weight: 700;
  }

  .drd-cobj-text-body p {
    margin: 0 0 8px;
  }

  .drd-cobj-image-wrap {
    width: 100%;
    height: 100%;
    display: flex;
    flex-direction: column;
    background: #F8FAFC;
  }

  .drd-cobj-image-wrap img {
    width: 100%;
    flex: 1;
    min-height: 0;
    display: block;
    pointer-events: none;
  }

  .drd-cobj-caption {
    font-size: 12px;
    color: #475569;
    padding: 5px 8px;
    background: #F1F5F9;
    text-align: center;
  }

  .drd-cobj-video-wrap {
    width: 100%;
    height: 100%;
    display: flex;
    flex-direction: column;
    background: #0F172A;
    color: #FFFFFF;
  }

  .drd-cobj-video-frame {
    position: relative;
    flex: 1;
    min-height: 0;
    display: flex;
    align-items: center;
    justify-content: center;
  }

  .drd-cobj-video-frame iframe,
  .drd-cobj-video-frame video {
    width: 100%;
    height: 100%;
    border: 0;
    display: block;
  }

  .drd-cobj-video-shield {
    position: absolute;
    inset: 0;
    z-index: 2;
    background: transparent;
  }

  .drd-cobj-table-wrap {
    width: 100%;
    height: 100%;
    overflow: auto;
    background: #FFFFFF;
  }

  .drd-cobj-table {
    width: 100%;
    border-collapse: collapse;
    table-layout: fixed;
  }

  .drd-cobj-table th,
  .drd-cobj-table td {
    border: 1px solid #CBD5E1;
    padding: 7px 9px;
    vertical-align: top;
    outline: none;
    user-select: text;
    word-break: break-word;
  }

  .drd-cobj-table tr.is-striped:nth-child(even) td {
    background: #F8FAFC;
  }

  /* 8-point Resize Handles */
  .drd-handle {
    position: absolute;
    width: 10px;
    height: 10px;
    background: #FFFFFF;
    border: 2px solid var(--st-emerald);
    border-radius: 2px;
    z-index: 20;
    display: none;
  }

  .drd-cobj.is-selected:not(.is-locked) .drd-handle { display: block; }

  .drd-handle[data-dir="nw"] { top: -5px; left: -5px; cursor: nwse-resize; }
  .drd-handle[data-dir="n"]  { top: -5px; left: 50%; transform: translateX(-50%); cursor: ns-resize; }
  .drd-handle[data-dir="ne"] { top: -5px; right: -5px; cursor: nesw-resize; }
  .drd-handle[data-dir="e"]  { top: 50%; right: -5px; transform: translateY(-50%); cursor: ew-resize; }
  .drd-handle[data-dir="se"] { bottom: -5px; right: -5px; cursor: nwse-resize; }
  .drd-handle[data-dir="s"]  { bottom: -5px; left: 50%; transform: translateX(-50%); cursor: ns-resize; }
  .drd-handle[data-dir="sw"] { bottom: -5px; left: -5px; cursor: nesw-resize; }
  .drd-handle[data-dir="w"]  { top: 50%; left: -5px; transform: translateY(-50%); cursor: ew-resize; }

  .drd-artboard-footer-bar {
    margin-top: 12px;
    display: flex;
    align-items: center;
    gap: 10px;
  }

  /* Inspector Controls */
  .drd-insp-section {
    padding-bottom: 11px;
    border-bottom: 1px solid var(--st-border);
    display: flex;
    flex-direction: column;
    gap: 8px;
  }
  .drd-insp-section:last-child { border-bottom: 0; padding-bottom: 0; }

  .drd-insp-title {
    font-size: 11.5px;
    font-weight: 800;
    color: var(--st-muted);
    letter-spacing: 0.03em;
  }

  .drd-xywh-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 7px;
  }

  .drd-num-field {
    display: flex;
    align-items: center;
    border: 1px solid var(--st-border-strong);
    border-radius: 7px;
    padding: 3px 7px;
    background: #FFFFFF;
    gap: 5px;
  }

  .drd-num-field span {
    font-family: var(--st-mono);
    font-size: 11px;
    font-weight: 700;
    color: var(--st-muted);
  }

  .drd-num-field input {
    width: 100%;
    border: 0;
    padding: 2px 0;
    font-family: var(--st-mono);
    font-size: 12.5px;
    color: var(--st-ink);
    background: transparent;
  }
  .drd-num-field input:focus { outline: none; }

  .drd-fmt-row {
    display: flex;
    flex-wrap: wrap;
    gap: 4px;
  }

  .drd-fmt-btn {
    height: 28px;
    min-width: 28px;
    padding: 0 7px;
    border: 1px solid var(--st-border-strong);
    border-radius: 6px;
    background: #FFFFFF;
    color: var(--st-ink);
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 4px;
  }
  .drd-fmt-btn:hover { border-color: var(--st-emerald); color: var(--st-emerald); }

  .drd-insp-label {
    font-size: 11.5px;
    font-weight: 700;
    color: var(--st-ink);
    margin-bottom: 3px;
    display: block;
  }

  .drd-insp-input,
  .drd-insp-select {
    width: 100%;
    padding: 6px 8px;
    border: 1px solid var(--st-border-strong);
    border-radius: 7px;
    font-size: 12.5px;
    background: #FFFFFF;
    color: var(--st-ink);
  }

  .drd-upload-drop {
    border: 1.5px dashed var(--st-border-strong);
    border-radius: 9px;
    padding: 10px;
    text-align: center;
    background: #F8FAF9;
    cursor: pointer;
    font-size: 12px;
    color: var(--st-muted);
  }
  .drd-upload-drop:hover { border-color: var(--st-emerald); color: var(--st-emerald); }

  /* Bottom Save Bar */
  .drd-save-bar {
    padding: 14px 18px;
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
  }

  .drd-status-pills {
    display: inline-flex;
    align-items: center;
    gap: 10px;
  }

  .drd-status-opt {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 12px;
    border: 1px solid var(--st-border-strong);
    border-radius: 9px;
    cursor: pointer;
    font-size: 13px;
    font-weight: 600;
    margin: 0;
  }

  @media (max-width: 1260px) {
    .drd-meta-grid { grid-template-columns: 1fr 1fr; }
    .drd-workbench { grid-template-columns: 200px minmax(0, 1fr) 250px; }
  }

  @media (max-width: 991.98px) {
    .drd-meta-grid { grid-template-columns: 1fr; }
    .drd-workbench { grid-template-columns: 1fr; }
  }
</style>
@endpush

<div class="drd-studio-shell" id="drdCanvasStudio" data-upload-url="/backend/article_upload_media">
  @if(session('red_status'))
    <div class="alert alert-success alert-dismissible fade show mb-0" role="alert">
      <strong>สำเร็จ:</strong> {!! session('red_status') !!}
      <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
    </div>
  @endif

  @if(session('fail_status'))
    <div class="alert alert-warning alert-dismissible fade show mb-0" role="alert">
      <strong>ผิดพลาด:</strong> {!! session('fail_status') !!}
      <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
    </div>
  @endif

  @if ($errors->any())
    <div class="alert alert-danger mb-0">
      <ul class="mb-0 pl-3">
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  {{-- Top Metadata & Bilingual Control Card --}}
  <div class="drd-studio-card drd-meta-bar">
    <div class="drd-meta-top-row">
      <div class="drd-studio-heading">
        <span class="drd-studio-badge">
          <span class="material-symbols-outlined" style="font-size:16px;">dashboard_customize</span>
          <span>Canvas Studio (Canva / Word)</span>
        </span>
        <span style="font-size:12.5px;color:var(--st-muted);">
          ลากวางข้อความ รูปภาพ วีดีโอ และตารางได้อย่างอิสระ (หน้ากระดาษกว้างมาตรฐาน 960px รองรับมือถืออัตโนมัติ)
        </span>
      </div>

      <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
        <button type="button" class="drd-tool-btn" id="btnSwitchEditorMode" title="สลับระหว่างโหมด HTML เดิมกับ Canvas Studio">
          <span class="material-symbols-outlined" style="font-size:15px;">code</span>
          <span>แปลงเป็น Canvas Editor</span>
        </button>
        <label class="drd-en-toggle-pill {{ $initialEnableEn ? 'is-active' : '' }}" id="enableEnPill" for="enableEnCheckbox">
          <input type="checkbox" id="enableEnCheckbox" name="enable_en" value="1" {{ $initialEnableEn ? 'checked' : '' }}>
          <span class="drd-en-toggle-text">รองรับภาษาอังกฤษ (Support English)</span>
        </label>
      </div>
    </div>

    {{-- Language Switcher Bar (Visible when Support English is checked) --}}
    <div class="drd-lang-switcher {{ $initialEnableEn ? 'is-visible' : '' }}" id="langSwitcherBar">
      <div class="drd-lang-tabs" role="tablist" aria-label="เลือกภาษาของ Canvas">
        <button type="button" class="drd-lang-tab is-active" data-lang-tab="th">
          <span class="drd-lang-dot" id="langDotTh"></span>
          <span>ภาษาไทย (TH)</span>
        </button>
        <button type="button" class="drd-lang-tab" data-lang-tab="en">
          <span class="drd-lang-dot" id="langDotEn"></span>
          <span>English (EN)</span>
        </button>
      </div>

      <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
        <span id="activeLangHint" style="font-size:12px;color:var(--st-muted);">
          กำลังแก้ไข: <strong>ภาษาไทย (TH)</strong>
        </span>
        <button type="button" class="drd-tool-btn" id="btnCopyThToEn" title="คัดลอกวัตถุและเลย์เอาต์จาก Canvas ภาษาไทยมาที่ภาษาอังกฤษ">
          <span class="material-symbols-outlined" style="font-size:15px;">content_copy</span>
          <span>คัดลอกโครงสร้าง Canvas จากภาษาไทย</span>
        </button>
      </div>
    </div>

    {{-- Thai Metadata Fields --}}
    <div class="drd-meta-grid" data-meta-panel="th">
      <div class="drd-field">
        <label for="inputTitleTh">Title (ภาษาไทย) <span style="color:#BA1A1A;">*</span></label>
        <input type="text" id="inputTitleTh" name="title" value="{{ $initialTitleTh }}" maxlength="256" placeholder="กรุณาใส่ชื่อบทความภาษาไทย" required>
      </div>
      <div class="drd-field">
        <label for="inputDescTh">Description SEO (ภาษาไทย) <span style="color:#BA1A1A;">*</span></label>
        <input type="text" id="inputDescTh" name="description" value="{{ $initialDescTh }}" maxlength="1024" placeholder="คำอธิบายย่อสำหรับ SEO และหน้ารายการบทความ" required>
      </div>
      <div class="drd-field">
        <label for="coverImageInput">รูปปกบทความ (ไม่บังคับ)</label>
        <div class="drd-cover-box">
          <img id="coverPreviewImg" class="drd-cover-thumb" src="{{ $existingCoverUrl ?: 'data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///ywAAAAAAQABAAACAUwAOw==' }}" alt="Cover preview">
          <div style="min-width:0;flex:1;">
            <input type="file" id="coverImageInput" name="cover_image" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" style="font-size:11.5px;width:100%;">
            @if($isEdit && !empty($article->img))
              <div style="margin-top:4px;display:flex;align-items:center;gap:8px;font-size:11px;">
                <span style="color:var(--st-muted);overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ $article->img }}</span>
                <a href="/backend/delete_article_img?id={{ $articleId }}" class="text-danger" title="ลบรูปปก">ลบ</a>
              </div>
            @endif
          </div>
        </div>
      </div>
    </div>

    {{-- English Metadata Fields (Shown when EN tab is active & checkbox checked) --}}
    <div class="drd-meta-grid" data-meta-panel="en" style="display:none;">
      <div class="drd-field">
        <label for="inputTitleEn">Title (English) <span style="color:#BA1A1A;">*</span></label>
        <input type="text" id="inputTitleEn" name="title_en" value="{{ $initialTitleEn }}" maxlength="256" placeholder="Enter English article title">
      </div>
      <div class="drd-field">
        <label for="inputDescEn">Description SEO (English) <span style="color:#BA1A1A;">*</span></label>
        <input type="text" id="inputDescEn" name="description_en" value="{{ $initialDescEn }}" maxlength="1024" placeholder="Short English SEO description">
      </div>
      <div class="drd-field">
        <label>รูปปกบทความ (ใช้ร่วมกันทั้ง TH / EN)</label>
        <div style="font-size:12px;color:var(--st-muted);padding:9px 11px;border:1px solid var(--st-border);border-radius:9px;background:#F8FAF9;">
          ใช้รูปปกเดียวกับแท็บภาษาไทย หรืออัปโหลดรูปภาพเฉพาะภาษาอังกฤษลงบน Canvas ด้านล่างได้อิสระ
        </div>
      </div>
    </div>
  </div>

  {{-- HTML Mode Panel (for SQL-seeded / legacy HTML articles without canvas_json) --}}
  <div class="drd-studio-card p-3" id="htmlEditorPanel" style="display:{{ $initialEditorMode === 'html' ? 'block' : 'none' }};">
    <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;margin-bottom:10px;">
      <div style="font-size:12.5px;color:#0f5132;background:#e5f4ea;border:1px solid #b7dfc5;border-radius:8px;padding:6px 12px;">
        <strong>โหมด HTML (Raw HTML):</strong> รักษาโครงสร้าง HTML เดิมโดยไม่ห่อด้วย <code>drd-canvas-text</code> หรือตำแหน่งแบบ absolute
      </div>
      <button type="button" class="drd-tool-btn" id="btnToggleHtmlPreview">
        <span class="material-symbols-outlined" style="font-size:15px;">visibility</span>
        <span>ดูตัวอย่าง (Preview)</span>
      </button>
    </div>

    <div id="htmlEditorWrapTh">
      <label for="htmlEditorTh" style="font-size:12px;font-weight:700;color:var(--st-ink);margin-bottom:4px;">เนื้อหาบทความ HTML (ภาษาไทย)</label>
      <textarea id="htmlEditorTh" class="form-control" rows="16" style="font-family:var(--st-mono);font-size:12.5px;line-height:1.55;">{{ $initialContentTh }}</textarea>
    </div>

    <div id="htmlEditorWrapEn" style="display:none;">
      <label for="htmlEditorEn" style="font-size:12px;font-weight:700;color:var(--st-ink);margin-bottom:4px;">Article HTML Content (English)</label>
      <textarea id="htmlEditorEn" class="form-control" rows="16" style="font-family:var(--st-mono);font-size:12.5px;line-height:1.55;">{{ $initialContentEn }}</textarea>
    </div>

    <div id="htmlPreviewBox" style="display:none;margin-top:12px;padding:16px;border:1px solid var(--st-border);border-radius:10px;background:#fff;max-height:520px;overflow:auto;"></div>
  </div>

  {{-- 3-Zone Canva/Word Workbench --}}
  <div class="drd-workbench" id="canvasWorkbench" style="display:{{ $initialEditorMode === 'html' ? 'none' : '' }};">
    {{-- Left Rail: Objects & Layers --}}
    <aside class="drd-rail" aria-label="คลังวัตถุและเลเยอร์">
      <div class="drd-rail-head">
        <span>เครื่องมือแทรก Object</span>
        <span style="font-size:11px;color:var(--st-muted);font-weight:600;">ลากหรือคลิก</span>
      </div>
      <div class="drd-rail-body">
        <div class="drd-palette-grid">
          <button type="button" class="drd-palette-tile" draggable="true" data-insert-type="text" data-preset="paragraph">
            <span class="material-symbols-outlined">text_fields</span>
            <span class="lbl">ข้อความ<br><small style="color:var(--st-muted);font-weight:500;">Text</small></span>
          </button>
          <button type="button" class="drd-palette-tile" draggable="true" data-insert-type="image">
            <span class="material-symbols-outlined">image</span>
            <span class="lbl">รูปภาพ<br><small style="color:var(--st-muted);font-weight:500;">Image</small></span>
          </button>
          <button type="button" class="drd-palette-tile" draggable="true" data-insert-type="video">
            <span class="material-symbols-outlined">smart_display</span>
            <span class="lbl">วีดีโอ<br><small style="color:var(--st-muted);font-weight:500;">Video</small></span>
          </button>
          <button type="button" class="drd-palette-tile" draggable="true" data-insert-type="table">
            <span class="material-symbols-outlined">table_chart</span>
            <span class="lbl">ตาราง<br><small style="color:var(--st-muted);font-weight:500;">Table</small></span>
          </button>
        </div>

        <div class="drd-insp-section">
          <div class="drd-insp-title">เทมเพลตข้อความด่วน</div>
          <div class="drd-quick-presets">
            <button type="button" class="drd-preset-btn" data-insert-type="text" data-preset="heading">
              <span class="material-symbols-outlined" style="font-size:16px;color:var(--st-emerald);">title</span>
              <span>หัวข้อใหญ่ (H2)</span>
            </button>
            <button type="button" class="drd-preset-btn" data-insert-type="text" data-preset="callout">
              <span class="material-symbols-outlined" style="font-size:16px;color:var(--st-orange);">campaign</span>
              <span>กล่องสรุป / ไฮไลต์</span>
            </button>
            <button type="button" class="drd-preset-btn" data-insert-type="text" data-preset="bullets">
              <span class="material-symbols-outlined" style="font-size:16px;color:var(--st-emerald);">format_list_bulleted</span>
              <span>รายการหัวข้อย่อย</span>
            </button>
          </div>
        </div>

        <div class="drd-insp-section" style="flex:1;min-height:180px;">
          <div class="drd-insp-title" style="display:flex;justify-content:space-between;align-items:center;">
            <span>เลเยอร์ (Layers)</span>
            <span id="layerCountBadge" style="font-family:var(--st-mono);">0</span>
          </div>
          <div class="drd-layers-list" id="layersList"></div>
        </div>
      </div>
    </aside>

    {{-- Center Stage: Artboard --}}
    <section class="drd-stage-wrap" aria-label="พื้นที่ออกแบบ Canvas">
      <div class="drd-stage-toolbar">
        <div class="drd-tool-group">
          <button type="button" class="drd-tool-btn" id="btnUndo" title="ย้อนกลับ (Ctrl+Z)">
            <span class="material-symbols-outlined" style="font-size:16px;">undo</span>
          </button>
          <button type="button" class="drd-tool-btn" id="btnRedo" title="ทำซ้ำ (Ctrl+Y)">
            <span class="material-symbols-outlined" style="font-size:16px;">redo</span>
          </button>
          <button type="button" class="drd-tool-btn is-active" id="btnToggleSnap" title="เปิด/ปิดเส้น Snap Alignment">
            <span class="material-symbols-outlined" style="font-size:15px;">straighten</span>
            <span>Snap</span>
          </button>
          <button type="button" class="drd-tool-btn is-active" id="btnToggleGrid" title="แสดง/ซ่อนตาราง Grid 16px">
            <span class="material-symbols-outlined" style="font-size:15px;">grid_on</span>
            <span>Grid</span>
          </button>
        </div>

        <div class="drd-tool-group">
          <span id="stageLangPill" style="font-size:11.5px;font-weight:800;padding:3px 9px;border-radius:999px;background:var(--st-emerald-soft);color:var(--st-emerald);">TH</span>
          <select id="zoomSelect" class="drd-insp-select" style="width:auto;height:30px;padding:0 8px;font-family:var(--st-mono);font-size:12px;">
            <option value="0.65">65%</option>
            <option value="0.8">80%</option>
            <option value="0.9" selected>90%</option>
            <option value="1">100%</option>
            <option value="fit">พอดีจอ</option>
          </select>
        </div>
      </div>

      <div class="drd-stage-scroll" id="stageScroll">
        <div class="drd-artboard-viewport" id="artboardViewport">
          <div class="drd-artboard has-grid" id="artboardEl" style="height: 880px;">
            <div class="drd-guide-line is-v" id="guideV"></div>
            <div class="drd-guide-line is-h" id="guideH"></div>
            <div class="drd-artboard-empty" id="artboardEmpty">
              <span class="material-symbols-outlined" style="font-size:42px;color:#94A3B8;margin-bottom:8px;">design_services</span>
              <div style="font-size:15px;font-weight:700;color:var(--st-ink);">เริ่มออกแบบบทความบน Canvas</div>
              <div style="font-size:13px;max-width:420px;margin-top:4px;">
                ลาก Object จากแถบด้านซ้ายมาวางบนกระดาษ หรือคลิกปุ่มด้านล่างเพื่อเพิ่มข้อความ รูปภาพ วีดีโอ หรือตาราง
              </div>
              <div class="drd-artboard-empty-actions">
                <button type="button" class="drd-tool-btn" data-insert-type="text" data-preset="heading">+ หัวข้อบทความ</button>
                <button type="button" class="drd-tool-btn" data-insert-type="text" data-preset="paragraph">+ ข้อความ</button>
                <button type="button" class="drd-tool-btn" data-insert-type="image">+ รูปภาพ</button>
                <button type="button" class="drd-tool-btn" data-insert-type="video">+ วีดีโอ</button>
                <button type="button" class="drd-tool-btn" data-insert-type="table">+ ตาราง</button>
              </div>
            </div>
          </div>
        </div>

        <div class="drd-artboard-footer-bar">
          <button type="button" class="drd-tool-btn" id="btnExtendHeight">
            <span class="material-symbols-outlined" style="font-size:16px;">expand_more</span>
            <span>เพิ่มความสูงหน้ากระดาษ (+240px)</span>
          </button>
          <button type="button" class="drd-tool-btn" id="btnCompactHeight">
            <span class="material-symbols-outlined" style="font-size:16px;">compress</span>
            <span>ปรับความสูงให้พอดีเนื้อหา</span>
          </button>
          <span id="artboardSizeReadout" style="font-family:var(--st-mono);font-size:11.5px;color:var(--st-muted);">960 × 880 px</span>
        </div>
      </div>
    </section>

    {{-- Right Rail: Contextual Inspector --}}
    <aside class="drd-rail" aria-label="คุณสมบัติวัตถุที่เลือก">
      <div class="drd-rail-head">
        <span>คุณสมบัติ (Inspector)</span>
        <span id="selectedTypeLabel" style="font-size:11px;color:var(--st-emerald);">ไม่ได้เลือก</span>
      </div>
      <div class="drd-rail-body" id="inspectorBody">
        <div style="padding:24px 8px;text-align:center;color:var(--st-muted);font-size:12.5px;">
          คลิกเลือก Object บนกระดาษ เพื่อปรับขนาด สี ฟอนต์ อัปโหลดสื่อ หรือแก้ไขตาราง
        </div>
      </div>
    </aside>
  </div>

  {{-- Hidden Form Fields Serialized from Active & Inactive Canvas --}}
  <input type="hidden" name="editor_mode" id="editorModeInput" value="{{ $initialEditorMode }}">
  <textarea name="content" id="canvasHtmlTh" class="d-none">{{ $initialContentTh }}</textarea>
  <textarea name="canvas_json" id="canvasJsonTh" class="d-none">{{ $initialCanvasTh }}</textarea>
  <textarea name="content_en" id="canvasHtmlEn" class="d-none">{{ $initialContentEn }}</textarea>
  <textarea name="canvas_json_en" id="canvasJsonEn" class="d-none">{{ $initialCanvasEn }}</textarea>

  {{-- Footer Status & Submit --}}
  <div class="drd-studio-card drd-save-bar">
    <div style="display:flex;align-items:center;gap:14px;flex-wrap:wrap;">
      <span style="font-size:13px;font-weight:700;color:var(--st-ink);">สถานะบทความ:</span>
      <div class="drd-status-pills">
        <label class="drd-status-opt" for="statusRadio1">
          <input type="radio" id="statusRadio1" name="status" value="1" {{ $initialStatus === '1' ? 'checked' : '' }}>
          <span>ปกติ (เผยแพร่)</span>
        </label>
        <label class="drd-status-opt" for="statusRadio0">
          <input type="radio" id="statusRadio0" name="status" value="0" {{ $initialStatus === '0' ? 'checked' : '' }}>
          <span>ระงับการใช้</span>
        </label>
      </div>
    </div>

    <div style="display:flex;align-items:center;gap:10px;">
      <a href="/backend/list_article" class="btn btn-outline-secondary">ยกเลิก</a>
      <button type="submit" class="btn btn-success px-4 font-weight-bold" style="background:var(--dr-emerald,#005F2E);border-color:var(--dr-emerald,#005F2E);">
        <i class="fa-solid fa-floppy-disk mr-1"></i> บันทึกบทความ
      </button>
    </div>
  </div>
</div>

{{-- สคริปต์จัดการ Canvas Editor (เลือก/ย้าย/ปรับขนาด Block, สลับภาษา TH/EN, สลับโหมด Canvas/HTML และ Serialize เป็น JSON ลงฟอร์ม) --}}
@push('scripts')
<script>
(function () {
  var studio = document.getElementById('drdCanvasStudio');
  if (!studio) return;

  var formEl = studio.closest('form');
  var uploadUrl = studio.getAttribute('data-upload-url') || '/backend/article_upload_media';
  var csrfToken = (document.querySelector('meta[name="csrf-token"]') || {}).content || '';

  var CANVAS_WIDTH = 960;
  var DEFAULT_HEIGHT = 880;
  var SNAP_THRESHOLD = 6;

  // DOM References
  var enableEnCheckbox = document.getElementById('enableEnCheckbox');
  var enableEnPill = document.getElementById('enableEnPill');
  var langSwitcherBar = document.getElementById('langSwitcherBar');
  var langTabBtns = Array.prototype.slice.call(studio.querySelectorAll('[data-lang-tab]'));
  var metaPanelTh = studio.querySelector('[data-meta-panel="th"]');
  var metaPanelEn = studio.querySelector('[data-meta-panel="en"]');
  var inputTitleTh = document.getElementById('inputTitleTh');
  var inputDescTh = document.getElementById('inputDescTh');
  var inputTitleEn = document.getElementById('inputTitleEn');
  var inputDescEn = document.getElementById('inputDescEn');
  var activeLangHint = document.getElementById('activeLangHint');
  var stageLangPill = document.getElementById('stageLangPill');
  var langDotTh = document.getElementById('langDotTh');
  var langDotEn = document.getElementById('langDotEn');
  var btnCopyThToEn = document.getElementById('btnCopyThToEn');

  var coverImageInput = document.getElementById('coverImageInput');
  var coverPreviewImg = document.getElementById('coverPreviewImg');

  var htmlThField = document.getElementById('canvasHtmlTh');
  var jsonThField = document.getElementById('canvasJsonTh');
  var htmlEnField = document.getElementById('canvasHtmlEn');
  var jsonEnField = document.getElementById('canvasJsonEn');
  var editorModeInput = document.getElementById('editorModeInput');
  var btnSwitchEditorMode = document.getElementById('btnSwitchEditorMode');
  var htmlEditorPanel = document.getElementById('htmlEditorPanel');
  var canvasWorkbench = document.getElementById('canvasWorkbench');
  var htmlEditorWrapTh = document.getElementById('htmlEditorWrapTh');
  var htmlEditorWrapEn = document.getElementById('htmlEditorWrapEn');
  var htmlEditorTh = document.getElementById('htmlEditorTh');
  var htmlEditorEn = document.getElementById('htmlEditorEn');
  var btnToggleHtmlPreview = document.getElementById('btnToggleHtmlPreview');
  var htmlPreviewBox = document.getElementById('htmlPreviewBox');

  var artboardEl = document.getElementById('artboardEl');
  var artboardViewport = document.getElementById('artboardViewport');
  var artboardEmpty = document.getElementById('artboardEmpty');
  var stageScroll = document.getElementById('stageScroll');
  var guideV = document.getElementById('guideV');
  var guideH = document.getElementById('guideH');
  var layersList = document.getElementById('layersList');
  var layerCountBadge = document.getElementById('layerCountBadge');
  var inspectorBody = document.getElementById('inspectorBody');
  var selectedTypeLabel = document.getElementById('selectedTypeLabel');
  var artboardSizeReadout = document.getElementById('artboardSizeReadout');

  var btnUndo = document.getElementById('btnUndo');
  var btnRedo = document.getElementById('btnRedo');
  var btnToggleSnap = document.getElementById('btnToggleSnap');
  var btnToggleGrid = document.getElementById('btnToggleGrid');
  var zoomSelect = document.getElementById('zoomSelect');
  var btnExtendHeight = document.getElementById('btnExtendHeight');
  var btnCompactHeight = document.getElementById('btnCompactHeight');

  // Utilities
  function uid() {
    return 'obj_' + Date.now().toString(36) + '_' + Math.random().toString(36).slice(2, 7);
  }

  function clone(obj) {
    return JSON.parse(JSON.stringify(obj));
  }

  function escapeHtml(str) {
    return String(str == null ? '' : str).replace(/[&<>"']/g, function (c) {
      return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
    });
  }

  function sanitizeUrl(url) {
    var raw = String(url || '').trim();
    if (!raw) return '';
    if (raw.charAt(0) === '/' && raw.charAt(1) !== '/') return raw;
    if (/^https?:\/\//i.test(raw)) return raw;
    return '';
  }

  function parseVideoEmbedUrl(url) {
    var raw = String(url || '').trim();
    if (!raw) return '';
    var ytMatch = raw.match(/(?:youtube\.com\/(?:watch\?v=|embed\/|shorts\/)|youtu\.be\/)([A-Za-z0-9_-]{6,15})/i);
    if (ytMatch && ytMatch[1]) {
      return 'https://www.youtube.com/embed/' + ytMatch[1];
    }
    var vimeoMatch = raw.match(/vimeo\.com\/(?:video\/)?(\d{5,12})/i);
    if (vimeoMatch && vimeoMatch[1]) {
      return 'https://player.vimeo.com/video/' + vimeoMatch[1];
    }
    if (/^https:\/\/(www\.youtube\.com\/embed\/|player\.vimeo\.com\/video\/)/i.test(raw)) {
      return raw;
    }
    return '';
  }

  function createEmptyCanvasState() {
    return {
      version: 1,
      width: CANVAS_WIDTH,
      height: DEFAULT_HEIGHT,
      bgColor: '#ffffff',
      objects: []
    };
  }

  function hydrateCanvasState(rawJson, legacyHtml) {
    if (rawJson && String(rawJson).trim() !== '') {
      try {
        var parsed = JSON.parse(rawJson);
        if (parsed && Array.isArray(parsed.objects)) {
          return {
            version: 1,
            width: CANVAS_WIDTH,
            height: Math.max(520, parseInt(parsed.height, 10) || DEFAULT_HEIGHT),
            bgColor: parsed.bgColor || '#ffffff',
            objects: parsed.objects
          };
        }
      } catch (e) {}
    }

    var state = createEmptyCanvasState();
    var html = String(legacyHtml || '').trim();
    if (html !== '') {
      state.objects.push({
        id: uid(),
        type: 'text',
        name: 'เนื้อหาบทความเดิม',
        x: 24,
        y: 24,
        w: 912,
        h: 460,
        z: 1,
        locked: false,
        hidden: false,
        bgColor: 'transparent',
        borderRadius: 0,
        padding: 12,
        data: {
          html: html,
          fontSize: 16,
          textColor: '#334155',
          textAlign: 'left',
          lineHeight: 1.72
        }
      });
    }
    return state;
  }

  // Editor Runtime State
  var editorMode = (editorModeInput && editorModeInput.value === 'html') ? 'html' : 'canvas';
  var activeLang = 'th';
  var selectedId = null;
  var editingTextId = null;
  var snapEnabled = true;
  var gridEnabled = true;
  var currentZoom = 0.9;

  var canvases = {
    th: editorMode === 'canvas' ? hydrateCanvasState(jsonThField.value, htmlThField.value) : createEmptyCanvasState(),
    en: editorMode === 'canvas' ? hydrateCanvasState(jsonEnField.value, htmlEnField.value) : createEmptyCanvasState()
  };

  var historyStacks = {
    th: { past: [], future: [] },
    en: { past: [], future: [] }
  };

  function getActiveState() {
    return canvases[activeLang];
  }

  function getSelectedObject() {
    if (!selectedId) return null;
    var objs = getActiveState().objects;
    for (var i = 0; i < objs.length; i++) {
      if (objs[i].id === selectedId) return objs[i];
    }
    return null;
  }

  function pushHistory(lang) {
    var l = lang || activeLang;
    var stack = historyStacks[l];
    stack.past.push(JSON.stringify(canvases[l]));
    if (stack.past.length > 40) stack.past.shift();
    stack.future = [];
    updateHistoryButtons();
  }

  function updateHistoryButtons() {
    var stack = historyStacks[activeLang];
    btnUndo.disabled = stack.past.length === 0;
    btnRedo.disabled = stack.future.length === 0;
  }

  function undo() {
    var stack = historyStacks[activeLang];
    if (!stack.past.length) return;
    stack.future.push(JSON.stringify(canvases[activeLang]));
    canvases[activeLang] = JSON.parse(stack.past.pop());
    selectedId = null;
    editingTextId = null;
    renderAll();
    syncHiddenFields();
  }

  function redo() {
    var stack = historyStacks[activeLang];
    if (!stack.future.length) return;
    stack.past.push(JSON.stringify(canvases[activeLang]));
    canvases[activeLang] = JSON.parse(stack.future.pop());
    selectedId = null;
    editingTextId = null;
    renderAll();
    syncHiddenFields();
  }

  // Object Factory
  function nextZIndex(state) {
    var maxZ = 0;
    state.objects.forEach(function (o) {
      if ((o.z || 0) > maxZ) maxZ = o.z || 0;
    });
    return maxZ + 1;
  }

  function suggestedY(state) {
    var maxBottom = 24;
    state.objects.forEach(function (o) {
      var b = (o.y || 0) + (o.h || 0) + 20;
      if (b > maxBottom) maxBottom = b;
    });
    return maxBottom;
  }

  function buildNewObject(type, preset, dropX, dropY) {
    var state = getActiveState();
    var count = state.objects.filter(function (o) { return o.type === type; }).length + 1;
    var base = {
      id: uid(),
      type: type,
      z: nextZIndex(state),
      locked: false,
      hidden: false,
      bgColor: 'transparent',
      borderRadius: 8,
      padding: 12
    };

    if (type === 'text') {
      var isEn = activeLang === 'en';
      var html = isEn ? '<p>Double-click to edit text...</p>' : '<p>ดับเบิลคลิกเพื่อพิมพ์หรือแก้ไขข้อความ...</p>';
      var name = (isEn ? 'Text #' : 'ข้อความ #') + count;
      var w = 540, h = 130, bg = 'transparent', pad = 10, fs = 16;

      if (preset === 'heading') {
        name = (isEn ? 'Heading #' : 'หัวข้อ #') + count;
        html = isEn ? '<h2>Section Heading</h2>' : '<h2>หัวข้อหลักของบทความ</h2>';
        w = 720; h = 76; fs = 22; pad = 8;
      } else if (preset === 'callout') {
        name = (isEn ? 'Callout #' : 'กล่องไฮไลต์ #') + count;
        html = isEn
          ? '<h3>Engineering Note</h3><p>Highlight key specifications, safety tips, or summary points here.</p>'
          : '<h3>สรุปจุดเด่นสำคัญ</h3><p>ระบุข้อมูลทางเทคนิค ข้อควรระวัง หรือจุดเด่นของโซลูชันในกล่องนี้</p>';
        w = 880; h = 130; bg = '#E5F4EA'; pad = 18;
      } else if (preset === 'bullets') {
        name = (isEn ? 'List #' : 'รายการ #') + count;
        html = isEn
          ? '<ul><li>Point 1: Key specification</li><li>Point 2: Advantage</li><li>Point 3: Application</li></ul>'
          : '<ul><li>จุดเด่นข้อที่ 1: รายละเอียดสเปกสำคัญ</li><li>จุดเด่นข้อที่ 2: ประสิทธิภาพการทำงาน</li><li>จุดเด่นข้อที่ 3: การประยุกต์ใช้งานจริง</li></ul>';
        w = 560; h = 150;
      }

      return Object.assign(base, {
        name: name,
        x: dropX != null ? Math.max(0, Math.min(CANVAS_WIDTH - w, Math.round(dropX - w / 2))) : 40,
        y: dropY != null ? Math.max(0, Math.round(dropY - h / 2)) : suggestedY(state),
        w: w,
        h: h,
        bgColor: bg,
        padding: pad,
        data: {
          html: html,
          fontSize: fs,
          textColor: '#1E293B',
          textAlign: 'left',
          lineHeight: 1.65
        }
      });
    }

    if (type === 'image') {
      var iw = 420, ih = 280;
      return Object.assign(base, {
        name: (activeLang === 'en' ? 'Image #' : 'รูปภาพ #') + count,
        x: dropX != null ? Math.max(0, Math.min(CANVAS_WIDTH - iw, Math.round(dropX - iw / 2))) : 40,
        y: dropY != null ? Math.max(0, Math.round(dropY - ih / 2)) : suggestedY(state),
        w: iw,
        h: ih,
        bgColor: '#F8FAFC',
        padding: 0,
        borderRadius: 10,
        data: {
          src: '',
          alt: '',
          caption: '',
          fit: 'cover'
        }
      });
    }

    if (type === 'video') {
      var vw = 560, vh = 340;
      return Object.assign(base, {
        name: (activeLang === 'en' ? 'Video #' : 'วีดีโอ #') + count,
        x: dropX != null ? Math.max(0, Math.min(CANVAS_WIDTH - vw, Math.round(dropX - vw / 2))) : 40,
        y: dropY != null ? Math.max(0, Math.round(dropY - vh / 2)) : suggestedY(state),
        w: vw,
        h: vh,
        bgColor: '#0F172A',
        padding: 0,
        borderRadius: 10,
        data: {
          sourceType: 'embed',
          src: '',
          caption: ''
        }
      });
    }

    // table
    var tw = 880, th = 220;
    var isEnTbl = activeLang === 'en';
    return Object.assign(base, {
      name: (isEnTbl ? 'Table #' : 'ตาราง #') + count,
      x: dropX != null ? Math.max(0, Math.min(CANVAS_WIDTH - tw, Math.round(dropX - tw / 2))) : 40,
      y: dropY != null ? Math.max(0, Math.round(dropY - th / 2)) : suggestedY(state),
      w: tw,
      h: th,
      bgColor: '#FFFFFF',
      padding: 0,
      borderRadius: 8,
      data: {
        hasHeader: true,
        striped: true,
        headerBg: '#0D2240',
        headerColor: '#FFFFFF',
        borderColor: '#CBD5E1',
        fontSize: 14,
        headers: isEnTbl ? ['Model / Item', 'Specification', 'Remarks'] : ['รุ่น / รายการ', 'สเปกทางเทคนิค', 'หมายเหตุ'],
        rows: isEnTbl
          ? [['Item A', '24V DC / 120W', 'Standard'], ['Item B', '220V AC / 250W', 'Industrial']]
          : [['รายการที่ 1', '24V DC / 120W', 'มาตรฐาน'], ['รายการที่ 2', '220V AC / 250W', 'เกรดอุตสาหกรรม']]
      }
    });
  }

  function insertObject(type, preset, dropX, dropY) {
    pushHistory();
    var state = getActiveState();
    var obj = buildNewObject(type, preset, dropX, dropY);
    state.objects.push(obj);
    ensureArtboardCoversObject(state, obj);
    selectedId = obj.id;
    editingTextId = null;
    renderAll();
    syncHiddenFields();
  }

  function ensureArtboardCoversObject(state, obj) {
    var needed = (obj.y || 0) + (obj.h || 0) + 48;
    if (needed > state.height) {
      state.height = Math.ceil(needed / 40) * 40;
    }
  }

  // Rendering Canvas Objects
  function buildObjectInnerHtml(obj, forFrontend) {
    var d = obj.data || {};
    if (obj.type === 'text') {
      var style = [
        'font-size:' + (parseInt(d.fontSize, 10) || 16) + 'px',
        'color:' + escapeHtml(d.textColor || '#1E293B'),
        'text-align:' + escapeHtml(d.textAlign || 'left'),
        'line-height:' + (parseFloat(d.lineHeight) || 1.65)
      ].join(';');
      if (forFrontend) {
        return '<div class="drd-canvas-text" style="' + style + '">' + (d.html || '') + '</div>';
      }
      return '<div class="drd-cobj-text-body" data-text-obj="' + obj.id + '" style="' + style + '">' + (d.html || '') + '</div>';
    }

    if (obj.type === 'image') {
      var safeSrc = sanitizeUrl(d.src);
      var fit = d.fit === 'contain' ? 'contain' : 'cover';
      var cap = d.caption ? '<div class="' + (forFrontend ? 'drd-canvas-caption' : 'drd-cobj-caption') + '">' + escapeHtml(d.caption) + '</div>' : '';
      if (!safeSrc) {
        if (forFrontend) return '';
        return '<div class="drd-cobj-image-wrap" style="align-items:center;justify-content:center;color:#64748B;font-size:13px;padding:12px;text-align:center;">' +
          '<span class="material-symbols-outlined" style="font-size:34px;color:#94A3B8;margin-bottom:4px;">add_photo_alternate</span>' +
          '<div>ยังไม่ได้เลือกรูปภาพ<br><small>คลิกที่เมนูด้านขวาเพื่ออัปโหลดหรือวางลิงก์</small></div></div>';
      }
      var lightboxAttrs = forFrontend
        ? ' class="drd-lightbox-trigger" data-src="' + escapeHtml(safeSrc) + '" data-caption="' + escapeHtml(d.caption || d.alt || '') + '" style="cursor:pointer;"'
        : '';
      return '<div class="' + (forFrontend ? 'drd-canvas-image' : 'drd-cobj-image-wrap') + '"' + lightboxAttrs + '>' +
        '<img src="' + escapeHtml(safeSrc) + '" alt="' + escapeHtml(d.alt || d.caption || 'Article image') + '" style="object-fit:' + fit + ';">' +
        cap +
        '</div>';
    }

    if (obj.type === 'video') {
      var safeVideoSrc = sanitizeUrl(d.src);
      var capV = d.caption ? '<div class="' + (forFrontend ? 'drd-canvas-caption' : 'drd-cobj-caption') + '">' + escapeHtml(d.caption) + '</div>' : '';
      if (!safeVideoSrc) {
        if (forFrontend) return '';
        return '<div class="drd-cobj-video-wrap" style="align-items:center;justify-content:center;color:#CBD5E1;font-size:13px;padding:12px;text-align:center;">' +
          '<span class="material-symbols-outlined" style="font-size:36px;color:#7BDA93;margin-bottom:4px;">video_library</span>' +
          '<div>ยังไม่ได้ใส่วีดีโอ<br><small>อัปโหลดไฟล์ MP4/WebM หรือแปะลิงก์ YouTube/Vimeo ด้านขวา</small></div></div>';
      }
      var mediaEl = '';
      if (d.sourceType === 'upload' || /\.(mp4|webm)(\?.*)?$/i.test(safeVideoSrc)) {
        mediaEl = '<video controls playsinline preload="metadata" src="' + escapeHtml(safeVideoSrc) + '"></video>';
      } else {
        var embedUrl = parseVideoEmbedUrl(safeVideoSrc);
        if (embedUrl) {
          mediaEl = '<iframe src="' + escapeHtml(embedUrl) + '" allowfullscreen loading="lazy" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"></iframe>';
        } else if (!forFrontend) {
          mediaEl = '<div style="color:#FCA5A5;font-size:12px;padding:10px;text-align:center;">ลิงก์วีดีโอไม่รองรับ (รองรับ YouTube / Vimeo หรือไฟล์ MP4/WebM)</div>';
        }
      }
      var shield = forFrontend ? '' : '<div class="drd-cobj-video-shield"></div>';
      return '<div class="' + (forFrontend ? 'drd-canvas-video' : 'drd-cobj-video-wrap') + '">' +
        '<div class="' + (forFrontend ? 'drd-canvas-video-frame' : 'drd-cobj-video-frame') + '">' + mediaEl + shield + '</div>' +
        capV +
        '</div>';
    }

    if (obj.type === 'table') {
      var headers = Array.isArray(d.headers) ? d.headers : [];
      var rows = Array.isArray(d.rows) ? d.rows : [];
      var borderCol = escapeHtml(d.borderColor || '#CBD5E1');
      var fsTbl = (parseInt(d.fontSize, 10) || 14) + 'px';
      var htmlTbl = '<div class="' + (forFrontend ? 'drd-canvas-table-wrap' : 'drd-cobj-table-wrap') + '">' +
        '<table class="' + (forFrontend ? 'drd-canvas-table' : 'drd-cobj-table') + '" style="font-size:' + fsTbl + ';">';

      if (d.hasHeader !== false && headers.length) {
        htmlTbl += '<thead><tr>';
        for (var c = 0; c < headers.length; c++) {
          var thEdit = forFrontend ? '' : ' contenteditable="true" data-tbl-part="header" data-col="' + c + '"';
          htmlTbl += '<th' + thEdit + ' style="background:' + escapeHtml(d.headerBg || '#0D2240') + ';color:' + escapeHtml(d.headerColor || '#FFFFFF') + ';border-color:' + borderCol + ';">' + escapeHtml(headers[c]) + '</th>';
        }
        htmlTbl += '</tr></thead>';
      }

      htmlTbl += '<tbody>';
      for (var r = 0; r < rows.length; r++) {
        var rowCls = d.striped ? ' class="is-striped"' : '';
        htmlTbl += '<tr' + rowCls + '>';
        var rowCells = Array.isArray(rows[r]) ? rows[r] : [];
        for (var cc = 0; cc < headers.length; cc++) {
          var tdEdit = forFrontend ? '' : ' contenteditable="true" data-tbl-part="cell" data-row="' + r + '" data-col="' + cc + '"';
          htmlTbl += '<td' + tdEdit + ' style="border-color:' + borderCol + ';">' + escapeHtml(rowCells[cc] != null ? rowCells[cc] : '') + '</td>';
        }
        htmlTbl += '</tr>';
      }
      htmlTbl += '</tbody></table></div>';
      return htmlTbl;
    }

    return '';
  }

  function serializeStateToHtml(state) {
    var visibleObjs = (state.objects || []).filter(function (o) { return !o.hidden; });
    if (!visibleObjs.length) return '';

    // Reading order (top-to-bottom, left-to-right) for SEO & mobile stacking
    var sorted = visibleObjs.slice().sort(function (a, b) {
      var dy = (a.y || 0) - (b.y || 0);
      if (Math.abs(dy) > 12) return dy;
      return (a.x || 0) - (b.x || 0);
    });

    var blocks = [];
    sorted.forEach(function (obj) {
      var inner = buildObjectInnerHtml(obj, true);
      if (!inner) return;
      var xPct = (((obj.x || 0) / CANVAS_WIDTH) * 100).toFixed(4);
      var wPct = (((obj.w || 200) / CANVAS_WIDTH) * 100).toFixed(4);
      var bg = obj.bgColor && obj.bgColor !== 'transparent' ? 'background:' + escapeHtml(obj.bgColor) + ';' : '';
      var br = obj.borderRadius ? 'border-radius:' + parseInt(obj.borderRadius, 10) + 'px;' : '';
      var pad = obj.padding ? 'padding:' + parseInt(obj.padding, 10) + 'px;' : '';
      var styleAttr = '--obj-x:' + xPct + '%;--obj-y:' + Math.round(obj.y || 0) + ';--obj-w:' + wPct + '%;--obj-h:' + Math.round(obj.h || 100) + ';--obj-z:' + (obj.z || 1) + ';' + bg + br + pad;
      blocks.push('<div class="drd-canvas-obj drd-canvas-obj--' + escapeHtml(obj.type) + '" style="' + styleAttr + '">' + inner + '</div>');
    });

    if (!blocks.length) return '';
    return '<div class="drd-canvas-render" data-canvas-width="' + CANVAS_WIDTH + '" data-canvas-height="' + Math.round(state.height || DEFAULT_HEIGHT) + '" style="--drd-canvas-h:' + Math.round(state.height || DEFAULT_HEIGHT) + 'px;">' +
      blocks.join('') +
      '</div>';
  }

  function syncHiddenFields() {
    if (editorMode === 'html') {
      htmlThField.value = htmlEditorTh ? htmlEditorTh.value : '';
      jsonThField.value = '';
      if (enableEnCheckbox.checked) {
        htmlEnField.value = htmlEditorEn ? htmlEditorEn.value : '';
      } else {
        htmlEnField.value = '';
      }
      jsonEnField.value = '';
      updateStatusDots();
      return;
    }

    htmlThField.value = serializeStateToHtml(canvases.th);
    jsonThField.value = JSON.stringify(canvases.th);

    if (enableEnCheckbox.checked) {
      htmlEnField.value = serializeStateToHtml(canvases.en);
      jsonEnField.value = JSON.stringify(canvases.en);
    } else {
      htmlEnField.value = '';
      jsonEnField.value = '';
    }
    updateStatusDots();
  }

  function updateStatusDots() {
    var hasThBody = editorMode === 'html'
      ? (htmlEditorTh && htmlEditorTh.value.trim() !== '')
      : canvases.th.objects.length > 0;
    var thReady = inputTitleTh.value.trim() !== '' && inputDescTh.value.trim() !== '' && hasThBody;
    langDotTh.className = 'drd-lang-dot ' + (thReady ? 'is-ready' : 'is-warn');

    var hasEnBody = editorMode === 'html'
      ? (htmlEditorEn && htmlEditorEn.value.trim() !== '')
      : canvases.en.objects.length > 0;
    var enReady = inputTitleEn.value.trim() !== '' && inputDescEn.value.trim() !== '' && hasEnBody;
    langDotEn.className = 'drd-lang-dot ' + (enReady ? 'is-ready' : 'is-warn');
  }

  function applyEditorMode() {
    if (editorModeInput) editorModeInput.value = editorMode;
    var isHtml = editorMode === 'html';
    if (htmlEditorPanel) htmlEditorPanel.style.display = isHtml ? 'block' : 'none';
    if (canvasWorkbench) canvasWorkbench.style.display = isHtml ? 'none' : '';
    if (btnCopyThToEn) btnCopyThToEn.style.display = isHtml ? 'none' : '';
    if (btnSwitchEditorMode) {
      btnSwitchEditorMode.innerHTML = isHtml
        ? '<span class="material-symbols-outlined" style="font-size:15px;">dashboard_customize</span><span>แปลงเป็น Canvas Editor</span>'
        : '<span class="material-symbols-outlined" style="font-size:15px;">code</span><span>สลับเป็นโหมด HTML</span>';
    }
    if (htmlEditorWrapTh) htmlEditorWrapTh.style.display = activeLang === 'th' ? '' : 'none';
    if (htmlEditorWrapEn) htmlEditorWrapEn.style.display = activeLang === 'en' ? '' : 'none';
  }

  function applyZoom() {
    var val = zoomSelect.value;
    if (val === 'fit') {
      var avail = Math.max(360, stageScroll.clientWidth - 48);
      currentZoom = Math.min(1, Math.max(0.45, avail / CANVAS_WIDTH));
    } else {
      currentZoom = parseFloat(val) || 0.9;
    }
    var state = getActiveState();
    artboardViewport.style.width = CANVAS_WIDTH + 'px';
    artboardViewport.style.height = state.height + 'px';
    artboardViewport.style.transform = 'scale(' + currentZoom + ')';
    artboardViewport.style.marginBottom = Math.round((state.height * (currentZoom - 1))) + 'px';
  }

  function renderArtboard() {
    var state = getActiveState();
    artboardEl.style.height = state.height + 'px';
    artboardSizeReadout.textContent = CANVAS_WIDTH + ' × ' + state.height + ' px';
    artboardEl.classList.toggle('has-grid', gridEnabled);

    // Clear old objects (preserve guides & empty overlay)
    Array.prototype.slice.call(artboardEl.querySelectorAll('.drd-cobj')).forEach(function (el) {
      el.remove();
    });

    artboardEmpty.style.display = state.objects.length === 0 ? 'flex' : 'none';

    var sortedByZ = state.objects.slice().sort(function (a, b) {
      return (a.z || 1) - (b.z || 1);
    });

    sortedByZ.forEach(function (obj) {
      var el = document.createElement('div');
      el.className = 'drd-cobj';
      if (obj.id === selectedId) el.classList.add('is-selected');
      if (obj.id === editingTextId) el.classList.add('is-editing');
      if (obj.locked) el.classList.add('is-locked');
      if (obj.hidden) el.classList.add('is-hidden-obj');
      el.setAttribute('data-obj-id', obj.id);

      el.style.left = Math.round(obj.x || 0) + 'px';
      el.style.top = Math.round(obj.y || 0) + 'px';
      el.style.width = Math.round(obj.w || 200) + 'px';
      el.style.height = Math.round(obj.h || 100) + 'px';
      el.style.zIndex = String(obj.z || 1);

      var inner = document.createElement('div');
      inner.className = 'drd-cobj-inner';
      inner.style.background = obj.bgColor || 'transparent';
      inner.style.borderRadius = (parseInt(obj.borderRadius, 10) || 0) + 'px';
      inner.style.padding = (parseInt(obj.padding, 10) || 0) + 'px';
      inner.innerHTML = buildObjectInnerHtml(obj, false);
      el.appendChild(inner);

      ['nw', 'n', 'ne', 'e', 'se', 's', 'sw', 'w'].forEach(function (dir) {
        var h = document.createElement('div');
        h.className = 'drd-handle';
        h.setAttribute('data-dir', dir);
        el.appendChild(h);
      });

      bindObjectEvents(el, obj);
      artboardEl.appendChild(el);
    });

    applyZoom();
  }

  function renderLayers() {
    var state = getActiveState();
    layerCountBadge.textContent = String(state.objects.length);
    layersList.innerHTML = '';

    var sortedTopFirst = state.objects.slice().sort(function (a, b) {
      return (b.z || 1) - (a.z || 1);
    });

    if (!sortedTopFirst.length) {
      layersList.innerHTML = '<div style="font-size:12px;color:var(--st-muted);text-align:center;padding:12px 4px;">ยังไม่มี Object บนหน้ากระดาษ</div>';
      return;
    }

    var iconMap = { text: 'text_fields', image: 'image', video: 'smart_display', table: 'table_chart' };

    sortedTopFirst.forEach(function (obj) {
      var row = document.createElement('div');
      row.className = 'drd-layer-item' + (obj.id === selectedId ? ' is-selected' : '');

      var nameSpan = document.createElement('div');
      nameSpan.className = 'drd-layer-name';
      nameSpan.innerHTML = '<span class="material-symbols-outlined" style="font-size:16px;color:var(--st-emerald);">' + (iconMap[obj.type] || 'layers') + '</span>' +
        '<span>' + escapeHtml(obj.name || obj.type) + '</span>';

      var actions = document.createElement('div');
      actions.className = 'drd-layer-actions';

      var btnUp = makeMiniBtn('arrow_upward', 'ย้ายขึ้น', function (e) { e.stopPropagation(); moveLayer(obj.id, 1); });
      var btnDown = makeMiniBtn('arrow_downward', 'ย้ายลง', function (e) { e.stopPropagation(); moveLayer(obj.id, -1); });
      var btnLock = makeMiniBtn(obj.locked ? 'lock' : 'lock_open', obj.locked ? 'ปลดล็อก' : 'ล็อก', function (e) { e.stopPropagation(); toggleLock(obj.id); });
      var btnDel = makeMiniBtn('delete', 'ลบ', function (e) { e.stopPropagation(); deleteObject(obj.id); });

      actions.appendChild(btnUp);
      actions.appendChild(btnDown);
      actions.appendChild(btnLock);
      actions.appendChild(btnDel);

      row.appendChild(nameSpan);
      row.appendChild(actions);

      row.addEventListener('click', function () {
        selectedId = obj.id;
        editingTextId = null;
        renderAll();
      });

      layersList.appendChild(row);
    });
  }

  function makeMiniBtn(icon, title, onClick) {
    var b = document.createElement('button');
    b.type = 'button';
    b.className = 'drd-icon-mini';
    b.title = title;
    b.innerHTML = '<span class="material-symbols-outlined" style="font-size:14px;">' + icon + '</span>';
    b.addEventListener('click', onClick);
    return b;
  }

  function moveLayer(id, delta) {
    var objs = getActiveState().objects.slice().sort(function (a, b) { return (a.z || 1) - (b.z || 1); });
    var idx = objs.findIndex(function (o) { return o.id === id; });
    var swapIdx = idx + delta;
    if (idx < 0 || swapIdx < 0 || swapIdx >= objs.length) return;
    pushHistory();
    var tmp = objs[idx];
    objs[idx] = objs[swapIdx];
    objs[swapIdx] = tmp;
    objs.forEach(function (o, i) { o.z = i + 1; });
    renderAll();
    syncHiddenFields();
  }

  function toggleLock(id) {
    var obj = getActiveState().objects.find(function (o) { return o.id === id; });
    if (!obj) return;
    pushHistory();
    obj.locked = !obj.locked;
    if (obj.locked && editingTextId === id) editingTextId = null;
    renderAll();
    syncHiddenFields();
  }

  function deleteObject(id) {
    var state = getActiveState();
    pushHistory();
    state.objects = state.objects.filter(function (o) { return o.id !== id; });
    if (selectedId === id) selectedId = null;
    if (editingTextId === id) editingTextId = null;
    renderAll();
    syncHiddenFields();
  }

  function duplicateObject(id) {
    var state = getActiveState();
    var src = state.objects.find(function (o) { return o.id === id; });
    if (!src) return;
    pushHistory();
    var copy = clone(src);
    copy.id = uid();
    copy.name = (copy.name || copy.type) + ' (สำเนา)';
    copy.x = Math.min(CANVAS_WIDTH - copy.w, (copy.x || 0) + 24);
    copy.y = (copy.y || 0) + 24;
    copy.z = nextZIndex(state);
    copy.locked = false;
    state.objects.push(copy);
    ensureArtboardCoversObject(state, copy);
    selectedId = copy.id;
    renderAll();
    syncHiddenFields();
  }

  // Inspector Rendering
  function renderInspector() {
    var obj = getSelectedObject();
    if (!obj) {
      selectedTypeLabel.textContent = 'ไม่ได้เลือก';
      inspectorBody.innerHTML = '<div style="padding:24px 8px;text-align:center;color:var(--st-muted);font-size:12.5px;">คลิกเลือก Object บนกระดาษ เพื่อปรับขนาด สี ฟอนต์ อัปโหลดสื่อ หรือแก้ไขตาราง</div>';
      return;
    }

    var typeNames = { text: 'ข้อความ (Text)', image: 'รูปภาพ (Image)', video: 'วีดีโอ (Video)', table: 'ตาราง (Table)' };
    selectedTypeLabel.textContent = typeNames[obj.type] || obj.type;

    var html = '' +
      '<div class="drd-insp-section">' +
        '<div style="display:flex;justify-content:space-between;align-items:center;gap:6px;">' +
          '<button type="button" class="drd-fmt-btn" id="inspDupBtn"><span class="material-symbols-outlined" style="font-size:14px;">content_copy</span> ทำซ้ำ</button>' +
          '<button type="button" class="drd-fmt-btn" id="inspToggleVisBtn">' + (obj.hidden ? 'แสดง' : 'ซ่อน') + '</button>' +
          '<button type="button" class="drd-fmt-btn text-danger" id="inspDelBtn"><span class="material-symbols-outlined" style="font-size:14px;">delete</span> ลบ</button>' +
        '</div>' +
        '<label class="drd-insp-label mt-1">ตำแหน่งและขนาด (px)</label>' +
        '<div class="drd-xywh-grid">' +
          '<label class="drd-num-field"><span>X</span><input type="number" id="inspX" value="' + Math.round(obj.x) + '"></label>' +
          '<label class="drd-num-field"><span>Y</span><input type="number" id="inspY" value="' + Math.round(obj.y) + '"></label>' +
          '<label class="drd-num-field"><span>W</span><input type="number" id="inspW" min="60" max="' + CANVAS_WIDTH + '" value="' + Math.round(obj.w) + '"></label>' +
          '<label class="drd-num-field"><span>H</span><input type="number" id="inspH" min="40" value="' + Math.round(obj.h) + '"></label>' +
        '</div>' +
        '<div class="drd-xywh-grid">' +
          '<div><label class="drd-insp-label">พื้นหลังกล่อง</label><input type="text" class="drd-insp-input" id="inspBg" value="' + escapeHtml(obj.bgColor || 'transparent') + '" placeholder="transparent หรือ #FFFFFF"></div>' +
          '<div><label class="drd-insp-label">มุมโค้ง / Padding</label><div style="display:flex;gap:4px;"><input type="number" class="drd-insp-input" id="inspRadius" min="0" max="48" value="' + (parseInt(obj.borderRadius, 10) || 0) + '" title="มุมโค้ง"><input type="number" class="drd-insp-input" id="inspPad" min="0" max="48" value="' + (parseInt(obj.padding, 10) || 0) + '" title="Padding"></div></div>' +
        '</div>' +
      '</div>';

    var d = obj.data || {};
    if (obj.type === 'text') {
      html += '' +
        '<div class="drd-insp-section">' +
          '<div class="drd-insp-title">จัดรูปแบบข้อความ</div>' +
          '<button type="button" class="drd-tool-btn w-100 justify-content-center" id="inspEditTextBtn">' +
            '<span class="material-symbols-outlined" style="font-size:15px;">edit</span>' +
            '<span>' + (editingTextId === obj.id ? 'เสร็จสิ้นการพิมพ์' : 'คลิกเพื่อพิมพ์แก้ไขข้อความ') + '</span>' +
          '</button>' +
          '<div class="drd-fmt-row">' +
            '<button type="button" class="drd-fmt-btn" data-exec="bold"><b>B</b></button>' +
            '<button type="button" class="drd-fmt-btn" data-exec="italic"><i>I</i></button>' +
            '<button type="button" class="drd-fmt-btn" data-exec="underline"><u>U</u></button>' +
            '<button type="button" class="drd-fmt-btn" data-block="H2">H2</button>' +
            '<button type="button" class="drd-fmt-btn" data-block="H3">H3</button>' +
            '<button type="button" class="drd-fmt-btn" data-block="P">P</button>' +
            '<button type="button" class="drd-fmt-btn" data-exec="insertUnorderedList"><span class="material-symbols-outlined" style="font-size:15px;">format_list_bulleted</span></button>' +
            '<button type="button" class="drd-fmt-btn" data-exec="insertOrderedList"><span class="material-symbols-outlined" style="font-size:15px;">format_list_numbered</span></button>' +
            '<button type="button" class="drd-fmt-btn" id="inspAddLinkBtn"><span class="material-symbols-outlined" style="font-size:15px;">link</span></button>' +
          '</div>' +
          '<div class="drd-xywh-grid">' +
            '<div><label class="drd-insp-label">ขนาดฟอนต์</label><input type="number" class="drd-insp-input" id="inspFontSize" min="11" max="64" value="' + (parseInt(d.fontSize, 10) || 16) + '"></div>' +
            '<div><label class="drd-insp-label">สีตัวอักษร</label><input type="color" class="drd-insp-input" style="height:32px;padding:2px;" id="inspTextColor" value="' + escapeHtml(d.textColor || '#1E293B') + '"></div>' +
          '</div>' +
          '<div><label class="drd-insp-label">การจัดแนว</label>' +
            '<select class="drd-insp-select" id="inspTextAlign">' +
              '<option value="left"' + (d.textAlign === 'left' ? ' selected' : '') + '>ชิดซ้าย</option>' +
              '<option value="center"' + (d.textAlign === 'center' ? ' selected' : '') + '>กึ่งกลาง</option>' +
              '<option value="right"' + (d.textAlign === 'right' ? ' selected' : '') + '>ชิดขวา</option>' +
            '</select>' +
          '</div>' +
        '</div>';
    } else if (obj.type === 'image') {
      html += '' +
        '<div class="drd-insp-section">' +
          '<div class="drd-insp-title">ตั้งค่ารูปภาพ</div>' +
          '<label class="drd-upload-drop" for="inspImgUploadInput">' +
            '<span class="material-symbols-outlined" style="font-size:22px;display:block;margin-bottom:2px;color:var(--st-emerald);">cloud_upload</span>' +
            '<span>คลิกเพื่ออัปโหลดรูปภาพ (JPG/PNG/WEBP ≤ 5MB)</span>' +
            '<input type="file" id="inspImgUploadInput" accept=".jpg,.jpeg,.png,.webp" class="d-none">' +
          '</label>' +
          '<div id="inspUploadStatus" style="font-size:11.5px;color:var(--st-emerald);"></div>' +
          '<div><label class="drd-insp-label">หรือวาง URL รูปภาพ</label><input type="text" class="drd-insp-input" id="inspImgSrc" value="' + escapeHtml(d.src || '') + '" placeholder="https://... หรือ /backend/..."></div>' +
          '<div><label class="drd-insp-label">การจัดพอดีกรอบ (Fit)</label>' +
            '<select class="drd-insp-select" id="inspImgFit">' +
              '<option value="cover"' + (d.fit !== 'contain' ? ' selected' : '') + '>เต็มกรอบ (Cover)</option>' +
              '<option value="contain"' + (d.fit === 'contain' ? ' selected' : '') + '>พอดีภาพไม่ตัดขอบ (Contain)</option>' +
            '</select>' +
          '</div>' +
          '<div><label class="drd-insp-label">คำอธิบายภาพ (Caption)</label><input type="text" class="drd-insp-input" id="inspImgCaption" value="' + escapeHtml(d.caption || '') + '"></div>' +
          '<div><label class="drd-insp-label">Alt Text (SEO)</label><input type="text" class="drd-insp-input" id="inspImgAlt" value="' + escapeHtml(d.alt || '') + '"></div>' +
        '</div>';
    } else if (obj.type === 'video') {
      html += '' +
        '<div class="drd-insp-section">' +
          '<div class="drd-insp-title">ตั้งค่าวีดีโอ</div>' +
          '<label class="drd-upload-drop" for="inspVidUploadInput">' +
            '<span class="material-symbols-outlined" style="font-size:22px;display:block;margin-bottom:2px;color:var(--st-emerald);">video_file</span>' +
            '<span>อัปโหลดไฟล์วีดีโอ (MP4 / WebM ≤ 50MB)</span>' +
            '<input type="file" id="inspVidUploadInput" accept=".mp4,.webm,video/mp4,video/webm" class="d-none">' +
          '</label>' +
          '<div id="inspUploadStatus" style="font-size:11.5px;color:var(--st-emerald);"></div>' +
          '<div><label class="drd-insp-label">หรือวางลิงก์ YouTube / Vimeo / URL</label><input type="text" class="drd-insp-input" id="inspVidSrc" value="' + escapeHtml(d.src || '') + '" placeholder="https://www.youtube.com/watch?v=..."></div>' +
          '<div><label class="drd-insp-label">คำอธิบายใต้วีดีโอ (Caption)</label><input type="text" class="drd-insp-input" id="inspVidCaption" value="' + escapeHtml(d.caption || '') + '"></div>' +
        '</div>';
    } else if (obj.type === 'table') {
      html += '' +
        '<div class="drd-insp-section">' +
          '<div class="drd-insp-title">จัดการตาราง (Table)</div>' +
          '<div style="font-size:11.5px;color:var(--st-muted);">คลิกที่ช่องตารางบน Canvas เพื่อแก้ไขข้อความได้โดยตรง</div>' +
          '<div class="drd-xywh-grid">' +
            '<button type="button" class="drd-fmt-btn" id="tblAddRow">+ เพิ่มแถว</button>' +
            '<button type="button" class="drd-fmt-btn" id="tblDelRow">- ลบแถว</button>' +
            '<button type="button" class="drd-fmt-btn" id="tblAddCol">+ เพิ่มคอลัมน์</button>' +
            '<button type="button" class="drd-fmt-btn" id="tblDelCol">- ลบคอลัมน์</button>' +
          '</div>' +
          '<label style="display:flex;align-items:center;gap:7px;font-size:12.5px;margin:4px 0 0;cursor:pointer;">' +
            '<input type="checkbox" id="tblHasHeader"' + (d.hasHeader !== false ? ' checked' : '') + '> แสดงแถวหัวตาราง (Header)' +
          '</label>' +
          '<label style="display:flex;align-items:center;gap:7px;font-size:12.5px;margin:2px 0 0;cursor:pointer;">' +
            '<input type="checkbox" id="tblStriped"' + (d.striped ? ' checked' : '') + '> สลับสีแถว (Zebra Stripe)' +
          '</label>' +
          '<div class="drd-xywh-grid">' +
            '<div><label class="drd-insp-label">สีหัวตาราง</label><input type="color" class="drd-insp-input" style="height:32px;padding:2px;" id="tblHeaderBg" value="' + escapeHtml(d.headerBg || '#0D2240') + '"></div>' +
            '<div><label class="drd-insp-label">ขนาดตัวอักษร</label><input type="number" class="drd-insp-input" id="tblFontSize" min="11" max="24" value="' + (parseInt(d.fontSize, 10) || 14) + '"></div>' +
          '</div>' +
        '</div>';
    }

    inspectorBody.innerHTML = html;
    bindInspectorEvents(obj);
  }

  function bindInspectorEvents(obj) {
    document.getElementById('inspDupBtn').addEventListener('click', function () { duplicateObject(obj.id); });
    document.getElementById('inspToggleVisBtn').addEventListener('click', function () {
      pushHistory();
      obj.hidden = !obj.hidden;
      renderAll();
      syncHiddenFields();
    });
    document.getElementById('inspDelBtn').addEventListener('click', function () { deleteObject(obj.id); });

    function bindNum(id, prop, minVal, maxVal) {
      var el = document.getElementById(id);
      if (!el) return;
      el.addEventListener('change', function () {
        pushHistory();
        var v = parseInt(el.value, 10) || 0;
        if (minVal != null) v = Math.max(minVal, v);
        if (maxVal != null) v = Math.min(maxVal, v);
        obj[prop] = v;
        if (prop === 'x' || prop === 'w') obj.x = Math.min(CANVAS_WIDTH - obj.w, Math.max(0, obj.x));
        ensureArtboardCoversObject(getActiveState(), obj);
        renderAll();
        syncHiddenFields();
      });
    }

    bindNum('inspX', 'x', 0, CANVAS_WIDTH - 40);
    bindNum('inspY', 'y', 0, null);
    bindNum('inspW', 'w', 60, CANVAS_WIDTH);
    bindNum('inspH', 'h', 40, null);
    bindNum('inspRadius', 'borderRadius', 0, 48);
    bindNum('inspPad', 'padding', 0, 48);

    var bgEl = document.getElementById('inspBg');
    if (bgEl) {
      bgEl.addEventListener('change', function () {
        pushHistory();
        obj.bgColor = bgEl.value.trim() || 'transparent';
        renderArtboard();
        syncHiddenFields();
      });
    }

    if (obj.type === 'text') {
      var editBtn = document.getElementById('inspEditTextBtn');
      editBtn.addEventListener('click', function () {
        if (editingTextId === obj.id) {
          editingTextId = null;
        } else {
          editingTextId = obj.id;
        }
        renderArtboard();
        renderInspector();
        if (editingTextId === obj.id) {
          var tb = artboardEl.querySelector('[data-text-obj="' + obj.id + '"]');
          if (tb) { tb.contentEditable = 'true'; tb.focus(); }
        }
      });

      Array.prototype.slice.call(inspectorBody.querySelectorAll('[data-exec]')).forEach(function (btn) {
        btn.addEventListener('mousedown', function (e) { e.preventDefault(); });
        btn.addEventListener('click', function () {
          ensureTextEditable(obj);
          document.execCommand(btn.getAttribute('data-exec'), false, null);
          commitActiveTextDom(obj);
        });
      });

      Array.prototype.slice.call(inspectorBody.querySelectorAll('[data-block]')).forEach(function (btn) {
        btn.addEventListener('mousedown', function (e) { e.preventDefault(); });
        btn.addEventListener('click', function () {
          ensureTextEditable(obj);
          document.execCommand('formatBlock', false, btn.getAttribute('data-block'));
          commitActiveTextDom(obj);
        });
      });

      var linkBtn = document.getElementById('inspAddLinkBtn');
      linkBtn.addEventListener('mousedown', function (e) { e.preventDefault(); });
      linkBtn.addEventListener('click', function () {
        ensureTextEditable(obj);
        var url = window.prompt('กรอกลิงก์ URL (เช่น https://... หรือ /products):', 'https://');
        if (url && sanitizeUrl(url)) {
          document.execCommand('createLink', false, sanitizeUrl(url));
          commitActiveTextDom(obj);
        }
      });

      var fsEl = document.getElementById('inspFontSize');
      fsEl.addEventListener('change', function () {
        pushHistory();
        obj.data.fontSize = Math.max(11, Math.min(64, parseInt(fsEl.value, 10) || 16));
        renderArtboard();
        syncHiddenFields();
      });

      var tcEl = document.getElementById('inspTextColor');
      tcEl.addEventListener('input', function () {
        obj.data.textColor = tcEl.value;
        var tb = artboardEl.querySelector('[data-text-obj="' + obj.id + '"]');
        if (tb) tb.style.color = tcEl.value;
        syncHiddenFields();
      });

      var taEl = document.getElementById('inspTextAlign');
      taEl.addEventListener('change', function () {
        pushHistory();
        obj.data.textAlign = taEl.value;
        renderArtboard();
        syncHiddenFields();
      });
    }

    if (obj.type === 'image') {
      var imgFileEl = document.getElementById('inspImgUploadInput');
      imgFileEl.addEventListener('change', function () {
        if (imgFileEl.files && imgFileEl.files[0]) {
          uploadMediaFile(imgFileEl.files[0], 'image', function (res) {
            pushHistory();
            obj.data.src = res.url;
            renderAll();
            syncHiddenFields();
          });
        }
      });

      ['inspImgSrc', 'inspImgCaption', 'inspImgAlt'].forEach(function (fid) {
        var el = document.getElementById(fid);
        el.addEventListener('change', function () {
          pushHistory();
          if (fid === 'inspImgSrc') obj.data.src = el.value.trim();
          if (fid === 'inspImgCaption') obj.data.caption = el.value;
          if (fid === 'inspImgAlt') obj.data.alt = el.value;
          renderArtboard();
          syncHiddenFields();
        });
      });

      document.getElementById('inspImgFit').addEventListener('change', function (e) {
        pushHistory();
        obj.data.fit = e.target.value;
        renderArtboard();
        syncHiddenFields();
      });
    }

    if (obj.type === 'video') {
      var vidFileEl = document.getElementById('inspVidUploadInput');
      vidFileEl.addEventListener('change', function () {
        if (vidFileEl.files && vidFileEl.files[0]) {
          uploadMediaFile(vidFileEl.files[0], 'video', function (res) {
            pushHistory();
            obj.data.sourceType = 'upload';
            obj.data.src = res.url;
            renderAll();
            syncHiddenFields();
          });
        }
      });

      document.getElementById('inspVidSrc').addEventListener('change', function (e) {
        pushHistory();
        var v = e.target.value.trim();
        obj.data.src = v;
        obj.data.sourceType = /\.(mp4|webm)(\?.*)?$/i.test(v) ? 'upload' : 'embed';
        renderArtboard();
        syncHiddenFields();
      });

      document.getElementById('inspVidCaption').addEventListener('change', function (e) {
        pushHistory();
        obj.data.caption = e.target.value;
        renderArtboard();
        syncHiddenFields();
      });
    }

    if (obj.type === 'table') {
      document.getElementById('tblAddRow').addEventListener('click', function () {
        pushHistory();
        var colLen = (obj.data.headers || []).length || 1;
        obj.data.rows.push(new Array(colLen).fill('ข้อมูล'));
        obj.h = Math.max(obj.h, (obj.data.rows.length + 2) * 38);
        ensureArtboardCoversObject(getActiveState(), obj);
        renderAll();
        syncHiddenFields();
      });
      document.getElementById('tblDelRow').addEventListener('click', function () {
        if ((obj.data.rows || []).length <= 1) return;
        pushHistory();
        obj.data.rows.pop();
        renderAll();
        syncHiddenFields();
      });
      document.getElementById('tblAddCol').addEventListener('click', function () {
        pushHistory();
        obj.data.headers.push('คอลัมน์ ' + (obj.data.headers.length + 1));
        obj.data.rows.forEach(function (r) { r.push('-'); });
        renderAll();
        syncHiddenFields();
      });
      document.getElementById('tblDelCol').addEventListener('click', function () {
        if ((obj.data.headers || []).length <= 1) return;
        pushHistory();
        obj.data.headers.pop();
        obj.data.rows.forEach(function (r) { r.pop(); });
        renderAll();
        syncHiddenFields();
      });
      document.getElementById('tblHasHeader').addEventListener('change', function (e) {
        pushHistory();
        obj.data.hasHeader = e.target.checked;
        renderArtboard();
        syncHiddenFields();
      });
      document.getElementById('tblStriped').addEventListener('change', function (e) {
        pushHistory();
        obj.data.striped = e.target.checked;
        renderArtboard();
        syncHiddenFields();
      });
      document.getElementById('tblHeaderBg').addEventListener('input', function (e) {
        obj.data.headerBg = e.target.value;
        renderArtboard();
        syncHiddenFields();
      });
      document.getElementById('tblFontSize').addEventListener('change', function (e) {
        pushHistory();
        obj.data.fontSize = Math.max(11, Math.min(24, parseInt(e.target.value, 10) || 14));
        renderArtboard();
        syncHiddenFields();
      });
    }
  }

  function ensureTextEditable(obj) {
    if (editingTextId !== obj.id) {
      editingTextId = obj.id;
      renderArtboard();
      var tb = artboardEl.querySelector('[data-text-obj="' + obj.id + '"]');
      if (tb) {
        tb.contentEditable = 'true';
        tb.focus();
      }
    }
  }

  function commitActiveTextDom(obj) {
    var tb = artboardEl.querySelector('[data-text-obj="' + obj.id + '"]');
    if (tb) {
      obj.data.html = tb.innerHTML;
      syncHiddenFields();
    }
  }

  function uploadMediaFile(file, mediaType, onSuccess) {
    var statusEl = document.getElementById('inspUploadStatus');
    if (statusEl) {
      statusEl.style.color = '#0284C7';
      statusEl.textContent = 'กำลังอัปโหลดไฟล์...';
    }

    var fd = new FormData();
    fd.append('file', file);
    fd.append('media_type', mediaType);

    fetch(uploadUrl, {
      method: 'POST',
      headers: {
        'X-CSRF-TOKEN': csrfToken,
        'Accept': 'application/json'
      },
      credentials: 'same-origin',
      body: fd
    })
      .then(function (r) { return r.json().then(function (j) { return { ok: r.ok, data: j }; }); })
      .then(function (res) {
        if (!res.ok || !res.data || !res.data.ok) {
          var msg = (res.data && res.data.message) ? res.data.message : 'อัปโหลดไฟล์ไม่สำเร็จ';
          if (statusEl) {
            statusEl.style.color = '#BA1A1A';
            statusEl.textContent = msg;
          } else {
            alert(msg);
          }
          return;
        }
        onSuccess(res.data);
      })
      .catch(function () {
        if (statusEl) {
          statusEl.style.color = '#BA1A1A';
          statusEl.textContent = 'เชื่อมต่อเซิร์ฟเวอร์ไม่สำเร็จ';
        }
      });
  }

  // Drag / Resize Pointer Mechanics with Snap Guides
  function computeSnap(targetObj, candX, candY, candW, candH) {
    if (!snapEnabled) {
      guideV.style.display = 'none';
      guideH.style.display = 'none';
      return { x: candX, y: candY };
    }

    var state = getActiveState();
    var vTargets = [0, CANVAS_WIDTH / 2, CANVAS_WIDTH];
    var hTargets = [0, state.height / 2];

    state.objects.forEach(function (o) {
      if (o.id === targetObj.id || o.hidden) return;
      vTargets.push(o.x, o.x + o.w / 2, o.x + o.w);
      hTargets.push(o.y, o.y + o.h / 2, o.y + o.h);
    });

    var snappedX = candX, snappedY = candY;
    var showV = null, showH = null;

    var xEdges = [
      { pos: candX, offset: 0 },
      { pos: candX + candW / 2, offset: -candW / 2 },
      { pos: candX + candW, offset: -candW }
    ];
    for (var i = 0; i < xEdges.length && showV === null; i++) {
      for (var j = 0; j < vTargets.length; j++) {
        if (Math.abs(xEdges[i].pos - vTargets[j]) <= SNAP_THRESHOLD) {
          snappedX = vTargets[j] + xEdges[i].offset;
          showV = vTargets[j];
          break;
        }
      }
    }

    var yEdges = [
      { pos: candY, offset: 0 },
      { pos: candY + candH / 2, offset: -candH / 2 },
      { pos: candY + candH, offset: -candH }
    ];
    for (var m = 0; m < yEdges.length && showH === null; m++) {
      for (var n = 0; n < hTargets.length; n++) {
        if (Math.abs(yEdges[m].pos - hTargets[n]) <= SNAP_THRESHOLD) {
          snappedY = hTargets[m] + yEdges[m].offset;
          showH = hTargets[n];
          break;
        }
      }
    }

    if (showV !== null) {
      guideV.style.left = Math.round(showV) + 'px';
      guideV.style.display = 'block';
    } else {
      guideV.style.display = 'none';
    }

    if (showH !== null) {
      guideH.style.top = Math.round(showH) + 'px';
      guideH.style.display = 'block';
    } else {
      guideH.style.display = 'none';
    }

    return { x: snappedX, y: snappedY };
  }

  function bindObjectEvents(el, obj) {
    // Text inline edit wiring
    if (obj.type === 'text') {
      var tb = el.querySelector('[data-text-obj="' + obj.id + '"]');
      if (tb) {
        if (editingTextId === obj.id) {
          tb.contentEditable = 'true';
        }
        tb.addEventListener('input', function () {
          obj.data.html = tb.innerHTML;
          syncHiddenFields();
        });
        tb.addEventListener('blur', function () {
          obj.data.html = tb.innerHTML;
          syncHiddenFields();
        });
      }

      el.addEventListener('dblclick', function (e) {
        e.stopPropagation();
        if (obj.locked) return;
        selectedId = obj.id;
        editingTextId = obj.id;
        renderArtboard();
        renderInspector();
        var activeTb = artboardEl.querySelector('[data-text-obj="' + obj.id + '"]');
        if (activeTb) {
          activeTb.contentEditable = 'true';
          activeTb.focus();
        }
      });
    }

    // Table inline cell editing wiring
    if (obj.type === 'table') {
      Array.prototype.slice.call(el.querySelectorAll('[data-tbl-part]')).forEach(function (cell) {
        cell.addEventListener('pointerdown', function (e) {
          if (selectedId === obj.id) {
            e.stopPropagation();
          }
        });
        cell.addEventListener('input', function () {
          var part = cell.getAttribute('data-tbl-part');
          var col = parseInt(cell.getAttribute('data-col'), 10);
          if (part === 'header') {
            obj.data.headers[col] = cell.textContent;
          } else {
            var r = parseInt(cell.getAttribute('data-row'), 10);
            if (!obj.data.rows[r]) obj.data.rows[r] = [];
            obj.data.rows[r][col] = cell.textContent;
          }
          syncHiddenFields();
        });
      });
    }

    el.addEventListener('pointerdown', function (e) {
      var handle = e.target.closest('.drd-handle');
      if (handle) {
        e.stopPropagation();
        e.preventDefault();
        if (obj.locked) return;
        startResize(e, obj, el, handle.getAttribute('data-dir'));
        return;
      }

      if (editingTextId === obj.id) {
        e.stopPropagation();
        return;
      }

      e.stopPropagation();
      var prevSelected = selectedId;
      selectedId = obj.id;
      if (editingTextId && editingTextId !== obj.id) editingTextId = null;

      if (prevSelected !== selectedId) {
        renderAll();
        el = artboardEl.querySelector('[data-obj-id="' + obj.id + '"]');
      }

      if (obj.locked) return;
      startMove(e, obj, el);
    });
  }

  function startMove(startEvt, obj, el) {
    var startX = startEvt.clientX;
    var startY = startEvt.clientY;
    var origX = obj.x;
    var origY = obj.y;
    var moved = false;

    function onMove(ev) {
      var dx = (ev.clientX - startX) / currentZoom;
      var dy = (ev.clientY - startY) / currentZoom;
      if (!moved && (Math.abs(dx) > 2 || Math.abs(dy) > 2)) {
        pushHistory();
        moved = true;
      }
      if (!moved) return;

      var rawX = Math.max(0, Math.min(CANVAS_WIDTH - obj.w, origX + dx));
      var rawY = Math.max(0, origY + dy);
      var snapped = computeSnap(obj, rawX, rawY, obj.w, obj.h);
      obj.x = Math.max(0, Math.min(CANVAS_WIDTH - obj.w, Math.round(snapped.x)));
      obj.y = Math.max(0, Math.round(snapped.y));

      el.style.left = obj.x + 'px';
      el.style.top = obj.y + 'px';
      var ix = document.getElementById('inspX');
      var iy = document.getElementById('inspY');
      if (ix) ix.value = obj.x;
      if (iy) iy.value = obj.y;
    }

    function onUp() {
      window.removeEventListener('pointermove', onMove);
      window.removeEventListener('pointerup', onUp);
      guideV.style.display = 'none';
      guideH.style.display = 'none';
      if (moved) {
        ensureArtboardCoversObject(getActiveState(), obj);
        renderArtboard();
        syncHiddenFields();
      }
    }

    window.addEventListener('pointermove', onMove);
    window.addEventListener('pointerup', onUp);
  }

  function startResize(startEvt, obj, el, dir) {
    var startX = startEvt.clientX;
    var startY = startEvt.clientY;
    var orig = { x: obj.x, y: obj.y, w: obj.w, h: obj.h };
    var ratio = orig.w / Math.max(1, orig.h);
    var resized = false;

    function onMove(ev) {
      var dx = (ev.clientX - startX) / currentZoom;
      var dy = (ev.clientY - startY) / currentZoom;
      if (!resized && (Math.abs(dx) > 1 || Math.abs(dy) > 1)) {
        pushHistory();
        resized = true;
      }
      if (!resized) return;

      var nx = orig.x, ny = orig.y, nw = orig.w, nh = orig.h;
      if (dir.indexOf('e') !== -1) nw = Math.max(60, Math.min(CANVAS_WIDTH - orig.x, orig.w + dx));
      if (dir.indexOf('s') !== -1) nh = Math.max(40, orig.h + dy);
      if (dir.indexOf('w') !== -1) {
        var maxLeftShift = orig.w - 60;
        var shiftX = Math.max(-orig.x, Math.min(maxLeftShift, dx));
        nx = orig.x + shiftX;
        nw = orig.w - shiftX;
      }
      if (dir.indexOf('n') !== -1) {
        var maxTopShift = orig.h - 40;
        var shiftY = Math.max(-orig.y, Math.min(maxTopShift, dy));
        ny = orig.y + shiftY;
        nh = orig.h - shiftY;
      }

      if (ev.shiftKey && dir.length === 2) {
        nh = Math.max(40, Math.round(nw / ratio));
      }

      obj.x = Math.round(nx);
      obj.y = Math.round(ny);
      obj.w = Math.round(nw);
      obj.h = Math.round(nh);

      el.style.left = obj.x + 'px';
      el.style.top = obj.y + 'px';
      el.style.width = obj.w + 'px';
      el.style.height = obj.h + 'px';

      var ix = document.getElementById('inspX');
      var iy = document.getElementById('inspY');
      var iw = document.getElementById('inspW');
      var ih = document.getElementById('inspH');
      if (ix) ix.value = obj.x;
      if (iy) iy.value = obj.y;
      if (iw) iw.value = obj.w;
      if (ih) ih.value = obj.h;
    }

    function onUp() {
      window.removeEventListener('pointermove', onMove);
      window.removeEventListener('pointerup', onUp);
      if (resized) {
        ensureArtboardCoversObject(getActiveState(), obj);
        renderArtboard();
        syncHiddenFields();
      }
    }

    window.addEventListener('pointermove', onMove);
    window.addEventListener('pointerup', onUp);
  }

  function renderAll() {
    renderArtboard();
    renderLayers();
    renderInspector();
    updateHistoryButtons();
  }

  // Palette Drag-and-Drop + Click Insert
  Array.prototype.slice.call(studio.querySelectorAll('[data-insert-type]')).forEach(function (btn) {
    btn.addEventListener('click', function () {
      insertObject(btn.getAttribute('data-insert-type'), btn.getAttribute('data-preset'));
    });
    if (btn.getAttribute('draggable') === 'true') {
      btn.addEventListener('dragstart', function (e) {
        e.dataTransfer.setData('application/x-drd-obj', JSON.stringify({
          type: btn.getAttribute('data-insert-type'),
          preset: btn.getAttribute('data-preset') || ''
        }));
      });
    }
  });

  artboardEl.addEventListener('dragover', function (e) {
    e.preventDefault();
    artboardEl.classList.add('is-dragover');
  });

  artboardEl.addEventListener('dragleave', function () {
    artboardEl.classList.remove('is-dragover');
  });

  artboardEl.addEventListener('drop', function (e) {
    e.preventDefault();
    artboardEl.classList.remove('is-dragover');
    var rect = artboardEl.getBoundingClientRect();
    var dropX = (e.clientX - rect.left) / currentZoom;
    var dropY = (e.clientY - rect.top) / currentZoom;

    var payload = e.dataTransfer.getData('application/x-drd-obj');
    if (payload) {
      try {
        var parsed = JSON.parse(payload);
        insertObject(parsed.type, parsed.preset, dropX, dropY);
        return;
      } catch (err) {}
    }

    // Allow dropping an image/video file directly from desktop onto Canvas
    if (e.dataTransfer.files && e.dataTransfer.files[0]) {
      var f = e.dataTransfer.files[0];
      var isVid = /^video\/(mp4|webm)$/i.test(f.type) || /\.(mp4|webm)$/i.test(f.name);
      var isImg = /^image\/(jpeg|png|webp)$/i.test(f.type) || /\.(jpg|jpeg|png|webp)$/i.test(f.name);
      if (isImg || isVid) {
        uploadMediaFile(f, isVid ? 'video' : 'image', function (res) {
          pushHistory();
          var obj = buildNewObject(isVid ? 'video' : 'image', null, dropX, dropY);
          obj.data.src = res.url;
          if (isVid) obj.data.sourceType = 'upload';
          getActiveState().objects.push(obj);
          ensureArtboardCoversObject(getActiveState(), obj);
          selectedId = obj.id;
          renderAll();
          syncHiddenFields();
        });
      }
    }
  });

  // Deselect on empty canvas click
  artboardEl.addEventListener('pointerdown', function (e) {
    if (e.target === artboardEl || e.target === artboardEmpty) {
      selectedId = null;
      editingTextId = null;
      renderAll();
    }
  });

  // Toolbar Actions
  btnUndo.addEventListener('click', undo);
  btnRedo.addEventListener('click', redo);

  btnToggleSnap.addEventListener('click', function () {
    snapEnabled = !snapEnabled;
    btnToggleSnap.classList.toggle('is-active', snapEnabled);
  });

  btnToggleGrid.addEventListener('click', function () {
    gridEnabled = !gridEnabled;
    btnToggleGrid.classList.toggle('is-active', gridEnabled);
    artboardEl.classList.toggle('has-grid', gridEnabled);
  });

  zoomSelect.addEventListener('change', applyZoom);
  window.addEventListener('resize', function () {
    if (zoomSelect.value === 'fit') applyZoom();
  });

  btnExtendHeight.addEventListener('click', function () {
    pushHistory();
    getActiveState().height += 240;
    renderArtboard();
    syncHiddenFields();
  });

  btnCompactHeight.addEventListener('click', function () {
    var state = getActiveState();
    var maxBottom = 680;
    state.objects.forEach(function (o) {
      var b = (o.y || 0) + (o.h || 0) + 48;
      if (b > maxBottom) maxBottom = b;
    });
    pushHistory();
    state.height = Math.ceil(maxBottom / 40) * 40;
    renderArtboard();
    syncHiddenFields();
  });

  // Keyboard Shortcuts
  document.addEventListener('keydown', function (e) {
    var tag = (e.target && e.target.tagName) ? e.target.tagName.toUpperCase() : '';
    var isInput = tag === 'INPUT' || tag === 'TEXTAREA' || tag === 'SELECT' || (e.target && e.target.isContentEditable);

    if ((e.ctrlKey || e.metaKey) && !isInput) {
      if (e.key.toLowerCase() === 'z' && !e.shiftKey) {
        e.preventDefault();
        undo();
        return;
      }
      if (e.key.toLowerCase() === 'y' || (e.key.toLowerCase() === 'z' && e.shiftKey)) {
        e.preventDefault();
        redo();
        return;
      }
      if (e.key.toLowerCase() === 'd' && selectedId) {
        e.preventDefault();
        duplicateObject(selectedId);
        return;
      }
    }

    if (isInput || !selectedId) return;
    var obj = getSelectedObject();
    if (!obj) return;

    if (e.key === 'Delete' || e.key === 'Backspace') {
      e.preventDefault();
      deleteObject(obj.id);
      return;
    }

    if (!obj.locked && ['ArrowUp', 'ArrowDown', 'ArrowLeft', 'ArrowRight'].indexOf(e.key) !== -1) {
      e.preventDefault();
      var step = e.shiftKey ? 10 : 1;
      pushHistory();
      if (e.key === 'ArrowLeft') obj.x = Math.max(0, obj.x - step);
      if (e.key === 'ArrowRight') obj.x = Math.min(CANVAS_WIDTH - obj.w, obj.x + step);
      if (e.key === 'ArrowUp') obj.y = Math.max(0, obj.y - step);
      if (e.key === 'ArrowDown') obj.y = obj.y + step;
      ensureArtboardCoversObject(getActiveState(), obj);
      renderArtboard();
      renderInspector();
      syncHiddenFields();
    }
  });

  // Bilingual Checkbox & Tab Switcher
  function switchLang(lang) {
    activeLang = lang === 'en' ? 'en' : 'th';
    selectedId = null;
    editingTextId = null;

    langTabBtns.forEach(function (b) {
      b.classList.toggle('is-active', b.getAttribute('data-lang-tab') === activeLang);
    });
    metaPanelTh.style.display = activeLang === 'th' ? '' : 'none';
    metaPanelEn.style.display = activeLang === 'en' ? '' : 'none';
    if (htmlEditorWrapTh) htmlEditorWrapTh.style.display = activeLang === 'th' ? '' : 'none';
    if (htmlEditorWrapEn) htmlEditorWrapEn.style.display = activeLang === 'en' ? '' : 'none';
    if (htmlPreviewBox && htmlPreviewBox.style.display !== 'none') {
      htmlPreviewBox.innerHTML = activeLang === 'en' ? (htmlEditorEn ? htmlEditorEn.value : '') : (htmlEditorTh ? htmlEditorTh.value : '');
    }
    activeLangHint.innerHTML = activeLang === 'en'
      ? 'กำลังแก้ไข: <strong style="color:var(--st-orange);">English (EN)</strong>'
      : 'กำลังแก้ไข: <strong style="color:var(--st-emerald);">ภาษาไทย (TH)</strong>';
    stageLangPill.textContent = activeLang.toUpperCase();
    stageLangPill.style.background = activeLang === 'en' ? 'var(--st-orange-soft)' : 'var(--st-emerald-soft)';
    stageLangPill.style.color = activeLang === 'en' ? 'var(--st-orange)' : 'var(--st-emerald)';

    renderAll();
    syncHiddenFields();
  }

  function updateEnglishToggleState() {
    var enabled = enableEnCheckbox.checked;
    enableEnPill.classList.toggle('is-active', enabled);
    langSwitcherBar.classList.toggle('is-visible', enabled);
    inputTitleEn.required = enabled;
    inputDescEn.required = enabled;

    if (!enabled && activeLang === 'en') {
      switchLang('th');
    } else {
      syncHiddenFields();
    }
  }

  enableEnCheckbox.addEventListener('change', updateEnglishToggleState);
  langTabBtns.forEach(function (btn) {
    btn.addEventListener('click', function () {
      switchLang(btn.getAttribute('data-lang-tab'));
    });
  });

  btnCopyThToEn.addEventListener('click', function () {
    if (canvases.en.objects.length > 0 && !window.confirm('Canvas ภาษาอังกฤษมีข้อมูลอยู่แล้ว ต้องการเขียนทับด้วยโครงสร้างจากภาษาไทยหรือไม่?')) {
      return;
    }
    pushHistory('en');
    canvases.en = clone(canvases.th);
    if (!inputTitleEn.value.trim() && inputTitleTh.value.trim()) {
      inputTitleEn.value = inputTitleTh.value.trim();
    }
    if (!inputDescEn.value.trim() && inputDescTh.value.trim()) {
      inputDescEn.value = inputDescTh.value.trim();
    }
    switchLang('en');
  });

  [inputTitleTh, inputDescTh, inputTitleEn, inputDescEn].forEach(function (el) {
    el.addEventListener('input', updateStatusDots);
  });

  if (htmlEditorTh) {
    htmlEditorTh.addEventListener('input', syncHiddenFields);
  }
  if (htmlEditorEn) {
    htmlEditorEn.addEventListener('input', syncHiddenFields);
  }

  if (btnToggleHtmlPreview && htmlPreviewBox) {
    btnToggleHtmlPreview.addEventListener('click', function () {
      var show = htmlPreviewBox.style.display === 'none';
      if (show) {
        htmlPreviewBox.innerHTML = activeLang === 'en' ? (htmlEditorEn ? htmlEditorEn.value : '') : (htmlEditorTh ? htmlEditorTh.value : '');
        htmlPreviewBox.style.display = 'block';
      } else {
        htmlPreviewBox.style.display = 'none';
      }
    });
  }

  if (btnSwitchEditorMode) {
    btnSwitchEditorMode.addEventListener('click', function () {
      if (editorMode === 'html') {
        if (!window.confirm('ต้องการแปลงเนื้อหา HTML นี้เข้าสู่ Canvas Studio (วางตำแหน่งแบบอิสระ) หรือไม่?')) {
          return;
        }
        canvases.th = hydrateCanvasState('', htmlEditorTh ? htmlEditorTh.value : '');
        canvases.en = hydrateCanvasState('', htmlEditorEn ? htmlEditorEn.value : '');
        editorMode = 'canvas';
        applyEditorMode();
        renderAll();
        syncHiddenFields();
      } else {
        if ((canvases.th.objects.length > 0 || canvases.en.objects.length > 0) &&
            !window.confirm('ต้องการสลับเป็นโหมด HTML หรือไม่? (ข้อมูลตำแหน่ง Canvas JSON จะถูกยกเลิกเมื่อบันทึก)')) {
          return;
        }
        syncHiddenFields();
        if (htmlEditorTh) htmlEditorTh.value = htmlThField.value;
        if (htmlEditorEn) htmlEditorEn.value = htmlEnField.value;
        editorMode = 'html';
        applyEditorMode();
        syncHiddenFields();
      }
    });
  }

  if (coverImageInput) {
    coverImageInput.addEventListener('change', function () {
      if (coverImageInput.files && coverImageInput.files[0]) {
        var reader = new FileReader();
        reader.onload = function (ev) {
          coverPreviewImg.src = ev.target.result;
        };
        reader.readAsDataURL(coverImageInput.files[0]);
      }
    });
  }

  // Final Validation & Sync on Form Submit
  if (formEl) {
    formEl.addEventListener('submit', function (e) {
      syncHiddenFields();

      if (!htmlThField.value.trim()) {
        e.preventDefault();
        switchLang('th');
        alert('กรุณาเพิ่มเนื้อหาอย่างน้อย 1 Object บน Canvas ภาษาไทยก่อนบันทึก');
        return;
      }

      if (enableEnCheckbox.checked) {
        if (!inputTitleEn.value.trim() || !inputDescEn.value.trim()) {
          e.preventDefault();
          switchLang('en');
          alert('กรุณากรอก Title และ Description SEO (English) ให้ครบถ้วน');
          return;
        }
        if (!htmlEnField.value.trim()) {
          e.preventDefault();
          switchLang('en');
          alert('กรุณาเพิ่มเนื้อหาอย่างน้อย 1 Object บน Canvas ภาษาอังกฤษ (หรือกด "คัดลอกโครงสร้าง Canvas จากภาษาไทย")');
          return;
        }
      }
    });
  }

  // Boot
  applyEditorMode();
  updateEnglishToggleState();
  renderAll();
  syncHiddenFields();
})();
</script>
@endpush
