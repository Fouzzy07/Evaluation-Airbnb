<?php
require_once 'config.php';

$sort = isset($_GET['sort']) ? $_GET['sort'] : 'name';
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 10;
$offset = ($page - 1) * $limit;

$orderBy = "name ASC";
switch($sort) {
    case 'name':
        $orderBy = "name ASC";
        break;
    case 'city':
        $orderBy = "neighbourhood_group_cleansed ASC";
        break;
    case 'price':
        $orderBy = "price ASC";
        break;
    case 'host':
        $orderBy = "host_name ASC";
        break;
}

$countQuery = $pdo->query("SELECT COUNT(*) FROM listings");
$total = $countQuery->fetchColumn();
$totalPages = ceil($total / $limit);

$query = $pdo->prepare("SELECT * FROM listings ORDER BY $orderBy LIMIT :limit OFFSET :offset");
$query->bindValue(':limit', $limit, PDO::PARAM_INT);
$query->bindValue(':offset', $offset, PDO::PARAM_INT);
$query->execute();
$listings = $query->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Airbnb : Bordeaux</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Airbnb : Locations à Bordeaux</h1>
        <nav>
            <a href="ajout.php">Ajouter une annonce</a>
        </nav>
    </header>

    <main>
        <div class="filters">
            <label>Trier par :</label>
            <select id="sortSelect" onchange="window.location.href='index.php?sort=' + this.value + '&page=1'">
                <option value="name" <?= $sort === 'name' ? 'selected' : '' ?>>Nom</option>
                <option value="city" <?= $sort === 'city' ? 'selected' : '' ?>>Ville</option>
                <option value="price" <?= $sort === 'price' ? 'selected' : '' ?>>Prix</option>
                <option value="host" <?= $sort === 'host' ? 'selected' : '' ?>>Propriétaire</option>
            </select>
        </div>

        <div class="listings">
            <?php foreach($listings as $listing): ?>
                <div class="listing-card">
                    <img src="<?= htmlspecialchars($listing['picture_url']) ?>" alt="<?= htmlspecialchars($listing['name']) ?>">
                    <div class="listing-info">
                        <h3><?= htmlspecialchars($listing['name']) ?></h3>
                        <p class="price"><?= $listing['price'] ?> € / nuit</p>
                        <p class="location"><?= htmlspecialchars($listing['neighbourhood_group_cleansed']) ?></p>
                        <div class="host">
                            <img src="<?= htmlspecialchars($listing['host_thumbnail_url']) ?>" alt="<?= htmlspecialchars($listing['host_name']) ?>" class="host-thumb">
                            <span><?= htmlspecialchars($listing['host_name']) ?></span>
                        </div>
                        <?php if($listing['review_scores_value']): ?>
                            <p class="rating">★ <?= number_format($listing['review_scores_value'], 2) ?> / 5</p>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="pagination">
            <?php if($page > 1): ?>
                <a href="index.php?sort=<?= $sort ?>&page=<?= $page - 1 ?>">Page précédente</a>
            <?php endif; ?>
            
            <?php for($i = 1; $i <= $totalPages; $i++): ?>
                <a href="index.php?sort=<?= $sort ?>&page=<?= $i ?>" class="<?= $i === $page ? 'active' : '' ?>"><?= $i ?></a>
            <?php endfor; ?>
            
            <?php if($page < $totalPages): ?>
                <a href="index.php?sort=<?= $sort ?>&page=<?= $page + 1 ?>">Page suivante</a>
            <?php endif; ?>
        </div>
    </main>
</body>
</html>