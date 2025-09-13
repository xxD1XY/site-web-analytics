<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Контакты - GadgetBlog</title>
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
    <h2>Контакты</h2>
    <p>Свяжитесь с нами через форму ниже:</p>

    <form method="post" action="send.php">
        <input type="text" name="name" placeholder="Ваше имя" required>
        <input type="email" name="email" placeholder="Ваш email" required>
        <textarea name="message" placeholder="Ваше сообщение" required></textarea>
        <input type="submit" value="Отправить">
    </form>
</div>

<footer>
    <p>&copy; <?php echo date("Y"); ?> GadgetBlog</p>
</footer>
</body>
</html>
