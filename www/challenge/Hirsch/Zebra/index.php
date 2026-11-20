<?php
require_once dirname(__DIR__, 2).'/WCChallenge.php';
WCChallenge::run(__DIR__, array(), array(
    'check' => function($answer, $chall) {
        if ($answer === null) {
            return null;
        }
        $eggs = array(
            'africa' => 'in Africa.',
            'zoo' => 'back in the Zoo.',
            'zebra' => 'a zebra.',
            'trunk' => 'in the trunk.',
            'city' => 'in New York.',
            'here' => 'right here, you found it! \\o/ ',
            'there' => 'right there, you found it! \\o/ ',
            'home' => 'returning home.',
            'hirsch' => 'a Hirsch in disguise.',
            'meme' => 'a Mammal.',
            'lol' => 'laughing.',
            'internet' => 'an internet. You won a Zebra ... and ... ',
        );

        $eggAnswer = strtolower($answer);
        foreach ($eggs as $egg => $txt)
        {
            if (strpos($eggAnswer, $egg) !== false)
            {
                echo GWF_HTML::message('Zebra', $chall->trans('msg_egg', array('location' => htmlspecialchars($txt))));
                return null;
            }
        }
        return $answer;
    },
    'render' => function($chall, $definition) {

        $title = $chall->trans('title');
        $path = 'zebra.png';
        $image = sprintf('<img src="%s" width="120" height="60" alt="%s" title="%s" style="padding-left:100px;" />', $path, $title, $title).PHP_EOL;
        echo '<div class="fl">'.GWF_Box::box(str_repeat(str_repeat('&nbsp;', 42).'<br/>', 4)).'</div>';
        echo '<div><br/>'.$image.'</div>';
        echo '<div class="cb"></div>';
    },
));
