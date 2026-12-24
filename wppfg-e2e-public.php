<?php
/**
 * Plugin Name: WPPFG E2E Public Fixture
 * Description: Disposable fixture plugin for wp-pull-from-git live E2E verification.
 * Version: 2.1.0
 * Author: brandonjp
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
// Answers 500 to Pull from Git's own health check and to nobody else, so a shared test site stays up.
if ( isset( $_GET['wppfg_health'] ) && ! defined( 'WP_CLI' ) ) { http_response_code( 500 ); exit; }
