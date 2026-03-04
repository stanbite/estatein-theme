<?php
/**
 * The template for displaying the footer
 */
?>

    <footer id="colophon" class="site-footer">
        <div class="container">
            <div class="footer-top">
                <div class="footer-cta">
                    <h2 class="cta-title">Start Your Real Estate Journey Today</h2>
                    <p class="cta-desc">Your dream property is just a click away. Whether you're looking for a new home, a strategic investment, or expert real estate advice, Estatein is here to assist you every step of the way.</p>
                </div>
                <div class="cta-button">
                    <a href="#" class="btn btn-primary">Explore Properties</a>
                </div>
            </div>

            <div class="footer-widgets">
                <div class="widget-column branding-widget">
                    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="brand-logo">
                        <svg width="32" height="32" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <rect width="32" height="32" rx="16" fill="#703BF7"/>
                            <path d="M11 16L16 11L21 16H11Z" fill="white"/>
                            <path d="M11 21L16 16L21 21H11Z" fill="white"/>
                        </svg>
                        <span>Estatein</span>
                    </a>
                    <div class="subscribe-form">
                        <div class="input-wrapper">
                            <input type="email" placeholder="Enter Your Email">
                            <button type="submit">→</button>
                        </div>
                    </div>
                </div>

                <div class="widget-column">
                    <h3>Home</h3>
                    <ul>
                        <li><a href="#">Hero Section</a></li>
                        <li><a href="#">Features</a></li>
                        <li><a href="#">Properties</a></li>
                        <li><a href="#">Testimonials</a></li>
                        <li><a href="#">FAQ's</a></li>
                    </ul>
                </div>

                <div class="widget-column">
                    <h3>About Us</h3>
                    <ul>
                        <li><a href="#">Our Story</a></li>
                        <li><a href="#">Our Works</a></li>
                        <li><a href="#">How It Works</a></li>
                        <li><a href="#">Our Team</a></li>
                        <li><a href="#">Our Clients</a></li>
                    </ul>
                </div>

                <div class="widget-column">
                    <h3>Properties</h3>
                    <ul>
                        <li><a href="#">Portfolio</a></li>
                        <li><a href="#">Categories</a></li>
                    </ul>
                </div>

                <div class="widget-column">
                    <h3>Services</h3>
                    <ul>
                        <li><a href="#">Valuation Mastery</a></li>
                        <li><a href="#">Strategic Marketing</a></li>
                        <li><a href="#">Negotiation Wizardry</a></li>
                        <li><a href="#">Closing Success</a></li>
                        <li><a href="#">Property Management</a></li>
                    </ul>
                </div>
                
                <div class="widget-column">
                    <h3>Contact Us</h3>
                    <ul>
                        <li><a href="#">Contact Form</a></li>
                        <li><a href="#">Our Offices</a></li>
                    </ul>
                </div>
            </div>

            <div class="footer-bottom">
                <div class="footer-copyright">
                    <p>&copy; <?php echo date('Y'); ?> Estatein. All Rights Reserved. &nbsp;|&nbsp; <a href="#">Terms & Conditions</a></p>
                </div>
                <div class="footer-social">
                    <a href="#" aria-label="Facebook">F</a>
                    <a href="#" aria-label="LinkedIn">In</a>
                    <a href="#" aria-label="Twitter">T</a>
                    <a href="#" aria-label="YouTube">Y</a>
                </div>
            </div>
        </div>
    </footer><!-- #colophon -->
</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>
