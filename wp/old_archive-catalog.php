<?php get_header();
// var_dump($_POST);

?>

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
      <h2 class="ttl-secondary non">絞り込み検索</h2>
      <form class="sort" method="post" action="">
        <dl class="flex fS aiC chip">
          <dt>目的別で探す：</dt>
          <dd>
            <ul class="flex fS gap20">
              <?php
              $args = array(
                'post_type'    => 'catalog',
                'taxonomy'  => 'catalog_category',
              );
              $categories = get_terms($args);
              $cnt = 0;
              foreach ($categories as $category) :
                $cnt++;
                $checked = "";
                $t_id = $category->term_id;
                if (!empty($_POST['category'])) {
                  if (in_array($t_id, $_POST['category'])) {
                    $checked = " checked";
                  }
                }
              ?>
                <li><label><input type="checkbox" name="category[]" value="<?php echo esc_html($category->term_id); ?>" <?php echo $checked; ?>><span class="cat"><?php echo esc_html($category->name); ?></span></label></li>
              <?php endforeach; ?>
            </ul>
          </dd>
        </dl>
        <dl class="flex fS aiC chip">
          <dt>製品別で探す：</dt>
          <dd>
            <ul class="flex fS gap20">
              <?php
              $args = array(
                'post_type'    => 'catalog',
                'taxonomy'  => 'catalog_product',
              );
              $categories_product = get_terms($args);
              $cnt = 0;
              foreach ($categories_product as $category) :
                $cnt++;
                $checked = "";
                $t_id = $category->term_id;
                if (!empty($_POST['c_product'])) {
                  if (in_array($t_id, $_POST['c_product'])) {
                    $checked = " checked";
                  }
                }
              ?>
                <li><label><input type="checkbox" name="c_product[]" value="<?php echo esc_html($category->term_id); ?>" <?php echo $checked; ?>><span class="cat bgB"><?php echo esc_html($category->name); ?></span></label></li>
              <?php endforeach; ?>
            </ul>
          </dd>
        </dl>
        <button type="submit" class="more bgW">この条件で検索する</button>
      </form>

    </div>
  </section>

  <section class="catalog-menu">
    <div class="containers">

      <?php
      $paged = get_query_var('paged') ? get_query_var('paged') : 1;
      $args = array(
        // 'posts_per_page' => 4,
        'post_type' => 'catalog',
        'paged' => $paged,
        'order' => 'DESC',
        'post_status' => 'publish',
      );
      if (empty($_POST['category']) and empty($_POST['c_product'])) {
        $args['posts_per_page'] = 4;
      } else {
        $args['posts_per_page'] = -1;
      }
      $args['tax_query']['relation'] = "AND";
      if (!empty($_POST['category'])) {
        $args['tax_query'][0]['taxonomy'] = "catalog_category";
        $args['tax_query'][0]['field'] = "term_id";
        $args['tax_query'][0]['terms'] = $_POST['category'];
        $args['tax_query'][0]['operator'] = "IN";
      }
      if (!empty($_POST['c_product'])) {
        $args['tax_query'][1]['taxonomy'] = "catalog_product";
        $args['tax_query'][1]['field'] = "term_id";
        $args['tax_query'][1]['terms'] = $_POST['c_product'];
        $args['tax_query'][1]['operator'] = "IN";
      }
      $the_query = new WP_Query($args);
      if ($the_query->have_posts()) :
      ?>

        <?php while ($the_query->have_posts()) : $the_query->the_post();
          $post_id = get_the_ID();
          $post_terms = get_the_terms($post_id, 'catalog_category');
          $catalog_product_terms = get_the_terms($post_id, 'catalog_product');
        ?>

          <a href="<?php the_permalink(); ?>" class="flex card">
            <figure class="card__img"><?php the_post_thumbnail(); ?></figure>
            <summary class="card__box">
              <div class="flex fS grid__card--cat">
                <?php if ($post_terms) : ?>
                  <?php foreach ($post_terms as $post_term) : ?>
                    <span class="cat"><?php echo esc_html($post_term->name); ?></span>
                  <?php endforeach; ?>
                <?php endif; ?>
                <?php if ($catalog_product_terms) : ?>
                  <?php foreach ($catalog_product_terms as $post_term) : ?>
                    <span class="cat bgB"><?php echo esc_html($post_term->name); ?></span>
                  <?php endforeach; ?>
                <?php endif; ?>
              </div>
              <h2 class="card__box--ttl"><?php the_title(); ?></h2>
              <h3 class="card__box--txt"><?php echo CFS()->get('lead'); ?></h3>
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
        <li><a href="<?php echo esc_url(home_url('/')); ?>optical-sensor/">トップ</a></li>
        <li>製品資料</li>
      </ul>
    </div>
  </section>

</main>

<?php get_footer(); ?>