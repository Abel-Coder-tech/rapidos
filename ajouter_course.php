<?php 
include 'connexion.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nouvelle course</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
</head>
<body>

    
    <div class="fixed-top">
        <?php include('menu.php') ?>
    </div>

    
    <div class="container" style="margin-top:100px;">
        <div class="row justify-content-center">
            <div class="col-md-6">

                <div class="card shadow">
                    <div class="card-body">

                        <h4 class="card-title text-center mb-4">Remplissez les champs</h4>

                        <form action="traitement_course.php" method="post" enctype="multipart/form-data">

                            <div class="mb-3">
                                <label class="form-label">Point de départ</label>
                                <input type="text" name="point_depart" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Point d'arrivée</label>
                                <input type="text" name="point_arrivee" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Date et heure prévues</label>
                                <input type="datetime-local" name="date_heure" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Image du véhicule</label>
                                <input type="file" name="image_vehicule" class="form-control">
                            </div>

                            <div class="d-grid">
                                <button type="submit" name="envoie" class="btn btn-success">
                                    Soumettre
                                </button>
                            </div>

                        </form>

                    </div>
                </div>

            </div>
        </div>
    </div>

<script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>