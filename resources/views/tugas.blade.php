<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Smart Lecture Organizer – Advance Algorithms</title>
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
  .nav-item.active {
    background: #FEE2E2;
    color: #DC2626;
    font-weight: 700;
    border-left: 3px solid #DC2626;
    padding-left: 9px;
  }
  .nav-item i { width: 16px; text-align: center; font-size: 14px; }

  .sidebar-bottom { display: flex; flex-direction: column; gap: 4px; }

  .nav-item.logout { color: #EF4444; }
  .nav-item.logout:hover { background: #FFF1F2; }

  /* MAIN */
  .main {
    flex: 1;
    display: flex;
    flex-direction: column;
    overflow: hidden;
  }

  /* TOPBAR */
  .topbar {
    background: #fff;
    border-bottom: 1px solid var(--gray-200);
    padding: 12px 24px;
    display: flex;
    align-items: center;
    gap: 16px;
  }

  .breadcrumb {
    font-size: 12.5px;
    color: var(--gray-400);
    position: absolute;
    /* We'll position it inside content instead */
  }

  .search-box {
    flex: 1;
    max-width: 520px;
    position: relative;
  }

  .search-box input {
    width: 100%;
    border: 1px solid var(--gray-200);
    border-radius: 8px;
    padding: 8px 14px 8px 36px;
    font-family: inherit;
    font-size: 13.5px;
    color: var(--gray-800);
    background: var(--gray-100);
    outline: none;
    transition: border 0.15s;
  }

  .search-box input:focus { border-color: var(--blue); background: #fff; }
  .search-box input::placeholder { color: var(--gray-400); }

  .search-box i {
    position: absolute;
    left: 11px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--gray-400);
    font-size: 13px;
  }

  /* CONTENT AREA */
  .content-area {
    flex: 1;
    display: flex;
    overflow: hidden;
  }

  /* CENTER */
  .center {
    flex: 1;
    padding: 20px 24px;
    overflow-y: auto;
    display: flex;
    flex-direction: column;
    gap: 18px;
  }

  /* BREADCRUMB */
  .breadcrumb-row {
    font-size: 12.5px;
    color: var(--gray-400);
  }

  .breadcrumb-row a {
    color: var(--gray-400);
    text-decoration: none;
  }

  .breadcrumb-row a:hover { color: var(--blue); }

  .breadcrumb-row .current {
    color: var(--blue);
    font-weight: 600;
  }

  /* PAGE HEADER */
  .page-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
  }

  .page-header h1 {
    font-size: 26px;
    font-weight: 800;
    color: var(--gray-800);
    line-height: 1.2;
  }

  .instructor-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    margin-top: 6px;
    background: #FEE2E2;
    color: #DC2626;
    font-size: 11.5px;
    font-weight: 600;
    padding: 3px 10px;
    border-radius: 20px;
  }

  .instructor-badge i { font-size: 10px; }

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
  }

  .btn-add:hover { background: #1d4ed8; }

  /* SECTION TITLE */
  .section-title {
    font-size: 14px;
    font-weight: 700;
    color: var(--gray-800);
    margin-bottom: 12px;
  }

  /* MATERIALS LIST */
  .materials-list {
    display: flex;
    flex-direction: column;
    gap: 10px;
  }

  .material-item {
    background: #fff;
    border: 1px solid var(--gray-200);
    border-radius: 12px;
    padding: 12px 16px;
    display: flex;
    align-items: center;
    gap: 14px;
    transition: box-shadow 0.15s, border-color 0.15s;
    cursor: pointer;
  }

  .material-item:hover {
    box-shadow: 0 2px 10px rgba(0,0,0,0.07);
    border-color: #CBD5E1;
  }

  .file-icon {
    width: 36px; height: 36px;
    border-radius: 8px;
    display: flex; align-items: center; justify-content: center;
    font-size: 15px;
    font-weight: 800;
    flex-shrink: 0;
    font-size: 11px;
    letter-spacing: 0.3px;
  }

  .file-icon.pdf { background: #FEF2F2; color: #DC2626; }
  .file-icon.mp3 { background: #EFF6FF; color: #2563EB; }
  .file-icon.img { background: #F0FDF4; color: #16A34A; }
  .file-icon.txt { background: #FFFBEB; color: #D97706; }

  .file-icon i { font-size: 16px; }

  .material-info { flex: 1; }
  .material-info h4 {
    font-size: 13.5px;
    font-weight: 600;
    color: var(--gray-800);
  }

  .material-info p {
    font-size: 11.5px;
    color: var(--gray-400);
    margin-top: 2px;
  }

  .material-actions {
    display: flex;
    align-items: center;
    gap: 6px;
  }

  .action-btn {
    background: none;
    border: none;
    cursor: pointer;
    color: var(--gray-400);
    font-size: 14px;
    padding: 6px;
    border-radius: 6px;
    transition: color 0.15s, background 0.15s;
    display: flex; align-items: center; justify-content: center;
  }

  .action-btn:hover { background: var(--gray-100); color: var(--gray-600); }

  .bookmark-btn.bookmarked-orange { color: #F97316; }
  .bookmark-btn.bookmarked-green { color: #16A34A; }
  .bookmark-btn.bookmarked-red { color: #DC2626; }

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

  .panel-title {
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 1px;
    text-transform: uppercase;
    color: var(--gray-800);
  }

  /* ORGANIZE SUMMARY */
  .summary-list {
    display: flex;
    flex-direction: column;
    gap: 8px;
  }

  .summary-item {
    background: var(--gray-100);
    border-radius: 10px;
    padding: 11px 14px;
    display: flex;
    align-items: center;
    gap: 10px;
  }

  .sum-icon {
    width: 30px; height: 30px;
    border-radius: 7px;
    display: flex; align-items: center; justify-content: center;
    font-size: 12px;
    font-weight: 700;
    flex-shrink: 0;
  }

  .sum-icon.pdf { background: #FEE2E2; color: #DC2626; }
  .sum-icon.mp3 { background: var(--blue-mid); color: var(--blue); }
  .sum-icon.img { background: var(--green-light); color: #16A34A; }
  .sum-icon.txt { background: #FEF9C3; color: #854D0E; }

  .sum-label {
    flex: 1;
    font-size: 13px;
    font-weight: 600;
    color: var(--gray-600);
  }

  .sum-val {
    font-size: 15px;
    font-weight: 800;
    color: var(--gray-800);
  }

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
  .tips-header span {
    font-size: 12.5px;
    font-weight: 700;
    color: var(--blue);
  }

  .tips-card p {
    font-size: 12px;
    color: var(--gray-600);
    line-height: 1.6;
  }

  /* SCROLLBAR */
  ::-webkit-scrollbar { width: 5px; }
  ::-webkit-scrollbar-track { background: transparent; }
  ::-webkit-scrollbar-thumb { background: var(--gray-200); border-radius: 10px; }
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
    <a class="nav-item" href="#">
      <i class="fa-solid fa-house"></i> Home
    </a>
    <a class="nav-item" href="#">
      <i class="fa-regular fa-bookmark"></i> Saved
    </a>
    <a class="nav-item" href="#">
      <i class="fa-regular fa-circle-user"></i> Profile
    </a>
    <a class="nav-item active" href="#">
      <i class="fa-solid fa-layer-group"></i> Advance Algorithms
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

  <!-- TOPBAR -->
  <div class="topbar">
    <div class="search-box">
      <i class="fa-solid fa-magnifying-glass"></i>
      <input type="text" placeholder="Search" />
    </div>
  </div>

  <!-- CONTENT -->
  <div class="content-area">

    <!-- CENTER -->
    <div class="center">

      <!-- Breadcrumb -->
      <div class="breadcrumb-row">
        <a href="#">Home</a> / <span class="current">Advance Algorithms</span>
      </div>

      <!-- Page Header -->
      <div class="page-header">
        <div>
          <h1>Advance Algorithms</h1>
          <div class="instructor-badge">
            <i class="fa-solid fa-circle-user"></i> Dr. Aisha Rahmah
          </div>
        </div>
        <button class="btn-add"><i class="fa-solid fa-plus"></i> Add New</button>
      </div>

      <!-- Recent Materials -->
      <div>
        <div class="section-title">Recent Materials</div>
        <div class="materials-list">

          <!-- PDF -->
          <div class="material-item">
            <div class="file-icon pdf"><i class="fa-solid fa-file-pdf"></i></div>
            <div class="material-info">
              <h4>Neural Networks Basic</h4>
              <p>PDF • 2 hours ago</p>
            </div>
            <div class="material-actions">
              <button class="action-btn"><i class="fa-regular fa-pen-to-square"></i></button>
              <button class="action-btn"><i class="fa-regular fa-trash-can"></i></button>
              <button class="action-btn bookmark-btn bookmarked-orange"><i class="fa-solid fa-bookmark"></i></button>
            </div>
          </div>

          <!-- MP3 -->
          <div class="material-item">
            <div class="file-icon mp3"><i class="fa-solid fa-headphones"></i></div>
            <div class="material-info">
              <h4>Lecture: Global Markets</h4>
              <p>MP3 • 5 hours ago</p>
            </div>
            <div class="material-actions">
              <button class="action-btn"><i class="fa-regular fa-pen-to-square"></i></button>
              <button class="action-btn"><i class="fa-regular fa-trash-can"></i></button>
              <button class="action-btn bookmark-btn"><i class="fa-regular fa-bookmark"></i></button>
            </div>
          </div>

          <!-- IMG -->
          <div class="material-item">
            <div class="file-icon img"><i class="fa-regular fa-image"></i></div>
            <div class="material-info">
              <h4>Whiteboard Scan: Algorithms</h4>
              <p>IMG • Yesterday</p>
            </div>
            <div class="material-actions">
              <button class="action-btn"><i class="fa-regular fa-pen-to-square"></i></button>
              <button class="action-btn"><i class="fa-regular fa-trash-can"></i></button>
              <button class="action-btn bookmark-btn bookmarked-green"><i class="fa-solid fa-bookmark"></i></button>
            </div>
          </div>

          <!-- PDF 2 -->
          <div class="material-item">
            <div class="file-icon pdf"><i class="fa-solid fa-file-pdf"></i></div>
            <div class="material-info">
              <h4>Neural Networks Basic</h4>
              <p>PDF • 2 hours ago</p>
            </div>
            <div class="material-actions">
              <button class="action-btn"><i class="fa-regular fa-pen-to-square"></i></button>
              <button class="action-btn"><i class="fa-regular fa-trash-can"></i></button>
              <button class="action-btn bookmark-btn bookmarked-orange"><i class="fa-solid fa-bookmark"></i></button>
            </div>
          </div>

          <!-- TXT -->
          <div class="material-item">
            <div class="file-icon txt"><i class="fa-regular fa-file-lines"></i></div>
            <div class="material-info">
              <h4>Ethics Case Study #4</h4>
              <p>TXT • 2 days ago</p>
            </div>
            <div class="material-actions">
              <button class="action-btn"><i class="fa-regular fa-pen-to-square"></i></button>
              <button class="action-btn"><i class="fa-regular fa-trash-can"></i></button>
              <button class="action-btn bookmark-btn bookmarked-red"><i class="fa-solid fa-bookmark"></i></button>
            </div>
          </div>

          <!-- MP3 2 -->
          <div class="material-item">
            <div class="file-icon mp3"><i class="fa-solid fa-headphones"></i></div>
            <div class="material-info">
              <h4>Lecture: Global Markets</h4>
              <p>MP3 • 5 hours ago</p>
            </div>
            <div class="material-actions">
              <button class="action-btn"><i class="fa-regular fa-pen-to-square"></i></button>
              <button class="action-btn"><i class="fa-regular fa-trash-can"></i></button>
              <button class="action-btn bookmark-btn"><i class="fa-regular fa-bookmark"></i></button>
            </div>
          </div>

          <!-- TXT 2 -->
          <div class="material-item">
            <div class="file-icon txt"><i class="fa-regular fa-file-lines"></i></div>
            <div class="material-info">
              <h4>Ethics Case Study #4</h4>
              <p>TXT • 2 days ago</p>
            </div>
            <div class="material-actions">
              <button class="action-btn"><i class="fa-regular fa-pen-to-square"></i></button>
              <button class="action-btn"><i class="fa-regular fa-trash-can"></i></button>
              <button class="action-btn bookmark-btn bookmarked-red"><i class="fa-solid fa-bookmark"></i></button>
            </div>
          </div>

        </div>
      </div>
    </div>

    <!-- RIGHT PANEL -->
    <div class="right-panel">
      <div class="panel-title">Organize Summary</div>

      <div class="summary-list">
        <div class="summary-item">
          <div class="sum-icon pdf"><i class="fa-solid fa-file-pdf"></i></div>
          <span class="sum-label">PDF</span>
          <span class="sum-val">4</span>
        </div>
        <div class="summary-item">
          <div class="sum-icon mp3"><i class="fa-solid fa-headphones"></i></div>
          <span class="sum-label">MP3</span>
          <span class="sum-val">4</span>
        </div>
        <div class="summary-item">
          <div class="sum-icon img"><i class="fa-regular fa-image"></i></div>
          <span class="sum-label">IMG</span>
          <span class="sum-val">4</span>
        </div>
        <div class="summary-item">
          <div class="sum-icon txt"><i class="fa-regular fa-file-lines"></i></div>
          <span class="sum-label">TXT</span>
          <span class="sum-val">35</span>
        </div>
      </div>

      <div class="tips-card">
        <div class="tips-header">
          <i class="fa-solid fa-location-dot"></i>
          <span>Tips Hari Ini</span>
        </div>
        <p>Gunakan tag warna untuk membedakan materi kuliah teori dan praktikum agar lebih mudah dicari.</p>
      </div>
    </div>

  </div>
</div>

</body>
</html>