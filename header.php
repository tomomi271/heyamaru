<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>へやまる｜秋葉原エリアのお部屋探し</title>
  <meta name="description" content="秋葉原エリアのお部屋探しを全力でサポートする、へやまるの公式サイトです。">
  <link href="<?php echo get_template_directory_uri(); ?>/css/ress.css" media="all" rel="stylesheet" type="text/css">
  <link href="<?php echo get_template_directory_uri(); ?>/css/style.css?v=20260625-10" media="all" rel="stylesheet" type="text/css">
  <?php wp_head(); ?>
</head>

<body>
  <div class="wrapper">
    <header class="header">
      <div class="header-inner">
        <h1 class="header-logo">
          <a href="<?php echo esc_url(home_url('/')); ?>" rel="home" aria-label="へやまる トップへ"><img src="<?php echo get_template_directory_uri(); ?>/assets/logo.png" alt="へやまる"></a>
        </h1>

        <nav class="header-nav" aria-label="メインメニュー">
          <a href="<?php echo esc_url( home_url('/#about') ); ?>" class="nav-panel"><span>ABOUT</span><small>私たちについて</small></a>
          <a href="<?php echo esc_url( home_url('/#service')); ?>" class="nav-panel"><span>SERVICE</span><small>サービス</small></a>
          <a href="<?php echo esc_url( home_url('/#staff')); ?>" class="nav-panel"><span>STAFF</span><small>スタッフ紹介</small></a>
          <a href="<?php echo esc_url( home_url('/#news')); ?>" class="nav-panel"><span>NEWS</span><small>お知らせ</small></a>
        </nav>

        <div class="header-actions">
          <!--TODO: お問い合わせフォーム設置後にリンク先を設定 -->
          <a href="<?php echo home_url('/reservation/'); ?>" class="reserve-btn">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/calendar.png" alt="">
            <span>来店予約はこちら</span>
          </a>
           <!--TODO: LINE登録URLをリンク先を設定 -->
          <a href="#" class="line-btn">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/line-logo.png" alt="">
            <span>LINE登録はこちら</span>
          </a>
          <button class="menu-btn" type="button" aria-label="メニューを開く">
            <span></span>
            <span></span>
            <span></span>
          </button>

          <nav class="sp-nav">
            <a href="<?php echo esc_url( home_url('/#about') ); ?>">ABOUT</a>
            <a href="<?php echo esc_url( home_url('/#service')); ?>">SERVICE</a>
            <a href="<?php echo esc_url( home_url('/#staff')); ?>">STAFF</a>
            <a href="<?php echo esc_url( home_url('/#news')); ?>">NEWS</a>
          </nav>

        </div>
      </div>
    </header>
    <!-- SUUMO固定バナー -->
   <a href="http://suumo.jp/" class="suumo-fixed">
      <img src="<?php echo get_template_directory_uri(); ?>/assets/suumo.png" alt="SUUMO掲載物件はこちら">
  </a>
