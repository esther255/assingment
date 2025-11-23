<?php
session_start();
include "conn.php";  // contains $con

// Fake Google user data (replace with real OAuth later)
$googleEmail = "googleuser@example.com";
$googleUsername = "google_user";

// Check if Google account already exists
$sql = "SELECT id, username FROM users WHERE email = ? AND provider = 'google' LIMIT 1";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "s", $googleEmail);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if ($row = mysqli_fetch_assoc($result)) {
    // Existing Google user
    $_SESSION["user_id"] = $row["id"];
    $_SESSION["username"] = $row["username"];

    echo "Existing Google user logged in. Redirecting...";
} else {
    // Create new Google user
    $fakePassword = password_hash("google_login", PASSWORD_DEFAULT);

    $insert = "INSERT INTO users (username, email, password, provider)
               VALUES (?, ?, ?, 'google')";
    $stmt2 = mysqli_prepare($con, $insert);
    mysqli_stmt_bind_param($stmt2, "sss", $googleUsername, $googleEmail, $fakePassword);

    if (mysqli_stmt_execute($stmt2)) {
        $_SESSION["user_id"] = mysqli_insert_id($conn);
        $_SESSION["username"] = $googleUsername;
        echo "New Google user created. Redirecting...";
    } else {
        echo "Error inserting Google user: " . mysqli_error($conn);
        exit();
    }
}

// Redirect to dashboard
header("refresh:2; url=dashboard.php");
exit();
