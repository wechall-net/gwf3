<?php
require_once dirname(__DIR__, 2).'/WCChallenge.php';
WCChallenge::run(__DIR__, array(), array(
    'check' => function($answer, $chall) {
        if ($answer === null) {
            return null;
        }
        $hashed = sha1($answer);
        if ($hashed === '8ef7979c3c0dd8e4837994b099ca9f9d817b7662') {
            echo GWF_HTML::error($chall->getTitle(), $chall->trans('err_obvious'));
        }
        return $hashed;
    },
    'render' => function($chall) {
        if (isset($_GET['applet']))
        {
            echo '<applet code="qmine/MainApplet.class" archive="qmine-o.jar" width="665" height="570">'.PHP_EOL;
            echo '<param name="permissions" value="sandbox">'.PHP_EOL;
            echo '</applet>'.PHP_EOL;
        }
        else
        {
            echo '<div>'.GWF_HTML::anchor('index.php?applet=yesplease', $chall->trans('java')).'</div>';
        }
    },
));
