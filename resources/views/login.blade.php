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
            background-color: #1a3a8f;
            background-image:
                radial-gradient(circle at 20% 80%, rgba(255, 255, 255, 0.05) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(255, 255, 255, 0.06) 0%, transparent 50%),
                repeating-linear-gradient(45deg, transparent, transparent 40px, rgba(255, 255, 255, 0.015) 40px, rgba(255, 255, 255, 0.015) 41px);
            color: white;
            padding: 2.5rem 2rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        .left-panel::after {
            content: '';
            position: absolute;
            bottom: -80px;
            right: -80px;
            width: 260px;
            height: 260px;
            border-radius: 50%;
            border: 1px solid rgba(255, 255, 255, 0.07);
        }

        .left-panel::before {
            content: '';
            position: absolute;
            bottom: -40px;
            right: -40px;
            width: 160px;
            height: 160px;
            border-radius: 50%;
            border: 1px solid rgba(255, 255, 255, 0.05);
        }

        .right-panel {
            flex: 1;
            background: #fff;
            padding: 2.5rem 2.25rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        input[type="email"],
        input[type="password"],
        input[type="text"] {
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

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

        .btn-alt {
            transition: background 0.2s, border-color 0.2s;
            cursor: pointer;
        }

        .btn-alt:hover {
            background: #f0f4ff;
            border-color: #1a3a8f;
        }

        .avatar {
            border: 2px solid rgba(255, 255, 255, 0.6);
        }

        input[type="checkbox"] {
            accent-color: #1a3a8f;
            width: 15px;
            height: 15px;
            cursor: pointer;
        }

        .eye-btn {
            background: none;
            border: none;
            cursor: pointer;
            padding: 0;
            color: #aaa;
        }

        .eye-btn:hover {
            color: #1a3a8f;
        }
    </style>
</head>

<body>

    <div class="card">

        <!-- LEFT -->
        <div class="left-panel">
            <div>
                <div style="display:flex;align-items:center;gap:9px;margin-bottom:2.75rem;">
                    <div
                        style="background:rgba(255,255,255,0.15);border-radius:7px;width:33px;height:33px;display:flex;align-items:center;justify-content:center;">
                        <svg width="18" height="18" fill="none" stroke="white" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20" />
                            <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z" />
                        </svg>
                    </div>
                    <span
                        style="font-weight:600;font-size:13px;letter-spacing:0.1em;text-transform:uppercase;">E-Journal</span>
                </div>

                <p
                    style="font-size:10px;letter-spacing:0.2em;text-transform:uppercase;opacity:0.6;margin-bottom:0.85rem;">
                    The Editorial Authority</p>
                <h1 class="hero-font" style="font-size:1.75rem;line-height:1.25;font-weight:700;margin-bottom:1rem;">
                    Elevating the standards of academic curation.
                </h1>
                <div style="width:32px;height:3px;background:#4ade80;border-radius:2px;margin-bottom:1.25rem;"></div>
                <p style="font-size:0.82rem;line-height:1.7;opacity:0.7;max-width:280px;">
                    Access the global nexus of peer-reviewed excellence. Manage manuscripts, curate journals, and drive
                    the future of intellectual discourse.
                </p>
            </div>

            <div style="display:flex;align-items:center;gap:14px;position:relative;z-index:1;">
                <div style="display:flex;">
                    <img class="avatar" src="https://i.pravatar.cc/34?img=11"
                        style="width:32px;height:32px;border-radius:50%;margin-right:-9px;" alt="" />
                    <img class="avatar" src="https://i.pravatar.cc/34?img=22"
                        style="width:32px;height:32px;border-radius:50%;margin-right:-9px;" alt="" />
                    <img class="avatar" src="https://i.pravatar.cc/34?img=33"
                        style="width:32px;height:32px;border-radius:50%;" alt="" />
                </div>
                <p style="font-size:0.78rem;opacity:0.75;">+2k Curators Online</p>
            </div>
        </div>

        <!-- RIGHT -->
        <div class="right-panel">
            <h2 style="font-size:1.6rem;font-weight:700;color:#111;margin-bottom:5px;">Selamat Datang Kembali</h2>
            <p style="font-size:0.83rem;color:#888;margin-bottom:1.75rem;">Masuk untuk mengelola portofolio jurnal Anda
            </p>

           <form method="POST" action="{{ route('login') }}">
                @csrf

                @if(session('error'))
                    <div style="margin-bottom:1rem;padding:12px 16px;background:#fef2f2;border:1px solid #fecaca;border-radius:9px;color:#dc2626;font-size:0.83rem;">
                        {{ session('error') }}
                    </div>
                @endif

                <!-- Email -->
                <div style="margin-bottom:1rem;">
                    <label
                        style="display:block;font-size:10px;font-weight:600;letter-spacing:0.12em;text-transform:uppercase;color:#666;margin-bottom:6px;">Alamat
                        Email</label>
                    <div style="position:relative;">
                        <span style="position:absolute;left:12px;top:50%;transform:translateY(-50%);color:#bbb;">
                            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8"
                                viewBox="0 0 24 24">
                                <rect x="2" y="4" width="20" height="16" rx="2" />
                                <path d="m2 7 10 7 10-7" />
                            </svg>
                        </span>
                        <input type="email" name="email" id="email" value="{{ old('email') }}" placeholder="editor@editorial-authority.com"
                            style="width:100%;padding:11px 12px 11px 38px;border:1.5px solid #e5e8f0;border-radius:9px;font-size:0.83rem;background:#f9fafd;color:#333;" />
                    </div>
                    @error('email')
                        <p style="color:#dc2626;font-size:0.78rem;margin-top:4px;">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password -->
                <div style="margin-bottom:1rem;">
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:6px;">
                        <label
                            style="font-size:10px;font-weight:600;letter-spacing:0.12em;text-transform:uppercase;color:#666;">Kata
                            Sandi</label>
                        <a href="#" style="font-size:0.78rem;color:#1a3a8f;font-weight:500;text-decoration:none;">Lupa Kata
                            Sandi?</a>
                    </div>
                    <div style="position:relative;">
                        <span style="position:absolute;left:12px;top:50%;transform:translateY(-50%);color:#bbb;">
                            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8"
                                viewBox="0 0 24 24">
                                <rect x="3" y="11" width="18" height="11" rx="2" />
                                <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                            </svg>
                        </span>
                        <input type="password" name="password" id="pwd"
                            style="width:100%;padding:11px 38px 11px 38px;border:1.5px solid #e5e8f0;border-radius:9px;font-size:0.83rem;background:#f9fafd;color:#333;" />
                        <button type="button" class="eye-btn" onclick="togglePwd()"
                            style="position:absolute;right:12px;top:50%;transform:translateY(-50%);">
                            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8"
                                viewBox="0 0 24 24">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                                <circle cx="12" cy="12" r="3" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Remember -->
                <div style="display:flex;align-items:center;gap:8px;margin-bottom:1.5rem;">
                    <input type="checkbox" name="remember" id="remember" />
                    <label for="remember" style="font-size:0.82rem;color:#666;cursor:pointer;">Tetap masuk selama 30
                        hari</label>
                </div>

                <!-- Login Button -->
                <button type="submit" class="btn-login"
                    style="width:100%;padding:12px;border-radius:9px;color:white;font-size:0.9rem;font-weight:600;display:flex;align-items:center;justify-content:center;gap:8px;margin-bottom:1.5rem;">
                    Masuk ke Dasbor
                    <svg width="17" height="17" fill="none" stroke="white" stroke-width="2.2" viewBox="0 0 24 24">
                        <path d="M5 12h14" />
                        <path d="m12 5 7 7-7 7" />
                    </svg>
                </button>
            </form>

            <!-- Divider -->
            <div style="display:flex;align-items:center;gap:10px;margin-bottom:1.25rem;">
                <div style="flex:1;height:1px;background:#eaecf4;"></div>
                <span style="font-size:10px;letter-spacing:0.12em;text-transform:uppercase;color:#bbb;">atau akses aman
                    melalui</span>
                <div style="flex:1;height:1px;background:#eaecf4;"></div>
            </div>

            <!-- SSO + Biometric -->
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:1.5rem;">
                <button class="btn-alt"
                    style="padding:10px;border:1.5px solid #e5e8f0;border-radius:9px;background:#fff;font-size:0.83rem;font-weight:500;color:#555;display:flex;align-items:center;justify-content:center;gap:7px;">
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8"
                        viewBox="0 0 24 24">
                        <circle cx="8" cy="11" r="3" />
                        <path d="m10.7 13.4-.7.6H5l-.7-.6A3 3 0 0 1 2 11c0-1.7 1.3-3 3-3" />
                        <path d="M22 11c0-1.7-1.3-3-3-3s-3 1.3-3 3 1.3 3 3 3" />
                        <path d="M22 11h-3" />
                    </svg>
                    SSO
                </button>
                <button class="btn-alt"
                    style="padding:10px;border:1.5px solid #e5e8f0;border-radius:9px;background:#fff;font-size:0.83rem;font-weight:500;color:#555;display:flex;align-items:center;justify-content:center;gap:7px;">
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8"
                        viewBox="0 0 24 24">
                        <path d="M12 10a2 2 0 0 0-2 2c0 1.1.9 2 2 2a2 2 0 0 0 2-2" />
                        <path d="M12 7a5 5 0 0 1 5 5c0 2.8-2.2 5-5 5s-5-2.2-5-5" />
                        <path d="M12 4a8 8 0 0 1 8 8c0 4.4-3.6 8-8 8S4 16.4 4 12" />
                    </svg>
                    Biometric
                </button>
            </div>

            <!-- Register -->
            <p style="text-align:center;font-size:0.82rem;color:#888;">
                Kurator baru?
                <a href="/register" style="color:#1a3a8f;font-weight:600;text-decoration:none;margin-left:3px;">Daftar
                    akun
                    baru</a>
            </p>
        </div>

    </div>

    <script>
        function togglePwd() {
  const f = document.getElementById('pwd');
  f.type = f.type === 'password' ? 'text' : 'password';
}
    </script>
</body>

</html>