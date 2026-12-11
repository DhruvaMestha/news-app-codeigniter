<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<h2>Publish News</h2>
<?php foreach ($errors as $error): ?>
    <p role="alert"><?= esc($error) ?></p>
<?php endforeach ?>
<form action="<?= site_url('publish') ?>" method="post" class="publish-form">
    <?= csrf_field() ?>
    <label for="title">Title</label>
    <input id="title" name="title" maxlength="255" value="<?= esc($data['title'] ?? '') ?>" required>
    <label for="category">Category</label>
    <select id="category" name="category" required>
        <?php foreach ($categories as $slug => $name): ?>
            <option value="<?= esc($slug) ?>" <?= ($data['category'] ?? '') === $slug ? 'selected' : '' ?>><?= esc($name) ?></option>
        <?php endforeach ?>
    </select>
    <label for="summary">Short summary</label>
    <textarea id="summary" name="summary" rows="2" maxlength="500" required><?= esc($data['summary'] ?? '') ?></textarea>
    <label for="body">News content</label>
    <textarea id="body" name="body" rows="8" maxlength="10000" required><?= esc($data['body'] ?? '') ?></textarea>
    <label for="image">Choose an illustration</label>
    <select id="image" name="image" required>
        <?php foreach ($images as $file => $label): ?>
            <option value="<?= esc($file) ?>" <?= ($data['image'] ?? '') === $file ? 'selected' : '' ?>><?= esc($label) ?></option>
        <?php endforeach ?>
    </select>
    <button type="submit">Publish News</button>
</form>
<?= $this->endSection() ?>
