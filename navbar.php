<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Application</title>
    <link rel="stylesheet" href="./static/css/bootstrap.min.css">
    <script src="./static/js/bootstrap.min.js"></script>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container-fluid">
            <div class="navbar-header"> 
            <a class="navbar-brand" href="etudiants.php">Gestion des étudiants</a> 
            </div> 
        </div>
        <ul class="nav navbar-nav">
            <?php 
             if(session_status()==PHP_SESSION_NONE)
                session_start();
            if(isset($_SESSION['loginsuccess'])){
                if($_SESSION['loginsuccess']['role']=='scolarite'){?>
                <li class="nav-item me-4">
                 <a href="saisieEtd.php">Saisie</a>
                </li>
                <?php

                }
            }
            ?>
            
            <li class="nav-item me-4">
                <a href="./logout.php">LogOut</a>
            </li>
        </ul>
    </nav>    
</body>
</html>

