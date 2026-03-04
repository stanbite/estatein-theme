<?php
/**
 * The template for displaying all single property posts
 */

get_header();
?>

<main id="primary" class="site-main">

    <?php while ( have_posts() ) : the_post(); ?>

        <!-- Single Property Header -->
        <section class="single-property-header">
            <div class="container section-header">
                <div class="section-title">
                    <h1><?php text_domain_title(); // Replaces the_title() for generic single ?>
                    <?php the_title(); ?></h1>
                    <p class="property-location">📍 <?php echo get_post_meta( get_the_ID(), 'location', true ) ?: 'Malibu, California'; ?></p>
                </div>
                <div class="single-price">
                    <span class="price-label">Price</span>
                    <span class="price-value">$<?php echo get_post_meta( get_the_ID(), 'price', true ) ?: '5,500,000'; ?></span>
                </div>
            </div>
        </section>

        <!-- Property Gallery Images -->
        <section class="property-gallery">
            <div class="container">
                <div class="gallery-main">
                     <?php if ( has_post_thumbnail() ) {
                        the_post_thumbnail( 'full' );
                    } else { ?>
                        <img src="https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?q=80&w=1400&auto=format&fit=crop" alt="Main Property Image">
                    <?php } ?>
                </div>
            </div>
        </section>

        <!-- Property Information -->
        <section class="property-details-section">
            <div class="container property-details-grid">
                
                <div class="property-description-box">
                    <h3>Description</h3>
                    <div class="contentArea">
                        <?php the_content(); ?>
                        <p>Discover your own piece of paradise with the Seaside Serenity Villa. With an open floor plan, breathtaking ocean views from every room, and direct access to a pristine sandy beach, this property is the epitome of coastal living.</p>
                    </div>
                </div>
                
                <div class="property-key-features">
                    <h3>Key Features and Amenities</h3>
                    <ul class="features-list">
                        <li>Expansive oceanfront terrace for outdoor entertaining</li>
                        <li>Gourmet kitchen with top-of-the-line appliances</li>
                        <li>Private beach access for morning strolls and sunset views</li>
                        <li>Master suite with a spa-inspired bathroom and ocean-facing balcony</li>
                        <li>Private garage and ample storage space</li>
                    </ul>
                </div>
                
            </div>
        </section>

    <?php endwhile; // End of the loop. ?>

</main><!-- #main -->

<?php
get_footer();
