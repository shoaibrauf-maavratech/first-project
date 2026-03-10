<?php 

require_once('user_register_login_query.php');

if(isset($_POST['register'])){
    $data = [
    'username' => $_POST['username'],
    'email' => $_POST['email'],
    'password' => $_POST['password'],
    'gender' => $_POST['gender'],
    ];

    $reg_obj = new User_register_login_query();
    $response = $reg_obj->register('users',$data);

    if($response){
        header("Location: http://localhost/php_practice/register_login_setup/login_form.php");
        exit();
    }else{
        return false;
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Form</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
</head>
<body>


    <div class="container mt-5">
        <div class="row">
            <div class="col-md-4 mx-auto border rounded p-3">
                <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">
                    
                    <div class="form-group">
                        <label for="username">Username:</label>
                        <input type="text" name="username" id="username" class="form-control">
                    </div>
                    <div class="form-group">
                        <label for="email">Email:</label>
                        <input type="email" name="email" id="email" class="form-control">
                    </div>
                    <div class="form-group">
                        <label for="password">Password:</label>
                        <input type="password" name="password" id="password" class="form-control">
                    </div>
                    <div class="form-group">
                        <label for="gender">Gender:</label>
                        <select name="gender" id="gender" class="form-select">
                            <option value="">Select Gender</option>
                            <option value="male">Male</option>
                            <option value="female">Female</option>
                            <option value="other">Other</option>
                        </select>
                        <input type="hidden" name="register">
                    </div>
                    <div class="form-group mt-2">
                        <button type="submit" class="btn btn-primary btn-sm w-100">Register Form</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
</body>
</html>