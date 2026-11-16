<?php
require_once dirname(__DIR__, 3) . '/WCChallenge.php';
WCChallenge::run(__DIR__, array(), array(
	'render' => function() {
		require_once __DIR__ . '/gan.frm.htm';
	},
	'check' => function($answer) {
		if (isset($_POST['gan']) && checkGAN($_POST['gan'])) {
			return array('solved' => true);
		}
		return null;
	},
));
