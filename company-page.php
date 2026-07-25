<?php
/*
Template Name: 会社概要
*/
get_header(); ?>

<main class="company">
<section class="company-info">
    <!-- ページタイトル -->
   <div class="container">
          
            <div class="section-head">
                <div class="section-title">
                   <span class="line"></span>
                    <span class="title-en">COMPANY</span>
                   <span class="line"></span>
                </div>
                  <img class="section-mark" src="<?php echo get_template_directory_uri(); ?>/assets/shield.png" alt="">
                  <h2>会社概要</h2>
                  <p>秋葉原エリアの住まい探しを、地域密着でサポートする不動産サービスです。</p>
            </div> 

    <!-- 会社概要 -->           
          <table class="company-table">
            <tr>
              <th>会社名</th>
              <td>へやまる</td>
           </tr>

            <tr>
              <th>住所</th>
              <td>東京都千代田区神田松永町1-3</td>
           </tr>
       
            <tr>
              <th>電話番号</th>
              <td>012-345-6789</td>
           </tr>

           <tr>
              <th>設立年月</th>
              <td>昭和60年6月</td>
           </tr>

           <tr>
              <th>免許</th>
              <td>東京都知事（1）第123456号</td>
           </tr>
          
           <tr>
              <th>資本金</th>
              <td>0000万円</td>
           </tr>

           <tr>
              <th>業務内容</th>
              <td>不動産の賃貸仲介</td>
           </tr>

            <tr>
              <th>最寄駅</th>
              <td>JR秋葉原駅 昭和通り口 徒歩3分</td>
           </tr>

           <tr>
             <th>営業時間</th>
            <td>10:00-19:00</dt>
           </tr>

           <tr>
             <th>定休日</th>
            <td>水曜</dt>
           </tr>
          </table>
   </div>
  <!-- Google Map -->
   <div class="map-area">
      <iframe src=
              "https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d6480.136205326747!2d139.76715599446285!3d35.69994169032453!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x60188c1d829dd5cd%3A0x772f5995da208987!2z5p2x5Lqs6YO9IOeni-iRieWOn-mbu-awl-ihlw!5e0!3m2!1sja!2sjp!4v1782806162438!5m2!1sja!2sjp" 
              width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>
   </div>
</section>
</main>

<?php get_footer(); ?>