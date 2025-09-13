<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Обзоры - GadgetBlog</title>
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
    <h2>Обзоры гаджетов</h2>
    <p>Здесь вы найдёте детальные обзоры популярных устройств.</p>

    <div class="grid">
        <?php
        $news = json_decode(file_get_contents("news.json"), true);
        foreach ($news as $article) {
            echo "<div class='card'>";
            echo "<img src='images/articles/{$article['image']}' alt='{$article['title']}'>";
            echo "<h4>{$article['title']}</h4>";
            echo "<p>{$article['excerpt']}</p>";
            echo "<a class='readmore' href='article.php?id={$article['id']}'>Читать обзор</a>";
            echo "</div>";
        }
        ?>
    </div>
</div>

<footer>
    <p>&copy; <?php echo date("Y"); ?> GadgetBlog</p>
</footer>
</body>
</html>
