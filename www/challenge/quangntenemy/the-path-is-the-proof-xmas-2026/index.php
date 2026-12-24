<?php
require_once dirname(__DIR__, 2) . '/WCChallenge.php';

$unlocked = static function () {
	return GWF_Session::getOrDefault('wc_xmas_2026_part2') === (string)GWF_Session::getUserID();
};

WCChallenge::run(__DIR__, array(), array(
	'before_header' => static function () use ($unlocked) {
		if (!isset($_GET['gift'])) {
			return;
		}
		header('Cache-Control: private, no-store');
		if (!$unlocked()) {
			http_response_code(403);
			exit;
		}
		$files = array(
			'story' => array('index2.html', 'text/html; charset=UTF-8'),
			'image' => array('wechall-xmas-2026-p2.jpg', 'image/jpeg'),
			'paths' => array('paths.json', 'application/json'),
		);
		$key = $_GET['gift'];
		if (!is_string($key) || !isset($files[$key])) {
			http_response_code(404);
			exit;
		}
		list($name, $type) = $files[$key];
		if ($key === 'paths') {
			header('Content-Disposition: attachment; filename="paths.json"');
		}
		header('Content-Type: ' . $type);
		readfile(__DIR__ . '/part2/' . $name);
		exit;
	},
	'solution' => static function ($chall, $answer) use ($unlocked) {
		$digest = hash('sha512', $answer);
		if ($unlocked()) {
			return hash_equals('f11da4ce1b03f7404f6c84a0f6ef2d2ccbd1f1c54805ba1ec4fe9c9dad0be662fd11881a64ca1c25f50dfc59256bf3a20e896756204f31b31a4961fa94f552a5', $digest);
		}
		if (!hash_equals('21209ecc23cb503eb7af303afe46ca5d12048272dd317e8388af81062dcd2458a0bdd14e34c06d1aa0e739c4ea2472969ce1c24ac5278047d1618376503a86f0', $digest)) {
			return false;
		}
		GWF_Session::set('wc_xmas_2026_part2', (string)GWF_Session::getUserID());
		return array('continue' => true);
	},
	'render' => static function ($chall) use ($unlocked) {
		echo GWF_Box::box($chall->trans($unlocked() ? 'second' : 'first'), $chall->trans('title'));
	},
));
