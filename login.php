<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - AIIMS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            background: #f8f9fa;
        }
        .login-container {
            max-width: 400px;
            margin: 60px auto;
            padding: 30px 25px;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }
        .login-title {
            margin-bottom: 25px;
            font-weight: 600;
            color: #007bff;
        }
    </style>
</head>
<body>
<div class="login-container">
    <h3 class="login-title text-center">AIIMS Login</h3>
    <?php if(isset($error)): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>
    <form method="post" action="<?php echo base_url('login_submit'); ?>">
        <div class="form-group">
            <label for="username">Email</label>
            <input type="text" class="form-control" id="email_id" name="email_id" required autofocus>
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" class="form-control" id="password" name="password" required>
        </div>
        <button type="submit" class="btn btn-primary btn-block">Login</button>
        <div class="mt-3 text-center">
            <a href="#">Forgot password?</a>
        </div>
    </form>
</div>
