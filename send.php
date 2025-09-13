<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $message = htmlspecialchars($_POST['message']);

    // Пока просто выводим на экран (можно прикрутить почту)
    echo "<h2>Спасибо, $name!</h2>";
    echo "<p>Ваше сообщение отправлено:</p>";
    echo "<p><b>Email:</b> $email</p>";
    echo "<p><b>Текст:</b> $message</p>";
    echo "<p><a href='index.php'>Вернуться на сайт</a></p>";
}
?>
