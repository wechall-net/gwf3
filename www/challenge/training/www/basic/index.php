<?php
require_once dirname(__DIR__, 3) . '/WCChallenge.php';

function trainingWWWBasicValues()
{
	$chall = WCChallenge::get();
	$user = GWF_User::getStaticOrGuest();
	$name = $user->getVar('user_name');
	$username = urlencode($name);
	$ip = $_SERVER['REMOTE_ADDR'];
	if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV6)) {
		$ip = "[$ip]";
	} elseif (!filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) {
		$ip = null;
	}
	$port = Common::getPostInt('port', 80);
	$content = $chall->transText('content', array('name' => $name));
	return array($name, $username, $ip, $port, $content);
}

// Load the challenge runtime before computing request-local placeholder values.
WCChallenge::load(__DIR__);
$data = trainingWWWBasicValues();
WCChallenge::run(__DIR__, array(
	'name' => htmlspecialchars($data[0], ENT_QUOTES, 'UTF-8'),
	'url' => htmlspecialchars(sprintf('http://%s:%d/%s/%s.html', $data[2], $data[3], $data[1], $data[1]), ENT_QUOTES, 'UTF-8'),
	'content' => htmlspecialchars($data[4], ENT_QUOTES, 'UTF-8'),
	'length' => strlen($data[4]),
), array(
	'request' => function($chall, $answer) {
		if (!isset($_POST['go'])) {
			return null;
		}
		$data = trainingWWWBasicValues();
		$url = sprintf('http://%s:%d/%s/%s.html', $data[2], $data[3], $data[1], $data[1]);
		$response = GWF_HTTP::getFromURL($url);
		if ($response === false) {
			echo GWF_HTML::error('WWW Basics', $chall->trans('err_file_not_found'));
			return array('handled' => true);
		}
		if ($response !== $data[4]) {
			$message = $chall->trans('err_wrong', array(
				'response_length' => strlen($response),
				'response' => $response,
				'content_length' => strlen($data[4]),
				'content' => $data[4],
			));
			echo GWF_HTML::error('WWW Basics', $message);
			return array('handled' => true);
		}
		return true;
	},
	'render' => function($chall) {
		$port = Common::getPostInt('port', 80);
		return '<div class="box box_c"><form action="index.php" method="post">' . PHP_EOL .
			'<div>' . $chall->trans('port') . ': <input type="text" name="port" size="5" value="' . htmlspecialchars($port, ENT_QUOTES, 'UTF-8') . '" /></div>' . PHP_EOL .
			'<div><input type="submit" name="go" value="' . $chall->trans('btn_go') . '" /></div>' . PHP_EOL .
			'</form></div>' . PHP_EOL;
	},
));
?>
