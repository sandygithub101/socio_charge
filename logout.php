<?php session_start();
session_destroy();
session_unset();
setcookie("scu", '', time()+ 60*60*24*30,'/');
setcookie("u_t", '', time()+ 60*60,'/');
		setcookie("u_n", '', time()+ 60*60,'/');
		setcookie("u_i", '', time()+ 60*60,'/');
header('Location: index.php');
?>