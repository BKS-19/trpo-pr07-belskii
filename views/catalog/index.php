<h1>Каталог</h1>
<div class="grid">
    <?php foreach ($products as $product): ?>
        <article class="panel">
            <h2><?= $e($product['name']) ?></h2>
            <p class="price"><?= $e($money($product['price'])) ?></p>
        </article>
    <?php endforeach; ?>
</div>
