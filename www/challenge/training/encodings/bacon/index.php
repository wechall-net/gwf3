<?php
require_once dirname(__DIR__, 3) . '/WCChallenge.php';
WCChallenge::run(__DIR__, array(), array(
	'render' => function($chall) {
		$hidden = bacon_prepare_hidden($chall, WCChallenge::$cryptoSolution);
		if (true === bacon_check_messages($chall, $hidden)) {
			echo GWF_Box::box(bacon_encode($chall, $hidden), $chall->trans('msg_title'));
		}
	},
));

function bacon_prepare_hidden(WC_Challenge $chall, $solution)
{
	$hidden = $chall->trans('hidden', array('solution' => $solution));
	$hidden = str_replace(' ', 'X', $hidden);
	$hidden = strtoupper($hidden) . 'XX';
	return $hidden;
}

function bacon_count_chars($s)
{
	$count = 0;
	$len = strlen($s);
	for ($i = 0; $i < $len; $i++) {
		$c = $s[$i];
		if (($c >= 'A' && $c <= 'Z') || ($c >= 'a' && $c <= 'z')) {
			$count++;
		}
	}
	return $count;
}

function bacon_check_messages(WC_Challenge $chall, $hidden)
{
	$chars = bacon_count_chars($hidden);
	$bits = $chars * 5;
	$avail = bacon_count_chars($chall->trans('message'));
	if ($bits > $avail) {
		echo GWF_HTML::error('Bacon', "The carrier message is too short: Need $bits bits and have only $avail available.", false);
		return false;
	}
	return true;
}

function bacon_encode(WC_Challenge $chall, $hidden)
{
	$message = strtolower($chall->trans('message'));
	$len = strlen($hidden);
	$pos = -1;
	$a = ord('A');
	for ($i = 0; $i < $len; $i++) {
		$c = ord($hidden[$i]);
		$bin = decbin($c - $a);
		$bin = sprintf('%05d', $bin);
		for ($j = 0; $j < 5; $j++) {
			$pos = bacon_next_pos($message, $pos);
			if ($bin[$j] === '1') {
				$message[$pos] = strtoupper($message[$pos]);
			}
		}
	}
	$pos++;
	$len = strlen($message);
	while ($pos < $len) {
		$message[$pos] = strtoupper($message[$pos]);
		$pos += 2;
	}
	return $message;
}

function bacon_next_pos($s, $pos)
{
	do {
		$pos++;
	} while (!bacon_is_letter($s[$pos]));
	return $pos;
}

function bacon_is_letter($c)
{
	return $c >= 'a' && $c <= 'z';
}
