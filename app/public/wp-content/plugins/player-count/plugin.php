<?php
/**
 * Plugin Name: api plugin
 */

add_action( 'wp_body_open', 'api_plugin' );

function api_plugin() {
    $response = wp_remote_get("https://de1.api.radio-browser.info/json/stations/search?limit=1&order=random&hidebroken=true");
    $body = wp_remote_retrieve_body($response);
    $data = json_decode( $body );
    echo esc_html( $data[0]->name );
}
