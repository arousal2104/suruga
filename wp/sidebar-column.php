<?php
global $sidebnr;
?>
<!-- サイドメニュー -->
<aside class="side-nav">

  <div class="search">
    <form action="<?php echo home_url('/'); ?>" class="search__form">
      <input name="s" class="search__input" type="search" placeholder="キーワードから探す">
      <input type="hidden" name="post_type" value="column">
      <button accesskey="f" class="search__btn" type="submit"><img src="<?php echo assets_path() ?>img/common/icon-search.svg"></button>
    </form>
  </div>

  <?php
  $args = array(
    'taxonomy' => 'column_category',
  );
  $categories = get_categories($args);
  if (!empty($categories)) :
  ?>

    <div class="catSearch">
      <h3 class="ttl-tertiary">カテゴリで探す</h3>
      <ul class="catSearch__list">
        <?php foreach ((array)$categories as $category) : ?>
          <li><a href="<?php echo esc_url(get_category_link($category->term_id)); ?>"><?php echo $category->name; ?></a></li>
        <?php endforeach; ?>
      </ul>
    </div>

  <?php endif; ?>

  <div class="blogList">
    <h3 class="ttl-tertiary">よく読まれている記事</h3>

    <?php
    // views post metaで記事のPV情報を取得する
    setPostViews(get_the_ID());


    $args = array(
      'post_type' => 'column',
      'post_status' => 'publish',
      'meta_key' => 'post_views_count',
      'orderby' => 'meta_value_num',
      'order' => 'DESC',
      'posts_per_page' => 5 // ← 5件取得
    );

    // WP_Queryによるループ
    $query = new WP_Query($args);
    if ($query->have_posts()) :
      while ($query->have_posts()) :
        $query->the_post();
    ?>

        <a href="<?php the_permalink(); ?>" class="flex aiC inherit item">
          <div class="item__img"><?php the_post_thumbnail(); ?></div>
          <div class="item__ttl"><?php the_title(); ?></div>
        </a>

    <?php
      endwhile;
    endif;
    wp_reset_postdata();
    ?>

  </div>

  <div class="sticky">
    <a href="<?php echo esc_url(home_url('/')); ?>contact/" class="bnr-contact"><img src="<?php echo assets_path() ?>img/common/bnr-contact.png" alt=""></a>

    <?php
    if (!empty($sidebnr)) :
    $paged = get_query_var('paged') ? get_query_var('paged') : 1;
    $args = array(
      'posts_per_page' => 1,
      'post_type'      => 'catalog',
      'post__in'       => $sidebnr,
      'post_status'    => 'publish',
      'paged'          => $paged,
      'order'          => 'DESC',
    );
    $the_query = new WP_Query($args);
      if ($the_query->have_posts()) :
          while ($the_query->have_posts()) : $the_query->the_post();
      ?>
      <a href="<?php echo get_permalink(); ?>" class="bnr-catalog">
        <div class="bnr-catalog__sub">製造業の課題解決に役立つ<br>ノウハウ・トレンドなどをまとめた</div>
        <div class="bnr-catalog__ttl">お役立ち資料ダウンロード</div>
        <figure class="bnr-catalog__img"><?php echo get_the_post_thumbnail(null, 'medium'); ?></figure>
      </a>
    <?php
      endwhile;
    endif;
    wp_reset_postdata();
    endif;
    ?>
    
  </div>

</aside>