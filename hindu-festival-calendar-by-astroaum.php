<?php
/**
 * Plugin Name:       Hindu Festival Calendar by AstroAum
 * Plugin URI:        https://www.astroaum.in/widgets
 * Description:       Show the coming Hindu festivals, today's panchang, Rahu Kaal or Choghadiya for your city — on the days your own city keeps them, worked out from its own sunrise. Shortcodes and a widget.
 * Version:           1.0.0
 * Requires at least: 5.8
 * Requires PHP:      7.4
 * Author:            AstroAum
 * Author URI:        https://www.astroaum.in
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       hindu-festival-calendar-by-astroaum
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'ASTROAUM_HF_BASE', 'https://www.astroaum.in' );

/**
 * The boxes the plugin can show: their path on astroaum.in, height and whether they come in Hindi too.
 *
 * @return array<string, array{path: string, height: int, lang: bool, label: string}>
 */
function astroaum_hf_kinds() {
	return array(
		'festivals'  => array( 'path' => '/embed/festivals/%2$s', 'height' => 470, 'lang' => false, 'label' => __( 'Coming Hindu festivals', 'hindu-festival-calendar-by-astroaum' ) ),
		'panchang'   => array( 'path' => '/embed/panchang/%1$s/%2$s', 'height' => 470, 'lang' => true, 'label' => __( "Today's panchang", 'hindu-festival-calendar-by-astroaum' ) ),
		'rahu-kaal'  => array( 'path' => '/embed/rahu-kaal/%1$s/%2$s', 'height' => 430, 'lang' => true, 'label' => __( 'Rahu Kaal today', 'hindu-festival-calendar-by-astroaum' ) ),
		'choghadiya' => array( 'path' => '/embed/choghadiya/%1$s/%2$s', 'height' => 470, 'lang' => true, 'label' => __( 'Choghadiya today', 'hindu-festival-calendar-by-astroaum' ) ),
	);
}

/**
 * One box as HTML: the frame, and — only when the site owner has turned it on — a small credit line.
 *
 * @param string $kind festivals | panchang | rahu-kaal | choghadiya.
 * @param string $city The city's slug on astroaum.in (new-york, delhi, london …).
 * @param string $lang en | hi.
 * @return string
 */
function astroaum_hf_box( $kind, $city, $lang ) {
	$kinds = astroaum_hf_kinds();
	if ( ! isset( $kinds[ $kind ] ) ) {
		return '';
	}
	$k    = $kinds[ $kind ];
	$city = sanitize_title( $city );
	$lang = ( 'hi' === $lang ) ? 'hi' : 'en';
	if ( '' === $city ) {
		return '';
	}
	wp_enqueue_script( 'astroaum-hf-fit' );
	$src  = ASTROAUM_HF_BASE . sprintf( $k['path'], $lang, $city );
	$html = sprintf(
		'<iframe class="astroaum-hf-frame" src="%1$s" title="%2$s" width="360" height="%3$d" style="border:0;width:100%%;max-width:380px" loading="lazy"></iframe>',
		esc_url( $src ),
		esc_attr( $k['label'] ),
		(int) $k['height']
	);
	if ( get_option( 'astroaum_hf_credit', false ) ) {
		$html .= sprintf(
			'<p class="astroaum-hf-credit" style="margin:4px 0 12px;font-size:12px">%1$s <a href="%2$s">AstroAum</a></p>',
			esc_html__( 'Dates by', 'hindu-festival-calendar-by-astroaum' ),
			esc_url( ASTROAUM_HF_BASE . '/hindu-festivals-2027' )
		);
	}
	return '<div class="astroaum-hf">' . $html . '</div>';
}

/**
 * The few lines that size each frame to its content (the box posts its height; only astroaum.in is listened to).
 */
function astroaum_hf_register_script() {
	wp_register_script( 'astroaum-hf-fit', false, array(), '1.0.0', true );
	wp_add_inline_script(
		'astroaum-hf-fit',
		"window.addEventListener('message',function(e){if(e.origin!=='" . ASTROAUM_HF_BASE . "'||!e.data||!e.data.aaWidgetHeight)return;document.querySelectorAll('iframe.astroaum-hf-frame').forEach(function(f){if(f.contentWindow===e.source)f.style.height=e.data.aaWidgetHeight+'px';});});"
	);
}
add_action( 'wp_enqueue_scripts', 'astroaum_hf_register_script' );

/**
 * Shortcodes: [hindu_festivals city="new-york"], [aaj_ka_panchang city="delhi" lang="hi"],
 * [rahu_kaal city="london"], [choghadiya city="mumbai" lang="hi"].
 */
function astroaum_hf_register_shortcodes() {
	$codes = array(
		'hindu_festivals' => array( 'festivals', 'new-york' ),
		'aaj_ka_panchang' => array( 'panchang', 'delhi' ),
		'rahu_kaal'       => array( 'rahu-kaal', 'delhi' ),
		'choghadiya'      => array( 'choghadiya', 'delhi' ),
	);
	foreach ( $codes as $tag => $def ) {
		add_shortcode(
			$tag,
			function ( $atts ) use ( $def, $tag ) {
				$a = shortcode_atts( array( 'city' => $def[1], 'lang' => 'en' ), $atts, $tag );
				return astroaum_hf_box( $def[0], $a['city'], $a['lang'] );
			}
		);
	}
}
add_action( 'init', 'astroaum_hf_register_shortcodes' );

/**
 * The widget, for sidebars and footers.
 */
class AstroAum_HF_Widget extends WP_Widget {

	public function __construct() {
		parent::__construct(
			'astroaum_hf_widget',
			__( 'Hindu Festival Calendar (AstroAum)', 'hindu-festival-calendar-by-astroaum' ),
			array( 'description' => __( 'Coming Hindu festivals, panchang, Rahu Kaal or Choghadiya for a city.', 'hindu-festival-calendar-by-astroaum' ) )
		);
	}

	public function widget( $args, $instance ) {
		$kind = isset( $instance['kind'] ) ? $instance['kind'] : 'festivals';
		$city = isset( $instance['city'] ) ? $instance['city'] : 'new-york';
		$lang = isset( $instance['lang'] ) ? $instance['lang'] : 'en';
		echo $args['before_widget']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- theme markup.
		if ( ! empty( $instance['title'] ) ) {
			echo $args['before_title'] . esc_html( $instance['title'] ) . $args['after_title']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- theme markup.
		}
		echo astroaum_hf_box( $kind, $city, $lang ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in astroaum_hf_box().
		echo $args['after_widget']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- theme markup.
	}

	public function form( $instance ) {
		$title = isset( $instance['title'] ) ? $instance['title'] : '';
		$kind  = isset( $instance['kind'] ) ? $instance['kind'] : 'festivals';
		$city  = isset( $instance['city'] ) ? $instance['city'] : 'new-york';
		$lang  = isset( $instance['lang'] ) ? $instance['lang'] : 'en';
		?>
		<p>
			<label for="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>"><?php esc_html_e( 'Title (optional):', 'hindu-festival-calendar-by-astroaum' ); ?></label>
			<input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'title' ) ); ?>" type="text" value="<?php echo esc_attr( $title ); ?>">
		</p>
		<p>
			<label for="<?php echo esc_attr( $this->get_field_id( 'kind' ) ); ?>"><?php esc_html_e( 'Show:', 'hindu-festival-calendar-by-astroaum' ); ?></label>
			<select class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'kind' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'kind' ) ); ?>">
				<?php foreach ( astroaum_hf_kinds() as $key => $k ) : ?>
					<option value="<?php echo esc_attr( $key ); ?>" <?php selected( $kind, $key ); ?>><?php echo esc_html( $k['label'] ); ?></option>
				<?php endforeach; ?>
			</select>
		</p>
		<p>
			<label for="<?php echo esc_attr( $this->get_field_id( 'city' ) ); ?>"><?php esc_html_e( 'City (as in its astroaum.in address, e.g. new-york, toronto, london, sydney, delhi):', 'hindu-festival-calendar-by-astroaum' ); ?></label>
			<input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'city' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'city' ) ); ?>" type="text" value="<?php echo esc_attr( $city ); ?>">
		</p>
		<p>
			<label for="<?php echo esc_attr( $this->get_field_id( 'lang' ) ); ?>"><?php esc_html_e( 'Language (panchang, Rahu Kaal, Choghadiya):', 'hindu-festival-calendar-by-astroaum' ); ?></label>
			<select class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'lang' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'lang' ) ); ?>">
				<option value="en" <?php selected( $lang, 'en' ); ?>>English</option>
				<option value="hi" <?php selected( $lang, 'hi' ); ?>>हिंदी</option>
			</select>
		</p>
		<?php
		return '';
	}

	public function update( $new_instance, $old_instance ) {
		$kinds = astroaum_hf_kinds();
		$kind  = isset( $new_instance['kind'] ) ? sanitize_key( $new_instance['kind'] ) : 'festivals';
		return array(
			'title' => isset( $new_instance['title'] ) ? sanitize_text_field( $new_instance['title'] ) : '',
			'kind'  => isset( $kinds[ $kind ] ) ? $kind : 'festivals',
			'city'  => isset( $new_instance['city'] ) ? sanitize_title( $new_instance['city'] ) : 'new-york',
			'lang'  => ( isset( $new_instance['lang'] ) && 'hi' === $new_instance['lang'] ) ? 'hi' : 'en',
		);
	}
}

add_action(
	'widgets_init',
	function () {
		register_widget( 'AstroAum_HF_Widget' );
	}
);

/**
 * Settings → Hindu Festival Calendar: the credit line, off unless the site owner turns it on.
 */
function astroaum_hf_settings_init() {
	register_setting(
		'astroaum_hf',
		'astroaum_hf_credit',
		array(
			'type'              => 'boolean',
			'default'           => false,
			'sanitize_callback' => 'rest_sanitize_boolean',
		)
	);
}
add_action( 'admin_init', 'astroaum_hf_settings_init' );

function astroaum_hf_settings_menu() {
	add_options_page(
		__( 'Hindu Festival Calendar', 'hindu-festival-calendar-by-astroaum' ),
		__( 'Hindu Festival Calendar', 'hindu-festival-calendar-by-astroaum' ),
		'manage_options',
		'astroaum-hf',
		'astroaum_hf_settings_page'
	);
}
add_action( 'admin_menu', 'astroaum_hf_settings_menu' );

function astroaum_hf_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Hindu Festival Calendar', 'hindu-festival-calendar-by-astroaum' ); ?></h1>
		<p><?php esc_html_e( 'Add a box with a shortcode or the "Hindu Festival Calendar (AstroAum)" widget:', 'hindu-festival-calendar-by-astroaum' ); ?></p>
		<ul>
			<li><code>[hindu_festivals city="new-york"]</code> — <?php esc_html_e( 'the coming festivals, on the days your city keeps them', 'hindu-festival-calendar-by-astroaum' ); ?></li>
			<li><code>[aaj_ka_panchang city="delhi" lang="hi"]</code> — <?php esc_html_e( "today's panchang", 'hindu-festival-calendar-by-astroaum' ); ?></li>
			<li><code>[rahu_kaal city="london"]</code> — <?php esc_html_e( 'Rahu Kaal today', 'hindu-festival-calendar-by-astroaum' ); ?></li>
			<li><code>[choghadiya city="mumbai" lang="hi"]</code> — <?php esc_html_e( 'Choghadiya today', 'hindu-festival-calendar-by-astroaum' ); ?></li>
		</ul>
		<p><?php esc_html_e( 'The city is the last part of its page address on astroaum.in, for example new-york, toronto, london, sydney or delhi.', 'hindu-festival-calendar-by-astroaum' ); ?></p>
		<form method="post" action="options.php">
			<?php settings_fields( 'astroaum_hf' ); ?>
			<label>
				<input type="checkbox" name="astroaum_hf_credit" value="1" <?php checked( (bool) get_option( 'astroaum_hf_credit', false ) ); ?>>
				<?php esc_html_e( 'Show a small "Dates by AstroAum" line with a link under each box (off by default — thank you if you turn it on).', 'hindu-festival-calendar-by-astroaum' ); ?>
			</label>
			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}
