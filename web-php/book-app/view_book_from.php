<?php
session_start();
$books = array();
$books_path = 'bookdata/books.json'; // 'bookdate' 폴더에서 'books.json' 파일을 찾습니다.
if(file_exists($books_path)) {
    $json = file_get_contents($books_path);
    $books = json_decode($json, true);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>책 정보 보기</title>
</head>
<body>
    <div>
        <h1>업로드된 책 정보</h1>
        <?php foreach($books as $index => $book): ?>
            <h2><?php echo htmlspecialchars($book['name'], ENT_QUOTES, 'UTF-8'); ?></h2>
            <p>작가: <?php echo htmlspecialchars($book['author'], ENT_QUOTES, 'UTF-8'); ?></p>
            <p>장르: <?php echo htmlspecialchars($book['genre'], ENT_QUOTES, 'UTF-8'); ?></p>
            <img src="<?php echo htmlspecialchars($book['cover'], ENT_QUOTES, 'UTF-8'); ?>" alt="Book cover">
            <?php if($book['uploaded_by'] === $_SESSION['email']): ?>
                <!-- 편집 버튼 -->
             <!-- 편집 버튼 -->
                <form action="./edit_book.php" method="post">
                <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                <input type="hidden" name="id" value="<?php echo $book['id']; ?>"> <!-- 책의 고유 ID를 사용하도록 수정 -->
                <input type="hidden" name="from" value="view_book_form.php">
                <button type="submit">편집</button>
                </form>



                <!-- 삭제 버튼 -->
                <form action="./delete_book.php" method="post" onsubmit="return confirm('정말로 삭제하겠습니다?');">
                <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                <input type="hidden" name="id" value="<?php echo $index; ?>">
                <input type="hidden" name="from" value="view_book_form.php"> <!-- 여기에 'from'을 추가 -->
                <button type="submit">삭제</button>
                </form>

            <?php endif; ?>

            <hr>
        <?php endforeach; ?>
    </div>
</body>
</html>
