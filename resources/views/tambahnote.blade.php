<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Note Editor</title>
  <link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;500;600;700&family=DM+Sans:wght@400;500&display=swap" rel="stylesheet" />
  <script src="https://unpkg.com/@phosphor-icons/web"></script>
  <!-- Markdown parser -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/marked/9.1.6/marked.min.js"></script>
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    :root {
      --primary: #6366f1;
      --bg: #f8f8fc;
      --white: #ffffff;
      --inactive: #9ca3af;
      --divider: #e5e7eb;
      --destructive: #ef4444;
      --text: #1e1b4b;
      --muted: #6b7280;
      --ring: #a5b4fc;
    }

    body {
      font-family: 'DM Sans', sans-serif;
      background: var(--bg);
      color: var(--text);
      min-height: 100dvh;
      display: flex;
      flex-direction: column;
    }

    /* Header */
    header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      border-bottom: 1px solid rgba(229,231,235,0.4);
      padding: 1rem 2rem;
      background: var(--white);
      flex-shrink: 0;
    }

    .header-left {
      display: flex;
      align-items: center;
      gap: 0.75rem;
    }

    .btn-ghost {
      background: none;
      border: none;
      cursor: pointer;
      padding: 0.4rem;
      border-radius: 0.5rem;
      color: var(--text);
      font-size: 1.2rem;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: background 0.15s;
    }
    .btn-ghost:hover { background: var(--divider); }

    .header-left h1 {
      font-family: 'Sora', sans-serif;
      font-size: 1.05rem;
      font-weight: 600;
    }
    .header-left p {
      font-size: 0.75rem;
      color: var(--muted);
    }

    .header-right {
      display: flex;
      align-items: center;
      gap: 0.75rem;
    }

    .msg-success { font-size: 0.875rem; color: var(--primary); }
    .msg-error   { font-size: 0.875rem; color: var(--destructive); }

    .btn-save {
      background: var(--primary);
      color: white;
      border: none;
      border-radius: 0.6rem;
      padding: 0.5rem 1.25rem;
      font-family: inherit;
      font-size: 0.875rem;
      font-weight: 500;
      cursor: pointer;
      transition: background 0.2s, opacity 0.2s;
    }
    .btn-save:hover { background: #4f46e5; }
    .btn-save:disabled { opacity: 0.5; cursor: not-allowed; }

    /* Body */
    .editor-body {
      flex: 1;
      display: flex;
      flex-direction: column;
      gap: 1.5rem;
      padding: 1.5rem 2rem;
      overflow: hidden;
      min-height: calc(100dvh - 5rem);
    }

    /* Top fields grid */
    .fields-grid {
      display: grid;
      gap: 1rem;
      grid-template-columns: 1fr 240px;
      flex-shrink: 0;
    }

    @media (max-width: 640px) {
      .fields-grid { grid-template-columns: 1fr; }
    }

    .field-group { display: flex; flex-direction: column; gap: 0.4rem; }

    label {
      font-size: 0.8rem;
      font-weight: 500;
      color: var(--muted);
    }

    .input-title {
      border: none;
      background: var(--white);
      box-shadow: 0 0 0 1px rgba(0,0,0,0.08);
      border-radius: 0.6rem;
      padding: 0.75rem 1rem;
      font-family: 'Sora', sans-serif;
      font-size: 1.5rem;
      font-weight: 600;
      color: var(--text);
      outline: none;
      width: 100%;
      transition: box-shadow 0.2s;
    }
    .input-title:focus { box-shadow: 0 0 0 2px var(--primary); }

    .select-subject {
      height: 2.75rem;
      width: 100%;
      border-radius: 1.5rem;
      border: 1.5px solid transparent;
      background: rgba(229,231,235,0.5);
      padding: 0 1rem;
      font-family: inherit;
      font-size: 0.875rem;
      color: var(--text);
      outline: none;
      transition: border-color 0.2s, box-shadow 0.2s;
      cursor: pointer;
    }
    .select-subject:focus {
      border-color: var(--ring);
      box-shadow: 0 0 0 3px rgba(165,180,252,0.3);
    }

    /* Markdown Editor */
    .editor-section {
      display: flex;
      flex-direction: column;
      gap: 0.5rem;
      flex: 1;
      min-height: 0;
    }

    .editor-tabs {
      display: flex;
      gap: 0.25rem;
      background: var(--divider);
      border-radius: 0.6rem;
      padding: 0.25rem;
      width: fit-content;
    }

    .tab-btn {
      padding: 0.3rem 0.85rem;
      border: none;
      border-radius: 0.45rem;
      background: none;
      font-family: inherit;
      font-size: 0.8rem;
      font-weight: 500;
      color: var(--muted);
      cursor: pointer;
      transition: all 0.15s;
    }
    .tab-btn.active {
      background: var(--white);
      color: var(--primary);
      box-shadow: 0 1px 3px rgba(0,0,0,0.08);
    }

    .editor-pane {
      display: none;
      flex: 1;
      min-height: 300px;
    }
    .editor-pane.active { display: flex; flex-direction: column; }

    textarea {
      flex: 1;
      width: 100%;
      min-height: 340px;
      padding: 1rem 1.25rem;
      border-radius: 0.75rem;
      border: 1.5px solid var(--divider);
      background: var(--white);
      font-family: 'Courier New', monospace;
      font-size: 0.9rem;
      color: var(--text);
      resize: vertical;
      outline: none;
      line-height: 1.7;
      transition: border-color 0.2s;
    }
    textarea:focus { border-color: var(--primary); }

    .preview-pane {
      flex: 1;
      min-height: 340px;
      padding: 1.25rem 1.5rem;
      border-radius: 0.75rem;
      border: 1.5px solid var(--divider);
      background: var(--white);
      overflow-y: auto;
      line-height: 1.7;
    }

    /* Markdown preview styles */
    .preview-pane h1, .preview-pane h2, .preview-pane h3 {
      font-family: 'Sora', sans-serif;
      margin: 1rem 0 0.5rem;
    }
    .preview-pane p { margin-bottom: 0.75rem; }
    .preview-pane ul, .preview-pane ol { padding-left: 1.5rem; margin-bottom: 0.75rem; }
    .preview-pane code {
      background: rgba(99,102,241,0.08);
      padding: 0.15rem 0.4rem;
      border-radius: 0.3rem;
      font-size: 0.85em;
    }
    .preview-pane pre {
      background: #1e1b4b;
      color: #c7d2fe;
      padding: 1rem;
      border-radius: 0.6rem;
      overflow-x: auto;
      margin-bottom: 0.75rem;
    }
    .preview-pane pre code { background: none; color: inherit; padding: 0; }
    .preview-pane blockquote {
      border-left: 3px solid var(--primary);
      padding-left: 1rem;
      color: var(--muted);
      margin-bottom: 0.75rem;
    }
    .preview-empty { color: var(--inactive); font-style: italic; font-size: 0.9rem; }
  </style>
</head>
<body>

  <!-- Header -->
  <header>
    <div class="header-left">
      <button class="btn-ghost" onclick="history.back()" title="Back">
        <i class="ph ph-arrow-left"></i>
      </button>
      <div>
        <h1>Note Editor</h1>
        <p>Live markdown · Ctrl+S to save</p>
      </div>
    </div>
    <div class="header-right">
      <span class="msg-success" id="saveMsg" style="display:none">Saved</span>
      <span class="msg-error"   id="errorMsg" style="display:none"></span>
      <button class="btn-save" id="saveBtn" onclick="saveNote()">Save</button>
    </div>
  </header>

  <!-- Body -->
  <div class="editor-body">

    <!-- Fields -->
    <div class="fields-grid">
      <div class="field-group">
        <label for="note-title">Title</label>
        <input id="note-title" class="input-title" type="text" placeholder="Note title" value="Untitled Note" />
      </div>
      <div class="field-group">
        <label for="note-subject">Subject</label>
        <select id="note-subject" class="select-subject">
          <option value="1">Advance Algorithms</option>
          <option value="2">Data Structures</option>
          <option value="3">Software Engineering</option>
        </select>
      </div>
    </div>

    <!-- Markdown Editor -->
    <div class="editor-section">
      <label>Content</label>
      <div class="editor-tabs">
        <button class="tab-btn active" onclick="switchTab('write')">Write</button>
        <button class="tab-btn" onclick="switchTab('preview')">Preview</button>
      </div>

      <div class="editor-pane active" id="pane-write">
        <textarea id="md-input" placeholder="Write in Markdown — headings, **bold**, *italic*, lists, and more format as you type." oninput="updatePreview()"></textarea>
      </div>

      <div class="editor-pane" id="pane-preview">
        <div class="preview-pane" id="md-preview">
          <p class="preview-empty">Nothing to preview yet. Start writing!</p>
        </div>
      </div>
    </div>
  </div>

  <script>
    // Tab switching
    function switchTab(tab) {
      document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
      document.querySelectorAll('.editor-pane').forEach(p => p.classList.remove('active'));

      if (tab === 'write') {
        document.querySelectorAll('.tab-btn')[0].classList.add('active');
        document.getElementById('pane-write').classList.add('active');
      } else {
        document.querySelectorAll('.tab-btn')[1].classList.add('active');
        document.getElementById('pane-preview').classList.add('active');
        updatePreview();
      }
    }

    // Live preview
    function updatePreview() {
      const raw = document.getElementById('md-input').value;
      const preview = document.getElementById('md-preview');
      if (!raw.trim()) {
        preview.innerHTML = '<p class="preview-empty">Nothing to preview yet. Start writing!</p>';
      } else {
        preview.innerHTML = marked.parse(raw);
      }
    }

    // Save
    function saveNote() {
      const title = document.getElementById('note-title').value.trim();
      const subjectId = document.getElementById('note-subject').value;
      const saveBtn = document.getElementById('saveBtn');
      const saveMsg = document.getElementById('saveMsg');
      const errorMsg = document.getElementById('errorMsg');

      if (!subjectId) {
        errorMsg.textContent = 'Please select a subject.';
        errorMsg.style.display = 'inline';
        return;
      }

      saveBtn.disabled = true;
      saveBtn.textContent = 'Saving...';
      errorMsg.style.display = 'none';

      // Simulate save
      setTimeout(() => {
        saveBtn.disabled = false;
        saveBtn.textContent = 'Save';
        saveMsg.style.display = 'inline';
        setTimeout(() => saveMsg.style.display = 'none', 2000);
      }, 800);
    }

    // Ctrl+S shortcut
    document.addEventListener('keydown', (e) => {
      if ((e.metaKey || e.ctrlKey) && e.key === 's') {
        e.preventDefault();
        saveNote();
      }
    });
  </script>
</body>
</html>