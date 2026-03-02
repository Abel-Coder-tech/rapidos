<?php 
include 'connexion.php';


if(isset($_POST['envoie'])) {
    //Récuperation et sécuration
    $point_depart = mysqli_real_escape_string($connexion, trim($_POST['point_depart']));
    $point_arrivee = mysqli_real_escape_string($connexion, trim($_POST['point_arrivee']));

    //Conversion du format datetime
    $date_heure_initial = trim($_POST['date_heure']);//Suppression des espaces inutiles
    $date_heure_envoie = DateTime::createFromFormat('Y-m-d\TH:i', $date_heure_initial);//Ce qu'envoie un navigateur
    $date_heure = $date_heure_envoie ? $date_heure_envoie->format('Y-m-d H:i:s') : '';


if (isset($_FILES['image_vehicule']) && $_FILES['image_vehicule']['error'] === 0) {
    $image_vehicule = $_FILES['image_vehicule']['name'];

    // Généreration d'un nom unique basé sur la date et l'heure
    $nomFichier = date("Y-m-d") . "_" . date("H-i-s") . "_" . $image_vehicule;

    $chemin = "image/" . $nomFichier;// Chemin de destination

    // Fichier temporaire
    $fichierTemp = $_FILES['image_vehicule']['tmp_name'];

    move_uploaded_file($fichierTemp, $chemin);//Déplacement 

    if(!empty($point_depart) && !empty($point_arrivee) && !empty($date_heure) && !empty($image_vehicule)) {

    //On procède à l'insertion dans la base de données avec statut "en attente par défaut"
    $req = "INSERT INTO courses (point_depart, point_arrivee, date_heure, statut, image_vehicule)
                    VALUES ('$point_depart', '$point_arrivee', '$date_heure', 'en attente', '$chemin')";
    $executer = mysqli_query($connexion, $req);

    $course_id = mysqli_insert_id($connexion);


    }

    if($executer){
        header("Location: index.php?success=" . $course_id);

    }else{
        header("Location: index.php?error=" . $course_id);

    }
}else {
    header("Location: index.php?error=" . $course_id);

}

}else{
    header("location: index.php");
}
?>
