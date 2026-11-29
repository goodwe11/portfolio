<?php
session_start();

// CSRF 토큰 검증
if($_REQUEST['csrf_token'] !== $_SESSION['csrf_token']) {
    die('올바르지 않은 요청입니다.');
}

// 사용자가 입력한 책 정보를 가져옵니다.
$name = $_POST['name'];
$author = $_POST['author'];
$genre = $_POST['genre'];

$books = [];
$books_path = 'bookdata/books.json';
if(file_exists($books_path)) {
    $json = file_get_contents($books_path);
    $books = json_decode($json, true);
}

$cover = $_FILES['cover'];
$id = count($books) + 1;
$extension = pathinfo($cover['name'], PATHINFO_EXTENSION);
$cover_path = 'covers/' . $id . 'cover.' . $extension;

// 책 정보를 배열로 만듭니다.
// 새로운 책정보가 추가될 때마다 고유한 ID를 생성해줍니다.
$book = [
    'id' => $id,
    'name' => $name,
    'author' => $author,
    'genre' => $genre,
    'cover' => $cover_path,
    'uploaded_by' => $_SESSION['email'], // 업로드한 사용자의 아이디를 저장합니다.
];

if(move_uploaded_file($cover['tmp_name'], $cover_path)) {
    $books[] = $book;

    // 책 정보를 JSON 형식으로 변환합니다.
    $books_json = json_encode($books);

    // JSON 파일을 생성하거나 덮어씁니다.
    file_put_contents($books_path, $books_json);

    // 책 정보 열람 페이지로 리다이렉트합니다.
    header('Location: view_book_from.php');
    exit;
}
?>
