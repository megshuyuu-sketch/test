# Vercelへのデプロイ手順

このガイドでは、作成したサイトをGitHubと連携してVercelに公開する手順を説明します。

## 事前準備
1.  **Gitのインストール**: [git-scm.com](https://git-scm.com/) からインストールしてください。
2.  **GitHubアカウント**: [github.com](https://github.com/) でアカウントを作成してください。
3.  **Vercelアカウント**: [vercel.com](https://vercel.com/) でアカウントを作成してください（GitHubアカウントでログインするとスムーズです）。

## デプロイ手順

### 1. GitHubリポジトリの作成
1.  GitHubにログインし、画面右上の「+」ボタンから「New repository」を選択します。
2.  リポジトリ名を入力します（例: `sakuma-seitaiin-web`）。
3.  「Public」（公開）または「Private」（非公開）を選択し、「Create repository」をクリックします。

### 2. ローカルプロジェクトのプッシュ
コマンドプロンプト（またはGit Bashなど）を開き、プロジェクトフォルダ（`Desktop/プログラム/ホームページ`）で以下のコマンドを実行します。

```bash
# 自身の情報設定（初回のみ）
git config --global user.name "あなたの名前"
git config --global user.email "あなたのメールアドレス"

# Git初期化
git init

# ファイル追加
git add .

# コミット
git commit -m "Initial commit: Website remake"

# リモートリポジトリ登録（URLはGitHubで作成したリポジトリのURLに置き換えてください）
git remote add origin https://github.com/あなたのユーザー名/sakuma-seitaiin-web.git

# プッシュ
git push -u origin main
```

### 3. Vercelでプロジェクトをインポート
1.  Vercelのダッシュボードで「Add New...」 -> 「Project」をクリックします。
2.  「Import Git Repository」でGitHubを選択し、先ほど作成したリポジトリ (`sakuma-seitaiin-web`) をインポートします。
3.  **Configure Project** 画面で設定を確認します。
    *   **Framework Preset**: Vite (自動判定されるはずです)
    *   **Build Command**: `vite build`
    *   **Output Directory**: `dist`
4.  「Deploy」ボタンをクリックします。

これで、変更をGitHubにプッシュするたびにVercelが自動的に最新版を公開してくれます。
