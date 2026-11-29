<?php
session_start();
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>책 정보 업로드</title>
</head>
<body>
    <div>
        <h1>책 정보 업로드</h1>
        <form action="process_upload.php" method="POST" enctype="multipart/form-data">
            <label for="name">책 이름:</label><br>
            <input type="text" id="name" name="name"><br>
            <label for="author">작가:</label><br>
            <input type="text" id="author" name="author"><br>
            <label for="genre">장르:</label><br>
            <input type="text" id="genre" name="genre"><br>
            <label for="cover">책 표지:</label><br>
            <input type="file" id="cover" name="cover"><br>
            <?php
                // CSRF 토큰 생성
                if(empty($_SESSION['csrf_token'])) {
                    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
                }
            ?>
            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
            <input type="submit" value="업로드">
        </form>
    </div>
</body>
</html>

