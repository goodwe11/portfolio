<?php
require 'common.php';

$id = get_id($_SERVER['REQUEST_METHOD'] === 'POST' ? $_POST : $_GET);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $title = $_POST['title'];
    $content = $_POST['content'];

    $stmt = $mysqli->prepare("UPDATE posts SET title = ?, content = ? WHERE id = ?");
    $stmt->bind_param("ssi", $title, $content, $id);
    $stmt->execute();
    $stmt->close();

    header("Location: index.php");
    exit;
}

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
    <title>Edit Post</title>
</head>
<body>
    <h1>投稿編集</h1>
    <form method="POST">
        <input type="hidden" name="id" value="<?php echo (int)$post['id']; ?>">
        <input type="hidden" name="csrf_token" value="<?php echo h(csrf_token()); ?>">
        <label>タイトル:</label>
        <input type="text" name="title" value="<?php echo h($post['title']); ?>" required>
        <br>
        <label>内容:</label>
        <textarea name="content" required><?php echo h($post['content']); ?></textarea>
        <br>
        <button type="submit">更新</button>
    </form>
    <a href="index.php">戻る</a>
</body>
</html>
