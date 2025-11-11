<?php
// Database connection
$host = "localhost";
$user = "root";
$password = "12345";
$dbname = "recipe_website_2";

$conn = mysqli_connect($host, $user, $password, $dbname);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Function to display a table
function displayTable($title, $headers, $keys, $query, $conn) {
    $result = mysqli_query($conn, $query);
    if (!$result) {
        echo "<h2>$title</h2><p>Error: " . mysqli_error($conn) . "</p>";
        return;
    }

    echo "<h2>$title</h2>";
    echo "<table border='1' cellpadding='10' cellspacing='0'><tr>";
    foreach ($headers as $header) {
        echo "<th>$header</th>";
    }
    echo "</tr>";

    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>";
        foreach ($keys as $key) {
            echo "<td>" . htmlspecialchars($row[$key]) . "</td>";
        }
        echo "</tr>";
    }
    echo "</table><br>";
}

// Categories
displayTable(
    "Categories",
    ["Category ID", "Name"],
    ["category_id", "name"],
    "SELECT category_id, name FROM categories",
    $conn
);

// Recipes
displayTable(
    "Recipes",
    ["Recipe ID", "Title", "Category", "Ingredients", "Instructions"],
    ["recipe_id", "title", "category", "ingredients", "instructions"],
    "SELECT recipes.recipe_id, recipes.title, categories.name AS category, recipes.ingredients, recipes.instructions 
     FROM recipes 
     LEFT JOIN categories ON recipes.category_id = categories.category_id",
    $conn
);

// Reviews
displayTable(
    "Reviews",
    ["Review ID", "Recipe", "User", "Rating", "Comment"],
    ["review_id", "recipe", "user", "rating", "comment"],
    "SELECT reviews.review_id, recipes.title AS recipe, users.username AS user, reviews.rating, reviews.comment 
     FROM reviews 
     LEFT JOIN recipes ON reviews.recipe_id = recipes.recipe_id 
     LEFT JOIN users ON reviews.user_id = users.user_id",
    $conn
);

// Users
displayTable(
    "Users",
    ["User ID", "Username", "Email"],
    ["user_id", "username", "email"],
    "SELECT user_id, username, email FROM users",
    $conn
);

// Close connection
mysqli_close($conn);
?>
