<?php
require_once 'webadmin/classes/functions.php';

$pageTitle = "Contact | VIVELA - Where Elegance Becomes a Way of Life";
$pageDescription = "VIVELA is a fashion label built on style, elegance, confidence and individuality. Discover the collection.";

include 'includes/head.php';
include 'includes/header.php';
?>

<section class="page-banner">
    <div class="container-xl">
        <span class="eyebrow on-dark"><span class="cross-mark"></span>Contact</span>
        <h1>Let's dress your story.</h1>
        <p>Orders, custom requests or questions: we're glad to hear from you.</p>
    </div>
</section>

<?php if (! empty($_SESSION['errorMessage'])): ?>
    <div class="container-xl" style="padding-top:24px;">
        <div style="background:#fdecea; color:#8a1f17; padding:14px 18px; border-left:4px solid #c0392b;">
            <?php echo htmlspecialchars($_SESSION['errorMessage'], ENT_QUOTES, 'UTF-8'); ?>
        </div>
    </div>
    <?php unset($_SESSION['errorMessage']); ?>
<?php endif; ?>

<section style="padding:0;">
    <div class="contact-wrap">
        <div class="contact-left">
            <span class="eyebrow on-dark"><span class="cross-mark"></span>Reach Us</span>
            <h2 class="section-title">The House of Vivela</h2>
            <p class="section-sub">Call or message us on WhatsApp to place an order or ask about a piece. Your style,
                our passion.</p>
            <div class="contact-detail">
                <div class="label">Call / WhatsApp</div>
                <a href="tel:09128328249">0912 832 8249</a>
            </div>
            <div class="contact-detail">
                <div class="label">Call / WhatsApp</div>
                <a href="tel:08027481213">0802 748 1213</a>
            </div>
            <div class="contact-detail">
                <div class="label">Order Online</div>
                <a href="https://wa.me/2349128328249" target="_blank" rel="noopener">Chat with us on WhatsApp</a>
            </div>
        </div>
        <div class="contact-right">
            <span class="eyebrow"><span class="cross-mark"></span>Send a Request</span>
            <h2 class="section-title" style="margin-bottom:40px;">Tell us what you'd like.</h2>

            <form id="orderForm" action="webadmin/classes/process.php?action=submit-order-request" method="POST">
                <div class="form-field"><label for="fn">Full name</label><input id="fn" name="full_name" maxlength="120" required></div>
                <div class="form-field"><label for="fp">Phone number</label><input id="fp" name="phone" type="tel" maxlength="30" required></div>
                <div class="form-field"><label for="fi">Item or enquiry</label><input id="fi" name="item" maxlength="255"
                        placeholder="e.g. The Noir Column, size 12"></div>
                <div class="form-field"><label for="fm">Message</label><textarea id="fm" name="message" maxlength="2000"></textarea></div>

                <!-- spam trap: real people never see or fill this -->
                <div style="position:absolute; left:-9999px;" aria-hidden="true">
                    <label>Leave this empty</label>
                    <input type="text" name="website" tabindex="-1" autocomplete="off">
                </div>

                <button type="submit" class="btn-vivela solid"><span>Send via WhatsApp</span></button>
                <p class="form-note">Your request is saved with us, then WhatsApp opens with your message ready to send.</p>
            </form>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>