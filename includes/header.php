<?php
  // ---------- ACTIVE NAV LINK ----------
  $currentPage = basename($_SERVER['PHP_SELF']);

  if (! function_exists('navIsActive')) {
    function navIsActive($pages)
    {
      global $currentPage;
      return in_array($currentPage, (array) $pages, true) ? 'active' : '';
    }
  }

  // Pages that belong to each menu item (add more filenames here later)
  $navHome       = ['index.php'];
  $navAbout      = ['about.php'];
  $navCollection = ['collections.php', 'collection.php', 'products.php'];
  $navContact    = ['contact.php'];
?>
<!-- ============ HEADER ============ -->
<header class="site-header">
  <div class="container-xl">
    <a href="index.php" class="brand-logo"><img src="assets/vivela_logo_gold.png" alt="Vivela"></a>
    <nav class="main-nav">
      <a href="index.php" class="<?php echo navIsActive($navHome); ?>">Home</a>
      <a href="about.php" class="<?php echo navIsActive($navAbout); ?>">About</a>
      <a href="collections.php" class="<?php echo navIsActive($navCollection); ?>">Collection</a>
      <a href="contact.php" class="<?php echo navIsActive($navContact); ?>">Contact</a>
      <a href="contact.php" class="nav-cta">Order Now</a>
    </nav>
    <button class="nav-toggle" aria-label="Menu"><span></span><span></span><span></span></button>
  </div>
</header>

<div class="mobile-drawer">
  <a href="index.php" class="<?php echo navIsActive($navHome); ?>">Home</a>
  <a href="about.php" class="<?php echo navIsActive($navAbout); ?>">About</a>
  <a href="collections.php" class="<?php echo navIsActive($navCollection); ?>">Collection</a>
  <a href="contact.php" class="<?php echo navIsActive($navContact); ?>">Contact</a>
</div>