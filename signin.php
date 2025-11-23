<?php
// signin.php
include"conn.php";

$errors = [];
$identifier = ""; // username or email

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $identifier = trim($_POST["identifier"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($identifier === "") {
        $errors["identifier"] = "Username or email is required.";
    }
    if ($password === "") {
        $errors["password"] = "Password is required.";
    }

    if (empty($errors)) {
        $sql = "SELECT id, username, email, password FROM users
                WHERE username = ? OR email = ? LIMIT 1";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "ss", $identifier, $identifier);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if ($row = mysqli_fetch_assoc($result)) {
            // User found
            if (password_verify($password, $row["password"])) {
                // Correct password
                $_SESSION["user_id"] = $row["id"];
                $_SESSION["username"] = $row["username"];
                header("Location: dashboard.php");
                exit;
            } else {
                $errors["general"] = "Wrong password.";
            }
        } else {
            $errors["general"] = "Account not found.";
        }

        mysqli_stmt_close($stmt);
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>MiniBook - Sign In</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f2f5;
        }
        .container {
            width: 380px;
            margin: 80px auto;
            padding: 20px;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,.1);
        }
        h2 {
            text-align: center;
            color: #1877f2;
        }
        .error {
            color: red;
            font-size: 14px;
            margin-bottom: 5px;
        }
        input[type=text], input[type=password] {
            width: 100%;
            padding: 10px;
            margin: 6px 0 12px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        button {
            border: none;
            padding: 10px;
            width: 100%;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }
        .btn-login {
            background: #1877f2;
            color: #fff;
            margin-bottom: 10px;
        }
        .btn-google {
            background: #eee;
        }
        .link {
            text-align: center;
            margin-top: 10px;
        }
        a { color: #1877f2; text-decoration: none; }
    </style>
</head>
<body>
<div class="container">
    <h2>Login to MiniBook</h2>

    <?php if (!empty($errors["general"])): ?>
        <div class="error"><?php echo $errors["general"]; ?></div>
    <?php endif; ?>

    <form method="post" action="">
        <label>Username or Email</label>
        <?php if (!empty($errors["identifier"])): ?>
            <div class="error"><?php echo $errors["identifier"]; ?></div>
        <?php endif; ?>
        <input type="text" name="identifier" value="<?php echo htmlspecialchars($identifier); ?>">

        <label>Password</label>
        <?php if (!empty($errors["password"])): ?>
            <div class="error"><?php echo $errors["password"]; ?></div>
        <?php endif; ?>
        <input type="password" name="password">

        <button class="btn-login" type="submit">Login</button>
    </form>

    <!-- Google login simulation -->
    <form method="post" action="google_login.php">
        <button class="btn-google" type="submit">Login with Google</button>
    </form>

    <div class="link">
        Don't have an account? <a href="signup.php">Create new account</a>
    </div>
</div>
</body>
</html>

