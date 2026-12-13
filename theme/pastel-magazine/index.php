<?php
/**
  * Single template that renders every view (home, post, page, archive, search, 404).
 *
 * @package pastel-magazine
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$mt_title       = mt_opt( 'mt_title' );
$mt_subtitle    = mt_opt( 'mt_subtitle' );
$mt_eyebrow     = mt_opt( 'mt_eyebrow' );
$mt_hero_img    = mt_opt( 'mt_hero_image' );
$mt_profile_img = mt_opt( 'mt_profile_image' );
$mt_side_left   = mt_opt( 'mt_side_left' );
$mt_side_right  = mt_opt( 'mt_side_right' );
$mt_footer_text = mt_opt( 'mt_footer_text' );
$mt_is_front    = is_front_page() || is_home();
$mt_feature     = is_home() && ! is_paged();
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#main"><?php esc_html_e( 'Skip to content', 'pastel-magazine' ); ?></a>

<?php if ( $mt_side_left ) : ?>
	<div class="mt-art mt-art--left" style="background-image:url(&quot;<?php echo esc_url( $mt_side_left ); ?>&quot;);" aria-hidden="true"></div>
<?php endif; ?>
<?php if ( $mt_side_right ) : ?>
	<div class="mt-art mt-art--right" style="background-image:url(&quot;<?php echo esc_url( $mt_side_right ); ?>&quot;);" aria-hidden="true"></div>
<?php endif; ?>

<header class="mt-top" id="top">
	<div class="mt-top__inner">
		<a class="mt-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
			<?php if ( $mt_profile_img ) : ?>
				<img class="mt-brand__avatar" src="<?php echo esc_url( $mt_profile_img ); ?>" alt="" width="40" height="40">
			<?php endif; ?>
			<span class="mt-brand__name"><?php echo esc_html( $mt_title ); ?></span>
		</a>

		<nav class="mt-nav" aria-label="<?php esc_attr_e( 'Main menu', 'pastel-magazine' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'depth'          => 1,
					'fallback_cb'    => 'mt_menu_fallback',
				)
			);
			?>
		</nav>

		<div class="mt-tools">
			<?php get_search_form(); ?>
			<button type="button" class="mt-icon-btn" data-mt-theme-toggle aria-pressed="false" aria-label="<?php esc_attr_e( 'Toggle night mode', 'pastel-magazine' ); ?>"><?php echo mt_icon( 'moon' ); // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG ?></button>
		</div>
	</div>
</header>

<div class="mt-site">

	<?php if ( mt_hero_visible() ) : ?>
		<section class="mt-hero<?php echo $mt_hero_img ? ' has-image' : ''; ?>"<?php if ( $mt_hero_img ) : ?> style="--hero-img:url(&quot;<?php echo esc_url( $mt_hero_img ); ?>&quot;);--hero-y:<?php echo absint( mt_opt( 'mt_hero_y' ) ); ?>%;"<?php endif; ?> aria-label="<?php esc_attr_e( 'Hero banner', 'pastel-magazine' ); ?>">
			<div class="mt-hero__inner">
				<?php if ( $mt_eyebrow ) : ?>
					<p class="mt-hero__eyebrow"><?php echo esc_html( $mt_eyebrow ); ?></p>
				<?php endif; ?>
				<?php if ( $mt_is_front ) : ?>
					<h1 class="mt-hero__title"><?php echo esc_html( $mt_title ); ?></h1>
				<?php else : ?>
					<p class="mt-hero__title"><?php echo esc_html( $mt_title ); ?></p>
				<?php endif; ?>
				<?php if ( $mt_subtitle ) : ?>
					<p class="mt-hero__sub"><?php echo esc_html( $mt_subtitle ); ?></p>
				<?php endif; ?>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( $mt_feature && is_active_sidebar( 'home-top' ) ) : ?>
		<div class="mt-hometop"><?php dynamic_sidebar( 'home-top' ); ?></div>
	<?php endif; ?>

	<div class="mt-body">

		<main class="mt-main" id="main">

		<?php if ( is_singular() ) : ?>

			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<article id="post-<?php the_ID(); ?>" <?php post_class( 'mt-article' ); ?>>
					<?php if ( 'post' === get_post_type() ) : ?>
						<div class="mt-article__pills">
							<?php foreach ( get_the_category() as $mt_cat ) : ?>
								<a class="<?php echo esc_attr( mt_pill_class( $mt_cat->term_id ) ); ?>" href="<?php echo esc_url( get_category_link( $mt_cat->term_id ) ); ?>"><?php echo esc_html( $mt_cat->name ); ?></a>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>

					<h1 class="mt-article__title"><?php the_title(); ?></h1>

					<div class="mt-article__meta">
						<span class="mt-article__author"><?php echo $mt_profile_img ? '<img src="' . esc_url( $mt_profile_img ) . '" alt="" width="26" height="26">' : get_avatar( get_the_author_meta( 'ID' ), 26 );  ?><?php the_author(); ?></span>
						<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'Y.m.d' ) ); ?></time>
						<?php if ( get_the_modified_time( 'U' ) - get_the_time( 'U' ) > DAY_IN_SECONDS ) : ?>
							<span class="mt-article__updated"><?php esc_html_e( 'Updated', 'pastel-magazine' ); ?> <time datetime="<?php echo esc_attr( get_the_modified_date( 'c' ) ); ?>"><?php echo esc_html( get_the_modified_date( 'Y.m.d' ) ); ?></time></span>
						<?php endif; ?>
						<?php if ( 'post' === get_post_type() ) : ?>
							<span><?php echo esc_html( sprintf( __( '%s min read', 'pastel-magazine' ), number_format_i18n( mt_reading_minutes() ) ) ); ?></span>
							<span><?php echo esc_html( sprintf( __( 'Comments %s', 'pastel-magazine' ), number_format_i18n( get_comments_number() ) ) ); ?></span>
						<?php endif; ?>
					</div>

					<div class="entry-content">
						<?php
						the_content();
						wp_link_pages(
							array(
								'before' => '<div class="mt-pagination"><div class="nav-links">',
								'after'  => '</div></div>',
							)
						);
						?>
					</div>

					<?php if ( is_singular( 'post' ) && mt_opt( 'mt_authorbox_show' ) ) : ?>
						<aside class="mt-authorbox" aria-label="<?php esc_attr_e( 'About the author', 'pastel-magazine' ); ?>">
							<?php echo $mt_profile_img ? '<img src="' . esc_url( $mt_profile_img ) . '" alt="" width="56" height="56">' : get_avatar( get_the_author_meta( 'ID' ), 56 ); ?>
							<div>
								<p class="mt-authorbox__name"><?php the_author(); ?></p>
																	<p><?php echo esc_html( mt_opt( 'mt_author_text' ) ); ?></p>
									<?php if ( mt_opt( 'mt_contact_url' ) ) : ?>
										<p><a href="<?php echo esc_url( mt_opt( 'mt_contact_url' ) ); ?>"><?php esc_html_e( 'Report a mistake', 'pastel-magazine' ); ?></a></p>
									<?php endif; ?>
							</div>
						</aside>
					<?php endif; ?>

					<?php
					$mt_tags = get_the_tags();
					if ( $mt_tags ) :
						?>
						<div class="mt-tags">
							<?php foreach ( $mt_tags as $mt_tag ) : ?>
								<a href="<?php echo esc_url( get_tag_link( $mt_tag ) ); ?>">#<?php echo esc_html( $mt_tag->name ); ?></a>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
				</article>

				<?php
				if ( is_singular( 'post' ) ) :
					$mt_prev = get_previous_post();
					$mt_next = get_next_post();
					if ( $mt_prev || $mt_next ) :
						?>
						<nav class="mt-postnav" aria-label="<?php esc_attr_e( 'Post navigation', 'pastel-magazine' ); ?>">
							<?php if ( $mt_prev ) : ?>
								<a href="<?php echo esc_url( get_permalink( $mt_prev ) ); ?>"><small><?php esc_html_e( 'Previous', 'pastel-magazine' ); ?></small><strong><?php echo esc_html( get_the_title( $mt_prev ) ); ?></strong></a>
							<?php else : ?>
								<span></span>
							<?php endif; ?>
							<?php if ( $mt_next ) : ?>
								<a class="is-next" href="<?php echo esc_url( get_permalink( $mt_next ) ); ?>"><small><?php esc_html_e( 'Next', 'pastel-magazine' ); ?></small><strong><?php echo esc_html( get_the_title( $mt_next ) ); ?></strong></a>
							<?php endif; ?>
						</nav>
						<?php
					endif;
				endif;
				?>

				<?php mt_comments(); ?>
			<?php endwhile; ?>

		<?php elseif ( is_404() ) : ?>

			<div class="mt-empty">
				<p><?php esc_html_e( 'Page not found.', 'pastel-magazine' ); ?></p>
				<?php get_search_form(); ?>
			</div>

		<?php else : ?>

			<?php
			$mt_heading = __( 'Latest posts', 'pastel-magazine' );
			if ( is_search() ) {
				/* translators: %s: search query */
					$mt_heading = sprintf( __( 'Search results for "%s"', 'pastel-magazine' ), get_search_query( false ) );
			} elseif ( is_category() || is_tag() || is_tax() ) {
				$mt_heading = single_term_title( '', false );
			} elseif ( is_archive() ) {
				$mt_heading = wp_strip_all_tags( get_the_archive_title() );
			}
			?>

			<h1 class="mt-heading"><?php echo esc_html( $mt_heading ); ?></h1>

			<?php if ( have_posts() ) : ?>

				<?php
				if ( $mt_feature ) :
					the_post();
					?>
					<article class="mt-feature">
						<a class="mt-feature__img" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
							<?php
							if ( has_post_thumbnail() ) {
								the_post_thumbnail( 'large', array( 'alt' => '' ) );
							}
							?>
						</a>
						<div class="mt-feature__body">
							<div><?php echo wp_kses_post( mt_pill() ); ?></div>
							<h2 class="mt-feature__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
							<p class="mt-feature__excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 70, '…' ) ); ?></p>
							<div class="mt-feature__foot">
								<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'Y.m.d' ) ); ?></time>
								<a class="mt-go" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Read the post', 'pastel-magazine' ); ?> <?php echo mt_icon( 'arrow' ); // phpcs:ignore ?></a>
							</div>
						</div>
					</article>
				<?php endif; ?>

				<?php if ( have_posts() ) : ?>
					<?php if ( $mt_feature ) : ?>
						<h2 class="mt-heading"><?php esc_html_e( 'More posts', 'pastel-magazine' ); ?></h2>
					<?php endif; ?>
					<ul class="mt-grid">
						<?php
						while ( have_posts() ) :
							the_post();
							?>
							<li class="mt-card">
								<a href="<?php the_permalink(); ?>">
									<div class="mt-card__img">
										<?php
										if ( has_post_thumbnail() ) {
											the_post_thumbnail(
												'medium_large',
												array(
													'loading' => 'lazy',
													'alt'     => '',
												)
											);
										}
										echo wp_kses_post( mt_pill() );
										?>
									</div>
									<div class="mt-card__body">
										<h3 class="mt-card__title"><?php the_title(); ?></h3>
										<p class="mt-card__excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 30, '…' ) ); ?></p>
										<p class="mt-card__meta"><?php echo esc_html( get_the_date( 'Y.m.d' ) ); ?> · <?php echo esc_html( sprintf( __( 'Comments %s', 'pastel-magazine' ), number_format_i18n( get_comments_number() ) ) ); ?></p>
									</div>
								</a>
							</li>
						<?php endwhile; ?>
					</ul>
				<?php endif; ?>

				<?php
				the_posts_pagination(
					array(
						'mid_size'  => 1,
						'prev_text' => '&lsaquo;',
						'next_text' => '&rsaquo;',
						'class'     => 'mt-pagination',
					)
				);
				?>

			<?php else : ?>

				<div class="mt-empty">
					<p><?php echo esc_html( is_search() ? __( 'No results found.', 'pastel-magazine' ) : __( 'No posts yet.', 'pastel-magazine' ) ); ?></p>
					<?php get_search_form(); ?>
				</div>

			<?php endif; ?>

		<?php endif; ?>

		</main>

		<aside class="mt-aside" aria-label="<?php esc_attr_e( 'Sidebar', 'pastel-magazine' ); ?>">
			<?php if ( mt_opt( 'mt_profile_show' ) ) : ?>
				<section class="widget mt-profile">
					<div class="mt-profile__cover" aria-hidden="true"></div>
					<?php if ( $mt_profile_img ) : ?>
						<img class="mt-profile__avatar" src="<?php echo esc_url( $mt_profile_img ); ?>" alt="" width="88" height="88">
					<?php endif; ?>
					<h2 class="mt-profile__name"><?php echo esc_html( mt_opt( 'mt_profile_name' ) ); ?></h2>
					<p class="mt-profile__text"><?php echo esc_html( mt_opt( 'mt_profile_text' ) ); ?></p>
					<div class="mt-profile__stats">
						<?php foreach ( mt_profile_stats() as $mt_label => $mt_value ) : ?>
							<div><strong><?php echo esc_html( number_format_i18n( $mt_value ) ); ?></strong><span><?php echo esc_html( $mt_label ); ?></span></div>
						<?php endforeach; ?>
					</div>
				</section>
			<?php endif; ?>

			<?php if ( is_active_sidebar( 'sidebar' ) ) : ?>
				<?php dynamic_sidebar( 'sidebar' ); ?>
			<?php else : ?>
				<section class="widget widget_categories">
					<h2 class="widget-title"><?php esc_html_e( 'Categories', 'pastel-magazine' ); ?></h2>
					<ul>
						<?php
						wp_list_categories(
							array(
								'title_li'   => '',
								'depth'      => 1,
								'show_count' => false,
							)
						);
						?>
					</ul>
				</section>
				<section class="widget">
					<h2 class="widget-title"><?php esc_html_e( 'Recent posts', 'pastel-magazine' ); ?></h2>
					<ul>
						<?php foreach ( get_posts( array( 'numberposts' => 5, 'no_found_rows' => true ) ) as $mt_recent ) : ?>
							<li><a href="<?php echo esc_url( get_permalink( $mt_recent ) ); ?>"><?php echo esc_html( get_the_title( $mt_recent ) ); ?></a></li>
						<?php endforeach; ?>
					</ul>
				</section>
			<?php endif; ?>
		</aside>

	</div>
</div>

<footer class="mt-foot">
	<div class="mt-foot__inner">
		<?php if ( is_active_sidebar( 'footer-1' ) || is_active_sidebar( 'footer-2' ) || is_active_sidebar( 'footer-3' ) ) : ?>
			<div class="mt-foot__widgets">
				<?php for ( $mt_col = 1; $mt_col <= 3; $mt_col++ ) : ?>
					<div><?php dynamic_sidebar( 'footer-' . $mt_col ); ?></div>
				<?php endfor; ?>
			</div>
		<?php endif; ?>
		<p class="mt-foot__copy"><?php echo esc_html( $mt_footer_text ? $mt_footer_text : '© ' . wp_date( 'Y' ) . ' ' . $mt_title . '. All rights reserved.' ); ?></p>
	</div>
</footer>

<button type="button" class="mt-totop" data-mt-top aria-label="<?php esc_attr_e( 'Back to top', 'pastel-magazine' ); ?>"><?php echo mt_icon( 'up' ); // phpcs:ignore ?></button>

<?php wp_footer(); ?>
</body>
</html>
