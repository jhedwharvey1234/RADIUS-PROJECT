<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="<?= base_url('public/css/login.css') ?>">
</head>
<body>
    <header>
        <h1>Login</h1>
    </header>
    <div class="container">
        <?php if (session()->getFlashdata('error')): ?>
            <div class="error"><?= session()->getFlashdata('error') ?></div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('success')): ?>
            <div style="color: green;"><?= session()->getFlashdata('success') ?></div>
        <?php endif; ?>
        <form action="<?= site_url('auth/authenticate') ?>" method="post">
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
        </form>
        <p>Don't have an account? <a href="<?= site_url('register') ?>">Register</a></p>
    </div>
</body>
</html>