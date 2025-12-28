// 税理士事務所 データ管理ファイル
// WordPress移行時は、これらのデータはデータベースから取得されます

const siteData = {
  // サイト基本情報
  siteInfo: {
    siteName: "田中税理士事務所",
    siteNameEn: "Tanaka Tax Accounting Office",
    description: "中小企業の経営を、税務でサポート",
    phone: "03-1234-5678",
    email: "info@tanaka-tax.jp",
    address: {
      postalCode: "100-0001",
      prefecture: "東京都",
      city: "千代田区",
      street: "千代田1-1-1",
      building: "千代田ビル5F"
    },
    businessHours: {
      weekday: "平日 9:00-18:00",
      holiday: "土日祝定休"
    },
    social: {
      facebook: "#",
      twitter: "#"
    }
  },

  // ナビゲーション
  navigation: [
    { path: "index.html", label: "ホーム" },
    { path: "services.html", label: "サービス" },
    { path: "pricing.html", label: "料金" },
    { path: "about.html", label: "事務所案内" },
    { path: "contact.html", label: "お問い合わせ" }
  ],

  // トップページ - ヒーロー
  hero: {
    title: "中小企業の経営を、税務でサポート",
    subtitle: "創業30年の信頼と実績。お客様の成功を、税務のプロフェッショナルが全力でサポートいたします。",
    backgroundImage: "https://images.unsplash.com/photo-1630283017802-785b7aff9aac?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&q=80&w=1920"
  },

  // 3つの強み
  strengths: [
    {
      id: 1,
      icon: "award",
      title: "豊富な実績",
      description: "創業30年、顧問先300社以上の信頼と実績。中小企業から個人事業主まで幅広くサポートしています。"
    },
    {
      id: 2,
      icon: "clock",
      title: "迅速対応",
      description: "当日相談可能、ご連絡には24時間以内に対応。お客様の大切な時間を無駄にしません。"
    },
    {
      id: 3,
      icon: "users",
      title: "ワンストップサービス",
      description: "税務申告から経営相談、補助金申請まで。あらゆるニーズにお応えします。"
    }
  ],

  // サービス概要
  services: [
    {
      id: 1,
      icon: "file-text",
      title: "法人税務",
      description: "顧問契約、決算申告、税務調査対応など、法人のあらゆる税務をサポート",
      link: "services.html#corporate"
    },
    {
      id: 2,
      icon: "calculator",
      title: "個人確定申告",
      description: "個人事業主、フリーランスの確定申告を丁寧にサポート",
      link: "services.html#individual"
    },
    {
      id: 3,
      icon: "trending-up",
      title: "相続税・贈与税",
      description: "相続税の申告、事前対策、贈与税の申告など、資産承継をサポート",
      link: "services.html#inheritance"
    }
  ],

  // お客様の声
  testimonials: [
    {
      id: 1,
      name: "株式会社山田商事 代表取締役 山田太郎様",
      image: "https://images.unsplash.com/photo-1737574821698-862e77f044c1?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&q=80&w=400",
      comment: "創業時からお世話になっています。税務だけでなく経営相談にも親身に乗っていただき、会社の成長を支えてくれています。レスポンスも早く、いつも助かっています。"
    },
    {
      id: 2,
      name: "佐藤デザイン事務所 佐藤花子様",
      image: "https://images.unsplash.com/photo-1649589244330-09ca58e4fa64?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&q=80&w=400",
      comment: "フリーランスとして独立する際に相談させていただきました。税務のことは全く分からなかったのですが、丁寧に説明してくださり安心してお任せできました。"
    },
    {
      id: 3,
      name: "田中建設株式会社 経理部長 鈴木一郎様",
      image: "https://images.unsplash.com/photo-1647884866497-0bacd3f9e388?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&q=80&w=400",
      comment: "税務調査の際に頼りになりました。事前準備から当日の対応まで完璧にサポートしていただき、無事に終了することができました。プロフェッショナルな対応に感謝しています。"
    }
  ],

  // お知らせ
  news: [
    {
      id: 1,
      date: "2024.12.01",
      category: "お知らせ",
      title: "年末年始の営業時間のご案内"
    },
    {
      id: 2,
      date: "2024.11.15",
      category: "税務情報",
      title: "令和6年度税制改正のポイント解説"
    },
    {
      id: 3,
      date: "2024.11.01",
      category: "セミナー",
      title: "中小企業向け節税対策セミナー開催のお知らせ"
    }
  ],

  // 法人向けサービス
  corporateServices: [
    {
      id: 1,
      icon: "file-text",
      title: "顧問契約",
      description: "月次の会計処理から経営アドバイスまで、経営のパートナーとして継続的にサポートいたします。",
      features: ["月次訪問・面談", "会計帳簿の作成・確認", "経営分析レポート", "税務相談（随時）"]
    },
    {
      id: 2,
      icon: "clipboard-check",
      title: "決算申告",
      description: "法人税、消費税、地方税など、各種税務申告を正確かつスピーディーに対応します。",
      features: ["決算書作成", "法人税申告書作成", "消費税申告書作成", "地方税申告書作成"]
    },
    {
      id: 3,
      icon: "shield",
      title: "税務調査対応",
      description: "税務調査の事前準備から当日の立ち会い、その後のフォローまで、安心してお任せください。",
      features: ["事前シミュレーション", "必要書類の準備", "調査当日の立ち会い", "修正申告対応"]
    },
    {
      id: 4,
      icon: "pie-chart",
      title: "経営コンサルティング",
      description: "財務分析、資金繰り改善、事業計画策定など、税務の枠を超えた経営支援を行います。",
      features: ["経営計画策定支援", "資金繰り改善提案", "補助金・助成金申請", "事業承継対策"]
    }
  ],

  // 個人向けサービス
  individualServices: [
    {
      id: 1,
      icon: "calculator",
      title: "確定申告",
      description: "個人事業主、フリーランス、不動産所得のある方の確定申告を代行いたします。",
      features: ["青色申告・白色申告", "医療費控除", "住宅ローン控除", "ふるさと納税"]
    },
    {
      id: 2,
      icon: "heart",
      title: "相続税申告",
      description: "複雑な相続税の申告を、丁寧なヒアリングと正確な計算でサポートします。",
      features: ["相続財産の評価", "相続税申告書作成", "遺産分割協議サポート", "税務調査対応"]
    },
    {
      id: 3,
      icon: "gift",
      title: "贈与税申告",
      description: "生前贈与を活用した相続対策をご提案し、贈与税の申告を行います。",
      features: ["贈与税申告書作成", "暦年贈与の活用", "相続時精算課税制度", "事前シミュレーション"]
    },
    {
      id: 4,
      icon: "trending-up",
      title: "相続・贈与対策",
      description: "将来の相続を見据えた事前対策をご提案し、円滑な資産承継をサポートします。",
      features: ["相続税シミュレーション", "生前贈与プラン", "遺言書作成サポート", "不動産活用提案"]
    }
  ],

  // サービスの流れ
  serviceFlow: [
    { step: "01", title: "お問い合わせ", description: "お電話またはメールでお気軽にご連絡ください" },
    { step: "02", title: "初回面談（無料）", description: "お客様の状況やご要望をヒアリングします" },
    { step: "03", title: "お見積り", description: "サービス内容と料金のお見積りを提示します" },
    { step: "04", title: "ご契約", description: "ご納得いただけましたらご契約となります" },
    { step: "05", title: "サービス開始", description: "担当税理士が責任を持ってサポートします" }
  ],

  // 料金プラン
  pricingPlans: [
    {
      id: 1,
      name: "ライトプラン",
      price: "20,000",
      description: "小規模法人・スタートアップ向け",
      recommended: false,
      features: [
        { text: "月次訪問（年4回）", included: true },
        { text: "会計帳簿作成", included: true },
        { text: "決算申告", included: true },
        { text: "税務相談（メール・電話）", included: true },
        { text: "経営分析レポート", included: false },
        { text: "税務調査立ち会い", included: false }
      ]
    },
    {
      id: 2,
      name: "スタンダードプラン",
      price: "40,000",
      description: "中小企業向け（最も人気）",
      recommended: true,
      features: [
        { text: "月次訪問（毎月）", included: true },
        { text: "会計帳簿作成", included: true },
        { text: "決算申告", included: true },
        { text: "税務相談（随時）", included: true },
        { text: "経営分析レポート", included: true },
        { text: "税務調査立ち会い", included: true }
      ]
    },
    {
      id: 3,
      name: "プレミアムプラン",
      price: "80,000",
      description: "成長企業・手厚いサポート希望",
      recommended: false,
      features: [
        { text: "月次訪問（毎月＋随時）", included: true },
        { text: "会計帳簿作成", included: true },
        { text: "決算申告", included: true },
        { text: "税務相談（随時）", included: true },
        { text: "経営分析レポート", included: true },
        { text: "税務調査立ち会い", included: true },
        { text: "経営コンサルティング", included: true },
        { text: "資金調達サポート", included: true }
      ]
    }
  ],

  // 個人向け料金
  individualPricing: [
    { id: 1, service: "個人確定申告（事業所得）", price: "50,000円〜" },
    { id: 2, service: "個人確定申告（不動産所得）", price: "40,000円〜" },
    { id: 3, service: "個人確定申告（給与・雑所得のみ）", price: "30,000円〜" },
    { id: 4, service: "相続税申告", price: "300,000円〜" },
    { id: 5, service: "贈与税申告", price: "50,000円〜" },
    { id: 6, service: "相続税シミュレーション", price: "100,000円〜" }
  ],

  // 追加オプション
  additionalOptions: [
    { id: 1, option: "年末調整", price: "従業員1名につき 3,000円" },
    { id: 2, option: "給与計算代行", price: "従業員1名につき 2,000円/月" },
    { id: 3, option: "記帳代行", price: "仕訳100件まで 10,000円/月" },
    { id: 4, option: "税務調査立ち会い（顧問先以外）", price: "1日 100,000円" },
    { id: 5, option: "補助金・助成金申請サポート", price: "成功報酬 10%〜" },
    { id: 6, option: "事業計画書作成", price: "100,000円〜" }
  ],

  // スタッフ
  staff: [
    {
      id: 1,
      name: "田中 太郎",
      role: "代表税理士",
      image: "https://images.unsplash.com/photo-1737574821698-862e77f044c1?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&q=80&w=400",
      credentials: "税理士、公認会計士",
      description: "税理士業界30年のキャリア。中小企業の経営支援を中心に、数多くの企業の成長をサポート。お客様との信頼関係を何より大切にしています。"
    },
    {
      id: 2,
      name: "佐藤 花子",
      role: "税理士",
      image: "https://images.unsplash.com/photo-1649589244330-09ca58e4fa64?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&q=80&w=400",
      credentials: "税理士",
      description: "相続税・贈与税のスペシャリスト。丁寧なヒアリングと分かりやすい説明で、お客様の不安を解消します。女性ならではの視点でサポートいたします。"
    },
    {
      id: 3,
      name: "鈴木 一郎",
      role: "税理士",
      image: "https://images.unsplash.com/photo-1647884866497-0bacd3f9e388?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&q=80&w=400",
      credentials: "税理士、中小企業診断士",
      description: "法人税務と経営コンサルティングを得意とし、税務だけでなく経営全般のアドバイスを行います。スタートアップ企業の支援実績も豊富です。"
    }
  ],

  // 事務所理念
  officeValues: [
    {
      id: 1,
      icon: "award",
      title: "プロフェッショナリズム",
      description: "常に最新の税法知識を習得し、正確で質の高いサービスを提供します。"
    },
    {
      id: 2,
      icon: "heart",
      title: "お客様第一",
      description: "お客様の成功が私たちの喜び。親身になってサポートいたします。"
    },
    {
      id: 3,
      icon: "target",
      title: "長期的パートナーシップ",
      description: "一時的な関係ではなく、長期的なパートナーとして共に成長します。"
    }
  ],

  // 事務所写真
  officeImages: [
    {
      id: 1,
      title: "事務所外観",
      description: "千代田駅から徒歩3分。アクセス良好な立地です。",
      image: "https://images.unsplash.com/photo-1560922604-d08a31f8f7d1?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&q=80&w=800"
    },
    {
      id: 2,
      title: "執務室",
      description: "明るく開放的な空間で、快適に業務を進められます。",
      image: "https://images.unsplash.com/photo-1630283017802-785b7aff9aac?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&q=80&w=800"
    },
    {
      id: 3,
      title: "相談室",
      description: "プライバシーに配慮した個室で、安心してご相談いただけます。",
      image: "https://images.unsplash.com/photo-1763739527737-e3626d731072?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&q=80&w=800"
    },
    {
      id: 4,
      title: "待合スペース",
      description: "リラックスしてお待ちいただける空間をご用意しています。",
      image: "https://images.unsplash.com/photo-1630283017802-785b7aff9aac?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&q=80&w=800"
    }
  ],

  // 代表プロフィール
  representative: {
    name: "田中 太郎",
    role: "代表税理士 / 公認会計士",
    image: "https://images.unsplash.com/photo-1737574821698-862e77f044c1?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&q=80&w=600",
    career: [
      "1964年 東京都生まれ",
      "1987年 早稲田大学商学部卒業",
      "1992年 税理士登録",
      "1995年 公認会計士登録",
      "1995年 田中税理士事務所開業"
    ],
    message: [
      "税理士として30年以上、中小企業の経営者様と共に歩んでまいりました。",
      "税務は単なる数字の処理ではありません。お客様の事業の発展、夢の実現をサポートする重要な経営のパートナーだと考えています。",
      "当事務所では、迅速で正確な税務サービスはもちろん、経営者の良き相談相手として、お客様の成功を全力でサポートいたします。"
    ]
  }
};
