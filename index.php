<?php
require_once 'webadmin/classes/functions.php';

$pageTitle = "VIVELA - Where Elegance Becomes a Way of Life";
$pageDescription = "VIVELA is a fashion label built on style, elegance, confidence and individuality. Discover the collection.";

$latestProducts = $product->getLatestProducts(4);
include 'includes/head.php';
include 'includes/header.php';
?>

<!-- ============ HERO SLIDER ============ -->
<section class="hero-slider">
  <div class="hero-noise"></div>

  <div class="hero-slide active">
    <div class="container-xl">
      <div class="hero-text">
        <span class="eyebrow on-dark"><span class="cross-mark"></span>The Vivela Label</span>
        <h1>Where elegance<br>becomes a <em>way of life.</em></h1>
        <p>Fashion is more than what you wear - it is how you wear it. Discover pieces made to be noticed, remembered,
          and worn with confidence.</p>
        <a href="collections.php" class="btn-vivela"><span>Discover the Collection</span></a>
      </div>
      <div class="hero-art">
        <img src="assets/img/vivela-1.jpg" alt="Vivela - Discover the collection">
      </div>
    </div>
  </div>

  <div class="hero-slide">
    <div class="container-xl">
      <div class="hero-text">
        <span class="eyebrow on-dark"><span class="cross-mark"></span>Rare &amp; Individual</span>
        <h1>Style is how you<br><em>execute</em> your story.</h1>
        <p>We are here to change your closet and make every outfit an outstanding statement - rare, confident, and
          effortlessly great.</p>
        <a href="about.php" class="btn-vivela"><span>Our Story</span></a>
      </div>
      <div class="hero-art">
        <img src="assets/img/vivela-2.jpg" alt="Vivela - Rare and individual style" loading="lazy">
      </div>
    </div>
  </div>

  <div class="hero-slide">
    <div class="container-xl">
      <div class="hero-text">
        <span class="eyebrow on-dark"><span class="cross-mark"></span>More Than A Brand</span>
        <h1>A lifestyle, a vision,<br>a <em>beginning.</em></h1>
        <p>This is more than a brand - it is the beginning of something sensational. Welcome to the world of Vivela.</p>
        <a href="contact.php" class="btn-vivela"><span>Get in Touch</span></a>
      </div>
      <div class="hero-art">
        <img src="assets/img/vivela-3.jpg" alt="Vivela - More than a brand" loading="lazy">
      </div>
    </div>
  </div>

  <div class="hero-nav">
    <button class="hero-arrow prev" aria-label="Previous">&#8249;</button>
    <div class="hero-dots">
      <span class="dot active"><span class="cross-mark"></span></span>
      <span class="dot"><span class="cross-mark"></span></span>
      <span class="dot"><span class="cross-mark"></span></span>
    </div>
    <button class="hero-arrow next" aria-label="Next">&#8250;</button>
  </div>
  <div class="scroll-cue">Scroll</div>
</section>

<!-- ============ INTRO STRIP ============ -->
<section class="intro-strip section-ivory reveal">
  <div class="container-xl">
    <div class="mark-row"><span class="cross-mark"></span></div>
    <h2>We are delighted to introduce Vivela - a label built to motivate <span class="accent">style, elegance,
        confidence</span> and individuality.</h2>
    <p class="lede">Our vision is to bring you stylish, astonishing pieces that make you feel confident, rare, and
      effortlessly great. Every outfit, an outstanding statement.</p>
  </div>
</section>

<!-- ============ FEATURED COLLECTION ============ -->
<section class="section-dim">
  <div class="container-xl">
    <div class="section-head center reveal">
      <span class="eyebrow"><span class="cross-mark"></span>The Edit</span>
      <h2 class="section-title">A Glimpse of the Collection</h2>
      <p class="section-sub">A small selection from the house of Vivela - crafted to carry you from morning meetings to
        candlelit evenings.</p>
    </div>
  </div>

  <div class="product-grid reveal" style="margin-top:70px;">

    <?php if (!empty($latestProducts)): ?>
      <?php foreach ($latestProducts as $prd): ?>
        <div class="product-card">
          <div class="photo">
            <?php if (!empty($prd['badge'])): ?><span class="badge"><?php echo e($prd['badge']); ?></span><?php endif; ?>
            <img src="assets/img/products/<?php echo e($prd['image']); ?>" alt="<?php echo e($prd['name']); ?>"
              loading="lazy">
          </div>
          <div class="cat"><?php echo e($prd['category_name'] ?? 'Collection'); ?></div>
          <h3><?php echo e($prd['name']); ?></h3>
          <p class="desc"><?php echo e($prd['description']); ?></p>
          <div class="price"><?php echo formatNaira($prd['price']); ?></div>
          <a class="order-btn" href="<?php echo whatsappOrderLink($prd['name']); ?>" target="_blank" rel="noopener">Order
            Now
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M5 12h14M13 6l6 6-6 6" />
            </svg>
          </a>
        </div>
      <?php endforeach; ?>
    <?php else: ?>
      <p class="pt-2" style="text-align:center; grid-column:1/-1;">New pieces are coming soon.</p>
    <?php endif; ?>

  </div>

  <div class="container-xl text-center reveal" style="margin-top:70px;">
    <a href="collections.php" class="btn-vivela dark"><span>View Full Collection</span></a>
  </div>
</section>

<!-- ============ PHILOSOPHY QUOTE ============ -->
<section class="quote-strip reveal">
  <div class="container-xl">
    <div class="q-mark">&ldquo;</div>
    <blockquote>This is more than a brand - it is a lifestyle, a vision, and the beginning of something sensational.
    </blockquote>
    <cite>- The House of Vivela</cite>
  </div>
</section>

<!-- ============ CLOSING STRIP ============ -->
<section class="section-ivory">
  <div class="container-xl">
    <div class="row align-items-center">
      <div class="col-lg-7 reveal">
        <span class="eyebrow"><span class="cross-mark"></span>Your Style, Our Passion</span>
        <h2 class="section-title">Ready to change your closet?</h2>
        <p class="section-sub">Reach out and let's find the pieces that make you feel rare, confident, and effortlessly
          great.</p>
      </div>
      <div class="col-lg-5 text-lg-end mt-4 mt-lg-0 reveal">
        <a href="contact.php" class="btn-vivela dark"><span>Start an Order</span></a>
      </div>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>