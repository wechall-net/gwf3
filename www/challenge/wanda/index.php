<?php
require_once dirname(__DIR__).'/WCChallenge.php';
WCChallenge::run(__DIR__, array(), array(
    'check' => function($answer) {
        if ($answer === null) {
            return null;
        }
        return strtoupper(md5($answer));
    },
));
