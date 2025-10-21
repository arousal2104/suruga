<?php get_header(); ?>

<main class="arc-catalog bg-G">

  <section class="hero-m core">
    <div class="containers">
      <div class="hero-m__box">
        <h1 class="ttl-primary-lower">製品資料</h1>
        <div class="hero-m__box--lead">製品の特長や使用例などをまとめた資料やCADデータ、サンプルプログラム・USBドライバが<br class="pc-only">ダウンロードできますので是非ご覧ください。</div>
      </div>
    </div>
  </section>

  <section>
    <div class="containers pb0">
      <h2 class="ttl-secondary non">カテゴリから探す</h2>
      <!-- <div class="search">
        <form method="get" action="<?php echo home_url('/'); ?>" class="search__form">
          <input name="s" class="search__input" type="search" placeholder="キーワードから探す">
          <input type="hidden" name="post_type" value="catalog">
          <button accesskey="f" class="search__btn" type="submit"><img src="<?php echo assets_path() ?>img/common/icon-search.svg"></button>
        </form>
      </div> -->

      <dl class="flex fS chip">
        <dt>目的別：</dt>
        <dd>
          <ul class="flex gap20 fS">
            <?php
            $categories = get_terms(array(
              'taxonomy'   => 'catalog_category',
              'hide_empty' => false, // 必要に応じて true に変更
            ));
            if (!is_wp_error($categories) && !empty($categories)) :
              foreach ($categories as $category) :
            ?>
                <li><a href="<?php echo esc_url(get_term_link($category)); ?>" class="cat"><?php echo esc_html($category->name); ?></a></li>
            <?php
              endforeach;
            endif;
            ?>
          </ul>
        </dd>
      </dl>

      <dl class="flex fS chip">
        <dt>製品別：</dt>
        <dd>
          <ul class="flex gap20 fS">
            <?php
            $products = get_terms(array(
              'taxonomy'   => 'catalog_product',
              'hide_empty' => false,
            ));
            if (!is_wp_error($products) && !empty($products)) :
              foreach ($products as $product) :
            ?>
                <li><a href="<?php echo esc_url(get_term_link($product)); ?>" class="cat bgB"><?php echo esc_html($product->name); ?></a></li>
            <?php
              endforeach;
            endif;
            ?>
          </ul>
        </dd>
      </dl>
    </div>
  </section>

  <section class="catalog-menu">
    <div class="containers">

      <?php
      $queried_object = get_queried_object();
      $term_id = esc_html($queried_object->term_id);
      $paged = get_query_var('paged') ? get_query_var('paged') : 1;
      $args = array(
        'posts_per_page' => 10,
        'post_type' => 'catalog',
        'paged' => $paged,
        'orderby' => 'menu_order',
        'order' => 'ASC',
        'post_status' => 'publish',
        'tax_query'  => array(
          'relation'  => 'AND',
          array(
            'taxonomy' => 'catalog_product',
            'field' => 'term_id',
            'terms' => array($term_id),
            'operator' => 'IN',
          ),
        ),
      );
      $the_query = new WP_Query($args);
      if ($the_query->have_posts()) :
      ?>

        <?php while ($the_query->have_posts()) : $the_query->the_post();
          $post_id = get_the_ID();
          $category_terms = get_the_terms($post_id, 'catalog_category');
          $product_terms = get_the_terms($post_id, 'catalog_product');
        ?>

          <a href="<?php the_permalink(); ?>" class="flex card">
            <figure class="card__img"><?php the_post_thumbnail(); ?></figure>
            <summary class="card__box">
              <div class="flex fS grid__card--cat">

                <?php
                if (!empty($category_terms) && !is_wp_error($category_terms)) :
                  foreach ($category_terms as $term) :
                    echo '<span class="cat">' . esc_html($term->name) . '</span>';
                  endforeach;
                endif;

                if (!empty($product_terms) && !is_wp_error($product_terms)) :
                  foreach ($product_terms as $term) :
                    echo '<span class="cat bgB">' . esc_html($term->name) . '</span>';
                  endforeach;
                endif;
                ?>

              </div>
              <h2 class="card__box--ttl"><?php the_title(); ?></h2>
              <h3 class="card__box--txt"><?php echo wp_kses(CFS()->get('lead'), $allowed_html) ?></h3>
              <div class="more bgY">資料をダウンロード</div>
            </summary>
          </a>

      <?php endwhile; ?>
    <?php endif; ?>

    <?php
    $GLOBALS['wp_query']->max_num_pages = $the_query->max_num_pages;
    the_posts_pagination(array(
      'mid_size' => 1,
      'prev_text' => '<span></span>',
      'next_text' => '<span></span>'
    ));
    wp_reset_postdata();
    ?>
      
    </div>
  </section>

  <section class="breadcrumb">
    <div class="containers">
      <ul class="flex fS">
        <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>optical-sensor/">トップ</a></li>
        <li>製品資料</li>
      </ul>
    </div>
  </section>

</main>

<?php get_footer(); ?>