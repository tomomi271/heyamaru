<?php
/*
Template Name: 来店予約
*/
get_header();?>

    <main id="top">
        <section class="reservation">
          <div class="section-head">
            <div class="section-title">
              <span class="line"></span>
                 <span class="title-en">RESERVATION</span>
              <span class="line"></span>
            </div>
            <img class="section-mark" src="<?php echo get_template_directory_uri(); ?>/assets/shield.png" alt="">
            <h2>来店予約フォーム</h2>
            <p>お気軽にご予約ください。担当者より折り返しご連絡いたします。</p>
          </div>

        <?php echo do_shortcode('[contact-form-7 id="aa3deaf" title="店舗予約"]'); ?>
           <?php if (have_posts()) : //ループを実装する ?>
            <?php while (have_posts()) : the_post(); ?>
  
                     <?php the_content(); ?>
        
           <?php endwhile; ?>
          <?php endif; ?> 

     

           
       
           </section>
    </main>
<?php get_footer(); ?>
  