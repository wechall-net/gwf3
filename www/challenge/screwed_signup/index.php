<?php
require_once dirname(__DIR__).'/WCChallenge.php';
WCChallenge::run(__DIR__, array(), array(
    'render_after_intro' => function($translations, $placeholders) {
        $links = '<div class="box box_c"><div style="margin: 4px;"><a href="'.$placeholders['register_file'].'">'.$translations['btn_register'].'</a></div><div style="margin: 4px;"><a href="'.$placeholders['login_file'].'">'.$translations['btn_login'].'</a></div></div>';
        return $links;
    },
));
