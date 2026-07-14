<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Smart Lecture Organizer – Saved</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet"/>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet"/>
<style>
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

  :root {
    --blue: #2563EB;
    --blue-light: #EFF6FF;
    --blue-mid: #DBEAFE;
    --green-light: #F0FDF4;
    --green-border: #86EFAC;
    --red-light: #FFF1F2;
    --red-border: #FDA4AF;
    --sidebar-w: 180px;
    --gray-100: #F8FAFC;
    --gray-200: #E2E8F0;
    --gray-300: #CBD5E1;
    --gray-400: #94A3B8;
    --gray-600: #475569;
    --gray-800: #1E293B;
    --radius: 12px;
    --shadow: 0 1px 4px rgba(0,0,0,0.07);
  }

  body {
    font-family: 'Plus Jakarta Sans', sans-serif;
    background: #F1F5F9;
    display: flex;
    height: 100vh;
    overflow: hidden;
    color: var(--gray-800);
  }

  /* SIDEBAR */
  .sidebar {
    width: var(--sidebar-w);
    background: #fff;
    display: flex;
    flex-direction: column;
    padding: 20px 12px;
    border-right: 1px solid var(--gray-200);
    flex-shrink: 0;
  }

  .logo {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 4px 8px 20px;
  }

  .logo-icon {
    width: 36px; height: 36px;
    background: var(--blue-mid);
    border-radius: 8px;
    display: flex; align-items: center; justify-content: center;
    color: var(--blue);
    font-size: 16px;
  }

  .logo-text {
    font-size: 12.5px;
    font-weight: 700;
    line-height: 1.3;
    color: var(--gray-800);
  }

  .nav { flex: 1; display: flex; flex-direction: column; gap: 4px; }

  .nav-item {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 9px 12px;
    border-radius: 8px;
    font-size: 13.5px;
    font-weight: 500;
    color: var(--gray-600);
    cursor: pointer;
    transition: background 0.15s, color 0.15s;
    text-decoration: none;
  }

  .nav-item:hover { background: var(--gray-100); color: var(--gray-800); }
  .nav-item.active { background: var(--blue-mid); color: var(--blue); font-weight: 600; }
  .nav-item i { width: 16px; text-align: center; font-size: 14px; }

  .sidebar-bottom { display: flex; flex-direction: column; gap: 4px; }

  .nav-item.logout { color: #EF4444; }
  .nav-item.logout:hover { background: #FFF1F2; }

  /* MAIN */
  .main {
    flex: 1;
    display: flex;
    overflow: hidden;
  }

  /* CENTER */
  .center {
    flex: 1;
    padding: 28px 28px 24px;
    overflow-y: auto;
    display: flex;
    flex-direction: column;
    gap: 22px;
    background: #F1F5F9;
  }

  /* HEADER */
  .page-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
  }

  .page-header h1 {
    font-size: 22px;
    font-weight: 800;
    color: var(--gray-800);
  }

  .btn-add {
    display: flex;
    align-items: center;
    gap: 7px;
    background: var(--blue);
    color: #fff;
    border: none;
    border-radius: 8px;
    padding: 9px 16px;
    font-family: inherit;
    font-size: 13.5px;
    font-weight: 600;
    cursor: pointer;
    white-space: nowrap;
    transition: background 0.15s;
    text-decoration: none;
  }

  .btn-add:hover { background: #1d4ed8; }

  /* CATEGORY GRID */
  .categories-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 14px;
  }

  .cat-card {
    border-radius: var(--radius);
    padding: 18px 20px;
    color: #fff;
    min-height: 100px;
    display: flex;
    flex-direction: column;
    justify-content: flex-end;
    position: relative;
    cursor: pointer;
    transition: filter 0.15s;
  }

  .cat-card:hover { filter: brightness(0.95); }

  .cat-card .cat-icon {
    position: absolute;
    top: 16px;
    left: 18px;
    font-size: 20px;
    opacity: 0.9;
  }

  .cat-card h3 {
    font-size: 15px;
    font-weight: 700;
    margin-bottom: 3px;
  }

  .cat-card p {
    font-size: 11.5px;
    opacity: 0.8;
  }

  .cat-blue   { background: #2563EB; }
  .cat-yellow { background: #F59E0B; }
  .cat-red    { background: #EF4444; }

  .cat-new {
    border: 2px dashed var(--gray-300);
    background: #fff;
    border-radius: var(--radius);
    min-height: 100px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 6px;
    cursor: pointer;
    color: var(--gray-400);
    transition: background 0.15s, border-color 0.15s, color 0.15s;
  }

  .cat-new:hover { background: var(--gray-100); border-color: var(--blue); color: var(--blue); }
  .cat-new i { font-size: 20px; }
  .cat-new span { font-size: 12.5px; font-weight: 500; }

  /* Dynamic new category cards */
  .cat-card.cat-dynamic {
    animation: cardIn 0.3s ease forwards;
  }

  @keyframes cardIn {
    from { opacity: 0; transform: scale(0.92); }
    to   { opacity: 1; transform: scale(1); }
  }

  /* SECTION TITLE */
  .section-title {
    font-size: 15px;
    font-weight: 700;
    color: var(--gray-800);
    margin-bottom: 12px;
  }

  /* RECENT SAVED LIST */
  .recent-list {
    display: flex;
    flex-direction: column;
    gap: 10px;
  }

  .recent-item {
    background: #fff;
    border: 1px solid var(--gray-200);
    border-radius: 10px;
    padding: 12px 16px;
    display: flex;
    align-items: center;
    gap: 12px;
    cursor: pointer;
    transition: box-shadow 0.15s;
  }

  .recent-item:hover { box-shadow: var(--shadow); }

  /* Animasi saat di-unsave */
  .recent-item.removing {
    animation: fadeOut 0.3s ease forwards;
  }

  @keyframes fadeOut {
    to { opacity: 0; transform: translateX(20px); }
  }

  .file-icon {
    width: 34px; height: 34px;
    border-radius: 8px;
    display: flex; align-items: center; justify-content: center;
    font-size: 15px;
    flex-shrink: 0;
  }

  .file-icon.pdf  { background: #FFF7ED; color: #EA580C; }
  .file-icon.mp3  { background: #EFF6FF; color: #2563EB; }
  .file-icon.img  { background: #F0FDF4; color: #16A34A; }
  .file-icon.txt  { background: #FFF1F2; color: #DC2626; }

  .recent-info { flex: 1; }
  .recent-info h4 { font-size: 13px; font-weight: 600; color: var(--gray-800); }
  .recent-info p  { font-size: 11.5px; color: var(--gray-400); margin-top: 2px; }

  /* Tombol bookmark */
  .bookmark-btn {
    background: none;
    border: none;
    cursor: pointer;
    font-size: 16px;
    padding: 5px 6px;
    border-radius: 6px;
    transition: background 0.15s, transform 0.15s;
    line-height: 1;
    color: var(--gray-300);
  }

  .bookmark-btn:hover { background: var(--gray-100); transform: scale(1.15); }
  .bookmark-btn.saved { color: #F59E0B; }
  .bookmark-btn.saved:hover { background: #FFFBEB; }

  /* RIGHT PANEL */
  .right-panel {
    width: 240px;
    padding: 24px 16px;
    display: flex;
    flex-direction: column;
    gap: 16px;
    overflow-y: auto;
    flex-shrink: 0;
    border-left: 1px solid var(--gray-200);
    background: #fff;
  }

  /* STORAGE */
  .storage-card {
    background: #fff;
    border: 1px solid var(--gray-200);
    border-radius: 10px;
    padding: 14px;
  }

  .storage-header {
    display: flex;
    align-items: center;
    gap: 7px;
    margin-bottom: 10px;
  }

  .storage-header i { color: var(--blue); font-size: 13px; }
  .storage-header span { font-size: 13px; font-weight: 700; color: var(--gray-800); }

  .storage-bar-wrap {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 6px;
  }

  .storage-bar-wrap span { font-size: 11.5px; color: var(--gray-600); }
  .storage-bar-wrap .pct { font-size: 12px; font-weight: 700; color: var(--blue); }

  .storage-bar {
    width: 100%;
    height: 6px;
    background: var(--gray-200);
    border-radius: 99px;
    overflow: hidden;
    margin-bottom: 10px;
  }

  .storage-fill {
    height: 100%;
    background: var(--blue);
    border-radius: 99px;
    width: 48%;
  }

  .btn-upgrade {
    display: block;
    text-align: center;
    font-size: 12px;
    font-weight: 600;
    color: var(--blue);
    background: var(--blue-light);
    border: none;
    border-radius: 7px;
    padding: 7px;
    cursor: pointer;
    font-family: inherit;
    width: 100%;
    transition: background 0.15s;
  }

  .btn-upgrade:hover { background: var(--blue-mid); }

  /* TIPS */
  .tips-card {
    background: var(--blue-light);
    border-radius: 10px;
    padding: 14px;
  }

  .tips-header {
    display: flex;
    align-items: center;
    gap: 7px;
    margin-bottom: 8px;
  }

  .tips-header i { color: var(--blue); font-size: 13px; }
  .tips-header span { font-size: 12.5px; font-weight: 700; color: var(--blue); }

  .tips-card p {
    font-size: 12px;
    color: var(--gray-600);
    line-height: 1.6;
  }

  /* SCROLLBAR */
  ::-webkit-scrollbar { width: 5px; }
  ::-webkit-scrollbar-track { background: transparent; }
  ::-webkit-scrollbar-thumb { background: var(--gray-200); border-radius: 10px; }

  /* ===================== MODAL ===================== */
  .modal-overlay {
    position: fixed;
    inset: 0;
    background: rgba(15, 23, 42, 0.45);
    backdrop-filter: blur(3px);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 1000;
    opacity: 0;
    pointer-events: none;
    transition: opacity 0.2s ease;
  }

  .modal-overlay.show {
    opacity: 1;
    pointer-events: all;
  }

  .modal {
    background: #fff;
    border-radius: 16px;
    width: 420px;
    max-width: calc(100vw - 32px);
    box-shadow: 0 20px 60px rgba(0,0,0,0.18);
    transform: translateY(12px) scale(0.98);
    transition: transform 0.22s ease, opacity 0.22s ease;
    opacity: 0;
  }

  .modal-overlay.show .modal {
    transform: translateY(0) scale(1);
    opacity: 1;
  }

  .modal-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 20px 22px 0;
  }

  .modal-header-left {
    display: flex;
    align-items: center;
    gap: 10px;
  }

  .modal-header-icon {
    width: 36px; height: 36px;
    background: var(--blue-mid);
    border-radius: 9px;
    display: flex; align-items: center; justify-content: center;
    color: var(--blue);
    font-size: 15px;
  }

  .modal-title {
    font-size: 15.5px;
    font-weight: 800;
    color: var(--gray-800);
  }

  .modal-subtitle {
    font-size: 11.5px;
    color: var(--gray-400);
    margin-top: 1px;
  }

  .modal-close {
    background: var(--gray-100);
    border: none;
    width: 30px; height: 30px;
    border-radius: 8px;
    display: flex; align-items: center; justify-content: center;
    cursor: pointer;
    color: var(--gray-600);
    font-size: 13px;
    transition: background 0.15s, color 0.15s;
    flex-shrink: 0;
  }

  .modal-close:hover { background: var(--gray-200); color: var(--gray-800); }

  .modal-body {
    padding: 18px 22px 22px;
    display: flex;
    flex-direction: column;
    gap: 14px;
  }

  .form-group {
    display: flex;
    flex-direction: column;
    gap: 5px;
  }

  .form-label {
    font-size: 12.5px;
    font-weight: 600;
    color: var(--gray-600);
  }

  .form-input, .form-select, .form-textarea {
    font-family: inherit;
    font-size: 13.5px;
    color: var(--gray-800);
    background: var(--gray-100);
    border: 1.5px solid var(--gray-200);
    border-radius: 8px;
    padding: 9px 12px;
    outline: none;
    transition: border-color 0.15s, background 0.15s;
    width: 100%;
  }

  .form-input:focus, .form-select:focus, .form-textarea:focus {
    border-color: var(--blue);
    background: #fff;
  }

  .form-textarea {
    resize: none;
    height: 70px;
    line-height: 1.5;
  }

  /* Color picker */
  .color-options {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
  }

  .color-opt {
    width: 28px; height: 28px;
    border-radius: 50%;
    border: 2.5px solid transparent;
    cursor: pointer;
    transition: transform 0.15s, border-color 0.15s;
    position: relative;
  }

  .color-opt:hover { transform: scale(1.15); }

  .color-opt.selected { border-color: var(--gray-800); }

  .color-opt.selected::after {
    content: '';
    position: absolute;
    inset: 3px;
    border-radius: 50%;
    border: 2px solid rgba(255,255,255,0.7);
  }

  /* Icon picker */
  .icon-options {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
  }

  .icon-opt {
    width: 36px; height: 36px;
    border-radius: 8px;
    background: var(--gray-100);
    border: 1.5px solid var(--gray-200);
    display: flex; align-items: center; justify-content: center;
    font-size: 14px;
    color: var(--gray-600);
    cursor: pointer;
    transition: all 0.15s;
  }

  .icon-opt:hover { background: var(--blue-mid); color: var(--blue); border-color: var(--blue-mid); }

  .icon-opt.selected {
    background: var(--blue);
    color: #fff;
    border-color: var(--blue);
  }

  /* Modal footer */
  .modal-footer {
    display: flex;
    gap: 8px;
    padding: 0 22px 22px;
  }

  .btn-cancel {
    flex: 1;
    padding: 10px;
    background: var(--gray-100);
    border: 1.5px solid var(--gray-200);
    border-radius: 8px;
    font-family: inherit;
    font-size: 13.5px;
    font-weight: 600;
    color: var(--gray-600);
    cursor: pointer;
    transition: background 0.15s;
  }

  .btn-cancel:hover { background: var(--gray-200); }

  .btn-save-modal {
    flex: 2;
    padding: 10px;
    background: var(--blue);
    border: none;
    border-radius: 8px;
    font-family: inherit;
    font-size: 13.5px;
    font-weight: 700;
    color: #fff;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    transition: background 0.15s, transform 0.1s;
  }

  .btn-save-modal:hover { background: #1d4ed8; }
  .btn-save-modal:active { transform: scale(0.98); }

  /* Toast notification */
  #toast {
    position: fixed;
    bottom: 28px;
    left: 50%;
    transform: translateX(-50%) translateY(20px);
    background: var(--gray-800);
    color: #fff;
    font-size: 13px;
    font-weight: 500;
    padding: 10px 20px;
    border-radius: 99px;
    opacity: 0;
    transition: opacity 0.2s, transform 0.2s;
    pointer-events: none;
    z-index: 2000;
    white-space: nowrap;
    display: flex;
    align-items: center;
    gap: 7px;
  }

  #toast.show {
    opacity: 1;
    transform: translateX(-50%) translateY(0);
  }

  #toast .toast-icon { color: #4ADE80; }
</style>
</head>
<body>

<!-- SIDEBAR -->
<aside class="sidebar">
  <div class="logo">
    <div class="logo-icon"><i class="fa-solid fa-book-open-reader"></i></div>
    <div class="logo-text">Smart Lecture<br>Organizer</div>
  </div>

  <nav class="nav">
    <a class="nav-item" href="{{ route('dashboard') }}">
      <i class="fa-solid fa-house"></i> Home
    </a>
    <a class="nav-item active" href="{{ route('matkul') }}">
      <i class="fa-regular fa-bookmark"></i> Saved
    </a>
    <a class="nav-item" href="#">
      <i class="fa-regular fa-circle-user"></i> Profile
    </a>
  </nav>

  <div class="sidebar-bottom">
    <a class="nav-item" href="#">
      <i class="fa-regular fa-circle-question"></i> Help
    </a>
    <a class="nav-item logout" href="#">
      <i class="fa-solid fa-arrow-right-from-bracket"></i> Logout
    </a>
  </div>
</aside>

<!-- MAIN -->
<div class="main">

  <!-- CENTER -->
  <div class="center">

    <!-- Header -->
    <div class="page-header">
      <h1>Categories</h1>
      <button class="btn-add" onclick="openModal()">
        <i class="fa-solid fa-plus"></i> Add New
      </button>
    </div>

    <!-- Categories -->
    <div class="categories-grid" id="categoriesGrid">

      <div class="cat-card cat-blue" onclick="goToDetail('Machine Learning', 'fa-solid fa-brain', '#2563EB')">
        <i class="cat-icon fa-solid fa-brain"></i>
        <h3>Machine Learning</h3>
        <p>Last saved: 2h ago</p>
      </div>

      <div class="cat-card cat-yellow" onclick="goToDetail('Modern History', 'fa-solid fa-book', '#F59E0B')">
        <i class="cat-icon fa-solid fa-book"></i>
        <h3>Modern History</h3>
        <p>Last saved: 3d ago</p>
      </div>

      <div class="cat-card cat-red" onclick="goToDetail('Calculus III', 'fa-solid fa-square-root-variable', '#EF4444')">
        <i class="cat-icon fa-solid fa-square-root-variable"></i>
        <h3>Calculus III</h3>
        <p>Last saved: 1d ago</p>
      </div>

      <div class="cat-new" id="newCatBtn" onclick="openModal()">
        <i class="fa-regular fa-folder-plus"></i>
        <span>New Category</span>
      </div>

    </div>

    <!-- Recent Saved -->
    <div>
      <div class="section-title">Recent Saved</div>
      <div class="recent-list" id="recentList">

        <div class="recent-item" data-id="1">
          <div class="file-icon pdf"><i class="fa-regular fa-file-pdf"></i></div>
          <div class="recent-info">
            <h4>Neural Networks Basic</h4>
            <p>PDF • 2 hours ago</p>
          </div>
          <button class="bookmark-btn saved" title="Hapus dari saved" onclick="toggleSave(this, 'Neural Networks Basic')">
            <i class="fa-solid fa-bookmark"></i>
          </button>
        </div>

        <div class="recent-item" data-id="2">
          <div class="file-icon mp3"><i class="fa-solid fa-microphone"></i></div>
          <div class="recent-info">
            <h4>Lecture: Global Markets</h4>
            <p>MP3 • 5 hours ago</p>
          </div>
          <button class="bookmark-btn saved" title="Hapus dari saved" onclick="toggleSave(this, 'Lecture: Global Markets')">
            <i class="fa-solid fa-bookmark"></i>
          </button>
        </div>

        <div class="recent-item" data-id="3">
          <div class="file-icon img"><i class="fa-regular fa-image"></i></div>
          <div class="recent-info">
            <h4>Whiteboard Scan: Algorithms</h4>
            <p>IMG • Yesterday</p>
          </div>
          <button class="bookmark-btn saved" title="Hapus dari saved" onclick="toggleSave(this, 'Whiteboard Scan: Algorithms')">
            <i class="fa-solid fa-bookmark"></i>
          </button>
        </div>

        <div class="recent-item" data-id="4">
          <div class="file-icon txt"><i class="fa-regular fa-file-lines"></i></div>
          <div class="recent-info">
            <h4>Ethics Case Study #4</h4>
            <p>TXT • 2 days ago</p>
          </div>
          <button class="bookmark-btn saved" title="Hapus dari saved" onclick="toggleSave(this, 'Ethics Case Study #4')">
            <i class="fa-solid fa-bookmark"></i>
          </button>
        </div>

      </div>
    </div>

  </div>

  <!-- RIGHT PANEL -->
  <div class="right-panel">
    <div class="storage-card">
      <div class="storage-header">
        <i class="fa-solid fa-cloud"></i>
        <span>Storage Usage</span>
      </div>
      <div class="storage-bar-wrap">
        <span>Used 2.4 GB of 5 GB</span>
        <span class="pct">48%</span>
      </div>
      <div class="storage-bar">
        <div class="storage-fill"></div>
      </div>
      <button class="btn-upgrade">Upgrade Storage</button>
    </div>

    <div class="tips-card">
      <div class="tips-header">
        <i class="fa-solid fa-lightbulb"></i>
        <span>Tips Hari Ini</span>
      </div>
      <p>Gunakan tag warna untuk membedakan materi kuliah teori dan praktikum agar lebih mudah dicari.</p>
    </div>
  </div>

</div>

<!-- ===================== MODAL TAMBAH MATKUL ===================== -->
<div class="modal-overlay" id="modalOverlay" onclick="handleOverlayClick(event)">
  <div class="modal" id="modal">

    <div class="modal-header">
      <div class="modal-header-left">
        <div class="modal-header-icon">
          <i class="fa-solid fa-folder-plus"></i>
        </div>
        <div>
          <div class="modal-title">Tambah Mata Kuliah</div>
          <div class="modal-subtitle">Buat kategori baru untuk materimu</div>
        </div>
      </div>
      <button class="modal-close" onclick="closeModal()">
        <i class="fa-solid fa-xmark"></i>
      </button>
    </div>

    <div class="modal-body">

      <!-- Nama Matkul -->
      <div class="form-group">
        <label class="form-label">Nama Mata Kuliah <span style="color:#EF4444">*</span></label>
        <input class="form-input" id="inputNama" type="text" placeholder="Contoh: Pemrograman Web" maxlength="50" />
      </div>

      <!-- Kode Matkul -->
      <div class="form-group">
        <label class="form-label">Kode Matkul</label>
        <input class="form-input" id="inputKode" type="text" placeholder="Contoh: CS301" maxlength="10" style="text-transform:uppercase" />
      </div>

      <!-- Deskripsi -->
      <div class="form-group">
        <label class="form-label">Deskripsi <span style="color:var(--gray-400); font-weight:400">(opsional)</span></label>
        <textarea class="form-textarea" id="inputDesc" placeholder="Tulis deskripsi singkat mata kuliah ini..."></textarea>
      </div>

      <!-- Pilih Warna -->
      <div class="form-group">
        <label class="form-label">Warna Kategori</label>
        <div class="color-options" id="colorOptions">
          <div class="color-opt selected" style="background:#2563EB" data-color="#2563EB" onclick="selectColor(this)"></div>
          <div class="color-opt" style="background:#F59E0B" data-color="#F59E0B" onclick="selectColor(this)"></div>
          <div class="color-opt" style="background:#EF4444" data-color="#EF4444" onclick="selectColor(this)"></div>
          <div class="color-opt" style="background:#10B981" data-color="#10B981" onclick="selectColor(this)"></div>
          <div class="color-opt" style="background:#8B5CF6" data-color="#8B5CF6" onclick="selectColor(this)"></div>
          <div class="color-opt" style="background:#EC4899" data-color="#EC4899" onclick="selectColor(this)"></div>
          <div class="color-opt" style="background:#0EA5E9" data-color="#0EA5E9" onclick="selectColor(this)"></div>
          <div class="color-opt" style="background:#64748B" data-color="#64748B" onclick="selectColor(this)"></div>
        </div>
      </div>

      <!-- Pilih Ikon -->
      <div class="form-group">
        <label class="form-label">Ikon</label>
        <div class="icon-options" id="iconOptions">
          <div class="icon-opt selected" data-icon="fa-solid fa-brain" onclick="selectIcon(this)"><i class="fa-solid fa-brain"></i></div>
          <div class="icon-opt" data-icon="fa-solid fa-book" onclick="selectIcon(this)"><i class="fa-solid fa-book"></i></div>
          <div class="icon-opt" data-icon="fa-solid fa-square-root-variable" onclick="selectIcon(this)"><i class="fa-solid fa-square-root-variable"></i></div>
          <div class="icon-opt" data-icon="fa-solid fa-flask" onclick="selectIcon(this)"><i class="fa-solid fa-flask"></i></div>
          <div class="icon-opt" data-icon="fa-solid fa-microchip" onclick="selectIcon(this)"><i class="fa-solid fa-microchip"></i></div>
          <div class="icon-opt" data-icon="fa-solid fa-globe" onclick="selectIcon(this)"><i class="fa-solid fa-globe"></i></div>
          <div class="icon-opt" data-icon="fa-solid fa-pen-nib" onclick="selectIcon(this)"><i class="fa-solid fa-pen-nib"></i></div>
          <div class="icon-opt" data-icon="fa-solid fa-chart-line" onclick="selectIcon(this)"><i class="fa-solid fa-chart-line"></i></div>
          <div class="icon-opt" data-icon="fa-solid fa-laptop-code" onclick="selectIcon(this)"><i class="fa-solid fa-laptop-code"></i></div>
          <div class="icon-opt" data-icon="fa-solid fa-database" onclick="selectIcon(this)"><i class="fa-solid fa-database"></i></div>
        </div>
      </div>

    </div>

    <div class="modal-footer">
      <button class="btn-cancel" onclick="closeModal()">Batal</button>
      <button class="btn-save-modal" onclick="saveMatkul()">
        <i class="fa-solid fa-floppy-disk"></i> Simpan Matkul
      </button>
    </div>

  </div>
</div>

<!-- TOAST -->
<div id="toast">
  <i class="fa-solid fa-circle-check toast-icon"></i>
  <span id="toastMsg"></span>
</div>

<script>
  // ── State modal ──────────────────────────────────────────
  let selectedColor = '#2563EB';
  let selectedIcon  = 'fa-solid fa-brain';

  function openModal() {
    document.getElementById('modalOverlay').classList.add('show');
    setTimeout(() => document.getElementById('inputNama').focus(), 150);
  }

  function closeModal() {
    document.getElementById('modalOverlay').classList.remove('show');
  }

  function handleOverlayClick(e) {
    if (e.target === document.getElementById('modalOverlay')) closeModal();
  }

  function selectColor(el) {
    document.querySelectorAll('.color-opt').forEach(c => c.classList.remove('selected'));
    el.classList.add('selected');
    selectedColor = el.dataset.color;
  }

  function selectIcon(el) {
    document.querySelectorAll('.icon-opt').forEach(i => i.classList.remove('selected'));
    el.classList.add('selected');
    selectedIcon = el.dataset.icon;
  }

  // ── Redirect ke detail matkul ────────────────────────────
  function goToDetail(nama, icon, color) {
    const params = new URLSearchParams({ nama, icon, color });
    window.location.href = '{{ route("detail_matkul") }}?' + params.toString();
  }

  // ── Simpan matkul baru ke grid ───────────────────────────
  function saveMatkul() {
    const nama = document.getElementById('inputNama').value.trim();
    const kode = document.getElementById('inputKode').value.trim().toUpperCase();

    if (!nama) {
      const inp = document.getElementById('inputNama');
      inp.style.borderColor = '#EF4444';
      inp.focus();
      setTimeout(() => inp.style.borderColor = '', 1500);
      return;
    }

    const grid  = document.getElementById('categoriesGrid');
    const newBtn = document.getElementById('newCatBtn');

    const card = document.createElement('div');
    card.className = 'cat-card cat-dynamic';
    card.style.background = selectedColor;
    card.style.cursor = 'pointer';
    card.onclick = () => goToDetail(nama, selectedIcon, selectedColor);
    card.innerHTML = `
      <i class="cat-icon ${selectedIcon}"></i>
      <h3>${nama}${kode ? ' <span style="font-size:11px;opacity:0.7;font-weight:500">(${kode})</span>' : ''}</h3>
      <p>Baru saja ditambahkan</p>
    `;

    grid.insertBefore(card, newBtn);

    // Reset form
    document.getElementById('inputNama').value = '';
    document.getElementById('inputKode').value = '';
    document.getElementById('inputDesc').value = '';

    closeModal();
    showToast(`"${nama}" berhasil ditambahkan!`, true);
  }

  // ── Toggle bookmark (save / unsave) ─────────────────────
  function toggleSave(btn, title) {
    const isSaved = btn.classList.contains('saved');
    const item    = btn.closest('.recent-item');

    if (isSaved) {
      btn.classList.remove('saved');
      btn.title = 'Simpan';
      btn.innerHTML = '<i class="fa-regular fa-bookmark"></i>';

      item.classList.add('removing');
      item.addEventListener('animationend', () => item.remove(), { once: true });

      showToast(`"${title}" dihapus dari saved`, false);
    } else {
      btn.classList.add('saved');
      btn.title = 'Hapus dari saved';
      btn.innerHTML = '<i class="fa-solid fa-bookmark"></i>';

      showToast(`"${title}" berhasil disimpan`, true);
    }
  }

  // ── Toast ────────────────────────────────────────────────
  function showToast(msg, success = true) {
    const toast   = document.getElementById('toast');
    const icon    = toast.querySelector('.toast-icon');
    const msgSpan = document.getElementById('toastMsg');

    icon.style.color  = success ? '#4ADE80' : '#F87171';
    icon.className    = success
      ? 'fa-solid fa-circle-check toast-icon'
      : 'fa-solid fa-circle-xmark toast-icon';
    msgSpan.textContent = msg;

    toast.classList.add('show');
    clearTimeout(toast._timer);
    toast._timer = setTimeout(() => toast.classList.remove('show'), 2400);
  }

  // ── Keyboard shortcuts ───────────────────────────────────
  document.addEventListener('keydown', e => {
    if (e.key === 'Escape') closeModal();
    if (e.key === 'Enter' && document.getElementById('modalOverlay').classList.contains('show')) {
      saveMatkul();
    }
  });

  document.getElementById('inputKode').addEventListener('input', function () {
    this.value = this.value.toUpperCase();
  });
</script>

</body>
</html>