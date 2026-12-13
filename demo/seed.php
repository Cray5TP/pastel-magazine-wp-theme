<?php
/**
 * Demo content for screenshots and measurements: 8 posts, 4 categories, tags, comments, hero image.
 * Run through demo/blueprint.json (WordPress Playground). Uses only the self-made images in demo/images.
 */
require_once ABSPATH . 'wp-admin/includes/taxonomy.php';
require_once ABSPATH . 'wp-admin/includes/image.php';
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/media.php';

function pm_demo_image( $file, $title ) {
	$uploads = wp_upload_dir();
	$dest    = $uploads['path'] . '/' . $file;
	copy( '/demo/images/' . $file, $dest );
	$id = wp_insert_attachment( array( 'post_mime_type' => 'image/jpeg', 'post_title' => $title, 'post_status' => 'inherit' ), $dest );
	wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $dest ) );
	return $id;
}

wp_delete_post( 1, true ); // default sample post
wp_delete_post( 2, true ); // default sample page
$cats = array();
foreach ( array( 'Anime', 'Games', 'Events', 'Guides' ) as $name ) {
	$cats[ $name ] = wp_create_category( $name );
}

$lorem = array(
	'Short paragraphs, a clear headline and one photo per idea keep a magazine layout easy to scan. This demo post only exists to show how the theme lays things out.',
	'Cards use a fixed image ratio, so a grid of posts stays tidy even when the photos have different sizes. Long titles wrap instead of pushing the column wider.',
	'The table of contents is built from the H2 headings. It appears after the first paragraph, and every heading gets an anchor id automatically.',
);
$body = function ( $n ) use ( $lorem ) {
	$h = array( 'What this post covers', 'Details worth checking', 'Quick checklist', 'Final notes', 'Where to go next' );
	$out = '<p>' . $lorem[0] . '</p>';
	for ( $i = 0; $i < $n; $i++ ) {
		$out .= '<h2>' . $h[ $i % 5 ] . '</h2><p>' . $lorem[ ( $i + 1 ) % 3 ] . '</p>';
		if ( 1 === $i ) {
			$out .= '<ul><li>Dates and prices come from the official page</li><li>Updated dates are shown when a post changes</li><li>Dark mode follows the toggle in the top bar</li></ul>';
		}
		if ( 2 === $i ) {
			$out .= '<table><thead><tr><th>Item</th><th>Value</th></tr></thead><tbody><tr><td>Layout</td><td>Magazine cards</td></tr><tr><td>Sidebar</td><td>Right</td></tr></tbody></table><blockquote><p>One stylesheet, no page builder.</p></blockquote>';
		}
	}
	return $out;
};

$posts = array(
	array( 'A Pastel Guide to Planning Your First Fan Event', 'Guides', array( 'planning', 'events' ), 1, 4 ),
	array( 'Ten Cozy Games for a Rainy Weekend', 'Games', array( 'cozy', 'indie' ), 2, 3 ),
	array( 'Spring Anime Season: What We Are Watching', 'Anime', array( 'seasonal' ), 3, 3 ),
	array( 'How to Read Event Rules Without Missing a Detail', 'Guides', array( 'planning' ), 4, 3 ),
	array( 'Concert Report: Night Sky Orchestra', 'Events', array( 'music', 'events' ), 5, 2 ),
	array( 'Soundtracks Worth Replaying', 'Anime', array( 'music' ), 6, 2 ),
	array( 'Budget Tips for Convention Season', 'Events', array( 'planning' ), 1, 2 ),
	array( 'Why Short Games Stay With Us', 'Games', array( 'indie' ), 2, 2 ),
);
$ids = array();
foreach ( $posts as $i => $p ) {
	$date = gmdate( 'Y-m-d H:i:s', strtotime( '-' . ( $i * 3 + 1 ) . ' days' ) );
	$id   = wp_insert_post( array(
		'post_title'    => $p[0],
		'post_content'  => $body( $p[4] + 1 ),
		'post_excerpt'  => 'A short summary of the post goes here. It is shown on the card and under the feature post title on the home page.',
		'post_status'   => 'publish',
		'post_date'     => $date,
		'post_category' => array( $cats[ $p[1] ] ),
		'tags_input'    => $p[2],
	) );
	set_post_thumbnail( $id, pm_demo_image( 'demo-' . $p[3] . '.jpg', $p[0] ) );
	$ids[] = $id;
}
// first post: modified after publish, so the "Updated" date shows
global $wpdb;
$wpdb->update( $wpdb->posts, array( 'post_modified' => gmdate( 'Y-m-d H:i:s' ), 'post_modified_gmt' => gmdate( 'Y-m-d H:i:s' ), 'post_date' => gmdate( 'Y-m-d H:i:s', strtotime( '-12 days' ) ), 'post_date_gmt' => gmdate( 'Y-m-d H:i:s', strtotime( '-12 days' ) ) ), array( 'ID' => $ids[0] ) );
stick_post( $ids[0] );
foreach ( array( 'Great checklist, thank you!', 'Nice layout, the cards are easy to scan.' ) as $c ) {
	wp_insert_comment( array( 'comment_post_ID' => $ids[0], 'comment_author' => 'Demo Reader', 'comment_author_email' => 'demo@example.com', 'comment_content' => $c, 'comment_approved' => 1 ) );
}

update_option( 'blogname', 'Pastel Magazine' );
update_option( 'blogdescription', 'Demo site' );
set_theme_mod( 'mt_hero_image', wp_get_attachment_url( pm_demo_image( 'demo-7.jpg', 'Hero' ) ) );
set_theme_mod( 'mt_contact_url', home_url( '/contact/' ) );
wp_insert_post( array( 'post_type' => 'page', 'post_title' => 'About', 'post_content' => '<p>Demo page.</p>', 'post_status' => 'publish' ) );
echo 'seeded ' . count( $ids ) . " posts\n";
