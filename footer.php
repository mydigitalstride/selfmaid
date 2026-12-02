</main>

<footer class="sm-footer" id="contact">
	<div class="sm-container sm-footer__inner">
		<a class="sm-footer__logo" href="<?php echo esc_url( selfmaid_section_url( 'top' ) ); ?>">
			<?php selfmaid_logo( 'small' ); ?>
		</a>

		<div class="sm-footer__cols">
			<div class="sm-footer__col">
				<h2 class="sm-footer__title"><?php esc_html_e( 'Explore', 'selfmaid' ); ?></h2>
				<nav aria-label="<?php esc_attr_e( 'Footer', 'selfmaid' ); ?>">
					<?php selfmaid_menu( has_nav_menu( 'footer' ) ? 'footer' : 'primary', 'sm-menu sm-menu--footer' ); ?>
				</nav>
			</div>

			<div class="sm-footer__col">
				<h2 class="sm-footer__title"><?php esc_html_e( 'Hours', 'selfmaid' ); ?></h2>
				<p><?php echo selfmaid_lines( selfmaid_mod( 'hours' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
			</div>

			<div class="sm-footer__col">
				<h2 class="sm-footer__title"><?php esc_html_e( 'Contact Us', 'selfmaid' ); ?></h2>
				<p><?php echo selfmaid_lines( selfmaid_mod( 'address' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
				<?php $phone = selfmaid_mod( 'phone' ); ?>
				<?php if ( $phone ) : ?>
					<p><a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $phone ) ); ?>"><?php echo esc_html( $phone ); ?></a></p>
				<?php endif; ?>
				<?php $email = selfmaid_mod( 'email' ); ?>
				<?php if ( $email ) : ?>
					<p><a href="mailto:<?php echo esc_attr( antispambot( $email ) ); ?>"><?php echo esc_html( antispambot( $email ) ); ?></a></p>
				<?php endif; ?>
			</div>

			<div class="sm-footer__col">
				<h2 class="sm-footer__title"><?php esc_html_e( 'Get Social', 'selfmaid' ); ?></h2>
				<div class="sm-footer__social">
					<?php if ( selfmaid_mod( 'facebook' ) ) : ?>
						<a href="<?php echo esc_url( selfmaid_mod( 'facebook' ) ); ?>" target="_blank" rel="noopener" aria-label="Facebook"><?php selfmaid_icon( 'facebook' ); ?></a>
					<?php endif; ?>
					<?php if ( selfmaid_mod( 'instagram' ) ) : ?>
						<a href="<?php echo esc_url( selfmaid_mod( 'instagram' ) ); ?>" target="_blank" rel="noopener" aria-label="Instagram"><?php selfmaid_icon( 'instagram' ); ?></a>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</div>
	<p class="sm-footer__legal sm-container">&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?></p>
</footer>

<?php wp_footer(); ?>
</body>
</html>
