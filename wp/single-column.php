<?php
$sidebnr = CFS()->get('sidebnr');
?>
<?php get_header(); ?>

<main class="bg-G">

  <section class="sng-column">
    <div class="containers flex">

      <!-- 投稿記事詳細メイン -->
      <article class="main-conts single">

        <h1 class="single__h1 taC"><?php the_title(); ?></h1>

        <div class="single__time"><span class="time"><?php echo get_the_date('Y.m.d', $post_id); ?></span></div>

        <div class="single__lead"><?php echo wp_kses(CFS()->get('lead'), $allowed_html) ?></div>

        <div class="single__toc">
          <div class="single__toc--ttl">目次</div>
          <dl>
            <?php
            $paragraph_arr = CFS()->get('paragraph');
            $i = 0;
            ?>
            <?php if ($paragraph_arr) : foreach ($paragraph_arr as $paragraph) :
                $i++;
                $i2 = 0;
            ?>

                <dt><a href="#toc<?php echo $i ?>"><?php echo esc_html(strip_tags($paragraph['title'])) ?></a></dt>

                <?php if ($paragraph['caption']) : ?>

                  <dd>
                    <ul>
                      <?php foreach ((array)$paragraph['caption'] as $caption) :
                        $i2++;
                        if (!empty($caption['caption_title'])) :
                      ?>
                          <li><a href="#toc<?php echo $i ?>-<?php echo $i2 ?>"><?php echo esc_html(strip_tags($caption['caption_title'])) ?></a></li>
                      <?php endif;
                      endforeach; ?>
                    </ul>
                  </dd>

                <?php endif; ?>
            <?php endforeach;
            endif; ?>
          </dl>
        </div>

        <!-- <?php if (is_single() && get_post_type() == 'column' && $post->post_name == 'autocollimator') : ?>
          <a href="<?php echo esc_url( home_url( '/' ) ); ?>catalog/1/" class="bnr-img">
            <img src="<?php echo assets_path() ?>img/common/img-bnr-pc.png" alt="資料ダウンロードはこちら" loading="lazy" decoding="async" width="1380" height="511" class="pc-only">
            <img src="<?php echo assets_path() ?>img/common/img-bnr-sp.png" alt="資料ダウンロードはこちら" loading="lazy" decoding="async" width="1346" height="640" class="sp-only">
          </a>
        <?php endif; ?> -->

        <?php
        $i = 0;
        if ($paragraph_arr) : foreach ($paragraph_arr as $paragraph) :
            $i++;
            $i2 = 0;
        ?>
            <h2 id="toc<?php echo $i; ?>" class="single__h2"><?php echo $paragraph['title'] ?></h2>
            <div class="single__txt"><?php echo wp_kses($paragraph['comment'], $allowed_html) ?></div>
            <?php foreach ((array)$paragraph['caption'] as $caption) :
              $i2++;
            ?>
              <h3 id="toc<?php echo $i; ?>-<?php echo $i2 ?>" class="single__h3"><?php echo $caption['caption_title'] ?></h3>
              <div class="single__txt">
                <?php echo wp_kses($caption['caption_comment'], $allowed_html) ?>
              </div>
            <?php endforeach ?>
        <?php endforeach;
        endif; ?>

        <?php
        if (!empty(CFS()->get('whitepaper'))) :
        ?>

          <!-- 記事詳細下部お役立ち資料 -->
          <div class="useful">
            <h3 class="single__ttl"><span class="doc">お役立ち資料</span></h3>

            <?php foreach (CFS()->get('whitepaper') as $val) : ?>

              <div class="item">
                <div class="flex">
                  <figure class="item__img"><?php echo get_the_post_thumbnail($val, 'medium') ?></figure>
                  <summary class="item__box">
                    <div class="item__box--ttl"><?php echo get_the_title($val); ?></div>
                    <div class="item__box--txt"><?php echo wp_kses(get_post_meta($val, 'lead', true), $allowed_html) ?></div>
                  </summary>
                </div>
                <a href="<?php echo get_permalink($val); ?>" class="more bgY"><span>資料をダウンロード</span></a>
              </div>

            <?php endforeach; ?>

          </div>

        <?php endif; ?>
        

        <?php
        if (!empty(CFS()->get('catalog'))) :
        ?>

          <!-- 記事詳細下部お役立ち資料 -->
          <div class="useful">
            <h3 class="single__ttl"><span class="doc">製品資料</span></h3>

            <?php foreach (CFS()->get('catalog') as $val) : ?>

              <div class="item">
                <div class="flex">
                  <figure class="item__img"><?php echo get_the_post_thumbnail($val, 'medium') ?></figure>
                  <summary class="item__box">
                    <div class="item__box--ttl"><?php echo get_the_title($val); ?></div>
                    <div class="item__box--txt"><?php echo wp_kses(get_post_meta($val, 'lead', true), $allowed_html) ?></div>
                  </summary>
                </div>
                <a href="<?php echo get_permalink($val); ?>" class="more bgY"><span>資料をダウンロード</span></a>
              </div>

            <?php endforeach; ?>

          </div>

        <?php endif; ?>



        <?php
        $paged = get_query_var('paged') ? get_query_var('paged') : 1;
        $relation = CFS()->get('relation');
        if (!empty($relation)) :
          $args = array(
            'posts_per_page'   => 3,
            'post_type'    => 'column',
            'post__not_in' => array($post->ID),
            'post__in' => $relation,
            'post_status' => 'publish',
            'paged' => $paged,
            'order'          => 'DESC',
          );
          $the_query = new WP_Query($args);
          if ($the_query->have_posts()) :
        ?>

            <!-- 記事詳細下部関連コラム -->
            <div class="relation">
              <h3 class="single__ttl"><span class="pen">関連コラム</span></h3>
              <div class="flex aiC item">

                <?php
                while ($the_query->have_posts()) : $the_query->the_post();
                ?>

                  <a href="<?php the_permalink(); ?>" class="flex aiC inherit item__box">
                    <div class="item__box--img"><?php the_post_thumbnail(); ?></div>
                    <div class="item__box--txt"><?php the_title(); ?></div>
                  </a>

                <?php endwhile; ?>

              </div>
            </div>

          <?php endif; ?>
        <?php endif; ?>

      </article>

      <?php get_sidebar("column"); ?>

    </div>
  </section>

  <section class="breadcrumb">
    <div class="containers">
      <ul class="flex fS">
        <li><a href="<?php echo esc_url(home_url('/')); ?>optical-sensor/">トップ</a></li>
        <li><a href="<?php echo esc_url(home_url('/')); ?>column/">お役立ちコラム</a></li>
        <li><?php echo strip_tags(get_the_title()); ?></li>
      </ul>
    </div>
  </section>

</main>

<?php get_footer(); ?>