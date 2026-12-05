<?php
require_once dirname(__DIR__).'/WCChallenge.php';
WCChallenge::run(__DIR__, array(
    'challenge_post_content' => '<br/><img src="sudoku1.gif" />',
));
