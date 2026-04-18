<?php
require_once './utils/conn.php';
if(isset ($_POST['submit'])){
    $nom=$_POST['np'];
    $email=$_POST['email'];
    $phtname=$_FILES['photo']['name'];
    $phtPath=$_FILES['photo']['tmp_name'];
    echo $nom."---".$email."---".$phtname."---".$phtPath."--";

    move_uploaded_file($phtPath,"./static/img/$phtname"); 

    $req=$conn->prepare("INSERT INTO etudiants(NometPrenom,email,pht) VALUES (?,?,?)");
    $param=array($nom,$email,$phtname);
    $req->execute($param);
    header("Location:etudiant.php");
}
?>