<footer class="footer">
  <div class="wrap">
    <strong>Unicooper</strong>
    <p><?php bloginfo('description'); ?></p>
  </div>
</footer>

<?php
$whatsapp = uc_whatsapp_url();
if ($whatsapp && $whatsapp !== '#'):
?>
<a class="whatsapp-float" href="<?php echo esc_url($whatsapp); ?>" target="_blank" rel="noopener" aria-label="Falar com a Unicooper pelo WhatsApp">
  <img src="https://cdn-icons-png.flaticon.com/512/3670/3670051.png" alt="" aria-hidden="true">
</a>
<?php endif; ?>

<?php wp_footer(); ?>
</body>
</html>
