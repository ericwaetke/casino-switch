<?php

use Kirby\Cms\Response;
use Kirby\Http\Request;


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
							'open' => $newState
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
		]
	],
]);
