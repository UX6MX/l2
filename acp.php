<?php
/**
GameServer + Site + Forum = LRServ!
Developed by L.I.N.E.A.G.E.R.
Web-Site http://lineager.info/
**/
session_start();
error_reporting(0);
define('LINEAGER', true);
define('ROOT_DIR', dirname(__file__));
define('INC_DIR', ROOT_DIR . '/inc');
define('MOD', 'admin');
require_once INC_DIR . '/cache.php';
require_once INC_DIR . '/data/config.php';
require_once INC_DIR . '/data/config_db.php';
require_once INC_DIR . '/cfg.default.php';
require_once INC_DIR . '/iptable.php';
require_once INC_DIR . '/lang/ru.php';
require_once INC_DIR . '/classes/class.mysql.php';
require_once INC_DIR . '/classes/class.template.php';
$tpl = new template_parse_class;
$tpl->dir = ROOT_DIR . "/admin/templates";
$http_home_url = explode("{$l2cfg["adminfile"]}.php", strtolower($_SERVER['PHP_SELF']));
$http_home_url = reset($http_home_url);
define('TPL_DIR', $http_home_url . "admin/templates");
require_once INC_DIR . '/classes/class.la2.php';
require_once INC_DIR . '/classes/class.functions.php';
require_once INC_DIR . '/classes/class.admin.php';
$user = new admin;
$user->auth();
if ($user->isAdmin())
{
    $_url = $l2cfg["adminfile"] . ".php?mod";
    $tpl->GetTemplate('index.tpl');
    $head_menu = "
		<table width='99%' cellpadding='0' cellspacing='0' class='main'>
		<tr width='*'>
			<td>Вы авторизированы как: <b>" . $_SESSION['acplogin'] . "</b></td>
			<td width='150' align='center'><a href='" . $l2cfg["adminfile"] . ".php?get=license'>Лицензионные данные</a></td>
			<td width='5' align='center'>&nbsp;|&nbsp;</a></td>
			<td width='70' align='center'><a href='" . $l2cfg["adminfile"] . ".php'>Главная</a></td>
			<td width='5' align='center'>&nbsp;|&nbsp;</a></td>
			<td width='100' align='center'><a href='/' target='_blank'>Перейти на сайт</a></td>
			<td width='5' align='center'>&nbsp;|&nbsp;</a></td>
			<td width='120' align='center'><input type='hidden' name='lr_adm_exit' value='1'><a href='{$l2cfg["adminfile"]}.php?exit=yes'>Выйти из системы</a></td>
		</tr>
		</table>";
    $tpl->SetVar('{THEME}', TPL_DIR);
    $tpl->SetVar('{URL}', $_url);
    $tpl->SetVar('{HEAD}', $head_menu);
    $file = (isset($_REQUEST["mod"])) ? $user->SafeData($_GET['mod'], 3) : "";
    switch ($file)
    {
        case "settings":
            $module = "settings.php";
            $title = "Настройка";
            break;
        case "polls":
            $module = "polls.php";
            $title = "Опросы";
            break;
        case "static":
            $module = "static.php";
            $title = "Статические страницы";
            break;
        case "news":
            $module = "news.php";
            $title = "Новости";
            break;
        case "admins":
            $module = "admins.php";
            $title = "Администраторы";
            break;
        case "accounts":
            $module = "accounts.php";
            $title = "Аккаунты";
            break;
        case "chars":
            $module = "chars.php";
            $title = "Персонажи";
            break;
        case "telnet":
            $module = "telnet.php";
            $title = "Telnet";
            break;
        case "tickets":
            $module = "tickets.php";
            $title = "Обратная связь";
            break;
        default:
            $module = "index.php";
            $title = "Главная";
    }
    $tpl->SetVar('{TITLE}', $title);
    if (file_exists(ROOT_DIR . "/admin/" . $module))
    {
        include ROOT_DIR . '/admin/' . $module;
    }
    else
    {
        include ROOT_DIR . '/404.php';
    }
    $tpl->SetVar('{CONTENT}', $tpl->result["content"]);
    $tpl->SetVar('{COPYRIGHT}', '<div class="copyright main">Copyright © 2013, <a href="http://lineager.info">LINEAGER CMS</a></div>');
    $tpl->parse("admin");
    echo $tpl->result["admin"];
    $tpl->clear_global();
}
else
{
$tpl->GetTemplate('login.tpl');
$tpl->template = '<script type="text/javascript">//<![CDATA[
function reload () {
	var rndval = new Date().getTime(); 
	document.getElementById(\'lrA-captcha\').innerHTML = \'<a onclick="reload(); return false;" href="#"><img src="inc/captcha/antibot.php?rndval=\' + rndval + \'" border="0" alt="code" title="' . $lang["reload"] . '" /></a>\';
};
//]]></script>' . $tpl->template;
    $tpl->SetVar('{l2sec_code}', "<a id='lrA-captcha' onclick=\"reload(); return false;\" href='#'><img src='inc/captcha/antibot.php' alt='code' title='{$lang["reload"]}' border='0' /></a>");
    
    $tpl->SetVar('{THEME}', TPL_DIR);
    $tpl->SetVar('{URL}', $l2cfg["adminfile"] . ".php");
    $tpl->parse("admin");
    echo $tpl->result["admin"];
    $tpl->clear_global();
}
$db->close();
?>