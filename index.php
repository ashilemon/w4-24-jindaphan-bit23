<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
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

        /* floating sparkle decorations */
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

        .card {
            position: relative;
            z-index: 1;
            background: linear-gradient(145deg, rgba(45, 25, 70, 0.85), rgba(18, 10, 31, 0.9));
            border: 1px solid rgba(179, 102, 255, 0.35);
            border-radius: 24px;
            padding: 48px 56px;
            text-align: center;
            box-shadow:
                0 8px 32px rgba(0, 0, 0, 0.6),
                0 0 40px rgba(153, 51, 255, 0.15),
                inset 0 1px 0 rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(12px);
            animation: floatIn 0.6s ease-out;
            max-width: 90vw;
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

        .card h2 {
            font-size: 1.6rem;
            font-weight: 600;
            background: linear-gradient(90deg, #e0b3ff, #b366ff, #ffb3e6);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            margin-bottom: 8px;
        }

        .card h2::before {
            content: "🌙 ";
        }

        .card h2::after {
            content: " ✨";
        }

        .logout-btn {
            display: inline-block;
            margin-top: 24px;
            padding: 10px 28px;
            border-radius: 999px;
            text-decoration: none;
            font-size: 0.95rem;
            font-weight: 500;
            color: #f0e6ff;
            background: linear-gradient(135deg, #7a2fd6, #b366ff);
            box-shadow: 0 4px 16px rgba(122, 47, 214, 0.5);
            transition: all 0.25s ease;
        }

        .logout-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 22px rgba(179, 102, 255, 0.6);
            background: linear-gradient(135deg, #8e3ff0, #cf8bff);
        }

        .logout-btn:active {
            transform: translateY(0);
        }
    </style>
</head>
<body>
    <?php
        session_start();
        if(!isset($_SESSION["username"])){
            header("location:login.php");
            exit;
        }
    ?>

    <div class="card">
        <h2>สวัสดี คุณ <?=$_SESSION["username"]?></h2>
        <a href="logout.php" class="logout-btn">ออกจากระบบ</a>
    </div>