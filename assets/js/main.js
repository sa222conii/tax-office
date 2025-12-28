// 税理士事務所 メインJavaScriptファイル (WordPress Theme Version)

// モバイルメニュートグル
function toggleMobileMenu() {
  const mobileNav = document.getElementById('mobileNav');
  if (mobileNav) {
    mobileNav.classList.toggle('active');
  }
}

// ページ読み込み時に実行
document.addEventListener('DOMContentLoaded', function () {
  // スムーススクロール
  document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
      const href = this.getAttribute('href');
      if (href === '#') return;

      e.preventDefault();
      const target = document.querySelector(href);
      if (target) {
        target.scrollIntoView({
          behavior: 'smooth'
        });
      }
    });
  });

  // フォーム送信処理（お問い合わせページ）
  const contactForm = document.getElementById('contactForm');
  if (contactForm) {
    contactForm.addEventListener('submit', function (e) {
      // WordPressではContact Form 7などを使うのが一般的だが、
      // 既存のフォーム動作を模倣する場合はここをカスタマイズするか、
      // プラグインに任せる。
      // 一旦、オリジナルの挙動（デモ表示）を残すか、無効化する。
      // ここでは、submitをブロックせず、サーバー側(WordPress)に任せる形が自然だが、
      // 既存の「完了メッセージ表示」をJSでやるなら残す。

      // 今回はデモ用JS動作を残すが、実運用ではサーバーサイド処理が必要。
      e.preventDefault();

      document.getElementById('contactFormContainer').style.display = 'none';
      document.getElementById('successMessage').style.display = 'block';

      setTimeout(() => {
        document.getElementById('contactFormContainer').style.display = 'block';
        document.getElementById('successMessage').style.display = 'none';
        contactForm.reset();
      }, 3000);
    });
  }
});
