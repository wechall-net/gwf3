<?php
require_once dirname(__DIR__, 3).'/WCChallenge.php';
WCChallenge::run(__DIR__, array(), array(
    'render' => function($chall, $definition, $translations, $checkOutput, $cryptoSolution) {
        WC_CryptoChall::checkPlaintext($chall->trans('plaintext'), true, true);
        $pt = $chall->trans('plaintext', array('solution' => $cryptoSolution));
        $ct = '';
        if (strlen($pt) % 2)
            $pt .= 'X';
        for ($i = 0; $i < strlen($pt); $i += 2)
            $ct .= $pt[$i + 1].$pt[$i];
        echo GWF_Box::box(str_replace(' ', '&nbsp;', $ct));
    },
));
