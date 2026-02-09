<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>

    <!-- Header -->
    <header id="header" class="header">
        <div class="container header-container">
            <a href="<?php echo home_url(); ?>" class="logo" id="header-logo"><?php bloginfo('name'); ?></a>
            <nav class="nav">
                <ul class="nav-list">
                    <li><a href="#intro">初めての方へ</a></li>
                    <li><a href="#about">当院について</a></li>
                    <li><a href="#services">施術メニュー・料金</a></li>
                    <li><a href="#voice">お客様の声</a></li>
                    <li><a href="#access">アクセス</a></li>
                    <li><a href="#contact" class="cta-button">ご予約・お問い合わせ</a></li>
                </ul>
            </nav>
            <button class="mobile-menu-btn" id="mobile-menu-btn" aria-label="Menu">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>
    </header>

    <!-- Mobile Menu Overlay -->
    <div class="mobile-menu" id="mobile-menu">
        <button class="close-menu-btn" id="close-menu-btn">&times;</button>
        <ul class="mobile-nav-list">
            <li><a href="#intro">初めての方へ</a></li>
            <li><a href="#about">当院について</a></li>
            <li><a href="#services">施術メニュー・料金</a></li>
            <li><a href="#voice">お客様の声</a></li>
            <li><a href="#access">アクセス</a></li>
            <li><a href="#contact">ご予約・お問い合わせ</a></li>
        </ul>
    </div>