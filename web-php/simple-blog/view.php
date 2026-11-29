<?php
require 'common.php';

$id = get_id($_GET);
$stmt = $mysqli->prepare("SELECT * FROM posts WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$post = $stmt->get_result()->fetch_assoc();

if (!$post) {
    http_response_code(404);
    exit('投稿が見つかりません。');
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title><?php echo h($post['title']); ?></title>
</head>
<body>
    <h1><?php echo h($post['title']); ?></h1>
    <?php if ($post['image_path']): ?>
        <img src="<?php echo h($post['image_path']); ?>" alt="投稿画像" style="max-width: 100%;">
    <?php endif; ?>
    <p><?php echo nl2br(h($post['content'])); ?></p>
    <a href="index.php">戻る</a>
</body>
</html>
