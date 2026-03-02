<?php  
include 'connexion.php';

if (isset($_POST['submit'])) {

    $course_id = (int) $_POST['course_id'];

    if ($course_id > 0) {

        // Mise à jour du statut de la course
        $sql_update = "UPDATE courses
                        SET statut = 'terminee'
                        WHERE course_id = $course_id AND statut = 'en_cours'";
        $execution = mysqli_query($connexion, $sql_update);

        if ($execution && mysqli_affected_rows($connexion) > 0) {
            header("Location: terminer_course.php?success=1");
            exit();
        } else {
            header("Location: terminer_course.php?error=1");
            exit();
        }

    } else {
        header("Location: terminer_course.php?error=1");
        exit();
    }

} else {
    header("Location: terminer_course.php");
    exit();
}
?>