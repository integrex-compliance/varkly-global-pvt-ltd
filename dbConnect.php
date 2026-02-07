<?php
//include_once 'site_header_end.php';

//try{
//$hostname='mysql:host=localhost;dbname=aitf;charset=utf8';
//$username='root';
//$password='';
//$db = new PDO($hostname,$username,$password);
//$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
////var_dump($db);
//}
//catch(Exception $e)
//{
//	echo  $e->getMessage();
//// 	$e->getTraceAsString()	
//}

try{
	// Live Server Configuration - Updated for proper access
	$hostname = 'mysql:host=127.0.0.1;dbname=varkly-global;charset=utf8';
	// Try multiple connection methods
	$connections = [
		['user' => 'varkly-global', 'pass' => 'Varklyglobal77@'],
		['user' => 'root', 'pass' => ''],
		['user' => 'varkly_global', 'pass' => 'Varklyglobal77@'],
		['user' => 'varklyglobal', 'pass' => 'Varklyglobal77@']
	];

	$db = null;
	foreach ($connections as $creds) {
		try {
			$db = new PDO($hostname, $creds['user'], $creds['pass']);
			$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
			error_log('DB connection succeeded with user: ' . $creds['user']);
			break;
		} catch (Exception $e) {
			error_log('DB connection failed with user ' . $creds['user'] . ': ' . $e->getMessage());
			continue;
		}
	}
	
	if (!$db) {
		error_log('All database connection attempts failed');
	}
}
catch(Exception $e)
{
	error_log($e->getMessage());
	$db = null;
// 	$e->getTraceAsString()	
}