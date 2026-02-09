// さくま整体院 ホームページ設定ファイル
// このファイルを編集することで、テキストや画像を変更できます。

const SITE_CONFIG = {
    // 基本情報
    meta: {
        title: "さくま整体院 | 南茨木・摂津市の慢性痛専門整体",
        description: "南茨木・摂津市にある「さくま整体院」。肩こり、腰痛、頭痛など、どこに行っても良くならなかった慢性痛に対応。バキバキしない優しい「さくま式バランス整体」で根本改善を目指します。",
        keywords: "南茨木, 摂津, 整体, 腰痛, 肩こり, 慢性痛, さくま整体院"
    },

    // ヘッダー・ナビゲーション
    header: {
        logoText: "さくま整体院",
        menu: [
            { label: "初めての方へ", href: "#intro" },
            { label: "当院について", href: "#about" },
            { label: "施術メニュー・料金", href: "#services" },
            { label: "お客様の声", href: "#voice" },
            { label: "アクセス", href: "#access" },
            { label: "ご予約・お問い合わせ", href: "#contact", isButton: true }
        ]
    },

    // ヒーローセクション (トップ画像)
    hero: {
        headline: "痛みのない毎日へ。\n根本から整える「さくま式バランス整体」",
        subheadline: "どこに行っても良くならない慢性的な痛み、あきらめていませんか？\n深層筋にアプローチし、あなた本来の治癒力を引き出します。",
        ctaText: "まずはご相談ください",
        ctaLink: "#contact",
        // 画像は仮Placeholder
        backgroundImage: "https://images.unsplash.com/photo-1544161515-4ab6ce6db874?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80"
    },

    // 「選ばれる理由」またはイントロダクション
    features: {
        title: "当院が選ばれる3つの理由",
        items: [
            {
                icon: "fa-solid fa-hand-holding-heart",
                title: "バキバキしない優しい施術",
                description: "強い力で押したり、骨を鳴らすような施術は行いません。筋肉を優しく「揺らす」ことで深層筋を緩め、体を整えます。揉み返しもなく安心です。"
            },
            {
                icon: "fa-solid fa-user-doctor",
                title: "院長による一貫した担当制",
                description: "毎回担当が変わることはありません。院長がカウンセリングから施術、アフターケアまで責任を持って担当し、お一人お一人に合わせたオーダーメイドの施術を提供します。"
            },
            {
                icon: "fa-solid fa-notes-medical",
                title: "「根本改善」へのアプローチ",
                description: "痛みのある部分だけでなく、全身のバランスを調整し、痛みの「根本原因」にアプローチします。再発しにくい体づくりをサポートします。"
            }
        ]
    },

    // 院長紹介・当院について
    about: {
        title: "ご挨拶",
        image: "https://images.unsplash.com/photo-1628177142898-93e36e4e3a50?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80", // Placeholders for now
        name: "院長 佐久間 (仮)",
        message: `
      はじめまして、さくま整体院の院長です。
      当院では「痛みを取る」だけでなく、「痛くならない体を作る」ことを目標としています。
      
      長年痛みで悩んでいる方、どこに行っても良くならない方、
      ぜひ一度当院にご相談ください。
      
      あなたの健康な毎日をサポートさせていただきます。
    `
    },

    // メニュー・料金
    services: {
        title: "施術メニュー・料金",
        list: [
            {
                name: "一般整体コース",
                price: "6,600円",
                duration: "約50分",
                description: "慢性的な肩こり、腰痛、頭痛など、全身のバランスを整え不調を改善する基本コースです。",
                recommended: true // おすすめマークをつける等のフラグ
            },
            {
                name: "マタニティ整体コース",
                price: "6,600円",
                duration: "約50分",
                description: "妊娠中の腰痛や股関節痛、むくみなどをケアします。お腹に負担のかからない姿勢で施術を行います。",
                recommended: false
            },
            {
                name: "初診料",
                price: "2,200円",
                description: "初回のみかかります。カウンセリング・検査料を含みます。",
                isOption: true
            }
        ]
    },

    // お客様の声
    voice: {
        title: "お客様の声",
        items: [
            {
                age: "40代 女性",
                symptom: "慢性的な肩こり・頭痛",
                comment: "長年悩んでいた頭痛が、数回の施術で驚くほど軽くなりました。先生も優しく、親身に話を聞いてくれるので安心できます。"
            },
            {
                age: "50代 男性",
                symptom: "腰痛",
                comment: "仕事で腰を痛めてから通っています。バキバキしない施術なのに、終わった後は体が軽くなり、腰の痛みも引いていきます。"
            },
            {
                age: "30代 女性",
                symptom: "産後の骨盤矯正",
                comment: "産後の腰痛がつ辛く来院しました。子供連れでも通いやすく、施術後は体がスッキリします。"
            }
        ]
    },

    // アクセス
    access: {
        title: "アクセス",
        address: "〒567-0868 大阪府茨木市沢良宜西 (住所詳細は確認してください)",
        station: "大阪モノレール「沢良宜駅」徒歩5分 / 阪急京都線「南茨木駅」徒歩10分",
        tel: "0120-000-000 (仮)",
        hours: [
            { day: "月〜金", time: "9:00 - 20:00" },
            { day: "土", time: "9:00 - 17:00" },
            { day: "日・祝", time: "定休日" }
        ],
        mapEmbed: '<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1000!2d135.568!3d34.793!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMzTCsDQ3JzM0LjgiTiAxMzXCsDM0JzA0LjgiRQ!5e0!3m2!1sja!2sjp!4v1600000000000!5m2!1sja!2sjp" width="100%" height="400" style="border:0;" allowfullscreen="" loading="lazy"></iframe>'
    },

    // フッター
    footer: {
        copyright: "© 2024 Sakuma Seitaiin. All Rights Reserved."
    }
};
