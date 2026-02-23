<?php
include 'connexion.php';

if (isset($_POST['modifier'])) {

    $id = $_POST['idVille'];
    echo "ID de la ville : " . $id . "<br>"; // Debug: Vérification de l'ID reçu
    $nom = mysqli_real_escape_string($connexion, $_POST['nomVille']);
       
        $sql = "UPDATE ville SET nomVille='$nom' WHERE idVille=$id";
    } 
    if (mysqli_query($connexion, $sql)) {
        header("Location: ville.php");
        exit();
    } else {
        echo "Erreur : " . mysqli_error($connexion);
    }
?>