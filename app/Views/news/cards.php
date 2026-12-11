<?php if (!$articles): ?>
    <p>No news found.</p>
<?php endif ?>
<div class="news-list">
<?php foreach ($articles as $article): ?>
    <article class="news-item">
        <img src="<?= base_url('images/' . $article['image']) ?>" alt="<?= esc($article['image_alt']) ?>" width="600" height="360">
        <p class="category"><?= esc($article['category']) ?></p>
        <h3><a href="<?= site_url('article/' . $article['id']) ?>"><?= esc($article['title']) ?></a></h3>
        <p><?= esc($article['summary']) ?></p>
        <a href="<?= site_url('article/' . $article['id']) ?>">Read more</a>
    </article>
<?php endforeach ?>
</div>
