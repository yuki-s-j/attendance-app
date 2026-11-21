# 勤怠管理アプリ

## 環境構築

### Dockerビルド

1. リポジトリをクローンする
2. プロジェクトディレクトリに移動する
3. `.env` ファイルを作成する
4. `.env` のデータベース・メール接続情報を設定する
5. Composerの依存パッケージをインストールする
6. Dockerコンテナを起動する

```bash
git clone git@github.com:yuki-s-j/attendance-app.git
cd attendance-app
cp .env.example .env
docker run --rm \
  -u "$(id -u):$(id -g)" \
  -v "$(pwd):/var/www/html" \
  -w /var/www/html \
  laravelsail/php82-composer:latest \
  composer install
./vendor/bin/sail up -d
```

### Laravel環境設定

1. アプリケーションキーを生成する

```bash
./vendor/bin/sail artisan key:generate
```

### フロントエンド環境設定

1. npmパッケージをインストールする
2. Viteを起動する

```bash
./vendor/bin/sail npm install
./vendor/bin/sail npm run dev
```
※ Viteの起動コマンド（`./vendor/bin/sail npm run dev`）は、別のターミナルで実行し、起動したままにしてください。

### データベース構築

マイグレーションとシーディングを実行する。

```bash
./vendor/bin/sail artisan migrate --seed
```

## 使用技術（実行環境）

- PHP 8.2
- Laravel 10
- MySQL
- Docker / Laravel Sail
- Vite
- Laravel Fortify（導入予定）
- Mailpit
- phpMyAdmin

## ER図

![ER図](docs/er-diagram.png)

## URL

- 開発環境：http://localhost/
- phpMyAdmin：http://localhost:8080/
- Mailpit：http://localhost:8025/

## ログイン情報

※ 認証機能の実装後に、テスト用アカウント情報を追記予定。
