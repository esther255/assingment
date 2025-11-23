<?php
// signup.php
include "conn.php";

$errors = [];
$username = "";
$email = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm_password = $_POST["confirm_password"] ?? "";

    // 1) Empty check
    if ($username === "") {
        $errors["username"] = "Username is required.";
    }

    if ($email === "") {
        $errors["email"] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "Please enter a valid email address.";
    }

    if ($password === "") {
        $errors["password"] = "Password is required.";
    } elseif (strlen($password) < 6) {
        $errors["password"] = "Password must be at least 6 characters.";
    }

    if ($confirm_password === "") {
        $errors["confirm_password"] = "Please confirm your password.";
    } elseif ($password !== $confirm_password) {
        $errors["confirm_password"] = "Passwords do not match.";
    }

    // Only check DB if no validation errors
    if (empty($errors)) {
        // Check if username/email already exist
        $sql = "SELECT id FROM users WHERE username = ? OR email = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "ss", $username, $email);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);

        if (mysqli_stmt_num_rows($stmt) > 0) {
            $errors["general"] = "Username or email is already taken.";
        } else {
            // Insert user
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $sql_insert = "INSERT INTO users (username, email, password, provider)
                           VALUES (?, ?, ?, 'local')";
            $stmt_insert = mysqli_prepare($conn, $sql_insert);
            mysqli_stmt_bind_param($stmt_insert, "sss", $username, $email, $hashed_password);

            if (mysqli_stmt_execute($stmt_insert)) {
                // Auto login after signup
                $_SESSION["user_id"] = mysqli_insert_id($conn);
                $_SESSION["username"] = $username;
                header("Location: dashboard.php");
                exit;
            } else {
                $errors["general"] = "Something went wrong. Please try again.";
            }
        }

        mysqli_stmt_close($stmt);
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>MiniBook - Sign Up</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f2f5;
        }
        .container {
            width: 400px;
            margin: 60px auto;
            padding: 20px;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,.1);
        }
        h2 {
            color: #1877f2;
            text-align: center;
        }
        .error {
            color: red;
            font-size: 14px;
            margin-bottom: 5px;
        }
        input[type=text], input[type=email], input[type=password] {
            width: 100%;
            padding: 10px;
            margin: 6px 0 12px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        button {
            background: #1877f2;
            color: #fff;
            border: none;
            padding: 10px;
            width: 100%;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }
        button:hover {
            opacity: 0.9;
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
    <h2>Create a new account</h2>

    <?php if (!empty($errors["general"])): ?>
        <div class="error"><?php echo $errors["general"]; ?></div>
    <?php endif; ?>

    <form method="post" action="">
        <label>Username</label>
        <?php if (!empty($errors["username"])): ?>
            <div class="error"><?php echo $errors["username"]; ?></div>
        <?php endif; ?>
        <input type="text" name="username" value="<?php echo htmlspecialchars($username); ?>">

        <label>Email</label>
        <?php if (!empty($errors["email"])): ?>
            <div class="error"><?php echo $errors["email"]; ?></div>
        <?php endif; ?>
        <input type="email" name="email" value="<?php echo htmlspecialchars($email); ?>">

        <label>Password</label>
        <?php if (!empty($errors["password"])): ?>
            <div class="error"><?php echo $errors["password"]; ?></div>
        <?php endif; ?>
        <input type="password" name="password">

        <label>Confirm Password</label>
        <?php if (!empty($errors["confirm_password"])): ?>
            <div class="error"><?php echo $errors["confirm_password"]; ?></div>
        <?php endif; ?>
        <input type="password" name="confirm_password">

        <button type="submit">Sign Up</button>
    </form>

    <div class="link">
        Already have an account? <a href="signin.php">Log in</a>
    </div>
</div>
</body>
</html>
