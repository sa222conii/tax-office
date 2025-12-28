<?php
/**
 * Template Name: Front Page
 */

get_header(); ?>

<main>
    <!-- Hero Section -->
    <?php
    $hero_bg = get_field('hero_background_image');
    $hero_bg_url = $hero_bg ? $hero_bg['url'] : 'https://images.unsplash.com/photo-1630283017802-785b7aff9aac?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&q=80&w=1920';
    ?>
    <section class="hero-section" id="heroSection"
        style="background-image: url('<?php echo esc_url($hero_bg_url); ?>');">
        <div class="hero-overlay"></div>
        <div class="hero-content">
            <h1 id="heroTitle"><?php echo esc_html(get_field('hero_title', 'option') ?: get_bloginfo('name')); ?></h1>
            <p id="heroSubtitle">
                <?php echo esc_html(get_field('hero_subtitle', 'option') ?: get_bloginfo('description')); ?>
            </p>
            <div class="hero-buttons">
                <a href="<?php echo esc_url(home_url('/contact')); ?>" class="btn btn-hero-primary btn-lg">無料相談のご予約</a>
                <a href="<?php echo esc_url(home_url('/services')); ?>" class="btn btn-hero-outline btn-lg">サービス一覧</a>
            </div>
        </div>
    </section>

    <!-- Strengths Section -->
    <section class="section section-bg-white">
        <div class="container">
            <div class="section-header">
                <span class="badge badge-navy">Our Strengths</span>
                <h2 class="text-navy">田中税理士事務所の3つの強み</h2>
                <p>お客様に選ばれ続ける理由があります</p>
            </div>
            <div class="grid grid-3" id="strengthsGrid">
                <?php if (have_rows('strengths', 'option')): ?>
                    <?php while (have_rows('strengths', 'option')):
                        the_row();
                        $icon_name = get_sub_field('icon'); // Assuming text field 'award', 'clock', 'users' or a select
                        ?>
                        <div class="card card-padding shadow-hover" style="text-align: center;">
                            <div
                                style="width: 64px; height: 64px; margin: 0 auto 1.5rem; color: var(--color-primary); background-color: var(--color-primary-light); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                <!-- Icon rendering is tricky without the SVG map. 
                             We can either reproduce the SVG map in PHP or use font icons.
                             For simplicity, let's assume we use Dashicons or just a placeholder class. 
                             Or, better, copy the SVGs from main.js? 
                             Let's inline one generic icon for safety or try to map. -->
                                <i class="dashicons dashicons-<?php echo esc_attr($icon_name); ?>"
                                    style="font-size: 32px; width: 32px; height: 32px;"></i>
                            </div>
                            <h3 class="text-navy mb-4"><?php echo esc_html(get_sub_field('title')); ?></h3>
                            <p class="text-gray-600"><?php echo wp_kses_post(get_sub_field('description')); ?></p>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <!-- Fallback Static Content (so theme doesn't look empty on install) -->
                    <div class="card card-padding shadow-hover" style="text-align: center;">
                        <div
                            style="width: 64px; height: 64px; margin: 0 auto 1.5rem; color: var(--color-primary); background-color: var(--color-primary-light); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <span class="dashicons dashicons-awards"
                                style="font-size: 32px; width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;"></span>
                        </div>
                        <h3 class="text-navy mb-4">豊富な実績</h3>
                        <p class="text-gray-600">創業30年、顧問先300社以上の信頼と実績。中小企業から個人事業主まで幅広くサポートしています。</p>
                    </div>
                    <div class="card card-padding shadow-hover" style="text-align: center;">
                        <div
                            style="width: 64px; height: 64px; margin: 0 auto 1.5rem; color: var(--color-primary); background-color: var(--color-primary-light); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <span class="dashicons dashicons-clock"
                                style="font-size: 32px; width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;"></span>
                        </div>
                        <h3 class="text-navy mb-4">迅速対応</h3>
                        <p class="text-gray-600">当日相談可能、ご連絡には24時間以内に対応。お客様の大切な時間を無駄にしません。</p>
                    </div>
                    <div class="card card-padding shadow-hover" style="text-align: center;">
                        <div
                            style="width: 64px; height: 64px; margin: 0 auto 1.5rem; color: var(--color-primary); background-color: var(--color-primary-light); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <span class="dashicons dashicons-groups"
                                style="font-size: 32px; width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;"></span>
                        </div>
                        <h3 class="text-navy mb-4">ワンストップサービス</h3>
                        <p class="text-gray-600">税務申告から経営相談、補助金申請まで。あらゆるニーズにお応えします。</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class="section section-bg-gray">
        <div class="container">
            <div class="section-header">
                <span class="badge badge-navy">Services</span>
                <h2 class="text-navy">サービス概要</h2>
                <p>法人・個人を問わず、あらゆる税務ニーズにお応えします</p>
            </div>
            <div class="grid grid-3 mb-8" id="servicesGrid">
                <?php
                // Query Services CPT
                $services_query = new WP_Query(array('post_type' => 'service', 'posts_per_page' => 3));
                if ($services_query->have_posts()):
                    while ($services_query->have_posts()):
                        $services_query->the_post();
                        ?>
                        <a href="<?php the_permalink(); ?>" class="card card-padding shadow-hover flex-column h-full">
                            <div class="mb-4 text-primary">
                                <!-- Icon Placeholder -->
                                <span class="dashicons dashicons-portfolio" style="font-size: 32px;"></span>
                            </div>
                            <h3 class="text-navy mb-2"><?php the_title(); ?></h3>
                            <p class="text-gray-600 mb-4 flex-grow"><?php echo wp_trim_words(get_the_excerpt(), 20); ?></p>
                            <div class="text-primary font-bold flex items-center">
                                詳しく見る
                                <span class="dashicons dashicons-arrow-right-alt2"></span>
                            </div>
                        </a>
                        <?php
                    endwhile;
                    wp_reset_postdata();
                else: ?>
                    <a href="#" class="card card-padding shadow-hover flex-column h-full">
                        <div class="mb-4 text-primary">
                            <span class="dashicons dashicons-media-document"
                                style="font-size: 32px; width: 32px; height: 32px;"></span>
                        </div>
                        <h3 class="text-navy mb-2">法人税務</h3>
                        <p class="text-gray-600 mb-4 flex-grow">顧問契約、決算申告、税務調査対応など、法人のあらゆる税務をサポート</p>
                        <div class="text-primary font-bold flex items-center">
                            詳しく見る
                            <span class="dashicons dashicons-arrow-right-alt2"></span>
                        </div>
                    </a>
                    <a href="#" class="card card-padding shadow-hover flex-column h-full">
                        <div class="mb-4 text-primary">
                            <span class="dashicons dashicons-calculator"
                                style="font-size: 32px; width: 32px; height: 32px;"></span>
                        </div>
                        <h3 class="text-navy mb-2">個人確定申告</h3>
                        <p class="text-gray-600 mb-4 flex-grow">個人事業主、フリーランスの確定申告を丁寧にサポート</p>
                        <div class="text-primary font-bold flex items-center">
                            詳しく見る
                            <span class="dashicons dashicons-arrow-right-alt2"></span>
                        </div>
                    </a>
                    <a href="#" class="card card-padding shadow-hover flex-column h-full">
                        <div class="mb-4 text-primary">
                            <span class="dashicons dashicons-chart-line"
                                style="font-size: 32px; width: 32px; height: 32px;"></span>
                        </div>
                        <h3 class="text-navy mb-2">相続税・贈与税</h3>
                        <p class="text-gray-600 mb-4 flex-grow">相続税の申告、事前対策、贈与税の申告など、資産承継をサポート</p>
                        <div class="text-primary font-bold flex items-center">
                            詳しく見る
                            <span class="dashicons dashicons-arrow-right-alt2"></span>
                        </div>
                    </a>
                <?php endif; ?>
            </div>
            <div class="text-center">
                <a href="<?php echo esc_url(home_url('/services')); ?>" class="btn btn-outline btn-lg">すべてのサービスを見る</a>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="section section-bg-white">
        <div class="container">
            <div class="section-header">
                <span class="badge badge-navy">Testimonials</span>
                <h2 class="text-navy">お客様の声</h2>
                <p>多くのお客様から信頼をいただいています</p>
            </div>
            <div class="grid grid-3" id="testimonialsGrid">
                <?php
                // Query Testimonials CPT
                $testi_query = new WP_Query(array('post_type' => 'testimonial', 'posts_per_page' => 3));
                if ($testi_query->have_posts()):
                    while ($testi_query->have_posts()):
                        $testi_query->the_post();
                        ?>
                        <div class="card card-padding shadow-hover">
                            <div style="display: flex; align-items: center; margin-bottom: 1rem;">
                                <?php if (has_post_thumbnail()): ?>
                                    <?php the_post_thumbnail('thumbnail', array('style' => 'width: 48px; height: 48px; border-radius: 50%; object-fit: cover; margin-right: 1rem;')); ?>
                                <?php else: ?>
                                    <div
                                        style="width: 48px; height: 48px; background: #eee; border-radius: 50%; margin-right: 1rem;">
                                    </div>
                                <?php endif; ?>
                                <div>
                                    <div class="font-bold text-navy"><?php the_title(); ?></div>
                                    <div class="text-sm text-gray-500"><?php echo esc_html(get_field('role')); ?></div>
                                </div>
                            </div>
                            <p class="text-gray-600 italic">"<?php echo get_the_content(); ?>"</p>
                        </div>
                        <?php
                    endwhile;
                    wp_reset_postdata();
                else: ?>
                    <div class="card card-padding shadow-hover">
                        <div style="display: flex; align-items: center; margin-bottom: 1rem;">
                            <img src="https://images.unsplash.com/photo-1737574821698-862e77f044c1?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&q=80&w=400"
                                alt="山田太郎様"
                                style="width: 48px; height: 48px; border-radius: 50%; object-fit: cover; margin-right: 1rem;">
                            <div>
                                <div class="font-bold text-navy">株式会社山田商事 山田太郎様</div>
                            </div>
                        </div>
                        <p class="text-gray-600 italic">
                            "創業時からお世話になっています。税務だけでなく経営相談にも親身に乗っていただき、会社の成長を支えてくれています。レスポンスも早く、いつも助かっています。"</p>
                    </div>
                    <div class="card card-padding shadow-hover">
                        <div style="display: flex; align-items: center; margin-bottom: 1rem;">
                            <img src="https://images.unsplash.com/photo-1649589244330-09ca58e4fa64?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&q=80&w=400"
                                alt="佐藤花子様"
                                style="width: 48px; height: 48px; border-radius: 50%; object-fit: cover; margin-right: 1rem;">
                            <div>
                                <div class="font-bold text-navy">佐藤デザイン事務所 佐藤花子様</div>
                            </div>
                        </div>
                        <p class="text-gray-600 italic">
                            "フリーランスとして独立する際に相談させていただきました。税務のことは全く分からなかったのですが、丁寧に説明してくださり安心してお任せできました。"</p>
                    </div>
                    <div class="card card-padding shadow-hover">
                        <div style="display: flex; align-items: center; margin-bottom: 1rem;">
                            <img src="https://images.unsplash.com/photo-1647884866497-0bacd3f9e388?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&q=80&w=400"
                                alt="鈴木一郎様"
                                style="width: 48px; height: 48px; border-radius: 50%; object-fit: cover; margin-right: 1rem;">
                            <div>
                                <div class="font-bold text-navy">田中建設株式会社 経理部長 鈴木一郎様</div>
                            </div>
                        </div>
                        <p class="text-gray-600 italic">
                            "税務調査の際に頼りになりました。事前準備から当日の対応まで完璧にサポートしていただき、無事に終了することができました。プロフェッショナルな対応に感謝しています。"</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- News Section -->
    <section class="section section-bg-gray">
        <div class="container">
            <div class="flex items-center" style="justify-content: space-between; margin-bottom: 2rem;">
                <div>
                    <span class="badge badge-navy mb-4" style="display: block;">News</span>
                    <h2 class="text-navy">お知らせ・ブログ</h2>
                </div>
                <a href="<?php echo esc_url(home_url('/news')); ?>" class="md-flex items-center text-navy">
                    すべて見る
                </a>
            </div>
            <div id="newsGrid">
                <?php
                // For demo purposes, we are forcing the display of these specific news items
                // regardless of what is in the WordPress database.
                /*
                $news_query = new WP_Query(array('post_type' => 'post', 'posts_per_page' => 3));
                if ($news_query->have_posts()):
                    while ($news_query->have_posts()):
                        $news_query->the_post();
                        // ... dynamic output ...
                    endwhile;
                    wp_reset_postdata();
                else: 
                */
                ?>
                    <div class="card card-padding shadow-hover mb-4" style="display: block; width: 100%;">
                        <div class="flex md-items-center" style="gap: 1.5rem;">
                            <div class="text-gray-500" style="min-width: 100px;">2024.12.01</div>
                            <span class="badge badge-primary">お知らせ</span>
                            <h3 class="text-navy m-0 flex-grow" style="font-size: 1.125rem;">年末年始の営業時間のご案内</h3>
                        </div>
                    </div>
                    <div class="card card-padding shadow-hover mb-4" style="display: block; width: 100%;">
                        <div class="flex md-items-center" style="gap: 1.5rem;">
                            <div class="text-gray-500" style="min-width: 100px;">2024.11.15</div>
                            <span class="badge badge-primary">税務情報</span>
                            <h3 class="text-navy m-0 flex-grow" style="font-size: 1.125rem;">令和6年度税制改正のポイント解説</h3>
                        </div>
                    </div>
                    <div class="card card-padding shadow-hover mb-4" style="display: block; width: 100%;">
                        <div class="flex md-items-center" style="gap: 1.5rem;">
                            <div class="text-gray-500" style="min-width: 100px;">2024.11.01</div>
                            <span class="badge badge-primary">セミナー</span>
                            <h3 class="text-navy m-0 flex-grow" style="font-size: 1.125rem;">中小企業向け節税対策セミナー開催のお知らせ</h3>
                        </div>
                    </div>
                <?php /* endif; */ ?>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="section section-bg-navy">
        <div class="container">
            <div class="text-center mb-8">
                <h2 class="mb-4" style="color: white;">お気軽にご相談ください</h2>
                <p style="font-size: 1.25rem; opacity: 0.9; max-width: 56rem; margin: 0 auto 2rem; color: white;">
                    初回相談は無料です。お客様の課題やご要望をお聞かせください。
                </p>
            </div>
            <div class="grid grid-2" style="max-width: 56rem; margin: 0 auto; gap: 2rem;">
                <div class="card card-padding" style="text-align: center;">
                    <h3 class="text-navy mb-2">お電話でのお問い合わせ</h3>
                    <p class="text-gray-600 mb-4">平日 9:00-18:00</p>
                    <div style="font-size: 1.875rem; font-weight: 700; margin-bottom: 1rem;" class="text-navy">
                        <?php echo esc_html(get_field('phone_number', 'option') ? get_field('phone_number', 'option') : '03-xxxx-xxxx'); ?>
                    </div>
                    <p style="font-size: 0.875rem;" class="text-gray-600">
                        お急ぎの方はお電話でお問い合わせください
                    </p>
                </div>
                <div class="card card-padding" style="text-align: center;">
                    <h3 class="text-navy mb-2">メールでのお問い合わせ</h3>
                    <p class="text-gray-600 mb-4">24時間受付中</p>
                    <a href="<?php echo esc_url(home_url('/contact')); ?>" class="btn btn-primary btn-lg"
                        style="display: block; margin-bottom: 1rem;">
                        お問い合わせフォームへ
                    </a>
                    <p style="font-size: 0.875rem;" class="text-gray-600">
                        24時間以内にご返信いたします
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Access Section -->
    <section class="section section-bg-white">
        <div class="container">
            <div class="section-header">
                <span class="badge badge-navy">Access</span>
                <h2 class="text-navy">アクセス・営業時間</h2>
            </div>
            <div class="grid grid-2">
                <div>
                    <div
                        style="aspect-ratio: 16/9; background-color: var(--color-gray-200); border-radius: 8px; margin-bottom: 1.5rem; display: flex; align-items: center; justify-content: center;">
                        <!-- Google Map Embed Placeholder. WP user should revert to an embed code field or paste iframe -->
                        <?php echo get_field('google_map_embed', 'option') ? get_field('google_map_embed', 'option') : '<div>[Google Map Area]</div>'; ?>
                    </div>
                    <div id="accessInfo">
                        <p><?php echo wp_kses_post(get_field('address', 'option')); ?></p>
                    </div>
                </div>
                <div>
                    <div class="card card-padding mb-4" style="background-color: var(--color-bg);">
                        <h3 class="text-navy mb-4">電車でお越しの方</h3>
                        <?php echo wp_kses_post(get_field('access_train', 'option')); ?>
                    </div>
                    <div class="card card-padding" style="background-color: var(--color-bg);">
                        <h3 class="text-navy mb-4">お車でお越しの方</h3>
                        <p class="text-gray-600">
                            <?php echo wp_kses_post(get_field('access_car', 'option')); ?>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php get_footer(); ?>