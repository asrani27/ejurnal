<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=DM+Sans:wght@400;500;600&display=swap"
        rel="stylesheet" />
    <style>
        * {
            font-family: 'DM Sans', sans-serif;
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        .hero-font {
            font-family: 'Playfair Display', serif;
        }

        body {
            min-height: 100vh;
            background: #eef1f8;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 1rem;
        }

        .card {
            display: flex;
            width: 860px;
            max-width: 100%;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.13);
        }

        .left-panel {
            flex: 0 0 42%;
            position: relative;
            overflow: hidden;
            color: white;
            padding: 2.5rem 2rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .left-bg {
            position: absolute;
            inset: 0;
            background-image: url('https://images.unsplash.com/photo-1507842217343-583bb7270b66?w=600&q=80');
            background-size: cover;
            background-position: center;
            filter: brightness(0.38) saturate(1.2);
        }

        .left-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(160deg, rgba(15, 40, 110, 0.72) 0%, rgba(10, 28, 80, 0.55) 100%);
        }

        .left-content {
            position: relative;
            z-index: 1;
        }

        .right-panel {
            flex: 1;
            background: #fff;
            padding: 2.25rem 2.25rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"] {
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        input[type="text"]:focus,
        input[type="email"]:focus,
        input[type="password"]:focus {
            border-color: #1a3a8f !important;
            box-shadow: 0 0 0 3px rgba(26, 58, 143, 0.1);
        }

        .btn-login {
            background: #1a3a8f;
            transition: background 0.2s, transform 0.1s;
            border: none;
            cursor: pointer;
        }

        .btn-login:hover {
            background: #15307a;
        }

        .btn-login:active {
            transform: scale(0.99);
        }

        .role-btn {
            border: 1.5px solid #e5e8f0;
            border-radius: 10px;
            background: #f7f9fd;
            cursor: pointer;
            transition: border-color 0.2s, background 0.2s;
            padding: 14px 8px 10px;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 7px;
            font-size: 0.82rem;
            font-weight: 500;
            color: #555;
        }

        .role-btn:hover {
            border-color: #1a3a8f;
            background: #eef2fb;
        }

        .role-btn.active {
            border-color: #1a3a8f;
            background: #eef2fb;
            color: #1a3a8f;
        }

        .role-btn svg {
            color: #666;
        }

        .role-btn.active svg {
            color: #1a3a8f;
        }
    </style>
</head>

<body>

    <div class="card">

        <!-- LEFT -->
        <div class="left-panel">
            <div class="left-bg"></div>
            <div class="left-overlay"></div>

            <div class="left-content">
                <div style="display:flex;align-items:center;gap:9px;margin-bottom:2.75rem;">
                    <div
                        style="background:rgba(255,255,255,0.18);border-radius:7px;width:33px;height:33px;display:flex;align-items:center;justify-content:center;">
                        <svg width="18" height="18" fill="none" stroke="white" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20" />
                            <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z" />
                        </svg>
                    </div>
                    <span
                        style="font-weight:600;font-size:13px;letter-spacing:0.1em;text-transform:uppercase;">E-Journal</span>
                </div>

                <h1 class="hero-font" style="font-size:1.9rem;line-height:1.2;font-weight:700;margin-bottom:1.1rem;">
                    Gerbang Menuju Riset Berkualitas.
                </h1>
                <p style="font-size:0.83rem;line-height:1.75;opacity:0.75;max-width:280px;">
                    Bergabunglah dengan komunitas intelektual kami untuk mengakses ribuan jurnal ilmiah yang telah
                    dikurasi oleh para ahli di bidangnya.
                </p>
            </div>

            <div class="left-content" style="display:flex;align-items:center;gap:8px;">
                <svg width="16" height="16" fill="none" stroke="rgba(255,255,255,0.7)" stroke-width="1.8"
                    viewBox="0 0 24 24">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                </svg>
                <span
                    style="font-size:10px;letter-spacing:0.16em;text-transform:uppercase;opacity:0.7;font-weight:600;">Telah
                    Terakreditasi SINTA</span>
            </div>
        </div>

        <!-- RIGHT -->
        <div class="right-panel">
            <h2 style="font-size:1.6rem;font-weight:700;color:#111;margin-bottom:5px;">Daftar Akun Baru</h2>
            <p style="font-size:0.83rem;color:#888;margin-bottom:1.6rem;">Lengkapi data di bawah ini untuk memulai
                perjalanan akademik Anda.</p>

            <!-- Error Messages -->
            @if ($errors->any())
                <div style="background:#fef2f2;border:1px solid #fecaca;border-radius:9px;padding:12px 14px;margin-bottom:1.2rem;">
                    <ul style="list-style:none;margin:0;padding:0;">
                        @foreach ($errors->all() as $error)
                            <li style="color:#dc2626;font-size:0.8rem;display:flex;align-items:center;gap:6px;">
                                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <circle cx="12" cy="12" r="10" />
                                    <path d="M12 8v4M12 16h.01" />
                                </svg>
                                {{ $error }}
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register.submit') }}" id="registerForm">
                @csrf
                
                <!-- Nama Lengkap -->
                <div style="margin-bottom:1rem;">
                    <label
                        style="display:block;font-size:11px;font-weight:600;letter-spacing:0.08em;color:#444;margin-bottom:6px;">Nama
                        Lengkap</label>
                    <div style="position:relative;">
                        <span style="position:absolute;left:12px;top:50%;transform:translateY(-50%);color:#bbb;">
                            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8"
                                viewBox="0 0 24 24">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                                <circle cx="12" cy="7" r="4" />
                            </svg>
                        </span>
                        <input type="text" name="name" value="{{ old('name') }}" placeholder="John Doe" required
                            style="width:100%;padding:11px 12px 11px 38px;border:1.5px solid #e5e8f0;border-radius:9px;font-size:0.83rem;background:#f7f9fd;color:#333;" />
                    </div>
                </div>

                <!-- Email Institusi -->
                <div style="margin-bottom:1rem;">
                    <label
                        style="display:block;font-size:11px;font-weight:600;letter-spacing:0.08em;color:#444;margin-bottom:6px;">Email
                        Institusi</label>
                    <div style="position:relative;">
                        <span style="position:absolute;left:12px;top:50%;transform:translateY(-50%);color:#bbb;">
                            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8"
                                viewBox="0 0 24 24">
                                <rect x="2" y="4" width="20" height="16" rx="2" />
                                <path d="m2 7 10 7 10-7" />
                            </svg>
                        </span>
                        <input type="email" name="email" value="{{ old('email') }}" placeholder="contoh@universitas.ac.id" autocomplete="off" required
                            style="width:100%;padding:11px 12px 11px 38px;border:1.5px solid #e5e8f0;border-radius:9px;font-size:0.83rem;background:#f7f9fd;color:#333;" />
                    </div>
                </div>

                <!-- Peran Akademik -->
                <div style="margin-bottom:1.1rem;">
                    <label
                        style="display:block;font-size:11px;font-weight:600;letter-spacing:0.08em;color:#444;margin-bottom:8px;">Peran
                        Akademik</label>
                    <input type="hidden" name="academic_role" id="academic_role" value="{{ old('academic_role', 'Mahasiswa') }}">
                    <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:10px;">
                        <button type="button" class="role-btn active" data-role="Mahasiswa" onclick="selectRole(this)">
                            <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8"
                                viewBox="0 0 24 24">
                                <path d="M22 10v6M2 10l10-5 10 5-10 5z" />
                                <path d="M6 12v5c3 3 9 3 12 0v-5" />
                            </svg>
                            Mahasiswa
                        </button>
                        <button type="button" class="role-btn" data-role="Dosen" onclick="selectRole(this)">
                            <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8"
                                viewBox="0 0 24 24">
                                <circle cx="12" cy="8" r="4" />
                                <path d="M6 20v-2a6 6 0 0 1 12 0v2" />
                                <path d="M12 12v2" />
                                <circle cx="12" cy="15" r="1" fill="currentColor" />
                            </svg>
                            Dosen
                        </button>
                        <button type="button" class="role-btn" data-role="Umum" onclick="selectRole(this)">
                            <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8"
                                viewBox="0 0 24 24">
                                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                                <circle cx="9" cy="7" r="4" />
                                <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
                                <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                            </svg>
                            Umum
                        </button>
                    </div>
                </div>

                <!-- Password row -->
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:1.5rem;">
                    <div>
                        <label
                            style="display:block;font-size:11px;font-weight:600;letter-spacing:0.08em;color:#444;margin-bottom:6px;">Password</label>
                        <div style="position:relative;">
                            <span style="position:absolute;left:12px;top:50%;transform:translateY(-50%);color:#bbb;">
                                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="1.8"
                                    viewBox="0 0 24 24">
                                    <rect x="3" y="11" width="18" height="11" rx="2" />
                                    <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                                </svg>
                            </span>
                            <input type="password" name="password" id="password" placeholder="••••••••" autocomplete="new-password" required minlength="8"
                                style="width:100%;padding:11px 40px 11px 36px;border:1.5px solid #e5e8f0;border-radius:9px;font-size:0.83rem;background:#f7f9fd;color:#333;" />
                            <button type="button" onclick="togglePassword('password', this)" style="position:absolute;right:10px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:#bbb;padding:4px;display:flex;align-items:center;justify-content:center;">
                                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" class="eye-icon">
                                    <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7z" />
                                    <circle cx="12" cy="12" r="3" />
                                </svg>
                                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" class="eye-off-icon" style="display:none;">
                                    <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24" />
                                    <path d="M1 1l22 22" />
                                </svg>
                            </button>
                        </div>
                    </div>
                    <div>
                        <label
                            style="display:block;font-size:11px;font-weight:600;letter-spacing:0.08em;color:#444;margin-bottom:6px;">Konfirmasi</label>
                        <div style="position:relative;">
                            <span style="position:absolute;left:12px;top:50%;transform:translateY(-50%);color:#bbb;">
                                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="1.8"
                                    viewBox="0 0 24 24">
                                    <circle cx="8" cy="11" r="3" />
                                    <path d="m10.7 13.4-.7.6H5l-.7-.6A3 3 0 0 1 2 11c0-1.7 1.3-3 3-3" />
                                    <path d="M22 11c0-1.7-1.3-3-3-3s-3 1.3-3 3 1.3 3 3 3" />
                                    <path d="M22 11h-3" />
                                </svg>
                            </span>
                            <input type="password" name="password_confirmation" id="password_confirmation" placeholder="••••••••" autocomplete="new-password" required
                                style="width:100%;padding:11px 40px 11px 36px;border:1.5px solid #e5e8f0;border-radius:9px;font-size:0.83rem;background:#f7f9fd;color:#333;" />
                            <button type="button" onclick="togglePassword('password_confirmation', this)" style="position:absolute;right:10px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:#bbb;padding:4px;display:flex;align-items:center;justify-content:center;">
                                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" class="eye-icon">
                                    <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7z" />
                                    <circle cx="12" cy="12" r="3" />
                                </svg>
                                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" class="eye-off-icon" style="display:none;">
                                    <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24" />
                                    <path d="M1 1l22 22" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Submit -->
                <button type="submit" class="btn-login"
                    style="width:100%;padding:12px;border-radius:9px;color:white;font-size:0.92rem;font-weight:600;display:flex;align-items:center;justify-content:center;gap:8px;margin-bottom:1.25rem;">
                    Buat Akun Sekarang
                    <svg width="17" height="17" fill="none" stroke="white" stroke-width="2.2" viewBox="0 0 24 24">
                        <path d="M5 12h14" />
                        <path d="m12 5 7 7-7 7" />
                    </svg>
                </button>

                <!-- Login link -->
                <p style="text-align:center;font-size:0.82rem;color:#888;">
                    Sudah punya akun?
                    <a href="/" style="color:#1a3a8f;font-weight:600;text-decoration:none;margin-left:3px;">Masuk di
                        sini</a>
                </p>
            </form>
        </div>

    </div>

    <script>
        function selectRole(el) {
            document.querySelectorAll('.role-btn').forEach(b => b.classList.remove('active'));
            el.classList.add('active');
            document.getElementById('academic_role').value = el.dataset.role;
        }

        function togglePassword(inputId, btn) {
            const input = document.getElementById(inputId);
            const eyeIcon = btn.querySelector('.eye-icon');
            const eyeOffIcon = btn.querySelector('.eye-off-icon');

            if (input.type === 'password') {
                input.type = 'text';
                eyeIcon.style.display = 'none';
                eyeOffIcon.style.display = 'block';
            } else {
                input.type = 'password';
                eyeIcon.style.display = 'block';
                eyeOffIcon.style.display = 'none';
            }
        }

        // Set initial role value if there's an old value
        document.addEventListener('DOMContentLoaded', function() {
            const activeBtn = document.querySelector('.role-btn.active');
            if (activeBtn) {
                document.getElementById('academic_role').value = activeBtn.dataset.role;
            }
        });
    </script>
</body>

</html>