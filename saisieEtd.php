<?php
require_once './securitybySession';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter </title>
</head>
<body>
    <?php require_once './includes/navbar.php'?>

<div class="contanier mt-5">
  <div class="col-md-10 col-md-offset-1"> 
    <div class="panel panel-default">
        <div class="panel-heading"><b>L'ajout d'un etudiant</div>
        <div class="panel-body">
            <form action="saisieEtdHandler.php" method="post" enctype="multipart/form-data">
                <div class="form-group">
                    <input type="text" name="np"  class="form-control "placeholder="Nom Complet" required />
                </div>
                <div class="form-group">
                    <input type="email" name="email" class="form-control" placeholder="Email" required/>
                </div>
                <div class="form-group">
                    <input type="file" name="photo" class="form-control">
                </div>
                <div class="form-group">
                    <input type="submit" name="submit" class="form-control btn btn-info" value="ajouter"/>
                </div>

            </form>
        </div>
    </div>
  </div>
</div>
</body>
</html>