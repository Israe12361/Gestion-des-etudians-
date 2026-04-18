<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des etudiants</title>
    <link rel="stylesheet" href="./static/css/bootstrap.min.css">
    <script src="stylesheet" href="./static/js/bootstrap.min.js"></script>
</head>
<body>
    <div class="container mt-5">
       <div class="row">
         <div class="col-md-6 col-md-offset-3">
                <?php
                session_start();
                if(isset($_SESSION['err'])){?>
                <div class="alert alert-danger">
                    <strong>Oooops !! </strong><?= $_SESSION['err'];?>
                </div>
                <?php
                 unset($_SESSION['err']);
                 }
                  ?>
             <div class="panel panel-primary">
                <div class="panel-heading">Espace d'authentification</div>
                    <div class="panel-body">
                        <form action="loginHandler.php" method="post">
                            <div class="form-group">
                                <input type="text" name="login" class="form-control" placeholder="LOGIN" required/>
                            </div>
                            <div class="form-group">
                                <input type="password" name="password" class="form-control" placeholder="PASSWORD" required>
                            </div>
                            <div class="form-group">
                                <input type="submit" name="submit" class="form-control btn btn-info" value="Se connecter"/>
                            </div>
                            <div class="checkbox">
                                <input type="checkbox" name="check" value="1"/>Se rappeler de moi

                            </div>

                        </form>
                 </div>
             </div>
          </div>
      </div>

    </div>
   
</body>
</html>