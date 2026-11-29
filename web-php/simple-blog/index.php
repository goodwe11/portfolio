<?php
require 'common.php';

$search_query = '';
if (isset($_GET['search']) && $_GET['search'] !== '') {
    $search_query = $_GET['search'];
    // プリペアドステートメントで検索 (SQLインジェクション対策)
    $stmt = $mysqli->prepare("SELECT * FROM posts WHERE title LIKE ? OR content LIKE ? ORDER BY created_at DESC");
    $like = '%' . $search_query . '%';
    $stmt->bind_param("ss", $like, $like);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $mysqli->query("SELECT * FROM posts ORDER BY created_at DESC");
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Simple Blog</title>
</head>
<body>
    <h1>Simple Blog</h1>
    <form method="GET">
        <input type="text" name="search" value="<?php echo h($search_query); ?>" placeholder="検索...">
        <button type="submit">検索</button>
    </form>
    <a href="create.php">新規投稿</a>
    <ul>
        <?php while($row = $result->fetch_assoc()): ?>
            <li>
                <a href="view.php?id=<?php echo (int)$row['id']; ?>"><?php echo h($row['title']); ?></a>
                <a href="edit.php?id=<?php echo (int)$row['id']; ?>">編集</a>
                <!-- 削除は POST + CSRFトークンで送信 -->
                <form method="POST" action="delete.php" style="display:inline" onsubmit="return confirm('削除しますか？');">
                    <input type="hidden" name="id" value="<?php echo (int)$row['id']; ?>">
                    <input type="hidden" name="csrf_token" value="<?php echo h(csrf_token()); ?>">
                    <button type="submit">削除</button>
                </form>
            </li>
        <?php endwhile; ?>
    </ul>
</body>
</html>
