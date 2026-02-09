# 実装計画: WordPressテーマ化

## WordPressテーマ構造
作成した静的サイトを以下の構造でWordPressテーマ化します。

```
sakuma-seitaiin-theme/
├── style.css           # テーマ情報とスタイル
├── index.php           # 基本テンプレート
├── front-page.php      # トップページ用テンプレート (HTMLのメイン部分)
├── header.php          # ヘッダー (<!DOCTYPE> ~ </header>)
├── footer.php          # フッター (<footer> ~ </html>)
└── functions.php       # 機能定義 (CSS読み込み、カスタマイザー設定)
```

## カスタマイズ機能 (Customizer API)
`js/config.js` で行っていた設定を、WordPressの「カスタマイズ」画面で行えるようにします。

### 管理画面で変更可能にする項目
1.  **トップページ設定**
    *   ヒーロー画像
    *   ヘッドライン（キャッチコピー）
    *   サブヘッドライン
2.  **店舗情報**
    *   電話番号
    *   住所
    *   予約リンクURL
3.  **セクションの表示**
    *   各セクションのタイトル変更

## データ移行
- 静的HTML (`index.html`) の内容を `front-page.php` に書き写し、テキスト部分を `get_theme_mod()` 関数に置き換えます。
- CSS (`css/style.css`) をテーマの `style.css` に統合します。
- JS (`js/main.js`) のうち、DOM描画ロジックは不要になるため削除し、UI操作（ハンバーガーメニュー等）のみを残して `functions.php` で読み込みます。
