# Chat App

Laravel 13で作られたチャットアプリです。

## ローカル開発環境（Docker）

Docker DesktopとDocker Compose v2を使います。PHP、Composer、Node.jsを個別にインストールする必要はありません。データベースにはSupabaseを使います。

初回はリポジトリのルートで実行します。

```sh
make setup
# .env にSupabaseのConnect情報を設定
make start
```

ブラウザで [http://localhost:8000](http://localhost:8000) を開きます。PHPアプリはポート8000、Viteの開発サーバーはポート5173で動き、CSSとJavaScriptの変更を反映します。初回起動時にComposer依存関係のインストール、アプリケーションキーの生成、DBマイグレーションを行います。

停止するときは `Ctrl+C` または別のターミナルで次を実行します。

```sh
make stop
```

### よく使うコマンド

```sh
make logs                          # コンテナのログを見る
docker compose exec app sh         # アプリコンテナに入る
docker compose exec app php artisan migrate
docker compose exec app composer install
docker compose exec vite npm ci    # package-lock.json変更後に依存関係を更新
```

### データベースを空にして作り直す

> **注意:** `migrate:fresh`は、`.env`で接続しているSupabaseデータベースの全テーブルを削除してからマイグレーションを実行します。ユーザーやチャットのデータも消えるため、破棄してよい開発用DBでのみ実行してください。

```sh
docker compose exec app php artisan migrate:fresh
```

ローカル開発ではメールを送信せず、Laravelのログに記録します。データベースはSupabase上にあり、ローカルのPostgreSQLコンテナは起動しません。

### Supabase接続設定

`.env.example`には接続情報を含めていません。`make setup`後、Supabaseダッシュボードの **Connect** に表示される値を`.env`に設定してください。

```env
DB_CONNECTION=pgsql
DB_HOST=<Connectに表示されたホスト>
DB_PORT=<Connectに表示されたポート>
DB_DATABASE=postgres
DB_USERNAME=<Connectに表示されたユーザー名>
DB_PASSWORD=<データベースパスワード>
DB_SSLMODE=require
```

IPv4環境ではSession Poolerの接続情報を使います。パスワードはリポジトリにコミットしないでください。

## 技術構成

- Laravel 13 / PHP 8.6
- PostgreSQL（Supabase）
- Vite / Node.js 26
- Laravel Breeze

## 既知の課題

- 同じ名前のユーザーが存在する場合の処理
- アイコン機能は未実装
- ユーザー情報を変更した際の処理
