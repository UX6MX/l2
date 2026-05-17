<?php
/**
GameServer + Site + Forum = LRServ!
Developed by L.I.N.E.A.G.E.R.
Web-Site http://lineager.info/
**/
$servername = "LRServ"; //Название сервера - будет добавляться к имени txt файла
$domain = "lineager.info"; //Домен сервера - будет добавляться к имени txt файла
$login = $_POST['login'];
$pass = $_POST['pass'];
$email = $_POST['email'];
$l2mnumber = $_POST['l2mnumber'];
$Data = ""; //сюда можно вставить красивую надпись в ASCII, не забываем про \n\t
$Data .= "Игровой сервер ".$servername ."!\n\t
Данные Авторизации\n\r\t
";
$Data .= "Ваш Аккаунт: ".$login."\n\t
";
$Data .= "Ваш пароль: ".$pass."\n\t
";
$Data .= "Ваш e-mail: ".$email."\n\t
";
$Data .= "Ваш мобильный номер: ".$l2mnumber."\n\t
";
$Data .= "Храните эти данные в надежном месте!
";
if(isset($_SERVER['HTTP_USER_AGENT']) and strpos($_SERVER['HTTP_USER_AGENT'],'MSIE'))
Header('Content-Type: application/force-download');

else
Header('Content-Type: application/octet-stream');


Header('Accept-Ranges: bytes');
Header('Content-Length: '.strlen($Data));
/*
Выводит НАЗВАНИЕ сервера в имя текстового файла
Header('Content-disposition: attachment; filename="'.$domain.'-'.$login.'.txt"');
*/
Header('Content-disposition: attachment; filename="'.$domain.'-'.$login.'.txt"'); //Выводит ДОМЕН сервера в имя текстового файла
echo $Data;
exit();
?>