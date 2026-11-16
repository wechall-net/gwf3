<?php
require_once dirname(__DIR__, 3) . '/WCChallenge.php';
WCChallenge::run(__DIR__, array(), array(
	'render' => function($chall) {
		$hidden = bacon2_prepare_hidden($chall, WCChallenge::$cryptoSolution);
		echo GWF_Box::box(bacon2_encode($chall, $hidden), $chall->trans('msg_title'));
	},
));

function bacon2_prepare_hidden(WC_Challenge $chall, $solution)
{
	$hidden = $chall->trans('hidden', array('solution' => $solution));
	$hidden = str_replace(' ', 'X', $hidden);
	$hidden = strtoupper($hidden); #.'XX';
	return $hidden;
}

function bacon2_to_stream($hidden)
{
	$back = '';
	$a = ord('A');
	$len = strlen($hidden);
	for ($i = 0; $i < $len; $i++) {
		$c = ord($hidden[$i]) - $a;
		$back .= sprintf('%05d', decbin($c));
	}
	return $back;
}

function bacon2_encode(WC_Challenge $chall, $hidden)
{
	$back = '';
	$message = strtolower($chall->trans('message'));
	$mlen = strlen($message);
	$hiddenstream = bacon2_to_stream($hidden);
	$slen = strlen($hiddenstream);
	$si = 0;
	$pos = 0;

	while ($si < $slen) {
		if ($pos >= $mlen) {
			return GWF_HTML::error('Bacon2', $chall->trans('err_carrier'), false);
		}

		# current char in carrier
		$curr = $message[$pos];
		if ($curr >= 'a' && $curr <= 'z') {
			# what char do we need
			switch ($hiddenstream[$si]) {
				case '0':
					if ($curr >= 'n') { # we need a 0 but fail
						$back .= $curr;
					} else {
						$back .= strtoupper($curr);
						$si++;
					}
					break;
				case '1':
					if ($curr >= 'n') { # we need a 1
						$back .= strtoupper($curr);
						$si++;
					} else {
						$back .= $curr;
					}
					break;
			}
		} else {
			$back .= $curr;
		}

		$pos++;
	}

	### 010101
	//	$j = 0;
	//	while ($pos < $mlen)
	//	{
	//		$curr = $message{$pos};
	//		if ($curr >= 'a' && $curr <= 'z')
	//		{
	//			if ($j === 0) {
	//				$back .= $curr;
	//				$j = 1;
	//			} else {
	//				$back .= strtoupper($curr);
	//				$j = 0;
	//			}
	//		}
	//		else {
	//			$back .= $curr;
	//		}
	//
	//		$pos++;
	//	}

	$back .= substr($message, $pos);

	return $back;
}
