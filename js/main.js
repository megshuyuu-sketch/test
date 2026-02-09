document.addEventListener('DOMContentLoaded', () => {
    const config = SITE_CONFIG;

    // 1. Meta / Head
    document.title = config.meta.title;
    document.querySelector('meta[name="description"]').setAttribute('content', config.meta.description);

    // 2. Header & Nav
    document.getElementById('header-logo').textContent = config.header.logoText;

    const navList = document.getElementById('nav-list');
    const mobileNavList = document.getElementById('mobile-nav-list');

    config.header.menu.forEach(item => {
        // Desktop
        const li = document.createElement('li');
        const a = document.createElement('a');
        a.href = item.href;
        a.textContent = item.label;
        if (item.isButton) {
            a.classList.add('cta-button');
        }
        li.appendChild(a);
        navList.appendChild(li);

        // Mobile
        const mobileLi = li.cloneNode(true);
        mobileLi.firstChild.classList.remove('cta-button'); // Mobile menu style
        mobileLi.firstChild.addEventListener('click', () => {
            document.getElementById('mobile-menu').classList.remove('active');
        });
        mobileNavList.appendChild(mobileLi);
    });

    // Mobile Menu Logic
    const mobileMenuBtn = document.getElementById('mobile-menu-btn');
    const closeMenuBtn = document.getElementById('close-menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');

    mobileMenuBtn.addEventListener('click', () => {
        mobileMenu.classList.add('active');
    });

    closeMenuBtn.addEventListener('click', () => {
        mobileMenu.classList.remove('active');
    });

    // 3. Hero
    document.getElementById('hero-title').textContent = config.hero.headline;
    document.getElementById('hero-subtitle').textContent = config.hero.subheadline;
    const heroCta = document.getElementById('hero-cta');
    heroCta.textContent = config.hero.ctaText;
    heroCta.href = config.hero.ctaLink;
    document.getElementById('hero-bg').style.backgroundImage = `url('${config.hero.backgroundImage}')`;

    // 4. Features (Intro)
    document.getElementById('features-title').textContent = config.features.title;
    const featuresGrid = document.getElementById('features-grid');
    config.features.items.forEach(item => {
        const card = document.createElement('div');
        card.className = 'feature-card';
        card.innerHTML = `
      <div class="feature-icon"><i class="${item.icon}"></i></div>
      <h3 class="feature-title">${item.title}</h3>
      <p>${item.description}</p>
    `;
        featuresGrid.appendChild(card);
    });

    // 5. About
    document.getElementById('about-title').textContent = config.about.title;
    document.getElementById('about-name').textContent = config.about.name;
    document.getElementById('about-message').textContent = config.about.message;
    document.getElementById('about-image').src = config.about.image;

    // 6. Services
    document.getElementById('services-title').textContent = config.services.title;
    const servicesList = document.getElementById('services-list');
    config.services.list.forEach(svc => {
        const item = document.createElement('div');
        item.className = 'service-card';
        item.innerHTML = `
      <div class="service-info">
        <h3>${svc.name}</h3>
        <p class="service-desc">${svc.description}</p>
        <small>${svc.duration}</small>
      </div>
      <div class="service-price">${svc.price}</div>
    `;
        servicesList.appendChild(item);
    });

    // 7. Voice
    document.getElementById('voice-title').textContent = config.voice.title;
    const reviewsGrid = document.getElementById('reviews-grid');
    config.voice.items.forEach(review => {
        const card = document.createElement('div');
        card.className = 'review-card';
        card.innerHTML = `
      <div class="review-text">${review.comment}</div>
      <div class="review-meta">${review.age} / ${review.symptom}</div>
    `;
        reviewsGrid.appendChild(card);
    });

    // 8. Access
    document.getElementById('access-title').textContent = config.access.title;
    document.querySelector('#access-address span').textContent = config.access.address;
    document.querySelector('#access-station span').textContent = config.access.station;
    document.querySelector('#access-tel span').textContent = config.access.tel;

    const hoursTable = document.getElementById('access-hours');
    config.access.hours.forEach(h => {
        const row = document.createElement('tr');
        row.innerHTML = `<th>${h.day}</th><td>${h.time}</td>`;
        hoursTable.appendChild(row);
    });

    document.getElementById('access-map').innerHTML = config.access.mapEmbed;
    document.getElementById('access-cta').href = `tel:${config.access.tel.replace(/-/g, '')}`;
    document.getElementById('contact-btn-footer').href = `tel:${config.access.tel.replace(/-/g, '')}`;

    // Footer
    document.getElementById('footer-copy').textContent = config.footer.copyright;
});
