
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
	$envHost = getenv('DB_HOST');
	$envName = getenv('DB_NAME');
	$envUser = getenv('DB_USER');
	$envPass = getenv('DB_PASS');

	$hosts = array_values(array_filter([$envHost, 'localhost', '127.0.0.1']));
	$dbNames = array_values(array_filter([$envName, 'varkly_web', 'varkly_global', 'varkly-global']));
	$credentials = [];

	if ($envUser !== false && $envUser !== '') {
		$credentials[] = ['user' => $envUser, 'pass' => ($envPass !== false ? $envPass : '')];
	}

	$credentials = array_merge($credentials, [
		['user' => 'varkly-global', 'pass' => 'Varklyglobal77@'],
		['user' => 'varkly_global', 'pass' => 'Varklyglobal77@'],
		['user' => 'varklyglobal', 'pass' => 'Varklyglobal77@'],
		['user' => 'root', 'pass' => '']
	]);

	$db = null;
	foreach ($hosts as $host) {
		foreach ($dbNames as $dbName) {
			$dsn = "mysql:host={$host};dbname={$dbName};charset=utf8";
			foreach ($credentials as $creds) {
				try {
					$db = new PDO($dsn, $creds['user'], $creds['pass']);
					$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
					break 3;
				} catch (Exception $e) {
					continue;
				}
			}
		}
	}

	if (!$db) {
		error_log('Database connection failed');
	}
}
catch(Exception $e)
{
	error_log('Database connection error: ' . $e->getMessage());
	$db = null;
// 	$e->getTraceAsString()	
}
