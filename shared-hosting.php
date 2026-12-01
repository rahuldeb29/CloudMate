
<?php
/* ==========================================
   CLOUDMATE SHARED HOSTING PAGE
========================================== */

$hostingPlans = [
    [
        'id' => 'bronze',
        'name' => 'Bronze',
        'description' => 'For your first website',
        'price' => '70.80',
        'websites' => '3',
        'storage' => '10 GB',
        'email' => '3',
        'popular' => false,
        'icon' => 'fa-layer-group'
    ],
    [
        'id' => 'ecommerce',
        'name' => 'E-commerce',
        'description' => 'For growing projects',
        'price' => '141.60',
        'websites' => '8',
        'storage' => '20 GB',
        'email' => '5',
        'popular' => false,
        'icon' => 'fa-cart-shopping'
    ],
    [
        'id' => 'elite',
        'name' => 'Elite',
        'description' => 'For multiple websites',
        'price' => '188.80',
        'websites' => '15',
        'storage' => '40 GB',
        'email' => '10',
        'popular' => true,
        'icon' => 'fa-crown'
    ],
    [
        'id' => 'alpha',
        'name' => 'Alpha',
        'description' => 'For larger portfolios',
        'price' => '283.20',
        'websites' => 'Unlimited',
        'storage' => 'Unlimited',
        'email' => 'Unlimited',
        'popular' => false,
        'icon' => 'fa-server'
    ]
];

$hostingFeatures = [
    [
        'icon' => 'fa-bolt',
        'title' => 'LiteSpeed Servers',
        'description' => 'High-performance hosting with LiteSpeed web server technology.'
    ],
    [
        'icon' => 'fa-gauge-high',
        'title' => 'cPanel Included',
        'description' => 'Manage websites, email accounts, files and databases with ease.'
    ],
    [
        'icon' => 'fa-brands fa-wordpress',
        'title' => 'WordPress Ready',
        'description' => 'Install and manage WordPress with Softaculous and LSCache support.'
    ],
    [
        'icon' => 'fa-shield-halved',
        'title' => 'Secure & Reliable',
        'description' => 'SSL, DDoS protection and backup features to help protect your website.'
    ]
];

$comparisonRows = [
    ['Websites', 'websites'],
    ['SSD Storage', 'storage'],
    ['Email Accounts', 'email'],
    ['RAM', '2 GB'],
    ['CPU Cores', '1 Core'],
    ['cPanel', true],
    ['Free Let\'s Encrypt SSL', true],
    ['WordPress LSCache', true],
    ['Softaculous', true],
    ['DDoS Protection', true],
    ['SSH Access', true]
];

$faqs = [
    [
        'What is Shared Hosting?',
        'Shared hosting allows multiple websites to run on the same physical server. It is an affordable choice for personal sites, blogs and growing business websites.'
    ],
    [
        'How does Shared Hosting work?',
        'Your website shares server resources with other hosting accounts while using its own hosting account, website files and management tools.'
    ],
    [
        'Do you offer free migration?',
        'CloudMate advertises website migration assistance. Contact the support team to confirm eligibility and the migration process for your website.'
    ],
    [
        'Is SSL included in shared hosting plans?',
        'The shared hosting plans advertise Let\'s Encrypt SSL certificates, allowing you to secure supported domains with HTTPS.'
    ],
    [
        'What is the 7-day refund policy?',
        'CloudMate advertises a seven-day refund policy. Review the current refund terms and eligibility conditions before ordering.'
    ],
    [
        'Can I install WordPress?',
        'Yes. The hosting environment includes WordPress installation tools through Softaculous, along with LiteSpeed caching support.'
    ],
    [
        'Can I upgrade my hosting plan?',
        'Contact CloudMate support to confirm the available upgrade paths, resource limits and applicable charges.'
    ]
];

function sh_escape($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>
        Shared Hosting in India | Fast cPanel Hosting - CloudMate
    </title>

    <meta name="description"
          content="Explore CloudMate shared hosting plans with cPanel, LiteSpeed, SSD storage, free SSL, WordPress tools and expert support. Compare plans and get started.">

    <meta name="robots" content="index, follow">

    <link rel="canonical"
          href="https://www.cloudmate.in/shared-hosting">

    <link rel="preconnect"
          href="https://fonts.googleapis.com">

    <link rel="preconnect"
          href="https://fonts.gstatic.com"
          crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap"
          rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <!-- Existing website styles -->
    <link rel="stylesheet" href="assets/css/styles.css">

    <!-- Shared hosting page -->
    <link rel="stylesheet"
          href="assets/css/shared-hosting.css">

</head>

<body>

<?php include __DIR__ . '/includes/navbar.php'; ?>

<main class="sh-page">

    <!-- ======================================
         1. HERO
    ====================================== -->

    <section class="sh-hero">

        <div class="sh-container sh-hero-grid">

            <!-- LEFT CONTENT -->
            <div class="sh-hero-content">

                <span class="sh-eyebrow">
                    Shared Hosting
                </span>

                <h1>
                    Shared Hosting Built for
                    <span>Speed &amp; Simplicity.</span>
                </h1>

                <p class="sh-hero-description">
                    Launch and grow your website with
                    LiteSpeed-powered hosting, cPanel
                    management, free SSL and all the
                    essential tools for blogs, business
                    websites and online stores.
                </p>

                <div class="sh-hero-buttons">

                    <a href="#hosting-plans"
                       class="sh-btn sh-btn-primary">
                        View Hosting Plans
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>

                    <a href="#hosting-contact"
                       class="sh-btn sh-btn-outline">
                        <i class="fa-solid fa-headset"></i>
                        Talk to an Expert
                    </a>

                </div>

                <!-- TRUST INDICATORS -->
                <div class="sh-hero-trust">

                    <div class="sh-hero-trust-item">
                        <span class="sh-trust-icon">
                            <i class="fa-solid fa-bolt"></i>
                        </span>

                        <div>
                            <strong>99.95%</strong>
                            <small>Uptime SLA</small>
                        </div>
                    </div>

                    <div class="sh-hero-trust-item">
                        <span class="sh-trust-icon">
                            <i class="fa-solid fa-headset"></i>
                        </span>

                        <div>
                            <strong>24/7</strong>
                            <small>Expert Support</small>
                        </div>
                    </div>

                    <div class="sh-hero-trust-item">
                        <span class="sh-trust-icon">
                            <i class="fa-solid fa-shield-halved"></i>
                        </span>

                        <div>
                            <strong>7-Day</strong>
                            <small>Refund Policy</small>
                        </div>
                    </div>

                </div>

            </div>

            <!-- RIGHT: CPANEL IMAGE -->
            <div class="sh-hero-visual">

                <div class="sh-visual-backdrop"></div>

                <div class="sh-cpanel-image-wrap">

                    <!-- REPLACE WITH YOUR CPANEL IMAGE -->
                    <img
                        src="assets/images/shared-hosting-cpanel.webp"
                        alt="CloudMate shared hosting cPanel control panel"
                        width="900"
                        height="580"
                        fetchpriority="high"
                        decoding="async"
                    >

                </div>

            </div>

        </div>

    </section>


    <!-- ======================================
         2. TECHNOLOGY BAR
    ====================================== -->

    <section class="sh-technology-bar"
             aria-label="Hosting technology and benefits">

        <div class="sh-container sh-technology-inner">

            <div class="sh-technology-intro">
                <small>Powered by</small>
                <strong>Reliable Hosting Technology</strong>
            </div>

            <div class="sh-technology-item">
                <i class="fa-solid fa-bolt"></i>
                <span>LiteSpeed</span>
            </div>

            <div class="sh-technology-item">
                <span class="sh-cpanel-word">cPanel</span>
            </div>

            <div class="sh-technology-item">
                <i class="fa-solid fa-shield-halved"></i>
                <span>Free SSL</span>
            </div>

            <div class="sh-technology-item">
                <i class="fa-solid fa-database"></i>
                <span>Weekly Backups</span>
            </div>

            <div class="sh-technology-item">
                <i class="fa-solid fa-right-left"></i>
                <span>Free Migration</span>
            </div>

        </div>

    </section>


    <!-- ======================================
         3. PRICING
    ====================================== -->

    <section class="sh-pricing sh-section"
             id="hosting-plans">

        <div class="sh-container">

            <div class="sh-section-heading">

                <span class="sh-section-tag">
                    SHARED HOSTING PLANS
                </span>

                <h2>
                    Simple Hosting.
                    <span>Transparent Pricing.</span>
                </h2>

                <p>
                    Choose a shared hosting plan that fits your
                    needs, from small websites to growing businesses.
                </p>

            </div>

            <div class="sh-pricing-grid">

                <?php foreach ($hostingPlans as $plan): ?>

                    <article class="sh-price-card <?php echo $plan['popular'] ? 'sh-price-card-featured' : ''; ?>">

                        <?php if ($plan['popular']): ?>
                            <div class="sh-popular-label">
                                <i class="fa-solid fa-star"></i>
                                MOST POPULAR
                            </div>
                        <?php endif; ?>

                        <div class="sh-price-card-top">

                            <span class="sh-plan-icon">
                                <i class="fa-solid <?php echo sh_escape($plan['icon']); ?>"></i>
                            </span>

                            <div>
                                <h3><?php echo sh_escape($plan['name']); ?></h3>
                                <p><?php echo sh_escape($plan['description']); ?></p>
                            </div>

                        </div>

                        <div class="sh-plan-price">

                            <strong>
                                <span>₹</span><?php echo sh_escape($plan['price']); ?>
                            </strong>

                            <small>/month</small>

                        </div>

                        <div class="sh-price-divider"></div>

                        <ul class="sh-price-features">

                            <li>
                                <i class="fa-solid fa-check"></i>
                                <?php echo sh_escape($plan['websites']); ?>
                                Websites
                            </li>

                            <li>
                                <i class="fa-solid fa-check"></i>
                                <?php echo sh_escape($plan['storage']); ?>
                                SSD Storage
                            </li>

                            <li>
                                <i class="fa-solid fa-check"></i>
                                2 GB RAM
                            </li>

                            <li>
                                <i class="fa-solid fa-check"></i>
                                1 CPU Core
                            </li>

                            <li>
                                <i class="fa-solid fa-check"></i>
                                <?php echo sh_escape($plan['email']); ?>
                                Email Accounts
                            </li>

                        </ul>

                        <!-- Replace href with actual checkout URL -->
                        <a
                            href="#hosting-contact"
                            class="sh-plan-button <?php echo $plan['popular'] ? 'sh-plan-button-primary' : ''; ?>"
                            aria-label="Enquire about the <?php echo sh_escape($plan['name']); ?> hosting plan"
                        >
                            Choose <?php echo sh_escape($plan['name']); ?>
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>

                    </article>

                <?php endforeach; ?>

            </div>

            <p class="sh-price-disclaimer">
                Prices shown are based on the supplied design.
                Confirm current billing terms, taxes and renewal
                pricing before ordering.
            </p>

            <!-- ALL PLANS INCLUDE -->
            <div class="sh-included-strip">

                <strong>All Plans Include:</strong>

                <span>
                    <i class="fa-solid fa-check"></i>
                    cPanel
                </span>

                <span>
                    <i class="fa-solid fa-check"></i>
                    Let's Encrypt SSL
                </span>

                <span>
                    <i class="fa-solid fa-check"></i>
                    WordPress LSCache
                </span>

                <span>
                    <i class="fa-solid fa-check"></i>
                    Softaculous
                </span>

                <span>
                    <i class="fa-solid fa-check"></i>
                    DDoS Protection
                </span>

                <span>
                    <i class="fa-solid fa-check"></i>
                    SSH Access
                </span>

            </div>

        </div>

    </section>


    <!-- ======================================
         4. FEATURES
    ====================================== -->

    <section class="sh-benefits sh-section">

        <div class="sh-container sh-benefits-grid">

            <div class="sh-benefits-intro">

                <span class="sh-section-tag">
                    WHY CHOOSE CLOUDMATE
                </span>

                <h2>
                    Everything you need
                    to host and
                    <span>grow online.</span>
                </h2>

                <p>
                    A powerful, easy-to-manage hosting
                    platform with the essential tools
                    for performance, security and
                    convenience.
                </p>

            </div>

            <div class="sh-benefit-cards">

                <?php foreach ($hostingFeatures as $feature): ?>

                    <article class="sh-benefit-card">

                        <div class="sh-benefit-icon">
                            <i class="<?php echo str_starts_with($feature['icon'], 'fa-brands') ? sh_escape($feature['icon']) : 'fa-solid ' . sh_escape($feature['icon']); ?>"></i>
                        </div>

                        <h3><?php echo sh_escape($feature['title']); ?></h3>

                        <p>
                            <?php echo sh_escape($feature['description']); ?>
                        </p>

                    </article>

                <?php endforeach; ?>

            </div>

        </div>

    </section>


    <!-- ======================================
         5. COMPARISON
    ====================================== -->

    <section class="sh-comparison sh-section"
             id="plan-comparison">

        <div class="sh-container">

            <div class="sh-comparison-panel">

                <div class="sh-comparison-intro">

                    <span class="sh-section-tag">
                        PLAN COMPARISON
                    </span>

                    <h2>
                        Compare Plans,
                        <span>Find Your Fit.</span>
                    </h2>

                    <p>
                        A detailed comparison of our
                        shared hosting plans to help
                        you choose the right one.
                    </p>

                    <a href="#hosting-plans"
                       class="sh-comparison-link">
                        View Hosting Plans
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>

                </div>

                <div class="sh-table-scroll">

                    <table class="sh-comparison-table">

                        <thead>
                            <tr>
                                <th scope="col">Features</th>

                                <?php foreach ($hostingPlans as $plan): ?>
                                    <th scope="col">
                                        <?php echo sh_escape($plan['name']); ?>
                                    </th>
                                <?php endforeach; ?>

                            </tr>
                        </thead>

                        <tbody>

                            <?php foreach ($comparisonRows as $row): ?>

                                <tr>
                                    <th scope="row">
                                        <?php echo sh_escape($row[0]); ?>
                                    </th>

                                    <?php foreach ($hostingPlans as $plan): ?>

                                        <td>
                                            <?php
                                            $value = $row[1];

                                            if ($value === true) {
                                                echo '<i class="fa-solid fa-check sh-table-check" aria-label="Included"></i>';
                                            } elseif (isset($plan[$value])) {
                                                echo sh_escape($plan[$value]);
                                            } else {
                                                echo sh_escape($value);
                                            }
                                            ?>
                                        </td>

                                    <?php endforeach; ?>

                                </tr>

                            <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </section>


    <!-- ======================================
         6. GET STARTED IN THREE STEPS
    ====================================== -->

    <section class="sh-steps sh-section">

        <div class="sh-container">

            <div class="sh-steps-panel">

                <div class="sh-section-heading">

                    <h2>From Signup to Live Website.</h2>

                    <p>
                        Get your website online in just three simple steps.
                    </p>

                </div>

                <div class="sh-steps-grid">

                    <div class="sh-step">

                        <div class="sh-step-icon">
                            <i class="fa-solid fa-cart-shopping"></i>
                        </div>

                        <span class="sh-step-number">1</span>

                        <div>
                            <h3>Choose Your Plan</h3>
                            <p>
                                Pick a hosting plan that fits
                                your website's needs.
                            </p>
                        </div>

                    </div>

                    <div class="sh-step">

                        <div class="sh-step-icon">
                            <i class="fa-solid fa-cloud-arrow-up"></i>
                        </div>

                        <span class="sh-step-number">2</span>

                        <div>
                            <h3>Set Up Your Website</h3>
                            <p>
                                Install WordPress or migrate
                                your existing website.
                            </p>
                        </div>

                    </div>

                    <div class="sh-step">

                        <div class="sh-step-icon">
                            <i class="fa-solid fa-rocket"></i>
                        </div>

                        <span class="sh-step-number">3</span>

                        <div>
                            <h3>Launch &amp; Manage</h3>
                            <p>
                                Go live and manage everything
                                easily through cPanel.
                            </p>
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>


    <!-- ======================================
         7. SUPPORT + FAQ
    ====================================== -->

    <section class="sh-help sh-section"
             id="hosting-contact">

        <div class="sh-container sh-help-grid">

            <!-- SUPPORT -->
            <div class="sh-support">

                <div class="sh-support-image">

                    <img
                        src="assets/images/support-agent.webp"
                        alt="CloudMate customer support representative"
                        loading="lazy"
                        width="360"
                        height="420"
                    >

                </div>

                <div class="sh-support-content">

                    <span class="sh-section-tag">
                        SUPPORT &amp; MIGRATION
                    </span>

                    <h2>
                        Real People.
                        <span>Real Hosting Support.</span>
                    </h2>

                    <p>
                        Need help with setup, migration or anything else?
                        Our support team is here to assist you.
                    </p>

                    <ul class="sh-support-list">

                        <li>
                            <i class="fa-solid fa-circle-check"></i>
                            Website migration assistance
                        </li>

                        <li>
                            <i class="fa-solid fa-circle-check"></i>
                            Expert setup guidance
                        </li>

                        <li>
                            <i class="fa-solid fa-circle-check"></i>
                            24/7 technical support
                        </li>

                    </ul>

                    <a href="mailto:support@cloudmate.in"
                       class="sh-btn sh-btn-primary">
                        Contact Support
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>

                </div>

            </div>

            <!-- FAQ -->
            <div class="sh-faq">

                <span class="sh-section-tag">
                    FAQS
                </span>

                <h2>Frequently Asked Questions.</h2>

                <div class="sh-faq-list">

                    <?php foreach ($faqs as $faq): ?>

                        <details class="sh-faq-item">

                            <summary>
                                <span>
                                    <?php echo sh_escape($faq[0]); ?>
                                </span>

                                <i class="fa-solid fa-chevron-down"></i>
                            </summary>

                            <div class="sh-faq-answer">
                                <?php echo sh_escape($faq[1]); ?>
                            </div>

                        </details>

                    <?php endforeach; ?>

                </div>

            </div>

        </div>

    </section>


    <!-- ======================================
         8. FINAL CTA
    ====================================== -->

    <section class="sh-final-cta sh-section">

        <div class="sh-container">

            <div class="sh-cta-panel">

                <div class="sh-cta-left">

                    <span class="sh-cta-icon">
                        <i class="fa-solid fa-cloud"></i>
                    </span>

                    <div>
                        <h2>
                            Ready to Get Started with Shared Hosting?
                        </h2>

                        <p>
                            Choose a plan today and launch your website.
                        </p>
                    </div>

                </div>

                <a href="#hosting-plans"
                   class="sh-cta-button">
                    View Hosting Plans
                    <i class="fa-solid fa-arrow-right"></i>
                </a>

            </div>

        </div>

    </section>

</main>

<?php include __DIR__ . '/includes/footer.php'; ?>

</body>
</html>
