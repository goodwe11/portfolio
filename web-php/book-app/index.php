<?php
    // 세션 시작
    session_start();

    // CSRF 토큰 생성
    if(empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
?>
    
<!DOCTYPE html>
<html>
  <head>
    <title>로그인 및 회원가입 페이지</title>
    
  </head>
  <body>
    <div>
      <h1>환영합니다!</h1>
      <button onclick="location.href='./login_from.php'">로그인</button>
      <button onclick="location.href='./signup_from.php'">회원가입</button>
    </div>
  </body>
</html>
