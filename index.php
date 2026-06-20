<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="description" content="丸の内オフィス街のカフェ「こもれび舎」。昼は商談・休憩、夜は静かに——同じ店内で、手挽き珈琲と季節の菓子を。" />
  <title>こもれび舎 — 丸の内の都市型カフェ</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,600;1,400&family=Noto+Sans+JP:wght@300;400;500&family=Shippori+Mincho:wght@400;500;600&display=swap" rel="stylesheet" />
  <?php wp_head(); ?>
</head>

<body>
  <div class="grain" aria-hidden="true"></div>

  <header class="header" id="header">
    <a href="#" class="logo">
      <span class="logo-en">alder-cafe</span>
      <span class="logo-ja">Alder Cafe</span>
    </a>
    <button class="nav-toggle" id="navToggle" aria-label="メニューを開く" aria-expanded="false">
      <span></span><span></span>
    </button>
    <nav class="nav" id="nav">
      <a href="#about">私たちについて</a>
      <a href="#menu">メニュー</a>
      <a href="#space">空間</a>
      <a href="#access">アクセス</a>
      <a href="#reserve" class="nav-cta">席を予約する</a>
    </nav>
  </header>

  <main>
    <section class="hero" id="hero">
      <div class="hero-bg">
        <img
          src="<?php echo get_template_directory_uri(); ?>/images/hero.jpg"
          alt="丸の内のカフェ・こもれび舎の店内。夜の間接照明が灯る同じ空間"
          width="1920"
          height="1280"
          fetchpriority="high" />
      </div>
      <div class="hero-content">
        <p class="hero-tag">東京駅徒歩5分 · 丸の内</p>
        <h1 class="hero-title">
          <span class="hero-title-line">オフィス街の真ん中で、</span>
          <span class="hero-title-line">ひと息つく余白を。</span>
        </h1>
        <p class="hero-lead">
          昼は商談や打ち合わせ、仕事の合間に。夜は照明を落として、静かに語らう時間に——同じ店内で。
        </p>
        <div class="hero-actions">
          <a href="#menu" class="btn btn-primary">メニューを見る</a>
          <a href="#reserve" class="btn btn-ghost">予約する</a>
        </div>
      </div>
      <div class="hero-scroll" aria-hidden="true">
        <span>scroll</span>
        <div class="hero-scroll-line"></div>
      </div>
    </section>

    <section class="about" id="about">
      <div class="container">
        <div class="about-grid">
          <div class="about-visual reveal">
            <img
              src="<?php echo get_template_directory_uri(); ?>/images/about.jpg"
              alt="丸の内のカフェ・こもれび舎の店内。昼の自然光が差し込む同じ空間"
              width="800"
              height="1000"
              loading="lazy" />
            <div class="about-badge">
              <span class="about-badge-year">2019</span>
              <span class="about-badge-text">open</span>
            </div>
          </div>
          <div class="about-text reveal">
            <p class="section-label">About</p>
            <h2 class="section-title">Alder Cafeについて</h2>
            <p>
              東京駅丸の内口から徒歩5分。オフィスビル低層フロアにある、落ち着いた都市型のカフェです。
              ライトオークの席、大理石カウンター、大きな窓——店内の骨格は、昼も夜も変わりません。
            </p>
            <p>
              変わるのは窓からの光と、照明のトーンだけ。昼は自然光のなか、商談・雑談・休憩に。
              夜は間接照明を落とし、仕事帰りの一杯や静かな会話に。どちらも、こもれび舎という同じ場所です。
            </p>
            <p>
              焙煎は週2回、店内の小さな焙煎機で。豆は中南米と東アフリカを中心に、
              農園との直接取引を大切にしています。菓子はパティシエが毎朝、
              その日の果物だけで仕上げる——同じ味は、二度とありません。
            </p>
            <ul class="about-stats">
              <li>
                <span class="stat-num">40</span>
                <span class="stat-label">席</span>
              </li>
              <li>
                <span class="stat-num">4</span>
                <span class="stat-label">焙煎豆</span>
              </li>
              <li>
                <span class="stat-num">100%</span>
                <span class="stat-label">手作り菓子</span>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </section>

    <section class="menu" id="menu">
      <div class="container">
        <header class="menu-header reveal">
          <p class="section-label">Menu</p>
          <h2 class="section-title">今日の一杯と、一皿</h2>
          <p class="menu-note">
            ※ 季節により内容が変わります（架空のメニューです）<br />
          </p>
        </header>

        <div class="menu-tabs reveal" role="tablist">
          <button class="menu-tab active" role="tab" aria-selected="true" data-tab="drink">drink</button>
          <button class="menu-tab" role="tab" aria-selected="false" data-tab="sweets">Sweets</button>
          <button class="menu-tab" role="tab" aria-selected="false" data-tab="lunch">Lunch</button>
        </div>

        <div class="menu-panels">
          <div class="menu-panel active" id="panel-drink" role="tabpanel">
            <h3 class="menu-group-title">ドリンク</h3>
            <ul class="menu-list">

              <?php

              $menus = new WP_Query([
                'post_type' => 'menu',
                'posts_per_page' => -1,

                'tax_query' => [
                  [
                    'taxonomy' => 'menu_type',
                    'field' => 'slug',
                    'terms' => 'drink'
                  ]
                ]
              ]);

              if ($menus->have_posts()) :

                while ($menus->have_posts()) :

                  $menus->the_post();

              ?>

                  <li class="menu-item">

                    <div class="menu-item-photo">
                      <?php if (has_post_thumbnail()) : ?>
                        <?php the_post_thumbnail('medium'); ?>
                      <?php endif; ?>
                    </div>

                    <div class="menu-item-body">

                      <div class="menu-item-head">

                        <h3><?php the_title(); ?></h3>

                        <span class="menu-price">
                          ￥<?php echo get_post_meta(
                              get_the_ID(),
                              'price',
                              true
                            ); ?>
                        </span>

                      </div>

                      <p><?php the_content(); ?></p>

                    </div>

                  </li>

              <?php

                endwhile;

                wp_reset_postdata();

              endif;

              ?>

            </ul>
          </div>

          <div class="menu-panel" id="panel-sweets" role="tabpanel" hidden>
            <h3 class="menu-group-title">スイーツ</h3>
            <ul class="menu-list">
              <?php

              $menus = new WP_Query([
                'post_type' => 'menu',
                'posts_per_page' => -1,

                'tax_query' => [
                  [
                    'taxonomy' => 'menu_type',
                    'field' => 'slug',
                    'terms' => 'sweets'
                  ]
                ]
              ]);

              if ($menus->have_posts()) :

                while ($menus->have_posts()) :

                  $menus->the_post();

              ?>

                  <li class="menu-item">

                    <div class="menu-item-photo">
                      <?php if (has_post_thumbnail()) : ?>
                        <?php the_post_thumbnail('medium'); ?>
                      <?php endif; ?>
                    </div>

                    <div class="menu-item-body">

                      <div class="menu-item-head">

                        <h3><?php the_title(); ?></h3>

                        <span class="menu-price">
                          ￥<?php echo get_post_meta(
                              get_the_ID(),
                              'price',
                              true
                            ); ?>
                        </span>

                      </div>

                      <p><?php the_content(); ?></p>

                    </div>

                  </li>

              <?php

                endwhile;

                wp_reset_postdata();

              endif;

              ?>

            </ul>
          </div>

          <div class="menu-panel" id="panel-lunch" role="tabpanel" hidden>
            <h3 class="menu-group-title">ランチ</h3>
            <ul class="menu-list">
              <?php

              $menus = new WP_Query([
                'post_type' => 'menu',
                'posts_per_page' => -1,

                'tax_query' => [
                  [
                    'taxonomy' => 'menu_type',
                    'field' => 'slug',
                    'terms' => 'lunch'
                  ]
                ]
              ]);

              if ($menus->have_posts()) :

                while ($menus->have_posts()) :

                  $menus->the_post();

              ?>

                  <li class="menu-item">

                    <div class="menu-item-photo">
                      <?php if (has_post_thumbnail()) : ?>
                        <?php the_post_thumbnail('medium'); ?>
                      <?php endif; ?>
                    </div>

                    <div class="menu-item-body">

                      <div class="menu-item-head">

                        <h3><?php the_title(); ?></h3>

                        <span class="menu-price">
                          ￥<?php echo get_post_meta(
                              get_the_ID(),
                              'price',
                              true
                            ); ?>
                        </span>

                      </div>

                      <p><?php the_content(); ?></p>

                    </div>

                  </li>

              <?php

                endwhile;

                wp_reset_postdata();

              endif;

              ?>

            </ul>
          </div>
        </div>
      </div>
    </section>

    <section class="space" id="space">
      <div class="space-intro container reveal">
        <p class="section-label">Space</p>
        <h2 class="section-title">店内のご案内</h2>
        <p>
          1人席14席、2人席22席、4人席4席（合計40席）。各席に電源、Wi‑Fi完備。<br />
          丸の内らしい機能的なレイアウトのまま、昼は明るく開放的に、夜は静かに——雰囲気だけがゆっくり変わります。
        </p>
      </div>

      <div class="space-gallery">
        <figure class="space-item space-item--wide reveal">
          <img
            src="<?php echo get_template_directory_uri(); ?>/images/space-01.jpg"
            alt="丸の内のオフィス街を望む窓際の席"
            width="1200"
            height="800"
            loading="lazy" />
        </figure>
        <figure class="space-item reveal">
          <img
            src="<?php echo get_template_directory_uri(); ?>/images/space-02.jpg"
            alt="ラテアート"
            width="600"
            height="800"
            loading="lazy" />
        </figure>
        <figure class="space-item reveal">
          <img
            src="<?php echo get_template_directory_uri(); ?>/images/space-03.jpg"
            alt="ドリップコーヒー"
            width="600"
            height="800"
            loading="lazy" />
        </figure>
      </div>
    </section>

    <section class="access" id="access">
      <div class="container">
        <div class="access-grid reveal">
          <div class="access-info">
            <p class="section-label">Access</p>
            <h2 class="section-title">アクセス</h2>
            <dl class="access-dl">
              <div>
                <dt>住所</dt>
                <dd>〒100-0005<br />東京都千代田区丸の内○-○<br />（架空の住所です）</dd>
              </div>
              <div>
                <dt>営業時間</dt>
                <dd>
                  火 – 金　8:00 – 18:00<br />
                  土 – 日　9:00 – 19:00<br />
                  月曜　定休
                </dd>
              </div>
              <div>
                <dt>最寄り</dt>
                <dd>JR東京駅 丸の内北口より徒歩5分</dd>
              </div>
            </dl>
          </div>
          <div class="access-map" aria-label="地図（イメージ）">
            <div class="map-placeholder">
              <span>MAP</span>
              <p>丸の内 · 架空</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="reserve" id="reserve">
      <div class="container reserve-inner reveal">
        <p class="section-label">Reservation</p>
        <h2 class="section-title">席のご予約</h2>
        <p class="reserve-lead">
          週末や夜は混み合います。2名様以上は事前予約をおすすめします。<br />
          月曜は定休日のため、ご予約は火〜日のみ承っております。<br />
          当日のご予約は、来店希望時間の1時間前までにお願いします。<br />
          ご予約は本日より1ヶ月先まで承っております。<br />
          このフォームはデモ用です。送信しても実際には届きません。
        </p>
        <form class="reserve-form" id="reserveForm">
          <div class="form-row">
            <label for="name">お名前</label>
            <input type="text" id="name" name="name" required placeholder="山田 花子" />
          </div>
          <div class="form-row">
            <label for="email">メール</label>
            <input type="email" id="email" name="email" required placeholder="hello@example.com" />
          </div>
          <div class="form-row form-row--half">
            <div>
              <label for="date">日付</label>
              <input type="date" id="date" name="date" required />
              <p class="form-hint" id="dateHint" role="status"></p>
            </div>
            <div>
              <label for="time">来店希望時間</label>
              <input type="time" id="time" name="time" required step="900" />
              <p class="form-hint" id="timeHint" role="status"></p>
            </div>
          </div>
          <div class="form-row">
            <label for="guests">人数</label>
            <select id="guests" name="guests" required>
              <option value="">選択</option>
              <option value="1">1名</option>
              <option value="2">2名</option>
              <option value="3">3名</option>
              <option value="4">4名</option>
            </select>
          </div>
          <div class="form-row">
            <label for="message">ご要望</label>
            <textarea id="message" name="message" rows="3" placeholder="窓際の席希望など"></textarea>
          </div>
          <button type="submit" class="btn btn-primary btn-full">予約を送信する</button>
        </form>
        <p class="reserve-success" id="reserveSuccess" hidden>
          ありがとうございます。デモのため、実際の予約は行われていません。
        </p>
      </div>
    </section>
  </main>

  <footer class="footer">
    <div class="container footer-inner">
      <a href="#" class="logo logo--footer">
        <span class="logo-en">komorebi-sha</span>
        <span class="logo-ja">こもれび舎</span>
      </a>
      <p class="footer-copy">© 2026 こもれび舎 — 架空のカフェ LP デモ</p>
      <div class="footer-social">
        <a href="#" aria-label="Instagram">IG</a>
        <a href="#" aria-label="X">X</a>
      </div>
    </div>
  </footer>
  <?php wp_footer(); ?>
</body>

</html>