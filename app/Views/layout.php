<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title) ?> - News Portal</title>
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
</head>
<body>
<header>
    <h1>News Portal</h1>
    <nav aria-label="Main navigation">
        <a href="<?= site_url('/') ?>">Home</a>
        <a href="<?= site_url('category/sports') ?>">Sports</a>
        <a href="<?= site_url('category/entertainment') ?>">Entertainment</a>
        <a href="<?= site_url('category/world') ?>">Across the World</a>
        <a href="<?= site_url('search') ?>">Search</a>
        <?php if (session()->has('user_id')): ?>
            <a href="<?= site_url('publish') ?>">Publish News</a>
            <form action="<?= site_url('logout') ?>" method="post" class="logout">
                <?= csrf_field() ?>
                <button type="submit">Logout</button>
            </form>
        <?php else: ?>
            <a href="<?= site_url('login') ?>">Login</a>
        <?php endif ?>
    </nav>
</header>
<main>
    <?php if (session()->has('user_id')): ?>
        <p>Welcome, <?= esc(session('username')) ?>.</p>
    <?php endif ?>
    <?= $this->renderSection('content') ?>
</main>
<footer>News Portal | Sample stories for a student project</footer>
</body>
</html>
