<?php
class LearnService {

    // COURSES
    public static function addCourse($db,$instructor_id,$title,$desc){
        return $db->query("INSERT INTO courses(title,description,instructor_id) VALUES('$title','$desc',$instructor_id)");
    }

    public static function listCourses($db){
        $res=$db->query("SELECT c.id,c.title,c.description,u.username instructor FROM courses c JOIN users u ON c.instructor_id=u.id");
        $data=[]; while($r=$res->fetch_assoc()) $data[]=$r;
        echo json_encode($data);
    }

    public static function myCourses($db,$instructor_id){
        $res=$db->query("SELECT * FROM courses WHERE instructor_id=$instructor_id");
        $data=[]; while($r=$res->fetch_assoc()) $data[]=$r;
        echo json_encode($data);
    }

    public static function updateCourse($db,$id,$title,$desc,$instructor_id){
        return $db->query("UPDATE courses SET title='$title',description='$desc' WHERE id=$id AND instructor_id=$instructor_id");
    }

    public static function deleteCourse($db,$id,$instructor_id){
        return $db->query("DELETE FROM courses WHERE id=$id AND instructor_id=$instructor_id");
    }

    // SESSIONS
    public static function addSession($db,$course_id,$title,$url){
        return $db->query("INSERT INTO sessions(course_id,title,video_url) VALUES($course_id,'$title','$url')");
    }

    public static function listSessions($db,$course_id){
        $res=$db->query("SELECT * FROM sessions WHERE course_id=$course_id");
        $data=[]; while($r=$res->fetch_assoc()) $data[]=$r;
        echo json_encode($data);
    }

    public static function updateSession($db,$id,$title,$url){
        return $db->query("UPDATE sessions SET title='$title',video_url='$url' WHERE id=$id");
    }

    public static function deleteSession($db,$id){
        return $db->query("DELETE FROM sessions WHERE id=$id");
    }

    // WATCH PROGRESS
    public static function watchSession($db,$session_id,$student_id){
        return $db->query("INSERT INTO watch_progress(student_id,session_id) VALUES($student_id,$session_id)");
    }

    public static function viewProgress($db,$student_id){
        $res=$db->query(
            "SELECT s.title,s.video_url,c.title course
             FROM watch_progress w
             JOIN sessions s ON w.session_id=s.id
             JOIN courses c ON s.course_id=c.id
             WHERE w.student_id=$student_id"
        );
        $data=[]; while($r=$res->fetch_assoc()) $data[]=$r;
        echo json_encode($data);
    }
}
?>
