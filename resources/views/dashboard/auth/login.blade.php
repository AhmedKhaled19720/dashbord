<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Dashboard</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/@lottiefiles/dotlottie-wc@0.8.5/dist/dotlottie-wc.js" type="module"></script>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            height: 100vh;
            overflow: hidden;
            background: #0f0f1e;
            position: relative;
        }

        /* خلفية متحركة بجزيئات */
        .bg-animation {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(125deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
            overflow: hidden;
            z-index: 0;
        }

        .particle {
            position: absolute;
            border-radius: 50%;
            background: rgba(94, 233, 255, 0.15);
            animation: particleFloat 15s infinite ease-in-out;
        }

        .particle:nth-child(1) { width: 80px; height: 80px; top: 20%; left: 10%; animation-delay: 0s; }
        .particle:nth-child(2) { width: 60px; height: 60px; top: 60%; left: 80%; animation-delay: 3s; }
        .particle:nth-child(3) { width: 100px; height: 100px; top: 80%; left: 20%; animation-delay: 6s; }
        .particle:nth-child(4) { width: 70px; height: 70px; top: 30%; left: 70%; animation-delay: 9s; }
        .particle:nth-child(5) { width: 50px; height: 50px; top: 50%; left: 50%; animation-delay: 12s; }

        @keyframes particleFloat {
            0%, 100% { transform: translate(0, 0) scale(1); opacity: 0.3; }
            33% { transform: translate(50px, -50px) scale(1.2); opacity: 0.5; }
            66% { transform: translate(-30px, 40px) scale(0.9); opacity: 0.4; }
        }

        .container {
            position: relative;
            z-index: 1;
            display: flex;
            height: 100vh;
            max-width: 1400px;
            margin: 0 auto;
            padding: 40px;
            gap: 60px;
            align-items: center;
        }

        /* النصف الأيسر - الشخصية */
        .left-side {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            position: relative;
        }

        .glow-effect {
            position: absolute;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(94, 233, 255, 0.15) 0%, transparent 70%);
            border-radius: 50%;
            filter: blur(60px);
            animation: glowPulse 4s ease-in-out infinite;
        }

        @keyframes glowPulse {
            0%, 100% { transform: scale(1); opacity: 0.5; }
            50% { transform: scale(1.1); opacity: 0.8; }
        }

        .character-wrapper {
            position: relative;
            z-index: 2;
            animation: floatCharacter 3.5s ease-in-out infinite;
        }

        @keyframes floatCharacter {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }

        .welcome-content {
            text-align: center;
            margin-top: 40px;
            position: relative;
            z-index: 2;
        }

        .welcome-content h1 {
            font-size: 48px;
            font-weight: 800;
            background: linear-gradient(135deg, #5ee9ff 0%, #b490ff 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 12px;
            letter-spacing: -1px;
        }

        .welcome-content p {
            color: rgba(255, 255, 255, 0.7);
            font-size: 18px;
            font-weight: 400;
        }

        /* النصف الأيمن - الفورم */
        .right-side {
            flex: 0.85;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-card {
            width: 100%;
            max-width: 480px;
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 28px;
            padding: 50px 45px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.3);
            animation: slideInRight 0.8s ease;
        }

        @keyframes slideInRight {
            from { opacity: 0; transform: translateX(80px); }
            to { opacity: 1; transform: translateX(0); }
        }

        .logo-section {
            text-align: center;
            margin-bottom: 35px;
        }

        .logo-section img {
            width: 70px;
            height: 70px;
            border-radius: 16px;
            animation: logoRotate 3s ease-in-out infinite;
        }

        @keyframes logoRotate {
            0%, 100% { transform: rotate(0deg) scale(1); }
            50% { transform: rotate(5deg) scale(1.05); }
        }

        .form-header {
            margin-bottom: 35px;
        }

        .form-header h2 {
            font-size: 32px;
            font-weight: 700;
            color: #ffffff;
            margin-bottom: 8px;
        }

        .form-header p {
            color: rgba(255, 255, 255, 0.6);
            font-size: 15px;
            font-weight: 400;
        }

        .input-field {
            margin-bottom: 24px;
        }

        .input-field label {
            display: block;
            color: rgba(255, 255, 255, 0.8);
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 10px;
            letter-spacing: 0.3px;
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper input {
            width: 100%;
            padding: 16px 20px;
            background: rgba(255, 255, 255, 0.08);
            border: 1.5px solid rgba(255, 255, 255, 0.15);
            border-radius: 14px;
            font-size: 15px;
            color: #ffffff;
            transition: all 0.3s ease;
            font-family: 'Inter', sans-serif;
        }

        .input-wrapper input::placeholder {
            color: rgba(255, 255, 255, 0.4);
        }

        .input-wrapper input:focus {
            outline: none;
            background: rgba(255, 255, 255, 0.12);
            border-color: #5ee9ff;
            box-shadow: 0 0 0 4px rgba(94, 233, 255, 0.1);
            transform: translateY(-2px);
        }

        .remember-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 28px;
        }

        .checkbox-wrapper {
            display: flex;
            align-items: center;
            cursor: pointer;
            user-select: none;
        }

        .checkbox-wrapper input[type="checkbox"] {
            display: none;
        }

        .custom-checkbox {
            width: 20px;
            height: 20px;
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-radius: 6px;
            background: rgba(255, 255, 255, 0.05);
            transition: all 0.3s ease;
            position: relative;
            margin-right: 10px;
        }

        .checkbox-wrapper:hover .custom-checkbox {
            border-color: #5ee9ff;
        }

        .checkbox-wrapper input[type="checkbox"]:checked + .custom-checkbox {
            background: linear-gradient(135deg, #5ee9ff 0%, #b490ff 100%);
            border-color: #5ee9ff;
        }

        .custom-checkbox::after {
            content: "";
            position: absolute;
            left: 6px;
            top: 2px;
            width: 4px;
            height: 9px;
            border: solid white;
            border-width: 0 2px 2px 0;
            transform: rotate(45deg) scale(0);
            transition: transform 0.2s ease;
        }

        .checkbox-wrapper input[type="checkbox"]:checked + .custom-checkbox::after {
            transform: rotate(45deg) scale(1);
        }

        .checkbox-label {
            color: rgba(255, 255, 255, 0.7);
            font-size: 14px;
        }

        .forgot-link {
            color: #5ee9ff;
            font-size: 14px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .forgot-link:hover {
            color: #b490ff;
            text-decoration: underline;
        }

        .error-alert {
            background: rgba(255, 82, 82, 0.15);
            border: 1px solid rgba(255, 82, 82, 0.3);
            border-left: 3px solid #ff5252;
            padding: 14px 18px;
            margin-bottom: 24px;
            border-radius: 12px;
            color: #ff8a8a;
            font-size: 14px;
            font-weight: 500;
            backdrop-filter: blur(10px);
        }

        .submit-btn {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, #5ee9ff 0%, #b490ff 100%);
            color: #ffffff;
            border: none;
            border-radius: 14px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 10px 30px rgba(94, 233, 255, 0.3);
            position: relative;
            overflow: hidden;
            font-family: 'Inter', sans-serif;
        }

        .submit-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.6s;
        }

        .submit-btn:hover::before {
            left: 100%;
        }

        .submit-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 40px rgba(94, 233, 255, 0.5);
        }

        .submit-btn:active {
            transform: translateY(-1px);
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .container {
                flex-direction: column;
                padding: 30px;
                gap: 40px;
            }

            .left-side {
                flex: 0.6;
            }

            .character-wrapper dotlottie-wc {
                width: 280px !important;
                height: 280px !important;
            }

            .welcome-content h1 {
                font-size: 36px;
            }

            .welcome-content p {
                font-size: 16px;
            }

            .right-side {
                flex: 1;
            }

            .login-card {
                padding: 40px 35px;
            }
        }

        @media (max-width: 768px) {
            .container {
                padding: 20px;
            }

            .left-side {
                display: none;
            }

            .login-card {
                max-width: 100%;
                padding: 35px 25px;
            }

            .form-header h2 {
                font-size: 26px;
            }

            .remember-row {
                flex-direction: column;
                align-items: flex-start;
                gap: 12px;
            }

            .forgot-link {
                margin-left: 0;
            }
        }
    </style>
</head>

<body>

<div class="bg-animation">
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
</div>

<div class="container">
    <!-- النصف الأيسر - الشخصية -->
    <div class="left-side">
        <div class="glow-effect"></div>

        <div class="character-wrapper">
            <dotlottie-wc
                src="https://lottie.host/d039ebb7-d8eb-4626-abd3-7cb792fb5b57/u8cpSZ2nZJ.lottie"
                style="width: 400px; height: 400px;"
                autoplay
                loop>
            </dotlottie-wc>
        </div>

        <div class="welcome-content">
            <h1>Welcome Back!</h1>
            <p>Sign in to continue to your dashboard</p>
        </div>
    </div>

    <!-- النصف الأيمن - الفورم -->
    <div class="right-side">
        <div class="login-card">
            <div class="logo-section">
                <img src="https://via.placeholder.com/70/5ee9ff/ffffff?text=Logo" alt="Logo">
            </div>

            <div class="form-header">
                <h2>Sign In</h2>
                <p>Enter your credentials to access your account</p>
            </div>

            <form method="POST" action="{{ route('dashboard.login.submit') }}">
                @csrf
                <div class="error-alert" style="display: none;">
                    Invalid credentials. Please try again.
                </div>

                <div class="input-field">
                    <label>Email, Phone, or Code</label>
                    <div class="input-wrapper">
                        <input type="text" name="login" placeholder="Enter your login" required autofocus>
                    </div>
                </div>

                <div class="input-field">
                    <label>Password</label>
                    <div class="input-wrapper">
                        <input type="password" name="password" placeholder="Enter your password" required>
                    </div>
                </div>

                <div class="remember-row">
                    <label class="checkbox-wrapper">
                        <input type="checkbox" name="remember">
                        <span class="custom-checkbox"></span>
                        <span class="checkbox-label">Remember me</span>
                    </label>
                    <a href="#" class="forgot-link">Forgot Password?</a>
                </div>

                <button type="submit" class="submit-btn">Sign In to Dashboard</button>
            </form>
        </div>
    </div>
</div>

</body>
</html>
