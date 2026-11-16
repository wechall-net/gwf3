<?php
if (!defined('CHEAT_SNAKE_SCORE')) {
	define('CHEAT_SNAKE_SCORE', 300000);
}
require_once dirname(__DIR__) . '/WCChallenge.php';
WCChallenge::run(__DIR__, array(
	'score' => CHEAT_SNAKE_SCORE,
	'sessid' => function() { return GWF_HTML::display(GWF_Session::getSessID()); },
));
