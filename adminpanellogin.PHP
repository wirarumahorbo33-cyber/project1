<?php
// Proses login
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = $_POST['username'];
    $password = $_POST['password'];

    // Contoh login statis (bisa diganti database)
    if ($username === "admin" && $password === "admin123") {
        $_SESSION['login'] = true;
        header("Location: panelsharing.php");
        exit;
    } else {
        $error = "Username atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel Login</title>

    <style>
        body {
            margin: 0;
            padding: 0;
            background: #320099;
            font-family: Arial, sans-serif;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-box {
            background: white;
            width: 350px;
            padding: 25px 30px;
            border-radius: 7px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.15);
            text-align: left;
        }

        .login-box h2 {
            text-align: center;
            font-size: 15px;
            margin-bottom: 18px;
            color: #333;
            font-weight: 600;
        }

        label {
            font-size: 11px;
            color: #444;
        }

        .input-field {
            width: 100%;
            margin-top: 3px;
            margin-bottom: 12px;
        }

        .input-field input {
            width: 100%;
            padding: 7px;
            border: 1px solid #dcdcdc;
            border-radius: 4px;
            font-size: 12px;
        }

        .btn {
            width: 100%;
            padding: 8px;
            background: #6600ff; 
            color: white;
            border: none;
            border-radius: 4px;
            margin-top: 5px;
            cursor: pointer;
            font-size: 12px;
        }

        .btn:hover {
            opacity: 0.9;
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 8px;
            font-size: 10px;
            text-decoration: none;
            color: #666;
        }

        .back-link:hover {
            text-decoration: underline;
        }

        @media (max-width: 768px) {
            .login-box {
                width: 80%;
                padding: 22px 25px;
            }

            .login-box h2 {
                font-size: 14px;
            }
        }

        @media (max-width: 500px) {
            body {
                padding: 20px;
                height: auto; 
                align-items: flex-start;
            }

            .login-box {
                width: 100%;
                padding: 20px;
            }

            .input-field input {
                font-size: 11px;
                padding: 6px;
            }

            .btn {
                font-size: 11px;
                padding: 7px;
            }

            .back-link {
                font-size: 9px;
            }
        }

        @media (max-width: 360px) {
            .login-box {
                padding: 15px;
            }

            .login-box h2 {
                font-size: 13px;
            }

            label {
                font-size: 10px;
            }

            .input-field input {
                font-size: 10px;
            }

            .btn {
                font-size: 10px;
            }
        }
    </style>
</head>

<body>

<div class="login-box">
    <h2>Admin Panel Login</h2>

    <?php if (isset($error)) : ?>
        <p style="color:red; font-size:12px; text-align:center;"><?= $error ?></p>
    <?php endif; ?>

    <form method="POST" action="">
        <label>Username</label>
        <div class="input-field">
            <input type="text" name="username" placeholder="admin" required>
        </div>

        <label>Password</label>
        <div class="input-field">
            <input type="password" name="password" placeholder="•••••••" required>
        </div>

        <button type="submit" class="btn">Masuk</button>
    </form>

    <a href="home.php" class="back-link">← Kembali ke Halaman Utama</a>
</div>

</body>
</html>
