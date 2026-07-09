<?php

session_start();

if(isset($_SESSION['admin_id'])){
    header("Location: ../admin/dashboard.php");
    exit();
}

include("../config/database.php");

$error="";

if($_SERVER["REQUEST_METHOD"]=="POST"){

    $username=trim($_POST['username']);
    $password=trim($_POST['password']);

    $query="SELECT * FROM admins WHERE username=?";

    $stmt=mysqli_prepare($conn,$query);

    mysqli_stmt_bind_param($stmt,"s",$username);

    mysqli_stmt_execute($stmt);

    $result=mysqli_stmt_get_result($stmt);

    if(mysqli_num_rows($result)==1){

        $admin=mysqli_fetch_assoc($result);

        if($password==$admin['password']){

            $_SESSION['admin_id']=$admin['admin_id'];
            $_SESSION['admin_username']=$admin['username'];

            header("Location: ../admin/dashboard.php");
            exit();

        }else{

            $error="Invalid Password.";

        }

    }else{

        $error="Admin not found.";

    }

}

?>

<!DOCTYPE html>

<html>

<head>

<title>Admin Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="row justify-content-center">

<div class="col-md-4">

<div class="card shadow">

<div class="card-header bg-dark text-white text-center">

<h3>

Admin Login

</h3>

</div>

<div class="card-body">

<?php

if($error!=""){

?>

<div class="alert alert-danger">

<?php echo $error; ?>

</div>

<?php

}

?>

<form method="POST">

<div class="mb-3">

<label>

Username

</label>

<input
type="text"
name="username"
class="form-control"
required>

</div>

<div class="mb-3">

<label>

Password

</label>

<input
type="password"
name="password"
class="form-control"
required>

</div>

<button
class="btn btn-dark w-100">

Login

</button>

</form>

</div>

</div>

</div>

</div>

</div>

</body>

</html>