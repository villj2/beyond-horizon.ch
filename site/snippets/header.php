<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->
    <meta name="description" content="Reise jenseits des Horizonts. Erlebnisberichte und Fotos aus der reichen Kultur Japans, der schillernden Tierwelt Australiens, der imposanten Natur Neuseelands und dem hektischen Treiben Hong Kongs.">
    <meta name="keywords" content="Beyond, Horizon, Jenseits, Horizont, Travel, Reisen, Blog, Photos, Fotos, Japan, Australia, Tasmania, New Zealand, Hong Kong">
    <meta name="author" content="Julien Villiger und Karin Lüthi">

    <link rel="apple-touch-icon" sizes="57x57" href="/Frontend/img/favicon/apple-icon-57x57.png">
    <link rel="apple-touch-icon" sizes="60x60" href="/Frontend/img/favicon/apple-icon-60x60.png">
    <link rel="apple-touch-icon" sizes="72x72" href="/Frontend/img/favicon/apple-icon-72x72.png">
    <link rel="apple-touch-icon" sizes="76x76" href="/Frontend/img/favicon/apple-icon-76x76.png">
    <link rel="apple-touch-icon" sizes="114x114" href="/Frontend/img/favicon/apple-icon-114x114.png">
    <link rel="apple-touch-icon" sizes="120x120" href="/Frontend/img/favicon/apple-icon-120x120.png">
    <link rel="apple-touch-icon" sizes="144x144" href="/Frontend/img/favicon/apple-icon-144x144.png">
    <link rel="apple-touch-icon" sizes="152x152" href="/Frontend/img/favicon/apple-icon-152x152.png">
    <link rel="apple-touch-icon" sizes="180x180" href="/Frontend/img/favicon/apple-icon-180x180.png">
    <link rel="icon" type="image/png" sizes="192x192" href="/Frontend/img/favicon/android-icon-192x192.png">
    <link rel="icon" type="image/png" sizes="32x32" href="/Frontend/img/favicon/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="96x96" href="/Frontend/img/favicon/favicon-96x96.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/Frontend/img/favicon/favicon-16x16.png">
    <link rel="manifest" href="/manifest.json">
    <link rel="icon" href="/favicon.ico">
    <meta name="msapplication-TileColor" content="#ffffff">
    <meta name="msapplication-TileImage" content="/Frontend/img/favicon/ms-icon-144x144.png">
    <meta name="theme-color" content="#ffffff">

    <title><?php echo $site->title()->html() ?> | Reise jenseits des Horizonts | <?php echo $page->title()->html() ?></title>
    
    <link href="/Frontend/dist/css/bootstrap.css?v=<?= filemtime(__DIR__ . '/../../Frontend/dist/css/bootstrap.css') ?>" rel="stylesheet">
    <link href="/Frontend/dist/css/photoswipe.css" rel="stylesheet">

    <script>
      (function(i,s,o,g,r,a,m){i['GoogleAnalyticsObject']=r;i[r]=i[r]||function(){
      (i[r].q=i[r].q||[]).push(arguments)},i[r].l=1*new Date();a=s.createElement(o),
      m=s.getElementsByTagName(o)[0];a.async=1;a.src=g;m.parentNode.insertBefore(a,m)
      })(window,document,'script','https://www.google-analytics.com/analytics.js','ga');

      ga('create', 'UA-84203042-1', 'auto');
      ga('send', 'pageview');

    </script>

    <!-- Google Tag Manager -->
    <!--
    <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
    new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
    j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
    'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
    })(window,document,'script','dataLayer','GTM-P2Q2H6T');</script>-->
    <!-- End Google Tag Manager -->

    <!-- Pinterest -->
    <!--<script async defer src="//assets.pinterest.com/js/pinit.js"></script>-->

    <meta name="p:domain_verify" content="a8abe03c6ae6f1e32d6481a562113248"/>

    <!-- Facebook -->
    <!--<div id="fb-root"></div>
    <script>(function(d, s, id) {
      var js, fjs = d.getElementsByTagName(s)[0];
      if (d.getElementById(id)) return;
      js = d.createElement(s); js.id = id;
      js.src = "//connect.facebook.net/en_US/sdk.js#xfbml=1&version=v2.8";
      fjs.parentNode.insertBefore(js, fjs);
    }(document, 'script', 'facebook-jssdk'));</script>-->

  </head>

  <body<?= $page->template() === 'map' ? ' class="map-page"' : '' ?> ontouchstart="">

    <!-- Google Tag Manager (noscript) -->
    <!--
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-P2Q2H6T"
    height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    -->
    <!-- End Google Tag Manager (noscript) -->

    <nav class="navbar navbar-expand-md fixed-top" data-bs-theme="dark">
      <div class="container">
        <a class="navbar-brand" href="/">
          <img src="/Frontend/img/logo.png" alt="Beyond Horizon Travelblog Logo" title="Beyond Horizon Travelblog Logo" />
        </a>
        <button type="button" class="navbar-toggler collapsed" data-bs-toggle="collapse" data-bs-target="#navbar" aria-expanded="false" aria-controls="navbar" aria-label="Menü">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div id="navbar" class="navbar-collapse collapse">
          <ul class="navbar-nav ms-auto">
            <?php foreach ($pages->visible() as $p): ?>
              <li class="nav-item">
                <a class="nav-link<?= $p->isOpen() ? ' active' : '' ?>" <?= $p->isOpen() ? 'aria-current="page"' : '' ?> href="<?= $p->url() ?>"><?= $p->titlemenu() == '' ? $p->title()->html() : $p->titlemenu()->html() ?></a>
              </li>
            <?php endforeach ?>
          </ul>
        </div>
      </div>
    </nav>
