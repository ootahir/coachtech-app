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
$ composer install
$ cp .env.example .env
$ php artisan key:generate
$ php artisan migrate
$ php artisan db:seed
$ docker-compose exec php composer install
$ docker-compose exec php php artisan key:generate
$ docker-compose exec php php artisan migrate --seed
$ docker-compose exec php php artisan storage:link  # シンボリックリンク作成

```

## 開発環境

- 商品一覧画面（トップ画面）：http://localhost/
- 会員登録画面：http://localhost/register
- ログイン画面：http://localhost/login
- 商品詳細画面：http://localhost/item/{item_id}
- 商品購入画面：http://localhost/purchase/{item_id}
- 送付先住所変更画面：http://localhost/purchase/address/{item_id}
- 商品出品画面：http://localhost/sell
- プロフィール画面：http://localhost/mypage
- プロフィール編集画面（設定画面）：http://localhost/mypage/profile


## 使用技術（実行環境）

- PHP 8.1（php:8.1-fpm）
- Laravel 8.83.8
- MySQL 8.0.26
- nginx 1.21.1
- phpMyAdmin（phpmyadmin/phpmyadmin）
- MailHog（mailhog/mailhog）
