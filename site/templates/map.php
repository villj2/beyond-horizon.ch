<?php snippet('header') ?>

    <div class="container map" id="container-map-posts" data-pins='<?php echo htmlspecialchars($pinJson, ENT_QUOTES, "UTF-8") ?>'>
      <div id="map-overview"></div>
    </div>

<?php snippet('footer') ?>
