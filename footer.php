<?php
/**
 * Site footer.
 *
 * @package Bagheri_Tools
 */

?>
	</main><!-- #bt-content -->

	<?php
	get_template_part( 'template-parts/footer/main' );
	get_template_part( 'template-parts/footer/bottom' );
	get_template_part( 'template-parts/footer/mobile-bar' );
	?>

</div><!-- #page -->

<div class="bt-toast" id="bt-toast" role="status" aria-live="polite"></div>

<?php wp_footer(); ?>
</body>
</html>
