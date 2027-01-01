<!doctype html>
<html lang="ja">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="公立はこだて未来大学のオホーツク。ものづくり、イベント運営、鉄道の話をしています。">
    <title>Who is Okhotsk?</title>
    <style>
        :root {
            --ink: #18322f;
            --ink-soft: #5d706d;
            --paper: #f7f8f3;
            --white: #ffffff;
            --line: #dce3dc;
            --green: #2f6b61;
            --green-dark: #214d46;
            --mint: #dcebe5;
            --yellow: #f0c765;
            --blue: #dcebf1;
        }

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            color: var(--ink);
            background: var(--paper);
            font-family: "Hiragino Kaku Gothic ProN", "Hiragino Sans", "Yu Gothic", "Noto Sans JP", sans-serif;
            line-height: 1.85;
        }

        a {
            color: inherit;
            text-decoration-thickness: 1px;
            text-underline-offset: 4px;
        }

        .container {
            width: min(1120px, calc(100% - 48px));
            margin-inline: auto;
        }

        .header {
            position: sticky;
            z-index: 20;
            top: 0;
            background: rgb(247 248 243 / 92%);
            border-bottom: 1px solid rgb(220 227 220 / 90%);
            backdrop-filter: blur(12px);
        }

        .header-inner {
            display: flex;
            min-height: 68px;
            align-items: center;
            justify-content: space-between;
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-weight: 900;
            text-decoration: none;
        }

        .brand-mark {
            display: grid;
            width: 34px;
            height: 34px;
            place-items: center;
            color: var(--white);
            background: var(--green);
            border-radius: 50%;
            font-size: 13px;
        }

        .nav {
            display: flex;
            gap: 22px;
            font-size: 13px;
            font-weight: 700;
        }

        .nav a {
            text-decoration: none;
        }

        .nav a:hover {
            color: var(--green);
        }

        .hero {
            display: grid;
            grid-template-columns: 1.35fr 0.65fr;
            min-height: 590px;
            align-items: center;
            gap: 56px;
            padding: 72px 0;
        }

        .eyebrow,
        .section-kicker {
            margin: 0 0 14px;
            color: var(--green);
            font-size: 12px;
            font-weight: 900;
            letter-spacing: 0.16em;
        }

        h1 {
            max-width: 800px;
            margin: 0;
            font-size: clamp(48px, 7vw, 82px);
            line-height: 1.08;
            letter-spacing: -0.055em;
        }

        .hero-lead {
            max-width: 650px;
            margin: 24px 0 28px;
            color: var(--ink-soft);
            font-size: clamp(17px, 2vw, 20px);
        }

        .hero-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 8px 18px;
            margin: 0 0 28px;
            font-size: 14px;
            font-weight: 800;
        }

        .hero-meta span {
            display: inline-flex;
            align-items: center;
        }

        .hero-meta span+span::before {
            content: "";
            width: 4px;
            height: 4px;
            margin-right: 18px;
            background: var(--yellow);
            border-radius: 50%;
        }

        main {
            display: flex;
            flex-direction: column;
        }

        #now { order: 10; }
        #about { order: 20; }
        #skills { order: 30; }
        #categories { order: 40; }
        #timeline { order: 50; }

        .social-links {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .button,
        .button-outline {
            display: inline-flex;
            min-height: 46px;
            align-items: center;
            justify-content: center;
            padding: 8px 18px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 900;
            text-decoration: none;
        }

        .button {
            color: var(--white);
            background: var(--green);
        }

        .button:hover {
            background: var(--green-dark);
        }

        .button-outline {
            background: rgb(255 255 255 / 55%);
            border: 1px solid var(--line);
        }

        .portrait {
            position: relative;
            width: min(300px, 100%);
            aspect-ratio: 4 / 5;
            justify-self: end;
            overflow: hidden;
            background: var(--mint);
            border: 1px solid rgb(24 50 47 / 8%);
            border-radius: 150px 150px 24px 24px;
        }

        .portrait img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            object-position: center;
        }

        .section {
            padding: 88px 0;
            border-top: 1px solid var(--line);
        }

        .section-heading {
            display: flex;
            align-items: end;
            justify-content: space-between;
            margin-bottom: 32px;
        }

        h2 {
            margin: 0;
            font-size: clamp(30px, 5vw, 46px);
            line-height: 1.2;
            letter-spacing: -0.035em;
        }

        .section-number {
            color: #9aa8a4;
            font-family: Georgia, serif;
            font-size: 13px;
        }

        .now-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 14px;
        }

        .now-card {
            position: relative;
            min-height: 190px;
            padding: 26px;
            background: var(--white);
            border: 1px solid var(--line);
            border-radius: 16px;
        }

        .now-card h3 {
            margin: 0 0 8px;
            font-size: 18px;
        }

        .now-card p {
            margin: 0;
            color: var(--ink-soft);
            font-size: 14px;
        }

        .tag {
            display: inline-block;
            margin-bottom: 18px;
            color: var(--green);
            font-size: 11px;
            font-weight: 900;
            letter-spacing: 0.08em;
        }

        .updated {
            display: block;
            margin-top: 18px;
            color: #8b9995;
            font-size: 11px;
        }

        .about-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 64px;
        }

        .about-copy {
            max-width: 620px;
            font-size: 18px;
        }

        .about-copy p {
            margin: 0 0 18px;
        }

        .facts {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 10px 22px;
            margin: 0;
        }

        .fact {
            padding: 12px 0;
            border-bottom: 1px solid var(--line);
        }

        .fact dt {
            color: var(--ink-soft);
            font-size: 11px;
            font-weight: 800;
        }

        .fact dd {
            margin: 2px 0 0;
            font-size: 14px;
            font-weight: 900;
        }

        .feature-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
        }

        .feature-card {
            overflow: hidden;
            background: var(--white);
            border: 1px solid var(--line);
            border-radius: 16px;
        }

        .feature-art {
            display: grid;
            min-height: 180px;
            place-items: center;
            background: var(--mint);
            font-size: 42px;
            font-weight: 900;
        }

        .feature-card:nth-child(2) .feature-art {
            background: var(--blue);
        }

        .feature-card:nth-child(3) .feature-art {
            background: #eee6cb;
        }

        .feature-body {
            min-height: 250px;
            padding: 22px;
        }

        .feature-body h3 {
            margin: 0 0 8px;
            font-size: 19px;
        }

        .feature-body p {
            margin: 0 0 14px;
            color: var(--ink-soft);
            font-size: 13px;
        }

        .feature-meta {
            display: inline-block;
            margin-bottom: 10px;
            color: var(--green);
            font-size: 11px;
            font-weight: 900;
        }

        .interest-list {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
        }

        .interest {
            display: block;
            min-height: 104px;
            padding: 18px;
            background: var(--white);
            border: 1px solid var(--line);
            border-radius: 14px;
            font-size: 13px;
            font-weight: 800;
        }

        .interest strong {
            display: block;
            margin-bottom: 5px;
            color: var(--ink);
            font-size: 16px;
        }

        .interest span {
            color: var(--ink-soft);
            font-size: 12px;
            font-weight: 500;
        }

        .skills-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
        }

        .skill-group {
            padding: 24px;
            background: var(--white);
            border: 1px solid var(--line);
            border-radius: 14px;
        }

        .skill-group h3 {
            margin: 0 0 14px;
            color: var(--green);
            font-size: 13px;
            letter-spacing: 0.08em;
        }

        .skill-group p {
            margin: 0;
            font-size: 17px;
            font-weight: 800;
        }

        .timeline {
            border-top: 1px solid var(--line);
        }

        .timeline-item {
            display: grid;
            grid-template-columns: 120px 1fr;
            gap: 24px;
            padding: 20px 0;
            border-bottom: 1px solid var(--line);
        }

        .timeline-item time {
            color: var(--green);
            font-size: 13px;
            font-weight: 900;
        }

        .timeline-item h3 {
            margin: 0 0 3px;
            font-size: 16px;
        }

        .timeline-item p {
            margin: 0;
            color: var(--ink-soft);
            font-size: 13px;
        }

        .archive-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 16px;
        }

        .category-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
        }

        .archive-box {
            padding: 24px;
            background: var(--white);
            border: 1px solid var(--line);
            border-radius: 14px;
        }

        .archive-box h3 {
            margin: 0 0 10px;
        }

        .archive-box ul {
            margin: 0;
            padding-left: 18px;
            color: var(--ink-soft);
            font-size: 14px;
        }

        .contact {
            text-align: center;
        }

        .contact h2 {
            font-size: clamp(34px, 6vw, 58px);
        }

        .contact p {
            max-width: 620px;
            margin: 16px auto 26px;
            color: var(--ink-soft);
        }

        footer {
            padding: 28px 0;
            color: var(--ink-soft);
            border-top: 1px solid var(--line);
            font-size: 12px;
        }

        @media (max-width: 820px) {
            .container {
                width: min(100% - 36px, 1120px);
            }

            .hero {
                grid-template-columns: 1fr 220px;
                gap: 24px;
            }

            .portrait {
                width: 220px;
            }

            .feature-grid {
                grid-template-columns: 1fr 1fr;
            }

            .feature-card:last-child {
                grid-column: 1 / -1;
            }
        }

        @media (max-width: 620px) {
            .container {
                width: min(100% - 32px, 1120px);
            }

            .header-inner {
                min-height: 62px;
            }

            .nav {
                gap: 12px;
            }

            .nav a:nth-child(n+4) {
                display: none;
            }

            .hero {
                grid-template-columns: 1fr;
                min-height: 0;
                padding: 48px 0 56px;
            }

            h1 {
                font-size: 52px;
            }

            .portrait {
                width: 220px;
                justify-self: start;
            }

            .section {
                padding: 64px 0;
            }

            .now-grid,
            .about-grid,
            .feature-grid,
            .skills-grid,
            .archive-grid,
            .category-grid,
            .interest-list {
                grid-template-columns: 1fr;
            }

            .feature-card:last-child {
                grid-column: auto;
            }

            .facts {
                grid-template-columns: 1fr 1fr;
            }

            .timeline-item {
                grid-template-columns: 84px 1fr;
                gap: 14px;
            }
        }
    </style>
</head>

<body>
    <header class="header">
        <div class="container header-inner">
            <a class="brand" href="#top" aria-label="トップへ">
                <span class="brand-mark">O</span>
                オホーツク
            </a>
            <nav class="nav" aria-label="メインナビゲーション">
                <a href="#now">Now</a>
                <a href="#about">About</a>
                <a href="#skills">Skills</a>
                <a href="#categories">Categories</a>
                <a href="#timeline">History</a>
            </nav>
        </div>
    </header>

    <main id="top">
        <section class="container hero" aria-labelledby="hero-title">
            <div>
                <h1 id="hero-title" style="margin-bottom: 22px;">オホーツク</h1>
                <div class="hero-meta" aria-label="所属情報">
                    <span>公立はこだて未来大学</span>
                </div>
                <div class="social-links" aria-label="SNSリンク">
                    <a class="button" href="https://x.com/Okhotsk_hr" target="_blank" rel="noreferrer">X / Twitter</a>
                    <a class="button-outline" href="https://github.com/Okhotsk-hr" target="_blank" rel="noreferrer">GitHub</a>
                    <a class="button-outline" href="https://note.com/" target="_blank" rel="noreferrer">note</a>
                    <a class="button-outline" href="https://atcoder.jp/" target="_blank" rel="noreferrer">AtCoder</a>
                </div>
            </div>
            <div class="portrait" role="img" aria-label="オホーツクのプロフィールイメージ">
                <img src="okhotsk.JPG" alt="オホーツク">
            </div>
        </section>

        <section class="section" id="now">
            <div class="container">
                <div class="section-heading">
                    <div>
                        <p class="section-kicker">NOW</p>
                        <h2>いまやっていること</h2>
                    </div>
                    <span class="section-number">01</span>
                </div>
                <div class="now-grid">
                    <article class="now-card">
                        <span class="tag">PROJECT</span>
                        <h3>ICT演習</h3>
                        <p>Android班として開発中</p>
                        <time class="updated" datetime="2027-01-01">最終更新 2027.01.01</time>
                    </article>
                    <article class="now-card">
                        <span class="tag">PROJECT</span>
                        <h3>プロジェクト学習　函館山ロープウェイをキャラクタロボットで盛り上げる</h3>
                        <p>プロジェクト学習で、函館山ロープウェイを盛り上げるためのキャラクタロボットを製作</p>
                        <time class="updated" datetime="2027-01-01">最終更新 2027.01.01</time>
                    </article>
                    <article class="now-card">
                        <span class="tag">EVENT</span>
                        <h3>つくるっしょ！ 第2回</h3>
                        <p>運営として、後援の調整やポスター掲示など、イベントが届く形づくりを担当しています。</p>
                        <time class="updated" datetime="2027-01-01">最終更新 2027.01.01</time>
                    </article>
                    <article class="now-card">
                        <span class="tag">EVENT</span>
                        <h3>遠軽鉄道趣味の会「鉄道模型で遊ぼう」</h3>
                        <p>2027年3月の開催準備中</p>
                        <time class="updated" datetime="2027-01-01">最終更新 2027.01.01</time>
                    </article>
                </div>
            </div>
        </section>

        <section class="section" id="about">
            <div class="container">
                <div class="section-heading">
                    <div>
                        <p class="section-kicker">ABOUT</p>
                        <h2>人柄と関わり方</h2>
                    </div>
                    <span class="section-number">02</span>
                </div>
                <div class="about-grid">
                    <div class="about-copy">
                        <p>x</p>
                        <p>x</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="section" id="timeline">
            <div class="container">
                <div class="section-heading">
                    <div>
                        <p class="section-kicker">TIMELINE</p>
                        <h2>オホーツクの歴史</h2>
                    </div>
                    <span class="section-number">05</span>
                </div>
                <div class="timeline">
                    <article class="timeline-item">
                        <time datetime="">入学</time>
                        <div>
                            <h3>小学校に入学</h3>
                            <p>学校の入学記録。年は後から追加します。</p>
                        </div>
                    </article>
                    <article class="timeline-item">
                        <time datetime="">卒業</time>
                        <div>
                            <h3>小学校を卒業</h3>
                            <p>学校の卒業記録。年は後から追加します。</p>
                        </div>
                    </article>
                    <article class="timeline-item">
                        <time datetime="">入学</time>
                        <div>
                            <h3>中学校に入学</h3>
                            <p>学校の入学記録。年は後から追加します。</p>
                        </div>
                    </article>
                    <article class="timeline-item">
                        <time datetime="">卒業</time>
                        <div>
                            <h3>中学校を卒業</h3>
                            <p>学校の卒業記録。年は後から追加します。</p>
                        </div>
                    </article>
                    <article class="timeline-item">
                        <time datetime="">入学</time>
                        <div>
                            <h3>高等学校に入学</h3>
                            <p>学校の入学記録。年は後から追加します。</p>
                        </div>
                    </article>
                    <article class="timeline-item">
                        <time datetime="">卒業</time>
                        <div>
                            <h3>高等学校を卒業</h3>
                            <p>学校の卒業記録。年は後から追加します。</p>
                        </div>
                    </article>
                    <article class="timeline-item">
                        <time datetime="">入学</time>
                        <div>
                            <h3>公立はこだて未来大学に入学</h3>
                            <p>大学の入学記録。年は後から追加します。</p>
                        </div>
                    </article>
                    <article class="timeline-item">
                        <time datetime="">卒業予定</time>
                        <div>
                            <h3>公立はこだて未来大学を卒業予定</h3>
                            <p>卒業記録。年は後から確定します。</p>
                        </div>
                    </article>
                    <article class="timeline-item">
                        <time datetime="2015">小学5年生頃</time>
                        <div>
                            <h3>IchigoJamと出会う</h3>
                            <p>プログラミングとものづくりの入口に。</p>
                        </div>
                    </article>
                    <article class="timeline-item">
                        <time datetime="2021">学習の開始期</time>
                        <div>
                            <h3>BASIC、HTML/CSS/JavaScript、PHP、Arduino（C++）へ</h3>
                            <p>画面づくり、サーバー側、ハードウェアを組み合わせた制作を経験。</p>
                        </div>
                    </article>
                    <article class="timeline-item">
                        <time datetime="2024">2024年〜</time>
                        <div>
                            <h3>チーム開発・イベント運営・ハッカソン</h3>
                            <p>Processing、Python、C++、Java、Go、Kotlin、Swiftなどを使いながら、制作と場づくりの両方を進める。</p>
                        </div>
                    </article>
                    <article class="timeline-item">
                        <time datetime="2027">現在</time>
                        <div>
                            <h3>Android班・プロジェクト学習・地域の活動</h3>
                            <p>ばすうぃふと、つくるっしょ！、遠軽鉄道趣味の会、函館山ロープウェイの活動に取り組む。</p>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <section class="section" id="skills">
            <div class="container">
                <div class="section-heading">
                    <div>
                        <p class="section-kicker">SKILLS</p>
                        <h2>使える技術</h2>
                    </div>
                    <span class="section-number">06</span>
                </div>
                <div class="skills-grid">
                    <article class="skill-group">
                        <h3>言語・フレームワーク</h3>
                        <p>BASIC / HTML / CSS / JavaScript / PHP / Arduino（C++） / Python / C++ / Java / Go / Kotlin / Swift / Processing</p>
                    </article>
                    <article class="skill-group">
                        <h3>ハードウェア</h3>
                        <p>IchigoJam / micro:bit / Arduino / ESP32</p>
                    </article>
                </div>
            </div>
        </section>

        <section class="section" id="categories">
            <div class="container">
                <div class="section-heading">
                    <div>
                        <p class="section-kicker">CATEGORIES</p>
                        <h2>活動カテゴリ</h2>
                    </div>
                    <span class="section-number">08</span>
                </div>
                <div class="category-grid">
                    <article class="archive-box">
                        <h3>サークル活動</h3>
                        <p>x</p>
                    </article>
                    <article class="archive-box">
                        <h3>ハッカソン</h3>
                        <p>x</p>
                    </article>
                    <article class="archive-box">
                        <h3>LT</h3>
                        <p>x</p>
                    </article>
                    <article class="archive-box">
                        <h3>イベント運営</h3>
                        <p>x</p>
                    </article>
                    <article class="archive-box">
                        <h3>アントレプレナーシップ等</h3>
                        <p>x</p>
                    </article>
                </div>
            </div>
        </section>

    </main>

</body>

</html>