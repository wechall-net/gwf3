<?php
require_once dirname(__DIR__).'/WCChallenge.php';
require_once __DIR__.'/secrets.php';
WCChallenge::run(__DIR__, array(), array(
    'render' => function() {
        require_once __DIR__.'/gbook.include';
        if (false !== Common::getPost('sign')) {
            gbook_insertMessage(0, Common::getPost('message', ''));
        }
        elseif (false !== Common::getPost('clear')) {
            gbook_clear();
        }
        echo GWF_Box::box(gbook_display());
        echo GWF_Box::box(gbook_form());
    },
));
