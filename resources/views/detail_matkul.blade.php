<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Detail Mata Kuliah – Smart Lecture Organizer</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet"/>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet"/>
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
:root{
  --blue:#2563EB;--blue-light:#EFF6FF;--blue-mid:#DBEAFE;
  --sidebar-w:200px;
  --gray-50:#F8FAFC;--gray-100:#F1F5F9;--gray-200:#E2E8F0;
  --gray-300:#CBD5E1;--gray-400:#94A3B8;--gray-500:#64748B;
  --gray-600:#475569;--gray-800:#1E293B;
  --radius:12px;
}
html,body{height:100%;font-family:'Plus Jakarta Sans',sans-serif;background:var(--gray-100);color:var(--gray-800)}

/* ── SHELL ── */
.app-shell{display:flex;height:100vh;overflow:hidden}

/* ── SIDEBAR ── */
.sidebar{width:var(--sidebar-w);background:#fff;display:flex;flex-direction:column;padding:20px 12px;border-right:1px solid var(--gray-200);flex-shrink:0;overflow-y:auto}
.logo{display:flex;align-items:center;gap:10px;padding:4px 8px 20px}
.logo-icon{width:36px;height:36px;background:var(--blue-mid);border-radius:8px;display:flex;align-items:center;justify-content:center;color:var(--blue);font-size:16px}
.logo-text{font-size:12.5px;font-weight:700;line-height:1.3;color:var(--gray-800)}
.nav{flex:1;display:flex;flex-direction:column;gap:4px}
.nav-item{display:flex;align-items:center;gap:10px;padding:9px 12px;border-radius:8px;font-size:13.5px;font-weight:500;color:var(--gray-600);cursor:pointer;transition:background .15s,color .15s;text-decoration:none;border:none;background:none;width:100%;text-align:left;font-family:inherit}
.nav-item:hover{background:var(--gray-100);color:var(--gray-800)}
.nav-item.active{background:var(--blue-mid);color:var(--blue);font-weight:600}
.nav-item i{width:16px;text-align:center;font-size:14px}
.sidebar-bottom{display:flex;flex-direction:column;gap:4px;margin-top:auto;padding-top:12px}
.nav-item.logout{color:#EF4444}
.nav-item.logout:hover{background:#FFF1F2}

/* ── MAIN ── */
.main{flex:1;display:flex;overflow:hidden;min-width:0}

/* ── CENTER COLUMN ── */
.center{flex:1;display:flex;flex-direction:column;overflow:hidden;min-width:0}

/* HERO */
.matkul-hero{padding:24px 28px 20px;color:#fff;position:relative;overflow:hidden;flex-shrink:0}
.matkul-hero::after{content:'';position:absolute;right:-20px;top:-30px;width:160px;height:160px;border-radius:50%;background:rgba(255,255,255,.08);pointer-events:none}
.hero-breadcrumb{display:flex;align-items:center;gap:6px;font-size:12px;opacity:.8;margin-bottom:12px}
.hero-breadcrumb a{color:inherit;text-decoration:none;opacity:.8}
.hero-breadcrumb a:hover{opacity:1;text-decoration:underline}
.hero-breadcrumb i{font-size:10px}
.hero-top{display:flex;align-items:flex-start;justify-content:space-between;gap:16px;flex-wrap:wrap}
.hero-info{display:flex;align-items:center;gap:14px}
.hero-icon{width:48px;height:48px;background:rgba(255,255,255,.2);border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:22px;flex-shrink:0}
.hero-title{font-size:22px;font-weight:800;margin-bottom:4px}
.hero-sub{font-size:13px;opacity:.8}
.hero-actions{display:flex;gap:8px;flex-shrink:0}
.btn-hero{display:flex;align-items:center;gap:7px;padding:9px 16px;border-radius:8px;font-family:inherit;font-size:13px;font-weight:600;cursor:pointer;border:none;transition:all .15s;white-space:nowrap}
.btn-hero-white{background:rgba(255,255,255,.95);color:var(--gray-800)}
.btn-hero-white:hover{background:#fff}
.btn-hero-outline{background:rgba(255,255,255,.15);color:#fff;border:1.5px solid rgba(255,255,255,.4)}
.btn-hero-outline:hover{background:rgba(255,255,255,.25)}

/* STATS */
.stats-row{display:flex;gap:10px;padding:14px 28px;background:#fff;border-bottom:1px solid var(--gray-200);flex-shrink:0;flex-wrap:wrap}
.stat-pill{display:flex;align-items:center;gap:8px;background:var(--gray-100);border-radius:99px;padding:7px 14px}
.stat-pill i{font-size:13px;color:var(--blue)}
.stat-pill span{font-size:13px;font-weight:600;color:var(--gray-800)}
.stat-pill .lbl{font-size:11.5px;color:var(--gray-400);font-weight:400;margin-left:2px}

/* SCROLLABLE CONTENT */
.content-scroll{flex:1;overflow-y:auto;padding:24px 28px;display:flex;flex-direction:column;gap:14px}
.content-scroll::-webkit-scrollbar{width:5px}
.content-scroll::-webkit-scrollbar-track{background:transparent}
.content-scroll::-webkit-scrollbar-thumb{background:var(--gray-200);border-radius:10px}
.content-bottom-pad{height:24px;flex-shrink:0}

/* PERTEMUAN CARD */
.pertemuan-card{background:#fff;border:1px solid var(--gray-200);border-radius:var(--radius);overflow:hidden;flex-shrink:0}
.pertemuan-header{display:flex;align-items:center;gap:10px;padding:14px 18px;cursor:pointer;user-select:none;transition:background .15s}
.pertemuan-header:hover{background:var(--gray-50)}
.week-badge{width:32px;height:32px;border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:700;flex-shrink:0}
.pertemuan-info{flex:1;min-width:0}
.pertemuan-title{font-size:13.5px;font-weight:700;color:var(--gray-800);white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.pertemuan-date{font-size:11.5px;color:var(--gray-400);margin-top:2px}
.pertemuan-meta{display:flex;align-items:center;gap:8px;flex-shrink:0}
.badge-new{font-size:10.5px;padding:3px 9px;border-radius:99px;background:#DCFCE7;color:#16A34A;font-weight:600;white-space:nowrap}
.badge-count{font-size:11.5px;color:var(--gray-400);white-space:nowrap}
.chevron{font-size:13px;color:var(--gray-400);transition:transform .25s;flex-shrink:0}
.pertemuan-body{border-top:1px solid var(--gray-200)}
.pertemuan-body.collapsed{display:none}

/* FILE ROWS */
.file-row{display:flex;align-items:center;gap:12px;padding:11px 18px;transition:background .12s;cursor:pointer}
.file-row:hover{background:var(--gray-50)}
.file-row+.file-row{border-top:1px solid var(--gray-100)}
.ficon{width:34px;height:34px;border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:14px;flex-shrink:0}
.ficon.pdf{background:#FFF7ED;color:#EA580C}
.ficon.ppt{background:#FFFBEB;color:#D97706}
.ficon.img{background:#F0FDF4;color:#16A34A}
.ficon.doc{background:#EFF6FF;color:#2563EB}
.ficon.ai{background:#F0FDF4;color:#059669}
.finfo{flex:1;min-width:0}
.finfo h4{font-size:13px;font-weight:600;color:var(--gray-800);white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.finfo p{font-size:11.5px;color:var(--gray-400);margin-top:2px}
.ftags{display:flex;gap:5px;margin-top:4px;flex-wrap:wrap}
.ftag{font-size:10.5px;padding:2px 7px;border-radius:99px;font-weight:500}
.ftag-ocr{background:#DCFCE7;color:#16A34A}
.ftag-ai{background:#EDE9FE;color:#6D28D9}
.ftag-new{background:#DBEAFE;color:#1D4ED8}
.faction{display:flex;gap:2px;flex-shrink:0}
.faction-btn{width:30px;height:30px;border:none;background:none;border-radius:6px;cursor:pointer;color:var(--gray-400);font-size:14px;display:flex;align-items:center;justify-content:center;transition:background .12s,color .12s}
.faction-btn:hover{background:var(--gray-100);color:var(--gray-800)}
.faction-btn.bm-active{color:#F59E0B}

/* ADD PERTEMUAN */
.add-pertemuan{display:flex;align-items:center;justify-content:center;gap:8px;padding:14px;border:1.5px dashed var(--gray-300);border-radius:var(--radius);color:var(--gray-400);cursor:pointer;font-size:13.5px;font-weight:500;transition:all .15s;background:#fff;width:100%;flex-shrink:0}
.add-pertemuan:hover{border-color:var(--blue);color:var(--blue);background:var(--blue-light)}

/* RIGHT PANEL */
.right-panel{width:240px;flex-shrink:0;border-left:1px solid var(--gray-200);background:#fff;overflow-y:auto}
.right-panel::-webkit-scrollbar{width:4px}
.right-panel::-webkit-scrollbar-thumb{background:var(--gray-200);border-radius:10px}
.right-panel-inner{padding:24px 16px;display:flex;flex-direction:column;gap:16px}
.rp-section{display:flex;flex-direction:column;gap:8px}
.rp-title{font-size:12.5px;font-weight:700;color:var(--gray-800);margin-bottom:4px}
.quick-item{display:flex;align-items:center;gap:10px;padding:9px 11px;background:var(--gray-100);border-radius:8px;cursor:pointer;transition:background .12s}
.quick-item:hover{background:var(--gray-200)}
.quick-icon{width:28px;height:28px;border-radius:7px;display:flex;align-items:center;justify-content:center;font-size:13px;flex-shrink:0}
.quick-info h5{font-size:12.5px;font-weight:600;color:var(--gray-800)}
.quick-info p{font-size:11px;color:var(--gray-400)}
.progress-bar-wrap{margin-top:4px}
.progress-label{display:flex;justify-content:space-between;font-size:11.5px;color:var(--gray-500);margin-bottom:5px}
.progress-bar{height:6px;background:var(--gray-200);border-radius:99px;overflow:hidden}
.progress-fill{height:100%;border-radius:99px;background:var(--blue)}

/* FORM */
.form-group{display:flex;flex-direction:column;gap:5px;margin-bottom:14px}
.form-label{font-size:12.5px;font-weight:600;color:var(--gray-600)}
.form-input,.form-select,.form-textarea{font-family:inherit;font-size:13.5px;color:var(--gray-800);background:var(--gray-100);border:1.5px solid var(--gray-200);border-radius:8px;padding:9px 12px;outline:none;transition:border-color .15s,background .15s;width:100%}
.form-input:focus,.form-select:focus,.form-textarea:focus{border-color:var(--blue);background:#fff}
.form-textarea{resize:none;line-height:1.5}
.form-row{display:grid;grid-template-columns:1fr 1fr;gap:12px}
.field-hint{font-size:11px;color:var(--gray-400);margin-top:3px}

/* MODAL */
.overlay{position:fixed;inset:0;background:rgba(15,23,42,.5);backdrop-filter:blur(4px);display:flex;align-items:center;justify-content:center;z-index:1000;opacity:0;pointer-events:none;transition:opacity .2s}
.overlay.show{opacity:1;pointer-events:all}
.umodal{background:#fff;border-radius:18px;width:520px;max-width:calc(100vw - 32px);max-height:88vh;display:flex;flex-direction:column;box-shadow:0 24px 64px rgba(0,0,0,.2);transform:translateY(14px) scale(.97);transition:transform .25s,opacity .25s;opacity:0;overflow:hidden}
.overlay.show .umodal{transform:translateY(0) scale(1);opacity:1}
.umodal-steps{display:flex;align-items:center;padding:20px 24px 0;gap:0}
.step-item{display:flex;align-items:center;gap:8px;flex:1;min-width:0}
.step-dot{width:28px;height:28px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:700;flex-shrink:0;transition:all .25s}
.step-dot.done{background:#10B981;color:#fff}
.step-dot.active{background:var(--blue);color:#fff;box-shadow:0 0 0 4px var(--blue-mid)}
.step-dot.pending{background:var(--gray-200);color:var(--gray-500)}
.step-label{font-size:11.5px;font-weight:600;transition:color .25s;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.step-label.active{color:var(--blue)}
.step-label.pending{color:var(--gray-400)}
.step-label.done{color:#10B981}
.step-line{flex:1;height:2px;background:var(--gray-200);margin:0 8px;border-radius:99px;overflow:hidden;min-width:16px}
.step-line-fill{height:100%;background:var(--blue);border-radius:99px;width:0;transition:width .4s ease}
.step-line-fill.filled{width:100%}
.umodal-header{padding:14px 24px 0;display:flex;align-items:flex-start;justify-content:space-between}
.umodal-htitle{font-size:17px;font-weight:800;color:var(--gray-800)}
.umodal-hsub{font-size:12.5px;color:var(--gray-400);margin-top:3px}
.modal-close{background:var(--gray-100);border:none;width:32px;height:32px;border-radius:8px;display:flex;align-items:center;justify-content:center;cursor:pointer;color:var(--gray-600);font-size:13px;transition:background .15s;flex-shrink:0}
.modal-close:hover{background:var(--gray-200)}
.umodal-body{padding:18px 24px;overflow-y:auto;flex:1}
.umodal-body::-webkit-scrollbar{width:4px}
.umodal-body::-webkit-scrollbar-thumb{background:var(--gray-200);border-radius:10px}
.method-grid{display:grid;grid-template-columns:1fr 1fr 1fr;gap:10px}
.method-card{border:2px solid var(--gray-200);border-radius:12px;padding:16px 12px;text-align:center;cursor:pointer;transition:all .18s;position:relative}
.method-card:hover{border-color:var(--blue);background:var(--blue-light)}
.method-card.selected{border-color:var(--blue);background:var(--blue-light)}
.method-card.selected::after{content:'\f058';font-family:'Font Awesome 6 Free';font-weight:900;position:absolute;top:8px;right:10px;font-size:14px;color:var(--blue)}
.method-icon{width:44px;height:44px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:20px;margin:0 auto 10px}
.method-title{font-size:13px;font-weight:700;color:var(--gray-800);margin-bottom:3px}
.method-desc{font-size:11px;color:var(--gray-400);line-height:1.4}
.dropzone{border:2px dashed var(--gray-300);border-radius:12px;padding:28px 20px;text-align:center;cursor:pointer;transition:all .18s;background:var(--gray-50)}
.dropzone:hover,.dropzone.dragover{border-color:var(--blue);background:var(--blue-light)}
.dropzone i{font-size:28px;color:var(--gray-300);margin-bottom:10px;display:block}
.dropzone:hover i,.dropzone.dragover i{color:var(--blue)}
.dropzone h4{font-size:13px;font-weight:700;color:var(--gray-600);margin-bottom:4px}
.dropzone p{font-size:12px;color:var(--gray-400)}
.file-types{display:flex;gap:6px;justify-content:center;margin-top:10px;flex-wrap:wrap}
.ft-badge{font-size:11px;padding:3px 8px;border-radius:6px;background:var(--gray-200);color:var(--gray-600);font-weight:600}
.file-preview{display:flex;align-items:center;gap:12px;padding:12px;background:var(--gray-100);border-radius:10px;margin-top:10px}
.file-preview-icon{width:38px;height:38px;border-radius:8px;background:#FFF7ED;color:#EA580C;display:flex;align-items:center;justify-content:center;font-size:16px;flex-shrink:0}
.file-preview-info{flex:1;min-width:0}
.file-preview-info h5{font-size:13px;font-weight:600;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.file-preview-info p{font-size:11px;color:var(--gray-400);margin-top:2px}
.file-preview-remove{background:none;border:none;cursor:pointer;color:var(--gray-400);font-size:14px;padding:4px;border-radius:6px;transition:all .12s}
.file-preview-remove:hover{background:var(--gray-200);color:#EF4444}
.ocr-upload-box{border:2px dashed var(--gray-300);border-radius:12px;padding:28px 20px;text-align:center;cursor:pointer;transition:all .18s;background:var(--gray-50);position:relative;overflow:hidden}
.ocr-upload-box:hover{border-color:#10B981;background:#F0FDF4}
.ocr-upload-box input[type=file]{position:absolute;inset:0;opacity:0;cursor:pointer;width:100%;height:100%}
.ocr-preview{margin-top:14px;display:none}
.ocr-preview img{width:100%;max-height:140px;object-fit:cover;border-radius:8px;border:1px solid var(--gray-200)}
.ocr-processing{display:flex;align-items:center;gap:10px;padding:14px;background:#F0FDF4;border-radius:10px;margin-top:12px;font-size:13px;color:#16A34A;font-weight:600}
@keyframes spin{to{transform:rotate(360deg)}}
.spin{display:inline-block;animation:spin .8s linear infinite}
.ringkasan-toolbar{display:flex;gap:4px;margin-bottom:6px;flex-wrap:wrap}
.tb-btn{width:30px;height:28px;border:1px solid var(--gray-200);background:#fff;border-radius:6px;cursor:pointer;font-size:12px;color:var(--gray-600);display:flex;align-items:center;justify-content:center;transition:all .12s;font-family:inherit;font-weight:600}
.tb-btn:hover{background:var(--gray-100);border-color:var(--gray-300);color:var(--gray-800)}
.ringkasan-area{min-height:140px;border:1.5px solid var(--gray-200);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13.5px;line-height:1.7;color:var(--gray-800);background:var(--gray-50);outline:none;transition:border-color .15s,background .15s}
.ringkasan-area:focus{border-color:var(--blue);background:#fff}
.char-count{font-size:11px;color:var(--gray-400);text-align:right;margin-top:4px}
.format-btns{display:flex;gap:6px;margin-top:8px;flex-wrap:wrap}
.fmt-btn{font-size:12px;padding:5px 11px;border-radius:99px;border:1.5px solid var(--gray-200);background:#fff;cursor:pointer;color:var(--gray-600);font-family:inherit;font-weight:500;transition:all .12s}
.fmt-btn:hover{border-color:var(--blue);color:var(--blue)}
.fmt-btn.active{background:var(--blue);color:#fff;border-color:var(--blue)}
.umodal-footer{padding:14px 24px;border-top:1px solid var(--gray-200);display:flex;justify-content:space-between;align-items:center;gap:10px;flex-shrink:0}
.btn-back{display:flex;align-items:center;gap:6px;padding:9px 16px;background:var(--gray-100);border:none;border-radius:8px;font-family:inherit;font-size:13.5px;font-weight:600;color:var(--gray-600);cursor:pointer;transition:background .15s}
.btn-back:hover{background:var(--gray-200)}
.btn-next{display:flex;align-items:center;gap:7px;padding:9px 20px;background:var(--blue);border:none;border-radius:8px;font-family:inherit;font-size:13.5px;font-weight:700;color:#fff;cursor:pointer;transition:background .15s,transform .1s}
.btn-next:hover{background:#1d4ed8}
.btn-next:active{transform:scale(.98)}
.btn-next.green{background:#10B981}
.btn-next.green:hover{background:#059669}
.success-state{text-align:center;padding:20px 10px}
.success-state .check-circle{width:64px;height:64px;background:#DCFCE7;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;font-size:28px;color:#16A34A}
.success-state h3{font-size:18px;font-weight:800;margin-bottom:8px}
.success-state p{font-size:13px;color:var(--gray-500);line-height:1.6;max-width:320px;margin:0 auto}
#toast{position:fixed;bottom:28px;left:50%;transform:translateX(-50%) translateY(20px);background:var(--gray-800);color:#fff;font-size:13px;font-weight:500;padding:10px 20px;border-radius:99px;opacity:0;transition:opacity .2s,transform .2s;pointer-events:none;z-index:2000;white-space:nowrap;display:flex;align-items:center;gap:7px}
#toast.show{opacity:1;transform:translateX(-50%) translateY(0)}
@keyframes cardIn{from{opacity:0;transform:translateY(-8px)}to{opacity:1;transform:translateY(0)}}
</style>
</head>
<body>

<div class="app-shell">

<!-- SIDEBAR -->
<aside class="sidebar">
  <div class="logo">
    <div class="logo-icon"><i class="fa-solid fa-book-open-reader"></i></div>
    <div class="logo-text">Smart Lecture<br>Organizer</div>
  </div>
  <nav class="nav">
    <button class="nav-item"><i class="fa-solid fa-house"></i>Home</button>
    <button class="nav-item active"><i class="fa-regular fa-bookmark"></i>Saved</button>
    <button class="nav-item"><i class="fa-regular fa-circle-user"></i>Profile</button>
  </nav>
  <div class="sidebar-bottom">
    <button class="nav-item"><i class="fa-regular fa-circle-question"></i>Help</button>
    <button class="nav-item logout"><i class="fa-solid fa-arrow-right-from-bracket"></i>Logout</button>
  </div>
</aside>

<div class="main">

  <!-- CENTER -->
  <div class="center">

    <div class="matkul-hero" id="matkulHero" style="background:#2563EB">
      <div class="hero-breadcrumb">
        <a href="#"><i class="fa-solid fa-house"></i> Home</a>
        <i class="fa-solid fa-chevron-right"></i>
        <a href="#">Saved</a>
        <i class="fa-solid fa-chevron-right"></i>
        <span id="heroBreadcrumbName">Machine Learning</span>
      </div>
      <div class="hero-top">
        <div class="hero-info">
          <div class="hero-icon" id="heroIcon"><i class="fa-solid fa-brain"></i></div>
          <div>
            <div class="hero-title" id="heroTitle">Machine Learning</div>
            <div class="hero-sub" id="heroSub">16 pertemuan · 8 materi tersimpan · Semester Genap 2025/2026</div>
          </div>
        </div>
        <div class="hero-actions">
          <button class="btn-hero btn-hero-outline" onclick="openUploadModal()"><i class="fa-solid fa-upload"></i> Upload Materi</button>
          <button class="btn-hero btn-hero-white"><i class="fa-solid fa-ellipsis"></i></button>
        </div>
      </div>
    </div>

    <div class="stats-row">
      <div class="stat-pill"><i class="fa-solid fa-folder-open"></i><span>8 <span class="lbl">materi</span></span></div>
      <div class="stat-pill"><i class="fa-solid fa-scan"></i><span>3 <span class="lbl">hasil OCR</span></span></div>
      <div class="stat-pill"><i class="fa-solid fa-file-lines"></i><span>5 <span class="lbl">catatan</span></span></div>
      <div class="stat-pill"><i class="fa-solid fa-bookmark"></i><span>6 <span class="lbl">bookmark</span></span></div>
    </div>

    <div class="content-scroll" id="contentArea">

      <!-- W8 -->
      <div class="pertemuan-card">
        <div class="pertemuan-header" onclick="togglePertemuan(this)">
          <div class="week-badge" style="background:#DBEAFE;color:#2563EB">W8</div>
          <div class="pertemuan-info">
            <div class="pertemuan-title">Use Case &amp; Sequence Diagram</div>
            <div class="pertemuan-date">2 Juni 2026</div>
          </div>
          <div class="pertemuan-meta"><span class="badge-new">Baru</span><span class="badge-count">3 file</span></div>
          <i class="fa-solid fa-chevron-down chevron"></i>
        </div>
        <div class="pertemuan-body">
          <div class="file-row">
            <div class="ficon pdf"><i class="fa-regular fa-file-pdf"></i></div>
            <div class="finfo"><h4>Slide_Pertemuan8_UseCaseDiagram.pdf</h4><p>2,4 MB · PDF · diunggah 2 Jun</p><div class="ftags"><span class="ftag ftag-new">Baru</span></div></div>
            <div class="faction">
              <button class="faction-btn" title="Unduh"><i class="fa-solid fa-download"></i></button>
              <button class="faction-btn bm-active"><i class="fa-solid fa-bookmark"></i></button>
              <button class="faction-btn"><i class="fa-regular fa-note-sticky"></i></button>
            </div>
          </div>
          <div class="file-row">
            <div class="ficon img"><i class="fa-regular fa-image"></i></div>
            <div class="finfo"><h4>Catatan_papantulis_P8.jpg</h4><p>1,1 MB · Gambar · OCR berhasil</p><div class="ftags"><span class="ftag ftag-ocr">OCR</span></div></div>
            <div class="faction">
              <button class="faction-btn"><i class="fa-solid fa-eye"></i></button>
              <button class="faction-btn"><i class="fa-regular fa-bookmark"></i></button>
              <button class="faction-btn"><i class="fa-regular fa-note-sticky"></i></button>
            </div>
          </div>
          <div class="file-row">
            <div class="ficon ai"><i class="fa-solid fa-wand-magic-sparkles"></i></div>
            <div class="finfo"><h4>Ringkasan_Pertemuan8.txt</h4><p>Ringkasan manual · dibuat 2 Jun</p><div class="ftags"><span class="ftag ftag-ai">Ringkasan</span></div></div>
            <div class="faction">
              <button class="faction-btn"><i class="fa-solid fa-pen"></i></button>
              <button class="faction-btn bm-active"><i class="fa-solid fa-bookmark"></i></button>
              <button class="faction-btn"><i class="fa-solid fa-trash"></i></button>
            </div>
          </div>
        </div>
      </div>

      <!-- W7 -->
      <div class="pertemuan-card">
        <div class="pertemuan-header" onclick="togglePertemuan(this)">
          <div class="week-badge" style="background:#EDE9FE;color:#7C3AED">W7</div>
          <div class="pertemuan-info">
            <div class="pertemuan-title">Activity Diagram &amp; DFD</div>
            <div class="pertemuan-date">26 Mei 2026</div>
          </div>
          <div class="pertemuan-meta"><span class="badge-count">2 file</span></div>
          <i class="fa-solid fa-chevron-down chevron"></i>
        </div>
        <div class="pertemuan-body">
          <div class="file-row">
            <div class="ficon ppt"><i class="fa-solid fa-file-powerpoint"></i></div>
            <div class="finfo"><h4>Materi_ActivityDiagram.pptx</h4><p>4,8 MB · PowerPoint</p></div>
            <div class="faction">
              <button class="faction-btn"><i class="fa-solid fa-download"></i></button>
              <button class="faction-btn"><i class="fa-regular fa-bookmark"></i></button>
              <button class="faction-btn"><i class="fa-regular fa-note-sticky"></i></button>
            </div>
          </div>
          <div class="file-row">
            <div class="ficon img"><i class="fa-regular fa-image"></i></div>
            <div class="finfo"><h4>DFD_WhiteboardScan.jpg</h4><p>950 KB · Gambar · OCR berhasil</p><div class="ftags"><span class="ftag ftag-ocr">OCR</span></div></div>
            <div class="faction">
              <button class="faction-btn"><i class="fa-solid fa-eye"></i></button>
              <button class="faction-btn bm-active"><i class="fa-solid fa-bookmark"></i></button>
              <button class="faction-btn"><i class="fa-regular fa-note-sticky"></i></button>
            </div>
          </div>
        </div>
      </div>

      <!-- W6 (collapsed) -->
      <div class="pertemuan-card">
        <div class="pertemuan-header" onclick="togglePertemuan(this)">
          <div class="week-badge" style="background:#FFF7ED;color:#EA580C">W6</div>
          <div class="pertemuan-info">
            <div class="pertemuan-title">Requirements Engineering</div>
            <div class="pertemuan-date">19 Mei 2026</div>
          </div>
          <div class="pertemuan-meta"><span class="badge-count">3 file</span></div>
          <i class="fa-solid fa-chevron-right chevron"></i>
        </div>
        <div class="pertemuan-body collapsed">
          <div class="file-row">
            <div class="ficon doc"><i class="fa-regular fa-file-word"></i></div>
            <div class="finfo"><h4>SKPL_Template.docx</h4><p>1,2 MB · Word</p></div>
            <div class="faction">
              <button class="faction-btn"><i class="fa-solid fa-download"></i></button>
              <button class="faction-btn"><i class="fa-regular fa-bookmark"></i></button>
              <button class="faction-btn"><i class="fa-regular fa-note-sticky"></i></button>
            </div>
          </div>
        </div>
      </div>

      <!-- W5 (collapsed) -->
      <div class="pertemuan-card">
        <div class="pertemuan-header" onclick="togglePertemuan(this)">
          <div class="week-badge" style="background:#DCFCE7;color:#16A34A">W5</div>
          <div class="pertemuan-info">
            <div class="pertemuan-title">Object Oriented Design</div>
            <div class="pertemuan-date">12 Mei 2026</div>
          </div>
          <div class="pertemuan-meta"><span class="badge-count">2 file</span></div>
          <i class="fa-solid fa-chevron-right chevron"></i>
        </div>
        <div class="pertemuan-body collapsed">
          <div class="file-row">
            <div class="ficon pdf"><i class="fa-regular fa-file-pdf"></i></div>
            <div class="finfo"><h4>Slide_OOD_P5.pdf</h4><p>3,1 MB · PDF</p></div>
            <div class="faction">
              <button class="faction-btn"><i class="fa-solid fa-download"></i></button>
              <button class="faction-btn bm-active"><i class="fa-solid fa-bookmark"></i></button>
              <button class="faction-btn"><i class="fa-regular fa-note-sticky"></i></button>
            </div>
          </div>
        </div>
      </div>

      <button class="add-pertemuan" onclick="showAddPertemuanForm()">
        <i class="fa-solid fa-plus"></i> Tambah Pertemuan Baru
      </button>

      <div class="pertemuan-card" id="addPertemuanCard" style="display:none">
        <div style="padding:18px 18px 14px">
          <div style="font-size:14px;font-weight:700;color:var(--gray-800);margin-bottom:14px;display:flex;align-items:center;gap:8px">
            <i class="fa-solid fa-plus" style="color:var(--blue)"></i> Pertemuan Baru
          </div>
          <div class="form-row">
            <div class="form-group" style="margin-bottom:0"><label class="form-label">Minggu ke-</label><input class="form-input" id="newWeekNum" type="number" min="1" max="16" placeholder="Contoh: 9"/></div>
            <div class="form-group" style="margin-bottom:0"><label class="form-label">Tanggal</label><input class="form-input" id="newWeekDate" type="date"/></div>
          </div>
          <div class="form-group" style="margin-top:12px;margin-bottom:0"><label class="form-label">Judul Pertemuan</label><input class="form-input" id="newWeekTitle" type="text" placeholder="Contoh: Design Pattern"/></div>
          <div style="display:flex;gap:8px;margin-top:14px">
            <button onclick="cancelAddPertemuan()" style="flex:1;padding:9px;background:var(--gray-100);border:1.5px solid var(--gray-200);border-radius:8px;font-family:inherit;font-size:13px;font-weight:600;color:var(--gray-600);cursor:pointer">Batal</button>
            <button onclick="saveNewPertemuan()" style="flex:2;padding:9px;background:var(--blue);border:none;border-radius:8px;font-family:inherit;font-size:13px;font-weight:700;color:#fff;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:7px"><i class="fa-solid fa-floppy-disk"></i>Simpan</button>
          </div>
        </div>
      </div>

      <div class="content-bottom-pad"></div>
    </div><!-- /content-scroll -->

  </div><!-- /center -->

  <!-- RIGHT PANEL -->
  <div class="right-panel">
    <div class="right-panel-inner">

      <div class="rp-section">
        <div class="rp-title">Progress Belajar</div>
        <div class="progress-bar-wrap">
          <div class="progress-label"><span>Materi terbaca</span><span style="font-weight:600;color:var(--blue)">6/8</span></div>
          <div class="progress-bar"><div class="progress-fill" style="width:75%"></div></div>
        </div>
        <div class="progress-bar-wrap" style="margin-top:8px">
          <div class="progress-label"><span>Catatan dibuat</span><span style="font-weight:600;color:var(--blue)">5/8</span></div>
          <div class="progress-bar"><div class="progress-fill" style="width:62%"></div></div>
        </div>
      </div>

      <div class="rp-section">
        <div class="rp-title">Aksi Cepat</div>
        <div class="quick-item" onclick="openUploadModal()">
          <div class="quick-icon" style="background:#DBEAFE;color:#2563EB"><i class="fa-solid fa-upload"></i></div>
          <div class="quick-info"><h5>Upload Materi</h5><p>Tambah file baru</p></div>
        </div>
        <div class="quick-item">
          <div class="quick-icon" style="background:#F0FDF4;color:#16A34A"><i class="fa-solid fa-scan"></i></div>
          <div class="quick-info"><h5>Scan OCR</h5><p>Foto catatan</p></div>
        </div>
        <div class="quick-item">
          <div class="quick-icon" style="background:#FAF5FF;color:#7C3AED"><i class="fa-solid fa-wand-magic-sparkles"></i></div>
          <div class="quick-info"><h5>Buat Ringkasan</h5><p>Tulis catatan</p></div>
        </div>
      </div>

      <div class="rp-section">
        <div class="rp-title">Deadline Tugas</div>
        <div style="background:#FFF7ED;border-radius:8px;padding:10px 12px;border-left:3px solid #F59E0B">
          <div style="font-size:12.5px;font-weight:700;color:var(--gray-800)">Tugas Pertemuan 8</div>
          <div style="font-size:11.5px;color:#D97706;margin-top:3px"><i class="fa-regular fa-clock"></i> 3 hari lagi · 12 Jun 2026</div>
        </div>
        <div style="background:#FEF2F2;border-radius:8px;padding:10px 12px;border-left:3px solid #EF4444;margin-top:6px">
          <div style="font-size:12.5px;font-weight:700;color:var(--gray-800)">Quiz Minggu 9</div>
          <div style="font-size:11.5px;color:#EF4444;margin-top:3px"><i class="fa-regular fa-clock"></i> Besok · 10 Jun 2026</div>
        </div>
      </div>

    </div>
  </div>

</div><!-- /main -->
</div><!-- /app-shell -->

<!-- MODAL -->
<div class="overlay" id="uploadOverlay" onclick="handleOverlayClick(event)">
  <div class="umodal" id="uploadModal">
    <div class="umodal-steps" id="stepIndicator">
      <div class="step-item"><div class="step-dot active" id="dot1">1</div><span class="step-label active" id="lbl1">Info Pertemuan</span></div>
      <div class="step-line"><div class="step-line-fill" id="line1"></div></div>
      <div class="step-item"><div class="step-dot pending" id="dot2">2</div><span class="step-label pending" id="lbl2">Metode Upload</span></div>
      <div class="step-line"><div class="step-line-fill" id="line2"></div></div>
      <div class="step-item"><div class="step-dot pending" id="dot3">3</div><span class="step-label pending" id="lbl3">Detail Materi</span></div>
    </div>
    <div class="umodal-header">
      <div>
        <div class="umodal-htitle" id="modalStepTitle">Pilih Pertemuan</div>
        <div class="umodal-hsub" id="modalStepSub">Tentukan materi ini masuk ke pertemuan mana</div>
      </div>
      <button class="modal-close" onclick="closeUploadModal()"><i class="fa-solid fa-xmark"></i></button>
    </div>
    <div class="umodal-body" id="modalBody"></div>
    <div class="umodal-footer">
      <button class="btn-back" id="btnBack" onclick="stepBack()"><i class="fa-solid fa-arrow-left"></i> Kembali</button>
      <button class="btn-next" id="btnNext" onclick="stepNext()">Lanjut <i class="fa-solid fa-arrow-right"></i></button>
    </div>
  </div>
</div>

<div id="toast"><i class="fa-solid fa-circle-check" style="color:#4ADE80"></i><span id="toastMsg"></span></div>

<script>
let currentStep=1,selectedMethod=null,uploadedFile=null,ocrDone=false;
const stepTitles=['Pilih Pertemuan','Pilih Metode Upload','Detail Materi'];
const stepSubs=['Tentukan materi ini masuk ke pertemuan mana','Pilih cara kamu menambahkan materi','Isi detail dan simpan materimu'];

function openUploadModal(){currentStep=1;selectedMethod=null;uploadedFile=null;ocrDone=false;document.getElementById('uploadOverlay').classList.add('show');renderStep()}
function closeUploadModal(){document.getElementById('uploadOverlay').classList.remove('show')}
function handleOverlayClick(e){if(e.target===document.getElementById('uploadOverlay'))closeUploadModal()}

function updateStepUI(){
  for(let i=1;i<=3;i++){
    const dot=document.getElementById('dot'+i),lbl=document.getElementById('lbl'+i);
    if(i<currentStep){dot.className='step-dot done';dot.innerHTML='<i class="fa-solid fa-check" style="font-size:11px"></i>';lbl.className='step-label done'}
    else if(i===currentStep){dot.className='step-dot active';dot.textContent=i;lbl.className='step-label active'}
    else{dot.className='step-dot pending';dot.textContent=i;lbl.className='step-label pending'}
    if(i<3){document.getElementById('line'+i).className='step-line-fill'+(i<currentStep?' filled':'')}
  }
  document.getElementById('modalStepTitle').textContent=stepTitles[currentStep-1];
  document.getElementById('modalStepSub').textContent=stepSubs[currentStep-1];
  document.getElementById('btnBack').style.display=currentStep===1?'none':'flex';
  const bn=document.getElementById('btnNext');
  if(currentStep===3){bn.innerHTML='<i class="fa-solid fa-floppy-disk"></i> Simpan Materi';bn.className='btn-next green'}
  else{bn.innerHTML='Lanjut <i class="fa-solid fa-arrow-right"></i>';bn.className='btn-next'}
}

function renderStep(){updateStepUI();const b=document.getElementById('modalBody');if(currentStep===1)b.innerHTML=renderStep1();else if(currentStep===2)b.innerHTML=renderStep2();else b.innerHTML=renderStep3();if(currentStep===2)restoreMethodSelection();if(currentStep===3)initStep3()}

function renderStep1(){return`<div class="form-group"><label class="form-label">Pilih Pertemuan yang Sudah Ada</label><select class="form-select" id="s1Select"><option value="">— Pilih pertemuan —</option><option value="8">Pertemuan 8 — Use Case &amp; Sequence Diagram</option><option value="7">Pertemuan 7 — Activity Diagram &amp; DFD</option><option value="6">Pertemuan 6 — Requirements Engineering</option></select></div><div style="display:flex;align-items:center;gap:10px;margin:4px 0 14px"><div style="flex:1;height:1px;background:var(--gray-200)"></div><span style="font-size:12px;color:var(--gray-400);font-weight:600">atau buat baru</span><div style="flex:1;height:1px;background:var(--gray-200)"></div></div><div class="form-row"><div class="form-group" style="margin-bottom:0"><label class="form-label">Minggu ke-</label><input class="form-input" id="s1Week" type="number" min="1" max="16" placeholder="9"/></div><div class="form-group" style="margin-bottom:0"><label class="form-label">Tanggal</label><input class="form-input" id="s1Date" type="date"/></div></div><div class="form-group" style="margin-top:12px;margin-bottom:0"><label class="form-label">Judul Pertemuan <span style="color:#EF4444">*</span></label><input class="form-input" id="s1Title" type="text" placeholder="Contoh: Design Pattern"/><div class="field-hint">Kosongkan jika memilih pertemuan yang sudah ada</div></div>`}

function renderStep2(){return`<div class="method-grid"><div class="method-card ${selectedMethod==='manual'?'selected':''}" onclick="selectMethod('manual',this)"><div class="method-icon" style="background:#DBEAFE;color:#2563EB"><i class="fa-solid fa-upload"></i></div><div class="method-title">Upload Manual</div><div class="method-desc">PDF, PPT, DOCX, gambar, atau file lainnya</div></div><div class="method-card ${selectedMethod==='ocr'?'selected':''}" onclick="selectMethod('ocr',this)"><div class="method-icon" style="background:#F0FDF4;color:#16A34A"><i class="fa-solid fa-camera"></i></div><div class="method-title">Scan OCR</div><div class="method-desc">Foto catatan tangan atau papan tulis</div></div><div class="method-card ${selectedMethod==='ringkasan'?'selected':''}" onclick="selectMethod('ringkasan',this)"><div class="method-icon" style="background:#FAF5FF;color:#7C3AED"><i class="fa-solid fa-pen-nib"></i></div><div class="method-title">Tambah Ringkasan</div><div class="method-desc">Tulis catatan atau ringkasan teks sendiri</div></div></div><div style="margin-top:14px;background:var(--gray-100);border-radius:10px;padding:12px 14px" id="methodInfo">${selectedMethod?'':'<p style="font-size:12.5px;color:var(--gray-400);text-align:center">Pilih salah satu metode di atas</p>'}</div>`}

function restoreMethodSelection(){if(!selectedMethod)return;const info=document.getElementById('methodInfo');const m={manual:'<i class="fa-solid fa-circle-info" style="color:var(--blue);margin-right:6px"></i><span style="font-size:12.5px;color:var(--gray-600)">Kamu bisa upload PDF, PPT, DOCX, gambar (JPG/PNG) hingga 50 MB per file.</span>',ocr:'<i class="fa-solid fa-circle-info" style="color:#16A34A;margin-right:6px"></i><span style="font-size:12.5px;color:var(--gray-600)">Upload foto catatan tangan atau papan tulis. Sistem akan mengekstrak teks secara otomatis.</span>',ringkasan:'<i class="fa-solid fa-circle-info" style="color:#7C3AED;margin-right:6px"></i><span style="font-size:12.5px;color:var(--gray-600)">Tulis ringkasan atau catatan langsung di editor. Mendukung formatting sederhana.</span>'};if(info)info.innerHTML=m[selectedMethod]||''}

function selectMethod(method,el){selectedMethod=method;document.querySelectorAll('.method-card').forEach(c=>c.classList.remove('selected'));el.classList.add('selected');restoreMethodSelection()}

function renderStep3(){if(selectedMethod==='manual')return renderStep3Manual();if(selectedMethod==='ocr')return renderStep3OCR();if(selectedMethod==='ringkasan')return renderStep3Ringkasan();return'<p>Pilih metode terlebih dahulu.</p>'}

function renderStep3Manual(){return`<div class="form-group"><label class="form-label">Judul Materi <span style="color:#EF4444">*</span></label><input class="form-input" id="s3Title" type="text" placeholder="Contoh: Slide Pertemuan 9"/></div><div class="form-group"><label class="form-label">File Materi <span style="color:#EF4444">*</span></label><div class="dropzone" id="dropzone" onclick="document.getElementById('fileInput').click()" ondragover="dzDrag(event,true)" ondragleave="dzDrag(event,false)" ondrop="dzDrop(event)"><i class="fa-solid fa-cloud-arrow-up"></i><h4>Klik atau seret file ke sini</h4><p>Maksimal 50 MB per file</p><div class="file-types"><span class="ft-badge">PDF</span><span class="ft-badge">PPT</span><span class="ft-badge">DOCX</span><span class="ft-badge">JPG</span><span class="ft-badge">PNG</span></div></div><input type="file" id="fileInput" style="display:none" accept=".pdf,.ppt,.pptx,.doc,.docx,.jpg,.jpeg,.png" onchange="handleFile(this.files[0])"/><div id="filePreview"></div></div><div class="form-group"><label class="form-label">Deskripsi <span style="color:var(--gray-400);font-weight:400">(opsional)</span></label><textarea class="form-textarea" id="s3Desc" placeholder="Deskripsi singkat isi materi..." style="height:60px"></textarea></div>`}

function renderStep3OCR(){return`<div class="form-group"><label class="form-label">Judul Catatan <span style="color:#EF4444">*</span></label><input class="form-input" id="s3Title" type="text" placeholder="Contoh: Catatan Papan Tulis P9"/></div><div class="form-group"><label class="form-label">Upload Foto <span style="color:#EF4444">*</span></label><div class="ocr-upload-box" id="ocrBox"><input type="file" id="ocrInput" accept="image/*" onchange="handleOCR(this)"/><i class="fa-solid fa-camera" style="font-size:28px;color:var(--gray-400);margin-bottom:8px;display:block"></i><p style="font-size:13px;font-weight:600;color:var(--gray-600)">Klik untuk upload foto</p><p style="font-size:12px;color:var(--gray-400);margin-top:4px">Pastikan foto jelas dan cukup terang</p></div><div class="ocr-preview" id="ocrPreview"><img id="ocrImg" src="" alt="Preview"/></div><div id="ocrStatus"></div></div><div id="ocrResultBox" style="display:none" class="form-group"><label class="form-label">Hasil Ekstrak Teks (bisa diedit)</label><textarea class="form-textarea" id="ocrResultText" style="height:100px;font-size:12.5px;line-height:1.6" placeholder="Hasil OCR akan muncul di sini..."></textarea></div>`}

function renderStep3Ringkasan(){return`<div class="form-group"><label class="form-label">Judul Ringkasan <span style="color:#EF4444">*</span></label><input class="form-input" id="s3Title" type="text" placeholder="Contoh: Ringkasan Pertemuan 9 – Design Pattern"/></div><div class="form-group" style="margin-bottom:4px"><label class="form-label">Isi Ringkasan <span style="color:#EF4444">*</span></label><div class="ringkasan-toolbar"><button class="tb-btn" onclick="fmtText('bold')"><b>B</b></button><button class="tb-btn" onclick="fmtText('italic')"><i>I</i></button><button class="tb-btn" onclick="fmtText('underline')"><u>U</u></button><button class="tb-btn" onclick="insertBullet()">•</button><button class="tb-btn" onclick="insertNumbered()">1.</button><button class="tb-btn" onclick="clearFormat()" style="font-size:11px;color:var(--gray-400)">✕</button></div><div class="ringkasan-area" id="ringkasanArea" contenteditable="true" placeholder="Tulis ringkasan materi di sini..." oninput="updateCharCount(this)"></div><div class="char-count" id="charCount">0 karakter</div></div><div class="format-btns"><button class="fmt-btn active" onclick="setFmt('plain',this)">Plain</button><button class="fmt-btn" onclick="setFmt('poin',this)">Poin-poin</button><button class="fmt-btn" onclick="setFmt('tabel',this)">Template</button></div>`}

function initStep3(){if(selectedMethod==='ringkasan'){const a=document.getElementById('ringkasanArea');if(a)a.focus()}}

function stepNext(){
  if(currentStep===1){const sel=document.getElementById('s1Select')?.value,t=document.getElementById('s1Title')?.value.trim();if(!sel&&!t){showToast('Pilih pertemuan atau isi judul pertemuan baru',false);return}currentStep=2;renderStep()}
  else if(currentStep===2){if(!selectedMethod){showToast('Pilih metode upload terlebih dahulu',false);return}currentStep=3;renderStep()}
  else saveMateri()
}
function stepBack(){if(currentStep>1){currentStep--;renderStep()}}

function saveMateri(){
  const te=document.getElementById('s3Title');
  if(!te||!te.value.trim()){showToast('Judul materi wajib diisi',false);return}
  if(selectedMethod==='ocr'&&!ocrDone){showToast('Upload foto OCR terlebih dahulu',false);return}
  if(selectedMethod==='ringkasan'){const a=document.getElementById('ringkasanArea');if(!a||!a.innerText.trim()){showToast('Isi ringkasan tidak boleh kosong',false);return}}
  document.getElementById('stepIndicator').style.display='none';
  document.querySelector('.umodal-header').style.display='none';
  document.getElementById('btnBack').style.display='none';
  const bn=document.getElementById('btnNext');bn.innerHTML='<i class="fa-solid fa-xmark"></i> Tutup';bn.className='btn-next';bn.onclick=closeUploadModal;
  const ml={manual:'File berhasil diunggah',ocr:'Foto OCR berhasil disimpan',ringkasan:'Ringkasan berhasil disimpan'};
  document.getElementById('modalBody').innerHTML=`<div class="success-state"><div class="check-circle"><i class="fa-solid fa-check"></i></div><h3>Berhasil Disimpan!</h3><p>${ml[selectedMethod]}. Materi kamu sudah tersedia di halaman pertemuan yang dipilih.</p><div style="margin-top:18px;background:var(--gray-100);border-radius:10px;padding:12px 16px;text-align:left"><div style="font-size:12px;color:var(--gray-400);margin-bottom:6px;font-weight:600">DETAIL TERSIMPAN</div><div style="font-size:13px;color:var(--gray-800);font-weight:600">${te.value.trim()}</div><div style="font-size:12px;color:var(--gray-500);margin-top:3px">${selectedMethod==='manual'?'Upload Manual':selectedMethod==='ocr'?'Scan OCR':'Ringkasan Teks'} · ${new Date().toLocaleDateString('id-ID',{day:'numeric',month:'long',year:'numeric'})}</div></div></div>`;
  showToast('Materi berhasil disimpan!');
}

function dzDrag(e,over){e.preventDefault();document.getElementById('dropzone')?.classList.toggle('dragover',over)}
function dzDrop(e){e.preventDefault();dzDrag(e,false);handleFile(e.dataTransfer.files[0])}
function handleFile(f){if(!f)return;uploadedFile=f;const ext=f.name.split('.').pop().toUpperCase(),size=(f.size/1024/1024).toFixed(1)+' MB';document.getElementById('filePreview').innerHTML=`<div class="file-preview"><div class="file-preview-icon"><i class="fa-regular fa-file-${ext==='PDF'?'pdf':ext==='DOCX'||ext==='DOC'?'word':'lines'}"></i></div><div class="file-preview-info"><h5>${f.name}</h5><p>${ext} · ${size}</p></div><button class="file-preview-remove" onclick="removeFile()"><i class="fa-solid fa-xmark"></i></button></div>`}
function removeFile(){uploadedFile=null;document.getElementById('filePreview').innerHTML=''}

function handleOCR(input){const f=input.files[0];if(!f)return;const r=new FileReader();r.onload=e=>{document.getElementById('ocrPreview').style.display='block';document.getElementById('ocrImg').src=e.target.result;document.getElementById('ocrStatus').innerHTML=`<div class="ocr-processing"><i class="fa-solid fa-spinner spin"></i> Memproses OCR... harap tunggu</div>`;setTimeout(()=>{document.getElementById('ocrStatus').innerHTML='';document.getElementById('ocrResultBox').style.display='block';document.getElementById('ocrResultText').value=`Hasil OCR (simulasi):\n\n- Konsep dasar Use Case Diagram\n- Actor: pengguna yang berinteraksi dengan sistem\n- Use Case: fungsi yang disediakan sistem\n- Relasi: include, extend, generalization`;ocrDone=true;showToast('OCR berhasil! Periksa dan edit hasilnya.')},2200)};r.readAsDataURL(f)}

function fmtText(cmd){document.execCommand(cmd,false,null);document.getElementById('ringkasanArea')?.focus()}
function insertBullet(){document.execCommand('insertUnorderedList',false,null)}
function insertNumbered(){document.execCommand('insertOrderedList',false,null)}
function clearFormat(){document.execCommand('removeFormat',false,null)}
function updateCharCount(el){const c=document.getElementById('charCount');if(c)c.textContent=el.innerText.length+' karakter'}
function setFmt(type,btn){document.querySelectorAll('.fmt-btn').forEach(b=>b.classList.remove('active'));btn.classList.add('active');const a=document.getElementById('ringkasanArea');if(!a)return;if(type==='poin'&&!a.innerText.trim())a.innerHTML='<ul><li>Poin pertama</li><li>Poin kedua</li><li>Poin ketiga</li></ul>';else if(type==='tabel'&&!a.innerText.trim())a.innerHTML='<b>Topik:</b> [Isi topik]<br><b>Poin Utama:</b><br>- ...<br><b>Kesimpulan:</b><br>- ...'}

function showToast(msg,ok=true){const t=document.getElementById('toast');t.querySelector('i').style.color=ok?'#4ADE80':'#F87171';document.getElementById('toastMsg').textContent=msg;t.classList.add('show');clearTimeout(t._timer);t._timer=setTimeout(()=>t.classList.remove('show'),2500)}

function togglePertemuan(header){const body=header.nextElementSibling,chev=header.querySelector('.chevron'),open=!body.classList.contains('collapsed');body.classList.toggle('collapsed',open);chev.style.transform=open?'rotate(-90deg)':'rotate(0deg)'}

function showAddPertemuanForm(){document.getElementById('addPertemuanCard').style.display='block';document.getElementById('newWeekTitle').focus()}
function cancelAddPertemuan(){document.getElementById('addPertemuanCard').style.display='none'}
function saveNewPertemuan(){
  const num=document.getElementById('newWeekNum').value.trim(),title=document.getElementById('newWeekTitle').value.trim(),date=document.getElementById('newWeekDate').value;
  if(!num||!title){showToast('Minggu dan judul wajib diisi',false);return}
  const colors=[['#DBEAFE','#2563EB'],['#EDE9FE','#7C3AED'],['#FFF7ED','#EA580C'],['#DCFCE7','#16A34A'],['#FEF9C3','#CA8A04']];
  const [bg,fg]=colors[Math.floor(Math.random()*colors.length)];
  const ds=date?new Date(date).toLocaleDateString('id-ID',{day:'numeric',month:'short',year:'numeric'}):'Tanggal belum diset';
  const card=document.createElement('div');card.className='pertemuan-card';card.style.animation='cardIn .3s ease forwards';
  card.innerHTML=`<div class="pertemuan-header" onclick="togglePertemuan(this)"><div class="week-badge" style="background:${bg};color:${fg}">W${num}</div><div class="pertemuan-info"><div class="pertemuan-title">${title}</div><div class="pertemuan-date">${ds}</div></div><div class="pertemuan-meta"><span class="badge-new">Baru</span><span class="badge-count">0 file</span></div><i class="fa-solid fa-chevron-down chevron"></i></div><div class="pertemuan-body"><div style="padding:18px;text-align:center;color:var(--gray-400);font-size:13px"><i class="fa-regular fa-folder-open" style="font-size:24px;display:block;margin-bottom:8px;opacity:.5"></i>Belum ada materi. <span style="color:var(--blue);cursor:pointer;font-weight:600" onclick="openUploadModal()">Upload sekarang</span></div></div>`;
  document.getElementById('contentArea').insertBefore(card,document.querySelector('.add-pertemuan'));
  cancelAddPertemuan();showToast(`Pertemuan ${num} berhasil ditambahkan!`);
  ['newWeekNum','newWeekTitle','newWeekDate'].forEach(id=>document.getElementById(id).value='');
}

document.addEventListener('keydown',e=>{if(e.key==='Escape')document.querySelectorAll('.overlay.show').forEach(o=>o.classList.remove('show'))});
</script>
</body>
</html>