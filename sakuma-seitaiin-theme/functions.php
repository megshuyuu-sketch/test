<?php
function sakuma_theme_setup()
{
    // タイトルタグのサポート
    add_theme_support('title-tag');
    // サムネイル画像のサポート
    add_theme_support('post-thumbnails');
}
add_action('after_setup_theme', 'sakuma_theme_setup');

function sakuma_theme_scripts()
{
    // スタイルシートの読み込み
    wp_enqueue_style('google-fonts', 'https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@400;500;700&display=swap', array(), null);
    wp_enqueue_style('font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css', array(), '6.4.0');

    // メインスタイルシート (style.css ではなく css/style.css を使う場合、パスを合わせる。今回はルートのstyle.cssに統合したほうがWP的だが、元のCSSを読み込む形にする)
    // ここでは、テーマフォルダ直下の main-style.css として読み込む想定で、後ほど style.css に統合する。
    wp_enqueue_style('main-style', get_template_directory_uri() . '/style.css', array(), '1.0.0');

    // スクリプトの読み込み (main.js はレンダリングロジックを削除してUIのみにする必要があるが、一旦そのまま読み込むとエラーになるので、新しい js/ui.js を作るか、インラインで書く)
    // 今回はハンバーガーメニューなどのUIロジックのみを含むスクリプトをfooterで出力
    wp_enqueue_script('theme-script', get_template_directory_uri() . '/js/script.js', array(), '1.0.0', true);
}
add_action('wp_enqueue_scripts', 'sakuma_theme_scripts');

// カスタマイザー設定 (config.js の代わり)
function sakuma_customize_register($wp_customize)
{
    // セクション: ヒーロー
    $wp_customize->add_section('hero_section', array(
        'title' => __('Hero Section', 'sakuma-seitaiin'),
        'priority' => 30,
    ));

    //setting: headline
    $wp_customize->add_setting('hero_headline', array(
        'default' => '痛みのない毎日へ。',
        'transport' => 'refresh',
    ));
    $wp_customize->add_control('hero_headline', array(
        'label' => __('Headline', 'sakuma-seitaiin'),
        'section' => 'hero_section',
        'type' => 'textarea',
    ));

    // setting: subheadline
    $wp_customize->add_setting('hero_subheadline', array(
        'default' => 'どこに行っても良くならない慢性的な痛み、あきらめていませんか？',
        'transport' => 'refresh',
    ));
    $wp_customize->add_control('hero_subheadline', array(
        'label' => __('Sub Headline', 'sakuma-seitaiin'),
        'section' => 'hero_section',
        'type' => 'textarea',
    ));

    // setting: background image
    $wp_customize->add_setting('hero_image', array(
        'default' => '',
        'transport' => 'refresh',
    ));
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'hero_image', array(
        'label' => __('Hero Background Image', 'sakuma-seitaiin'),
        'section' => 'hero_section',
    )));

    // セクション: アクセス情報
    $wp_customize->add_section('access_section', array(
        'title' => __('Access Info', 'sakuma-seitaiin'),
        'priority' => 31,
    ));

    // setting: phone
    $wp_customize->add_setting('access_tel', array(
        'default' => '0120-000-000',
        'transport' => 'refresh',
    ));
    $wp_customize->add_control('access_tel', array(
        'label' => __('Phone Number', 'sakuma-seitaiin'),
        'section' => 'access_section',
        'type' => 'text',
    ));
}
add_action('customize_register', 'sakuma_customize_register');
?>