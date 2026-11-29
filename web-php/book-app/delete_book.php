<?php
session_start();

// CSRF 토큰 검증
if(!isset($_SESSION['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
    die('올바르지 않은 요청입니다.');
}

// 'bookdate' 폴더의 책 정보를 가져옵니다.
$books_path = 'bookdata/books.json'; // 'bookdate' 폴더의 경로를 지정합니다.
$json = file_get_contents($books_path);
$books = json_decode($json, true);

// 사용자가 선택한 책 정보를 삭제합니다.
$index = $_POST['id'];
unset($books[$index]);

// 업데이트된 책 정보를 'bookdate' 폴더의 JSON 파일에 저장합니다.
$json = json_encode($books);
file_put_contents($books_path, $json);

// 새로운 이미지 파일 이동
if(move_uploaded_file($_FILES['cover']['tmp_name'], $newUploadFile)) {
    $book['cover'] = $newUploadFile;
} else {
    echo '이미지 저장에 실패했습니다.';
    exit;
}


// 책 정보 열람 페이지로 리다이렉트합니다.
header('Location: view_book_from.php');
exit;
?>
