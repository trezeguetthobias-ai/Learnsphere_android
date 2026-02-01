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
    echo LearnService::addCourse($db,$user_id,$_GET['title'],$_GET['description'])
    ? json_encode(["message"=>"Course added"]) : json_encode(["error"=>"Failed"]);

if($action=="list") LearnService::listCourses($db);
if($action=="my" && $role=="instructor") LearnService::myCourses($db,$user_id);

if($action=="update" && $role=="instructor")
    echo LearnService::updateCourse($db,$_GET['course_id'],$_GET['title'],$_GET['description'],$user_id)
    ? json_encode(["message"=>"Updated"]) : json_encode(["error"=>"Failed"]);

if($action=="delete" && $role=="instructor")
    echo LearnService::deleteCourse($db,$_GET['course_id'],$user_id)
    ? json_encode(["message"=>"Deleted"]) : json_encode(["error"=>"Failed"]);
?>
