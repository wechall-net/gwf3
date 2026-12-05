<?php
require_once dirname(__DIR__).'/WCChallenge.php';

function britcoinChallenge()
{
    static $chall;
    if (!$chall) {
        $chall = WC_Challenge::dummyChallenge('Britcoin', 4, 'challenge/britcoin/index.php', false);
    }
    return $chall;
}

function britcoinPayload()
{
    require_once __DIR__.'/skein/skein_gwf3.php';
    $sess = GWF_User::isLoggedIn() ? GWF_User::getStaticOrGuest()->displayUsername() : GWF_Session::getSessID();
    return str_replace('@@participant@@', $sess, britcoinChallenge()->trans('payload'));
}

function britcoinNonceZero()
{
    return GWF_Skein::hashString(britcoinPayload());
}

function britcoinSolution(WC_Challenge $chall, $answer)
{
    $nonce_zero = britcoinNonceZero();
    $nonce = strtoupper($answer);
    if (!preg_match('#^[A-F0-9]{32}$#D', $nonce)) {
        return array('error' => $chall->trans('err_nonce_fmt'));
    }
    if (Common::startsWith(GWF_Skein::hashString($nonce_zero.$nonce), '00000000')) {
        return array('solved' => true);
    }
    return array(
        'continue' => true,
        'response' => GWF_HTML::message('Brithash', $chall->trans('msg_nice_nonce')),
    );
}

WCChallenge::run(__DIR__, array(
    'initial_block' => function() { return britcoinPayload(); },
    'nonce_zero' => function() { return britcoinNonceZero(); },
    'pow_prefix' => '00000000',
), array(
    'solution' => function($chall, $answer) {
        return britcoinSolution($chall, $answer);
    },
));
