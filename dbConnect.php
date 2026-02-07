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
	// GoDaddy Live Server Configuration
	$hostname = 'mysql:host=127.0.0.1;dbname=varkly-global;charset=utf8';
	// GoDaddy database credentials
	$primaryUser = 'varkly-global';
	$primaryPass = 'Varklyglobal77@';
	$fallbackUser = 'root';
	$fallbackPass = '';

	try {
		$db = new PDO($hostname, $primaryUser, $primaryPass);
		$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
		error_log('Varkly Web DB connection succeeded using GoDaddy credentials.');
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