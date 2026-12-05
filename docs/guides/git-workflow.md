# Git ワークフロー・運用ガイド

本プロジェクトは `frontend/`（Next.js）・`backend/`（Laravel）・`docs/` が1つのリポジトリに同居する **モノレポ構成** を採用しています。
GitHub の Issue 駆動をベースに、`main` ブランチへ **Squash merge** で統合する運用を行います。

---

## 1. ブランチ運用ルール

### ブランチ命名規則
すべての作業ブランチは `main` から派生し、関連する GitHub Issue 番号を含めて作成します。

```text
<種別>/#<Issue番号>-<概要>
```

| ブランチ種別   | 命名例                         | 用途                                                                      |
| :------------- | :----------------------------- | :------------------------------------------------------------------------ |
| **メイン**     | `main`                         | 本番デプロイ（Vercel / Render）と連動する基準ブランチ（直接コミット禁止） |
| **機能追加**   | `feature/#12-user-auth`        | 新機能の実装                                                              |
| **バグ修正**   | `fix/#34-login-validation`     | 不具合の修正                                                              |
| **環境・設定** | `chore/#56-setup-devcontainer` | Dev Containers、パッケージ更新、ドキュメント整備など                      |

---

## 2. 基本の開発サイクル（手順）

1. **[ローカル / コンテナ]** `main` から作業用ブランチを作成する
   ```bash
   git checkout -b feature/#<Issue番号>-<概要>
   ```
2. **[ローカル / コンテナ]** 実装・テスト・ドキュメント更新を行い、コミットする
   ```bash
   git add .
   git commit -m "feat(be): ユーザー登録APIを実装"
   ```
3. **[ローカル / コンテナ]** 作業完了後、リモートブランチへプッシュする
   ```bash
   git push -u origin <作成したブランチ名>
   ```
4. **[ブラウザ]** GitHub へアクセスし、`main` 宛ての Pull Request（PR）を作成する
   * PR のタイトルや説明に `Closes #<Issue番号>` を記載し、マージと同時に Issue が自動で閉じるようにします。
5. **[ブラウザ]** レビュー・CI 確認後、**Squash and merge** で `main` にマージする
   * 作業ブランチ内の細かい試行錯誤コミットを1つにまとめて `main` の履歴を綺麗に保ちます。
6. **[ローカル / コンテナ]** `main` ブランチへ切り替える
   ```bash
   git switch main
   ```
7. **[ローカル / コンテナ]** リモートの最新状態（Squash merge されたコミット）をリベースで取得する
   ```bash
   git pull --rebase
   ```
   * ※ マージ済みの不要なローカルブランチを削除する場合は `git branch -d <作成したブランチ名>` を実行します。
8. **手順 1 に戻る**

---

## 3. コミットメッセージ規約（Conventional Commits）

作業中のコミットおよび Squash merge 時のコミットタイトルには、変更内容と影響範囲（Frontend / Backend / Docs 等）が分かるプレフィックスを付けます。

### フォーマット
```text
<type>(<scope>): <変更内容の要約>
```
※ `<scope>` は任意ですが、モノレポでは `fe` / `be` / `docs` / `infra` を付けると履歴が追いやすくなります。

### 主な `<type>` 一覧
* **`feat`**: 新機能の追加（例：`feat(be): ユーザー登録APIを実装`）
* **`fix`**: バグ修正（例：`fix(fe): ログインフォームのバリデーション表示を修正`）
* **`docs`**: ドキュメントのみの修正（例：`docs: Dev Containersの利用ガイドを追加`）
* **`refactor`**: 機能変更を伴わないリファクタリング（例：`refactor(be): コントローラの処理をServiceクラスへ抽出`）
* **`chore`**: ビルド設定・Dev Container・パッケージ更新など（例：`chore(infra): nginxの動的名前解決設定を追加`）
* **`test`**: テストコードの追加・修正（例：`test(be): タスク作成APIの結合テストを追加`）

---

## 4. モノレポ特有の運用ルール

### ① Frontend と Backend の変更は原則別 PR にする
* デプロイ先が **Frontend = Vercel、Backend = Render** と分離されているため、変更履歴や切り戻し（Revert）を容易にするため、可能な限りレイヤー単位で Issue・PR を分けます。

### ② 自動生成ドキュメントのコミット
* DB スキーマを変更した際は、必ず `tbls` を実行して `docs/database/` 配下の Markdown と `schema.json` を最新化し、同じ PR に含めてコミットします。

---

## 5. Dev Containers 環境で Git を操作する際の注意点

本環境では、リポジトリルート全体が `/workspace` にマウントされており、どの Dev Container（`Frontend` / `Backend` / `Project Root`）のターミナルからでも同じように Git 操作が可能です。

### ① 複数コンテナを同時に開いている場合の注意
* `Frontend` と `Backend` の2ウィンドウを同時に開いている場合、**どちらか一方のターミナルだけで Git 操作（`commit` / `switch` / `pull`）を行う**ようにしてください。
* 両方で同時に Git コマンドやソース管理パネルを操作すると、`.git/index.lock` の競合エラーが発生することがあります。

### ② ターミナルのカレントディレクトリに注意
* `Frontend` コンテナでは `/workspace/frontend`、`Backend` コンテナでは `/workspace/backend` が初期ディレクトリになっています。
* リポジトリ全体の差分確認や一括ステージングを行う場合は、ルートへ移動してから実行すると安全です。
  ```bash
  cd /workspace
  git status
  ```
