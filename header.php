    <!DOCTYPE html>
<html class="no-js" <?php language_attributes(); ?>>

<head>
     <meta charset="<?php bloginfo('charset'); ?>">
     <?php if( is_home() || is_front_page() ): ?>
  <meta name="description" content="<?php bloginfo('description'); ?>">
<?php elseif( is_category() ): ?>
  <meta name="description" content="<?php echo category_description(); ?>"> <?php elseif( is_tag() ): ?>
  <meta name="description" content="<?php echo tag_description(); ?>">
<?php elseif( is_singular() ): ?>
  <meta name="description" content="<?php echo get_the_excerpt(); ?>">
<?php endif; ?>
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <?php get_template_part('ogp') ?>
    <!-- ファビコンを設定する場合は、favicon.ico をルートディレクトリ置くだけで設定できます。 -->

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@600&family=Lobster&display=swap" rel="stylesheet">

    <!-- Twitter cardを設定しても構いません -->
    <link href="https://cdn.jsdelivr.net/npm/the-new-css-reset@1.11.3/css/reset.min.css" rel="stylesheet" />
    <script defer src="https://use.fontawesome.com/releases/v6.6.0/js/all.js"></script>

    <!-- Font Aweaome -->
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v6.6.0/css/all.css">

    <!-- リセットCSSを設定 -->
   <link rel="stylesheet" href="<?php echo esc_url(get_theme_file_uri()); ?>/css/style.css">
    <?php wp_head(); ?>


    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@400;700&display=swap" rel="stylesheet">
</head>

<body <?php body_class("top-page"); ?>>
    <?php wp_body_open(); ?>
    <div class="loader">
    </div>
    <div>
        <div class="wave"></div>
        <div class="wave"></div>
        <div class="wave"></div>
    </div>
    <header>
        <div class="inner">
            <h1 class="logo"><a href="<?php echo esc_url(home_url('/')); ?>"><img src="<?php echo esc_url(get_theme_file_uri('/image/header.png')); ?>" alt="koala-logo"></a></h1>

            <!-- Hamburger button -->
            <div class="menu-toggle" id="menu-toggle">
                ☰
            </div>
<!--navication-->
            <nav class="global">
  <ul>
<li><a href="<?php echo esc_url(home_url('/')); ?>">HOME</a></li>
    <li><a href="<?php echo esc_url(home_url('#about-place')); ?>">ABOUT</a></li>
    <li><a href="<?php echo esc_url(home_url('#sns-place')); ?>">CONTACT</a></li>
  </ul>
</nav>
        </div>
    </header>
