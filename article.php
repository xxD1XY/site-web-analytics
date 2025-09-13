<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Статья - GadgetBlog</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <h1>GadgetBlog</h1>
    <nav>
        <a href="index.php">Главная</a>
        <a href="reviews.php">Обзоры</a>
        <a href="about.php">О сайте</a>
        <a href="contact.php">Контакты</a>
    </nav>
</header>

<div class="container">
    <?php
    $news = json_decode(file_get_contents("news.json"), true);
    $id = $_GET['id'] ?? null;
    $article = null;

    foreach ($news as $item) {
        if ($item['id'] == $id) {
            $article = $item;
            break;
        }
    }

    if ($article) {
        echo "<h2>{$article['title']}</h2>";
        echo "<img src='{$article['image']}' alt='{$article['title']}' style='width:100%;max-width:600px;'>";
        echo "<p>{$article['content']}</p>";
    } else {
        echo "<p>Статья не найдена</p>";
    }
    ?>
</div>

<footer>
    <p>&copy; <?php echo date("Y"); ?> GadgetBlog</p>
</footer>
</body>
</html>
