# 本リポジトリで利用するコマンドメモ

## DBドキュメント・ER図の更新（tbls / Liam ERD）

マイグレーションの作成・更新後に、DBドキュメント（Markdown / `schema.json`）とブラウザ上のER図を更新する手順です。

### 前提条件
* `db` コンテナ（およびマイグレーション済みの `backend` コンテナ）が起動していること
* **ホスト側のターミナル**（プロジェクトルート `poc-own-effrot-laravel`）で実行すること

### 実行手順

```sh
# 1. tbls でドキュメントと schema.json を再生成
docker compose run --rm --no-deps tbls

# 2. Liam ERD を起動（または再起動）して最新の schema.json を反映
docker compose up -d --no-deps --force-recreate liam-erd
```

### 確認・停止
* **ER図の確認URL**: http://localhost:8081
* **停止する場合**:
  ```sh
  docker compose stop liam-erd
  ```
