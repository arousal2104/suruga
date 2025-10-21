<?php get_header(); ?>

<main class="proco">

  <section class="hero core">
    <div class="containers flex aiC">
      <div class="hero__box">
        <div class="hero__box--sub">光軸計測のすべてがここに</div>
        <h1 class="ttl-primary-lower">１台５役<br class="sp-only">「Smart ProCo」</h1>
        <ul class="flex inherit jcC gap20 hero__box--list">
          <li class="core">集約</li>
          <li class="core">省空間</li>
          <li class="core">工数削減</li>
        </ul>
        <div class="ctabtn">
          <div class="balloon"><span class="balloon__txt">特長・概要が3分でわかる！</span></div>
          <a href="<?php echo esc_url( home_url( '/' ) ); ?>catalog/product/smart-proco-h650/" class="more big bgY">製品資料ダウンロード</a>
        </div>
      </div>
      <figure class="hero__img"><img src="<?php echo assets_path() ?>img/proco/img-hero.webp" alt="" loading="lazy" decoding="async" width="398" height="349"></figure>
    </div>
  </section>

  <section class="anc">
    <div class="containers">
      <ul class="flex jcC gap30 inherit anc__box">
        <li><a href="#overview">製品概要</a></li>
        <li><a href="#feature">特長</a></li>
        <li><a href="#series">製品シリーズ一覧</a></li>
      </ul>
    </div>
  </section>

  <section id="overview" class="overview partition-l">
    <div class="containers pb0">
      <h2 class="ttl-secondary"><small>光軸調整に必要な５つの検査をこれ１台に集約</small>光軸計測器<br class="sp-only">「Smart ProCo」H650シリーズ</h2>
      <div class="flex sp-reverse">
        <dl class="overview__box">
          <dt>光軸調整とは？</dt>
          <dd>コリメート光を目標位置へ正確に照射させるための光学技術を指します。<br>従来、検査目的ごとに様々な測定機器を使い分け、非常に高度な熟練作業でした。</dd>
        </dl>
        <div class="overview__img">
          <table>
            <colgroup>
              <col>
              <col>
            </colgroup>
            <tr>
              <th>検査目的</th>
              <th>使用検査器</th>
            </tr>
            <tr>
              <td>角度測定</td>
              <td>オートコリメータ</td>
            </tr>
            <tr>
              <td>位置測定</td>
              <td>ピンホール</td>
            </tr>
            <tr>
              <td>ビーム径測定</td>
              <td>プロファイラ</td>
            </tr>
            <tr>
              <td>ダイバージェンス測定</td>
              <td>波面センサで測定</td>
            </tr>
            <tr>
              <td>強度分布</td>
              <td>光パワーメータ</td>
            </tr>
          </table>
        </div>
      </div>
      <div class="flex sp-reverse">
        <dl class="overview__box">
          <dt>Smart ProCoとは？</dt>
          <dd>今まで光軸調整検査ごとに入れ替えていた専用機器をひとつにまとめた唯一無二の光軸計測器です。</dd>
        </dl>
        <figure class="overview__img"><img src="<?php echo assets_path() ?>img/proco/img-overview02.webp" alt="Smart ProCoとは？" loading="lazy" decoding="async" width="472" height="265"></figure>
      </div>
    </div>
  </section>

  <section id="feature" class="about partition-r">
    <div class="containers">
      <h2 class="ttl-secondary">「Smart ProCo」３つの特長</h2>
      <ul class="flex gap30 card">
        <li class="card__box">
          <h3 class="card__box--ttl">集約</h3>
          <figure class="card__box--img"><img src="<?php echo assets_path() ?>img/proco/img-about01.webp" alt="集約" loading="lazy" decoding="async" width="287" height="161"></figure>
          <div class="card__box--sub">専用測定機器</div>
          <div class="card__box--txt">高難度の器機の入れ替えや<br>微調整が不要になります</div>
        </li>
        <li class="card__box">
          <h3 class="card__box--ttl">省空間</h3>
          <figure class="card__box--img"><img src="<?php echo assets_path() ?>img/proco/img-about02.webp" alt="省空間" loading="lazy" decoding="async" width="287" height="161"></figure>
          <div class="card__box--sub">両手ぐらいの大きさ</div>
          <div class="card__box--txt">外部コントローラ不要<br>装置の省スペース化にお役立ち</div>
        </li>
        <li class="card__box">
          <h3 class="card__box--ttl">工数削減・時短</h3>
          <figure class="card__box--img"><img src="<?php echo assets_path() ?>img/proco/img-about03.webp" alt="工数削減・時短" loading="lazy" decoding="async" width="287" height="161"></figure>
          <div class="card__box--sub">無料の専用解析ソフトウェア</div>
          <div class="card__box--txt">データ収集を一元化<br>煩雑な事後処理を一気に解決</div>
        </li>
      </ul>
    </div>
  </section>

  <section class="material">
    <div class="containers">
      <div class="flex aiC jcC gap20 desc">
        <figure class="desc__img"><img src="<?php echo assets_path() ?>img/proco/img-wp.png" alt="光軸計測「Smart ProCo」" loading="lazy" decoding="async" width="325" height="230"></figure>
        <summary class="desc__box">
          <h3 class="desc__box--sub">製品の特長や解決できる課題が3分で分かる！</h3>
          <h2 class="desc__box--ttl">光軸計測「Smart ProCo」</h2>
          <div class="ctabtn">
            <div class="balloon"><span class="balloon__txt">お困りごと解決！</span></div>
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>whitepaper/2_smart-proco/" class="more bgY">資料ダウンロード</a>
          </div>
        </summary>
      </div>
    </div>
  </section>

  <section id="series" class="series partition-r">
    <div class="containers">
      <h2 class="ttl-secondary non">「Smart ProCo」シリーズの<br class="sp-only">スペック概要</h2>
      <div class="scroll">
        <table class="menu">
          <colgroup>
            <col>
            <col>
            <col>
            <col>
          </colgroup>
          <tbody>
            <tr>
              <th colspan="2" class="bgB">型式</th>
              <th class="bgG">H650VL-13506R2-30-200A</th>
              <th class="bgLB">H650NL-13506R2-30-200A</th>
            </tr>
            <tr>
              <td rowspan="3" class="type">外部光源</td>
              <td class="type minor">波長</td>
              <td class="bgG">VIS：400～700 nm</td>
              <td class="bgLB">NIR：700-1000 nm</td>
            </tr>
            <tr>
              <td class="type minor">最大直径</td>
              <td colspan="2" class="pl">6 mm</td>
            </tr>
            <tr>
              <td class="type minor">入射光量</td>
              <td colspan="2" class="pl">0.05～1.0 mW</td>
            </tr>
            <tr>
              <td rowspan="3" class="type">内部光源</td>
              <td class="type minor">波長</td>
              <td colspan="2" class="pl">660 nm</td>
            </tr>
            <tr>
              <td class="type minor">直径</td>
              <td colspan="2" class="pl">Φ 3.0 mm</td>
            </tr>
            <tr>
              <td class="type minor">出射光量</td>
              <td colspan="2" class="pl">1.0 mW 以下（クラス２）</td>
            </tr>
            <tr>
              <td rowspan="3" class="type">角度測定</td>
              <td class="type minor">測定レンジ</td>
              <td colspan="2" class="pl">± 1.5° ※2</td>
            </tr>
            <tr>
              <td class="type minor">リニアリティ</td>
              <td colspan="2" class="pl">± 0.45% F.S.（F.S. = 3.0°）※3</td>
            </tr>
            <tr>
              <td class="type minor">リピータビリティ</td>
              <td colspan="2" class="pl">1.0 秒 ※4</td>
            </tr>
            <tr>
              <td rowspan="2" class="type">ダイバージェンス測定</td>
              <td class="type minor">測定範囲</td>
              <td colspan="2" class="pl">20 mrad 以下</td>
            </tr>
            <tr>
              <td class="type minor">リニアリティ</td>
              <td colspan="2" class="pl">± 5% of F.S. （F.S. = 20 mrad）</td>
            </tr>
            <tr>
              <td rowspan="3" class="type">位置計測</td>
              <td class="type minor">視野</td>
              <td colspan="2" class="pl">Φ 6 mm</td>
            </tr>
            <tr>
              <td class="type minor">リニアリティ</td>
              <td colspan="2" class="pl">± 0.5% of F.S. （F.S. = 3.0 mm）※2</td>
            </tr>
            <tr>
              <td class="type minor">リピータビリティ</td>
              <td colspan="2" class="pl">1.0 μm ※1</td>
            </tr>
            <tr>
              <td rowspan="3" class="type">プロファイル計測</td>
              <td class="type minor">測定Spotサイズ※4</td>
              <td colspan="2" class="pl">Φ 60 μm ～ Φ 6 mm</td>
            </tr>
            <tr>
              <td class="type minor">リピータビリティ</td>
              <td colspan="2" class="pl">1.0 μm ※3</td>
            </tr>
            <tr>
              <td class="type minor">表示分解能</td>
              <td colspan="2" class="pl">0.1 μm</td>
            </tr>
            <tr>
              <td colspan="2" class="type taC">W.D.※5</td>
              <td colspan="2" class="pl">200 mm ± 2%</td>
            </tr>
            <tr>
              <td colspan="2" class="type taC">測定機能</td>
              <td colspan="2" class="pl">角度、楕円率、ダイバージェンス、位置、ビーム径</td>
            </tr>
            <tr>
              <td colspan="2" class="type taC">光学ヘッド寸法 (mm)</td>
              <td colspan="2" class="pl">L45 x W100 x H170</td>
            </tr>
            <tr>
              <td colspan="2" class="type taC">光学ヘッド重量</td>
              <td colspan="2" class="pl">約1.0 kg</td>
            </tr>
            <tr>
              <td colspan="2" class="type taC">制御方法</td>
              <td colspan="2" class="pl">PC制御（お客様ご用意）</td>
            </tr>
          </tbody>
        </table>
      </div>
      <div class="series__note">*1 直径3mmの外部ビーム光で測定時<br>*2 波長660±10nmで測定時<br>*3 平均化回数256回で測定時<br>*4 Auto Aperture設定時は、視野の1/2以下のSpot径測定を推奨<br>*5 W.D.＝ワーキングディスタンス</div>
    </div>
  </section>

  <section class="breadcrumb">
    <div class="containers">
      <ul class="flex fS">
        <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">トップ</a></li>
        <li>Smart ProCo</li>
      </ul>
    </div>
  </section>

  <?php get_template_part( 'template-parts/inquiry' ); ?>

</main>

<?php get_footer(); ?>