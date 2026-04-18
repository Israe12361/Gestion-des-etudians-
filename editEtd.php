<?php
session_start();
if(!isset($_SESSION['loginsucces'])){
    header("location:index.php");
}
?>
<?php
require_once('./utils/conn.php');
if(isset($_GET['idETD'])){
    $id=$_GET['idETD'];
    $req=$conn->prepare('SELECT *FROM etudiants where idETD=?');
    $param=array($id);
    $req->execute($param);
    $etd=$req->fetch();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./static/css/bootstrap.min.css">
    <title>Modification</title>
</head>
<body>
    <div class="container mt-5">
        <div class="col-md-10 col-md-offset-1">
            <div class="panel panel-default">
                <div class="panel panel-heading">La modification d'un etudiant</div>
                <div class="panel-body">
                    <form action="editHandler.php" method="post" enctype="multipart/form-data">
                        <div class="form-group">
                            <input type="hidden" name='id' value ="<?=$etd['idETD'];?>" readonly>
                        </div>
                        <div class="form-group">
                            <input type="text" name="np" value="<?=$etd['NometPrenom'];?>" class="form-control" required>
                        </div>
                            <div class="form-group">
                                <input type="email" name="email" value="<?=$etd['email'];?>" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <input type="file" name='pht'>
                                <img src="./static/img/<?=$etd['pht']?>" width="100" height="100">
                            </div>
                            <div class="form-group">
                                <input type="submit" name="submit" class="btn btn-success" value="Enregistrer">

                            </div>

                    </form>
                </div>
            </div>

        </div>

    </div>
</body>
</html>