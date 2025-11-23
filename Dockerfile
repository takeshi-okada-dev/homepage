# PHP 8.2 + Apache
FROM php:8.2-apache

# Apache rewrite モジュール有効化
RUN a2enmod rewrite

# ホスト側の home フォルダをコンテナにコピー
COPY ./home /var/www/html/home

# 所有者とパーミッションを www-data に
RUN chown -R www-data:www-data /var/www/html/home \
    && find /var/www/html/home -type d -exec chmod 755 {} \; \
    && find /var/www/html/home -type f -exec chmod 644 {} \;

# DocumentRoot を home に設定（index.php の require パスに合わせる）
ENV APACHE_DOCUMENT_ROOT /var/www/html
