<?php
/**
 * Template Name: Services Page
 */

get_header(); ?>

<main>
    <!-- Page Hero -->
    <section class="page-hero">
        <div class="container">
            <span class="badge badge-gold mb-4">Services</span>
            <h1 class="mb-6"><?php the_title(); ?></h1>
            <div class="page-hero-content">
                <?php the_content(); ?>
            </div>
        </div>
    </section>

    <!-- Corporate Services -->
    <section id="corporate" class="section section-bg-white">
        <div class="container">
            <div class="section-header">
                <div class="icon-wrapper icon-md icon-navy-bg mb-4" style="margin: 0 auto;">
                    <!-- Icon -->
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                        style="width: 32px; height: 32px;">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                </div>
                <h2 class="text-navy">法人向けサービス</h2>
                <p>中小企業の経営をトータルでサポートします</p>
            </div>
            <div class="grid grid-2" id="corporateServicesGrid">
                <?php if (have_rows('corporate_services')): ?>
                    <?php while (have_rows('corporate_services')):
                        the_row(); ?>
                        <div class="card card-padding">
                            <div class="icon-wrapper icon-md icon-orange-bg mb-6">
                                <!-- Icon Placeholder: Assuming user picks an icon or uploads -->
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                            </div>
                            <h3 class="text-navy mb-3"><?php echo esc_html(get_sub_field('title')); ?></h3>
                            <p class="text-gray-600 mb-6"><?php echo wp_kses_post(get_sub_field('description')); ?></p>
                            <div>
                                <?php if (have_rows('features')): ?>
                                    <?php while (have_rows('features')):
                                        the_row(); ?>
                                        <div class="flex items-center mb-2">
                                            <div
                                                style="width: 20px; height: 20px; margin-right: 0.5rem; margin-top: 0.125rem; color: var(--color-orange); flex-shrink: 0;">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                                    stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                            </div>
                                            <span style="font-size: 0.875rem;"
                                                class="text-gray-700"><?php echo esc_html(get_sub_field('feature_text')); ?></span>
                                        </div>
                                    <?php endwhile; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="alert alert-info">Please add Corporate Services in the backend.</div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Individual Services -->
    <section id="individual" class="section section-bg-gray">
        <div class="container">
            <div class="section-header">
                <div class="icon-wrapper icon-md icon-navy-bg mb-4" style="margin: 0 auto;">
                    <!-- Icon Users -->
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                        style="width: 32px; height: 32px;">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                </div>
                <h2 class="text-navy">個人向けサービス</h2>
                <p>個人事業主から資産家まで、幅広くサポートします</p>
            </div>
            <div class="grid grid-2" id="individualServicesGrid">
                <?php if (have_rows('individual_services')): ?>
                    <?php while (have_rows('individual_services')):
                        the_row(); ?>
                        <div class="card card-padding">
                            <div class="icon-wrapper icon-md icon-orange-bg mb-6">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                            </div>
                            <h3 class="text-navy mb-3"><?php echo esc_html(get_sub_field('title')); ?></h3>
                            <p class="text-gray-600 mb-6"><?php echo wp_kses_post(get_sub_field('description')); ?></p>
                            <div>
                                <?php if (have_rows('features')): ?>
                                    <?php while (have_rows('features')):
                                        the_row(); ?>
                                        <div class="flex items-center mb-2">
                                            <div
                                                style="width: 20px; height: 20px; margin-right: 0.5rem; margin-top: 0.125rem; color: var(--color-orange); flex-shrink: 0;">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                                    stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                            </div>
                                            <span style="font-size: 0.875rem;"
                                                class="text-gray-700"><?php echo esc_html(get_sub_field('feature_text')); ?></span>
                                        </div>
                                    <?php endwhile; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Service Flow -->
    <section class="section section-bg-white">
        <div class="container">
            <div class="section-header">
                <span class="badge badge-navy">Flow</span>
                <h2 class="text-navy">サービスの流れ</h2>
                <p>お問い合わせからサービス開始まで、スムーズに進めます</p>
            </div>
            <div style="max-width: 56rem; margin: 0 auto;" id="serviceFlowContainer">
                <?php if (have_rows('service_flow')):
                    $flow_count = count(get_field('service_flow'));
                    $i = 0;
                    ?>
                    <?php while (have_rows('service_flow')):
                        the_row();
                        $i++; ?>
                        <div style="position: relative; margin-bottom: <?php echo ($i < $flow_count) ? '2rem' : '0'; ?>;">
                            <div class="flex" style="align-items: flex-start;">
                                <div style="flex-shrink: 0;">
                                    <div
                                        style="width: 64px; height: 64px; border-radius: 50%; background-color: var(--color-navy); color: white; display: flex; align-items: center; justify-content: center; position: relative; z-index: 10;">
                                        <span style="font-weight: 700;"><?php echo str_pad($i, 2, '0', STR_PAD_LEFT); ?></span>
                                    </div>
                                    <?php if ($i < $flow_count): ?>
                                        <div
                                            style="position: absolute; left: 32px; top: 64px; width: 2px; height: 64px; background-color: var(--color-gray-300);">
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div style="margin-left: 1.5rem; flex: 1;">
                                    <div class="card" style="padding: 1.5rem; background-color: var(--color-bg);">
                                        <h3 class="text-navy mb-2"><?php echo esc_html(get_sub_field('title')); ?></h3>
                                        <p class="text-gray-600"><?php echo wp_kses_post(get_sub_field('description')); ?></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Pricing CTA -->
    <section class="section section-bg-gray">
        <div class="container text-center" style="max-width: 56rem;">
            <h2 class="text-navy mb-6">料金について</h2>
            <p class="text-gray-600 mb-8" style="font-size: 1.125rem;">
                お客様の状況に合わせた料金プランをご用意しております。<br>
                詳しくは料金表ページをご覧ください。
            </p>
            <a href="<?php echo esc_url(home_url('/pricing')); ?>" class="btn btn-primary btn-lg">
                料金表を見る
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                    style="width:1em; display:inline-block; vertical-align:middle; margin-left:0.5rem;">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
            </a>
        </div>
    </section>
</main>

<?php get_footer(); ?>