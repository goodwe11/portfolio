<?php
session_start();
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>
<!DOCTYPE html>
<html>
  <head>
    <title>로그인</title>
  </head>
  <body>
    <h1>로그인</h1>
    <form action="process_login.php" method="POST">
      <label for="email">이메일:</label><br />
      <input type="email" id="email" name="email" required /><br />
      <label for="password">비밀번호:</label><br />
      <input type="password" id="password" name="password" required /><br />
      <input
        type="hidden"
        name="csrf_token"
        value="<?php echo $_SESSION['csrf_token']; ?>"
      />
      <input type="submit" value="로그인" />
    </form>
  </body>
</html>
