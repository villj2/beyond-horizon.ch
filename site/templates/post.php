<?php snippet('header') ?>

	<!-- Main jumbotron for a primary marketing message or call to action -->
    <div class="jumbotron" style="background-image: url(<?php echo $page->contentURL() ?>/<?php echo $page->imagejumbotron() ?>);">
      <div class="page-header">
        <div class="container">
          <div class="label">
            <h1 style="color: <?php if($page->textcolor() == ""){echo "white";} else { echo $page->textcolor(); } ?>;"><?php if(!$page->hidetitle()->value()) echo $page->title() ?></h1>
          </div>
        </div>
      </div>
    </div>

    <!-- Begin page content -->
    <div class="container blog-entry">

      <div class="row">
        <div class="col-lg-1">

          <time datetime="<?php echo $page->date('Y-m-d') ?>" class="icon">
            <em><?php echo $page->date('F') ?></em>
            <strong><?php echo $page->date('Y') ?></strong>
            <span><?php echo $page->date('d') ?></span>
          </time>
        </div>
        <div class="col-lg-8">

        	<?php 
            echo $page->text()->kirbytext();
            $gallery = $page->children()->filterBy('intendedTemplate', 'postgallery');
          ?>

          <div class="grid">
            <div class="grid-sizer"></div>
            <div class="gutter-sizer"></div>

            <?php snippet('gallery-images', ['gallery' => $gallery]) ?>
          </div>

        <br />
        
        </div>
        <div class="col-lg-3">
          <img class="blog-map d-none d-lg-block" alt="Karte" title="Karte" src="<?php echo $page->contentURL() ?>/<?php echo $page->imagemap() ?>" />
        </div>
      </div>

      <div class="row">

        <div class="col-lg-1"></div>
        <div class="col-lg-8">
          <div class="row">
            <div class="col-6 post-button-navigate" style="text-align: left;">
              <?php if(isset($newer)): ?>
                <button type="button" class="btn btn-more btn-post-sibling" onclick="location.href='<?= $newer->url() ?>'">Neuerer Beitrag</button>
              <?php endif ?>
            </div>
            <div class="col-6 post-button-navigate" style="text-align: right;">
              <?php if(isset($older)): ?>
                <button type="button" class="btn btn-more btn-post-sibling" onclick="location.href='<?= $older->url() ?>'">Älterer Beitrag</button>
              <?php endif ?>
            </div>
          </div>
        </div>
        <div class="col-lg-3"></div>
      </div>

    </div>

<?php snippet('footer') ?>
