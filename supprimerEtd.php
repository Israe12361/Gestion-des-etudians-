<?php  require_once './securitybySession.php';?>
<?php

require_once './utils/conn.php';


    if(isset($_GET['idETD'])){
        $id=$_GET['idETD'];
        $req=$conn->prepare("DELETE FROM etudiants where idETD=?");
        $param=array($id);
        $req->execute($param);
        header('location:etudiant.php');
    }

?>