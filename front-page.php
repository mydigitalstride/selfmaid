<?php
/**
 * One-page home layout.
 *
 * Section ids (use them as menu links, e.g. "#about"):
 *   #services, #residential, #commercial, #quote, #awards, #about, #team,
 *   #difference, #reviews, #contact
 */
get_header();

$default_tab = selfmaid_mod( 'quote_default_tab' );
?>

<section class="sm-services" id="services" aria-label="<?php esc_attr_e( 'Services', 'selfmaid' ); ?>">
	<div class="sm-services__panel sm-services__panel--res" id="residential">
		<h2 class="sm-heading"><?php echo esc_html( selfmaid_mod( 'res_title' ) ); ?></h2>
		<?php selfmaid_carousel( 'res_gallery', selfmaid_mod( 'res_title' ) ); ?>
		<a class="sm-services__link" href="#quote" data-quote-tab="residential">
			<span><?php echo esc_html( selfmaid_mod( 'res_link' ) ); ?></span>
			<?php selfmaid_icon( 'dbl-down' ); ?>
		</a>
	</div>
	<div class="sm-services__panel sm-services__panel--com" id="commercial">
		<h2 class="sm-heading"><?php echo esc_html( selfmaid_mod( 'com_title' ) ); ?></h2>
		<?php selfmaid_carousel( 'com_gallery', selfmaid_mod( 'com_title' ), array( 'autoplay' => 5600 ) ); ?>
		<a class="sm-services__link" href="#quote" data-quote-tab="commercial">
			<span><?php echo esc_html( selfmaid_mod( 'com_link' ) ); ?></span>
			<?php selfmaid_icon( 'dbl-down' ); ?>
		</a>
	</div>
</section>

<section class="sm-quote" id="quote">
	<div class="sm-container sm-container--narrow">
		<h2 class="sm-heading sm-heading--md"><?php echo selfmaid_lines( selfmaid_mod( 'quote_heading' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h2>
		<p class="sm-quote__intro"><?php echo esc_html( selfmaid_mod( 'quote_text' ) ); ?></p>

		<?php if ( isset( $_GET['quote'] ) && 'sent' === $_GET['quote'] ) : // phpcs:ignore WordPress.Security.NonceVerification.Recommended ?>
			<p class="sm-notice sm-notice--ok" role="status"><?php echo esc_html( selfmaid_mod( 'quote_success' ) ); ?></p>
		<?php elseif ( isset( $_GET['quote'] ) && 'error' === $_GET['quote'] ) : // phpcs:ignore WordPress.Security.NonceVerification.Recommended ?>
			<p class="sm-notice sm-notice--err" role="alert"><?php esc_html_e( 'Please fill in all required fields and try again.', 'selfmaid' ); ?></p>
		<?php endif; ?>

		<div class="sm-tabs" role="tablist" aria-label="<?php esc_attr_e( 'Type of cleaning', 'selfmaid' ); ?>">
			<?php
			foreach ( array( 'residential', 'commercial' ) as $tab ) :
				$active = ( $tab === $default_tab );
				?>
				<button class="sm-tabs__btn" type="button" role="tab" id="sm-tab-<?php echo esc_attr( $tab ); ?>" aria-controls="sm-panel-<?php echo esc_attr( $tab ); ?>" aria-selected="<?php echo $active ? 'true' : 'false'; ?>" data-tab="<?php echo esc_attr( $tab ); ?>"<?php echo $active ? '' : ' tabindex="-1"'; ?>>
					<?php echo esc_html( selfmaid_mod( 'commercial' === $tab ? 'com_title' : 'res_title' ) ); ?>
				</button>
			<?php endforeach; ?>
		</div>

		<?php foreach ( array( 'residential', 'commercial' ) as $tab ) : ?>
			<div class="sm-tabs__panel" role="tabpanel" id="sm-panel-<?php echo esc_attr( $tab ); ?>" aria-labelledby="sm-tab-<?php echo esc_attr( $tab ); ?>"<?php echo ( $tab === $default_tab ) ? '' : ' hidden'; ?>>
				<?php selfmaid_render_form( $tab ); ?>
			</div>
		<?php endforeach; ?>
	</div>
</section>

<section class="sm-awards" id="awards">
	<div class="sm-container">
		<h2 class="sm-heading sm-heading--lg"><?php echo esc_html( selfmaid_mod( 'awards_heading' ) ); ?></h2>
		<ul class="sm-awards__list">
			<?php foreach ( selfmaid_gallery( 'awards_gallery', 'medium' ) as $img ) : ?>
				<li><?php echo $img; // phpcs:ignore WordPress.Security.EscapeOutput ?></li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>

<section class="sm-story" id="about">
	<div class="sm-container sm-story__inner">
		<div class="sm-story__media">
			<?php selfmaid_carousel( 'story_gallery', selfmaid_mod( 'story_heading' ), array( 'autoplay' => 4500 ) ); ?>
		</div>
		<div class="sm-story__text">
			<h2 class="sm-heading sm-heading--lg"><?php echo esc_html( selfmaid_mod( 'story_heading' ) ); ?></h2>
			<?php echo wp_kses_post( wpautop( esc_html( selfmaid_mod( 'story_text' ) ) ) ); ?>
		</div>
	</div>
</section>

<section class="sm-team" id="team">
	<div class="sm-container">
		<h2 class="sm-heading sm-heading--lg"><?php echo esc_html( selfmaid_mod( 'team_heading' ) ); ?></h2>
		<ul class="sm-team__list">
			<?php foreach ( selfmaid_get_team() as $i => $m ) : ?>
				<li class="sm-team__member<?php echo 0 === $i ? ' is-lead' : ''; ?>">
					<div class="sm-team__photo">
						<?php
						if ( $m['img'] ) {
							echo $m['img']; // phpcs:ignore WordPress.Security.EscapeOutput
						} elseif ( 0 === $i && 'Meredith' === $m['name'] ) {
							selfmaid_logo( 'small' );
						} else {
							selfmaid_icon( 'person' );
						}
						?>
					</div>
					<?php if ( $m['name'] ) : ?>
						<p class="sm-team__name"><?php echo esc_html( $m['name'] ); ?></p>
					<?php endif; ?>
					<?php if ( $m['role'] ) : ?>
						<p class="sm-team__role"><?php echo esc_html( $m['role'] ); ?></p>
					<?php endif; ?>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>

<section class="sm-diff" id="difference">
	<div class="sm-container">
		<h2 class="sm-heading sm-heading--lg"><?php echo esc_html( selfmaid_mod( 'diff_heading' ) ); ?></h2>
		<ul class="sm-diff__list">
			<?php
			$icons = array( 'pet', 'organic', 'guarantee', 'quality' );
			foreach ( $icons as $n => $icon ) :
				$label = selfmaid_mod( 'diff_' . ( $n + 1 ) );
				if ( ! $label ) {
					continue;
				}
				?>
				<li>
					<span class="sm-diff__icon"><?php selfmaid_icon( $icon ); ?></span>
					<span class="sm-diff__label"><?php echo esc_html( $label ); ?></span>
				</li>
			<?php endforeach; ?>
		</ul>
		<a class="sm-btn sm-btn--wide" href="#quote"><?php echo esc_html( selfmaid_mod( 'diff_button' ) ); ?></a>
	</div>
</section>

<section class="sm-reviews" id="reviews">
	<div class="sm-container">
		<h2 class="sm-heading sm-heading--lg"><?php echo esc_html( selfmaid_mod( 'testimonials_heading' ) ); ?></h2>
		<div class="sm-carousel sm-carousel--reviews" data-autoplay="7000" role="region" aria-roledescription="carousel" aria-label="<?php echo esc_attr( selfmaid_mod( 'testimonials_heading' ) ); ?>">
			<div class="sm-carousel__viewport">
				<div class="sm-carousel__track">
					<?php foreach ( selfmaid_get_testimonials() as $t ) : ?>
						<div class="sm-carousel__slide" role="group" aria-roledescription="slide">
						<figure class="sm-review">
							<blockquote class="sm-review__quote"><p><?php echo esc_html( $t['quote'] ); ?></p></blockquote>
							<div class="sm-review__stars" role="img" aria-label="<?php echo esc_attr( sprintf( /* translators: %d: rating */ __( '%d out of 5 stars', 'selfmaid' ), $t['rating'] ) ); ?>">
								<?php
								for ( $s = 1; $s <= 5; $s++ ) {
									echo '<span class="' . ( $s <= $t['rating'] ? 'on' : 'off' ) . '">';
									selfmaid_icon( 'star' );
									echo '</span>';
								}
								?>
							</div>
							<figcaption class="sm-review__name">- <?php echo esc_html( $t['name'] ); ?></figcaption>
						</figure>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
			<button class="sm-carousel__btn sm-carousel__btn--prev" type="button" aria-label="<?php esc_attr_e( 'Previous testimonials', 'selfmaid' ); ?>"><?php selfmaid_icon( 'dbl-left' ); ?></button>
			<button class="sm-carousel__btn sm-carousel__btn--next" type="button" aria-label="<?php esc_attr_e( 'Next testimonials', 'selfmaid' ); ?>"><?php selfmaid_icon( 'dbl-right' ); ?></button>
			<div class="sm-carousel__dots" role="tablist"></div>
		</div>
	</div>
</section>

<?php
get_footer();
