<?php include 'includes/db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Recipe</title>
</head>
<body>
    <h1>Add a New Recipe</h1>
    <form method="POST">
        <input type="text" name="title" placeholder="Title" required><br>
        <textarea name="description" placeholder="Description" required></textarea><br>
        <textarea name="ingredients" placeholder="Ingredients" required></textarea><br>
        <textarea name="instructions" placeholder="Instructions" required></textarea><br>
        <input type="text" name="image_url" placeholder="Image URL"><br>
        <input type="text" name="cuisine" placeholder="Cuisine"><br>
        <input type="text" name="difficulty" placeholder="Difficulty"><br>
        <input type="number" name="prep_time" placeholder="Prep Time"><br>
        <input type="number" name="cook_time" placeholder="Cook Time"><br>
        <button type="submit">Add Recipe</button>
    </form>
    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $title = $_POST['title'];
        $desc = $_POST['description'];
        $ing = $_POST['ingredients'];
        $inst = $_POST['instructions'];
        $img = $_POST['image_url'];
        $cui = $_POST['cuisine'];
        $diff = $_POST['difficulty'];
        $prep = $_POST['prep_time'];
        $cook = $_POST['cook_time'];
        $sql = "INSERT INTO recipes (title, description, ingredients, instructions, image_url, cuisine, difficulty, prep_time, cook_time)
                VALUES ('$title', '$desc', '$ing', '$inst', '$img', '$cui', '$diff', $prep, $cook)";
        $conn->query($sql);
        echo "<p>Recipe added!</p>";
    }
    ?>
</body>
</html>
