# Simple Blog (PHP · MySQL)

사용자가 글을 쓰고 읽을 수 있는 간단한 블로그 시스템. 기획서는 [企画書.txt](企画書.txt) (일본어).

## 기능 / 機能
- 게시글 작성(제목·내용·이미지 첨부) / 新規投稿
- 이미지 업로드 (`uploads/`) / 画像アップロード
- 목록·상세 보기 / 一覧・詳細表示
- 수정·삭제 / 編集・削除
- 검색 / 検索
- 공통 처리 `common.php` (DB 연결·XSS·CSRF)

## 보안 개선 / セキュリティ改善
처음 작성한 코드를 정보보호 실무 경험 후 다시 점검해 수정했습니다.

| 취약점 | 대응 |
|---|---|
| SQL 인젝션 (검색·조회·수정·삭제) | 모든 쿼리를 Prepared Statement + `bind_param` 으로 변경, id 는 정수 변환 |
| XSS (제목·본문·검색어 출력) | `htmlspecialchars` 공통 함수 `h()` 로 출력 이스케이프 |
| GET 요청 삭제 · CSRF | 삭제를 POST 전용으로 변경, 작성·수정·삭제에 CSRF 토큰 검증 |
| 임의 파일 업로드 | MIME 검사로 이미지(JPG/PNG/GIF/WEBP)만 허용, 5MB 제한, 랜덤 파일명 저장 |

## 실행 방법
1. `sql.sql` 을 MySQL에서 실행해 `simple_blog` DB와 `posts` 테이블 생성
2. XAMPP 등 PHP 환경의 웹 루트에 폴더 복사 후 `index.php` 접속

## Screenshots
<img src="screenshots/01.png" width="32%"> <img src="screenshots/02.png" width="32%"> <img src="screenshots/03.png" width="32%">
