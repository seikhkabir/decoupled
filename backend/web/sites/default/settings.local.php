<?php
	
	// Database configuration
	$databases['default']['default'] = [
		'database' => 'db',
		'username' => 'db',
		'password' => 'db',
		'host' => 'db',
		'port' => '3306',
		'driver' => 'mysql',
		'prefix' => '',
		'collation' => 'utf8mb4_general_ci',
	];
	
	// Development services
	$settings['container_yamls'][] = DRUPAL_ROOT . '/sites/development.services.yml';
	
	// Disable caching for development
	$settings['cache']['bins']['render'] = 'cache.backend.null';
	$settings['cache']['bins']['dynamic_page_cache'] = 'cache.backend.null';
	$settings['cache']['bins']['page'] = 'cache.backend.null';
	
	// Disable CSS/JS aggregation
	$config['system.performance']['css']['preprocess'] = FALSE;
	$config['system.performance']['js']['preprocess'] = FALSE;
	
	// Error reporting
	$config['system.logging']['error_level'] = 'verbose';
	
	// Trusted host patterns
	$settings['trusted_host_patterns'] = [
		'^headless-backend\.ddev\.site$',
		'^localhost$',
	];
	