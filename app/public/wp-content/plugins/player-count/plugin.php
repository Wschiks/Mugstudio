<?php
/**
 * Plugin Name: Player Count
 */

add_action( 'wp_body_open', 'player_count_test' );

function player_count_test() {
    echo '<h1>test456</h1>';
}