<?php
require_once 'config.php';

$message = '';

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $picture_url = $_POST['picture_url'];
    $host_name = $_POST['host_name'];
    $host_thumbnail_url = $_POST['host_thumbnail_url'];
    $price = (int)$_POST['price'];
    $neighbourhood = $_POST['neighbourhood'];
    $review_score = !empty($_POST['review_score']) ? (float)$_POST['review_score'] : null;
    
    try {
        $query = $pdo->prepare("INSERT INTO listings (name, picture_url, host_name, host_thumbnail_url, price, neighbourhood_group_cleansed, review_scores_value) VALUES (:name, :picture_url, :host_name, :host_thumbnail_url, :price, :neighbourhood, :review_score)");
        
        $query->execute([
            ':name' => $name,
            ':picture_url' => $picture_url,
            ':host_name' => $host_name,
            ':host_thumbnail_url' => $host_thumbnail_url,
            ':price' => $price,
            ':neighbourhood' => $neighbourhood,
            ':review_score' => $review_score
        ]);
        
        $message = "Annonce ajoutée avec succès !";
    } catch(PDOException $e) {
        $message = "Erreur lors de l'ajout : " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter une annonce : Airbnb</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Ajouter une annonce</h1>
        <nav>
            <a href="index.php">Retour aux annonces</a>
        </nav>
    </header>

    <main>
        <?php if($message): ?>
            <div class="message"><?= $message ?></div>
        <?php endif; ?>

        <form method="POST" class="ajout-form">
            <div class="form-group">
                <label>Nom de l'annonce :</label>
                <input type="text" name="name" required>
            </div>

            <div class="form-group">
                <label>URL de l'image :</label>
                <input type="url" name="picture_url" required>
            </div>

            <div class="form-group">
                <label>Nom du propriétaire :</label>
                <input type="text" name="host_name" required>
            </div>

            <div class="form-group">
                <label>URL photo du propriétaire :</label>
                <input type="url" name="host_thumbnail_url" required>
            </div>

            <div class="form-group">
                <label>Prix par nuit(en euros) :</label>
                <input type="number" name="price" required min="0">
            </div>

            <div class="form-group">
                <label>Ville :</label>
                <input type="text" name="neighbourhood" required>
            </div>

            <div class="form-group">
                <label>Note :</label>
                <input type="number" name="review_score" step="0.01" min="0" max="5">
            </div>

            <button type="submit">Ajouter l'annonce</button>
        </form>
    </main>
</body>
</html>