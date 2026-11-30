# ==========================================
# 共通のベースイメージ
# ==========================================
FROM php:8.5-fpm as base

WORKDIR /var/www/html

RUN apt-get update && apt-get install -y --no-install-recommends \
    git zip unzip libpq-dev \
    && docker-php-ext-install pdo_pgsql pgsql \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# Composerの導入（最新のマルチステージコピー）
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# ==========================================
# 開発環境用のステージ (dev)
# ==========================================
FROM base AS development

# Xdebugのインストールと有効化
RUN pecl install xdebug && docker-php-ext-enable xdebug

# ★ 追記：依存関係定義ファイルだけをコピーしてインストール
COPY composer.json composer.lock ./
RUN composer install --no-scripts --no-autoloader

# 開発時は compose.yaml の volumes でローカルコードをマウントするため、COPYは不要です
EXPOSE 9000

# ★ 変更：起動時に autoload.php を生成してから php-fpm を立ち上げる
CMD ["sh", "-c", "composer dump-autoload && php-fpm"]

# ==========================================
# 3. 本番環境用ステージ (production)
# ==========================================
FROM base AS production

# ★ 追加：本番用の php.ini をコンテナの初期設定ディレクトリにコピー
COPY docker/php/php-production.ini /usr/local/etc/php/conf.d/php.ini

# 本番用のコード一式をコンテナ内にコピー
COPY . .

# 本番用の最適化をかけてパッケージをインストール（開発用パッケージは除外）
RUN composer install --no-dev --optimize-autoloader

EXPOSE 9000
CMD ["php-fpm"]
