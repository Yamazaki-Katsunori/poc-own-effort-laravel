# Dev Containers 開発環境ガイド

本プロジェクトでは、VS Code の **Dev Containers** を利用して、Frontend / Backend / 共通作業（ドキュメント生成等）の3つの開発環境を切り替えられる構成を採用しています。

---

## 1. 開発環境の構成と使い分け

用途に応じて、3つの Dev Container から選択して起動します。

| 環境名                                    | 対象サービス        | 起動されるコンテナ     | 主な用途・アクセスURL                                                        |
| :---------------------------------------- | :------------------ | :--------------------- | :--------------------------------------------------------------------------- |
| **Frontend (Next.js)**                    | `frontend`          | `frontend` のみ        | 画面実装・デザイン調整・モック開発<br>URL: `http://localhost:3000`           |
| **Backend (Laravel)**                     | `backend`           | `backend`, `db`, `web` | API 実装・DB 操作・マイグレーション<br>URL: `http://localhost:8080/api`      |
| **Project Root (Docs / OpenAPI / Tools)** | `workspace`（単体） | `poc-workspace` のみ   | `tbls` / `liam-erd` による DB ドキュメント生成、OpenAPI 生成、全体構成の編集 |

### 設計のポイント
* **軽量な単体起動**: Frontend 作業時は重い DB や PHP コンテナを立ち上げず、Next.js 単体で高速に動作します。
* **シームレスなフルスタック連携**: Backend を起動した状態で後から Frontend を起動すると、Nginx（`web`）の動的名前解決機能（`resolver 127.0.0.11`）により、再起動なしで `http://localhost:8080` 経由のフルスタック連携が自動で有効になります。
* **ウィンドウ終了時の挙動**:
  * `Frontend` / `Backend`: ウィンドウを閉じたら、起動したコンテナも（`stopContainer`）自動停止します。
  * `Project Root`: ウィンドウを閉じるとコンテナも自動停止（`stopContainer`）します。

---

## 2. 基本的な使い方（起動・切り替え・終了）

### ① 初回起動手順
1. ホストPCの VS Code でプロジェクトルート（`poc-own-effort-laravel`）を開きます。
2. コマンドパレット（`Cmd + Shift + P` / `Ctrl + Shift + P`）を開き、**`Dev Containers: Reopen in Container`** を実行します。
3. 表示される選択肢から、作業したい環境（`Frontend` / `Backend` / `Project Root`）を選択します。

### ② 別環境へ切り替える場合（1ウィンドウ運用）
* コンテナ接続中の状態から別のコンテナへ直接 `Reopen in Container` を実行すると、コンテナがネストして重複作成される場合があります。
* 切り替える際は、必ず一度 **`Dev Containers: Reopen Folder Locally`** でローカルに戻ってから、再度 `Reopen in Container` を実行してください。

### ③ 2ウィンドウで並行作業する場合（Frontend + Backend 同時起動など）
1. `Cmd + Shift + N`（`Ctrl + Shift + N`）で新しい VS Code ウィンドウを開きます。
2. `Ctrl + R`（File > Open Recent）から、履歴にある開きたいコンテナ（例：`backend [Dev Container: Backend (Laravel)]`）を選択します。

### ④ 作業終了時（全コンテナの一括停止）
1日の作業を終えてすべてのコンテナを停止する場合は、ホスト側のターミナル（または Docker Desktop）から停止します。

※ホスト側のターミナルで実行するコマンド
```bash
docker compose down
```

---

## 3. パッケージ管理・日常コマンド

本環境では、名前付きボリューム（`frontend-node-modules` / `backend-vendor`）をサーバー実行パスと VS Code 作業パス（`/workspace/...`）の両方に同時マウントしています。そのため、**VS Code のターミナル上で1回実行するだけで両方へ即時反映**されます。

### Frontend（`/workspace/frontend`）
```bash
# パッケージの追加・削除
pnpm add <package-name>
pnpm remove <package-name>
```

### Backend（`/workspace/backend`）
```bash
# パッケージの追加・削除
composer require <package-name>
composer remove <package-name>

# マイグレーション・Artisan コマンド
php artisan migrate
php artisan test
```

### ドキュメント生成（`Project Root` またはホスト側ターミナル）
`tbls` や `liam-erd` は `profiles: ["docs"]` が設定されているため、通常の Dev Container 起動時には立ち上がりません。更新が必要な時のみ以下のコマンドを実行します。

```bash
# DBスキーマドキュメント・schema.json の生成（db コンテナが起動している必要があります）
docker compose --profile docs run --rm tbls

# Liam ERD のビルド・プレビュー起動（http://localhost:8081）
docker compose --profile docs up liam-erd
```

---

## 4. トラブルシューティング

### 拡張機能や設定ファイルを変更したのに反映されない
Dev Container の設定（`devcontainer.json` や `Dockerfile`、`post_create.sh`）を変更した場合は、コマンドパレットから以下を実行してください。
* **`Dev Containers: Rebuild Container`**（通常のリビルド）
* `Dockerfile` のパッケージ構成などを大きく変えた場合：**`Dev Containers: Rebuild Without Cache and Reopen in Container`**

### 依存パッケージ（`node_modules` / `vendor`）が壊れた・同期ズレが起きた場合
名前付きボリュームを一度削除してコンテナを作り直すことでクリーンな状態にリセットできます。
```bash
# ホスト側のターミナルでボリュームごと削除
docker compose down -v
```
その後、VS Code から再度 `Reopen in Container` を実行してください。
