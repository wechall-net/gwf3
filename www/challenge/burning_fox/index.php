<?php
require_once dirname(__DIR__).'/WCChallenge.php';
WCChallenge::run(__DIR__, array(), array(
    'render_after_intro' => function($translations) {
        return GWF_Box::box($translations['challenge_post_content_html'], $translations['disc_title']);
    },
));
