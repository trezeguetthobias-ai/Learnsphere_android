<?php
class AuthService {

    public static function register($db,$username,$password,$role='learner') {
        $check=$db->query("SELECT id FROM users WHERE username='$username'");
        if($check && $check->num_rows>0) return json_encode(["error"=>"Username exists"]);

        $hash=password_hash($password,PASSWORD_DEFAULT);
        return $db->query("INSERT INTO users(username,password,role) VALUES('$username','$hash','$role')")
            ? json_encode(["message"=>"User registered"])
            : json_encode(["error"=>"Registration failed"]);
    }

    public static function login($db,$username,$password) {
        $res=$db->query("SELECT * FROM users WHERE username='$username'");
        if($res && $res->num_rows==1){
            $user=$res->fetch_assoc();
            if(password_verify($password,$user['password'])){
                $_SESSION['user_id']=$user['id'];
                $_SESSION['role']=$user['role'];
                return json_encode(["message"=>"Login successful"]);
            }
        }
        return json_encode(["error"=>"Invalid credentials"]);
    }

    public static function requireAuth() {
        if(!isset($_SESSION['user_id'])) die(json_encode(["error"=>"Login required"]));
    }

    public static function logout() {
        session_destroy();
        echo json_encode(["message"=>"Logged out successfully"]);
    }
}
?>
