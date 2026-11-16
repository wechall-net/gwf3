<?php
require_once dirname(__DIR__, 2) . '/WCChallenge.php';
WCChallenge::install(__DIR__, function() {
	if (false === rubikInstall()) {
		die('DB Error!');
	}
});

function rubikInstall()
{
	$db = gdo_db();
	$query =
		"CREATE TABLE IF NOT EXISTS rubik (" .
		"sessid INT(11) UNSIGNED PRIMARY KEY NOT NULL, " .
		"cube CHAR(54) CHARACTER SET ascii COLLATE ascii_general_ci NOT NULL, " .
		"moves INT(11) UNSIGNED NOT NULL DEFAULT 0, " .
		"level INT(11) UNSIGNED NOT NULL DEFAULT 0 " .
		") ENGINE=myISAM";
	return $db->queryWrite($query);
}
