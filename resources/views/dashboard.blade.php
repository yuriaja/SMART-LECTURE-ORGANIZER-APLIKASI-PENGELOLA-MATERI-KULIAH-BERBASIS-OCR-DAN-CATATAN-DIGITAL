<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Smart Lecture Organizer</title>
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
    --sidebar-w: 160px;
    --gray-100: #F8FAFC;
    --gray-200: #E2E8F0;
    --gray-400: #94A3B8;
    --gray-600: #475569;
    --gray-800: #1E293B;
    --radius: 12px;
    --shadow: 0 1px 4px rgba(0,0,0,0.07);
  }

  html, body {
    height: 100%;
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
    min-width: var(--sidebar-w);
    background: #fff;
    display: flex;
    flex-direction: column;
    padding: 20px 12px;
    border-right: 1px solid var(--gray-200);
    flex-shrink: 0;
    height: 100vh;
    overflow-y: auto;
  }

  .logo {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 4px 8px 20px;
  }

  .logo-icon {
    width: 32px; height: 32px;
    min-width: 32px;
    background: var(--blue-mid);
    border-radius: 8px;
    display: flex; align-items: center; justify-content: center;
    color: var(--blue);
    font-size: 14px;
  }

  .logo-text {
    font-size: 11.5px;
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
    font-size: 13px;
    font-weight: 500;
    color: var(--gray-600);
    cursor: pointer;
    transition: background 0.15s, color 0.15s;
    text-decoration: none;
    white-space: nowrap;
  }

  .nav-item:hover { background: var(--gray-100); color: var(--gray-800); }
  .nav-item.active { background: var(--blue-mid); color: var(--blue); font-weight: 600; }
  .nav-item i { width: 16px; text-align: center; font-size: 14px; flex-shrink: 0; }

  .sidebar-bottom { display: flex; flex-direction: column; gap: 4px; }

  .nav-item.logout { color: #EF4444; }
  .nav-item.logout:hover { background: #FFF1F2; }

  /* MAIN */
  .main {
    flex: 1;
    display: flex;
    flex-direction: column;
    overflow: hidden;
    min-width: 0;
  }

  /* TOPBAR */
  .topbar {
    background: #fff;
    border-bottom: 1px solid var(--gray-200);
    padding: 12px 20px;
    display: flex;
    align-items: center;
    flex-shrink: 0;
  }

  .search-box {
    flex: 1;
    max-width: 480px;
    position: relative;
  }

  .search-box input {
    width: 100%;
    border: 1px solid var(--gray-200);
    border-radius: 8px;
    padding: 8px 14px 8px 36px;
    font-family: inherit;
    font-size: 13px;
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
    min-width: 0;
  }

  /* CENTER */
  .center {
    flex: 1;
    padding: 20px;
    overflow-y: auto;
    overflow-x: hidden;
    display: flex;
    flex-direction: column;
    gap: 16px;
    min-width: 0;
  }

  /* HEADER */
  .page-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 12px;
  }

  .page-header h1 {
    font-size: 22px;
    font-weight: 800;
    color: var(--gray-800);
    line-height: 1.2;
  }

  .page-header p {
    font-size: 13px;
    color: var(--gray-400);
    margin-top: 3px;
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
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    white-space: nowrap;
    flex-shrink: 0;
    transition: background 0.15s;
    text-decoration: none;
  }

  .btn-add:hover { background: #1d4ed8; }

  /* HERO CARD */
  .hero-card {
    background: var(--blue);
    border-radius: var(--radius);
    padding: 20px 24px;
    color: #fff;
    position: relative;
    overflow: hidden;
    flex-shrink: 0;
  }

  .hero-card::before {
    content: '';
    position: absolute;
    top: -30px; right: -30px;
    width: 160px; height: 160px;
    border-radius: 50%;
    background: rgba(255,255,255,0.07);
    pointer-events: none;
  }

  .hero-card::after {
    content: '';
    position: absolute;
    bottom: -50px; right: 60px;
    width: 120px; height: 120px;
    border-radius: 50%;
    background: rgba(255,255,255,0.05);
    pointer-events: none;
  }

  .hero-badge {
    display: inline-block;
    background: rgba(255,255,255,0.2);
    border-radius: 20px;
    padding: 2px 10px;
    font-size: 11px;
    font-weight: 600;
    margin-bottom: 8px;
    position: relative;
    z-index: 1;
  }

  .hero-card h2 {
    font-size: 20px;
    font-weight: 800;
    margin-bottom: 4px;
    position: relative;
    z-index: 1;
  }

  .hero-card p {
    font-size: 12.5px;
    opacity: 0.85;
    position: relative;
    z-index: 1;
  }

  /* SECTION TITLE */
  .section-title {
    font-size: 14px;
    font-weight: 700;
    color: var(--gray-800);
    margin-bottom: 10px;
  }

  /* COURSE CARDS */
  .cards-row {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 12px;
    min-width: 0;
  }

  .course-card {
    background: #fff;
    border-radius: var(--radius);
    padding: 14px 16px;
    border: 1.5px solid var(--gray-200);
    display: flex;
    flex-direction: column;
    gap: 10px;
    cursor: pointer;
    transition: box-shadow 0.15s, border-color 0.15s;
    min-width: 0;
  }

  .course-card:hover { box-shadow: 0 4px 16px rgba(37,99,235,0.1); border-color: #BFDBFE; }

  .card-top {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 6px;
  }

  .card-icon {
    width: 34px; height: 34px;
    min-width: 34px;
    border-radius: 8px;
    display: flex; align-items: center; justify-content: center;
    font-size: 15px;
  }

  .card-icon.blue { background: var(--blue-mid); color: var(--blue); }
  .card-icon.green { background: var(--green-light); color: #16A34A; }
  .card-icon.red { background: var(--red-light); color: #DC2626; }

  .badge {
    font-size: 10px;
    font-weight: 600;
    padding: 2px 8px;
    border-radius: 20px;
    white-space: nowrap;
  }

  .badge.ongoing-blue { background: var(--blue-mid); color: var(--blue); }
  .badge.ongoing-green { background: var(--green-light); color: #16A34A; }
  .badge.ongoing-red { background: var(--red-light); color: #DC2626; }

  .course-card h3 {
    font-size: 13px;
    font-weight: 700;
    color: var(--gray-800);
    line-height: 1.3;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }

  .course-card .instructor {
    font-size: 11px;
    color: var(--gray-400);
    margin-top: 2px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }

  .card-border-blue { border-bottom: 3px solid var(--blue); }
  .card-border-green { border-bottom: 3px solid #22C55E; }
  .card-border-red { border-bottom: 3px solid #F87171; }

  /* BOTTOM SECTION */
  .bottom-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
    min-width: 0;
  }

  /* CALENDAR */
  .calendar-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 12px;
  }

  .calendar-header .month-label {
    font-size: 14px;
    font-weight: 700;
  }

  .calendar-header .nav-arrows {
    display: flex;
    gap: 4px;
  }

  .arrow-btn {
    background: none;
    border: none;
    cursor: pointer;
    color: var(--gray-400);
    font-size: 13px;
    padding: 4px 6px;
    border-radius: 6px;
    transition: background 0.15s;
  }

  .arrow-btn:hover { background: var(--gray-100); color: var(--gray-800); }

  .days-row {
    display: flex;
    gap: 8px;
  }

  .day-item {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 4px;
    padding: 10px 12px;
    border-radius: 10px;
    cursor: pointer;
    transition: background 0.15s;
  }

  .day-item:hover { background: var(--gray-100); }
  .day-item.active { background: var(--blue); color: #fff; }

  .day-label {
    font-size: 10px;
    font-weight: 600;
    color: var(--gray-400);
    text-transform: uppercase;
    letter-spacing: 0.5px;
  }

  .day-item.active .day-label { color: rgba(255,255,255,0.7); }

  .day-num {
    font-size: 18px;
    font-weight: 800;
    color: var(--gray-800);
  }

  .day-item.active .day-num { color: #fff; }

  /* WEEKLY MEETS */
  .meets-list {
    display: flex;
    flex-direction: column;
    gap: 8px;
  }

  .meet-item {
    display: flex;
    align-items: center;
    gap: 10px;
    background: #fff;
    border: 1px solid var(--gray-200);
    border-radius: 10px;
    padding: 10px 12px;
    cursor: pointer;
    transition: box-shadow 0.15s;
    min-width: 0;
  }

  .meet-item:hover { box-shadow: var(--shadow); }

  .meet-num {
    width: 26px; height: 26px;
    min-width: 26px;
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 11px;
    font-weight: 700;
    flex-shrink: 0;
  }

  .meet-num.c1 { background: #FEF9C3; color: #854D0E; }
  .meet-num.c2 { background: #DCFCE7; color: #166534; }
  .meet-num.c3 { background: #FFE4E6; color: #9F1239; }

  .meet-info { flex: 1; min-width: 0; }
  .meet-info h4 {
    font-size: 12.5px;
    font-weight: 600;
    color: var(--gray-800);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }
  .meet-info p { font-size: 11px; color: var(--gray-400); margin-top: 1px; }

  .meet-item i.fa-chevron-right { color: var(--gray-400); font-size: 11px; flex-shrink: 0; }

  /* RIGHT PANEL */
  .right-panel {
    width: 210px;
    min-width: 210px;
    padding: 20px 14px;
    display: flex;
    flex-direction: column;
    gap: 14px;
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

  .activity-card {
    background: var(--gray-100);
    border-radius: 10px;
    overflow: hidden;
  }

  .activity-row {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 11px 12px;
  }

  .activity-row + .activity-row {
    border-top: 1px solid var(--gray-200);
  }

  .activity-row .act-icon {
    width: 28px; height: 28px;
    min-width: 28px;
    border-radius: 8px;
    display: flex; align-items: center; justify-content: center;
    font-size: 12px;
  }

  .act-icon.blue-i { background: var(--blue-mid); color: var(--blue); }
  .act-icon.green-i { background: var(--green-light); color: #16A34A; }

  .activity-row .act-label {
    flex: 1;
    font-size: 12px;
    font-weight: 500;
    color: var(--gray-600);
    min-width: 0;
  }

  .activity-row .act-val {
    font-size: 14px;
    font-weight: 700;
    color: var(--gray-800);
    flex-shrink: 0;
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
    font-size: 12px;
    font-weight: 700;
    color: var(--blue);
  }

  .tips-card p {
    font-size: 11.5px;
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
    <a class="nav-item active" href="{{ route('dashboard') }}">
      <i class="fa-solid fa-house"></i> Home
    </a>
    <a class="nav-item" href="{{ route('matkul') }}">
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

      <!-- Header -->
      <div class="page-header">
        <div>
          <h1>Hi, Maya Estianti!</h1>
          <p>Ready to Organize your Lecture??</p>
        </div>
        <a href="{{ route('tambahnote') }}" class="btn-add">
          <i class="fa-solid fa-plus"></i> Add New
        </a>
      </div>

      <!-- Hero Card -->
      <div class="hero-card">
        <div class="hero-badge">Ongoing</div>
        <h2>Advance Algorithms</h2>
        <p>Dr. Aisha Rahmah</p>
      </div>

      <!-- Continue -->
      <div>
        <div class="section-title">Continue</div>
        <div class="cards-row">
          <div class="course-card card-border-blue">
            <div class="card-top">
              <div class="card-icon blue"><i class="fa-solid fa-microchip"></i></div>
              <span class="badge ongoing-blue">Ongoing</span>
            </div>
            <div>
              <h3>Intro AI Systems</h3>
              <p class="instructor">Dr. Aisha Rahmah</p>
            </div>
          </div>

          <div class="course-card card-border-green">
            <div class="card-top">
              <div class="card-icon green"><i class="fa-solid fa-desktop"></i></div>
              <span class="badge ongoing-green">Ongoing</span>
            </div>
            <div>
              <h3>System Computer</h3>
              <p class="instructor">Dr. Aisha Rahmah</p>
            </div>
          </div>

          <div class="course-card card-border-red">
            <div class="card-top">
              <div class="card-icon red"><i class="fa-solid fa-calculator"></i></div>
              <span class="badge ongoing-red">Ongoing</span>
            </div>
            <div>
              <h3>Intro AI Systems</h3>
              <p class="instructor">Dr. Aisha Rahmah</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Bottom Row -->
      <div class="bottom-row">

        <!-- Calendar -->
        <div class="calendar-section">
          <div class="calendar-header">
            <span class="month-label">September 2024</span>
            <div class="nav-arrows">
              <button class="arrow-btn"><i class="fa-solid fa-chevron-left"></i></button>
              <button class="arrow-btn"><i class="fa-solid fa-chevron-right"></i></button>
            </div>
          </div>
          <div class="days-row">
            <div class="day-item">
              <div class="day-label">MON</div>
              <div class="day-num">09</div>
            </div>
            <div class="day-item">
              <div class="day-label">TUE</div>
              <div class="day-num">10</div>
            </div>
            <div class="day-item active">
              <div class="day-label">WED</div>
              <div class="day-num">11</div>
            </div>
          </div>
        </div>

        <!-- Weekly Meets -->
        <div>
          <div class="section-title">Weekly Meets</div>
          <div class="meets-list">
            <div class="meet-item">
              <div class="meet-num c1">01</div>
              <div class="meet-info">
                <h4>Pengenalan &amp; Kontrak Kuliah</h4>
                <p>4 Items • 2 hours ago</p>
              </div>
              <i class="fa-solid fa-chevron-right"></i>
            </div>
            <div class="meet-item">
              <div class="meet-num c2">02</div>
              <div class="meet-info">
                <h4>Presentasi Project Akhir</h4>
                <p>1 Items • 5 hours ago</p>
              </div>
              <i class="fa-solid fa-chevron-right"></i>
            </div>
            <div class="meet-item">
              <div class="meet-num c3">03</div>
              <div class="meet-info">
                <h4>Pembahasan Soal UAS</h4>
                <p>3 Items • Yesterday</p>
              </div>
              <i class="fa-solid fa-chevron-right"></i>
            </div>
          </div>
        </div>

      </div>
    </div>

    <!-- RIGHT PANEL -->
    <div class="right-panel">
      <div class="panel-title">Activity Summary</div>

      <div class="activity-card">
        <div class="activity-row">
          <div class="act-icon blue-i"><i class="fa-solid fa-book"></i></div>
          <span class="act-label">Total Matakuliah</span>
          <span class="act-val">4</span>
        </div>
        <div class="activity-row">
          <div class="act-icon green-i"><i class="fa-regular fa-file-lines"></i></div>
          <span class="act-label">File Tersimpan</span>
          <span class="act-val">35</span>
        </div>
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
</div>

</body>
</html>