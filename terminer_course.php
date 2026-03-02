<?php  
include "connexion.php";

// Récupérer seulement les courses "en cours"
$sql_courses_en_cours = "SELECT c.course_id, c.point_depart, c.point_arrivee, c.date_heure,
                        CONCAT(ch.prenoms, ' ', ch.nom) AS chauffeur
                        FROM courses c
                        LEFT JOIN chauffeurs ch ON c.chauffeur_id = ch.chauffeur_id
                        WHERE c.statut = 'en_cours'
                        ORDER BY c.date_heure ASC";
$result_courses_en_cours = mysqli_query($connexion, $sql_courses_en_cours);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RAPIDO - Terminer une course</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
</head>
<body>

<div class="fixed-top mb-3">
    <?php include('menu.php'); ?>
</div>

<div class="container mt-5 pt-5">

    <h4 class="pt-3 mb-4 text-primary fw-bold text-center">
        Terminer une course
    </h4>

    <!-- Alertes -->
    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show">
            Course marquée comme terminée avec succès !
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (isset($_GET['error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            Une erreur est survenue, veuillez réessayer.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if(mysqli_num_rows($result_courses_en_cours) > 0): ?>
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="card shadow-sm">
                    <div class="card-body">

                        <form action="traitement_term_course.php" method="post">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Sélectionner la course à terminer</label>
                                <select class="form-select" name="course_id" required>
                                    <option value="">-- Choisir une course --</option>
                                    <?php while ($course_row = mysqli_fetch_assoc($result_courses_en_cours)): ?>
                                        <option value="<?php echo $course_row['course_id']; ?>">
                                            #<?php echo $course_row['course_id']; ?> - 
                                            <?php echo htmlspecialchars($course_row['point_depart']); ?>
                                            vers <?php echo htmlspecialchars($course_row['point_arrivee']); ?>
                                            | Chauffeur: <?php echo $course_row['chauffeur']; ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-success" name="submit">
                                    Marquer comme terminée
                                </button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>

    <?php else: ?>
        <div class="alert alert-info text-center">
            Aucune course en cours pour le moment
        </div>
    <?php endif; ?>

</div>

<script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>