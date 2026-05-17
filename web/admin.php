<?php

$message="";

if(isset($_POST['username']) && isset($_POST['password'])){

    if($_POST['username']=="admin" &&
       $_POST['password']=="Vx!9Qa#2Lm@7PwZ4"){

        header("Location: admin/panel.php");
        exit();

    }else{

        sleep(2);

        $message="Invalid credentials";
    }
}
?>

<html>
<body>

<h1>Admin Login</h1>

<form method="POST">

<input type="text" name="username">

<br><br>

<input type="password" name="password">

<br><br>

<input type="submit">

</form>

<p><?php echo $message; ?></p>

</body>
</html>
