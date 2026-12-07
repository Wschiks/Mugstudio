<?php
/**
 * Plugin Name: api plugin
 */

add_action( 'wp_body_open', 'api_plugin' );

function api_plugin() {
    $number = max( 1, (int) get_option( 'api_plugin_number', 1 ) );
    $response = wp_remote_get( "https://de1.api.radio-browser.info/json/stations/search?limit=$number&order=random&hidebroken=true" );
    $body = wp_remote_retrieve_body( $response );
    $data = json_decode( $body );

    foreach ( (array) $data as $station ) {
        echo '<p>' . esc_html( $station->name );

        if ( get_option( 'api_plugin_show_country' ) ) {
            echo ' (' . esc_html( $station->country ) . ')';
        }

        if ( get_option( 'api_plugin_show_player' ) ) {
            echo '<br><audio controls src="' . esc_url( $station->url_resolved ) . '"></audio>';
        }

        echo '</p>';
    }
}

add_action( 'admin_init', 'api_plugin_settings' );

function api_plugin_settings() {
    register_setting( 'api_plugin', 'api_plugin_show_country' );
    register_setting( 'api_plugin', 'api_plugin_show_player' );
    register_setting( 'api_plugin', 'api_plugin_number' );
}

add_action( 'admin_menu', 'api_plugin_menu' );

function api_plugin_menu() {
    add_options_page( 'API Plugin', 'API Plugin', 'manage_options', 'api-plugin', 'api_plugin_page' );
}

function api_plugin_page() { ?>
    <form method="post" action="options.php">
        <?php settings_fields( 'api_plugin' ); ?>
        <p><label><input type="checkbox" name="api_plugin_show_country" value="1" <?php checked( get_option( 'api_plugin_show_country' ), 1 ); ?>> Show country</label></p>
        <p><label><input type="checkbox" name="api_plugin_show_player" value="1" <?php checked( get_option( 'api_plugin_show_player' ), 1 ); ?>> Show player</label></p>
        <p>Number of stations: <input type="number" min="1" max="10" name="api_plugin_number" value="<?php echo esc_attr( get_option( 'api_plugin_number', 1 ) ); ?>"></p>
        <?php submit_button(); ?>
    </form>
<?php }