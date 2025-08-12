<?php

require "config.php";
require "DbConnection.php";

$db_connection = new DbConncetion();
$connection = $db_connection->getConnection();

$postsUrl = "https://jsonplaceholder.typicode.com/posts";
$commentsUrl = "https://jsonplaceholder.typicode.com/comments";

$postsSql = "INSERT INTO posts (id, title, body, user_id) VALUES (:id, :title, :body, :user_id)";
$commentsSql = "INSERT INTO comments (id, name, email, body, post_id) VALUES (:id, :name, :email, :body, :post_id)";

$post_import = function ($data, $ins) {
    foreach ($data as $row) {
        try {
            $ins->execute([
                ':id' => $row['id'],
                ':title' => $row['title'],
                ':body' => $row['body'],
                ':user_id' => $row['id']
            ]);
        } catch (PDOException $e) {
            echo "Ошибка при вставке строки: " . $e->getMessage();
            break;
        }
    }
};

$comment_import = function ($data, $ins) {
    foreach ($data as $row) {
        try {
            $ins->execute([
                ':id' => $row['id'],
                ':name' => $row['name'],
                ':email' => $row['email'],
                ':body' => $row['body'],
                ':post_id' => $row['postId']
            ]);
        } catch (PDOException $e) {
            echo "Ошибка при вставке строки: " . $e->getMessage();
            break;
        }
    }
};

// insert($postsUrl, $postsSql, $post_import);
// insert($commentsUrl, $commentsSql, $comment_import);

$postCount = $GLOBALS['connection']->query("SELECT COUNT(*) FROM posts")->fetchColumn();
$commentCount = $GLOBALS['connection']->query("SELECT COUNT(*) FROM comments")->fetchColumn();

print("Загружно $postCount ззаписей и $commentCount комментариев");
print PHP_EOL;

function insert($url, $query, $insert_function)
{

    $json = file_get_contents($url);
    $postData = json_decode($json, true);

    $ins = $GLOBALS['connection']->prepare($query);

    $insert_function($postData, $ins);
}
