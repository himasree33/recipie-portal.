<?php include 'includes/db.php'; ?>

<?php
// Check if the 'id' parameter exists in the URL and is a valid integer
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $recipe_id = (int) $_GET['id'];
} else {
    // If 'id' is not valid, redirect or show an error
    die("Recipe ID is missing or invalid.");
}

// Query the recipe using the valid recipe ID
$sql = "SELECT * FROM recipes WHERE recipe_id = $recipe_id";
$result = $conn->query($sql);

// If recipe is not found
if ($result->num_rows == 0) {
    die("Recipe not found.");
}

$recipe = $result->fetch_assoc();

// Handle form submission for reviews
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $comment = $conn->real_escape_string($_POST['comment']);
    $rating = (int) $_POST['rating'];
    $conn->query("INSERT INTO reviews (recipe_id, comment, rating) VALUES ($recipe_id, '$comment', $rating)");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title><?= htmlspecialchars($recipe['title']) ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <a href="index.php">← Back to Home</a>
    <h1><?= htmlspecialchars($recipe['title']) ?></h1>
    <img src="<?= htmlspecialchars($recipe['image_url']) ?>" alt="<?= htmlspecialchars($recipe['title']) ?>" width="300">
    <p><strong>Description:</strong> <?= htmlspecialchars($recipe['description']) ?></p>
    <p><strong>Ingredients:</strong><br> <?= nl2br(htmlspecialchars($recipe['ingredients'])) ?></p>
    <p><strong>Instructions:</strong><br> <?= nl2br(htmlspecialchars($recipe['instructions'])) ?></p>
    <p><strong>Cuisine:</strong> <?= htmlspecialchars($recipe['cuisine']) ?> | <strong>Difficulty:</strong> <?= htmlspecialchars($recipe['difficulty']) ?></p>
    <p><strong>Prep Time:</strong> <?= htmlspecialchars($recipe['prep_time']) ?> mins | <strong>Cook Time:</strong> <?= htmlspecialchars($recipe['cook_time']) ?> mins</p>

    <h3>Leave a Review:</h3>
    <form method="POST">
        <textarea name="comment" placeholder="Your comment" required></textarea><br>
        <input type="number" name="rating" min="1" max="5" required> Stars<br>
        <button type="submit">Submit</button>
    </form>

    <h3>Reviews:</h3>
    <?php
    $res = $conn->query("SELECT * FROM reviews WHERE recipe_id = $recipe_id ORDER BY created_at DESC");
    while ($r = $res->fetch_assoc()) {
        echo "<p><strong>Anonymous</strong>: " . htmlspecialchars($r['comment']) . " ({$r['rating']}⭐)</p>";
    }
    ?>
</body>
</html>
