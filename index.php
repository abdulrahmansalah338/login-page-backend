<?php
session_start();
$emailError = $passError = "";
$message = "";

if (isset($_SESSION['message'])) {
    $message = $_SESSION['message'];
    unset($_SESSION['message']);
}

if (isset($_SESSION['email_login']) && isset($_SESSION['pass_login'])) {
    // User is logged in, show profile
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Profile</title>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    </head>
    <body>
        <div class="container mt-5 pt-5">
            <div class="row">
                <div class="col-md-6 m-auto">
                    <h2 class="text-center mb-4">Welcome, <?php echo htmlspecialchars($_SESSION['email_login']); ?>!</h2>
                    <p class="text-center">Email: <?php echo htmlspecialchars($_SESSION['email_login']); ?></p>
                    <p class="text-center">Password: <?php echo htmlspecialchars($_SESSION['pass_login']); ?></p>
                    <a href="logout.php" class="btn btn-danger btn-block">Logout</a>
                </div>
            </div>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.min.js"></script>
    </body>
    </html>
    <?php
} else {
    // User not logged in, show login form
    if ($_SERVER['REQUEST_METHOD'] == "POST") {
        $email = trim($_POST['email']);
        $pass = trim($_POST['pass']);

        if (empty($email)) {
            $emailError = "Enter an Email";
        }
        if (empty($pass)) {
            $passError = "Enter Password";
        }
        if (empty($emailError) && empty($passError)) {
            if ($email == "bondok@gmail.com" && $pass == "123456789") {
                $_SESSION['email_login'] = $email;
                $_SESSION['pass_login'] = $pass;
                header("Location: index.php");
                exit();
            } else {
                $_SESSION['message'] = "Your Account Not In DB";
                header("Location: index.php");
                exit();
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
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    </head>
    <body>
        <div class="container mt-5 pt-5">
            <div class="row">
                <div class="col-md-4 m-auto">
                    <?php if ($message): ?>
                        <div class="alert alert-danger text-center"><?php echo $message; ?></div>
                    <?php endif; ?>
                    <h2 class="text-center mb-4">Login Page</h2>
                    <form action="index.php" method="post">
                        <div class="form-group">
                            <input type="email" class="form-control" placeholder="Email" name="email" value="<?php echo isset($email) ? $email : ''; ?>">
                            <small class="text-danger text-center d-block"><?php echo $emailError; ?></small>
                        </div>
                        <div class="form-group">
                            <input type="password" class="form-control" placeholder="Password" name="pass">
                            <small class="text-danger text-center d-block"><?php echo $passError; ?></small>
                        </div>
                        <input type="submit" value="Login" class="btn btn-success btn-block">
                    </form>
                </div>
            </div>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.min.js"></script>
    </body>
    </html>
    <?php
}
?>
