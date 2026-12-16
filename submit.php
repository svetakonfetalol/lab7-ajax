<?php
header("Content-Type: text/plain; charset=utf-8");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"] ?? "");
    $group = trim($_POST["group"] ?? "");
    $comment = trim($_POST["comment"] ?? "");

    if ($name === "" || $group === "") {
        echo "Заповни, будь ласка, ім'я та групу.";
        exit;
    }

    $entry = date("Y-m-d H:i:s") . " | Ім'я: " . $name . " | Група: " . $group . " | Коментар: " . $comment . PHP_EOL;
    file_put_contents("responses.txt", $entry, FILE_APPEND);

    echo "Анкета прийнята! Ім'я: " . htmlspecialchars($name, ENT_QUOTES, "UTF-8") . ", група: " . htmlspecialchars($group, ENT_QUOTES, "UTF-8") . ".";
} else {
    echo "Очікується POST-запит.";
}
