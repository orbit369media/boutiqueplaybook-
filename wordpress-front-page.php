<?php
if (!defined('ABSPATH')) {
    exit;
}

$cover_url = BOUTIQUE_PLAYBOOK_LANDING_URL . 'assets/cover.png';
$sample_25_url = BOUTIQUE_PLAYBOOK_LANDING_URL . 'assets/page25.png';
$sample_38_url = BOUTIQUE_PLAYBOOK_LANDING_URL . 'assets/page38.png';
$sample_56_url = BOUTIQUE_PLAYBOOK_LANDING_URL . 'assets/page56.png';
$site_url = home_url('/');
$description = 'A practical 61-page Instagram marketing playbook for saree, kurti and ethnic wear boutiques. Reels, WhatsApp scripts and festive campaigns. ₹299, one-time.';
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#140D12">
  <meta name="description" content="<?php echo esc_attr($description); ?>">
  <link rel="canonical" href="<?php echo esc_url($site_url); ?>">
  <meta property="og:type" content="website">
  <meta property="og:title" content="The Boutique Instagram Marketing Playbook">
  <meta property="og:description" content="Reels, WhatsApp scripts and festive campaigns for boutique owners. 2026–27 Edition, ₹299 one-time.">
  <meta property="og:url" content="<?php echo esc_url($site_url); ?>">
  <meta property="og:image" content="<?php echo esc_url($cover_url); ?>">
  <meta property="og:image:alt" content="Cover of The Boutique Instagram Marketing Playbook, 2026–27 Edition">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="The Boutique Instagram Marketing Playbook">
  <meta name="twitter:description" content="<?php echo esc_attr($description); ?>">
  <meta name="twitter:image" content="<?php echo esc_url($cover_url); ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=Manrope:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="preload" as="image" href="<?php echo esc_url($cover_url); ?>">
  <?php wp_head(); ?>
</head>
<body <?php body_class('boutique-playbook-landing'); ?>>
<?php
if (function_exists('wp_body_open')) {
    wp_body_open();
}
?>
  <header class="site-header">
    <a class="wordmark" href="#top" aria-label="Gowtham Digital home">Gowtham <span>Digital</span></a>
    <a class="button button-small" href="#purchase" data-buy>Buy for ₹299</a>
  </header>

  <main id="top">
    <section class="hero section-ivory">
      <div class="hero-copy">
        <p class="eyebrow">The 2026–27 edition <span class="diamond" aria-hidden="true">◆</span> 61-page digital playbook</p>
        <h1>Turn Instagram views into <em>boutique orders.</em></h1>
        <p class="hero-lede">Reels, WhatsApp scripts and festive campaigns for boutique owners.</p>
        <p class="hero-byline">A considered guide for saree, kurti and ethnic wear sellers.</p>
        <a class="button" href="#purchase" data-buy>Get the playbook <span aria-hidden="true">→</span></a>
        <p class="price-note">₹299 <span>·</span> One-time payment</p>
      </div>
      <div class="hero-art">
        <div class="book">
          <img src="<?php echo esc_url($cover_url); ?>" width="648" height="972" alt="Cover of The Boutique Instagram Marketing Playbook, 2026–27 Edition" fetchpriority="high" decoding="async">
        </div>
        <p class="image-caption">A practical companion for your next chapter.</p>
      </div>
    </section>

    <section class="problem section-wine">
      <div class="section-inner narrow">
        <p class="eyebrow">A familiar feeling?</p>
        <h2>Getting views<br><em>but no orders?</em></h2>
        <div class="problem-list">
          <p>Not knowing what to post next.</p>
          <p>A profile that doesn’t turn visitors into customers.</p>
          <p>Slow replies when a shopper is ready to buy.</p>
        </div>
        <div class="ornament" aria-hidden="true"><span></span>◆<span></span></div>
        <p class="section-note">A thoughtful storefront deserves a thoughtful strategy.</p>
      </div>
    </section>

    <section class="inside section-ivory">
      <div class="section-inner">
        <div class="section-heading">
          <p class="eyebrow">Made for the work you do</p>
          <h2>What’s <em>inside</em></h2>
          <p>Clear ideas you can put to work in your boutique, one step at a time.</p>
        </div>
        <div class="feature-grid">
          <article class="feature"><span class="feature-index">01</span><h3>25 Reel hooks</h3><p>Start your next video with a line that earns a closer look.</p></article>
          <article class="feature"><span class="feature-index">02</span><h3>8 WhatsApp scripts</h3><p>Thoughtful replies for the conversations that lead to an order.</p></article>
          <article class="feature"><span class="feature-index">03</span><h3>Festival &amp; wedding campaigns</h3><p>Plan your promotions around the moments customers shop for.</p></article>
          <article class="feature"><span class="feature-index">04</span><h3>Small-budget ads</h3><p>Understand the essentials of reaching more local shoppers.</p></article>
          <article class="feature"><span class="feature-index">05</span><h3>A 30-day action plan</h3><p>Turn the ideas in the playbook into a steady monthly rhythm.</p></article>
        </div>
      </div>
    </section>

    <section class="look-inside section-wine">
      <div class="section-inner">
        <div class="section-heading">
          <p class="eyebrow">A first look</p>
          <h2>Pages from <em>the playbook</em></h2>
          <p>A few carefully selected pages from the 61-page guide.</p>
        </div>
        <div class="preview-grid">
          <figure class="preview-card">
            <img src="<?php echo esc_url($sample_25_url); ?>" width="648" height="972" alt="Sample page 25: five question hooks for boutique Reels" loading="lazy" decoding="async">
            <figcaption><span>Page 25 <span aria-hidden="true">·</span> Reel hooks</span></figcaption>
          </figure>
          <figure class="preview-card">
            <img src="<?php echo esc_url($sample_38_url); ?>" width="648" height="972" alt="Sample page 38: WhatsApp quick replies and two customer message scripts" loading="lazy" decoding="async">
            <figcaption><span>Page 38 <span aria-hidden="true">·</span> WhatsApp scripts</span></figcaption>
          </figure>
          <figure class="preview-card">
            <img src="<?php echo esc_url($sample_56_url); ?>" width="648" height="972" alt="Sample page 56: the first week of the playbook’s 30-day action plan" loading="lazy" decoding="async">
            <figcaption><span>Page 56 <span aria-hidden="true">·</span> 30-day action plan</span></figcaption>
          </figure>
        </div>
      </div>
    </section>

    <section class="chapters section-ivory">
      <div class="section-inner">
        <div class="section-heading">
          <p class="eyebrow">A complete, considered guide</p>
          <h2>Fourteen chapters.<br><em>A clearer way forward.</em></h2>
        </div>
        <ol class="chapter-list">
          <li>Your Boutique’s New Shop Front</li>
          <li>The Storefront Makeover</li>
          <li>Know Your Customer</li>
          <li>The 4-Pillar Content Engine</li>
          <li>Reels That Sell</li>
          <li>25 Hooks You Can Copy Today</li>
          <li>Shoot Like a Pro With Just Your Phone</li>
          <li>Captions, Hashtags and Stories</li>
          <li>From DM to Order: WhatsApp Scripts</li>
          <li>Festive and Wedding Season Campaigns</li>
          <li>Instagram Ads on a Small Budget</li>
          <li>Local Reach: Collaborations and Word of Mouth</li>
          <li>Track What Works</li>
          <li>Your 30-Day Action Plan</li>
        </ol>
      </div>
    </section>

    <section class="about section-wine">
      <div class="section-inner about-inner">
        <p class="eyebrow">Behind the playbook</p>
        <h2>Made by <em>Gowtham Digital</em></h2>
        <div class="ornament" aria-hidden="true"><span></span>◆<span></span></div>
        <p class="about-copy">Gowtham runs a digital marketing agency in Rajahmundry that helps small businesses with ads, social media and WhatsApp marketing.</p>
      </div>
    </section>

    <section class="faq section-ivory">
      <div class="section-inner faq-inner">
        <div class="section-heading">
          <p class="eyebrow">A few details</p>
          <h2>Frequently <em>asked</em></h2>
        </div>
        <div class="faq-list">
          <details><summary>Is it good for beginners?</summary><p>Yes. The playbook is designed to guide boutique owners through the essentials step by step.</p></details>
          <details><summary>What language is it in?</summary><p>It’s in English, with Telugu-English examples.</p></details>
          <details><summary>How do I get the playbook?</summary><p>You’ll receive a download link by email after payment.</p></details>
          <details><summary>Is there a subscription?</summary><p>No. It’s a one-time payment of ₹299.</p></details>
        </div>
      </div>
    </section>

    <section class="purchase section-wine" id="purchase">
      <div class="purchase-card">
        <p class="eyebrow">The 2026–27 edition <span class="diamond" aria-hidden="true">◆</span> 61-page PDF</p>
        <h2>Your next chapter<br><em>starts here.</em></h2>
        <p>For saree, kurti and ethnic wear boutiques.</p>
        <p class="purchase-price">₹299 <span>one-time</span></p>
        <a class="button" href="#purchase" data-buy>Buy the playbook <span aria-hidden="true">→</span></a>
      </div>
    </section>
  </main>

  <footer class="site-footer">
    <a class="wordmark" href="#top">Gowtham <span>Digital</span></a>
    <p>Rajahmundry, Andhra Pradesh</p>
    <nav aria-label="Footer">
      <a href="mailto:CONTACT_EMAIL">Contact</a>
      <a href="<?php echo esc_url(home_url('/privacy-policy/')); ?>">Privacy</a>
      <a href="<?php echo esc_url(home_url('/terms/')); ?>">Terms</a>
      <a href="<?php echo esc_url(home_url('/refund-policy/')); ?>">Refund policy</a>
    </nav>
    <p class="copyright">© <span id="year"><?php echo esc_html(wp_date('Y')); ?></span> Gowtham Digital</p>
  </footer>

  <div class="mobile-buy-bar">
    <span>Playbook <strong>₹299</strong></span>
    <a class="button button-small" href="#purchase" data-buy>Buy now</a>
  </div>

  <button class="back-to-top" type="button" aria-label="Back to top" title="Back to top" hidden>
    <span aria-hidden="true">↑</span>
    <span class="back-to-top-label">Back to top</span>
  </button>

  <script>
    const CHECKOUT_URL = "https://boutiqueplaybook.in/product/boutique-instagram-marketing-playbook-reels-whatsapp-scripts-and-festive-campaigns/";
    document.querySelectorAll("[data-buy]").forEach((button) => {
      if (CHECKOUT_URL) {
        button.href = CHECKOUT_URL;
      } else {
        button.setAttribute("aria-disabled", "true");
        button.addEventListener("click", (event) => event.preventDefault());
      }
    });

    const backToTopButton = document.querySelector(".back-to-top");
    const updateBackToTopVisibility = () => {
      backToTopButton.hidden = window.scrollY < 420;
    };

    window.addEventListener("scroll", updateBackToTopVisibility, { passive: true });
    updateBackToTopVisibility();
    backToTopButton.addEventListener("click", () => {
      const behavior = window.matchMedia("(prefers-reduced-motion: reduce)").matches ? "auto" : "smooth";
      window.scrollTo({ top: 0, behavior });
    });
  </script>
  <?php wp_footer(); ?>
</body>
</html>
