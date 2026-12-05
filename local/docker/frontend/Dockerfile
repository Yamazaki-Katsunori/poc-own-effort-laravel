# ==========================================
# 1. 共通ベースステージ (base)
# ==========================================
FROM node:lts-alpine AS base

WORKDIR /app

# 必要な最小限のツール（Alpine用）のインストール
RUN apk add --no-cache libc6-compat

# ★ corepack の行は削除し、バージョンを指定して強制上書きインストールする
RUN npm install -g --force pnpm@11.29.0

# package.json と pnpm-lock.yaml をコピー
COPY package*.json pnpm-lock.yaml* ./

# ==========================================
# 2. 開発環境用ステージ (development)
# ==========================================
FROM base AS development

# ★ 追加：開発環境での Git 操作・VS Code 連携用に git をインストール
RUN apk add --no-cache git

# 開発環境に必要な依存関係をすべてインストール
RUN pnpm install

# ローカル開発では compose.yaml でソースをマウントするため、COPY は不要です
EXPOSE 3000
ENV PORT=3000
ENV HOSTNAME="0.0.0.0"

CMD ["pnpm", "run", "dev"]
