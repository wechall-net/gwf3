<?php
$signs = require __DIR__.'/signs.php';
$solution = require __DIR__.'/solution.php';
require_once dirname(__DIR__).'/WCChallenge.php';
WCChallenge::run(__DIR__, array(
    'signs' => $signs,
), array(
    'before_header' => function($chall) use ($solution) {
        if ((string)$chall->getID() === '0') {
            $chall->setSolution($solution);
        }
    },
    'check' => function($answer) {
        if ($answer === null) {
            return null;
        }
        for ($i = 0; $i < 3; $i++) {
            $answer = sha1($answer);
        }
        return $answer;
    },
));
