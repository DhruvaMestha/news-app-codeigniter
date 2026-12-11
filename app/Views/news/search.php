<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<h2>Search News</h2>
<form action="<?= site_url('search') ?>" method="get" class="search-form">
    <label for="q">Enter a keyword or category</label>
    <input id="q" name="q" type="search" maxlength="100" value="<?= esc($query) ?>" required>
    <button type="submit">Search</button>
</form>
<?php if ($error): ?>
    <p role="alert"><?= esc($error) ?></p>
<?php elseif ($query !== ''): ?>
    <h3>Results for &quot;<?= esc($query) ?>&quot;</h3>
    <?= $this->include('news/cards') ?>
<?php endif ?>
<?= $this->endSection() ?>
