<!DOCTYPE html>
<html>
<head>
    <title>MiniBook Homepage UI</title>
    <style>
        body {
            margin: 0;
            background: #18191a;
            color: white;
            font-family: Arial, sans-serif;
        }

        /* Top navigation */
        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #242526;
            padding: 10px 20px;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            border-bottom: 1px solid #3A3B3C;
        }

        .top-left input {
            background: #3A3B3C;
            border: none;
            padding: 8px 15px;
            width: 220px;
            border-radius: 20px;
            color: white;
        }

        .top-center .nav-icon {
            margin: 0 25px;
            font-size: 22px;
            cursor: pointer;
        }

        .top-right .circle {
            width: 40px;
            height: 40px;
            background: #3A3B3C;
            border-radius: 50%;
            display: inline-block;
            margin-left: 15px;
        }

        /* Left sidebar */
        .left-sidebar {
            width: 260px;
            background: #242526;
            position: fixed;
            top: 60px;
            left: 0;
            height: 100%;
            padding-top: 10px;
        }

        .left-sidebar a {
            text-decoration: none;
            color: white;
            display: block;
            padding: 14px 20px;
            font-size: 17px;
        }

        .left-sidebar a:hover {
            background: #3A3B3C;
        }

        /* Center feed */
        .main-feed {
            width: 50%;
            margin-left: 300px;
            margin-top: 80px;
        }

        .story-section {
            display: flex;
            overflow-x: auto;
            gap: 10px;
            margin-bottom: 20px;
        }

        .story {
            width: 130px;
            height: 220px;
            background: #3A3B3C;
            border-radius: 15px;
            flex-shrink: 0;
        }

        .post {
            background: #242526;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        /* Right sidebar */
        .right-sidebar {
            width: 250px;
            position: fixed;
            right: 0;
            top: 60px;
            padding: 10px;
        }

        .ad-box, .friend-box {
            background: #242526;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
        }
    </style>
</head>

<body>

<!-- TOP BAR -->
<div class="topbar">
    <div class="top-left">
        <h2 style="display:inline; margin-right:15px;">📘</h2>
        <input type="text" placeholder="Search MiniBook">
    </div>

    <div class="top-center">
        <span class="nav-icon">🏠</span>
        <span class="nav-icon">🎥</span>
        <span class="nav-icon">🛒</span>
        <span class="nav-icon">👥</span>
    </div>

    <div class="top-right">
        <div class="circle"></div>
        <div class="circle"></div>
        <div class="circle"></div>
        <div class="circle"></div>
    </div>
</div>

<!-- LEFT SIDEBAR -->
<div class="left-sidebar">
    <a href="#">👤 Profile</a>
    <a href="#">Meta AI</a>
    <a href="#">Friends</a>
    <a href="Dashboard.php">Dashboard</a>
    <a href="#">Memories</a>
    <a href="#">Saved</a>
    <a href="#">Groups</a>
    <a href="#">Marketplace</a>
</div>

<!-- MAIN FEED -->
<div class="main-feed">

    <div class="story-section">
        <div class="story"></div>
        <div class="story"></div>
        <div class="story"></div>
        <div class="story"></div>
    </div>

    <div class="post">
        <h3>What's on your mind?</h3>
        <p>Start posting your thoughts...</p>
    </div>

    <div class="post">
        <h3>Welcome to MiniBook 🎉</h3>
        <p>This is a fully styled homepage interface.</p>
    </div>
</div>

<!-- RIGHT SIDEBAR -->
<div class="right-sidebar">
    <div class="ad-box">
        <h3>Sponsored</h3>
        <p>Advert 1</p>
    </div>

    <div class="friend-box">
        <h3>Friend Requests</h3>
        <p>Clarisse • 1 mutual friend</p>
    </div>
</div>

</body>
</html>
<?php

session_start();

session_destroy();

header("Location: login.php");

exit();
?>

