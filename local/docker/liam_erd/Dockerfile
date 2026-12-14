FROM node:lts-slim

WORKDIR /work

# 起動時に毎回ダウンロードしないよう事前にグローバルインストールしておく
RUN npm install -g @liam-hq/cli http-server

# コンテナ起動時に ERD をビルドしてサーバーを立ち上げる
CMD ["sh", "-c", "erd build --format tbls --input docs/database/schema.json --output-dir docs/database/erd && http-server docs/database/erd -p 8080 -c-1"]

# RUN sh -c "npx -y @liam-hq/cli erd build --format tbls --input docs/database/schema.json --output-dir docs/database/erd && \
#     npx -y http-server docs/database/erd -p 8080 -c-1"