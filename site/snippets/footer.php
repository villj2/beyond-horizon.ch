<footer>
      <div class="container-fluid">
        <div class="row">
          <div class="col-md-4 content-left">
            <p class="text-muted">© <?php echo date("Y"); ?> - Beyond-Horizon</p>
          </div>
          <!-- <div class="col-md-4 content-center">
            <p class="text-muted">
              
              <span class="fb-like socialbutton" data-href="http://beyond-horizon.ch" data-layout="button" data-action="like" data-show-faces="false" data-share="false"></span>
            </p>
          </div> -->
          <div class="col-md-8 content-right">
          </div>
        </div>
      </div>
    </footer>

    <a href="#" class="scrollToTop" aria-label="Nach oben"></a>

    <script src="/Frontend/dist/js/site.js?v=<?= filemtime(__DIR__ . '/../../Frontend/dist/js/site.js') ?>"></script>
    <?php if ($page->template() === "map"): ?>
    <script async src="https://maps.googleapis.com/maps/api/js?key=AIzaSyArrmeuN9cA75Muj7MM1JOXaDurFM4aKrM&amp;loading=async&amp;callback=initMap"></script>
    <?php endif ?>
  </body>
</html>
