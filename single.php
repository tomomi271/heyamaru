<?php get_header(); ?>

<main class="single">

  <div class="container">

    <?php if (have_posts()) : while (have_posts()) : the_post(); ?>

      <article class="single-post">

        <?php
        $category = get_the_category();
        if (!empty($category)) :
        ?>
          <span class="news-tag">
            <?php echo esc_html($category[0]->name); ?>
          </span>
        <?php endif; ?>

        <time datetime="<?php echo get_the_date('c'); ?>">
          <?php echo get_the_date('Y.m.d'); ?>
        </time>

        <h1><?php the_title(); ?></h1>

        <?php if (has_post_thumbnail()) : ?>
          <div class="single-thumbnail">
            <?php the_post_thumbnail('large'); ?>
          </div>
        <?php endif; ?>

        <div class="single-content">
          <?php the_content(); ?>
        </div>

      </article>

    <?php endwhile; endif; ?>

  </div>

</main>

<?php get_footer(); ?>