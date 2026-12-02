# Project Manager（プロジェクト進捗管理アプリ）

チーム全体で複数のプロジェクトと、それに紐づくタスクの進捗を共有・管理できるWebアプリケーションです。  
バックエンド（Laravel / MySQL）を用いたCRUD操作・リレーション設計・認証および権限管理の実装を通じて、Webアプリケーションの基礎構造を理解することを目的に制作しました。

---

## 主な機能

- **ユーザー認証機能**（新規登録・ログイン・ログアウト）
- **チーム共有・権限管理**
  - 登録されたすべてのプロジェクトと作成者をチーム全体で閲覧可能
  - プロジェクトの編集・削除は作成者本人のみに制限するアクセス制御
- **プロジェクト管理（CRUD）**
  - プロジェクトの作成・一覧表示（3列カード形式）・詳細表示・編集・削除
  - ステータス管理（未着手 / 進行中 / 完了）・期限日設定（期限切れの警告表示）
- **絞り込み・検索機能**
  - ステータス別タブ、作成者別プルダウン、キーワードによるリアルタイム絞り込み
- **タスク管理・進捗可視化**
  - プロジェクトごとのタスク追加・完了チェックの切り替え・削除
  - タスクの完了数に応じた進捗率（％）の自動計算とプログレスバー表示

---

## 使用技術

| カテゴリ | 技術 |
| :--- | :--- |
| バックエンド | PHP / Laravel |
| フロントエンド | Blade / Tailwind CSS / Alpine.js / JavaScript |
| データベース | MySQL |
| 開発環境 | Docker (Laravel Sail) / WSL2 (Ubuntu) |

---

## データベース設計（ER構成）

- **users**：ユーザー情報（1対多 → `projects`）
- **projects**：プロジェクト情報（1対多 → `tasks`）
- **tasks**：各プロジェクトに紐づくタスク・完了状態（`is_completed`）

---

## ローカル環境での起動手順（Docker）

Docker がインストールされた環境で、以下のコマンドを実行してください。

```bash
# 1. リポジトリをクローン
git clone [https://github.com/sota-899/project-manager.git](https://github.com/sota-899/project-manager.git)
cd project-manager

# 2. 環境設定ファイルの作成
cp .env.example .env

# 3. 依存パッケージのインストール（Docker経由）
docker run --rm \
    -u "$(id -u):$(id -g)" \
    -v "$(pwd):/var/www/html" \
    -w /var/www/html \
    laravelsail/php83-composer:latest \
    composer install --ignore-platform-reqs

# 4. コンテナの起動
./vendor/bin/sail up -d

# 5. アプリケーションキー生成・マイグレーション・フロントエンドビルド
./vendor/bin/sail artisan key:generate
./vendor/bin/sail artisan migrate
./vendor/bin/sail npm install
./vendor/bin/sail npm run build
```

起動後、ブラウザで `http://localhost` にアクセスしてください。