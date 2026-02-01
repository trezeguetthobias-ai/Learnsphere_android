<?php
$route=$_GET['route']??'';
switch($route){
    case "auth": include "../routes/auth.php"; break;
    case "courses": include "../routes/courses.php"; break;
    case "sessions": include "../routes/sessions.php"; break;
    default: echo json_encode(["message"=>"LearnSphere API Running"]);
}
?>
