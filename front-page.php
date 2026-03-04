<?php
/**
 * The front page template file
 */

get_header();
?>

<main id="primary" class="site-main">

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container hero-container">
            <div class="hero-content">
                <h1 class="hero-title">Discover Your Dream<br>Property with Estatein</h1>
                <p class="hero-desc">Your journey to finding the perfect property begins here. Explore our listings to find the home that matches your dreams.</p>
                <div class="hero-actions">
                    <a class="btn btn-outline" href="#">Learn More</a>
                    <a class="btn btn-primary" href="#">Browse Properties</a>
                </div>
                
                <div class="hero-stats">
                    <div class="stat-item">
                        <span class="stat-number">200+</span>
                        <span class="stat-label">Happy Customers</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number">10k+</span>
                        <span class="stat-label">Properties For Clients</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number">16+</span>
                        <span class="stat-label">Years of Experience</span>
                    </div>
                </div>
            </div>
            <div class="hero-visual">
                <!-- Using a placeholder image matching the blue glass building in the design -->
                <div class="hero-image-wrapper">
                    <img src="https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?q=80&w=1200&auto=format&fit=crop" alt="Modern Building">
                    <div class="hero-badge">
                        <svg width="40" height="40" viewBox="0 0 40 40" fill="none"><circle cx="20" cy="20" r="19" stroke="#262626" stroke-width="2"/><path d="M20 10V30M10 20H30" stroke="white" stroke-width="2"/></svg>
                        <span>Discover Your Smart Property with Estatein</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Matrix -->
    <section class="features-section">
        <div class="container">
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">🏠</div>
                    <h3>Find Your Dream Home</h3>
                    <a href="#" class="arrow-link">↗</a>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">💎</div>
                    <h3>Unlock Property Value</h3>
                    <a href="#" class="arrow-link">↗</a>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">🏢</div>
                    <h3>Effortless Property Management</h3>
                    <a href="#" class="arrow-link">↗</a>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">📈</div>
                    <h3>Smart Investments, Informed Decisions</h3>
                    <a href="#" class="arrow-link">↗</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Properties -->
    <section class="properties-section">
        <div class="container section-header">
            <div class="section-title">
                <h2>Featured Properties</h2>
                <p>Explore our handpicked selection of featured properties. Each listing offers a glimpse into exceptional homes and investments available through Estatein.</p>
            </div>
            <a href="#" class="btn btn-outline">View All Properties</a>
        </div>
        
        <div class="container properties-grid">
            <!-- Property 1 -->
            <div class="property-card">
                <div class="property-image">
                    <img src="https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?q=80&w=800&auto=format&fit=crop" alt="Seaside Serenity Villa">
                </div>
                <div class="property-content">
                    <h3>Seaside Serenity Villa</h3>
                    <p class="property-desc">A stunning 4-bedroom, 3-bath home in a peaceful suburban neighborhood... <a href="#">Read More</a></p>
                    <div class="property-features">
                        <span>🛏 4-Bedroom</span>
                        <span>🛁 3-Bathroom</span>
                        <span>📐 Villa</span>
                    </div>
                    <div class="property-footer">
                        <div class="price">
                            <span class="price-label">Price</span>
                            <span class="price-value">$550,000</span>
                        </div>
                        <a href="#" class="btn btn-primary">View Property Details</a>
                    </div>
                </div>
            </div>

            <!-- Property 2 -->
            <div class="property-card">
                <div class="property-image">
                    <img src="https://images.unsplash.com/photo-1545324418-cc1a3fa10c00?q=80&w=800&auto=format&fit=crop" alt="Metropolitan Haven">
                </div>
                <div class="property-content">
                    <h3>Metropolitan Haven</h3>
                    <p class="property-desc">A chic and fully-furnished 2-bedroom apartment with panoramic city views... <a href="#">Read More</a></p>
                    <div class="property-features">
                        <span>🛏 2-Bedroom</span>
                        <span>🛁 2-Bathroom</span>
                        <span>📐 Villa</span>
                    </div>
                    <div class="property-footer">
                        <div class="price">
                            <span class="price-label">Price</span>
                            <span class="price-value">$650,000</span>
                        </div>
                        <a href="#" class="btn btn-primary">View Property Details</a>
                    </div>
                </div>
            </div>

            <!-- Property 3 -->
            <div class="property-card">
                <div class="property-image">
                    <img src="https://images.unsplash.com/photo-1512917774080-9991f1c4c750?q=80&w=800&auto=format&fit=crop" alt="Rustic Retreat Cottage">
                </div>
                <div class="property-content">
                    <h3>Rustic Retreat Cottage</h3>
                    <p class="property-desc">An elegant 3-bedroom, 2.5-bathroom townhouse in a gated community... <a href="#">Read More</a></p>
                    <div class="property-features">
                        <span>🛏 3-Bedroom</span>
                        <span>🛁 3-Bathroom</span>
                        <span>📐 Villa</span>
                    </div>
                    <div class="property-footer">
                        <div class="price">
                            <span class="price-label">Price</span>
                            <span class="price-value">$550,000</span>
                        </div>
                        <a href="#" class="btn btn-primary">View Property Details</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    <section class="testimonials-section">
        <div class="container section-header">
            <div class="section-title">
                <h2>What Our Clients Say</h2>
                <p>Read the success stories and heartfelt testimonials from our valued clients. Discover why they chose Estatein for their real estate needs.</p>
            </div>
            <a href="#" class="btn btn-outline">View All Testimonials</a>
        </div>
        
        <div class="container testimonials-grid">
            <div class="testimonial-card">
                <div class="rating">★★★★★</div>
                <h3>Exceptional Service!</h3>
                <p>"Our experience with Estatein was outstanding. Their team's dedication and professionalism made finding our dream home a breeze. Highly recommended!"</p>
                <div class="client-info">
                    <div class="client-avatar"><img src="https://i.pravatar.cc/150?u=1" alt="Wade Warren"></div>
                    <div>
                        <strong>Wade Warren</strong>
                        <span>USA, California</span>
                    </div>
                </div>
            </div>
            <div class="testimonial-card">
                <div class="rating">★★★★★</div>
                <h3>Efficient and Reliable</h3>
                <p>"Estatein provided us with top-notch service. They helped us sell our property quickly and at a great price. We couldn't be happier with crop result."</p>
                <div class="client-info">
                    <div class="client-avatar"><img src="https://i.pravatar.cc/150?u=2" alt="Emelie Thomson"></div>
                    <div>
                        <strong>Emelie Thomson</strong>
                        <span>USA, Florida</span>
                    </div>
                </div>
            </div>
            <div class="testimonial-card">
                <div class="rating">★★★★★</div>
                <h3>Trusted Advisors</h3>
                <p>"The Estatein team guided us through the entire buying process. Their knowledge and commitment to our needs were impressive. Thank you for your support!"</p>
                <div class="client-info">
                    <div class="client-avatar"><img src="https://i.pravatar.cc/150?u=3" alt="John Mans"></div>
                    <div>
                        <strong>John Mans</strong>
                        <span>USA, Nevada</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="faq-section">
        <div class="container section-header">
            <div class="section-title">
                <h2>Frequently Asked Questions</h2>
                <p>Find answers to common questions about Estatein's services, property listings, and the real estate process. We're here to provide clarity and assist you every step of the way.</p>
            </div>
            <a href="#" class="btn btn-outline">View All FAQ's</a>
        </div>
        
        <div class="container faq-grid">
            <div class="faq-card">
                <h3>How do I search for properties on Estatein?</h3>
                <p>Learn how to use our user-friendly search tools to find properties that match your criteria.</p>
                <a class="btn btn-outline" href="#">Read More</a>
            </div>
            <div class="faq-card">
                <h3>What documents do I need to sell my property through Estatein?</h3>
                <p>Find out about the necessary documentation for listing your property with us.</p>
                <a class="btn btn-outline" href="#">Read More</a>
            </div>
            <div class="faq-card">
                <h3>How can I contact an Estatein agent?</h3>
                <p>Discover the different ways you can get in touch with our experienced agents.</p>
                <a class="btn btn-outline" href="#">Read More</a>
            </div>
        </div>
    </section>

</main><!-- #main -->

<?php
get_footer();
