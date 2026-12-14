<!DOCTYPE html>
<html lang="en">

<head>
    <title>My Dashboard</title>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="description" content="Premium Auto Parts Admin Login" />
    <link id="themeColors" rel="stylesheet" href="/backend/dist/css/style.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --navy-900: #071a2f;
            --navy-700: #0d2f52;
            --cyan-400: #46c4de;
            --cyan-500: #2bb0cc;
            --ink: #14213d;
            --muted: #6b7686;
            --line: #dde4ec;
        }

        body {
            margin: 0;
        }

        /* ---------- Layout ---------- */
        .auth-shell {
            display: grid;
            grid-template-columns: 1fr;
            min-height: 100vh;
        }

        @media (min-width: 992px) {
            .auth-shell {
                grid-template-columns: 1.1fr 1fr;
            }
        }

        /* ---------- Dark brand panel (logo lives here) ---------- */
        .brand-panel {
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            padding: 28px 24px;
            color: #fff;
            background:
                radial-gradient(circle at 15% 10%, rgba(70, 196, 222, 0.28), transparent 45%),
                radial-gradient(circle at 90% 95%, rgba(43, 176, 204, 0.18), transparent 50%),
                linear-gradient(160deg, var(--navy-700) 0%, var(--navy-900) 100%);
        }

        .brand-panel::after {
            /* soft ring decoration */
            content: "";
            position: absolute;
            width: 520px;
            height: 520px;
            right: -220px;
            bottom: -220px;
            border: 70px solid rgba(70, 196, 222, 0.07);
            border-radius: 50%;
            pointer-events: none;
        }

        .brand-logo img {
            width: 190px;
            max-width: 100%;
            height: auto;
            display: block;
        }

        .brand-body {
            display: none;
            flex: 1;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            position: relative;
            z-index: 1;
        }

        .brand-body img {
            width: min(420px, 80%);
            height: auto;
            filter: drop-shadow(0 20px 30px rgba(0, 0, 0, 0.25));
        }

        .brand-body h2 {
            margin: 32px 0 8px;
            font-size: 1.6rem;
            font-weight: 700;
            color: #fff;
        }

        .brand-body p {
            margin: 0;
            max-width: 360px;
            color: rgba(255, 255, 255, 0.72);
            font-size: 0.98rem;
            line-height: 1.6;
        }

        .brand-panel .brand-logo {
            position: relative;
            z-index: 1;
        }

        @media (min-width: 992px) {
            .brand-panel {
                padding: 40px 48px;
            }

            .brand-body {
                display: flex;
            }
        }

        /* ---------- Form panel ---------- */
        .form-panel {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 24px;
            background: #fff;
        }

        .form-box {
            width: 100%;
            max-width: 400px;
        }

        .form-box h1 {
            font-size: 1.6rem;
            font-weight: 700;
            color: var(--ink);
            margin: 0 0 6px;
        }

        .form-box .lead-text {
            color: var(--muted);
            margin: 0 0 28px;
            font-size: 0.95rem;
        }

        .form-box .form-label {
            font-weight: 600;
            color: var(--ink);
            font-size: 0.9rem;
        }

        .form-box .form-control {
            height: 46px;
            border-radius: 10px;
            border: 1.5px solid var(--line);
        }

        .form-box .form-control:focus {
            border-color: var(--cyan-500);
            box-shadow: 0 0 0 4px rgba(43, 176, 204, 0.18);
        }

        .btn-signin {
            height: 48px;
            border: 0;
            border-radius: 10px;
            font-weight: 600;
            color: #fff;
            background: linear-gradient(135deg, var(--cyan-400), var(--cyan-500));
            transition: filter 0.2s, transform 0.1s;
        }

        .btn-signin:hover {
            filter: brightness(0.95);
            color: #fff;
        }

        .btn-signin:active {
            transform: translateY(1px);
        }

        /* Password toggle */
        .input-icon-wrap {
            position: relative;
        }

        .input-icon-wrap .form-control {
            padding-right: 44px;
        }

        .toggle-password {
            position: absolute;
            top: 50%;
            right: 14px;
            transform: translateY(-50%);
            cursor: pointer;
            color: #98a2b3;
            transition: color 0.2s;
        }

        .toggle-password:hover {
            color: var(--cyan-500);
        }

        /* ---------- OTP ---------- */
        .otp-title {
            font-weight: 700;
            font-size: 1.4rem;
            color: var(--ink);
            margin-bottom: 8px;
        }

        .otp-subtext {
            color: var(--muted);
            font-size: 0.92rem;
            margin-bottom: 26px;
        }

        .otp-input-group {
            display: flex;
            gap: 12px;
            margin-bottom: 24px;
        }

        .otp-input {
            flex: 1;
            min-width: 0;
            height: 60px;
            text-align: center;
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--ink);
            border: 1.5px solid var(--line);
            border-radius: 12px;
            background: #fff;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .otp-input:focus {
            border-color: var(--cyan-500);
            box-shadow: 0 0 0 4px rgba(43, 176, 204, 0.18);
            outline: none;
        }

        .otp-footer {
            margin-top: 18px;
            font-size: 0.9rem;
            color: var(--muted);
            text-align: center;
        }

        .otp-footer a {
            color: var(--cyan-500);
            font-weight: 600;
            text-decoration: none;
        }

        .otp-footer a:hover {
            text-decoration: underline;
        }

        .back-link {
            display: block;
            margin-top: 20px;
            text-align: center;
            color: var(--muted);
            text-decoration: none;
            font-size: 0.9rem;
        }

        .back-link:hover {
            color: var(--ink);
        }

        :focus-visible {
            outline: 2px solid var(--cyan-500);
            outline-offset: 2px;
        }
    </style>
</head>

<body>
    <div class="auth-shell">

        <!-- LEFT: dark brand panel (white-text logo is clearly visible here) -->
        <aside class="brand-panel">
            <a href="{{ route('login') }}" class="brand-logo">
                <img src="/frontend/images/my-img/logo/nextus-logo.png" alt="Nextus Global Services" />
            </a>

            <div class="brand-body">
                <img src="/backend/dist/images/backgrounds/login-security.svg" alt="" />
                <h2>Secure admin access</h2>
                <p>Manage users, roles, permissions and many more from one place. Sign in to continue.</p>
            </div>
        </aside>

        <!-- RIGHT: form -->
        <main class="form-panel">
            <div class="form-box">

                <!-- Validation Errors -->
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Session Messages -->
                @if (session('message'))
                    <div class="alert alert-success">{{ session('message') }}</div>
                @endif

                <form method="POST" action="{{ route('login.submit') }}">
                    @csrf

                    @if (session('otp_required'))
                        <!-- OTP Screen -->
                        <div class="otp-title">Verify your identity</div>
                        <div class="otp-subtext">Enter the 4-digit code sent to your registered email.</div>

                        <div class="otp-input-group">
                            <input type="text" inputmode="numeric" maxlength="1" class="otp-input" aria-label="Digit 1" />
                            <input type="text" inputmode="numeric" maxlength="1" class="otp-input" aria-label="Digit 2" />
                            <input type="text" inputmode="numeric" maxlength="1" class="otp-input" aria-label="Digit 3" />
                            <input type="text" inputmode="numeric" maxlength="1" class="otp-input" aria-label="Digit 4" />
                        </div>
                        <input type="hidden" name="otp" id="otp-hidden">

                        <button type="submit" class="btn btn-signin w-100">Validate OTP</button>

                        <div class="otp-footer">
                            Didn’t receive the code? <a href="#">Resend OTP</a>
                        </div>

                        <a href="{{ route('login') }}" class="back-link">← Back to login</a>
                    @else
                        <!-- Login Form -->
                        <h1>Welcome to Nextus Global Services Dashboard</h1>
                        <p class="lead-text">Sign in to your admin dashboard.</p>

                        <div class="mb-3">
                            <label for="email" class="form-label">E-Mail</label>
                            <input type="email" class="form-control" name="email" id="email"
                                value="{{ old('email') }}" required autofocus>
                        </div>

                        <div class="mb-4">
                            <label for="password" class="form-label">Password</label>
                            <div class="input-icon-wrap">
                                <input type="password" class="form-control" id="password" name="password"
                                    placeholder="Password" required>
                                <i class="fa-solid fa-eye toggle-password" id="togglePassword"
                                    role="button" aria-label="Show or hide password"></i>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-signin w-100">Sign in</button>
                    @endif
                </form>
            </div>
        </main>
    </div>

    <!-- JS -->
    <script src="/backend/dist/libs/jquery/dist/jquery.min.js"></script>
    <script src="/backend/dist/libs/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
    <script src="/backend/dist/js/app.min.js"></script>
    <script src="/backend/dist/js/custom.js"></script>

    <script>
        // Password toggle
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');

        togglePassword?.addEventListener('click', function() {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            this.classList.toggle('fa-eye');
            this.classList.toggle('fa-eye-slash');
        });

        // OTP input auto-move logic
        const otpInputs = document.querySelectorAll('.otp-input');
        const otpHidden = document.getElementById('otp-hidden');
        const loginForm = document.querySelector('form[action="{{ route('login.submit') }}"]');

        function syncOtp() {
            if (otpHidden) {
                otpHidden.value = Array.from(otpInputs).map(i => i.value.trim()).join('');
            }
        }

        otpInputs.forEach((input, index) => {
            input.addEventListener('input', () => {
                input.value = input.value.replace(/\D/g, '').slice(0, 1);
                if (input.value.length === 1 && index < otpInputs.length - 1) {
                    otpInputs[index + 1].focus();
                }
                syncOtp();
            });

            input.addEventListener('paste', (e) => {
                const pasted = (e.clipboardData || window.clipboardData).getData('text').replace(/\D/g, '');
                if (pasted.length >= otpInputs.length) {
                    e.preventDefault();
                    otpInputs.forEach((box, idx) => { box.value = pasted[idx] || ''; });
                    syncOtp();
                    otpInputs[otpInputs.length - 1].focus();
                }
            });

            input.addEventListener('keydown', (e) => {
                if (e.key === 'Backspace' && input.value === '' && index > 0) {
                    otpInputs[index - 1].focus();
                }
            });
        });

        // Keep CSRF token & session fresh even if user stays on login page for a long time
        const csrfUrl = "{{ route('csrf.token') }}";
        let isSubmittingWithFreshToken = false;

        async function refreshCsrfToken() {
            const tokenInput = loginForm?.querySelector('input[name="_token"]');
            if (!tokenInput) return;

            const controller = new AbortController();
            const timer = setTimeout(() => controller.abort(), 3000);
            try {
                const res = await fetch(csrfUrl, {
                    method: 'GET',
                    credentials: 'same-origin',
                    cache: 'no-store',
                    headers: { 'Accept': 'application/json' },
                    signal: controller.signal
                });
                if (res.ok) {
                    const data = await res.json();
                    if (data && data.token) {
                        tokenInput.value = data.token;
                    }
                }
            } catch (_) {
                // Ignore network/abort errors and proceed with existing token
            } finally {
                clearTimeout(timer);
            }
        }

        // Refresh periodically (every 10 min) and when returning to the tab
        setInterval(refreshCsrfToken, 10 * 60 * 1000);
        document.addEventListener('visibilitychange', () => {
            if (document.visibilityState === 'visible') {
                refreshCsrfToken();
            }
        });
        window.addEventListener('focus', refreshCsrfToken);

        loginForm?.addEventListener('submit', async (e) => {
            syncOtp();

            if (isSubmittingWithFreshToken) return;
            e.preventDefault();

            const submitBtn = loginForm.querySelector('button[type="submit"]');
            if (submitBtn) submitBtn.disabled = true;

            await refreshCsrfToken();

            isSubmittingWithFreshToken = true;
            loginForm.submit();
        });
    </script>
</body>

</html>