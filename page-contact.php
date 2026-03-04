<?php
/**
 * Template Name: Contact Us
 */

get_header();
?>

<main id="primary" class="site-main">

    <!-- Contact Header Section -->
    <section class="page-header-section">
        <div class="container section-header">
            <div class="section-title">
                <h1>Get in Touch with Estatein</h1>
                <p>Welcome to Estatein's Contact Us page. We're here to assist you with any inquiries, requests, or feedback you may have.</p>
            </div>
        </div>
    </section>

    <!-- Contact Form & Details Section -->
    <section class="contact-section">
        <div class="container contact-grid">
            <div class="contact-form-wrapper">
                <h3>Let's Connect</h3>
                <p>We're excited to connect with you and learn more about your real estate goals.</p>
                <form class="contact-form" action="" method="post">
                    <div class="input-row">
                        <div class="input-group">
                            <label for="first_name">First Name</label>
                            <input type="text" id="first_name" name="first_name" placeholder="Enter First Name" required>
                        </div>
                        <div class="input-group">
                            <label for="last_name">Last Name</label>
                            <input type="text" id="last_name" name="last_name" placeholder="Enter Last Name" required>
                        </div>
                    </div>
                    <div class="input-row">
                        <div class="input-group">
                            <label for="email">Email</label>
                            <input type="email" id="email" name="email" placeholder="Enter your Email" required>
                        </div>
                        <div class="input-group">
                            <label for="phone">Phone</label>
                            <input type="tel" id="phone" name="phone" placeholder="Enter Phone Number">
                        </div>
                    </div>
                    <div class="input-group">
                        <label for="message">Message</label>
                        <textarea id="message" name="message" rows="5" placeholder="Enter your Message here" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary" style="width: 100%;">Send Your Message</button>
                </form>
            </div>

            <div class="contact-info-wrapper">
                <h3>Our Offices</h3>
                <p>Estatein is a global real estate agency with a presence in many major cities around the world.</p>
                <div class="office-cards">
                    <div class="office-card">
                        <span>Regional Office</span>
                        <h4>Main Headquarters</h4>
                        <p>123 Estatein Blvd, Suite 400<br>New York, NY 10001</p>
                        <a href="#" class="btn btn-outline">Get Direction</a>
                    </div>
                    <div class="office-card">
                        <span>Branch Office</span>
                        <h4>West Coast Hub</h4>
                        <p>456 Valley Road, Floor 2<br>San Francisco, CA 94105</p>
                        <a href="#" class="btn btn-outline">Get Direction</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

</main><!-- #main -->

<?php
get_footer();
