</div><!-- /.wrap -->

<footer class="site-footer">
  <div class="wrap">
    <!-- AD SPACE: paste your AdSense code between these comments on the live site
    <div class="ad-box">Ad space</div>
    -->
    <p class="footer-text">
      <?= h(SITE_NAME) ?> helps you find the PIN code (postal code) of any post office, village or city in India.
      Data source: All India Pincode Directory published by India Post on data.gov.in.
    </p>
    <nav class="footer-nav">
      <a href="<?= base_url() ?>/">Home</a>
      <a href="<?= base_url() ?>/states.php">All States</a>
      <a href="<?= base_url() ?>/search.php">Search Office</a>
      <a href="<?= base_url() ?>/admin/">Admin</a>
    </nav>
    <p class="footer-copy">&copy; <?= date('Y') ?> <?= h(SITE_NAME) ?>. All rights reserved.</p>
  </div>
</footer>

<script src="<?= base_url() ?>/assets/site.js"></script>
</body>
</html>
