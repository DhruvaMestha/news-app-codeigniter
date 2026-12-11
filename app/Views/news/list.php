<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<h2><?= esc($title) ?></h2>
<?= $this->include('news/cards') ?>
<?= $this->endSection() ?>
