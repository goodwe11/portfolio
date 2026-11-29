# Highway Rush (Unity 3D · C#)

고속도로를 역방향으로 달려 터널에 도착하는 3D 주행 게임. 설명서: [ゲームの説明.txt](ゲームの説明.txt) (일본어)

- 1인칭/3인칭 시점 선택, 플레이 중 `F` 키로 전환
- 난이도 Easy / Medium / Hard — 난이도별 차량 스폰 비율 조정
- 차량 랜덤 스폰, 일정 시간 후 비행기 스폰 (`SpawnVehicles.cs`)
- 속도 표시, 속도에 따른 기어 변경 효과음 (`CarAudio.cs`)
- 도착 시 클리어 기록 표시 (`GoalHandler.cs`, `GameManager.cs`)
