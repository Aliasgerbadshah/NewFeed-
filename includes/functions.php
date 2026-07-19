<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once NP_AI_PLUGIN_DIR . 'includes/helpers.php';

function np_ai_logger() {

	static $logger = null;

	if ( null === $logger ) {

		$logger = new NP_AI_Logger();

	}

	return $logger;

}

function np_ai_database() {

	static $database = null;

	if ( null === $database ) {

		$database = np_ai_database();

	}

	return $database;

}

function np_ai_queue() {

	static $queue = null;

	if ( null === $queue ) {

		$queue = new NP_AI_Queue();

	}

	return $queue;

}