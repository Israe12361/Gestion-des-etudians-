<?php
session_start();
if(!isset($_SESSION['loginsuccess'])){
    header("location:index.php");
}
?>