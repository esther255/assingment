<?php
session_start();
require_once 'init.php';
require_once 'config.php';
require_once 'functions.php';

$errors = [];

// Attempt auto-login via cookie first
if (login_via_cookie($conn)) {
    header('Location: employees/index.php');
    exit;
}

// Handle form POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identifier = trim($_POST['identifier'] ?? '');
    $password = $_POST['password'] ?? '';
    $remember = isset($_POST['remember']);

    if ($identifier === '' || $password === '') {
        $errors[] = 'Enter username/email and password';
    } else {
        $sql = "SELECT id, username, password FROM users WHERE username=? OR email=? LIMIT 1";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, 'ss', $identifier, $identifier);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($res);

        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true); // prevent session fixation
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];

            if ($remember) {
                remember_login($conn, $user['id']);
            }

            header('Location: employees/index.php');
            exit;
        } else {
            $errors[] = 'Invalid credentials';
        }
    }
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Login</title>
</head>
<body>
<h2>Login</h2>

<?php foreach ($errors as $err) echo '<p style="color:red;">'.e($err).'</p>'; ?>

<form method="post" autocomplete="off">
    <label>Username or Email<br>
        <input name="identifier" value="<?php echo e($_POST['identifier'] ?? ''); ?>" required>
    </label><br>
    <label>Password<br>
        <input name="password" type="password" required>
    </label><br>
    <label><input type="checkbox" name="remember"> Remember Me (30 Days)</label><br>
    <button type="submit">Login</button>
</form>

<p><a href="signup.php">Register</a></p>
</body>
</html>
