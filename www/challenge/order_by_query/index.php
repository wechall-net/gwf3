<?php
require_once dirname(__DIR__).'/WCChallenge.php';
require_once __DIR__.'/secrets.php';
WCChallenge::run(__DIR__, array(
), array(
    'render' => function($chall, $definition) {
        GWF_Debug::setMailOnError(false);
        require_once __DIR__.'/orderbyquery.include';
        if (false !== ($by = Common::getGet('by'))) {
            addslash2_sort($by, Common::getGet('dir', 'DESC'));
        }
    },
));
