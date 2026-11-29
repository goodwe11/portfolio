<?php
require 'common.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $title = $_POST['title'];
    $content = $_POST['content'];
    $image_path = '';

    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        // 画像ファイルのみ許可 (PHPファイルなどのアップロードを防止)
        $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/gif' => 'gif', 'image/webp' => 'webp'];
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($_FILES['image']['tmp_name']);

        if (!isset($allowed[$mime])) {
            $error = '画像ファイル (JPG / PNG / GIF / WEBP) のみアップロードできます。';
        } elseif ($_FILES['image']['size'] > 5 * 1024 * 1024) {
            $error = '画像サイズは 5MB 以下にしてください。';
        } else {
            // 元のファイル名は使わず、ランダムな名前で保存
            $image_path = 'uploads/' . bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
            move_uploaded_file($_FILES['image']['tmp_name'], $image_path);
        }
    }

    if ($error === '') {
        $stmt = $mysqli->prepare("INSERT INTO posts (title, content, image_path) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $title, $content, $image_path);
        $stmt->execute();
        $stmt->close();

        header("Location: index.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Create Post</title>
</head>
<body>
    <h1>新規投稿</h1>
    <?php if ($error): ?>
        <p style="color: red;"><?php echo h($error); ?></p>
    <?php endif; ?>
    <form method="POST" enctype="multipart/form-data">
        <input type="hidden" name="csrf_token" value="<?php echo h(csrf_token()); ?>">
        <label>タイトル:</label>
        <input type="text" name="title" required>
        <br>
        <label>内容:</label>
        <textarea name="content" required></textarea>
        <br>
        <label>画像:</label>
        <input type="file" name="image" accept="image/*">
        <br>
        <button type="submit">投稿</button>
    </form>
    <a href="index.php">戻る</a>
</body>
</html>
