<?php snippet('header') ?>

  <div id="posts" class="container container-teaser no-jumbotron">

    <div class="row">
      <div class="col-12">
        <h1>Beiträge</h1>

        <!-- <p>
                  Debug:
                  <?php echo $debug ?>
              </p> -->
      </div>
    </div>

    <div class="row">
      <div class="col-12">
        <div id="continent-map">
          <?php snippet('continent-map', compact('continentDict')) ?>
        </div>
      </div>
    </div>

    <div id="continent-map-filtering" class="row">
        <div class="col-12">

            <div id="arrow" class="<?php echo !$showInstructions ? "d-none" : ""; ?>">
            <img src="/Frontend/img/arrow_gallery_teaser_mirrored.png" />
            <div id="click-teaser">
              <?php echo $page->arrowtext() ?>
            </div>
          </div>
        </div>
      </div>

    <div id="continent-map-filtering" class="row">
      <div class="col-12">
        <div id="list-countries">

          <?php foreach($countries as $country): ?>

                      <a href="<?=$country['url'];?>" target="_self" class="<?=$country['active'];?>"><?=$country['title'];?></a>

                  <?php endforeach ?>

              </div>
      </div>
    </div>

        <div class="row">
          <div class="col-12">
              <div id="filtered-content">

                  <?= $galleryEntriesHtml; ?>

              </div>
          </div>
      </div>

    </div>

<?php snippet('footer') ?>