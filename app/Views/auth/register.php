<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<section class="login-box">
    <h2>Register</h2>
    <?php foreach ($errors as $error): ?>
        <p role="alert"><?= esc($error) ?></p>
    <?php endforeach ?>
    <form action="<?= site_url('register') ?>" method="post">
        <?= csrf_field() ?>
        <label for="username">Username</label>
        <input id="username" name="username" value="<?= esc($username) ?>" minlength="3" maxlength="50" pattern="[A-Za-z0-9]+" autocomplete="username" required>
        <p>Use 3–50 letters or numbers.</p>
        <label for="password">Password</label>
        <input id="password" name="password" type="password" minlength="8" maxlength="72" autocomplete="new-password" required>
        <p>Use at least 8 characters.</p>
        <label for="confirm_password">Confirm password</label>
        <input id="confirm_password" name="confirm_password" type="password" minlength="8" maxlength="72" autocomplete="new-password" required>
        <button type="submit">Register</button>
    </form>
    <p>Already registered? <a href="<?= site_url('login') ?>">Login</a></p>
</section>
<?= $this->endSection() ?>
