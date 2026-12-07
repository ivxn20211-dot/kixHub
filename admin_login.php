<?php
session_start();

$admin_user = 'admin_kixhub';
$admin_pass_hash = '$2y$12$An7djIMPqo3pvaeLKSSWmu7fs6G78jGmi6D4f7.9uNV5NpRWH6R4u';

// Si se solicita cerrar sesión mediante POST o ?logout=1
if (
    ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['logout'])) ||
    (isset($_GET['logout']) && $_GET['logout'] === '1')
) {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'],
            $params['domain'],
            $params['secure'],
            $params['httponly']
        );
    }
    session_destroy();
    header('Location: admin_login.php');
    exit();
}

// Si ya tiene sesión activa, redirigir directo al panel de productos
if (!empty($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header('Location: admin_productos.php');
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = trim($_POST['usuario'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($usuario === $admin_user && password_verify($password, $admin_pass_hash)) {
        session_regenerate_id(true);
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_user'] = $usuario;
        header('Location: admin_productos.php');
        exit();
    } else {
        $error = 'Invalid credentials.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KixHub Admin Login</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 380px;
            margin: 80px auto;
            padding: 20px;
            background-color: #f7f7f7;
            color: #111;
        }
        .login-box {
            background: #fff;
            padding: 24px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
        }
        h2 {
            margin-top: 0;
            margin-bottom: 18px;
        }
        label {
            display: block;
            font-size: 14px;
            margin-bottom: 4px;
        }
        input {
            width: 100%;
            padding: 10px;
            margin-bottom: 14px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }
        .btn-login {
            width: 100%;
            padding: 11px;
            background: #111;
            color: #fff;
            border: none;
            border-radius: 4px;
            font-size: 15px;
            cursor: pointer;
        }
        .btn-login:hover {
            background: #333;
        }
        .error {
            color: #c62828;
            background: #fdecea;
            padding: 10px;
            border-radius: 4px;
            margin-bottom: 14px;
            font-size: 14px;
        }
        .logout-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 16px;
            padding-bottom: 12px;
            border-bottom: 1px solid #eee;
        }
        .btn-logout {
            padding: 7px 12px;
            background: #d32f2f;
            color: #fff;
            border: none;
            border-radius: 4px;
            font-size: 13px;
            cursor: pointer;
        }
        .btn-logout:hover {
            background: #b71c1c;
        }
        .back-link {
            display: inline-block;
            margin-top: 14px;
            font-size: 13px;
            color: #555;
            text-decoration: none;
        }
        .back-link:hover {
            color: #111;
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="login-box">
        <?php if (!empty($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true): ?>
            <div class="logout-bar">
                <span>Active session: <strong><?php echo htmlspecialchars($_SESSION['admin_user'] ?? 'Admin'); ?></strong></span>
                <form method="POST" style="margin: 0;">
                    <button type="submit" name="logout" value="1" class="btn-logout">Logout</button>
                </form>
            </div>
            <a href="admin_productos.php" class="btn-login" style="display:block; text-align:center; text-decoration:none;">Go to Products</a>
        <?php else: ?>
            <h2>KixHub Admin</h2>
            <?php if ($error): ?>
                <div class="error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            <form method="POST">
                <label for="usuario">Username</label>
                <input type="text" id="usuario" name="usuario" required autocomplete="username">

                <label for="password">Password</label>
                <input type="password" id="password" name="password" required autocomplete="current-password">

                <button type="submit" class="btn-login">Sign In</button>
            </form>
        <?php endif; ?>

        <a href="index.php" class="back-link">&larr; Back to store</a>
    </div>
</body>
</html>