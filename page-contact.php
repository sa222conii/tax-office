<?php
/**
 * Template Name: Contact Page
 */

get_header(); ?>

<main>
    <!-- Page Hero -->
    <section class="page-hero">
        <div class="container">
            <span class="badge badge-gold mb-4">Contact</span>
            <h1 class="mb-6"><?php the_title(); ?></h1>
            <div class="page-hero-content">
                <?php the_content(); ?>
            </div>
        </div>
    </section>

    <!-- Contact Methods -->
    <section class="section section-bg-white">
        <div class="container">
            <div class="section-header">
                <h2 class="text-navy">お問い合わせ方法</h2>
                <p>お電話、メール、または下記フォームからお問い合わせください</p>
            </div>
            <div class="grid grid-3 mb-8">
                <div class="card card-padding text-center">
                    <div class="icon-wrapper icon-md icon-orange-bg mb-6" style="margin: 0 auto;">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                        </svg>
                    </div>
                    <h3 class="text-navy mb-3">お電話</h3>
                    <p class="text-gray-600 mb-4" style="font-size: 0.875rem;">平日 9:00-18:00</p>
                    <a href="tel:<?php echo esc_attr(get_field('phone_number', 'option')); ?>"
                        style="font-size: 1.5rem; font-weight: 700; color: var(--color-navy); display: block; margin-bottom: 1rem;">
                        <?php echo esc_html(get_field('phone_number', 'option')); ?>
                    </a>
                    <p style="font-size: 0.875rem; color: var(--color-gray-600);">
                        お急ぎの方はお電話でお問い合わせください
                    </p>
                </div>

                <div class="card card-padding text-center">
                    <div class="icon-wrapper icon-md icon-orange-bg mb-6" style="margin: 0 auto;">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <h3 class="text-navy mb-3">メール</h3>
                    <p class="text-gray-600 mb-4" style="font-size: 0.875rem;">24時間受付</p>
                    <a href="mailto:<?php echo esc_attr(get_field('email', 'option')); ?>"
                        style="font-size: 1.125rem; color: var(--color-navy); display: block; margin-bottom: 1rem; word-break: break-all;">
                        <?php echo esc_html(get_field('email', 'option')); ?>
                    </a>
                    <p style="font-size: 0.875rem; color: var(--color-gray-600);">
                        24時間以内にご返信いたします
                    </p>
                </div>

                <div class="card card-padding text-center"
                    style="background-color: rgba(255, 107, 53, 0.05); border: 2px solid var(--color-orange);">
                    <div class="icon-wrapper icon-md icon-orange-bg mb-6" style="margin: 0 auto;">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <h3 class="text-navy mb-3">お問い合わせフォーム</h3>
                    <p class="text-gray-600 mb-4" style="font-size: 0.875rem;">24時間受付</p>
                    <p style="font-weight: 700; color: var(--color-navy); margin-bottom: 1rem;">おすすめ</p>
                    <p style="font-size: 0.875rem; color: var(--color-gray-600);">
                        下記フォームからお問い合わせください
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Form Section -->
    <section class="section section-bg-gray">
        <div class="container" style="max-width: 56rem;">
            <div class="section-header">
                <h2 class="text-navy">お問い合わせフォーム</h2>
                <p>下記フォームに必要事項をご記入の上、送信してください</p>
            </div>

            <div id="contactFormContainer" class="card card-padding">
                <?php
                // Check if a contact form shortcode override exists, otherwise replicate HTML form
                $cf7_shortcode = get_field('contact_form_shortcode');
                if ($cf7_shortcode) {
                    echo do_shortcode($cf7_shortcode);
                } else {
                    // Warning: This HTML form goes to nowhere unless JS handles it.
                    // We kept the JS handler in main.js, so this will "work" as a demo.
                    ?>
                    <form id="contactForm">
                        <div class="form-row form-row-2">
                            <div class="form-group">
                                <label for="name" class="form-label">お名前 <span class="required">*</span></label>
                                <input type="text" id="name" name="name" class="form-input" placeholder="山田 太郎" required>
                            </div>
                            <div class="form-group">
                                <label for="company" class="form-label">会社名・屋号</label>
                                <input type="text" id="company" name="company" class="form-input" placeholder="株式会社山田商事">
                            </div>
                        </div>
                        <div class="form-row form-row-2">
                            <div class="form-group">
                                <label for="email" class="form-label">メールアドレス <span class="required">*</span></label>
                                <input type="email" id="email" name="email" class="form-input"
                                    placeholder="example@example.com" required>
                            </div>
                            <div class="form-group">
                                <label for="phone" class="form-label">電話番号 <span class="required">*</span></label>
                                <input type="tel" id="phone" name="phone" class="form-input" placeholder="03-1234-5678"
                                    required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="inquiryType" class="form-label">お問い合わせ種別 <span class="required">*</span></label>
                            <select id="inquiryType" name="inquiryType" class="form-select" required>
                                <option value="">選択してください</option>
                                <option value="corporate">法人顧問契約について</option>
                                <option value="individual">個人確定申告について</option>
                                <option value="inheritance">相続税・贈与税について</option>
                                <option value="consulting">経営コンサルティングについて</option>
                                <option value="other">その他</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="message" class="form-label">お問い合わせ内容 <span class="required">*</span></label>
                            <textarea id="message" name="message" class="form-textarea" rows="6"
                                placeholder="ご相談内容を詳しくお聞かせください" required></textarea>
                        </div>
                        <div class="form-notice">
                            <p>
                                <strong>個人情報の取り扱いについて</strong><br>
                                お預かりした個人情報は、お問い合わせへの対応および当事務所のサービス案内のみに使用し、第三者への提供や目的外利用は一切いたしません。
                            </p>
                        </div>
                        <button type="submit" class="btn btn-primary btn-lg" style="width: 100%;">送信する</button>
                    </form>
                    <!-- Success Message Container -->
                    <div id="successMessage" class="card success-message" style="display: none;">
                        <div class="success-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <h3 class="text-navy mb-4">お問い合わせありがとうございます</h3>
                        <p class="text-gray-600 mb-2">お問い合わせを受け付けました。</p>
                        <p class="text-gray-600">担当者より24時間以内にご連絡させていただきます。</p>
                    </div>
                    <?php
                }
                ?>
            </div>
        </div>
    </section>

    <!-- Office Info -->
    <section class="section section-bg-white">
        <div class="container">
            <div class="section-header">
                <span class="badge badge-navy">Office</span>
                <h2 class="text-navy">事務所情報</h2>
            </div>
            <div class="grid grid-2">
                <div>
                    <div
                        style="aspect-ratio: 16/9; background-color: var(--color-gray-200); border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                        <!-- Map Placeholder -->
                        <?php echo get_field('google_map_embed', 'option') ? get_field('google_map_embed', 'option') : '<div style="color:#999;">Google Map</div>'; ?>
                    </div>
                </div>
                <div>
                    <div class="card card-padding mb-6" style="background-color: var(--color-bg);">
                        <!-- Office Contact Info -->
                        <div style="margin-bottom: 1rem; display: flex; align-items: flex-start;">
                            <div
                                style="width: 20px; height: 20px; margin-right: 0.75rem; margin-top: 0.25rem; color: var(--color-navy); flex-shrink: 0;">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </div>
                            <div>
                                <div style="font-weight: 700; margin-bottom: 0.25rem;">所在地</div>
                                <div class="text-gray-600">
                                    <?php echo wp_kses_post(get_field('address', 'option')); ?>
                                </div>
                            </div>
                        </div>
                        <div style="margin-bottom: 1rem; display: flex; align-items: flex-start;">
                            <div
                                style="width: 20px; height: 20px; margin-right: 0.75rem; margin-top: 0.25rem; color: var(--color-navy); flex-shrink: 0;">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                </svg>
                            </div>
                            <div>
                                <div style="font-weight: 700; margin-bottom: 0.25rem;">電話番号</div>
                                <div class="text-gray-600">
                                    <?php echo esc_html(get_field('phone_number', 'option')); ?></div>
                            </div>
                        </div>
                        <div style="margin-bottom: 1rem; display: flex; align-items: flex-start;">
                            <div
                                style="width: 20px; height: 20px; margin-right: 0.75rem; margin-top: 0.25rem; color: var(--color-navy); flex-shrink: 0;">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <div>
                                <div style="font-weight: 700; margin-bottom: 0.25rem;">メールアドレス</div>
                                <div class="text-gray-600"><?php echo esc_html(get_field('email', 'option')); ?></div>
                            </div>
                        </div>
                        <div style="display: flex; align-items: flex-start;">
                            <div
                                style="width: 20px; height: 20px; margin-right: 0.75rem; margin-top: 0.25rem; color: var(--color-navy); flex-shrink: 0;">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div>
                                <div style="font-weight: 700; margin-bottom: 0.25rem;">営業時間</div>
                                <div class="text-gray-600">
                                    <?php echo wp_kses_post(get_field('business_hours', 'option')); ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card card-padding" style="background-color: var(--color-bg);">
                        <h4 class="text-navy mb-4">アクセス</h4>
                        <div class="text-gray-700" style="font-size: 0.875rem;">
                            <!-- Just dumping the train info from options or ACF if available, else static placeholder -->
                            <?php echo wp_kses_post(get_field('access_train', 'option')); ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ (Static for now, or use ACF Repeater) -->
    <section class="section section-bg-gray">
        <div class="container" style="max-width: 56rem;">
            <div class="section-header">
                <h2 class="text-navy">よくある質問</h2>
            </div>
            <div style="display: grid; gap: 1rem;">
                <?php if (have_rows('faq', 'option')): ?>
                    <?php while (have_rows('faq', 'option')):
                        the_row(); ?>
                        <div class="card card-padding">
                            <h4 class="text-navy mb-3">Q. <?php echo esc_html(get_sub_field('question')); ?></h4>
                            <p class="text-gray-600">A. <?php echo wp_kses_post(get_sub_field('answer')); ?></p>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <!-- Static Fallback -->
                    <div class="card card-padding">
                        <h4 class="text-navy mb-3">Q. 初回相談は本当に無料ですか？</h4>
                        <p class="text-gray-600">A. はい、完全無料です。お客様の状況をヒアリングし、最適なサービスをご提案させていただきます。お気軽にご相談ください。</p>
                    </div>
                    <div class="card card-padding">
                        <h4 class="text-navy mb-3">Q. 土日や夜間の相談は可能ですか？</h4>
                        <p class="text-gray-600">A. 事前にご予約いただければ、土日や夜間のご相談も可能です。お気軽にお問い合わせください。</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>
</main>

<?php get_footer(); ?>