<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Login — StudioMap</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root {
            --blue: #3674B5;
            --blue-md: #578FCA;
            --blue-lt: #A1E3F9;
            --mint: #D1F8EF;
            --bg: #F4F8FD;
            --border: #E2EDF8;
            --text: #0D1B2A;
            --muted: #7A92A9;
        }

        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg);
            min-height: 100vh;
            display: flex;
            -webkit-font-smoothing: antialiased;
        }

        .login-left {
            width: 420px;
            flex-shrink: 0;
            background: var(--blue);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 44px;
        }

        .ll-logo {
            font-size: 0.9rem;
            font-weight: 800;
            color: #fff;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .ll-logo-dot {
            width: 7px;
            height: 7px;
            background: var(--blue-lt);
            border-radius: 50%;
        }

        .ll-body {}

        .ll-label {
            font-size: 0.68rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            color: rgba(255, 255, 255, 0.4);
            margin-bottom: 14px;
        }

        .ll-body h1 {
            font-size: 2.2rem;
            font-weight: 800;
            color: #fff;
            letter-spacing: -1px;
            line-height: 1.15;
            margin-bottom: 12px;
        }

        .ll-body p {
            font-size: 0.82rem;
            color: rgba(255, 255, 255, 0.5);
            line-height: 1.65;
        }

        .ll-stats {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            overflow: hidden;
        }

        .ll-stat {
            background: rgba(255, 255, 255, 0.05);
            padding: 14px;
        }

        .ll-stat-num {
            font-size: 1.4rem;
            font-weight: 800;
            color: #fff;
            letter-spacing: -0.5px;
        }

        .ll-stat-label {
            font-size: 0.65rem;
            color: rgba(255, 255, 255, 0.4);
            margin-top: 2px;
        }

        .ll-footer {
            font-size: 0.7rem;
            color: rgba(255, 255, 255, 0.25);
        }

        .login-right {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 44px;
        }

        .login-box {
            width: 100%;
            max-width: 360px;
        }

        .lb-head {
            margin-bottom: 32px;
        }

        .lb-head h2 {
            font-size: 1.4rem;
            font-weight: 800;
            color: var(--text);
            letter-spacing: -0.3px;
            margin-bottom: 4px;
        }

        .lb-head p {
            font-size: 0.82rem;
            color: var(--muted);
        }

        .field {
            margin-bottom: 16px;
        }

        .field label {
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.7px;
            color: var(--muted);
            display: block;
            margin-bottom: 7px;
        }

        .field input {
            width: 100%;
            padding: 11px 14px;
            border: 1.5px solid var(--border);
            border-radius: 9px;
            font-size: 0.86rem;
            font-family: 'Inter', sans-serif;
            color: var(--text);
            background: #fff;
            outline: none;
            transition: border .15s;
        }

        .field input:focus {
            border-color: var(--blue);
            background: #fff;
        }

        .btn-login {
            width: 100%;
            background: var(--blue);
            color: #fff;
            border: none;
            border-radius: 9px;
            padding: 12px;
            font-size: 0.88rem;
            font-weight: 700;
            cursor: pointer;
            font-family: 'Inter', sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: background .15s;
            margin-top: 8px;
        }

        .btn-login:hover {
            background: var(--blue-md);
        }

        .back-link {
            text-align: center;
            margin-top: 24px;
            font-size: 0.78rem;
        }

        .back-link a {
            color: var(--muted);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            transition: color .15s;
        }

        .back-link a:hover {
            color: var(--blue);
        }

        .alert-err {
            background: #FFF5F5;
            border: 1px solid #FECACA;
            color: #DC2626;
            padding: 10px 14px;
            border-radius: 9px;
            font-size: 0.8rem;
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
    </style>
</head>

<body>

    <div class="login-left">
        <div class="ll-logo">
            <div class="ll-logo-dot"></div>StudioMap Medan
        </div>
        <div class="ll-body">
            <div class="ll-label">Panel Administrator</div>
            <h1>Kelola Data Studio</h1>
            <p>Masuk untuk mengelola data photo studio, lokasi, harga, dan informasi lainnya.</p>
        </div>
        <div>
            <div class="ll-stats">
                <div class="ll-stat">
                    <div class="ll-stat-num">CRUD</div>
                    <div class="ll-stat-label">Manajemen Data</div>
                </div>
                <div class="ll-stat">
                    <div class="ll-stat-num">Secure</div>
                    <div class="ll-stat-label">Akses Terproteksi</div>
                </div>
            </div>
            <div class="ll-footer" style="margin-top:20px">© 2024 StudioMap Medan</div>
        </div>
    </div>

    <div class="login-right">
        <div class="login-box">
            <div class="lb-head">
                <h2>Selamat Datang</h2>
                <p>Masukkan kredensial admin untuk melanjutkan</p>
            </div>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert-err">
                    <i class="fa-solid fa-circle-exclamation"></i><?= session()->getFlashdata('error') ?>
                </div>
            <?php endif; ?>

            <form action="/login" method="post">
                <?= csrf_field() ?>
                <div class="field">
                    <label>Username</label>
                    <input type="text" name="username" placeholder="Masukkan username" required>
                </div>
                <div class="field">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="••••••••" required>
                </div>
                <button type="submit" class="btn-login">
                    <i class="fa-solid fa-arrow-right-to-bracket" style="font-size:0.8rem"></i>Masuk ke Panel
                </button>
            </form>

            <div class="back-link">
                <a href="/"><i class="fa-solid fa-arrow-left" style="font-size:0.72rem"></i>Kembali ke website</a>
            </div>
        </div>
    </div>

</body>

</html>