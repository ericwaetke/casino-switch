<?php

use Kirby\Cms\Response;
use Kirby\Http\Request;

// Include helper functions
require_once __DIR__ . '/helpers.php';

Kirby::plugin('ericwaetke/open-switch', [
	'author' => 'Eric Wätke',
	'options' => [
		'apiKey' => 'default-api-key',
		'defaultState' => false
	],
	'api' => [
		'routes' => [
			[
				'pattern' => 'open-switch',
				'action'  => function () {
					return [
						'hello' => 'world'
					];
				}
			]
		]
	],
	'routes' => [
		[
			'pattern' => 'api/open-switch',
			'method' => 'GET',
			'action' => function () {
				// Get the current open state using the site method
				$state = site()->getOpenSwitchState();

				return Response::json([
					'success' => true,
					'data' => [
						'open' => $state,
						'timestamp' => time()
					]
				]);
			}
		],
		[
			'pattern' => 'api/open-switch',
			'method' => 'POST',
			'action' => function () {
				$request = new Request();
				$data = $request->data();

				// Validate the input
				if (!isset($data['open']) || !is_bool($data['open'])) {
					return Response::json([
						'success' => false,
						'error' => 'Invalid input. "open" must be a boolean value.'
					], 400);
				}

				$newState = $data['open'];

				try {
					// Save the state to site options
					site()->update([
						'openSwitchState' => $newState
					]);

					return Response::json([
						'success' => true,
						'data' => [
							'open' => $newState,
							'timestamp' => time(),
							'message' => 'Open state updated successfully'
						]
					]);
				} catch (Exception $e) {
					return Response::json([
						'success' => false,
						'error' => 'Failed to save state: ' . $e->getMessage()
					], 500);
				}
			}
		]
	],
	'siteMethods' => [
		'getOpenSwitchState' => function () {
			// Method to get the open switch state from anywhere in Kirby
			$defaultState = option('ericwaetke.open-switch.defaultState', false);
			$state = $this->option('openSwitchState', $defaultState);

			// Handle Kirby Field objects
			if (is_object($state) && method_exists($state, 'toBool')) {
				return $state->toBool();
			}

			// Handle string values
			if (is_string($state)) {
				return filter_var($state, FILTER_VALIDATE_BOOLEAN);
			}

			// Handle boolean values
			return (bool) $state;
		},
		'setOpenSwitchState' => function ($state) {
			// Method to set the open switch state from anywhere in Kirby
			if (!is_bool($state)) {
				throw new Exception('State must be a boolean value');
			}

			return $this->update([
				'openSwitchState' => $state
			]);
		}
	],
	'hooks' => [
		'site.update:after' => function ($newSite, $oldSite) {
			// Optional: Log state changes
			if ($newSite->option('openSwitchState') !== $oldSite->option('openSwitchState')) {
				kirby()->log([
					'level' => 'info',
					'message' => 'Open switch state changed to: ' . ($newSite->option('openSwitchState') ? 'true' : 'false')
				]);
			}
		}
	]
]);
