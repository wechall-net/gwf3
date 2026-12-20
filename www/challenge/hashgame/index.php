<?php
require_once dirname(__DIR__) . '/WCChallenge.php';
require_once __DIR__ . '/hg_wc3.php';
require_once __DIR__ . '/hg_wc4.php';
require_once __DIR__ . '/secrets.php';
list($list1, $list2) = hashgame_lists();

WCChallenge::run(__DIR__, array(
), array(
	'check' => function($answer, $chall) use ($list1, $list2) {
		return hashgame_check_answer($chall, $answer, $list1, $list2);
	},
	'render' => function($chall) use ($list1, $list2) {
		if (Common::getGetString('list') === 'wc3') {
			$content = GWF_Table::start();
			foreach ($list1 as $plaintext) {
				$content .= GWF_Table::rowStart();
				$content .= sprintf('<td style="font-family:monospace;">%s</td>', hashgame_wc3($plaintext));
				$content .= GWF_Table::rowEnd();
			}
			$content .= GWF_Table::end();
			echo GWF_Box::box($content, $chall->trans('tt_list_wc3', array('url' => 'index.php?algo=wc3&list=wc3')));
		} elseif (Common::getGetString('list') === 'wc4') {
			$content = GWF_Table::start();
			foreach ($list2 as $plaintext) {
				$content .= GWF_Table::rowStart();
				$content .= sprintf('<td style="font-family:monospace;">%s</td>', hashgame_wc4($plaintext));
				$content .= GWF_Table::rowEnd();
			}
			$content .= GWF_Table::end();
			echo GWF_Box::box($content, $chall->trans('tt_list_wc4', array('url' => 'index.php?algo=wc4&list=wc4')));
		}
	},
));
