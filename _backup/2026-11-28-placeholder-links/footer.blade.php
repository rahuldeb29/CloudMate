{{-- CLOUDMATE FOOTER. Included by layouts/app.blade.php; its stylesheet (footer.css) is loaded in the layout <head>. --}}
    <!--  CLOUDMATE FOOTER -->


    <!-- ==========================================
     CLOUDMATE FOOTER
========================================== -->

    <footer class="cm-footer">

        <div class="cm-footer-container">

            <!-- SUPPORT BANNER -->
            <div class="cm-footer-support-banner">

                <div class="cm-footer-support-left">

                    <div class="cm-footer-support-icon">
                        <i class="fa-solid fa-headset"></i>
                    </div>

                    <div class="cm-footer-support-text">
                        <h3>Need help choosing a hosting plan?</h3>
                        <p>Our team is here to help, 24/7.</p>
                    </div>

                </div>

                <a href="mailto:{{ config('cloudmate.support_email') }}" class="cm-footer-support-btn">
                    Talk to Our Team
                    <i class="fa-solid fa-arrow-right"></i>
                </a>

            </div>


            <!-- MAIN FOOTER -->
            <div class="cm-footer-main">

                <!-- BRAND -->
                <div class="cm-footer-brand">

                    <a href="{{ route('home') }}" class="cm-footer-logo">
                        <img src="{{ asset('assets/images/cloudmate-logo-dark.webp') }}" alt="CloudMate" width="1024" height="209"
                            loading="lazy">
                    </a>

                    <p>
                        Reliable hosting, scalable infrastructure
                        and real human support for businesses
                        across India.
                    </p>

                    <a href="mailto:{{ config('cloudmate.support_email') }}" class="cm-footer-email">
                        <i class="fa-regular fa-envelope"></i>
                        {{ config('cloudmate.support_email') }}
                    </a>

                    <!-- SOCIAL MEDIA -->
                    <div class="cm-footer-social">

                        <a href="#" aria-label="LinkedIn">
                            <i class="fa-brands fa-linkedin-in"></i>
                        </a>

                        <a href="#" aria-label="X">
                            <i class="fa-brands fa-x-twitter"></i>
                        </a>

                        <a href="#" aria-label="Facebook">
                            <i class="fa-brands fa-facebook-f"></i>
                        </a>

                        <a href="#" aria-label="Instagram">
                            <i class="fa-brands fa-instagram"></i>
                        </a>

                        <a href="#" aria-label="YouTube">
                            <i class="fa-brands fa-youtube"></i>
                        </a>

                    </div>

                </div>


                <!-- HOSTING -->
                <nav class="cm-footer-column" aria-label="Hosting links">

                    <h4>Hosting</h4>

                    <ul>
                        <li><a href="#">Web Hosting</a></li>
                        <li><a href="#">WordPress Hosting</a></li>
                        <li><a href="#">VPS Hosting</a></li>
                        <li><a href="{{ route('dedicated-server') }}">Dedicated Servers</a></li>
                        <li><a href="#">Reseller Hosting</a></li>
                    </ul>

                </nav>


                <!-- DOMAINS -->
                <nav class="cm-footer-column" aria-label="Domains and security links">

                    <h4>Domains &amp; Security</h4>

                    <ul>
                        <li><a href="{{ route('domains') }}">Domain Registration</a></li>
                        <li><a href="{{ route('domains') }}#cmds-domain-transfer">Domain Transfer</a></li>
                        <li><a href="{{ route('domains') }}#cmds-domain-pricing">Domain Pricing</a></li>
                        <li><a href="{{ route('ssl-certificates') }}">SSL Certificates</a></li>
                    </ul>

                </nav>


                <!-- COMPANY -->
                <nav class="cm-footer-column" aria-label="Company links">

                    <h4>Company</h4>

                    <ul>
                        <li><a href="{{ route('about') }}">About CloudMate</a></li>
                        <li><a href="#">Our Services</a></li>
                        <li><a href="#">Blog</a></li>
                        <li><a href="{{ route('contact') }}">Contact Us</a></li>
                        <li><a href="#">Careers</a></li>
                    </ul>

                </nav>


                <!-- SUPPORT -->
                <nav class="cm-footer-column" aria-label="Support links">

                    <h4>Support</h4>

                    <ul>
                        <li><a href="{{ route('help-center') }}">Help Center</a></li>
                        <li><a href="{{ route('knowledge-base') }}">Knowledge Base</a></li>
                        <li><a href="#">FAQs</a></li>
                        <li><a href="#">Server Status</a></li>
                        <li><a href="{{ route('contact') }}">Contact Support</a></li>
                    </ul>

                </nav>

            </div>


            <!-- FOOTER BOTTOM -->
            <div class="cm-footer-bottom">

                <p class="cm-footer-copyright">
                    © <?php echo date('Y'); ?> CloudMate.
                    All rights reserved.
                </p>

                <div class="cm-footer-links">

                    <a href="#">Privacy Policy</a>

                    <a href="#">Terms of Service</a>

                    <a href="#">Refund Policy</a>

                </div>

            </div>

        </div>

    </footer>
