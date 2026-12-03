<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="sm-skip" href="#main"><?php esc_html_e( 'Skip to content', 'selfmaid' ); ?></a>

<?php if ( is_front_page() && selfmaid_mod( 'intro_enabled' ) ) : ?>
	<div class="sm-intro" aria-hidden="true">
		<div class="sm-intro__foam"></div>
		<button type="button" class="sm-intro__skip" tabindex="-1"><?php esc_html_e( 'Skip', 'selfmaid' ); ?></button>
	</div>
<?php endif; ?>

<?php // Compact bar: fixed after scrolling on the home page, static on inner pages. ?>
<header class="sm-bar<?php echo is_front_page() ? ' sm-bar--floating' : ''; ?>" data-sm-bar>
	<div class="sm-container sm-bar__inner">
		<a class="sm-bar__logo" href="<?php echo esc_url( is_front_page() ? '#top' : home_url( '/' ) ); ?>">
			<?php selfmaid_logo( 'small' ); ?>
			<span class="sm-bar__name">SelfMaid</span>
		</a>
		<nav class="sm-bar__nav" id="sm-bar-nav" aria-label="<?php esc_attr_e( 'Primary', 'selfmaid' ); ?>">
			<?php selfmaid_menu( 'primary', 'sm-menu' ); ?>
		</nav>
		<a class="sm-btn sm-btn--sm" href="<?php echo esc_url( selfmaid_section_url( 'quote' ) ); ?>"><?php echo esc_html( selfmaid_mod( 'hero_button' ) ); ?></a>
		<button class="sm-bar__toggle" type="button" aria-expanded="false" aria-controls="sm-bar-nav" aria-label="<?php esc_attr_e( 'Menu', 'selfmaid' ); ?>"><?php selfmaid_icon( 'menu' ); ?></button>
	</div>
</header>

<?php if ( is_front_page() ) : ?>
	<header class="sm-hero" id="top">
		<div class="sm-container sm-hero__inner">
			<div class="sm-hero__logo">
				<?php selfmaid_logo( 'large', 'sm-hero__logo-img' ); ?>
			</div>
			<div class="sm-hero__content">
				<h1 class="sm-hero__title"><?php echo esc_html( selfmaid_mod( 'hero_headline' ) ); ?></h1>
				<p class="sm-hero__types">
					<a href="#quote" data-quote-tab="residential"><?php echo esc_html( selfmaid_mod( 'res_title' ) ); ?></a>
					<span aria-hidden="true"></span>
					<a href="#quote" data-quote-tab="commercial"><?php echo esc_html( selfmaid_mod( 'com_title' ) ); ?></a>
				</p>
				<?php $phone = selfmaid_mod( 'phone' ); ?>
				<?php $email = selfmaid_mod( 'email' ); ?>
				<?php if ( $phone || $email ) : ?>
					<p class="sm-hero__contact">
						<?php if ( $phone ) : ?>
							<a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $phone ) ); ?>"><?php echo esc_html( $phone ); ?></a>
						<?php endif; ?>
						<?php if ( $phone && $email ) : ?>
							<span aria-hidden="true"></span>
						<?php endif; ?>
						<?php if ( $email ) : ?>
							<a href="mailto:<?php echo esc_attr( antispambot( $email ) ); ?>"><?php echo esc_html( antispambot( $email ) ); ?></a>
						<?php endif; ?>
					</p>
				<?php endif; ?>
				<a class="sm-btn" href="#quote"><?php echo esc_html( selfmaid_mod( 'hero_button' ) ); ?></a>
				<nav class="sm-hero__nav" aria-label="<?php esc_attr_e( 'Sections', 'selfmaid' ); ?>">
					<?php selfmaid_menu( 'primary', 'sm-menu sm-menu--hero' ); ?>
				</nav>
			</div>
		</div>
	</header>
<?php endif; ?>

<main id="main" class="sm-main">
