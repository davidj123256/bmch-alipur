<?php
/**
 * Site footer.
 *
 * @package bmch-alipur
 */

?>
<!-- Contact / footer -->
<footer id="contact" class="site-footer">
  <div class="wrap footer-grid">
    <div>
      <div class="footer-name">Burrows Memorial Christian Hospital</div>
      <div>[POSTAL ADDRESS]<br>Cachar district, Assam [PIN CODE]</div>
    </div>
    <div>
      <div class="footer-heading">Contact</div>
      <div>Phone: [PHONE NUMBERS]<br>Email: [EMAIL]</div>
    </div>
    <nav aria-label="<?php esc_attr_e( 'Quick links', 'bmch-alipur' ); ?>">
      <div class="footer-heading">Quick links</div>
      <?php
      wp_nav_menu(
      	array(
      		'theme_location' => 'footer',
      		'container'      => false,
      		'menu_class'     => 'footer-links',
      		'depth'          => 1,
      		'fallback_cb'    => 'bmch_footer_menu_fallback',
      	)
      );
      ?>
    </nav>
    <div class="map">Map</div>
  </div>
  <div class="wrap footer-bottom">© [YEAR] Burrows Memorial Christian Hospital, a unit of the Emmanuel Hospital Association</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
