<?php

require "config.php";
require "DbConnection.php";

$connection = null;

$db_connection = new DbConncetion();
$connection = $db_connection->getConnection();

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['query'])) {
    $query = trim($_POST['query']);

    $search_query = "SELECT posts.title, comments.body FROM comments INNER JOIN posts ON comments.post_id=posts.id WHERE comments.body ILIKE '%$query%'";

    $search_result = $GLOBALS['connection']->query($search_query)->fetchAll();

    echo "<ol>";
    foreach ($search_result as $item) {
    echo "<li>".htmlspecialchars($item['title'])." – ".htmlspecialchars($item['body'])."</li>";
        }
    echo "</ol>";
    
    exit;
}

$result = null

?>

<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Поиск по комментариям</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }

        .container {
            display: flex;
            background-color: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            width: 80%;
            max-width: 1000px;
        }

        .search-form {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            margin-right: 20px;
        }

        input[type="text"] {
            padding: 10px;
            border-radius: 5px;
            border: 1px solid #ccc;
            margin-bottom: 10px;
            font-size: 16px;
            width: 100%;
        }

        button {
            padding: 10px 20px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.3s ease;
        }

        button:hover {
            background-color: #45a049;
        }

        .search-results {
            width: 100%;
            padding: 10px;
            border-radius: 5px;
            background-color: #f9f9f9;
            overflow-y: auto;
            max-height: 400px;
            margin-left: 10px;
        }

        .search-results h3 {
            margin: 0 0 10px 0;
        }

        .search-results ol {
            list-style-position: inside;
            padding-left: 20px;
        }

        .search-results li {
            margin-bottom: 10px;
        }
    </style>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>

<body>

    <div class="container">
        <div class="search-form">
            <h2>Поиск по комментариям</h2>
            <form id="searchForm" action="form.php" method="POST">
                <input type="text" id="searchInput" name="searchInput" placeholder="Введите текст для поиска">
            </form>
        </div>
        <div class="search-results" id="resultsList">
            <h3>Результат поиска:</h3>
        </div>
    </div>

    <script>
        const input = document.getElementById('searchInput');
        const result = document.getElementById('resultsList');

        input.addEventListener('input', () => {
            const value = input.value.trim();

            // Отправляем запрос, только если введено больше 3 символов
            if (value.length >= 3) {
                fetch('form.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded',
                        },
                        body: 'query=' + encodeURIComponent(value)
                    })
                    .then(response => response.text())
                    .then(data => {
                        console.log(data)
                        resultsList.innerHTML = data; // Выводим результат в блок
                    })
                    .catch(err => {
                        resultsList.textContent = 'Ошибка при отправке запроса';
                        console.error(err);
                    });
            } else {
                resultsList.innerHTML = "<h3>Результат поиска:</h3>";
            }
        });
    </script>

</body>

</html>