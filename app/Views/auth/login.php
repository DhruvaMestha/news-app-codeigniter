<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<section class="login-box">
    <h2>Login</h2>
    <?php if (session()->getFlashdata('success')): ?>
        <p role="status"><?= esc(session()->getFlashdata('success')) ?></p>
    <?php endif ?>
    <?php if (session()->getFlashdata('error')): ?>
        <p role="alert"><?= esc(session()->getFlashdata('error')) ?></p>
    <?php endif ?>
    <form action="<?= site_url('login') ?>" method="post">
        <?= csrf_field() ?>
        <label for="username">Username</label>
        <input id="username" name="username" maxlength="50" autocomplete="username" required>
        <label for="password">Password</label>
        <input id="password" name="password" type="password" maxlength="200" autocomplete="current-password" required>
        <button type="submit">Login</button>
    </form>
    <p>New here? <a href="<?= site_url('register') ?>">Register</a></p>
    <p><a href="<?= site_url('/') ?>">Continue reading news</a></p>
</section>
<?= $this->endSection() ?>
