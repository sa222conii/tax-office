<?php
/**
 * The template for displaying all single posts
 */

get_header(); ?>

<main>
    <!-- Page Hero -->
    <section class="page-hero">
        <div class="container">
            <span class="badge badge-gold mb-4">News</span>
            <h1 class="mb-6"><?php the_title(); ?></h1>
            <div class="text-sm">
                <span class="mr-4"><?php echo get_the_date('Y.m.d'); ?></span>
                <span
                    class="badge badge-primary-outline"><?php $cats = get_the_category();
                    echo $cats ? $cats[0]->name : 'お知らせ'; ?></span>
            </div>
        </div>
    </section>

    <!-- Content -->
    <section class="section section-bg-white">
        <div class="container" style="max-width: 56rem;">
            <div class="card card-padding article-content">
                <?php
                while (have_posts()):
                    the_post();
                    if (has_post_thumbnail()) {
                        echo '<div class="post-thumbnail mb-6">';
                        the_post_thumbnail('large', array('style' => 'width:100%; height:auto; border-radius:8px;'));
                        echo '</div>';
                    }
                    the_content();
                endwhile;
                ?>
            </div>

            <div class="text-center mt-8">
                <a href="<?php echo esc_url(home_url('/news')); ?>" class="btn btn-outline">お知らせ一覧に戻る</a>
            </div>
        </div>
    </section>
</main>

<?php get_footer(); ?>