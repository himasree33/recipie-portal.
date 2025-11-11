<?php include 'includes/db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Recipe Portal</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <h1>Recipe Portal</h1>
    <form method="GET" action="index.php">
        <input type="text" name="search" placeholder="Search recipes...">
        <select name="cuisine">
            <option value="">All Cuisines</option>
            <option value="Indian">Indian</option>
            <option value="Italian">Italian</option>
            <option value="Mexican">Mexican</option>
        </select>
        <button type="submit">Search</button>
    </form>
    <div class="recipe-container">
        <?php
        $search = $_GET['search'] ?? '';
        $cuisine = $_GET['cuisine'] ?? '';
        $sql = "SELECT recipe_id, title, image_url FROM recipes WHERE title LIKE '%$search%'";
        if ($cuisine) $sql .= " AND cuisine = '$cuisine'";
        $sql .= " LIMIT 10";
        $result = $conn->query($sql);
        while ($row = $result->fetch_assoc()) {
            echo '<div class="recipe-card">';
            echo '<a href="recipe.php?id=' . $row['recipe_id'] . '">';
            echo '<img src="' . $row['image_url'] . '" alt="' . $row['title'] . '">';
            echo '<h3>' . $row['title'] . '</h3>';
            echo '</a>';
            echo '</div>';
        }
        ?>
    </div>
    <a href="add_recipe.php">Add New Recipe</a>
</body>
</html>
        