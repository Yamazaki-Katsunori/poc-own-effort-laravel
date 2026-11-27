FROM node:lts-slim

RUN sh -c "npx -y @liam-hq/cli erd build --format tbls --input docs/db/schema.json --output-dir docs/db/erd && \
    npx -y http-server docs/db/erd -p 8080 -c-1"