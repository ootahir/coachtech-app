# 環境構築

## Dockerビルド

```bash
$ git clone https://github.com/ootahir/coachtech-app.git
$ cd coachtech-app
$ docker-compose up -d --build
```

## Laravel環境構築

```bash
$ docker-compose exec php bash
$ cd /var/www
$ composer install
$ cp .env.example .env
$ php artisan key:generate
$ php artisan migrate
$ php artisan db:seed
```

## 開発環境

- アプリトップ（商品一覧）：http://localhost/
- 商品詳細：http://localhost/item/{item_id}
- 会員登録：http://localhost/register
- ログイン：http://localhost/login
- マイページ：http://localhost/mypage
- 商品出品：http://localhost/sell
- phpMyAdmin：http://localhost:8080
- MailHog：http://localhost:8025

## 使用技術（実行環境）

- PHP 8.1（php:8.1-fpm）
- Laravel 8.83.8
- MySQL 8.0.26
- nginx 1.21.1
- phpMyAdmin（phpmyadmin/phpmyadmin）
- MailHog（mailhog/mailhog）
