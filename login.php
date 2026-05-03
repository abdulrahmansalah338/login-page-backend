<?php
session_start();
$emailError = $passError = "";
if ($_SERVER['REQUEST_METHOD'] == "POST") {

    $email = trim($_POST['email']);
    $pass = trim($_POST['pass']);

    if (empty($email)) {

        $emailError = "Enter an Email";
    }
    if (empty($pass)) {

        $passError = "Enter Password";
    }
    if (empty($emailError)   && empty($passError)) {
        if ($email == "bondok@gmail.com" && $pass == "123456789") {

            $_SESSION['email_login'] = $email;
            $_SESSION['pass_login'] = $pass;
            header("Location:index.php");
        } else {

            $_SESSION['message'] = "Your Account Not In DB";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">

</head>

<body>


    <div class="container mt-5 pt-5">
        <div class="row">
            <div class="col-md-4 m-auto">

                <?php


                if (isset($_SESSION['message'])) {

                    echo "<h4 class='alert alert-danger text-center>" . $_SESSION['message'] .  "</h4>";
                    unset($_SESSION['message']);
                } ?>

                <h2 class="text-center mb-4">Login Page</h2>
                <div>
                    <form action="index.php" method="post">
                        <div class="form-group">
                            <input type="email" class="form-control" placeholder="Email" name="email">
                            <h5 class="text-center text-danger"><?php echo $emailError; ?></h5>
                        </div>
                        <input type="password" class="form-control mb-3" placeholder="Password" name="pass">
                        <h5 class="text-center text-danger mb-2"><?php echo $passError; ?></h5>

                        <input type="submit" value="login" class="btn btn-success btn-block">
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js" integrity="sha384-9/reFTGAW83EW2RDu2S0VKaIzap3H66lZH81PoYlFhbGU+6BZp6G7niu735Sk7lN" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.min.js" integrity="sha384-+sLIOodYLS7CIrQpBjl+C7nPvqq+FbNUBDunl/OZv93DB7Ln/533i8e/mZXLi/P+" crossorigin="anonymous"></script>
</body>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.min.js" integrity="sha384-+sLIOodYLS7CIrQpBjl+C7nPvqq+FbNUBDunl/OZv93DB7Ln/533i8e/mZXLi/P+" crossorigin="anonymous"></script>
</body>

</html>