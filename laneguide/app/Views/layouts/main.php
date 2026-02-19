<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'Lane Guide') ?></title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>

<header class="site-header">
    <div class="container">
        <a href="/" class="logo">
            <span class="logo-lg">Lane</span><span class="logo-sm">Guide</span>
        </a>
        <nav class="main-nav">
            <?php if (isLoggedIn()): ?>
                <span class="nav-user">Welcome, <?= htmlspecialchars(auth()['first_name']) ?></span>
                <a href="/search" class="btn btn-outline">Search Toolbox</a>
                <a href="/account" class="btn btn-outline">My Account</a>
                <a href="/logout" class="btn btn-ghost">Logout</a>
            <?php else: ?>
                <a href="/login" class="btn btn-outline">Login</a>
                <a href="/register" class="btn btn-primary">Subscribe</a>
            <?php endif; ?>
        </nav>
    </div>
</header>

<main class="main-content">
    <div class="container">

        <?php if ($msg = flash('success')): ?>
            <div class="alert alert-success"><?= htmlspecialchars($msg) ?></div>
        <?php endif; ?>

        <?php if ($msg = flash('error')): ?>
            <div class="alert alert-error"><?= $msg /* may contain safe HTML like <br> */ ?></div>
        <?php endif; ?>

        <?= $content ?>

    </div>
</main>

<footer class="site-footer">
    <div class="container">
        <p>&copy; <?= date('Y') ?> Lane Guide &mdash; Since 1957. All rights reserved.</p>
        <nav class="footer-nav">
            <a href="/about">About</a>
            <a href="/products">Pricing</a>
            <a href="/contact">Contact</a>
        </nav>
    </div>
</footer>

</body>
</html>
