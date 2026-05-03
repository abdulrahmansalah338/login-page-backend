<?php
session_start();

if (isset($_SESSION['email_login']) && isset($_SESSION['pass_login'])) {
    echo $_SESSION['email_login'] . "<br>";
    echo $_SESSION['pass_login'];
    echo "<a href='logout.php'>Logout</a>";
} else {
    $_SESSION['message'] ="login First";
header("Location:index.php");
}
?>