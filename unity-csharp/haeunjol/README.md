# 하은절 HaeunJol (Unity · C#) — 졸업작품

디지털할리우드대학교 졸업작품. 한국 전통 설화를 배경으로 한 2D 탄막 회피 액션.

- 2인 개발 · 6개월 · 튜토리얼 포함 4개 스테이지 · 플레이 타임 약 20분
- 적 스폰 / 보스 패턴 / 스킬 / UI 를 모듈로 분리 (C# 클래스 약 50개, 약 5,500줄)
- 보스 패턴: 분신 소환, 지면 흔들기에 의한 조작 반전
- UI 패널 기반 튜토리얼, 일본어 대화 이벤트(스킵 지원)

## 해결한 문제
무적 상태에서도 보스 분신의 공격이 들어가고, 무적 종료 프레임에 판정이 꼬여 게임이 멈추는 문제.
조건문을 덧붙이는 식의 수정이 계속 다른 곳을 깨뜨려, 스크립트 구조를 다시 분석했고
원인이 **상태 판정 시점과 이벤트 실행 순서**에 있음을 확인. 실행 순서를 정리하고 예외 처리를 보강해 해결.

## 영상
▶ https://youtu.be/MywG2d-7H9c

## Screenshots
<img src="screenshots/01.png" width="15%"> <img src="screenshots/02.png" width="15%"> <img src="screenshots/03.png" width="15%"> <img src="screenshots/04.png" width="15%"> <img src="screenshots/05.png" width="15%"> <img src="screenshots/06.png" width="15%">
