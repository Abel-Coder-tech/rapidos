<?php 
include 'connexion.php';

//Recupérer les courses "en attente" et sans chauffeur
$select_course = "SELECT course_id, point_depart, point_arrivee, date_heure
                FROM courses
                WHERE statut = 'en attente' AND chauffeur_id IS NULL
                ORDER BY date_heure ASC";
$executer_course = mysqli_query($connexion, $select_course);

//Récuperer les chauffeurs disponibles
$select_chauffeur = "SELECT chauffeur_id, nom, prenoms, telephone
                    FROM chauffeurs
                    WHERE disponible=1 ORDER BY nom ASC";
$executer_chauffeur = mysqli_query($connexion, $select_chauffeur);                    
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RAPIDO - Affecter un chauffeur</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
</head>
<body>

<div class="fixed-top mb-3">
    <?php include('menu.php'); ?>
</div>

<div class="container mt-5 pt-5">

    <h4 class="pt-3 mb-4 text-primary fw-bold text-center">
        Affecter un chauffeur
    </h4>

    <?php if(mysqli_num_rows($executer_course) > 0 && mysqli_num_rows($executer_chauffeur) > 0): ?>

    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card shadow-sm">
                <div class="card-body">

                    <form action="traitement_chauffeur.php" method="post">

                        <div class="mb-3">
                            <label class="form-label fw-bold">
                                Sélectionner la Course (en attente)
                            </label>
                            <select name="course_id" class="form-select" required>
                                <option value="">-- Choisir une course --</option>
                                <?php while($course = mysqli_fetch_assoc($executer_course)): ?>
                                    <option value="<?php echo $course['course_id']; ?>">
                                        #<?php echo $course['course_id']; ?> - 
                                        <?php echo htmlspecialchars($course['point_depart']); ?>
                                        vers <?php echo htmlspecialchars($course['point_arrivee']); ?>
                                        (<?php echo $course['date_heure']; ?>)
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">
                                Sélectionner le chauffeur disponible
                            </label>
                            <select class="form-select" name="chauffeur_id" required>
                                <option value="">-- Choisir un chauffeur --</option>
                                <?php while($ch = mysqli_fetch_assoc($executer_chauffeur)): ?>
                                    <option value="<?php echo $ch['chauffeur_id']; ?>">
                                        <?php echo htmlspecialchars($ch['nom'].' '.$ch['prenoms']); ?>
                                        - Tel: <?php echo htmlspecialchars($ch['telephone']); ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-success" name="submit">
                                Affecter le chauffeur
                            </button>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    </div>

    <?php elseif(mysqli_num_rows($executer_course) == 0): ?>

        <div class="alert alert-info text-center">
            Aucune course en attente sans chauffeur.
        </div>

    <?php else: ?>

        <div class="alert alert-warning text-center">
            Aucun chauffeur disponible pour le moment.
        </div>

    <?php endif; ?>

</div>

<script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>