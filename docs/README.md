# プロジェクトドキュメント一覧

本ディレクトリ（`docs/`）では、開発環境の操作手順、Git 運用ルール、システム構成、および自動生成されるデータベース・API 仕様書を管理しています。

---

## 📁 ディレクトリ構成とリンク

### 1. 開発ガイド・運用ルール（`guides/`）
日々の開発作業や環境構築に関する手順書です。

* **[Dev Containers 開発環境ガイド](./guides/devcontainer.md)**
  * Frontend / Backend / Project Root の3つの開発環境の起動・切り替え手順、パッケージ管理、トラブルシューティング
* **[Git ワークフロー・運用ガイド](./guides/git-workflow.md)**
  * Issue ベースのブランチ命名規則、開発サイクル（Squash merge / `pull --rebase`）、コミット規約、コンテナ内 Git 操作の注意点

---

### 2. システム構成・設計（`architecture/`）
インフラ構成や技術選定の背景を記録するドキュメントです（※必要に応じて追加）。

* **インフラ・コンテナ構成図（`./architecture/infrastructure.md`）**
  * ローカル環境（Docker / Dev Containers / Nginx）と本番環境（Frontend: Vercel / Backend: Render）の全体構成

---

### 3. データベース仕様書（`database/`）
`tbls` および `liam-erd` によって自動生成されるスキーマドキュメント・ER図です。

* **[テーブル定義書・ER図（tbls 出力）](./database/README.md)**
  * ※ DB マイグレーション変更時は、手動編集せず以下のコマンドで最新化してください。
  ```bash
  docker compose --profile docs run --rm tbls
  ```

---

### 4. API 仕様書（`open_api/`）
OpenAPI（Swagger UI）用の API インターフェース定義書です。

* **OpenAPI 仕様ファイル（`./open_api/`）**
  * Frontend / Backend 間のリクエスト・レスポンス仕様の定義

---

## 📝 ドキュメント更新時の基本ルール

1. **手動ドキュメント（`guides/`・`architecture/`）**:
   * 環境設定や運用フローを変更した際は、該当するガイドもあわせて更新し、同じ PR に含めます。
2. **自動生成ドキュメント（`database/`）**:
   * `tbls` により上書き生成されるため、直接の手動編集は行いません。テーブル定義を変更した PR では必ずコマンドを再実行して差分をコミットしてください。
