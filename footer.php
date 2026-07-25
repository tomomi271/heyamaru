  <footer class="footer">
      <div class="container">
      <div class="footer-inner">
           <!-- 左：会社情報 -->
            <div class="footer-company">
              <a href="<?php echo esc_url(home_url('/')); ?>" rel="home" class="footer-logo">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/logo-footer.png" alt="へやまる">
             </a>
              <p class="footer-subtitle">
                秋葉原の不動産仲介
              </p>

              <address class="footer-address">
                〒101-0025<br>
                東京都千代田区神田佐久間町<br>2-18-5 ハートビル2F
              </address>
                
              <p class="footer-license">
                 東京都知事（1）第123456号<br>
                （公社）全日本不動産協会会員
              </p>        
            </div>
             <!-- ナビゲーション -->
              <nav class="footer-nav">
                <ul class="footer-menu">
                  <li><a href="<?php echo esc_url( home_url('/#about') ); ?>">へやまるとは</a></li>
                  <li><a href="<?php echo esc_url( home_url('/#service')); ?>">へやまるのサービス</a></li>
                  <li><a href="<?php echo esc_url( home_url('/#staff')); ?>">スタッフ紹介</a></li>
                </ul>

                <ul class="footer-menu">
                  <li><a href="<?php echo esc_url( home_url('/#shop') ); ?>">店舗情報</a></li>
                  <!--TODO: お問い合わせフォーム設置後にリンク先を設定 -->
                  <li><a href="<?php echo home_url('/reservation/'); ?>">お問い合わせ</a></li>
                  <!--TODO: お問い合わせフォーム設置後にリンク先を設定 -->
                  <li><a href="<?php echo get_permalink(52); ?>">会社概要</a></li>
                </ul>

                <ul class="footer-menu">
                  <li><a href="<?php echo esc_url( home_url('/#access')); ?>">アクセス</a></li>
                  <li><a href="<?php echo esc_url( home_url('/#news')); ?>">お知らせ</a></li>
                  <!--TODO: プライバシーポリシー設置後にリンク先を設定 -->
                  <li><a href="<?php echo get_permalink(3); ?>">プライバシーポリシー</a></li>
                </ul>
              </nav>      
        </div>
       </div>
          <div class="copyright">
             <small>&copy; 2026 HEYAMARU. All Rights Reserved.</small>
          </div>
    </footer>
  </div>
  <nav class="bottom-nav">
  <!--TODO: お問い合わせフォーム設置後にリンク先を設定 -->
  <a href="<?php echo home_url('/reservation/'); ?>">
    <img class="visit" src="<?php echo get_template_directory_uri(); ?>/assets/calendar.png" alt="">
    <span>来店予約</span>
  </a>
  <!--TODO: LINE登録URLをリンク先を設定 -->
  <a href="#">
    <img class="bottom-nav-line" src="<?php echo get_template_directory_uri(); ?>/assets/line-logo.png" alt="">
    <span>LINE登録</span>
  </a>

  <a href="http://suumo.jp/" target="_blank" rel="noopener noreferrer">
  <img class="summo" src="<?php echo get_template_directory_uri(); ?>/assets/suumo2.png" alt="">
</a>

</nav>
  <script src="<?php echo get_template_directory_uri(); ?>/js/script.js"></script>

  <?php wp_footer(); ?> 
</body>
</html>
