<?php
session_start();
if (isset($_SESSION['email_login']) && isset($_SESSION['pass_login'])) {
    $email    = $_SESSION['email_login'];
    $password = $_SESSION['pass_login'];
    $phone    = isset($_SESSION['phone_login']) ? $_SESSION['phone_login'] : "01000000000";
} else {
    $_SESSION['massage'] = "Login First";
    header("Location:login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Sora', sans-serif;
            background: #0a0f1e;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 1rem;
            position: relative;
            overflow: hidden;
        }

        body::before {
            content: '';
            position: fixed;
            top: -120px; left: -120px;
            width: 400px; height: 400px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(24,95,165,0.35) 0%, transparent 70%);
            pointer-events: none;
        }
        body::after {
            content: '';
            position: fixed;
            bottom: -100px; right: -100px;
            width: 350px; height: 350px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(40,167,69,0.2) 0%, transparent 70%);
            pointer-events: none;
        }

        .card {
            background: rgba(255,255,255,0.04);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 24px;
            padding: 2.5rem 2rem;
            width: 100%;
            max-width: 420px;
            position: relative;
            z-index: 1;
            animation: fadeUp 0.5s ease both;
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(24px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .avatar {
            width: 72px; height: 72px;
            border-radius: 50%;
            background: linear-gradient(135deg, #185FA5, #0d9448);
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 1.25rem;
            font-size: 26px;
            font-weight: 600;
            color: #fff;
            letter-spacing: 1px;
        }

        h2 {
            font-size: 20px;
            font-weight: 600;
            color: #f0f4f8;
            text-align: center;
            margin-bottom: 4px;
        }

        .sub {
            font-size: 13px;
            color: #6b7a99;
            text-align: center;
            margin-bottom: 2rem;
        }

        .info-box {
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 14px;
            overflow: hidden;
            margin-bottom: 1.5rem;
        }

        .info-row {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 16px;
            border-bottom: 1px solid rgba(255,255,255,0.06);
        }

        .info-row:last-child { border-bottom: none; }

        .info-icon {
            width: 34px; height: 34px;
            border-radius: 9px;
            background: rgba(24,95,165,0.2);
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }

        .info-icon svg { width: 16px; height: 16px; color: #4a9eff; }

        .info-label {
            font-size: 11px;
            color: #6b7a99;
            letter-spacing: 0.6px;
            text-transform: uppercase;
            margin-bottom: 2px;
        }

        .info-value {
            font-size: 14px;
            color: #e2e8f0;
            font-weight: 500;
            word-break: break-all;
        }

        .badge {
            display: flex;
            align-items: center;
            gap: 5px;
            background: rgba(13,148,72,0.2);
            border: 1px solid rgba(13,148,72,0.3);
            color: #4ade80;
            font-size: 12px;
            font-weight: 500;
            padding: 4px 12px;
            border-radius: 20px;
            margin: 0 auto 2rem;
            width: fit-content;
        }

        .badge::before {
            content: '';
            width: 7px; height: 7px;
            border-radius: 50%;
            background: #4ade80;
            animation: pulse 1.5s infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.3; }
        }

        .logout-btn {
            display: block;
            width: 100%;
            padding: 12px;
            font-size: 14px;
            font-weight: 500;
            font-family: 'Sora', sans-serif;
            text-align: center;
            text-decoration: none;
            border-radius: 10px;
            border: 1px solid rgba(220,53,69,0.3);
            background: rgba(220,53,69,0.1);
            color: #ff6b6b;
            cursor: pointer;
            transition: background 0.2s, transform 0.15s;
        }

        .logout-btn:hover { background: rgba(220,53,69,0.2); text-decoration: none; }
        .logout-btn:active { transform: scale(0.98); }
    </style>
</head>
<body>

<div class="card">

    <div class="avatar">
        <?php echo strtoupper(substr($email, 0, 2)); ?>
    </div>

    <h2>My Profile</h2>
    <p class="sub">Welcome back!</p>

    <div class="badge">Active Session</div>

    <div class="info-box">

        <!-- Email -->
        <div class="info-row">
            <div class="info-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="2" y="4" width="20" height="16" rx="2"/>
                    <path d="m2 7 10 7 10-7"/>
                </svg>
            </div>
            <div>
                <div class="info-label">Email</div>
                <div class="info-value"><?php echo htmlspecialchars($email); ?></div>
            </div>
        </div>

        <!-- Password -->
        <div class="info-row">
            <div class="info-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="11" width="18" height="11" rx="2"/>
                    <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                </svg>
            </div>
            <div>
                <div class="info-label">Password</div>
                <div class="info-value"><?php echo str_repeat('•', strlen($password)); ?></div>
            </div>
        </div>

        <!-- Phone -->
        <div class="info-row">
            <div class="info-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.36 12a19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 3.11 1h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.09 8.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 21 16.92z"/>
                </svg>
            </div>
            <div>
                <div class="info-label">Phone</div>
                <div class="info-value">🇪🇬 +20 <?php echo htmlspecialchars($phone); ?></div>
            </div>
        </div>

    </div>

    <a href="logout.php" class="logout-btn">Logout</a>

</div>

</body>
</html>