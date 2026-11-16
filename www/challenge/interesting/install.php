<?php
require_once dirname(__DIR__) . '/WCChallenge.php';
WCChallenge::install(__DIR__, function() {
	$solutions = require __DIR__ . '/solution.php';
	$bunny = GWF_User::getByName('Easterbunny');
	if (false === $bunny) {
		die('Easterbunny not found!');
	}
	require_once GWF_CORE_PATH . 'module/Profile/GWF_ProfilePOI.php';
	$table = GDO::table('GWF_ProfilePOI');
	$bunnyId = $bunny->getID();
	if (!$table->deleteWhere('pp_uid=' . $bunnyId)) {
		die('DBERR1');
	}
	foreach ($solutions as $word => $latlon) {
		if (!$table->insertAssoc(array(
			'pp_id' => '0',
			'pp_uid' => $bunnyId,
			'pp_lat' => $latlon[0],
			'pp_lon' => $latlon[1],
			'pp_descr' => $word
		))) {
			die('DB ERROR!!!!');
		}
	}
	return implode('', array_keys($solutions));
});
