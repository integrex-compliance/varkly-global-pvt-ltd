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
	$hostname = 'mysql:host=localhost;dbname=varkly_web;charset=utf8';
	// Allow overriding credentials via env; fall back to the local db user, then root/no password for XAMPP
	$primaryUser = getenv('DB_USER') ?: 'varkly_web';
	$primaryPass = getenv('DB_PASS') ?: 'password';
	$fallbackUser = getenv('DB_FALLBACK_USER') ?: 'root';
	$fallbackPass = getenv('DB_FALLBACK_PASS') ?: '';

	try {
		$db = new PDO($hostname, $primaryUser, $primaryPass);
		$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
	} catch (Exception $e) {
		error_log('Primary DB connection failed: ' . $e->getMessage());
		$db = null;
	}

	// Try a safe fallback (common on XAMPP) if the first attempt failed
	if (!$db) {
		try {
			$db = new PDO($hostname, $fallbackUser, $fallbackPass);
			$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
			error_log('Fallback DB connection succeeded using root/empty or fallback credentials.');
		} catch (Exception $e) {
			error_log('Fallback DB connection failed: ' . $e->getMessage());
			$db = null;
		}
	}
}
catch(Exception $e)
{
	error_log($e->getMessage());
	$db = null;
// 	$e->getTraceAsString()	
}