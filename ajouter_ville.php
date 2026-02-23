<?php
include 'connexion.php';

if (isset($_POST['submit'])) {
    $nomVille = mysqli_real_escape_string($connexion, trim($_POST['nomVille']));

    if (!empty($nomVille)) {
        $requete = "INSERT INTO Ville (nomVille) VALUES ('$nomVille')";
        $execution = mysqli_query($connexion, $requete);

        if ($execution) {
            header("location: ajouter_ville.php?success=1");
        } else {
            header("location: ajouter_ville.php?error=1");
        }
    } else {
        header("location: ajouter_ville.php?error=1");
    }
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Marches Benin - Ajouter une ville</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
</head>
<body>
    <div class="fixed-top mb-3">
        <?php include('menu.php'); ?>
    </div>

    <div class="container mt-5 pt-5">
        <h4 class="pt-3 mb-3 text-success fw-bold">Ajouter une nouvelle Ville</h4>

        <!-- Alerte de succes -->
        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show">
                Ville ajoutee avec succes !
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Alerte d'erreur -->
        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                Une erreur est survenue. Veuillez reessayer.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Formulaire d'ajout Ville -->
        <form action="ajouter_ville.php" method="post">
            <div class="mb-3">
                <label class="form-label fw-bold">Nom de la Ville</label>
                <input type="text" class="form-control" name="nomVille"
                       placeholder="Ex: Cotonou" required>
            </div>
            <button type="submit" class="btn btn-success" name="submit">
                Ajouter la Ville
            </button>
        </form>
    </div>
    <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>