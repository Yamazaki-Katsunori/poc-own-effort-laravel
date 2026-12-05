#!/usr/bin/env bash
set -e

echo "[Backend]: PostCreateCommand Start";

# 2. オートロードとパッケージ検出の生成
composer dump-autoload;

echo "[Backend]: Execute Completed";

