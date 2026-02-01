<?php
class Database {
    public static function connect() {
        $db = new mysqli("localhost","root","","learnsphere_db");
        if($db->connect_error) die(json_encode(["error"=>"DB connection failed"]));
        session_start();
        return $db;
    }
}
?>
