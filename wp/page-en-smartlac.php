<?php get_header('en'); ?>

<main class="product">

  <section class="hero core">
    <div class="containers flex aiC">
      <div class="hero__box">
        <div class="hero__box--sub">Optical Sensors for Angle & Slop Measurements</div>
        <h1 class="ttl-primary-lower">Laser Autocollimetor 「Smart LAC」</h1>
        <ul class="flex inherit jcC gap20 hero__box--list">
          <li class="core">Non-Contact Measurement</li>
          <li class="core">Any Working Distance</li>
          <li class="core">Hi-Speed &<br>Hi-Precision</li>
        </ul>
        <div class="ctabtn">
          <div class="balloon"><span class="balloon__txt">Comprehensible 3minuts Reading</span></div>
          <a href="<?php echo esc_url( home_url( '/' ) ); ?>catalog/" class="more big bgY">Download "Product Merits"</a>
        </div>
      </div>
      <figure class="hero__img"><img src="<?php echo assets_path() ?>img/top/img-hero.webp" alt="" loading="lazy" decoding="async" width="482" height="482"></figure>
    </div>
  </section>

  <section class="anc">
    <div class="containers">
      <ul class="flex jcC gap30 inherit anc__box">
        <li><a href="#overview">Product Outlines</a></li>
        <li><a href="#feature">Product Features</a></li>
        <li><a href="#merit">Advantages</a></li>
        <li><a href="#series">List of Product</a></li>
      </ul>
    </div>
  </section>

  <section id="overview" class="overview partition-l">
    <div class="containers">
      <h2 class="ttl-secondary">Laser Autocollimetor 「Smart LAC」 for Highly Acuulate<br>Angle Measurement for Precise Components or Device Inspections</h2>
      <div class="flex sp-reverse">
        <h3 class="overview__box">
          <p>Autocollimetor "Smart LAC" is a real-time & non-contact measurement device which an image sensor detects a fine angle or relative multiple angles</p>
          <p>The condenser lens transforms the angle of incident of a laser beams into a location on a plane.<br>The sensor utilizes the principle. It emites a laser beam onto an object and collects the reflected beam onto an image sensor. A location of the laser spot is the angle of the tilt object.</p>
        </h3>
        <figure class="overview__img"><img src="<?php echo assets_path() ?>img/product/img-overview.webp" alt="レーザオートコリメータ「Smart LAC」" loading="lazy" decoding="async" width="522" height="293"></figure>
      </div>
    </div>
  </section>

  <section id="feature" class="about partition-r">
    <div class="containers">
      <h2 class="ttl-secondary">Features of Laser Autocollimetor<br>「Smart LAC」</h2>
      <div class="lead">The small sensor head fully utlizes the autocollimetor principle and<br>acculately detects tilt angles of an object in real-time.</div>
      <ul class="flex gap30 card">
        <li class="card__box">
          <h3 class="card__box--ttl">Non-Contact Angle Measurements</h3>
          <figure class="card__box--img"><img src="<?php echo assets_path() ?>img/top/img-about01.webp" alt="非接触で角度が測定できる" loading="lazy" decoding="async" width="287" height="161"></figure>
          <ul class="card__box--txt">
            <li>No harm No Scratch</li>
            <li>The Small Sensor Head for Space-Saving, Energy-Saving and Cost-Saving</li>
          </ul>
        </li>
        <li class="card__box">
          <h3 class="card__box--ttl">No Concerns<br>for Working Distance</h3>
          <figure class="card__box--img"><img src="<?php echo assets_path() ?>img/top/img-about02.webp" alt="作動距離によらず測定できる" loading="lazy" decoding="async" width="287" height="161"></figure>
          <ul class="card__box--txt">
            <li>Repeatablity: 0.0003 degree<br> （Ave.）<span>（5µrad）</span></li>
            <li>Unrestricted Working Distance Means High Degree of Freedom on Machine Layout</li>
          </ul>
        </li>
        <li class="card__box">
          <h3 class="card__box--ttl">Hi-Speed & Real-time<br>Measurement</h3>
          <figure class="card__box--img"><img src="<?php echo assets_path() ?>img/top/img-about03.webp" alt="瞬時に測定できる" loading="lazy" decoding="async" width="287" height="161"></figure>
          <ul class="card__box--txt">
            <li>Hi-Speed & Hi-Accuracy verion is available<br>Top-Speed: 500k Hz (2 µs)</li>
          </ul>
        </li>
      </ul>
    </div>
  </section>

  <section id="merit" class="about partition-l">
    <div class="containers">
      <h2 class="ttl-secondary">Advantages for Laser Autocollimetor<br>「Smart LAC」</h2>
      <div class="lead">By Embedding Smart LAC,<br>you can take advantages of speeding up a measurement processs, and of reducing the cost of your productions</div>
      <ul class="flex gap30 card">
        <li class="card__box">
          <h3 class="card__box--ttl v2">Accureacy UP</h3>
          <figure class="card__box--img"><img src="<?php echo assets_path() ?>img/product/img-about04.webp" alt="計測精度向上" loading="lazy" decoding="async" width="287" height="161"></figure>
          <div class="card__box--txt v2">You can measuring the relativities of multiple fine angles at once without touching an object, therefore, you do not make mistake</div>
        </li>
        <li class="card__box">
          <h3 class="card__box--ttl v2">Cost DOWN</h3>
          <figure class="card__box--img"><img src="<?php echo assets_path() ?>img/product/img-about05.webp" alt="コスト削減" loading="lazy" decoding="async" width="287" height="161"></figure>
          <div class="card__box--txt v2">The small sensor head does all angle measurement you need, therefore, space-cost-enegy savings for your machine.</div>
        </li>
        <li class="card__box">
          <h3 class="card__box--ttl v2">Productivity UP</h3>
          <figure class="card__box--img"><img src="<?php echo assets_path() ?>img/product/img-about06.webp" alt="UPH向上" loading="lazy" decoding="async" width="287" height="161"></figure>
          <div class="card__box--txt v2">Non-contact, instantanious angle measurement means that you can your productivity goes up.</div>
        </li>
      </ul>
    </div>
  </section>

  <?php get_template_part( 'template-parts/material-en' ); ?>

  <?php get_template_part( 'template-parts/series-en' ); ?>

  <section class="breadcrumb">
    <div class="containers">
      <ul class="flex fS">
        <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>optical-sensor/">TOP</a></li>
        <li>Advantages</li>
      </ul>
    </div>
  </section>

  <?php get_template_part( 'template-parts/inquiry-en' ); ?>

</main>

<?php get_footer('en'); ?>