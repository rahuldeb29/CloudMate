{{-- CLOUDMATE FOOTER. Included by layouts/app.blade.php; its stylesheet (footer.css) is loaded in the layout <head>.
     Links live here; client-area URLs come from config('cloudmate.footer_links'). On phones the link
     columns collapse into tap-to-open sections (script at the bottom). --}}
@php
    $company = config('cloudmate.company');
    $links = config('cloudmate.footer_links');
    $phone = config('cloudmate.support_phone');
    $trustpilot = config('cloudmate.trustpilot');

    // [heading, [[label, url, external?], ...]]
    $columns = [
        ['Hosting', [
            ['Web Hosting', route('shared-hosting')],
            ['WordPress Hosting', route('wordpress-hosting')],
            ['Windows Hosting', route('windows-hosting')],
            ['VPS Hosting', route('vps-hosting')],
            ['Managed VPS', route('managed-vps')],
            ['VPS India', route('vps-india')],
            ['Dedicated Servers', route('dedicated-server')],
            ['Colocation', route('colocation')],
        ]],
        ['Domains & Tools', [
            ['Domain Registration', route('domains')],
            ['Domain Transfer', route('domains') . '#cmds-domain-transfer'],
            ['Domain Pricing', route('domains') . '#cmds-domain-pricing'],
            ['SSL Certificates', route('ssl-certificates')],
            ['WHOIS Lookup', $links['whois'], true],
            ['Internet Speed Test', $links['speed_test'], true],
        ]],
        ['Services & Partners', [
            ['Reseller Hosting', route('reseller-hosting')],
            ['Reseller Plans', route('reseller-plans')],
            ['Affiliate Program', $links['affiliates'], true],
            ['Web Development', route('web-development')],
            ['SEO', route('seo')],
            ['Email Marketing', route('email-marketing')],
        ]],
        ['Company', [
            ['About CloudMate', route('about')],
            ['Data Center', route('data-center')],
            ['Investor Relations', route('investor')],
            ['Blog', 'https://cloudmate.in/blog/', true],
            ['Careers', $company['careers_url'], true],
            ['Community', $company['community_url'], true],
        ]],
        ['Support & Account', [
            ['Client Login', $links['login'], true],
            ['Pay an Invoice', $links['invoices'], true],
            ['Help Center', route('help-center')],
            ['Knowledge Base', route('knowledge-base')],
            ['FAQs', route('home') . '#faq'],
            ['Contact Support', route('contact')],
            ['Report Abuse', route('abuse')],
        ]],
    ];
@endphp

<footer class="cm-footer">

    <!-- SUPPORT STRIP: white card on a white band, above the dark footer -->
    <div class="cm-footer-cta">
    <div class="cm-footer-container">

        <div class="cm-footer-support-banner">

            <div class="cm-footer-support-left">
                <div class="cm-footer-support-icon" aria-hidden="true">
                    <i class="fa-solid fa-headset"></i>
                </div>
                <div class="cm-footer-support-text">
                    <h3>Need help choosing a hosting plan?</h3>
                    <p>Talk to a real person. Tickets are answered 24/7.</p>
                </div>
            </div>

            <div class="cm-footer-support-actions">
                <a href="tel:{{ preg_replace('/\s+/', '', $phone) }}" class="cm-footer-support-phone">
                    <i class="fa-solid fa-phone"></i>
                    {{ $phone }}
                </a>
                <a href="{{ route('contact') }}" class="cm-footer-support-btn">
                    Talk to Our Team
                    <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>

        </div>

    </div>
    </div>


    <!-- DARK FOOTER -->
    <div class="cm-footer-body">
    <div class="cm-footer-container">

        <!-- MAIN FOOTER -->
        <div class="cm-footer-main">

            <!-- BRAND -->
            <div class="cm-footer-brand">

                <a href="{{ route('home') }}" class="cm-footer-logo">
                    <img src="{{ asset('assets/images/cloudmate-logo-dark.webp') }}" alt="CloudMate" width="1024" height="209" loading="lazy">
                </a>

                <p>Reliable hosting, scalable infrastructure and real human support for businesses across India.</p>

                <ul class="cm-footer-contact">
                    <li>
                        <i class="fa-solid fa-phone" aria-hidden="true"></i>
                        <span><a href="tel:{{ preg_replace('/\s+/', '', $phone) }}">{{ $phone }}</a><small>Mon–Fri, 10 AM–5 PM IST</small></span>
                    </li>
                    <li>
                        <i class="fa-regular fa-envelope" aria-hidden="true"></i>
                        <span><a href="mailto:{{ config('cloudmate.support_email') }}">{{ config('cloudmate.support_email') }}</a><small>Tickets answered 24/7</small></span>
                    </li>
                </ul>

                <!-- TRUST BADGES -->
                <div class="cm-footer-trust">
                    <span class="cm-footer-badge">
                        <i class="fa-solid fa-shield-halved" aria-hidden="true"></i>
                        <strong>99.95%</strong> uptime SLA
                    </span>
                    <a class="cm-footer-badge" href="{{ $trustpilot['url'] }}" target="_blank" rel="noopener">
                        <i class="fa-solid fa-star" aria-hidden="true"></i>
                        <strong>{{ $trustpilot['rating'] }}</strong> on Trustpilot
                    </a>
                </div>

                <!-- SOCIAL MEDIA. X, Instagram and YouTube: add them here once the profile links exist. -->
                <div class="cm-footer-social">
                    <a href="{{ $company['linkedin'] }}" target="_blank" rel="noopener" aria-label="CloudMate on LinkedIn">
                        <i class="fa-brands fa-linkedin-in"></i>
                    </a>
                    <a href="{{ $company['facebook'] }}" target="_blank" rel="noopener" aria-label="CloudMate on Facebook">
                        <i class="fa-brands fa-facebook-f"></i>
                    </a>
                </div>

            </div>


            <!-- LINK COLUMNS -->
            @foreach ($columns as $i => [$heading, $items])
                <nav class="cm-footer-column" aria-labelledby="cm-footer-h{{ $i }}">

                    <h4 id="cm-footer-h{{ $i }}">
                        <button type="button" class="cm-footer-toggle" aria-expanded="false" aria-controls="cm-footer-list{{ $i }}" tabindex="-1">
                            {{ $heading }}
                            <i class="fa-solid fa-chevron-down" aria-hidden="true"></i>
                        </button>
                    </h4>

                    <ul id="cm-footer-list{{ $i }}">
                        @foreach ($items as $item)
                            <li>
                                <a href="{{ $item[1] }}" @if (!empty($item[2])) target="_blank" rel="noopener" @endif>{{ $item[0] }}</a>
                            </li>
                        @endforeach
                    </ul>

                </nav>
            @endforeach

        </div>


        <!-- PAYMENT METHODS -->
        <div class="cm-footer-pay">
            <span class="cm-footer-pay-label">We accept</span>
            {{-- Same badges as the live www.cloudmate.in footer (public/assets/images/payments). --}}
            <ul class="cm-footer-pay-list" aria-label="Accepted payment methods">
                <li><img src="{{ asset('assets/images/payments/cashfree.png') }}" alt="Payments secured by Cashfree" width="1100" height="600" loading="lazy"></li>
                <li><img src="{{ asset('assets/images/payments/stripe.png') }}" alt="Stripe: Visa, Mastercard, Maestro and American Express" width="1779" height="564" loading="lazy"></li>
                <li><img src="{{ asset('assets/images/payments/rupay.png') }}" alt="RuPay" width="1800" height="900" loading="lazy"></li>
                <li class="cm-footer-pay-upi"><img src="{{ asset('assets/images/payments/upi.svg') }}" alt="UPI" width="493" height="174" loading="lazy"></li>
            </ul>
        </div>


        <!-- FOOTER BOTTOM -->
        <div class="cm-footer-bottom">

            <p class="cm-footer-copyright">
                © {{ date('Y') }} CloudMate, a brand of
                <a href="{{ $company['parent_url'] }}" target="_blank" rel="noopener">{{ $company['parent'] }}</a>.
                All rights reserved.
            </p>

            <div class="cm-footer-links">
                <a href="{{ $company['status_url'] }}" target="_blank" rel="noopener" class="cm-footer-status">
                    <span class="cm-footer-status-dot" aria-hidden="true"></span>
                    System Status
                </a>
                @foreach ($company['legal'] as $label => $url)
                    <a href="{{ $url }}" target="_blank" rel="noopener">{{ $label }}</a>
                @endforeach
            </div>

        </div>

    </div>
    </div>

</footer>

<script>
    // Footer link columns: collapsible on phones, always open on wider screens.
    (function () {
        var mq = window.matchMedia('(max-width: 650px)');
        var toggles = document.querySelectorAll('.cm-footer-toggle');

        function sync() {
            toggles.forEach(function (btn) {
                btn.tabIndex = mq.matches ? 0 : -1;
                if (!mq.matches) setOpen(btn, false);
            });
        }

        function setOpen(btn, open) {
            btn.setAttribute('aria-expanded', open ? 'true' : 'false');
            btn.closest('.cm-footer-column').classList.toggle('is-open', open);
        }

        toggles.forEach(function (btn) {
            btn.addEventListener('click', function () {
                if (mq.matches) setOpen(btn, btn.getAttribute('aria-expanded') !== 'true');
            });
        });

        (mq.addEventListener ? mq.addEventListener('change', sync) : mq.addListener(sync));
        sync();
    })();
</script>
