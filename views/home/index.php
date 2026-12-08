<section class="hero">
    <h1><?= $e($site['store_name']) ?></h1>
    <p><?= $e($site['tagline']) ?></p>
    <a class="button" href="/catalog">Открыть каталог</a>
</section>
<section>
    <h2>Преимущества</h2>
    <ul class="grid benefits">
        <?php foreach ($site['benefits'] as $benefit): ?>
            <li class="panel"><?= $e($benefit) ?></li>
        <?php endforeach; ?>
    </ul>
</section>
