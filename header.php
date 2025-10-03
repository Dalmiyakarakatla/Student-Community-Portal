<?php if(!isset($_SESSION)) session_start(); ?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>StudentHub</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/styles.css">
  <style>
    body {
      background: url("assets/images/img.jpg") no-repeat center center fixed;
      background-size: cover;
      color: black; /* make text readable */
    }
  </style>
</head>
<body>
<nav class="navbar navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="index.php">StudentHub</a>
    <div>
      <?php if(isset($_SESSION['user_id'])): ?>
        <a class="btn btn-light" href="new_post.php">New Post</a>
        <a class="btn btn-danger" href="logout.php">Logout</a>
      <?php else: ?>
        <a class="btn btn-light" href="login.php">Login</a>
        <a class="btn btn-primary" href="register.php">Register</a>
      <?php endif; ?>
    </div>
  </div>
</nav>
<div class="container mt-4">
