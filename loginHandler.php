<?php
session_start();
require_once './utils/conn.php';

if(isset($_POST['submit'])){
    $login=$_POST['login'];
    $password=($_POST['password']);
    $req=$conn->prepare("SELECT * FROM users WHERE login=? and password=?");
    $param=array($login,$password);
    $req->execute($param);
    $user=$req->fetch();
    if($user){
        $_SESSION["loginsuccess"]=$user;
        header("location:etudiant.php");
    }else{
        $_SESSION["err"]="Votre Login / mot de passe sont erronnée !!";
        header("location:index.php");
    }
    
}
?>