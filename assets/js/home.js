// トップページ専用JavaScript

document.addEventListener('DOMContentLoaded', function() {
  // ヒーローセクション
  const heroSection = document.getElementById('heroSection');
  const heroTitle = document.getElementById('heroTitle');
  const heroSubtitle = document.getElementById('heroSubtitle');

  if (heroSection && siteData.hero) {
    heroSection.style.backgroundImage = `url(${siteData.hero.backgroundImage})`;
    heroTitle.textContent = siteData.hero.title;
    heroSubtitle.textContent = siteData.hero.subtitle;
  }

  // 強みセクション
  const strengthsGrid = document.getElementById('strengthsGrid');
  if (strengthsGrid && siteData.strengths) {
    strengthsGrid.innerHTML = siteData.strengths.map(strength => `
      <div class="card card-padding text-center">
        <div class="icon-wrapper icon-lg icon-navy-bg mb-6" style="margin: 0 auto 1.5rem;">
          ${getIcon(strength.icon)}
        </div>
        <h3 class="text-navy mb-4">${strength.title}</h3>
        <p class="text-gray-600">${strength.description}</p>
      </div>
    `).join('');
  }

  // サービスセクション
  const servicesGrid = document.getElementById('servicesGrid');
  if (servicesGrid && siteData.services) {
    servicesGrid.innerHTML = siteData.services.map(service => `
      <div class="card card-padding">
        <div class="icon-wrapper icon-md icon-orange-bg mb-6">
          ${getIcon(service.icon)}
        </div>
        <h3 class="text-navy mb-4">${service.title}</h3>
        <p class="text-gray-600 mb-6">${service.description}</p>
        <a href="${service.link}" class="flex items-center text-orange">
          詳しく見る ${getIcon('chevron-right')}
        </a>
      </div>
    `).join('');
  }

  // お客様の声セクション
  const testimonialsGrid = document.getElementById('testimonialsGrid');
  if (testimonialsGrid && siteData.testimonials) {
    testimonialsGrid.innerHTML = siteData.testimonials.map(testimonial => `
      <div class="card" style="padding: 1.5rem;">
        <div class="flex items-center mb-4">
          <img src="${testimonial.image}" alt="${testimonial.name}" 
               style="width: 64px; height: 64px; border-radius: 50%; object-fit: cover; margin-right: 1rem;">
          <div>
            <div style="font-size: 0.875rem; color: var(--color-gray-600);">${testimonial.name}</div>
          </div>
        </div>
        <p class="text-gray-700" style="font-style: italic;">"${testimonial.comment}"</p>
      </div>
    `).join('');
  }

  // お知らせセクション
  const newsGrid = document.getElementById('newsGrid');
  if (newsGrid && siteData.news) {
    newsGrid.innerHTML = siteData.news.map(item => `
      <div class="card card-padding mb-4" style="transition: box-shadow 0.2s ease;">
        <div class="flex items-center gap-4" style="flex-wrap: wrap;">
          <div class="flex items-center gap-4">
            <span class="text-gray-600">${item.date}</span>
            <span class="badge badge-outline">${item.category}</span>
          </div>
          <h4 style="flex: 1;">${item.title}</h4>
          <div style="width: 20px; height: 20px; color: var(--color-gray-400);">
            ${getIcon('chevron-right')}
          </div>
        </div>
      </div>
    `).join('');
  }

  // アクセス情報
  const accessInfo = document.getElementById('accessInfo');
  if (accessInfo && siteData.siteInfo) {
    const addr = siteData.siteInfo.address;
    const hours = siteData.siteInfo.businessHours;
    accessInfo.innerHTML = `
      <div style="margin-bottom: 1rem; display: flex; align-items: flex-start;">
        <div style="width: 20px; height: 20px; margin-right: 0.75rem; margin-top: 0.25rem; color: var(--color-navy); flex-shrink: 0;">
          ${getIcon('map-pin')}
        </div>
        <div>
          <div style="font-weight: 700; margin-bottom: 0.25rem;">所在地</div>
          <div class="text-gray-600">
            〒${addr.postalCode}<br>
            ${addr.prefecture}${addr.city}${addr.street}<br>
            ${addr.building}
          </div>
        </div>
      </div>
      <div style="margin-bottom: 1rem; display: flex; align-items: flex-start;">
        <div style="width: 20px; height: 20px; margin-right: 0.75rem; margin-top: 0.25rem; color: var(--color-navy); flex-shrink: 0;">
          ${getIcon('phone')}
        </div>
        <div>
          <div style="font-weight: 700; margin-bottom: 0.25rem;">電話番号</div>
          <div class="text-gray-600">${siteData.siteInfo.phone}</div>
        </div>
      </div>
      <div style="margin-bottom: 1rem; display: flex; align-items: flex-start;">
        <div style="width: 20px; height: 20px; margin-right: 0.75rem; margin-top: 0.25rem; color: var(--color-navy); flex-shrink: 0;">
          ${getIcon('mail')}
        </div>
        <div>
          <div style="font-weight: 700; margin-bottom: 0.25rem;">メールアドレス</div>
          <div class="text-gray-600">${siteData.siteInfo.email}</div>
        </div>
      </div>
      <div style="display: flex; align-items: flex-start;">
        <div style="width: 20px; height: 20px; margin-right: 0.75rem; margin-top: 0.25rem; color: var(--color-navy); flex-shrink: 0;">
          ${getIcon('clock')}
        </div>
        <div>
          <div style="font-weight: 700; margin-bottom: 0.25rem;">営業時間</div>
          <div class="text-gray-600">
            ${hours.weekday}<br>
            ${hours.holiday}
          </div>
        </div>
      </div>
    `;
  }
});
