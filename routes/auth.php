<?php
require "../app/Database.php";
require "../app/AuthService.php";

$db=Database::connect();
$action=$_GET['action']??'';
$user=$_GET['username']??'';
$pass=$_GET['password']??'';
$role=$_GET['role']??'learner';

if($action=="register") echo AuthService::register($db,$user,$pass,$role);
if($action=="login") echo AuthService::login($db,$user,$pass);
if($action=="logout") AuthService::logout();
?>
