# relation-app-practice

## 概要

COACHTECH 教材 Tutorial 9-5「リレーション ハンズオン演習」で作成した成果物です。
1対多（Post/Comment）と多対多（Post/Tag）のリレーションを実装して「ブログシステム」を作成しました。

## 使用技術

- PHP 8.x
- Laravel 10.x
- Eloquent ORM（hasMany / belongsTo / belongsToMany）
- MySQL

## 学んだこと

- 1対多リレーション（hasMany / belongsTo）と多対多リレーション（belongsToMany）の定義
- リレーション越しのデータアクセス（$post->comments など）
- Eager Loading（with()）でN+1問題を回避する仕組み

## 動作確認

### 事前準備（初期データの投入）

コンテナ起動後、以下のコマンドでテスト用のダミーデータをデータベースに作成しました。

```bash
./vendor/bin/sail artisan migrate:fresh --seed
```

### ブラウザでの確認

ブラウザで http://localhost:8080/posts にアクセスして、下記を確認しました。

- 投稿一覧が表示される
- 各投稿にコメント数が表示される
- 各投稿にタグが表示される
- タグをクリックすると絞り込みができる
- 投稿タイトルをクリックすると詳細ページが表示される
