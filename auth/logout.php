<?php
session_start();

// لو مفيش يوزر مسجّل دخول حوّله للـ login
if (!isset($_SESSION['logged_in_user'])) {
    header("Location: ../auth/login.php");
    exit();
}

// جلب اسم المستخدم
$username = $_SESSION['logged_in_user']['first'] ?? 'User';

// مسح السيشن
session_unset();
session_destroy();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logged Out</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(120deg, #aac2f4a4, #ACB6E5);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            font-family: Arial, sans-serif;
        }
        .logout-box {
            background: white;
            padding: 40px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0px 4px 15px rgba(0,0,0,0.2);
            animation: fadeIn 1s ease-in-out;
        }
        h1 {
            color: #333;
        }
        p {
            color: #555;
            font-size: 1.1em;
        }
        @keyframes fadeIn {
            from {opacity: 0; transform: translateY(-20px);}
            to {opacity: 1; transform: translateY(0);}
        }
    </style>
</head>
<body>

<div class="logout-box">
    <h1>👋 Goodbye, <?= htmlspecialchars($username) ?>!</h1>
    <p>Thank you for visiting. We hope to see you again soon!</p>
    <a href="../auth/login.php" class="btn btn-primary mt-3 me-2">🔑 Login Again</a>
    <a href="../index.php" class="btn btn-secondary mt-3">🏠 Home</a>
</div>


</body>
</html>
