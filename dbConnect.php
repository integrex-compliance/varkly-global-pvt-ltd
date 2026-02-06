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
	// Varkly Web database credentials only
	$primaryUser = 'aitf-mcl';
	$primaryPass = 'aitfmcl';
	$fallbackUser = 'root';
	$fallbackPass = '';

	try {
		$db = new PDO($hostname, $primaryUser, $primaryPass);
		$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
		error_log('Varkly Web DB connection succeeded using aitf-mcl credentials.');
	} catch (Exception $e) {
		error_log('Varkly Web DB connection failed: ' . $e->getMessage());
		$db = null;
	}

	// Try fallback if the first attempt failed
	if (!$db) {
		try {
			$db = new PDO($hostname, $fallbackUser, $fallbackPass);
			$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
			error_log('Varkly Web DB fallback connection succeeded using root credentials.');
		} catch (Exception $e) {
			error_log('Varkly Web DB fallback connection failed: ' . $e->getMessage());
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