<h2>Uutisarkisto</h2>

<?php if (! empty($news) && is_array($news)): ?>

    <?php foreach ($news as $news_item): ?>
        <h3><?= esc($news_item['title']) ?></h3>
        <div>
            <?= esc($news_item['body']) ?>
        </div>
        <p>
            <a href="<?= base_url('news/' . esc($news_item['slug'], 'url')) ?>">Näytä artikkeli</a>
        </p>
    <?php endforeach; ?>

<?php else: ?>

    <h3>Ei uutisia löytynyt.</h3>

<?php endif; ?>


