<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - AI Doctor Consultation</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            background:
                radial-gradient(circle at top left, rgba(255, 122, 89, 0.16), transparent 26%),
                radial-gradient(circle at bottom right, rgba(6, 182, 212, 0.14), transparent 24%),
                linear-gradient(135deg, #06111d 0%, #0d1a2a 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            color: #f8fafc;
            padding: 24px;
        }

        .container {
            width: 100%;
            max-width: 1180px;
        }

        .login-shell {
            display: grid;
            grid-template-columns: minmax(340px, 1fr) minmax(320px, 0.96fr);
            min-height: 760px;
            border-radius: 34px;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: 0 30px 90px rgba(0, 0, 0, 0.48);
            background: rgba(8, 15, 24, 0.72);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            position: relative;
            isolation: isolate;
            perspective: 1400px;
        }

        .login-shell::before,
        .login-shell::after {
            content: '';
            position: absolute;
            inset: -18%;
            pointer-events: none;
            z-index: 0;
        }

        .login-shell::before {
            background:
                radial-gradient(circle at 20% 20%, rgba(255, 122, 89, 0.22), transparent 18%),
                radial-gradient(circle at 78% 28%, rgba(6, 182, 212, 0.2), transparent 16%),
                radial-gradient(circle at 50% 78%, rgba(168, 85, 247, 0.18), transparent 20%),
                linear-gradient(120deg, transparent 0%, rgba(255, 255, 255, 0.03) 48%, transparent 100%);
            filter: blur(8px);
            animation: ambientDrift 18s ease-in-out infinite alternate;
            transform: translateZ(-120px) scale(1.08);
        }

        .login-shell::after {
            background-image:
                linear-gradient(rgba(255, 255, 255, 0.045) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, 0.045) 1px, transparent 1px);
            background-size: 88px 88px;
            opacity: 0.28;
            transform: rotateX(68deg) translateY(16%);
            transform-origin: center;
            animation: gridScroll 24s linear infinite;
        }

        .card {
            background: linear-gradient(180deg, rgba(17, 24, 39, 0.92), rgba(10, 18, 31, 0.96));
            padding: 46px;
            display: flex;
            align-items: center;
            color: #f8fafc;
            position: relative;
            z-index: 1;
        }

        .card-inner {
            width: 100%;
            max-width: 480px;
            margin: 0 auto;
        }

        .header {
            margin-bottom: 28px;
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 14px;
            margin-bottom: 16px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.06);
            color: #cbd5e1;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        .header h1 {
            font-size: clamp(32px, 3.8vw, 48px);
            line-height: 1;
            margin-bottom: 12px;
            letter-spacing: -0.04em;
            color: #f8fafc;
        }

        .header p {
            color: #cbd5e1;
            max-width: 36ch;
            font-size: 15px;
        }

        form {
            display: grid;
            gap: 18px;
        }

        .form-group { margin-bottom: 0; }

        label {
            display: block;
            font-weight: 700;
            margin-bottom: 10px;
            color: #f8fafc;
            font-size: 14px;
        }

        input {
            width: 100%;
            min-height: 54px;
            padding: 14px 16px;
            border-radius: 16px;
            border: 2px solid rgba(255, 255, 255, 0.08);
            background: rgba(15, 23, 36, 0.94);
            color: #f8fafc;
            font: inherit;
            transition: border-color 0.25s ease, box-shadow 0.25s ease, transform 0.25s ease;
        }

        input::placeholder {
            color: #94a3b8;
        }

        input:focus {
            outline: none;
            border-color: #ff7a59;
            box-shadow: 0 0 0 4px rgba(255, 122, 89, 0.12);
            transform: translateY(-1px);
        }

        .btn {
            width: 100%;
            min-height: 54px;
            padding: 14px 18px;
            background: linear-gradient(135deg, #0f766e, #0ea5e9);
            color: white;
            border: none;
            border-radius: 16px;
            cursor: pointer;
            font-weight: 800;
            font-size: 15px;
            box-shadow: 0 18px 30px rgba(15, 118, 110, 0.3);
            transition: transform 0.25s ease, box-shadow 0.25s ease, opacity 0.25s ease;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 22px 40px rgba(15, 118, 110, 0.38);
        }

        .alert {
            padding: 14px 16px;
            margin-bottom: 18px;
            border-radius: 16px;
            font-weight: 600;
            border: 1px solid transparent;
        }

        .alert-danger {
            background: rgba(239, 68, 68, 0.12);
            color: #fecaca;
            border-color: rgba(239, 68, 68, 0.28);
        }

        .alert-success {
            background: rgba(16, 185, 129, 0.12);
            color: #a7f3d0;
            border-color: rgba(16, 185, 129, 0.28);
        }

        .footer {
            margin-top: 18px;
            text-align: center;
            color: #cbd5e1;
        }

        .footer a {
            color: #ffffff;
            font-weight: 800;
            text-decoration: none;
        }

        .footer a:hover {
            color: #ffd3c7;
        }

        .visual {
            position: relative;
            overflow: hidden;
            padding: 46px;
            display: flex;
            align-items: flex-end;
            background:
                radial-gradient(circle at top right, rgba(255, 122, 89, 0.14), transparent 28%),
                radial-gradient(circle at bottom left, rgba(6, 182, 212, 0.12), transparent 26%),
                linear-gradient(160deg, rgba(10, 16, 29, 0.96), rgba(5, 11, 21, 0.96));
            z-index: 1;
        }

        .visual::before,
        .visual::after {
            content: '';
            position: absolute;
            border-radius: 999px;
            filter: blur(8px);
        }

        .visual::before {
            top: 8%;
            right: 14%;
            width: 290px;
            height: 290px;
            background: radial-gradient(circle, rgba(255, 122, 89, 0.22), transparent 70%);
            animation: orbFloat 10s ease-in-out infinite alternate;
        }

        .visual::after {
            left: -30px;
            bottom: 8%;
            width: 240px;
            height: 240px;
            background:
                radial-gradient(circle, rgba(6, 182, 212, 0.18), transparent 70%),
                conic-gradient(from 180deg, rgba(255, 255, 255, 0.12), transparent 26%, rgba(255, 122, 89, 0.12), transparent 64%, rgba(255, 255, 255, 0.06));
            animation: orbFloat 14s ease-in-out infinite alternate-reverse;
        }

        .visual-panel {
            position: relative;
            z-index: 1;
            width: 100%;
            min-height: 100%;
            padding: 34px;
            border-radius: 28px;
            background: linear-gradient(145deg, rgba(255, 255, 255, 0.08), rgba(255, 255, 255, 0.03));
            border: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.08);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transform-style: preserve-3d;
        }

        .visual-panel::before,
        .visual-panel::after {
            content: '';
            position: absolute;
            inset: 18px;
            border-radius: 30px;
            pointer-events: none;
        }

        .visual-panel::before {
            background:
                linear-gradient(115deg, transparent 0%, rgba(255, 255, 255, 0.08) 45%, transparent 65%),
                linear-gradient(180deg, rgba(255, 255, 255, 0.04), transparent 60%);
            mix-blend-mode: screen;
            opacity: 0.55;
            transform: translateZ(30px);
            animation: panelSheen 9s ease-in-out infinite;
        }

        .visual-panel::after {
            inset: auto 10% 14px 10%;
            height: 72px;
            background: radial-gradient(closest-side, rgba(0, 0, 0, 0.36), transparent 72%);
            filter: blur(14px);
            opacity: 0.45;
            transform: translateZ(-12px);
        }

        .visual-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            width: fit-content;
            padding: 10px 15px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.08);
            color: #f8fafc;
            font-size: 13px;
            font-weight: 700;
        }

        .visual-title {
            font-size: 44px;
            line-height: 0.95;
            margin: 22px 0 14px;
            letter-spacing: -0.05em;
        }

        .visual-copy {
            color: #cbd5e1;
            max-width: 36ch;
            font-size: 15px;
        }

        .visual-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
            margin: 30px 0;
        }

        .visual-card {
            padding: 16px;
            border-radius: 18px;
            background: rgba(7, 16, 26, 0.4);
            border: 1px solid rgba(255, 255, 255, 0.06);
        }

        .visual-card strong {
            display: block;
            font-size: 20px;
            margin-bottom: 4px;
        }

        .visual-card span {
            color: #cbd5e1;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            font-weight: 700;
        }

        .visual-feature {
            display: flex;
            gap: 12px;
            align-items: flex-start;
            padding: 15px 16px;
            border-radius: 18px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.06);
            margin-top: 12px;
        }

        .visual-feature .icon-badge {
            width: 38px;
            height: 38px;
            border-radius: 12px;
            display: grid;
            place-items: center;
            background: linear-gradient(135deg, rgba(255, 122, 89, 0.22), rgba(6, 182, 212, 0.18));
            flex: 0 0 auto;
        }

        .visual-feature strong {
            display: block;
            margin-bottom: 4px;
        }

        .visual-feature p {
            color: #cbd5e1;
            font-size: 14px;
            line-height: 1.5;
        }

        @media (max-width: 960px) {
            body { padding: 0; }

            .login-shell {
                min-height: 100vh;
                border-radius: 0;
                grid-template-columns: 1fr;
            }

            .visual { display: none; }

            .card { padding: 28px 20px; }
        }

        @media (max-width: 540px) {
            .visual-grid { grid-template-columns: 1fr; }
        }

        @keyframes ambientDrift {
            0% { transform: translate3d(-2%, -1%, -120px) scale(1.08) rotate(0deg); }
            100% { transform: translate3d(2%, 1.5%, -120px) scale(1.12) rotate(8deg); }
        }

        @keyframes gridScroll {
            0% { background-position: 0 0, 0 0; }
            100% { background-position: 180px 180px, 180px 180px; }
        }

        @keyframes orbFloat {
            0% { transform: translate3d(0, 0, 0) scale(0.95) rotate(0deg); }
            100% { transform: translate3d(-18px, 16px, 24px) scale(1.08) rotate(10deg); }
        }

        @keyframes panelSheen {
            0% { transform: translate3d(-8px, 0, 30px) skewX(-10deg); opacity: 0.3; }
            50% { transform: translate3d(14px, 0, 30px) skewX(-6deg); opacity: 0.7; }
            100% { transform: translate3d(-8px, 0, 30px) skewX(-10deg); opacity: 0.3; }
        }
    </style>
</head>

<body>

<div class="container">
    <div class="login-shell">
        <div class="card">
            <div class="card-inner">
                <div class="header">
                    <div class="eyebrow">Secure sign in</div>
                    <h1>Welcome back.</h1>
                    <p>Your AI health workspace is one step away. Sign in to review consultations, reports, and appointments.</p>
                </div>

                <!-- ✅ SESSION MESSAGES -->
                <?php if (isset($_SESSION['error'])) { ?>
                    <div class="alert alert-danger">
                        <?php echo $_SESSION['error']; ?>
                    </div>
                <?php unset($_SESSION['error']); } ?>

                <?php if (isset($_SESSION['success'])) { ?>
                    <div class="alert alert-success">
                        <?php echo $_SESSION['success']; ?>
                    </div>
                <?php unset($_SESSION['success']); } ?>

                <!-- ✅ LOGIN FORM -->
                <form action="auth.php" method="POST">

                    <input type="hidden" name="action" value="login">

                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" required placeholder="your@email.com">
                    </div>

                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" required placeholder="Enter password">
                    </div>

                    <button type="submit" class="btn">Sign In</button>
                </form>

                <div class="footer">
                    Don't have an account? <a href="register.php">Register</a>
                </div>
            </div>
        </div>

        <div class="visual">
            <div class="visual-panel">
                <div>
                    <div class="visual-pill">Trusted by patients and clinicians</div>
                    <div class="visual-title">Fast, secure access to your care history.</div>
                    <p class="visual-copy">A calmer sign-in experience with a stronger visual hierarchy, clearer focus states, and better mobile behavior.</p>

                    <div class="visual-grid">
                        <div class="visual-card">
                            <strong>24/7</strong>
                            <span>Availability</span>
                        </div>
                        <div class="visual-card">
                            <strong>1 tap</strong>
                            <span>Resume care</span>
                        </div>
                    </div>
                </div>

                <div>
                    <div class="visual-feature">
                        <div class="icon-badge">📋</div>
                        <div>
                            <strong>Consultation history</strong>
                            <p>Review diagnoses and notes without hunting through old records.</p>
                        </div>
                    </div>
                    <div class="visual-feature">
                        <div class="icon-badge">📅</div>
                        <div>
                            <strong>Appointments</strong>
                            <p>Jump straight back into booking or managing follow-up visits.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>