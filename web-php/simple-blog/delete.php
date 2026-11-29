<?php
require 'common.php';

// 削除は POST のみ受け付ける (GETリンクによる意図しない削除を防止)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('許可されていないリクエストです。');
}
verify_csrf();

$id = get_id($_POST);
$stmt = $mysqli->prepare("DELETE FROM posts WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->close();

header("Location: index.php");
exit;
