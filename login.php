<?php
session_start();
if (isset($_SESSION['email_login']) && isset($_SESSION['pass_login'])) {
    header("Location:profile.php");
}
$emailErr = $email = $passErr = $phoneErr = $phone = "";
if ($_SERVER['REQUEST_METHOD'] == "POST") {

    $email = $_POST['email'];
    $password = $_POST['pass'];
    $phone = $_POST['phone'];

    if (empty($email)) {
        $emailErr = "Enter Email";
    } else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $emailErr = "Enter Valid Email";
    }

    if (empty($password)) {
        $passErr = "Enter Password";
    } else if (!preg_match("/^[A-Z][!@#$%^&*()_+].*[0-9]$/", $password)) {
        $passErr = "Weak password: Start With Capital, End With Number";
    }

    if (empty($phone)) {
        $phoneErr = "Enter Phone Number";
    } else if (!preg_match("/^[0-9]{11}$/", $phone)) {
        $phoneErr = "Enter Valid 11-digit Phone Number";
    }

    if (empty($emailErr) && empty($passErr) && empty($phoneErr)) {
        if ($email == "ahmed@gmail.com" && $password == "A@ahmed5" && $phone == "01551442474") {
            $_SESSION['email_login'] = $email;
            $_SESSION['pass_login'] = $password;
            $_SESSION['phone_login'] = $phone;
            header("Location:profile.php");
        } else {
            $_SESSION['massage'] = "Your Account Not In";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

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
            top: -120px;
            left: -120px;
            width: 400px;
            height: 400px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(24, 95, 165, 0.35) 0%, transparent 70%);
            pointer-events: none;
        }

        body::after {
            content: '';
            position: fixed;
            bottom: -100px;
            right: -100px;
            width: 350px;
            height: 350px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(40, 167, 69, 0.2) 0%, transparent 70%);
            pointer-events: none;
        }

        .card {
            background: rgba(255, 255, 255, 0.04);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 24px;
            padding: 2.5rem 2rem;
            width: 100%;
            max-width: 420px;
            position: relative;
            z-index: 1;
            animation: fadeUp 0.5s ease both;
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(24px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .logo {
            width: 52px;
            height: 52px;
            border-radius: 14px;
            background: linear-gradient(135deg, #185FA5, #28a745);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.5rem;
        }

        .logo svg {
            width: 26px;
            height: 26px;
        }

        h2 {
            font-size: 22px;
            font-weight: 600;
            color: #f0f4f8;
            margin-bottom: 4px;
        }

        .sub {
            font-size: 13px;
            color: #6b7a99;
            margin-bottom: 2rem;
        }

        .alert-box {
            background: rgba(220, 53, 69, 0.15);
            border: 1px solid rgba(220, 53, 69, 0.3);
            border-radius: 10px;
            padding: 10px 14px;
            margin-bottom: 1.25rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        .alert-box span {
            font-size: 13px;
            color: #ff6b6b;
        }

        .alert-close {
            background: none;
            border: none;
            color: #ff6b6b;
            font-size: 18px;
            cursor: pointer;
            line-height: 1;
        }

        .field {
            margin-bottom: 1.1rem;
        }

        label {
            display: block;
            font-size: 11px;
            font-weight: 500;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            color: #6b7a99;
            margin-bottom: 6px;
        }

        .input-wrap {
            position: relative;
        }

        .input-icon {
            position: absolute;
            right: 13px;
            top: 50%;
            transform: translateY(-50%);
            width: 16px;
            height: 16px;
            color: #4a5568;
            pointer-events: none;
        }

        /* Phone flag prefix */
        .phone-wrap {
            display: flex;
            gap: 8px;
        }

        .phone-prefix {
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 0 12px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            color: #e2e8f0;
            font-size: 14px;
            white-space: nowrap;
            user-select: none;
        }

        .phone-wrap input[type="text"] {
            flex: 1;
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 11px 40px 11px 14px;
            font-size: 14px;
            font-family: 'Sora', sans-serif;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            color: #e2e8f0;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s, background 0.2s;
        }

        input[type="text"]:focus,
        input[type="password"]:focus {
            border-color: #185FA5;
            box-shadow: 0 0 0 3px rgba(24, 95, 165, 0.2);
            background: rgba(255, 255, 255, 0.07);
        }

        input[type="text"]::placeholder,
        input[type="password"]::placeholder {
            color: #3d4a63;
        }

        .err {
            font-size: 12px;
            color: #ff6b6b;
            margin-top: 5px;
            min-height: 16px;
            display: block;
        }

        /* Divider */
        .divider {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 0.5rem 0 1rem;
        }

        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: rgba(255, 255, 255, 0.07);
        }

        .divider span {
            font-size: 11px;
            color: #3d4a63;
            letter-spacing: 1px;
        }

        input[type="submit"] {
            width: 100%;
            padding: 12px;
            margin-top: 0.5rem;
            font-size: 15px;
            font-weight: 500;
            font-family: 'Sora', sans-serif;
            border: none;
            border-radius: 10px;
            background: linear-gradient(135deg, #185FA5, #0d9448);
            color: #fff;
            cursor: pointer;
            transition: opacity 0.2s, transform 0.15s;
            letter-spacing: 0.3px;
        }

        input[type="submit"]:hover {
            opacity: 0.88;
        }

        input[type="submit"]:active {
            transform: scale(0.98);
        }
    </style>
</head>

<body>

    <div class="card">

        <div class="logo">
            <svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12z" />
                <path d="M3 21.6c0-4.97 4.03-9 9-9s9 4.03 9 9" />
            </svg>
        </div>

        <h2>Welcome Back</h2>
        <p class="sub">Sign in to continue</p>

        <?php if (isset($_SESSION['massage'])): ?>
            <div class="alert-box" id="alertBox">
                <span><?php echo $_SESSION['massage']; ?></span>
                <button class="alert-close" onclick="document.getElementById('alertBox').remove()">×</button>
            </div>
        <?php unset($_SESSION['massage']);
        endif; ?>

        <form action="login.php" method="post">

            <!-- Email -->
            <div class="field">
                <label>Email</label>
                <div class="input-wrap">
                    <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="2" y="4" width="20" height="16" rx="2" />
                        <path d="m2 7 10 7 10-7" />
                    </svg>
                    <input type="text" name="email" value="<?php echo htmlspecialchars($email) ?>" placeholder="example@email.com">
                </div>
                <span class="err"><?php echo $emailErr; ?></span>
            </div>

            <!-- Password -->
            <div class="field">
                <label>Password</label>
                <div class="input-wrap">
                    <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="11" width="18" height="11" rx="2" />
                        <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                    </svg>
                    <input type="password" name="pass" placeholder="••••••••">
                </div>
                <span class="err"><?php echo $passErr; ?></span>
            </div>

            <div class="divider"><span>MORE INFO</span></div>

            <!-- Phone -->
            <div class="field">
                <label>Phone Number</label>
                <div class="phone-wrap">
                    <div class="phone-prefix">🇪🇬 +20</div>
                    <div class="input-wrap" style="flex:1; position:relative;">
                        <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.36 12a19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 3.11 1h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.09 8.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 21 16.92z" />
                        </svg>
                        <input type="text" name="phone" value="<?php echo htmlspecialchars($phone) ?>" placeholder="01" maxlength="11">
                    </div>
                </div>
                <span class="err"><?php echo $phoneErr; ?></span>
            </div>

            <input type="submit" value="Login">

        </form>
    </div>

</body>

</html>