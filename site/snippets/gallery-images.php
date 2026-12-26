<?php foreach ($gallery->images()->sortBy('sort', 'asc') as $image): ?>
  <?php
    $name = $image->filename();
    if (str_contains($name, 'preview')) continue;
    $pano = !empty($panoramas) && str_contains($name, 'pano');
    $preview = $image->page()->image($image->name() . '_preview.jpg') ?: $image;
    $description = htmlspecialchars((string)$image->description(), ENT_QUOTES, 'UTF-8');
  ?>
  <div class="grid-item<?= $pano ? ' grid-item--pano' : '' ?>">
    <a href="<?= htmlspecialchars($image->url(), ENT_QUOTES, 'UTF-8') ?>"
       data-pswp-width="<?= $image->width() ?>" data-pswp-height="<?= $image->height() ?>">
      <img src="<?= htmlspecialchars($preview->url(), ENT_QUOTES, 'UTF-8') ?>" alt="<?= $description ?>" />
    </a>
  </div>
<?php endforeach ?>
