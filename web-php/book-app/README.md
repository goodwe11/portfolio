# Book App (PHP)

회원제 도서 관리 웹앱. DB 대신 JSON 파일로 데이터를 저장합니다.

## 기능 / 機能
- 회원가입·로그인 — `password_hash` / `password_verify` 로 비밀번호 해시 저장
- 세션 기반 로그인 상태 유지
- CSRF 토큰 검증
- 도서 등록(표지 이미지 업로드)·조회·수정·삭제

## 구조
| 파일 | 역할 |
|---|---|
| `signup_from.php` / `process_signup.php` | 회원가입 |
| `login_from.php` / `process_login.php` | 로그인 |
| `upload_from.php` / `process_upload.php` | 도서 등록 |
| `view_book_from.php`, `edit_book.php`, `delete_book.php` | 조회·수정·삭제 |

## Screenshots
<img src="screenshots/01.png" width="32%"> <img src="screenshots/02.png" width="32%"> <img src="screenshots/03.png" width="32%">
