<?php get_header(); ?>

<main class="contact bg-G">

  <section class="hero-m core">
    <div class="containers">
      <div class="hero-m__box">
        <h1 class="ttl-primary-lower">お問合せ・ご相談</h1>
        <div class="hero-m__box--lead">駿河精機の製品に関するお問合せ・<br class="sp-only">ご相談はお気軽にご連絡ください。</div>
      </div>
    </div>
  </section>

  <section class="form">
    <div class="containers">
      <div class="form__note">
        <p>● 以下フォームにご連絡先、お問合せ内容をご記入の上、送信してください。担当よりご連絡申し上げます。</p>
        <p class="red">※フォーム営業はご遠慮ください。</p>
      </div>
      <div class="form__wrap">
        <!-- <div class="form__ttl">お問合せ・ご相談フォーム</div>
        <div id="aptoenqform">
        <noscript>JavaScriptがオフです。オンにしてアクセスして頂くと、フォームが表示されます。</noscript>
        </div>
        <script language="javascript" charset="utf-8" src="https://www.sotuu.net/js-common/enqform.js"></script>
        <script language="javascript">
        var arg = new enqarg();
        arg.id = "surugaost";
        arg.no = 159;
        enqform(arg);
        </script> -->
        <div id="frame_div">
          <script type="text/javascript">
            var K3_acct = "srg_mkt";
            var K3_campcode = "contact";
            var K3_width = "auto";
            var K3_height = "auto";
          </script>
          <script type="text/javascript" src="https://form.k3r.jp/embed/"></script>
        </div>
        
      </div>
      
    </div>
  </section>

  <section class="breadcrumb">
    <div class="containers">
      <ul class="flex fS">
        <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>optical-sensor/">トップ</a></li>
        <li>お問合せ・ご相談</li>
      </ul>
    </div>
  </section>

</main>

<?php get_footer(); ?>