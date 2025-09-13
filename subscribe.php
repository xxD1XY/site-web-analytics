<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = htmlspecialchars($_POST['email']);
    echo "<h2>Спасибо за подписку!</h2>";
    echo "<p>Ваш email: $email добавлен в список рассылки.</p>";
    echo "<p><a href='index.php'>Вернуться на главную</a></p>";
}
?>
