<?php
/**
  * Pastel Magazine - theme functions
 *
 * @package pastel-magazine
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'MT_VERSION', '3.0.3' );

/* ------------------------------------------------------------------
 * Setup
 * ---------------------------------------------------------------- */
function mt_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );

		load_theme_textdomain( 'pastel-magazine', get_template_directory() . '/languages' );
	register_nav_menus( array( 'primary' => __( 'Main menu', 'pastel-magazine' ) ) );

	$GLOBALS['content_width'] = 860;
}
add_action( 'after_setup_theme', 'mt_setup' );

function mt_asset( $file ) {
	return get_template_directory_uri() . '/assets/' . $file;
}

/* ------------------------------------------------------------------
 * Widget areas: right sidebar / below hero / 3 footer columns
 * ---------------------------------------------------------------- */
function mt_widgets_init() {
	$shared = array(
		'before_widget' => '<section id="%1$s" class="widget %2$s">',
		'after_widget'  => '</section>',
		'before_title'  => '<h2 class="widget-title">',
		'after_title'   => '</h2>',
	);

	register_sidebar( array_merge( $shared, array( 'id' => 'sidebar', 'name' => __( 'Right sidebar', 'pastel-magazine' ), 'description' => __( 'Stacks below the profile card. Good for the BGM player, categories and recent posts.', 'pastel-magazine' ) ) ) );
	register_sidebar( array_merge( $shared, array( 'id' => 'home-top', 'name' => __( 'Below hero (home)', 'pastel-magazine' ), 'description' => __( 'Shown as cards right under the hero banner. Good for notices or an intro.', 'pastel-magazine' ) ) ) );
	register_sidebar( array_merge( $shared, array( 'id' => 'footer-1', 'name' => __( 'Footer column 1', 'pastel-magazine' ) ) ) );
	register_sidebar( array_merge( $shared, array( 'id' => 'footer-2', 'name' => __( 'Footer column 2', 'pastel-magazine' ) ) ) );
	register_sidebar( array_merge( $shared, array( 'id' => 'footer-3', 'name' => __( 'Footer column 3', 'pastel-magazine' ) ) ) );

	register_widget( 'MT_BGM_Widget' );
}
add_action( 'widgets_init', 'mt_widgets_init' );

/* ------------------------------------------------------------------
 * Styles and scripts
 * ---------------------------------------------------------------- */
function mt_enqueue_assets() {
	wp_enqueue_style( 'pretendard', 'https://cdn.jsdelivr.net/gh/orioncactus/pretendard@v1.3.9/dist/web/static/pretendard.min.css', array(), null );
	wp_enqueue_style( 'pastel-magazine', get_stylesheet_uri(), array( 'pretendard' ), MT_VERSION );

	wp_register_script( 'pastel-magazine', false, array(), MT_VERSION, true );
	wp_enqueue_script( 'pastel-magazine' );
	wp_add_inline_script( 'pastel-magazine', mt_theme_script() );

	if ( is_active_widget( false, false, 'mt_bgm', true ) ) {
		wp_register_script( 'pastel-magazine-bgm', false, array(), MT_VERSION, true );
		wp_enqueue_script( 'pastel-magazine-bgm' );
		wp_add_inline_script( 'pastel-magazine-bgm', mt_bgm_script() );
	}

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'mt_enqueue_assets' );

function mt_early_theme_script() {
	wp_print_inline_script_tag( "(function(){try{if(localStorage.getItem('mt-theme')==='dark'){document.documentElement.setAttribute('data-theme','dark');}}catch(e){}})();" );
}
add_action( 'wp_head', 'mt_early_theme_script', 1 );

function mt_theme_script() {
	return <<<'JS'
(function () {
	var root = document.documentElement;
	var toggles = document.querySelectorAll('[data-mt-theme-toggle]');
	function syncPressed() {
		var dark = root.getAttribute('data-theme') === 'dark';
		toggles.forEach(function (t) { t.setAttribute('aria-pressed', dark ? 'true' : 'false'); });
	}
	syncPressed();
	document.addEventListener('click', function (e) {
		if (e.target.closest('[data-mt-theme-toggle]')) {
			var dark = root.getAttribute('data-theme') !== 'dark';
			if (dark) { root.setAttribute('data-theme', 'dark'); } else { root.removeAttribute('data-theme'); }
			try { localStorage.setItem('mt-theme', dark ? 'dark' : 'light'); } catch (err) {}
			syncPressed();
		}
		if (e.target.closest('[data-mt-top]')) {
			e.preventDefault();
			window.scrollTo({ top: 0, behavior: 'smooth' });
		}
	});
	var topBtn = document.querySelector('.mt-totop');
	var ticking = false;
	function update() {
		if (topBtn) { topBtn.classList.toggle('is-visible', (window.scrollY || 0) > 500); }
		ticking = false;
	}
	window.addEventListener('scroll', function () {
		if (!ticking) { ticking = true; window.requestAnimationFrame(update); }
	}, { passive: true });
	update();
})();
JS;
}

/**
  * BGM player using the YouTube IFrame API. Remembers the track and position across pages.
 */
function mt_bgm_script() {
	return <<<'JS'
(function () {
	var app = document.querySelector('.mt-bgm__app');
	if (!app) { return; }
	var ids = [];
	try { ids = JSON.parse(app.getAttribute('data-mt-bgm') || '[]'); } catch (e) {}
	if (!ids.length) { return; }

	var KEY = 'mt-bgm';
	var saved = {};
	try { saved = JSON.parse(localStorage.getItem(KEY) || '{}'); } catch (e) {}
	var index = (typeof saved.i === 'number' && saved.i >= 0 && saved.i < ids.length) ? saved.i : 0;
	var titleEl = app.querySelector('.mt-bgm__title');
	var barEl = app.querySelector('.mt-bgm__bar span');
	var playBtn = app.querySelector('[data-bgm="play"]');
	var player = null;
	var ready = false;

	function isPlaying() { return ready && player.getPlayerState() === 1; }
	function setUi(on) {
		app.classList.toggle('is-playing', on);
		playBtn.setAttribute('aria-label', app.getAttribute(on ? 'data-label-pause' : 'data-label-play') || '');
	}
	function remember() {
		if (!ready) { return; }
		try { localStorage.setItem(KEY, JSON.stringify({ i: index, t: Math.floor(player.getCurrentTime() || 0), p: isPlaying() })); } catch (e) {}
	}
	function showTitle() {
		var d = player.getVideoData ? player.getVideoData() : null;
		if (d && d.title) { titleEl.textContent = d.title; }
	}
	function go(step) {
		index = (index + step + ids.length) % ids.length;
		player.loadVideoById({ videoId: ids[index], startSeconds: 0 });
	}
	function init() {
		player = new YT.Player(app.querySelector('.mt-bgm__player'), {
			host: 'https://www.youtube-nocookie.com',
			width: '100%',
			height: '100%',
			videoId: ids[index],
			playerVars: { start: saved.i === index ? (saved.t || 0) : 0, playsinline: 1, rel: 0 },
			events: {
				onReady: function () {
					ready = true;
					showTitle();
					if (saved.p) { player.playVideo(); }
				},
				onStateChange: function (e) {
					setUi(e.data === 1);
					if (e.data === 1) { showTitle(); }
					if (e.data === 0) { go(1); }
					remember();
				}
			}
		});
	}

	app.addEventListener('click', function (e) {
		var b = e.target.closest('[data-bgm]');
		if (!b || !ready) { return; }
		var act = b.getAttribute('data-bgm');
		if (act === 'play') { if (isPlaying()) { player.pauseVideo(); } else { player.playVideo(); } }
		if (act === 'prev') { go(-1); }
		if (act === 'next') { go(1); }
	});

	setInterval(function () {
		if (!ready) { return; }
		var dur = player.getDuration() || 0;
		barEl.style.width = (dur ? (player.getCurrentTime() / dur) * 100 : 0) + '%';
		remember();
	}, 1000);
	window.addEventListener('pagehide', remember);

	if (window.YT && window.YT.Player) {
		init();
	} else {
		var prev = window.onYouTubeIframeAPIReady;
		window.onYouTubeIframeAPIReady = function () {
			if (typeof prev === 'function') { prev(); }
			init();
		};
		var s = document.createElement('script');
		s.src = 'https://www.youtube.com/iframe_api';
		s.async = true;
		document.head.appendChild(s);
	}
})();
JS;
}

/**
  * Same font in the block editor
 */
function mt_editor_font() {
	if ( ! is_admin() ) {
		return;
	}
	wp_register_style( 'pastel-magazine-editor', false, array(), MT_VERSION );
	wp_enqueue_style( 'pastel-magazine-editor' );
	wp_add_inline_style(
			'pastel-magazine-editor',
		"@import url('https://cdn.jsdelivr.net/gh/orioncactus/pretendard@v1.3.9/dist/web/static/pretendard.min.css');"
			. ".editor-styles-wrapper{font-family:'Pretendard',sans-serif;font-size:16.5px;line-height:1.9;color:#2B3560;}"
			. ".editor-styles-wrapper h1,.editor-styles-wrapper h2,.editor-styles-wrapper h3,.editor-styles-wrapper h4{font-family:'Pretendard',sans-serif;color:#2B3560;}"
	);
}
add_action( 'enqueue_block_assets', 'mt_editor_font' );

/* ------------------------------------------------------------------
 * Posts per page: home = 1 feature + 8 cards, others = 10
 * ---------------------------------------------------------------- */
function mt_posts_per_page( $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}
	if ( $query->is_home() ) {
		$query->set( 'posts_per_page', 9 );
	} elseif ( $query->is_archive() || $query->is_search() ) {
		$query->set( 'posts_per_page', 10 );
	}
}
add_action( 'pre_get_posts', 'mt_posts_per_page' );

/* ------------------------------------------------------------------
 * Customizer
 * ---------------------------------------------------------------- */
function mt_defaults() {
	return array(
				'mt_title'           => __( 'Pastel Magazine', 'pastel-magazine' ),
		'mt_subtitle'        => __( 'Notes on the anime, games and stories I love', 'pastel-magazine' ),
		'mt_eyebrow'         => __( '✦ BLOG & MAGAZINE', 'pastel-magazine' ),
		'mt_hero_show'       => true,
		'mt_hero_everywhere' => false,
				'mt_hero_image'      => '',
		'mt_hero_y'          => 45,
		'mt_profile_show'    => true,
				'mt_profile_image'   => mt_asset( 'profile.svg' ),
		'mt_profile_name'    => __( 'Your Name', 'pastel-magazine' ),
		'mt_profile_text'    => __( "Write a short intro here.\nTwo lines look best.", 'pastel-magazine' ),
		'mt_authorbox_show'  => true,
		'mt_author_text'     => __( 'I write about what I like and keep each post up to date. If something changes, I edit the post and show the updated date at the top.', 'pastel-magazine' ),
		'mt_contact_url'     => '',
		'mt_side_left'       => '',
		'mt_side_right'      => '',
		'mt_footer_text'     => '',
	);
}

function mt_opt( $key ) {
	$defaults = mt_defaults();
	return get_theme_mod( $key, isset( $defaults[ $key ] ) ? $defaults[ $key ] : '' );
}

function mt_sanitize_bool( $value ) {
	return (bool) $value;
}

function mt_sanitize_percent( $value ) {
	return max( 0, min( 100, absint( $value ) ) );
}

function mt_customize_register( $wp_customize ) {
	$defaults = mt_defaults();

	$wp_customize->add_section( 'mt_section', array( 'title' => __( 'Pastel Magazine Theme', 'pastel-magazine' ), 'priority' => 30 ) );

	$fields = array(
				'mt_title'           => array( __( 'Site title (shown in the hero)', 'pastel-magazine' ), 'text', 'sanitize_text_field' ),
		'mt_subtitle'        => array( __( 'Subtitle', 'pastel-magazine' ), 'text', 'sanitize_text_field' ),
		'mt_eyebrow'         => array( __( 'Small text above the title (empty = hidden)', 'pastel-magazine' ), 'text', 'sanitize_text_field' ),
		'mt_hero_show'       => array( __( 'Show hero banner', 'pastel-magazine' ), 'checkbox', 'mt_sanitize_bool' ),
		'mt_hero_everywhere' => array( __( 'Show hero on every page (off = home only)', 'pastel-magazine' ), 'checkbox', 'mt_sanitize_bool' ),
		'mt_hero_y'          => array( __( 'Hero image vertical position (0 = top, 100 = bottom)', 'pastel-magazine' ), 'number', 'mt_sanitize_percent' ),
		'mt_profile_show'    => array( __( 'Show profile card in the sidebar', 'pastel-magazine' ), 'checkbox', 'mt_sanitize_bool' ),
		'mt_profile_name'    => array( __( 'Profile name', 'pastel-magazine' ), 'text', 'sanitize_text_field' ),
		'mt_profile_text'    => array( __( 'Profile text', 'pastel-magazine' ), 'textarea', 'sanitize_textarea_field' ),
		'mt_authorbox_show'  => array( __( 'Show author box under posts', 'pastel-magazine' ), 'checkbox', 'mt_sanitize_bool' ),
		'mt_author_text'     => array( __( 'Author box text', 'pastel-magazine' ), 'textarea', 'sanitize_textarea_field' ),
		'mt_contact_url'     => array( __( 'Contact page URL (empty = no "Report a mistake" link)', 'pastel-magazine' ), 'url', 'esc_url_raw' ),
		'mt_footer_text'     => array( __( 'Footer text (empty = automatic copyright line)', 'pastel-magazine' ), 'text', 'sanitize_text_field' ),
	);
	foreach ( $fields as $id => $f ) {
		$wp_customize->add_setting( $id, array( 'default' => $defaults[ $id ], 'sanitize_callback' => $f[2] ) );
		$wp_customize->add_control( $id, array( 'label' => $f[0], 'section' => 'mt_section', 'type' => $f[1] ) );
	}

	$images = array(
				'mt_hero_image'    => __( 'Hero image (landscape, 1920x800 or larger; empty = pastel gradient)', 'pastel-magazine' ),
		'mt_profile_image' => __( 'Profile picture (square)', 'pastel-magazine' ),
		'mt_side_left'     => __( 'Left side decoration (optional, tall transparent PNG; wide screens only)', 'pastel-magazine' ),
		'mt_side_right'    => __( 'Right side decoration (optional, tall transparent PNG; wide screens only)', 'pastel-magazine' ),
	);
	foreach ( $images as $id => $label ) {
		$wp_customize->add_setting( $id, array( 'default' => $defaults[ $id ], 'sanitize_callback' => 'esc_url_raw' ) );
		$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, $id, array( 'label' => $label, 'section' => 'mt_section' ) ) );
	}
}
add_action( 'customize_register', 'mt_customize_register' );

/* ------------------------------------------------------------------
 * Template helpers
 * ---------------------------------------------------------------- */
function mt_icon( $name ) {
	$paths = array(
		'search' => '<circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>',
		'moon'   => '<path d="M20 14.5A8 8 0 1 1 9.5 4a6.5 6.5 0 0 0 10.5 10.5z"/>',
		'up'     => '<path d="m6 14 6-6 6 6"/>',
		'arrow'  => '<path d="M5 12h14"/><path d="m13 6 6 6-6 6"/>',
		'play'   => '<path d="M8 5.5v13l10.5-6.5z" fill="currentColor" stroke="none"/>',
		'pause'  => '<path d="M8.5 5v14M15.5 5v14"/>',
		'prev'   => '<path d="M18 6 9 12l9 6z" fill="currentColor" stroke="none"/><path d="M6 6v12"/>',
		'next'   => '<path d="m6 6 9 6-9 6z" fill="currentColor" stroke="none"/><path d="M18 6v12"/>',
	);
	if ( ! isset( $paths[ $name ] ) ) {
		return '';
	}
	return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $paths[ $name ] . '</svg>';
}

function mt_pill_class( $term_id ) {
	$variants = array( 'mt-pill', 'mt-pill mt-pill--lav', 'mt-pill mt-pill--teal', 'mt-pill mt-pill--gold' );
	return $variants[ absint( $term_id ) % 4 ];
}

function mt_pill( $post_id = null ) {
	if ( is_sticky( $post_id ) ) {
		return '<span class="mt-pill mt-pill--hot">' . esc_html__( 'Featured', 'pastel-magazine' ) . '</span>';
	}
	$cats = get_the_category( $post_id );
	if ( empty( $cats ) ) {
		return '<span class="mt-pill">' . esc_html__( 'Post', 'pastel-magazine' ) . '</span>';
	}
	return '<span class="' . esc_attr( mt_pill_class( $cats[0]->term_id ) ) . '">' . esc_html( $cats[0]->name ) . '</span>';
}

function mt_hero_visible() {
	if ( ! mt_opt( 'mt_hero_show' ) ) {
		return false;
	}
	return mt_opt( 'mt_hero_everywhere' ) || is_front_page() || is_home();
}

function mt_reading_minutes() {
		$length = mb_strlen( wp_strip_all_tags( get_the_content() ) );
	// Characters read per minute: 1000 for English, translators adjust (Korean: 600).
	$per_minute = max( 1, (int) _x( '1000', 'characters read per minute', 'pastel-magazine' ) );
	return max( 1, (int) ceil( $length / $per_minute ) );
}

function mt_profile_stats() {
	$posts    = wp_count_posts();
	$cats     = wp_count_terms( array( 'taxonomy' => 'category', 'hide_empty' => true ) );
	$comments = wp_count_comments();
	return array(
				__( 'Posts', 'pastel-magazine' )      => isset( $posts->publish ) ? (int) $posts->publish : 0,
		__( 'Categories', 'pastel-magazine' ) => is_wp_error( $cats ) ? 0 : (int) $cats,
		__( 'Comments', 'pastel-magazine' )   => isset( $comments->approved ) ? (int) $comments->approved : 0,
	);
}

function mt_search_form( $form ) {
	static $count = 0;
	$count++;
	$id = 'mt-search-' . $count;
	return '<form role="search" method="get" class="mt-search" action="' . esc_url( home_url( '/' ) ) . '">'
		. '<label class="screen-reader-text" for="' . esc_attr( $id ) . '">' . esc_html__( 'Search', 'pastel-magazine' ) . '</label>'
		. '<input type="search" id="' . esc_attr( $id ) . '" class="mt-search__input" name="s" placeholder="' . esc_attr__( 'Search…', 'pastel-magazine' ) . '" value="' . esc_attr( get_search_query() ) . '">'
		. '<button type="submit" class="mt-search__btn" aria-label="' . esc_attr__( 'Search', 'pastel-magazine' ) . '">' . mt_icon( 'search' ) . '</button>'
		. '</form>';
}
add_filter( 'get_search_form', 'mt_search_form' );

function mt_menu_fallback() {
	echo '<ul>';
	echo '<li><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'pastel-magazine' ) . '</a></li>';
	$cats = get_categories( array( 'orderby' => 'count', 'order' => 'DESC', 'number' => 5, 'parent' => 0 ) );
	foreach ( $cats as $cat ) {
		echo '<li><a href="' . esc_url( get_category_link( $cat->term_id ) ) . '">' . esc_html( $cat->name ) . '</a></li>';
	}
	echo '</ul>';
}

function mt_comments() {
	if ( post_password_required() ) {
		return;
	}
	$count = (int) get_comments_number();
	if ( ! comments_open() && 0 === $count ) {
		return;
	}
	echo '<section class="mt-comments" id="comments">';
	if ( $count > 0 ) {
		echo '<h2 class="mt-heading">' . esc_html( sprintf( __( 'Comments %s', 'pastel-magazine' ), number_format_i18n( $count ) ) ) . '</h2>';
		echo '<ol class="comment-list">';
		wp_list_comments(
			array( 'style' => 'ol', 'short_ping' => true, 'avatar_size' => 32 ),
			get_comments( array( 'post_id' => get_the_ID(), 'status' => 'approve', 'order' => 'ASC' ) )
		);
		echo '</ol>';
	}
	if ( comments_open() ) {
		comment_form( array( 'title_reply' => __( 'Leave a comment', 'pastel-magazine' ), 'class_submit' => 'submit', 'label_submit' => __( 'Submit', 'pastel-magazine' ) ) );
	}
	echo '</section>';
}

/* ------------------------------------------------------------------
 * YouTube URL to video ID
 * ---------------------------------------------------------------- */
function mt_youtube_ids( $text ) {
	$ids = array();
	foreach ( preg_split( '/[\r\n,]+/', (string) $text ) as $line ) {
		$line = trim( $line );
		if ( '' === $line ) {
			continue;
		}
		if ( preg_match( '~(?:youtu\.be/|[?&]v=|/embed/|/shorts/|/live/)([A-Za-z0-9_-]{11})~', $line, $m ) ) {
			$ids[] = $m[1];
		} elseif ( preg_match( '~^[A-Za-z0-9_-]{11}$~', $line ) ) {
			$ids[] = $line;
		}
	}
	return array_values( array_unique( $ids ) );
}

/* ------------------------------------------------------------------
 * BGM widget
 * ---------------------------------------------------------------- */
class MT_BGM_Widget extends WP_Widget {

	public function __construct() {
		parent::__construct(
			'mt_bgm',
							__( 'BGM Player (YouTube)', 'pastel-magazine' ),
			array(
				'classname'   => 'mt-bgm',
				'description' => __( 'Add one YouTube URL per line and it plays in the sidebar. Remembers the track and position across pages.', 'pastel-magazine' ),
			)
		);
	}

	public function widget( $args, $instance ) {
		$ids = mt_youtube_ids( isset( $instance['urls'] ) ? $instance['urls'] : '' );
		if ( empty( $ids ) ) {
			return;
		}
		$title = ! empty( $instance['title'] ) ? $instance['title'] : 'BGM';

		echo $args['before_widget']; // phpcs:ignore WordPress.Security.EscapeOutput -- wrapper defined by the theme
		echo $args['before_title'] . esc_html( apply_filters( 'widget_title', $title, $instance, $this->id_base ) ) . $args['after_title']; // phpcs:ignore
		?>
		<div class="mt-bgm__app<?php echo empty( $instance['compact'] ) ? '' : ' mt-bgm__app--compact'; ?>" data-mt-bgm="<?php echo esc_attr( wp_json_encode( $ids ) ); ?>" data-label-play="<?php esc_attr_e( 'Play', 'pastel-magazine' ); ?>" data-label-pause="<?php esc_attr_e( 'Pause', 'pastel-magazine' ); ?>">
			<div class="mt-bgm__screen"><div class="mt-bgm__player"></div></div>
			<div class="mt-bgm__now">
				<span class="mt-bgm__disc" aria-hidden="true"></span>
				<div><small>NOW PLAYING</small><strong class="mt-bgm__title"><?php esc_html_e( 'Press play', 'pastel-magazine' ); ?></strong></div>
			</div>
			<div class="mt-bgm__bar" aria-hidden="true"><span></span></div>
			<div class="mt-bgm__ctrl">
				<button type="button" class="mt-bgm__btn" data-bgm="prev" aria-label="<?php esc_attr_e( 'Previous track', 'pastel-magazine' ); ?>"><?php echo mt_icon( 'prev' ); // phpcs:ignore ?></button>
				<button type="button" class="mt-bgm__btn mt-bgm__btn--main" data-bgm="play" aria-label="<?php esc_attr_e( 'Play', 'pastel-magazine' ); ?>"><span class="mt-ico-play"><?php echo mt_icon( 'play' ); // phpcs:ignore ?></span><span class="mt-ico-pause"><?php echo mt_icon( 'pause' ); // phpcs:ignore ?></span></button>
				<button type="button" class="mt-bgm__btn" data-bgm="next" aria-label="<?php esc_attr_e( 'Next track', 'pastel-magazine' ); ?>"><?php echo mt_icon( 'next' ); // phpcs:ignore ?></button>
			</div>
		</div>
		<?php
		echo $args['after_widget']; // phpcs:ignore
	}

	public function form( $instance ) {
		$title = isset( $instance['title'] ) ? $instance['title'] : 'BGM';
		$urls  = isset( $instance['urls'] ) ? $instance['urls'] : '';
		?>
		<p>
			<label for="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>"><?php esc_html_e( 'Title', 'pastel-magazine' ); ?></label>
			<input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'title' ) ); ?>" type="text" value="<?php echo esc_attr( $title ); ?>">
		</p>
		<p>
			<label for="<?php echo esc_attr( $this->get_field_id( 'urls' ) ); ?>"><?php esc_html_e( 'YouTube URLs (one per line)', 'pastel-magazine' ); ?></label>
			<textarea class="widefat" rows="6" id="<?php echo esc_attr( $this->get_field_id( 'urls' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'urls' ) ); ?>" placeholder="https://www.youtube.com/watch?v=..."><?php echo esc_textarea( $urls ); ?></textarea>
		</p>
		<p>
			<input type="checkbox" id="<?php echo esc_attr( $this->get_field_id( 'compact' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'compact' ) ); ?>" value="1" <?php checked( ! empty( $instance['compact'] ) ); ?>>
			<label for="<?php echo esc_attr( $this->get_field_id( 'compact' ) ); ?>"><?php esc_html_e( 'Hide the video and show only the controls (not recommended by YouTube policy)', 'pastel-magazine' ); ?></label>
		</p>
		<?php
		return '';
	}

	public function update( $new_instance, $old_instance ) {
		return array(
			'title' => sanitize_text_field( isset( $new_instance['title'] ) ? $new_instance['title'] : '' ),
			'urls'    => sanitize_textarea_field( isset( $new_instance['urls'] ) ? $new_instance['urls'] : '' ),
			'compact' => ! empty( $new_instance['compact'] ),
		);
	}
}

/* Table of contents for posts with 3+ H2 headings: adds ids to the H2s and inserts the list after the first paragraph. */
function mt_toc( $content ) {
	if ( ! is_singular( 'post' ) || ! in_the_loop() || ! is_main_query() ) {
		return $content;
	}
	if ( preg_match_all( '/<h2([^>]*)>(.*?)<\/h2>/is', $content, $m, PREG_SET_ORDER ) < 3 ) {
		return $content;
	}
	$items = '';
	foreach ( $m as $i => $h ) {
		$id = 'sec-' . ( $i + 1 );
		if ( preg_match( '/\sid="([^"]+)"/', $h[1], $idm ) ) {
			$id = $idm[1];
		} else {
			$at = strpos( $content, $h[0] );
			if ( false !== $at ) {
				$content = substr_replace( $content, '<h2' . $h[1] . ' id="' . $id . '">' . $h[2] . '</h2>', $at, strlen( $h[0] ) );
			}
		}
		$items .= '<li><a href="#' . esc_attr( $id ) . '">' . esc_html( wp_strip_all_tags( $h[2] ) ) . '</a></li>';
	}
	$toc = '<nav class="mt-toc" aria-label="' . esc_attr__( 'Contents', 'pastel-magazine' ) . '"><details open><summary>' . esc_html__( 'Contents', 'pastel-magazine' ) . '</summary><ol>' . $items . '</ol></details></nav>';
		// Place after the first paragraph (only if it comes before the first H2).
	$pos = strpos( $content, '<h2' );
	$p_end = strpos( $content, '</p>' );
	if ( false !== $p_end && $p_end < $pos ) {
		$pos = $p_end + 4;
	}
	return substr( $content, 0, $pos ) . $toc . substr( $content, $pos );
}
add_filter( 'the_content', 'mt_toc', 20 );

/* ------------------------------------------------------------------
 * Meta description (skipped when a known SEO plugin is active)
 * ---------------------------------------------------------------- */
function mt_meta_description() {
	if ( defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' ) ) {
		return;
	}
	$text = is_singular() ? get_the_excerpt() : get_bloginfo( 'description' );
	$text = apply_filters( 'mt_meta_description', wp_trim_words( wp_strip_all_tags( (string) $text ), 30, '…' ) );
	if ( $text ) {
		echo '<meta name="description" content="' . esc_attr( $text ) . '">' . "\n";
	}
}
add_action( 'wp_head', 'mt_meta_description', 2 );
