<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>

    <header class="site-header">
        <div class="header-container">
            <a href="<?php echo esc_url(home_url('/')); ?>" class="site-logo">
                <div class="logo-icon">
                    <span>税</span>
                </div>
                <div>
                    <div class="logo-text-ja">田中税理士事務所</div>
                    <div class="logo-text-en"><?php echo esc_html(get_field('site_name_en', 'option')); ?></div>
                </div>
            </a>

            <nav class="main-nav">
                <?php
                wp_nav_menu(array(
                    'theme_location' => 'primary',
                    'container' => false,
                    'menu_class' => '',
                    'fallback_cb' => false,
                    'items_wrap' => '%3$s', // Just the items, no ul wrapper so we can style like original or use walker
                ));
                // Note: Original had simple <a> tags. WP standard is <ul>. 
                // We might need to adjust CSS or use a custom Walker to match existing CSS exactly, 
                // or just style the <ul> to look like the flex container.
                // For now, let's output standard WP menu and assume we'll fix CSS.
                ?>
            </nav>

            <div class="header-contact">
                <div class="phone-info">
                    <div class="phone-icon">
                        <!-- SVG Phone Icon -->
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                        </svg>
                    </div>
                    <div>
                        <div class="phone-label">お電話でのお問い合わせ</div>
                        <div class="phone-number">
                            <?php echo esc_html(get_field('phone_number', 'option') ? get_field('phone_number', 'option') : '03-xxxx-xxxx'); ?>
                        </div>
                    </div>
                </div>
                <a href="<?php echo esc_url(home_url('/contact')); ?>" class="btn btn-primary">お問い合わせ</a>
            </div>

            <button class="mobile-menu-toggle" onclick="toggleMobileMenu()">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
        </div>

        <nav class="mobile-nav container" id="mobileNav">
            <?php
            wp_nav_menu(array(
                'theme_location' => 'mobile',
                'container' => false,
                'items_wrap' => '%3$s',
            ));
            ?>
        </nav>
    </header>