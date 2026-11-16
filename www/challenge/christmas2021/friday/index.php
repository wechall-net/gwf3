<?php
require_once dirname(__DIR__, 2) . '/WCChallenge.php';
WCChallenge::run(__DIR__, array(), array(
	'render' => function($chall) {
		require __DIR__ . '/form.php';

		$form = new Black_Friday_Form();
		if (isset($_POST['satisfy'])) {
			if ($form->execute(Common::getPostString('url'), 'HTTP/1.1 202 BunnyAccepted')) {
				$chall->onChallengeSolved();
			} else {
				echo GWF_HTML::error('Friday', $chall->trans('err_friday'));
			}
		}
		echo $form->form()->templateY('Black Friday');
	},
));
