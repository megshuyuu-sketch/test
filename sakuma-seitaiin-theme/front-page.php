<?php get_header(); ?>

<main>
    <!-- Hero -->
    <section id="hero" class="hero">
        <div class="hero-content container">
            <h1 class="hero-title"><?php echo get_theme_mod('hero_headline', '痛みのない毎日へ。'); ?></h1>
            <p class="hero-subtitle">
                <?php echo nl2br(get_theme_mod('hero_subheadline', 'どこに行っても良くならない慢性的な痛み、あきらめていませんか？')); ?></p>
            <a href="#contact" class="btn btn-primary hero-cta">まずはご相談ください</a>
        </div>
        <div class="hero-bg"
            style="background-image: url('<?php echo get_theme_mod('hero_image', 'https://images.unsplash.com/photo-1544161515-4ab6ce6db874?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80'); ?>');">
        </div>
    </section>

    <!-- Features -->
    <section id="intro" class="section bg-light">
        <div class="container">
            <h2 class="section-title text-center">当院が選ばれる3つの理由</h2>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon"><i class="fa-solid fa-hand-holding-heart"></i></div>
                    <h3 class="feature-title">バキバキしない優しい施術</h3>
                    <p>強い力で押したり、骨を鳴らすような施術は行いません。筋肉を優しく「揺らす」ことで深層筋を緩め、体を整えます。</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon"><i class="fa-solid fa-user-doctor"></i></div>
                    <h3 class="feature-title">院長による一貫した担当制</h3>
                    <p>毎回担当が変わることはありません。院長がカウンセリングから施術、アフターケアまで責任を持って担当します。</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon"><i class="fa-solid fa-notes-medical"></i></div>
                    <h3 class="feature-title">「根本改善」へのアプローチ</h3>
                    <p>痛みのある部分だけでなく、全身のバランスを調整し、痛みの「根本原因」にアプローチします。</p>
                </div>
            </div>
        </div>
    </section>

    <!-- About -->
    <section id="about" class="section">
        <div class="container about-container">
            <div class="about-image">
                <img src="https://images.unsplash.com/photo-1628177142898-93e36e4e3a50?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80"
                    alt="About">
            </div>
            <div class="about-content">
                <h2 class="section-title">ご挨拶</h2>
                <h3 class="about-name">院長 佐久間 (仮)</h3>
                <div class="about-text">
                    <p>はじめまして、さくま整体院の院長です。<br>
                        当院では「痛みを取る」だけでなく、「痛くならない体を作る」ことを目標としています。<br><br>
                        長年痛みで悩んでいる方、どこに行っても良くならない方、<br>
                        ぜひ一度当院にご相談ください。</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Services -->
    <section id="services" class="section bg-light">
        <div class="container">
            <h2 class="section-title text-center">施術メニュー・料金</h2>
            <div class="services-list">
                <!-- Static for now, can be ACF later -->
                <div class="service-card">
                    <div class="service-info">
                        <h3>一般整体コース</h3>
                        <p class="service-desc">慢性的な肩こり、腰痛、頭痛など、全身のバランスを整え不調を改善する基本コースです。</p>
                        <small>約50分</small>
                    </div>
                    <div class="service-price">6,600円</div>
                </div>
                <div class="service-card">
                    <div class="service-info">
                        <h3>マタニティ整体コース</h3>
                        <p class="service-desc">妊娠中の腰痛や股関節痛、むくみなどをケアします。お腹に負担のかからない姿勢で施術を行います。</p>
                        <small>約50分</small>
                    </div>
                    <div class="service-price">6,600円</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Access -->
    <section id="access" class="section bg-accent-light">
        <div class="container">
            <h2 class="section-title text-center">アクセス</h2>
            <div class="access-container">
                <div class="access-info">
                    <p><i class="fa-solid fa-location-dot"></i> <span>〒567-0868 大阪府茨木市沢良宜西 (住所詳細は確認してください)</span></p>
                    <p><i class="fa-solid fa-train"></i> <span>大阪モノレール「沢良宜駅」徒歩5分</span></p>
                    <p class="tel-number"><i class="fa-solid fa-phone"></i>
                        <span><?php echo get_theme_mod('access_tel', '0120-000-000'); ?></span></p>
                    <table class="hours-table">
                        <tr>
                            <th>月〜金</th>
                            <td>9:00 - 20:00</td>
                        </tr>
                        <tr>
                            <th>土</th>
                            <td>9:00 - 17:00</td>
                        </tr>
                        <tr>
                            <th>日・祝</th>
                            <td>定休日</td>
                        </tr>
                    </table>
                    <a href="tel:<?php echo str_replace('-', '', get_theme_mod('access_tel', '0120-000-000')); ?>"
                        class="btn btn-primary mt-4">お電話で予約する</a>
                </div>
                <div class="access-map">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1000!2d135.568!3d34.793!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMzTCsDQ3JzM0LjgiTiAxMzXCsDM0JzA0LjgiRQ!5e0!3m2!1sja!2sjp!4v1600000000000!5m2!1sja!2sjp"
                        width="100%" height="400" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Stub -->
    <section id="contact" class="section bg-primary text-white text-center">
        <div class="container">
            <h2>ご予約・お問い合わせ</h2>
            <p class="mt-2">お気軽にお電話ください</p>
            <a href="tel:<?php echo str_replace('-', '', get_theme_mod('access_tel', '0120-000-000')); ?>"
                class="btn btn-white mt-4">電話をかける</a>
        </div>
    </section>
</main>

<?php get_footer(); ?>