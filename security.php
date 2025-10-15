<?php
if(session_id() == '') {
	session_start();
}
require "include/function.php";
$sitename = "User ID";
$sitelogo = "mtd_logo.png";
$title = "";
if(isset($_GET['id'])) {
  $id = $_GET['id'];
	if($id != "profile"){
		$result = executeQuery("SELECT menu_desc FROM menu WHERE menu_id='$id'");
		if($result->rowCount() > 0){
			$row = $result->fetch();
			if($id == 5 && isset($_GET['task'])){
				$title = ucfirst($_GET['task'])." List";
			} else {
				$title = $row['menu_desc'];
			}
		} else {
			$title = "Error Page";
		}
	} else {
		$title = "Profile";
	}
} else {
	if(isset($_SESSION['login'])){
		$title = "Dashboard";
	} else {
		$title = "Login";
	}
}

// $_SESSION['token_duration'] = 15;
// $filename = basename($_SERVER["SCRIPT_NAME"]);
// if(isset($_SESSION['login']) && (!$_SESSION['login'] && ($filename != "index.php" && $filename != "login-auth.php"))) {
// 	header("location: logout.php");
// }
?>
