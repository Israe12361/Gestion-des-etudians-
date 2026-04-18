<?php
require_once './utils/conn.php';
if(isset($_POST['submit'])){
    $id=$_POST['id'];
    $fullname=$_POST['np'];
    $email=$_POST['email'];
    $phtname=$_FILES['pht']['name'];
    $phtPath=$_FILES['pht']['tmp_name'];
    if($phtPath!=""){
        move_uploaded_file($phtPath,"./static/img/$phtname");
        $req=$conn->prepare("UPDATE etudiants SET NometPrenom=?, email=?, pht=? WHERE idETD=?");
        $param=array($fullname,$email,$phtname,$id);
    }else{
     $req=$conn->prepare("UPDATE etudiants SET NometPrenom=?, email=? WHERE idETD=?");
     $param=array($fullname,$email,$id);
    }
    $req->execute($param);
 header("Location:etudiant.php");
}
 
?>