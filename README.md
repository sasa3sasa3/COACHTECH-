# COACHTECH お問い合わせフォーム

## 概要

COACHTECHの確認テストで作成した、お問い合わせフォーム・管理アプリです。

## 主な機能

- お問い合わせの入力、確認、送信
- 管理者登録、ログイン、ログアウト
- 管理画面におけるお問い合わせ管理機能（一覧表示、検索、詳細表示、削除）
- 管理画面におけるタグの追加、編集、削除
- 検索結果のcsv出力
- 公開API（お問い合わせ一覧、詳細、登録、更新、削除）

## ER図

```mermaid
erDiagram
    categories ||--o{ contacts : 分類する
    tags ||--o{ contact_tag : タグ付け
    contacts ||--o{ contact_tag : タグ付け
    users
    
users {
    bigint id PK
    string name
    string email "UNIQUE"
    timestamp email_verified_at "NULL許可"
    string password
    string remember_token "NULL許可"
    timestamp created_at
    timestamp updated_at
}

categories{
    bigint id PK
    string content
    timestamp created_at
    timestamp updated_at
}

tags{
    bigint id PK
    string name "UNIQUE"
    timestamp created_at
    timestamp updated_at
}

contacts{
    bigint id PK
    bigint category_id FK
    string first_name
    string last_name
    tinyint gender
    string email
    string tel
    string address
    string building "NULL許可"
    string detail
    timestamp created_at
    timestamp updated_at
}

contact_tag{
    bigint id PK
    bigint contact_id FK
    bigint tag_id FK
    timestamp created_at
    timestamp updated_at
}
```

## 環境構築手順

### 1. リポジトリをクローン

 ```bash
git clon https://github.com/sasa3sasa3/coachtech-contact-form.git

cd contact-formom-app
```
### 2. Composerパッケージのインストール

 ```bash
composer install
```

### 3. 環境設定ファイルの作成

```bash
cp .env.example .env
```

`.env` ファイル内が以下と一致することを確認してください
```html
DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=laravel
DB_USERNAME=sail
DB_PASSWORD=password
```

### 4. コンテナを起動

```bash
./vendor/bin/sail up -d
```
### 5. アプリケーションキーの生成

```bash
./vendor/bin/sail artisan key:generate
```

### 6. データベースのマイグレーションと初期データを登録

```bash
sail artisan migrate --seed
```

既存のデータベースをリセットしたい場合は以下を実行してください
```bash
sail artisan migrate:fresh --seed
```

### 7. フロントエンドの起動

```bash
sail npm run dev
```

`sail npm run dev`は実行したままにしておく必要があります。

### 8. アプリケーションにアクセス

| 画面 | URL |
|---|---|
| お問い合わせフォーム | http://localhost |
| 管理者新規登録 | http://localhost/register |
| ログイン | http://localhost/login |
| 管理画面 | http://localhost/admin |


初期管理者として以下でログインできます
| 項目 | 入力値 |
|---|---|
| メールアドレス | test@example.com |
| パスワード | password |

## 使用技術

- PHP 8.2
- Laravel 10
- MySQL 8.0
- Nginx
- Docker
- phpMyAdmin
- Laravel Fortify
- PHPUnit
- Tailwind CSS

## APIエンドポイント一覧

APIの基本URL：http://localhost/api/v1

| メソッド | パス | 機能 |
|---|---|---|
| GET | /contacts | お問い合わせ一覧取得 |
| POST | /contacts | お問い合わせ登録 |
| GET | /contacts/{contact} | お問い合わせ詳細取得 |
| PUT | /contacts/{contact} | お問い合わせ更新 |
| DELETE | /contacts/{contact} | お問い合わせ削除 |

## 開発環境URL

| 画面 | URL |
|---|---|
| お問い合わせフォーム | http://localhost |
| 管理者新規登録 | http://localhost/register |
| ログイン | http://localhost/login |
| 管理画面 | http://localhost/admin |

## 作成者

佐々木 菜摘
