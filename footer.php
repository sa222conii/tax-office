<footer class="site-footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-office-info">
                <div class="flex items-center">
                    <div class="logo-icon">
                        <span>税</span>
                    </div>
                    <div class="logo-text-ja"><?php bloginfo('name'); ?></div>
                </div>
                <div class="footer-info">
                    <div class="footer-info-item">
                        <!-- Map Icon -->
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <span><?php echo wp_kses_post(get_field('address', 'option')); ?></span>
                    </div>
                    <div class="footer-info-item">
                        <!-- Phone Icon -->
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                        </svg>
                        <span><?php echo esc_html(get_field('phone_number', 'option')); ?></span>
                    </div>
                    <div class="footer-info-item">
                        <!-- Mail Icon -->
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                        <span><?php echo esc_html(get_field('email', 'option')); ?></span>
                    </div>
                    <div class="footer-info-item">
                        <!-- Clock Icon -->
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span><?php echo wp_kses_post(get_field('business_hours', 'option')); ?></span>
                    </div>
                </div>
            </div>

            <div class="footer-section">
                <h4>サイトマップ</h4>
                <ul>
                    <li><a href="<?php echo esc_url(home_url('/')); ?>">ホーム</a></li>
                    <li><a href="<?php echo esc_url(home_url('/services')); ?>">サービス</a></li>
                    <li><a href="<?php echo esc_url(home_url('/pricing')); ?>">料金</a></li>
                    <li><a href="<?php echo esc_url(home_url('/about')); ?>">事務所案内</a></li>
                    <li><a href="<?php echo esc_url(home_url('/contact')); ?>">お問い合わせ</a></li>
                </ul>
            </div>

            <div class="footer-section">
                <h4>サービス</h4>
                <ul>
                    <li><a href="<?php echo esc_url(home_url('/services/#corporate')); ?>">法人向けサービス</a></li>
                    <li><a href="<?php echo esc_url(home_url('/services/#individual')); ?>">個人向けサービス</a></li>
                    <li><a href="<?php echo esc_url(home_url('/services/#inheritance')); ?>">相続・贈与税</a></li>
                    <li><a href="<?php echo esc_url(home_url('/services/#consulting')); ?>">経営コンサルティング</a></li>
                </ul>
            </div>

            <div class="footer-section">
                <h4>フォローする</h4>
                <div class="footer-social">
                    <a href="<?php echo esc_url(get_field('facebook_url', 'option')); ?>">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z" />
                        </svg>
                    </a>
                    <a href="<?php echo esc_url(get_field('twitter_url', 'option')); ?>">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z" />
                        </svg>
                    </a>
                </div>
                <ul>
                    <li><a href="<?php echo esc_url(home_url('/privacy')); ?>">プライバシーポリシー</a></li>
                    <li><a href="<?php echo esc_url(home_url('/privacy')); ?>">利用規約</a></li>
                </ul>
            </div>
        </div>

        <div class="footer-bottom">
            <p>&copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?>. All rights reserved.</p>
        </div>
    </div>
</footer>
<?php wp_footer(); ?>
</body>

</html>