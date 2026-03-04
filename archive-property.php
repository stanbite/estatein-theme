<?php
/**
 * The template for displaying property archive pages.
 */

get_header();
?>

<main id="primary" class="site-main">

    <!-- Properties Archive Header Section -->
    <section class="page-header-section">
        <div class="container section-header">
            <div class="section-title">
                <h1>Find Your Dream Property</h1>
                <p>Welcome to Estatein, where your dream property awaits in every corner of our beautiful world.</p>
            </div>
        </div>
    </section>

    <!-- Search/Filter Bar (Static for design) -->
    <section class="search-filter-section">
        <div class="container">
            <div class="search-bar">
                <input type="text" placeholder="Search for properties...">
                <button class="btn btn-primary">Find Property</button>
            </div>
        </div>
    </section>

    <!-- Properties Grid -->
    <section class="properties-section">
        <div class="container properties-grid">
            <?php if ( have_posts() ) : ?>
                <?php while ( have_posts() ) : the_post(); ?>
                    <div class="property-card">
                        <div class="property-image">
                            <?php if ( has_post_thumbnail() ) {
                                the_post_thumbnail( 'large' );
                            } else { ?>
                                <img src="https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?q=80&w=800&auto=format&fit=crop" alt="Property Placeholder">
                            <?php } ?>
                        </div>
                        <div class="property-content">
                            <h3><?php the_title(); ?></h3>
                            <div class="property-desc">
                                <?php the_excerpt(); ?>
                            </div>
                            <div class="property-features">
                                <span>🛏 <?php echo get_post_meta( get_the_ID(), 'bedrooms', true ) ?: '3'; ?>-Bedroom</span>
                                <span>🛁 <?php echo get_post_meta( get_the_ID(), 'bathrooms', true ) ?: '2'; ?>-Bathroom</span>
                                <span>📐 <?php echo get_post_meta( get_the_ID(), 'property_type', true ) ?: 'Villa'; ?></span>
                            </div>
                            <div class="property-footer">
                                <div class="price">
                                    <span class="price-label">Price</span>
                                    <span class="price-value">$<?php echo get_post_meta( get_the_ID(), 'price', true ) ?: '500,000'; ?></span>
                                </div>
                                <a href="<?php the_permalink(); ?>" class="btn btn-primary">View Property Details</a>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
                
                <div class="pagination">
                    <?php
                    the_posts_pagination( array(
                        'prev_text' => __( 'Previous', 'estatein' ),
                        'next_text' => __( 'Next', 'estatein' ),
                    ) );
                    ?>
                </div>

            <?php else : ?>
                <p><?php esc_html_e( 'Sorry, no properties found.', 'estatein' ); ?></p>
            <?php endif; ?>
        </div>
    </section>

</main><!-- #main -->

<?php
get_footer();
