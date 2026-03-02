<?php 
include 'connexion.php';

//On récupère l'identifiant de la course à supprimer

$course_id = (int)($_GET['id']);

if($course_id > 0){
    $req = "DELETE FROM courses WHERE course_id= $course_id";
    $executer = mysqli_query($connexion, $req);

    if($executer){
        header("location: index.php?delete=1");
    }else{
        header("location: index.php?error=1");
    }
}else{
    header("location: index.php");
}
?>