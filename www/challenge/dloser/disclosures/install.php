<?php
require_once dirname(__DIR__, 2).'/WCChallenge.php';
WCChallenge::install(__DIR__, function() {
    require_once __DIR__.'/secrets.php';
    return dldc_install();
});
