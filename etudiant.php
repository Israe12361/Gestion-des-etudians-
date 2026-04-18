<?php
require_once './securitybySession.php';
?>

<?php
require_once './utils/conn.php';

$req="SELECT *FROM etudiants";
$ps=$conn->prepare($req);
$ps->execute();
$res=$ps->fetchall();
//var_dump($res);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des etudiants</title>
    <link rel="stylesheet" href="./static/css/stule.css">
    <link rel="stylesheet" href="./static/css/bootstrap.min.css">
    <script src="./static/js/bootstrap.min.js"></script>
</head>
<body>
    <?php require_once './includes/navbar.php';?>
    <div class="container mt-5">
    <div class="col-md-8 col-md-offset-2">
        <div class="panel panel-info">
            <div class="panel-heading">Liste des etudiants</div>
            <div class="panel-body">
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th> <th>Nom</th> <th>Email</th> <th>Photo</th>
                            <?php 
                                if(session_status()==PHP_SESSION_NONE)
                                    session_start();
                                if(isset($_SESSION['loginsuccess'])){
                                    if($_SESSION['loginsuccess']['role']=='scolarite'){?>
                            <th colspan="2">
                                Action
                            </th>
                            <?php
                                }
                                }
                              ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($res as $etd){?>
                        <tr>
                            <td><?php echo $etd['idETD']; ?></td><td><?php echo $etd['NometPrenom'];?></td> <td><?php echo $etd['email']; ?></td>
                            <td>
                                <img src="./static/img/<?php echo $etd['pht'];?>"  width="100" height="100"/>
                            </td>
                            <?php 
                                if(session_status()==PHP_SESSION_NONE)
                                    session_start();
                                if(isset($_SESSION['loginsuccess'])){
                                    if($_SESSION['loginsuccess']['role']=='scolarite'){?>
                            <td>
                                <a onclick="return confirm('Etes vous sure de vouloir supprimer l etudiant')" href="supprimerEtd.php?idETD=<?php echo $etd['idETD'];?>" class="btn btn-danger">Suppresion</a>
                            </td>
                            <td>
                                <a href="editEtd.php?idETD=<?php echo $etd['idETD'];?>" class="btn btn-warning">Modifier</a>
                            </td>
                            <?php
                                    }
                                }
                            ?>
                        </tr>
                        <?php }?>
                    </tbody>

                </table>
            </div>

        </div>

    </div>

</div>
</body>
</html>