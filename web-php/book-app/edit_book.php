<?php
    session_start();
    // CSRF 토큰 확인
    if($_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        die('CSRF token validation failed.');
    }

    // JSON 파일에서 데이터 읽기
    $json = file_get_contents('bookdata/books.json');
    $data = json_decode($json, true);

    // POST로 받은 ID를 사용하여 책 찾기
    $bookId = $_POST['id'];
    $book = null;
    foreach($data as $index => $item) {
        if($item['id'] == $bookId) {
            $book = &$data[$index];
            break;
        }
    }

    // 책 정보 업데이트
    if($book !== null) {
        if(isset($_POST['name'])) {
            $book['name'] = $_POST['name'];
        }
        if(isset($_POST['author'])) {
            $book['author'] = $_POST['author'];
        }
        if(isset($_POST['genre'])) {
            $book['genre'] = $_POST['genre'];
        }
        // 파일 업로드 처리
       
        if(isset($_FILES['cover']) && $_FILES['cover']['error'] == UPLOAD_ERR_OK) {
            $uploadDir = 'covers/';
            $newUploadFile = $uploadDir . $book['id'] . 'cover.' . pathinfo($_FILES['cover']['name'], PATHINFO_EXTENSION);
    
            // 기존 이미지 파일이 있으면 삭제
            if(file_exists($book['cover'])) {
                unlink($book['cover']);
            }

            // 새로운 이미지 파일 이동
            if(move_uploaded_file($_FILES['cover']['tmp_name'], $newUploadFile)) {
                $book['cover'] = $newUploadFile;
            } 
    



               // 새로운 이미지 파일 이동
               if(move_uploaded_file($_FILES['cover']['tmp_name'], $newUploadFile)) {
                $book['cover'] = $newUploadFile;
            }

               // 업데이트된 데이터를 다시 JSON 파일에 저장
               $json = json_encode($data, JSON_PRETTY_PRINT);
               file_put_contents('bookdata/books.json', $json);

               // 편집 완료 후 view_book_form.php로 리다이렉트
               header('Location: view_book_from.php');
               exit;

        }
    }

        
        
        


    
?>


<!DOCTYPE html>
<html>
<head>
    <title>책 정보 편집</title>
</head>
<body>
    <div>
        <h1>책 정보 편집</h1>
        <form action="edit_book.php" method="POST" enctype="multipart/form-data">
            <label for="name">책 이름:</label><br>
            <input type="text" id="name" name="name" value="<?php echo $book['name']; ?>"><br>
            <label for="author">작가:</label><br>
            <input type="text" id="author" name="author" value="<?php echo $book['author']; ?>"><br>
            <label for="genre">장르:</label><br>
            <input type="text" id="genre" name="genre" value="<?php echo $book['genre']; ?>"><br>
            <label for="cover">책 표지:</label><br>
            <input type="file" id="cover" name="cover"><br>
            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
            <input type="hidden" name="id" value="<?php echo $book['id']; ?>">
            <input type="submit" value="편집 완료">
        </form>
    </div>
</body>
</html>

