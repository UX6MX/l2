<?php
  /**
GameServer + Site + Forum = LRServ!
Developed by L.I.N.E.A.G.E.R.
Web-Site http://lineager.info/
**/
$ip = getenv ("REMOTE_ADDR");
  
$log = fopen("ip.txt", "a+");
fwrite($log, "// ".$ip."\n");
fclose($log);

$f = fopen($_SERVER['DOCUMENT_ROOT'] . '/.htaccess', "a");
fwrite($f, "\ndeny from " . $ip);
fclose($f);

echo <<<HTML
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="ru" lang="ru">

<head>
    <meta http-equiv="content-type" content="text/html; charset=utf-8" />
    <meta name="author" content="admin" />

    <title>Админ панель LRWeb</title>
</head>

<body bgcolor="black" text="white">

<center><img src="http://lineager.info/image/admin.jpg"></center>

<!-- Пошел как ты найух отсюда, нехер исх. код смотреть :) -->

</body>
</html>
HTML;

echo "<center><h1>Посмотрел? Хватит! Теперь твой IP ($ip) заблокирован ;)</center></h1>"


?>