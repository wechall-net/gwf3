<?php
require_once dirname(__DIR__).'/WCChallenge.php';
require_once __DIR__.'/secrets.php';
WCChallenge::run(__DIR__, array(
    'hash' => function() {
        md5BrokenSolution();
        return GWF_Session::get('md5.broke.hash');
    },
), array(
    'solution' => function($chall) {
        return array(
            'solution' => md5BrokenSolution(),
            'success' => $chall->trans('success_msg'),
        );
    },
));
