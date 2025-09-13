<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>GadgetBlog</title>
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
    <h2>Добро пожаловать в GadgetBlog</h2>
    <p>Новости, обзоры и аналитика о современных гаджетах.</p>

    <h3>Последние новости</h3>
    <div class="grid">
        <?php
        $news = json_decode(file_get_contents("news.json"), true);
        foreach (array_slice($news, 0, 3) as $article) {
            echo "<div class='card'>";
            echo "<img src='{$article['image']}' alt='{$article['title']}'>"; // <-- исправлено
            echo "<h4>{$article['title']}</h4>";
            echo "<p>{$article['excerpt']}</p>";
            echo "<a class='readmore' href='article.php?id={$article['id']}'>Читать далее</a>";
            echo "</div>";
        }
        ?>

    </div>

    <h3>Подписка на рассылку</h3>
    <form method="post" action="subscribe.php">
        <input type="email" name="email" placeholder="Введите ваш email" required>
        <input type="submit" value="Подписаться">
    </form>
</div>

<footer>
    <p>&copy; <?php echo date("Y"); ?> GadgetBlog</p>
</footer>
</body>
</html>
