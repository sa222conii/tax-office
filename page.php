<?php
/**
 * The template for displaying all pages
 */

get_header(); ?>

<main>
    <!-- Page Hero -->
    <section class="page-hero">
        <div class="container">
            <h1 class="mb-6"><?php the_title(); ?></h1>
        </div>
    </section>

    <!-- Content -->
    <section class="section section-bg-white">
        <div class="container">
            <div class="card card-padding">
                <?php
                while (have_posts()):
                    the_post();
                    the_content();
                endwhile;
                ?>
            </div>
        </div>
    </section>
</main>

<?php get_footer(); ?>