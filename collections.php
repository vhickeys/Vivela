<?php
require_once 'webadmin/classes/functions.php';

$pageTitle = "Collection | VIVELA - Where Elegance Becomes a Way of Life";
$pageDescription = "VIVELA is a fashion label built on style, elegance, confidence and individuality. Discover the collection.";

$filterCategories = $category->getActiveCategories(true); // only categories that have products
$allProducts      = $product->getProducts();

include 'includes/head.php';
include 'includes/header.php';
?>

<section class="page-banner">
  <div class="container-xl">
    <span class="eyebrow on-dark"><span class="cross-mark"></span>The Collection</span>
    <h1>Pieces worth being noticed in.</h1>
    <p>Choose a piece and tap Order Now. Your request goes straight to us on WhatsApp.</p>
  </div>
</section>

<section class="section-dim" style="padding:64px 0 0;">
  <div class="container-xl">
    <div class="filter-row" style="margin:0 0 48px;">
      <button class="active" data-filter="all">All</button>
      <?php foreach ($filterCategories as $cat): ?>
        <button data-filter="<?php echo e($cat['slug']); ?>"><?php echo e($cat['name']); ?></button>
      <?php endforeach; ?>
    </div>
  </div>

  <div class="product-grid">
    <?php if (! empty($allProducts)): ?>
      <?php foreach ($allProducts as $prd): ?>
        <div class="product-card" data-category="<?php echo e($prd['category_slug'] ?? 'uncategorized'); ?>">
          <div class="photo">
            <?php if (! empty($prd['badge'])): ?><span class="badge"><?php echo e($prd['badge']); ?></span><?php endif; ?>
            <img src="assets/img/products/<?php echo e($prd['image']); ?>" alt="<?php echo e($prd['name']); ?>" loading="lazy">
          </div>
          <div class="cat"><?php echo e($prd['category_name'] ?? 'Collection'); ?></div>
          <h3><?php echo e($prd['name']); ?></h3>
          <p class="desc"><?php echo e($prd['description']); ?></p>
          <div class="price"><?php echo formatNaira($prd['price']); ?></div>
          <a class="order-btn" href="<?php echo whatsappOrderLink($prd['name']); ?>" target="_blank" rel="noopener">Order Now <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
        </div>
      <?php endforeach; ?>
    <?php else: ?>
      <p style="text-align:center; grid-column:1/-1; padding:40px 0;">New pieces are coming soon.</p>
    <?php endif; ?>
  </div>
</section>

<section class="section-ivory">
  <div class="container-xl">
    <div class="section-head center reveal">
      <span class="eyebrow"><span class="cross-mark"></span>How to Order</span>
      <h2 class="section-title">Three simple steps.</h2>
    </div>
    <div class="order-steps reveal">
      <div class="step"><div class="n">I</div><h4>Choose your piece</h4><p>Browse the collection and tap Order Now on the one you love.</p></div>
      <div class="step"><div class="n">II</div><h4>Confirm on WhatsApp</h4><p>Send your size, colour and delivery location. We reply with availability and payment details.</p></div>
      <div class="step"><div class="n">III</div><h4>Receive your order</h4><p>Once your payment is confirmed, we prepare and deliver your piece.</p></div>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
