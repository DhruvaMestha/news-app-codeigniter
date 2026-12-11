<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<?php if (session()->getFlashdata('success')): ?>
    <p role="status"><?= esc(session()->getFlashdata('success')) ?></p>
<?php endif ?>
<article>
    <p><?= esc($article['category']) ?> | <?= esc(date('d M Y', strtotime($article['published_at']))) ?></p>
    <h2><?= esc($article['title']) ?></h2>
    <img class="article-image" src="<?= base_url('images/' . $article['image']) ?>" alt="<?= esc($article['image_alt']) ?>" width="600" height="360">
    <p><?= nl2br(esc($article['body'])) ?></p>
</article>
<p><a href="<?= site_url('/') ?>">Back to Home</a></p>
<?= $this->endSection() ?>
