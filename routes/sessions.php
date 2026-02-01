<?php
require "../app/Database.php";
require "../app/AuthService.php";
require "../app/LearnService.php";

$db=Database::connect();
AuthService::requireAuth();
$user_id=$_SESSION['user_id'];
$role=$_SESSION['role'];
$action=$_GET['action']??'';

if($action=="add" && $role=="instructor")
    echo LearnService::addSession($db,$_GET['course_id'],$_GET['title'],$_GET['video_url'])
    ? json_encode(["message"=>"Session added"]) : json_encode(["error"=>"Failed"]);

if($action=="list") LearnService::listSessions($db,$_GET['course_id']);

if($action=="update" && $role=="instructor")
    echo LearnService::updateSession($db,$_GET['session_id'],$_GET['title'],$_GET['video_url'])
    ? json_encode(["message"=>"Updated"]) : json_encode(["error"=>"Failed"]);

if($action=="delete" && $role=="instructor")
    echo LearnService::deleteSession($db,$_GET['session_id'])
    ? json_encode(["message"=>"Deleted"]) : json_encode(["error"=>"Failed"]);

if($action=="watch") echo LearnService::watchSession($db,$_GET['session_id'],$user_id)
    ? json_encode(["message"=>"Watched"]) : json_encode(["error"=>"Failed"]);

if($action=="progress") LearnService::viewProgress($db,$user_id);
?>
