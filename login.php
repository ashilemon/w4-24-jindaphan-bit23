
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <!-- เพิ่ม Font Awesome สำหรับเรียกใช้ไอคอน -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', 'Prompt', 'Sarabun', sans-serif;
            background: radial-gradient(circle at 20% 20%, #2d1b4e 0%, #120a1f 45%, #0a0612 100%);
            background-attachment: fixed;
            overflow: hidden;
            position: relative;
        }

        /* floating glow decorations */
        body::before, body::after {
            content: "";
            position: fixed;
            width: 300px;
            height: 300px;
            border-radius: 50%;
            filter: blur(80px);
            opacity: 0.35;
            z-index: 0;
        }

        body::before {
            background: #b366ff;
            top: -80px;
            left: -80px;
        }

        body::after {
            background: #6a1fb3;
            bottom: -100px;
            right: -100px;
        }

        .login-card {
            position: relative;
            z-index: 1;
            background: linear-gradient(145deg, rgba(45, 25, 70, 0.85), rgba(18, 10, 31, 0.9));
            border: 1px solid rgba(179, 102, 255, 0.35);
            border-radius: 24px;
            padding: 48px 44px;
            width: 340px;
            max-width: 90vw;
            text-align: center;
            box-shadow:
                0 8px 32px rgba(0, 0, 0, 0.6),
                0 0 40px rgba(153, 51, 255, 0.15),
                inset 0 1px 0 rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(12px);
            animation: floatIn 0.6s ease-out;
        }

        @keyframes floatIn {
            from {
                opacity: 0;
                transform: translateY(20px) scale(0.96);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .profile-icon {
            margin-bottom: 24px;
        }

        .profile-icon i {
            font-size: 4.5rem;
            background: linear-gradient(135deg, #e0b3ff, #b366ff);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            filter: drop-shadow(0 0 16px rgba(179, 102, 255, 0.5));
        }

        .form-group {
            text-align: left;
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-size: 0.85rem;
            font-weight: 500;
            color: #d9b3ff;
            margin-bottom: 6px;
            letter-spacing: 0.02em;
        }

        .form-group input {
            width: 100%;
            padding: 12px 16px;
            border-radius: 12px;
            border: 1px solid rgba(179, 102, 255, 0.3);
            background: rgba(10, 6, 18, 0.6);
            color: #f0e6ff;
            font-size: 0.95rem;
            outline: none;
            transition: all 0.25s ease;
        }

        .form-group input::placeholder {
            color: #8a76a8;
        }

        .form-group input:focus {
            border-color: #b366ff;
            box-shadow: 0 0 0 3px rgba(179, 102, 255, 0.2);
            background: rgba(10, 6, 18, 0.85);
        }

        button[type="submit"] {
            width: 100%;
            margin-top: 8px;
            padding: 12px 0;
            border: none;
            border-radius: 999px;
            font-size: 0.95rem;
            font-weight: 600;
            color: #f0e6ff;
            background: linear-gradient(135deg, #7a2fd6, #b366ff);
            box-shadow: 0 4px 16px rgba(122, 47, 214, 0.5);
            cursor: pointer;
            transition: all 0.25s ease;
        }

        button[type="submit"]:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 22px rgba(179, 102, 255, 0.6);
            background: linear-gradient(135deg, #8e3ff0, #cf8bff);
        }

        button[type="submit"]:active {
            transform: translateY(0);
        }
    </style>
</head>
<body>
    <div class="login-card">
        <!-- ส่วนแสดงไอคอนโปรไฟล์ -->
        <div class="profile-icon">
            <i class="fa-solid fa-circle-user"></i>
        </div>

        <form action="check_login.php" method="post">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" required>
            </div>
            
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>

            <button type="submit">Login</button>
        </form>
    </div>
</body>
</html>