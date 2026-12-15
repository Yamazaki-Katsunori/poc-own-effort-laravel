FROM node:lts-slim

WORKDIR /workspace

# 事前にグローバルインストール
RUN npm install -g @liam-hq/cli http-server

# ポートを compose.yaml の転送先 (8080) に合わせる
CMD ["sh", "-c", "npx --no-install @liam-hq/cli erd build --input docs/database/schema.json --format tbls --output-dir /tmp/erd && http-server /tmp/erd -p 8080 -c-1"]
