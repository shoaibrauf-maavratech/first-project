<?php
require_once("database_conn.php");

class User_register_login_query extends Database_conn{

    public function register($table_name,$data){
        $username = $data["username"];
        $email = $data['email'];
        $password = $data["password"];
        $gender = $data["gender"];
        $email_exist = "SELECT * FROM $table_name WHERE email = '$email'";

        $check = $this->conn->query($email_exist);

        if($check->num_rows > 0){
            return "Email All ready Exit";
        }

        $sql = "INSERT INTO $table_name (`username`, `email`, `password`, `gender`)
        VALUES ('$username', '$email', '$password', '$gender')";

        $excuite = mysqli_query($this->conn,$sql);

        if($excuite){
           return true;
        }else{
            echo mysqli_error($this->conn);
            exit();
        }


    }
}