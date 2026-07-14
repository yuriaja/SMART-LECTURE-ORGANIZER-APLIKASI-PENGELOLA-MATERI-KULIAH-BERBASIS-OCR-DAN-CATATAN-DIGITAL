<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Lecture · Login & Register</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://unpkg.com/@phosphor-icons/web@2.1.1/src/regular/style.css">
    <style>
        body { background: #f1f5f9; }

        .card {
            background: white;
            border-radius: 1rem;
            box-shadow: 0 4px 32px 0 rgba(0,0,0,0.08), 0 1.5px 6px 0 rgba(0,0,0,0.04);
            transition: all 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
            overflow: hidden;
        }
        .card-expanded {
            width: 28rem;
            opacity: 1;
            transform: scaleX(1);
            padding: 2rem;
        }
        .card-login-collapsed {
            width: 1rem;
            opacity: 0.8;
            transform: scaleX(0.95);
            padding: 0.25rem;
            cursor: default;
            height: 28rem;
        }
        .card-register-collapsed {
            width: 1rem;
            opacity: 0.8;
            transform: scaleY(0.6) scaleX(0.95);
            padding: 0.25rem;
            cursor: default;
            height: 35rem;
        }

        input {
            width: 100%;
            border-radius: 0.5rem;
            border: 1px solid #e2e8f0;
            background: white;
            padding: 0.625rem 1rem;
            font-size: 0.875rem;
            outline: none;
            box-shadow: 0 0 0 1px #cbd5e1;
            transition: box-shadow 0.15s;
            margin-top: 0.5rem;
        }
        input:focus { box-shadow: 0 0 0 2px #a5b4fc; }
        input[type="password"], input[type="text"] { padding-right: 2.75rem; }

        label {
            display: block;
            font-size: 0.75rem;
            color: #475569;
        }

        .btn {
            width: 100%;
            border-radius: 9999px;
            padding: 0.75rem;
            font-size: 0.875rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.15s, opacity 0.15s, transform 0.1s;
        }
        .btn:active { transform: scale(0.97); }
        .btn-primary { background: #0f172a; color: white; border: none; }
        .btn-primary:hover { background: #1e293b; }
        .btn-primary:disabled { background: #94a3b8; cursor: not-allowed; }
        .btn-outline { background: white; color: #334155; border: 1px solid #cbd5e1; }
        .btn-outline:hover { background: #f8fafc; }

        #loadingOverlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(255,255,255,0.7);
            backdrop-filter: blur(4px);
            z-index: 50;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            gap: 12px;
        }
        #loadingOverlay.show { display: flex; }

        .spinner {
            width: 40px; height: 40px;
            border: 3px solid #e2e8f0;
            border-top-color: #0f172a;
            border-radius: 50%;
            animation: spin 0.7s linear infinite;
        }
        @keyframes spin { to { transform: rotate(360deg); } }

        .loading-text { font-size: 0.875rem; color: #475569; font-weight: 500; }
    </style>
</head>
<body class="flex min-h-screen items-center justify-center px-8">

<!-- Loading Overlay -->
<div id="loadingOverlay">
    <div class="spinner"></div>
    <p class="loading-text">Masuk ke dashboard...</p>
</div>

<div class="flex items-center justify-center gap-2" id="cardContainer">

    <!-- LOGIN CARD -->
    <div id="loginCard" class="card card-expanded">
        <h1 class="mb-6 text-4xl font-medium text-slate-800">Login</h1>
        <form id="loginForm">
            @csrf
            <div class="space-y-4">
                <label>
                    Email
                    <input type="email" name="email" id="loginEmail" required>
                </label>
                <label style="position:relative;">
                    Password
                    <input type="password" name="password" id="loginPassword" required>
                    <button type="button" id="toggleLoginPw" aria-label="show password"
                        style="position:absolute;right:0.75rem;bottom:0.4rem;background:none;border:none;cursor:pointer;color:#94a3b8;">
                        <i class="ph ph-eye-slash" style="font-size:1.4rem;"></i>
                    </button>
                </label>
            </div>
            <div class="mt-8 flex flex-col gap-2">
                <button type="submit" class="btn btn-primary">Login</button>
                <button type="button" id="switchToRegisterBtn" class="btn btn-outline">Create Account</button>
            </div>
        </form>
    </div>

    <!-- REGISTER CARD -->
    <div id="registerCard" class="card card-register-collapsed">
        <div id="registerContent" style="display:none;">
            <h1 class="mb-6 text-4xl font-medium text-slate-800">Register</h1>
            <form id="registerForm">
                @csrf
                <div class="space-y-4">
                    <label>
                        Username
                        <input type="text" name="name" id="regUsername" required>
                    </label>
                    <label>
                        Email
                        <input type="email" name="email" id="regEmail" required>
                    </label>
                    <label style="position:relative;">
                        Password
                        <input type="password" name="password" id="regPassword" required>
                        <button type="button" id="toggleRegPw" aria-label="show password"
                            style="position:absolute;right:0.75rem;bottom:0.4rem;background:none;border:none;cursor:pointer;color:#94a3b8;">
                            <i class="ph ph-eye-slash" style="font-size:1.4rem;"></i>
                        </button>
                    </label>
                    <label>
                        Repeat Password
                        <input type="password" name="passwordConfirm" id="regPasswordConfirm" required>
                    </label>
                    <p id="passwordMatchMsg" style="font-size:0.75rem;min-height:1.25rem;margin-top:-0.5rem;"></p>
                </div>
                <div class="mt-8 flex flex-col gap-2">
                    <button type="submit" id="registerSubmitBtn" disabled class="btn btn-primary">Register</button>
                    <button type="button" id="switchToLoginBtn" class="btn btn-outline">Back to Login</button>
                </div>
            </form>
        </div>
    </div>

</div>

<script>
    let active = 'login';

    const loginCard       = document.getElementById('loginCard');
    const registerCard    = document.getElementById('registerCard');
    const registerContent = document.getElementById('registerContent');
    const loadingOverlay  = document.getElementById('loadingOverlay');

    const regPassword        = document.getElementById('regPassword');
    const regPasswordConfirm = document.getElementById('regPasswordConfirm');
    const passwordMatchMsg   = document.getElementById('passwordMatchMsg');
    const registerSubmitBtn  = document.getElementById('registerSubmitBtn');

    function setActive(state) {
        active = state;
        if (active === 'login') {
            loginCard.className    = 'card card-expanded';
            registerCard.className = 'card card-register-collapsed';
            registerContent.style.display = 'none';
        } else {
            registerCard.className = 'card card-expanded';
            registerContent.style.display = 'block';
            loginCard.className    = 'card card-login-collapsed';
        }
    }

    document.getElementById('switchToRegisterBtn').addEventListener('click', () => setActive('register'));
    document.getElementById('switchToLoginBtn').addEventListener('click',    () => setActive('login'));

    function validatePasswords() {
        const pw = regPassword.value;
        const cf = regPasswordConfirm.value;
        if (cf.length > 0) {
            if (pw === cf && pw.length > 0) {
                passwordMatchMsg.innerHTML = '<span style="color:#16a34a;">✓ Password cocok</span>';
                registerSubmitBtn.disabled = false;
                registerSubmitBtn.style.background = '#0f172a';
            } else {
                passwordMatchMsg.innerHTML = '<span style="color:#dc2626;">✕ Password tidak cocok</span>';
                registerSubmitBtn.disabled = true;
                registerSubmitBtn.style.background = '#94a3b8';
            }
        } else {
            passwordMatchMsg.innerHTML = '';
            registerSubmitBtn.disabled = true;
            registerSubmitBtn.style.background = '#94a3b8';
        }
    }

    regPassword.addEventListener('input', validatePasswords);
    regPasswordConfirm.addEventListener('input', validatePasswords);

    function togglePw(inputEl, btnEl) {
        const isHidden = inputEl.type === 'password';
        inputEl.type = isHidden ? 'text' : 'password';
        const icon = btnEl.querySelector('i');
        icon.className = isHidden ? 'ph ph-eye' : 'ph ph-eye-slash';
        icon.style.fontSize = '1.4rem';
    }

    document.getElementById('toggleLoginPw').addEventListener('click', function() {
        togglePw(document.getElementById('loginPassword'), this);
    });
    document.getElementById('toggleRegPw').addEventListener('click', function() {
        togglePw(document.getElementById('regPassword'), this);
    });

    // Login → redirect ke route Laravel
    document.getElementById('loginForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        loadingOverlay.classList.add('show');
        await new Promise(r => setTimeout(r, 800));
        // Gunakan route() helper Laravel via data attribute
        window.location.href = "{{ route('dashboard') }}";
    });

    // Register → kembali ke login
    document.getElementById('registerForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        const username = document.getElementById('regUsername').value;
        const pw = regPassword.value;
        const cf = regPasswordConfirm.value;
        if (pw !== cf) { alert('Password tidak cocok'); return; }
        if (pw.length < 3) { alert('Password minimal 3 karakter'); return; }
        alert(`Registrasi berhasil! Selamat datang, ${username}. Silakan login.`);
        setActive('login');
    });

    setActive('login');
</script>
</body>
</html>