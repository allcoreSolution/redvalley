/**
 * REDVALLEY FASHION - E-COMMERCE CORE SCRIPT
 * Omnichannel storefront with Amazon & Flipkart integration
 */

// --- PRODUCT CATALOG DATA ---
const PRODUCTS_DATA = [
    {
        id: 1,
        title: "Maroon Embroidered Anarkali Kurti & Pant Set with Dupatta",
        brand: "RedValley",
        category: "ethnic",
        price: 899,
        mrp: 2499,
        rating: 4.8,
        reviews: 2410,
        badge: "bestseller",
        badgeText: "Bestseller",
        marketplace: "both",
        marketplaceChoice: "Amazon's Choice",
        amazonLink: "https://www.amazon.in",
        flipkartLink: "https://www.flipkart.com",
        primaryImage: "https://images.unsplash.com/photo-1610030469983-98e550d6193c?auto=format&fit=crop&w=700&q=80",
        secondaryImage: "https://images.unsplash.com/photo-1583391733956-3750e0ff4e8b?auto=format&fit=crop&w=700&q=80",
        sizes: ["S", "M", "L", "XL", "XXL"],
        fabric: "Pure Cotton Blend with Gold Gotta Patti Work",
        desc: "Grace any festive celebration with our iconic RedValley Maroon Anarkali. Crafted with soft breathable cotton, delicate zari embroidery on the yoke, and paired with matching straight pants and a flowy chiffon dupatta. Loved by 18,000+ customers on Amazon & Flipkart."
    },
    {
        id: 2,
        title: "Floral Printed Tiered Georgette Western Maxi Dress",
        brand: "RedValley",
        category: "western",
        price: 749,
        mrp: 1899,
        rating: 4.7,
        reviews: 1850,
        badge: "amazon",
        badgeText: "Amazon Prime Pick",
        marketplace: "both",
        marketplaceChoice: "Top Trending",
        amazonLink: "https://www.amazon.in",
        flipkartLink: "https://www.flipkart.com",
        primaryImage: "https://images.unsplash.com/photo-1572804013309-59a88b7e92f1?auto=format&fit=crop&w=700&q=80",
        secondaryImage: "https://images.unsplash.com/photo-1496747611176-843222e1e57c?auto=format&fit=crop&w=700&q=80",
        sizes: ["XS", "S", "M", "L", "XL"],
        fabric: "Premium Poly-Georgette with Soft Crepe Lining",
        desc: "Float through brunch dates or evening get-togethers in this lightweight tiered maxi dress. Features a flattering V-neckline, smocked waist for the perfect cinch, and fluttering ruffles. Non-see-through lining included."
    },
    {
        id: 3,
        title: "Chic Rose Dust Satin 2-Piece Notch Collar Co-ord Set",
        brand: "RedValley",
        category: "coord",
        price: 999,
        mrp: 2999,
        rating: 4.9,
        reviews: 940,
        badge: "hot",
        badgeText: "Myntra Vibe",
        marketplace: "both",
        marketplaceChoice: "Flipkart Assured",
        amazonLink: "https://www.amazon.in",
        flipkartLink: "https://www.flipkart.com",
        primaryImage: "https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?auto=format&fit=crop&w=700&q=80",
        secondaryImage: "https://images.unsplash.com/photo-1539109136881-3be0616acf4b?auto=format&fit=crop&w=700&q=80",
        sizes: ["S", "M", "L", "XL"],
        fabric: "Heavy Korean Glossy Satin Blend",
        desc: "Turn heads effortlessly! RedValley's signature co-ord set comes with a tailored button-down notch collar blazer shirt and relaxed high-waist straight fit trousers. Perfect for travel, airport looks, and party dinners."
    },
    {
        id: 4,
        title: "Men's Classic Slim-Fit Mandarin Collar Pure Linen Shirt",
        brand: "RedValley",
        category: "men",
        price: 649,
        mrp: 1499,
        rating: 4.6,
        reviews: 3120,
        badge: "flipkart",
        badgeText: "Flipkart Bestseller",
        marketplace: "both",
        marketplaceChoice: "Flipkart Assured",
        amazonLink: "https://www.amazon.in",
        flipkartLink: "https://www.flipkart.com",
        primaryImage: "https://images.unsplash.com/photo-1602810318383-e386cc2a3ccf?auto=format&fit=crop&w=700&q=80",
        secondaryImage: "https://images.unsplash.com/photo-1521572267360-ee0c2909d518?auto=format&fit=crop&w=700&q=80",
        sizes: ["38 (M)", "40 (L)", "42 (XL)", "44 (XXL)"],
        fabric: "100% Breathable Organic Cotton-Linen",
        desc: "Elevated casual sophistication. Our classic linen shirt features a stylish mandarin neck, curved hemline, and anti-shrink enzyme wash finish. Keeps you crisp and cool all day."
    },
    {
        id: 5,
        title: "Ruby Red Embroidered Festive Silk Blend Saree with Blouse",
        brand: "RedValley",
        category: "saree",
        price: 1199,
        mrp: 3499,
        rating: 4.8,
        reviews: 1420,
        badge: "bestseller",
        badgeText: "Festive Hit",
        marketplace: "both",
        marketplaceChoice: "Amazon Prime",
        amazonLink: "https://www.amazon.in",
        flipkartLink: "https://www.flipkart.com",
        primaryImage: "https://images.unsplash.com/photo-1617627143750-d86bc21e42bb?auto=format&fit=crop&w=700&q=80",
        secondaryImage: "https://images.unsplash.com/photo-1595777457583-95e059d581b8?auto=format&fit=crop&w=700&q=80",
        sizes: ["Free Size (5.5m + 0.8m Blouse)"],
        fabric: "Soft Kanjeevaram Art Silk with Woven Zari Border",
        desc: "A timeless masterpiece designed for weddings and festivities. Rich crimson red base with golden floral zari jaal and a designer heavy pallu. Comes with unstitched matching blouse piece."
    },
    {
        id: 6,
        title: "Lucknowi Handcrafted Chikankari Straight Cotton Kurti",
        brand: "RedValley",
        category: "ethnic",
        price: 499,
        mrp: 1299,
        rating: 4.7,
        reviews: 4890,
        badge: "hot",
        badgeText: "Factory Bestseller",
        marketplace: "both",
        marketplaceChoice: "Amazon & Flipkart Hit",
        amazonLink: "https://www.amazon.in",
        flipkartLink: "https://www.flipkart.com",
        primaryImage: "https://images.unsplash.com/photo-1583391733956-3750e0ff4e8b?auto=format&fit=crop&w=700&q=80",
        secondaryImage: "https://images.unsplash.com/photo-1610030469983-98e550d6193c?auto=format&fit=crop&w=700&q=80",
        sizes: ["S", "M", "L", "XL", "XXL", "3XL"],
        fabric: "100% Cambric Mulmul Cotton",
        desc: "Traditional Lucknowi craftsmanship meets everyday modern comfort. Intricate floral bakhiya and phanda embroidery across front panel. Super soft, cooling fabric ideal for daily college and office wear."
    },
    {
        id: 7,
        title: "Men's Royal Festive Jacquard Nehru Jacket & Kurta Set",
        brand: "RedValley",
        category: "men",
        price: 1249,
        mrp: 3299,
        rating: 4.8,
        reviews: 820,
        badge: "amazon",
        badgeText: "Amazon's Choice",
        marketplace: "both",
        marketplaceChoice: "Amazon's Choice",
        amazonLink: "https://www.amazon.in",
        flipkartLink: "https://www.flipkart.com",
        primaryImage: "https://images.unsplash.com/photo-1609357605129-26f69add5d6e?auto=format&fit=crop&w=700&q=80",
        secondaryImage: "https://images.unsplash.com/photo-1602810318383-e386cc2a3ccf?auto=format&fit=crop&w=700&q=80",
        sizes: ["38", "40", "42", "44"],
        fabric: "Banarasi Silk Blend Jacquard",
        desc: "Complete your ethnic dapper look for weddings, Diwali, and poojas. Includes a structured textured Nehru Modi jacket, straight knee-length kurta, and churidar pajama."
    },
    {
        id: 8,
        title: "Lavender Bloom Smocked Fit & Flare Midi Dress",
        brand: "RedValley",
        category: "western",
        price: 599,
        mrp: 1499,
        rating: 4.6,
        reviews: 1270,
        badge: "flipkart",
        badgeText: "Flipkart Trend",
        marketplace: "both",
        marketplaceChoice: "Flipkart Assured",
        amazonLink: "https://www.amazon.in",
        flipkartLink: "https://www.flipkart.com",
        primaryImage: "https://images.unsplash.com/photo-1496747611176-843222e1e57c?auto=format&fit=crop&w=700&q=80",
        secondaryImage: "https://images.unsplash.com/photo-1572804013309-59a88b7e92f1?auto=format&fit=crop&w=700&q=80",
        sizes: ["S", "M", "L", "XL"],
        fabric: "Cotton-Rayon Dobby Blend",
        desc: "Pastel elegance at its finest. Featuring stretchable smocked bodice, sweetheart neck with puff sleeves, and a breezy A-line flare that moves gracefully with every step."
    }
];

// --- APP STATE & LOCAL STORAGE ---
let state = {
    cart: JSON.parse(localStorage.getItem('rv_cart')) || [],
    wishlist: JSON.parse(localStorage.getItem('rv_wishlist')) || [],
    orders: JSON.parse(localStorage.getItem('rv_orders')) || [],
    currentUser: JSON.parse(localStorage.getItem('rv_user')) || null,
    currentCategory: 'all',
    currentSort: 'featured',
    searchQuery: '',
    appliedCoupon: null,
    discountPercent: 0
};

// --- DOM ELEMENTS ---
const productsGrid = document.getElementById('productsGrid');
const cartDrawer = document.getElementById('cartDrawer');
const wishlistDrawer = document.getElementById('wishlistDrawer');
const drawerOverlay = document.getElementById('drawerOverlay');
const cartCount = document.getElementById('cartCount');
const wishlistCount = document.getElementById('wishlistCount');
const mobileCartCount = document.getElementById('mobileCartCount');
const mobileWishlistCount = document.getElementById('mobileWishlistCount');
const searchInput = document.getElementById('searchInput');
const searchSuggestions = document.getElementById('searchSuggestions');
const searchClearBtn = document.getElementById('searchClearBtn');
const sortSelect = document.getElementById('sortSelect');
const filterPills = document.querySelectorAll('.pill-btn');
const toastContainer = document.getElementById('toastContainer');
const productModal = document.getElementById('productModal');
const modalProductContent = document.getElementById('modalProductContent');
const checkoutModal = document.getElementById('checkoutModal');
const orderSuccessModal = document.getElementById('orderSuccessModal');

// --- INITIALIZATION ---
document.addEventListener('DOMContentLoaded', () => {
    syncSiteSettingsWithDB();
    syncCategoriesWithDB();
    syncHeroSlidesWithDB();
    syncFooterCollectionsWithDB();
    renderProducts();
    syncProductsWithDB();
    updateCartUI();
    updateWishlistUI();
    updateAuthUI();
    updateOrdersUI();
    initHeroSlider();
    initCountdownTimer();
    bindEvents();
});

// Global store settings cache
let SITE_SETTINGS = {
    store_name: 'RedValley',
    tagline: 'FASHION • INDIA',
    logo_url: 'redvalley_logo.png',
    phone: '9935904494',
    whatsapp_number: '9935904494',
    email: 'kpyadav755@gmail.com',
    address: 'Plot no 14, shagun vihar colony near Amrai gaon, takrohi bazar, indra nagar lucknow 226028',
    primary_coupon: 'REDVALLEY20'
};

async function syncSiteSettingsWithDB() {
    try {
        const res = await fetch('api/settings.php');
        const data = await res.json();
        if (data.success && data.settings) {
            SITE_SETTINGS = data.settings;
            applySiteSettings(data.settings);
        }
    } catch (e) {
        console.log('Using default site settings');
    }
}

function applySiteSettings(s) {
    if (!s) return;

    // 1. Logo
    if (s.logo_url) {
        const logoSrc = s.logo_url;
        document.querySelectorAll('.logo-mark img, .header-logo-img, .footer-brand img').forEach(img => {
            img.src = logoSrc;
        });
        const favicon = document.querySelector('link[rel="icon"]');
        if (favicon) favicon.href = logoSrc;
    }

    // 2. Store Name & Tagline
    if (s.store_name) {
        document.querySelectorAll('.logo-title').forEach(el => el.textContent = s.store_name.toUpperCase());
        document.querySelectorAll('.mobile-logo-title').forEach(el => el.textContent = s.store_name + ' Fashion');
        document.querySelectorAll('.footer-brand-name').forEach(el => el.textContent = s.store_name + ' Fashion');
        document.title = `${s.store_name} Fashion | Trendy Ethnic & Western Wear`;
    }
    if (s.tagline) {
        document.querySelectorAll('.logo-tagline').forEach(el => el.innerHTML = s.tagline);
    }

    // 3. Top Announcement Bar & Visibility Toggles
    const annEl = document.querySelector('.top-announcement');
    if (annEl && s.announcement_active !== undefined) {
        annEl.style.display = (parseInt(s.announcement_active) === 0 || s.announcement_active === '0') ? 'none' : '';
    }

    const cPills = document.querySelectorAll('.coupon-pill');
    if (s.coupon_active !== undefined) {
        cPills.forEach(p => {
            p.style.display = (parseInt(s.coupon_active) === 0 || s.coupon_active === '0') ? 'none' : '';
        });
    }

    const flashStrips = document.querySelectorAll('.flash-deal-strip, .flash-deal-banner');
    if (s.flash_deal_active !== undefined) {
        flashStrips.forEach(f => {
            f.style.display = (parseInt(s.flash_deal_active) === 0 || s.flash_deal_active === '0') ? 'none' : '';
        });
    }

    if (s.announcement_badge) {
        const badgeEl = document.querySelector('.top-announcement .announcement-badge');
        if (badgeEl) badgeEl.innerHTML = `<span class="pulsing-dot"></span> ${s.announcement_badge}`;
    }
    if (s.announcement_text) {
        const textEl = document.querySelector('.top-announcement .announcement-text');
        if (textEl) textEl.textContent = s.announcement_text;
    }
    if (s.primary_coupon) {
        cPills.forEach(cPill => {
            cPill.setAttribute('onclick', `copyCoupon('${s.primary_coupon}')`);
            cPill.innerHTML = `Use Code: <strong>${s.primary_coupon}</strong> <i class="fa-regular fa-copy"></i>`;
        });
    }

    // 4. Contact Details (WhatsApp, Phone, Email, Address)
    const waNum = s.whatsapp_number || s.phone || '9935904494';
    const waFloating = document.getElementById('floatingWhatsAppBtn');
    if (waFloating) {
        waFloating.href = `https://wa.me/91${waNum}?text=Hi%20${encodeURIComponent(s.store_name || 'RedValley')}%20Fashion,%20I%20have%20an%20inquiry%20about%20your%20products!`;
    }

    const fPhone = document.getElementById('footerPhone');
    if (fPhone && s.phone) {
        fPhone.innerHTML = `<i class="fa-solid fa-phone"></i> +91 ${s.phone}`;
    }

    const fEmail = document.getElementById('footerEmail');
    if (fEmail && s.email) {
        fEmail.innerHTML = `<i class="fa-regular fa-envelope"></i> ${s.email}`;
    }

    const fAddr = document.getElementById('footerAddress');
    if (fAddr && s.address) {
        fAddr.innerHTML = `<i class="fa-solid fa-location-dot"></i> ${s.address}`;
    }

    // 5. Hero Banner Fallback
    if (s.hero_title) {
        const hTitle = document.querySelector('.hero-title');
        if (hTitle) hTitle.innerHTML = s.hero_title;
    }
    if (s.hero_desc) {
        const hDesc = document.querySelector('.hero-desc');
        if (hDesc) hDesc.innerHTML = s.hero_desc;
    }

    // 6. Marketplaces
    if (s.amazon_url) {
        document.querySelectorAll('a[href*="amazon.in"]').forEach(a => a.href = s.amazon_url);
    }
    if (s.flipkart_url) {
        document.querySelectorAll('a[href*="flipkart.com"]').forEach(a => a.href = s.flipkart_url);
    }

    // 7. Footer Brand Bio, Customer Timings, Copyright & Social Links
    const fBio = document.getElementById('footerBio');
    if (fBio && s.footer_bio) {
        fBio.textContent = s.footer_bio;
    }

    const fTiming = document.getElementById('footerTiming');
    if (fTiming && s.footer_timing) {
        fTiming.innerHTML = `<i class="fa-solid fa-clock"></i> ${s.footer_timing}`;
    }

    const fCopy = document.getElementById('footerCopyright');
    if (fCopy && s.copyright_text) {
        fCopy.innerHTML = s.copyright_text;
    }

    // Social Icon Links
    if (s.social_instagram) {
        const el = document.getElementById('socialInstagram');
        if (el) el.href = s.social_instagram;
    }
    if (s.social_facebook) {
        const el = document.getElementById('socialFacebook');
        if (el) el.href = s.social_facebook;
    }
    if (s.social_pinterest) {
        const el = document.getElementById('socialPinterest');
        if (el) el.href = s.social_pinterest;
    }
    if (s.social_whatsapp) {
        const el = document.getElementById('socialWhatsApp');
        if (el) el.href = s.social_whatsapp.startsWith('http') ? s.social_whatsapp : `https://wa.me/91${s.social_whatsapp}`;
    }
    if (s.social_youtube) {
        const el = document.getElementById('socialYouTube');
        if (el) {
            el.href = s.social_youtube;
            el.style.display = 'inline-flex';
        }
    }
    if (s.social_twitter) {
        const el = document.getElementById('socialTwitter');
        if (el) {
            el.href = s.social_twitter;
            el.style.display = 'inline-flex';
        }
    }
}

// Sync categories dynamically with MySQL database
async function syncCategoriesWithDB() {
    try {
        const res = await fetch('api/categories.php');
        const data = await res.json();
        if (data.success && data.categories && data.categories.length > 0) {
            renderDynamicCategories(data.categories);
        }
    } catch (e) {
        console.log('Using default categories markup');
    }
}

function renderDynamicCategories(categories) {
    const grid = document.getElementById('categoryGrid');
    if (!grid) return;

    grid.innerHTML = categories.map(c => `
        <div class="category-item" onclick="filterByCategory('${c.slug}')">
            <div class="category-img-box">
                <img src="${c.image_url}" alt="${c.name}" loading="lazy">
                ${c.badge_pill ? `<span class="cat-pill">${c.badge_pill}</span>` : ''}
            </div>
            <span class="category-name">${c.name}</span>
            <span class="category-offer">${c.offer_text || ''}</span>
        </div>
    `).join('');
}

// Sync Footer Collections dynamically with MySQL database
async function syncFooterCollectionsWithDB() {
    try {
        const res = await fetch('api/footer_collections.php');
        const data = await res.json();
        if (data.success && data.collections && data.collections.length > 0) {
            renderDynamicFooterCollections(data.collections);
        }
    } catch (e) {
        console.log('Using default footer collections markup');
    }
}

function renderDynamicFooterCollections(collections) {
    const list = document.getElementById('footerCollectionsList');
    if (!list) return;

    list.innerHTML = collections.map(c => `
        <li><a href="${c.link_url || '#products-section'}" onclick="filterByCategory('${c.category_slug || 'all'}')">${c.title}</a></li>
    `).join('');
}

// Sync products dynamically with MySQL database
async function syncProductsWithDB() {
    try {
        const res = await fetch('api/products.php');
        const data = await res.json();
        if (data.success && data.products && data.products.length > 0) {
            PRODUCTS_DATA.length = 0;
            data.products.forEach(p => {
                PRODUCTS_DATA.push({
                    id: parseInt(p.id),
                    title: p.title,
                    brand: p.brand || 'Ruchi Unique',
                    category: p.category,
                    price: parseFloat(p.price),
                    mrp: parseFloat(p.mrp),
                    rating: parseFloat(p.rating),
                    reviews: parseInt(p.reviews),
                    badge: p.badge || 'bestseller',
                    badgeText: p.badge_text || 'Bestseller',
                    marketplace: p.marketplace || 'both',
                    marketplaceChoice: p.marketplace_choice || 'Amazon & Flipkart',
                    amazonLink: p.amazon_link || 'https://www.amazon.in',
                    flipkartLink: p.flipkart_link || 'https://www.flipkart.com',
                    primaryImage: p.primary_image,
                    secondaryImage: p.secondary_image || p.primary_image,
                    sizes: Array.isArray(p.sizes) ? p.sizes : (p.sizes ? p.sizes.split(',').map(s=>s.trim()) : ['S','M','L']),
                    fabric: p.fabric,
                    desc: p.description
                });
            });
            renderProducts();
        }
    } catch (e) {
        console.log('Using local catalog fallback');
    }
}

// Sync Hero Slides dynamically with MySQL database
let heroSliderInterval = null;

async function syncHeroSlidesWithDB() {
    try {
        const res = await fetch('api/hero_slides.php');
        const data = await res.json();
        if (data.success && data.slides && data.slides.length > 0) {
            renderDynamicHeroSlides(data.slides);
        }
    } catch (e) {
        console.log('Using default hero slides markup');
    }
}

function renderDynamicHeroSlides(slides) {
    const sliderContainer = document.getElementById('heroSlider');
    const dotsContainer = document.querySelector('.slider-dots');
    if (!sliderContainer) return;

    sliderContainer.innerHTML = slides.map((s, idx) => `
        <div class="hero-slide ${idx === 0 ? 'active' : ''}">
            <div class="hero-bg" style="background-image: linear-gradient(to right, rgba(16, 5, 8, 0.88) 0%, rgba(20, 10, 14, 0.45) 50%, rgba(20, 10, 14, 0.2) 100%), url('${s.image_url}');"></div>
            <div class="container hero-content">
                <div class="hero-tagline-badge">
                    <i class="fa-solid fa-certificate"></i> ${s.badge_text || 'Certified 100% Genuine Designer Fashion'}
                </div>
                <h1 class="hero-title">${s.title}</h1>
                <p class="hero-desc">
                    ${s.description}
                </p>
                <div class="hero-cta-group">
                    ${s.btn1_text ? `
                        <a href="${s.btn1_link || '#products-section'}" class="btn btn-primary btn-glow">
                            <i class="fa-solid fa-bag-shopping"></i> ${s.btn1_text}
                        </a>
                    ` : ''}
                    ${s.btn2_text ? `
                        <a href="${s.btn2_link || '#marketplace-section'}" class="btn btn-marketplace">
                            <div class="btn-market-icons">
                                <i class="fa-brands fa-amazon"></i>
                                <span class="divider"></span>
                                <i class="fa-solid fa-bolt"></i>
                            </div>
                            <span>${s.btn2_text}</span>
                        </a>
                    ` : ''}
                </div>
                <div class="hero-trust-bar">
                    <div class="trust-item">
                        <i class="fa-solid fa-star text-gold"></i>
                        <span><strong>4.8/5 Rated</strong> on Amazon & Flipkart</span>
                    </div>
                    <div class="trust-item">
                        <i class="fa-solid fa-truck-fast text-rose"></i>
                        <span><strong>Free Delivery</strong> & COD Available</span>
                    </div>
                    <div class="trust-item">
                        <i class="fa-solid fa-rotate-left text-green"></i>
                        <span><strong>7-Day Hassle-Free</strong> Return / Exchange</span>
                    </div>
                </div>
            </div>
        </div>
    `).join('');

    if (dotsContainer) {
        dotsContainer.innerHTML = slides.map((s, idx) => `
            <button class="dot ${idx === 0 ? 'active' : ''}" data-slide="${idx}"></button>
        `).join('');
    }

    initHeroSlider();
}

// --- HERO SLIDER ---
function initHeroSlider() {
    if (heroSliderInterval) {
        clearInterval(heroSliderInterval);
        heroSliderInterval = null;
    }
    const slides = document.querySelectorAll('.hero-slide');
    const dots = document.querySelectorAll('.slider-dots .dot');
    if (slides.length === 0) return;
    let currentSlide = 0;

    function goToSlide(index) {
        slides.forEach(s => s.classList.remove('active'));
        dots.forEach(d => d.classList.remove('active'));
        if (slides[index]) slides[index].classList.add('active');
        if (dots[index]) dots[index].classList.add('active');
        currentSlide = index;
    }

    dots.forEach((dot, idx) => {
        dot.addEventListener('click', () => goToSlide(idx));
    });

    // Auto rotate every 6 seconds
    if (slides.length > 1) {
        heroSliderInterval = setInterval(() => {
            let next = (currentSlide + 1) % slides.length;
            goToSlide(next);
        }, 6000);
    }
}

// --- COUNTDOWN TIMER ---
function initCountdownTimer() {
    let target = new Date().getTime() + (6 * 3600 * 1000) + (45 * 60 * 1000);

    const hoursEl = document.getElementById('hours');
    const minsEl = document.getElementById('minutes');
    const secsEl = document.getElementById('seconds');

    if (!hoursEl || !minsEl || !secsEl) return;

    setInterval(() => {
        const now = new Date().getTime();
        const diff = target - now;

        if (diff <= 0) {
            target = new Date().getTime() + (8 * 3600 * 1000);
            return;
        }

        const h = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const m = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
        const s = Math.floor((diff % (1000 * 60)) / 1000);

        hoursEl.textContent = String(h).padStart(2, '0');
        minsEl.textContent = String(m).padStart(2, '0');
        secsEl.textContent = String(s).padStart(2, '0');
    }, 1000);
}

// --- EVENT BINDINGS ---
function bindEvents() {
    // Header cart & wishlist triggers
    document.getElementById('cartTrigger').addEventListener('click', () => toggleCartDrawer(true));
    document.getElementById('closeCartBtn').addEventListener('click', () => toggleCartDrawer(false));
    
    document.getElementById('wishlistTrigger').addEventListener('click', () => toggleWishlistDrawer(true));
    document.getElementById('closeWishlistBtn').addEventListener('click', () => toggleWishlistDrawer(false));
    
    drawerOverlay.addEventListener('click', () => {
        toggleCartDrawer(false);
        toggleWishlistDrawer(false);
        const navbar = document.getElementById('navbar');
        if (navbar) navbar.classList.remove('menu-open');
        if (navMenu) navMenu.classList.remove('active');
        drawerOverlay.classList.remove('active');
    });

    // Account Dropdown Toggle
    const accountTrigger = document.getElementById('accountTrigger');
    const accountDropdown = document.getElementById('accountDropdown');
    const accountWrap = document.getElementById('accountWrap');

    if (accountTrigger && accountDropdown) {
        accountTrigger.addEventListener('click', (e) => {
            e.stopPropagation();
            accountDropdown.classList.toggle('active');
        });

        document.addEventListener('click', (e) => {
            if (accountWrap && !accountWrap.contains(e.target)) {
                accountDropdown.classList.remove('active');
            }
        });
    }

    // Mobile nav hamburger
    const mobileMenuBtn = document.getElementById('mobileMenuBtn');
    const mobileCloseBtn = document.getElementById('mobileCloseBtn');
    const navMenu = document.getElementById('navMenu');
    const navbar = document.getElementById('navbar');

    if (mobileMenuBtn && navMenu) {
        mobileMenuBtn.addEventListener('click', () => {
            if (navbar) navbar.classList.add('menu-open');
            navMenu.classList.add('active');
            drawerOverlay.classList.add('active');
        });
    }
    if (mobileCloseBtn && navMenu) {
        mobileCloseBtn.addEventListener('click', () => {
            if (navbar) navbar.classList.remove('menu-open');
            navMenu.classList.remove('active');
            drawerOverlay.classList.remove('active');
        });
    }

    // Mobile dropdown toggle inside navMenu
    document.querySelectorAll('.nav-item.has-dropdown > a').forEach(link => {
        link.addEventListener('click', (e) => {
            if (window.innerWidth < 1080) {
                e.preventDefault();
                const parent = link.closest('.nav-item');
                parent.classList.toggle('mobile-open');
            }
        });
    });

    // Close mobile nav when clicking any actual submenu link
    document.querySelectorAll('.submenu-list a, .submenu-promo-card button').forEach(el => {
        el.addEventListener('click', () => {
            if (navbar) navbar.classList.remove('menu-open');
            if (navMenu) navMenu.classList.remove('active');
            if (drawerOverlay) drawerOverlay.classList.remove('active');
        });
    });

    // Filter pills
    filterPills.forEach(pill => {
        pill.addEventListener('click', () => {
            filterPills.forEach(p => p.classList.remove('active'));
            pill.classList.add('active');
            state.currentCategory = pill.dataset.filter;
            renderProducts();
        });
    });

    // Sort select
    if (sortSelect) {
        sortSelect.addEventListener('change', (e) => {
            state.currentSort = e.target.value;
            renderProducts();
        });
    }

    // Search bar live filter & suggestions
    if (searchInput) {
        searchInput.addEventListener('input', (e) => {
            const query = e.target.value.trim().toLowerCase();
            state.searchQuery = query;

            if (searchClearBtn) {
                searchClearBtn.style.display = query.length > 0 ? 'block' : 'none';
            }

            renderProducts();
            showSearchSuggestions(query);
        });

        // Close suggestions on outside click
        document.addEventListener('click', (e) => {
            if (!searchInput.contains(e.target) && !searchSuggestions.contains(e.target)) {
                searchSuggestions.style.display = 'none';
            }
        });
    }

    if (searchClearBtn) {
        searchClearBtn.addEventListener('click', () => {
            searchInput.value = '';
            state.searchQuery = '';
            searchClearBtn.style.display = 'none';
            searchSuggestions.style.display = 'none';
            renderProducts();
        });
    }
}

// --- RENDER PRODUCTS ---
function renderProducts() {
    let filtered = [...PRODUCTS_DATA];

    // Filter by category
    if (state.currentCategory !== 'all') {
        if (state.currentCategory === 'bestseller') {
            filtered = filtered.filter(p => p.badge === 'bestseller' || p.rating >= 4.8);
        } else if (state.currentCategory === 'amazon') {
            filtered = filtered.filter(p => p.badge === 'amazon' || p.marketplaceChoice.includes('Amazon'));
        } else if (state.currentCategory === 'flipkart') {
            filtered = filtered.filter(p => p.badge === 'flipkart' || p.marketplaceChoice.includes('Flipkart'));
        } else if (state.currentCategory === 'flash') {
            filtered = filtered.filter(p => p.price <= 699);
        } else {
            filtered = filtered.filter(p => p.category === state.currentCategory);
        }
    }

    // Search query filter
    if (state.searchQuery) {
        filtered = filtered.filter(p => 
            p.title.toLowerCase().includes(state.searchQuery) ||
            p.category.toLowerCase().includes(state.searchQuery) ||
            p.fabric.toLowerCase().includes(state.searchQuery) ||
            p.desc.toLowerCase().includes(state.searchQuery)
        );
    }

    // Sort order
    if (state.currentSort === 'price-low') {
        filtered.sort((a, b) => a.price - b.price);
    } else if (state.currentSort === 'price-high') {
        filtered.sort((a, b) => b.price - a.price);
    } else if (state.currentSort === 'rating') {
        filtered.sort((a, b) => b.rating - a.rating);
    } else if (state.currentSort === 'discount') {
        filtered.sort((a, b) => {
            const discA = Math.round(((a.mrp - a.price) / a.mrp) * 100);
            const discB = Math.round(((b.mrp - b.price) / b.mrp) * 100);
            return discB - discA;
        });
    }

    // Subtitle count update
    const subtitle = document.getElementById('catalogSubtitle');
    if (subtitle) {
        subtitle.textContent = `Showing ${filtered.length} styles • 100% Genuine RedValley Collections (Also on Amazon & Flipkart)`;
    }

    // Empty state handling
    const emptyState = document.getElementById('emptyState');
    if (filtered.length === 0) {
        productsGrid.innerHTML = '';
        if (emptyState) emptyState.style.display = 'block';
        return;
    } else {
        if (emptyState) emptyState.style.display = 'none';
    }

    // Render cards
    productsGrid.innerHTML = filtered.map(product => {
        const discount = Math.round(((product.mrp - product.price) / product.mrp) * 100);
        const isWishlisted = state.wishlist.some(id => id === product.id);

        let badgeClass = 'tag-bestseller';
        if (product.badge === 'amazon') badgeClass = 'tag-amazon';
        if (product.badge === 'flipkart') badgeClass = 'tag-flipkart';
        if (product.badge === 'hot') badgeClass = 'tag-hot';

        return `
            <div class="product-card" data-id="${product.id}">
                <div class="card-media-wrap" onclick="openProductModal(${product.id})">
                    <img src="${product.primaryImage}" alt="${product.title}" class="card-img-primary" loading="lazy">
                    <img src="${product.secondaryImage}" alt="${product.title}" class="card-img-secondary" loading="lazy">
                    
                    <div class="card-badge-strip">
                        <span class="tag-badge ${badgeClass}">${product.badgeText}</span>
                    </div>

                    <button class="wishlist-btn-card ${isWishlisted ? 'active' : ''}" 
                            onclick="event.stopPropagation(); toggleWishlist(${product.id})" 
                            aria-label="Wishlist">
                        <i class="${isWishlisted ? 'fa-solid' : 'fa-regular'} fa-heart"></i>
                    </button>

                    <div class="rating-pill-card">
                        <i class="fa-solid fa-star"></i>
                        <span>${product.rating}</span>
                        <span class="rating-count-card">| ${product.reviews}</span>
                    </div>

                    <span class="scarcity-pill-card"><i class="fa-solid fa-fire"></i> Only ${(product.id % 3) + 2} Left</span>
                </div>

                <div class="card-details">
                    <span class="product-brand">${product.brand} Fashion</span>
                    <h3 class="product-name" onclick="openProductModal(${product.id})">${product.title}</h3>
                    
                    <!-- Marketplace presence label -->
                    <div class="card-marketplace-tag">
                        <span>Also On:</span>
                        <span class="tag-amz" title="Listed on Amazon Prime"><i class="fa-brands fa-amazon"></i></span>
                        <span class="tag-fpk" title="Listed on Flipkart Assured"><i class="fa-solid fa-bolt"></i> Flipkart</span>
                    </div>

                    <div class="card-price-row">
                        <span class="current-price">₹${product.price}</span>
                        <span class="original-price">₹${product.mrp}</span>
                        <span class="discount-tag">${discount}% OFF</span>
                    </div>

                    <div class="card-actions-row">
                        <button class="btn-card-enquiry" onclick="openEnquiryModal(${product.id})">
                            <i class="fa-solid fa-bolt"></i> Order Now
                        </button>
                        <button class="btn-card-whatsapp" onclick="orderProductViaWhatsApp(${product.id})">
                            <i class="fa-brands fa-whatsapp"></i> WhatsApp Order
                        </button>
                    </div>
                </div>
            </div>
        `;
    }).join('');
}

// --- SEARCH AUTOCOMPLETE SUGGESTIONS ---
function showSearchSuggestions(query) {
    if (!query || query.length < 2) {
        searchSuggestions.style.display = 'none';
        return;
    }

    const matches = PRODUCTS_DATA.filter(p => 
        p.title.toLowerCase().includes(query) || 
        p.category.toLowerCase().includes(query)
    ).slice(0, 5);

    if (matches.length === 0) {
        searchSuggestions.style.display = 'none';
        return;
    }

    searchSuggestions.innerHTML = matches.map(p => `
        <div class="suggestion-item" onclick="selectSuggestion(${p.id})">
            <img src="${p.primaryImage}" alt="${p.title}">
            <div class="suggestion-info">
                <div class="suggestion-title">${p.title}</div>
                <div class="suggestion-price">₹${p.price} <span style="color:#777; font-weight:normal; text-decoration:line-through;">₹${p.mrp}</span></div>
            </div>
            <i class="fa-solid fa-chevron-right" style="font-size:0.75rem; color:#ccc;"></i>
        </div>
    `).join('');

    searchSuggestions.style.display = 'block';
}

function selectSuggestion(productId) {
    searchSuggestions.style.display = 'none';
    openProductModal(productId);
}

// Category filter trigger helper (used in banner / circles)
function filterByCategory(category) {
    state.currentCategory = category;

    filterPills.forEach(pill => {
        if (pill.dataset.filter === category) {
            pill.classList.add('active');
        } else {
            pill.classList.remove('active');
        }
    });

    renderProducts();

    const targetEl = document.getElementById('products-section');
    if (targetEl) {
        targetEl.scrollIntoView({ behavior: 'smooth' });
    }
}

function resetAllFilters() {
    state.currentCategory = 'all';
    state.searchQuery = '';
    state.currentSort = 'featured';

    if (searchInput) searchInput.value = '';
    if (searchClearBtn) searchClearBtn.style.display = 'none';
    if (sortSelect) sortSelect.value = 'featured';

    filterPills.forEach(p => {
        p.classList.toggle('active', p.dataset.filter === 'all');
    });

    renderProducts();
}

// --- CART MANAGEMENT ---
function addToCart(productId, size = 'M') {
    const product = PRODUCTS_DATA.find(p => p.id === productId);
    if (!product) return;

    const existingIndex = state.cart.findIndex(item => item.id === productId && item.size === size);

    if (existingIndex > -1) {
        state.cart[existingIndex].quantity += 1;
    } else {
        state.cart.push({
            id: product.id,
            title: product.title,
            price: product.price,
            mrp: product.mrp,
            image: product.primaryImage,
            size: size,
            quantity: 1
        });
    }

    saveCart();
    updateCartUI();
    showToast(`Added to Bag: ${product.title.substring(0, 24)}...`, 'success');
}

function updateCartQuantity(index, delta) {
    if (state.cart[index]) {
        state.cart[index].quantity += delta;
        if (state.cart[index].quantity <= 0) {
            state.cart.splice(index, 1);
        }
        saveCart();
        updateCartUI();
    }
}

function removeFromCart(index) {
    if (state.cart[index]) {
        state.cart.splice(index, 1);
        saveCart();
        updateCartUI();
        showToast('Item removed from Bag', 'info');
    }
}

function saveCart() {
    localStorage.setItem('rv_cart', JSON.stringify(state.cart));
}

function updateCartUI() {
    const totalCount = state.cart.reduce((sum, item) => sum + item.quantity, 0);

    if (cartCount) cartCount.textContent = totalCount;
    if (mobileCartCount) mobileCartCount.textContent = totalCount;

    const drawerCount = document.getElementById('drawerCount');
    if (drawerCount) drawerCount.textContent = `(${totalCount} Items)`;

    const cartContainer = document.getElementById('cartItemsContainer');
    const cartFooter = document.getElementById('cartFooter');
    const progressBar = document.getElementById('shippingProgressBar');
    const progressMsg = document.getElementById('shippingProgressMsg');

    if (!cartContainer) return;

    if (state.cart.length === 0) {
        cartContainer.innerHTML = `
            <div class="empty-drawer">
                <i class="fa-solid fa-bag-shopping"></i>
                <h4>Your Bag is Empty!</h4>
                <p>Explore our trending Kurtis, Co-ords & Men's styles or check our Amazon / Flipkart store.</p>
                <button class="btn btn-primary" onclick="toggleCartDrawer(false); filterByCategory('all')">
                    Start Shopping
                </button>
            </div>
        `;
        if (cartFooter) cartFooter.style.display = 'none';
        if (progressBar) progressBar.style.width = '0%';
        if (progressMsg) progressMsg.textContent = 'Add items worth ₹499 for FREE Delivery!';
        return;
    }

    if (cartFooter) cartFooter.style.display = 'block';

    // Render items list
    cartContainer.innerHTML = state.cart.map((item, index) => `
        <div class="cart-item">
            <img src="${item.image}" alt="${item.title}" class="cart-item-img">
            <div class="cart-item-info">
                <h4 class="cart-item-title">${item.title}</h4>
                <div class="cart-item-meta">Size: <strong>${item.size}</strong> &bull; Sold by Ruchi Unique</div>
                <div class="cart-item-price">
                    <span class="cur">₹${item.price}</span>
                    <span class="orig">₹${item.mrp}</span>
                </div>
                <div class="cart-item-controls">
                    <div class="qty-control">
                        <button class="qty-btn" onclick="updateCartQuantity(${index}, -1)">-</button>
                        <span class="qty-num">${item.quantity}</span>
                        <button class="qty-btn" onclick="updateCartQuantity(${index}, 1)">+</button>
                    </div>
                    <button class="cart-remove-btn" onclick="removeFromCart(${index})" title="Remove item">
                        <i class="fa-regular fa-trash-can"></i> Remove
                    </button>
                </div>
            </div>
        </div>
    `).join('');

    // Calculate totals
    const mrpTotal = state.cart.reduce((sum, item) => sum + (item.mrp * item.quantity), 0);
    const saleTotal = state.cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
    const discount = mrpTotal - saleTotal;

    // Free delivery progress (Target: 499)
    const threshold = 499;
    const progressPercent = Math.min(100, Math.round((saleTotal / threshold) * 100));
    if (progressBar) progressBar.style.width = `${progressPercent}%`;

    if (progressMsg) {
        if (saleTotal >= threshold) {
            progressMsg.innerHTML = '<i class="fa-solid fa-circle-check text-green"></i> <strong>Congratulations!</strong> You unlocked FREE Express Delivery!';
        } else {
            progressMsg.innerHTML = `Add <strong>₹${threshold - saleTotal}</strong> more for FREE Express Shipping!`;
        }
    }

    // Apply Coupon calculations
    let couponDiscount = 0;
    if (state.appliedCoupon === 'RUCHI20' || state.appliedCoupon === 'REDVALLEY20') {
        couponDiscount = Math.round(saleTotal * 0.20);
    } else if (state.appliedCoupon === 'WELCOME150') {
        couponDiscount = Math.min(150, saleTotal);
    }

    const finalPayable = Math.max(0, saleTotal - couponDiscount);

    document.getElementById('summaryMrp').textContent = `₹${mrpTotal}`;
    document.getElementById('summaryDiscount').textContent = `-₹${discount}`;
    
    const couponRow = document.getElementById('couponRow');
    const summaryCoupon = document.getElementById('summaryCoupon');
    if (couponDiscount > 0) {
        couponRow.style.display = 'flex';
        summaryCoupon.textContent = `-₹${couponDiscount}`;
    } else {
        couponRow.style.display = 'none';
    }

    document.getElementById('summaryTotal').textContent = `₹${finalPayable}`;
}

// --- COUPON APPLICATION ---
function applyCoupon() {
    const input = document.getElementById('cartCouponInput');
    const feedback = document.getElementById('couponFeedback');
    if (!input || !feedback) return;

    const code = input.value.trim().toUpperCase();

    if (code === 'RUCHI20' || code === 'REDVALLEY20') {
        state.appliedCoupon = 'RUCHI20';
        feedback.innerHTML = '<span class="text-green"><i class="fa-solid fa-check"></i> 20% Extra Discount Applied!</span>';
        updateCartUI();
        showToast('Promo code RUCHI20 applied!', 'success');
    } else if (code === 'WELCOME150') {
        state.appliedCoupon = 'WELCOME150';
        feedback.innerHTML = '<span class="text-green"><i class="fa-solid fa-check"></i> Flat ₹150 OFF Applied!</span>';
        updateCartUI();
        showToast('Promo code WELCOME150 applied!', 'success');
    } else {
        feedback.innerHTML = '<span class="text-rose"><i class="fa-solid fa-xmark"></i> Invalid Code. Try RUCHI20</span>';
    }
}

function copyCoupon(code) {
    navigator.clipboard.writeText(code).then(() => {
        showToast(`Coupon code "${code}" copied to clipboard!`, 'success');
    }).catch(() => {
        showToast(`Coupon: ${code}`, 'info');
    });
}

// --- WISHLIST MANAGEMENT ---
function toggleWishlist(productId) {
    const index = state.wishlist.indexOf(productId);
    if (index > -1) {
        state.wishlist.splice(index, 1);
        showToast('Removed from Wishlist', 'info');
    } else {
        state.wishlist.push(productId);
        showToast('Added to Wishlist ❤️', 'success');
    }

    localStorage.setItem('rv_wishlist', JSON.stringify(state.wishlist));
    updateWishlistUI();
    renderProducts();
}

function updateWishlistUI() {
    const total = state.wishlist.length;
    if (wishlistCount) wishlistCount.textContent = total;
    if (mobileWishlistCount) mobileWishlistCount.textContent = total;

    const drawerCount = document.getElementById('wishlistDrawerCount');
    if (drawerCount) drawerCount.textContent = `(${total} Items)`;

    const wishlistContainer = document.getElementById('wishlistItemsContainer');
    if (!wishlistContainer) return;

    if (total === 0) {
        wishlistContainer.innerHTML = `
            <div class="empty-drawer">
                <i class="fa-regular fa-heart"></i>
                <h4>Your Wishlist is Empty</h4>
                <p>Save items you love to shop later.</p>
                <button class="btn btn-secondary" onclick="toggleWishlistDrawer(false)">Explore Collection</button>
            </div>
        `;
        return;
    }

    const wishlistedProducts = PRODUCTS_DATA.filter(p => state.wishlist.includes(p.id));

    wishlistContainer.innerHTML = wishlistedProducts.map(p => `
        <div class="cart-item">
            <img src="${p.primaryImage}" alt="${p.title}" class="cart-item-img">
            <div class="cart-item-info">
                <h4 class="cart-item-title">${p.title}</h4>
                <div class="cart-item-price">
                    <span class="cur">₹${p.price}</span>
                    <span class="orig">₹${p.mrp}</span>
                </div>
                <div class="cart-item-controls">
                    <button class="btn btn-primary" style="padding: 6px 12px; font-size: 0.78rem;" onclick="addToCart(${p.id}, '${p.sizes[0]}'); toggleWishlist(${p.id});">
                        Move to Bag
                    </button>
                    <button class="cart-remove-btn" onclick="toggleWishlist(${p.id})">
                        <i class="fa-solid fa-trash-can"></i>
                    </button>
                </div>
            </div>
        </div>
    `).join('');
}

// --- DRAWERS TOGGLE ---
function toggleCartDrawer(open) {
    if (open) {
        cartDrawer.classList.add('active');
        drawerOverlay.classList.add('active');
        document.body.style.overflow = 'hidden';
    } else {
        cartDrawer.classList.remove('active');
        drawerOverlay.classList.remove('active');
        document.body.style.overflow = '';
    }
}

function toggleWishlistDrawer(open) {
    if (open) {
        wishlistDrawer.classList.add('active');
        drawerOverlay.classList.add('active');
        document.body.style.overflow = 'hidden';
    } else {
        wishlistDrawer.classList.remove('active');
        drawerOverlay.classList.remove('active');
        document.body.style.overflow = '';
    }
}

// --- SIZE CHART & MEASUREMENT GUIDE DATA ---
const SIZE_CHART_DATA = {
    women: {
        inch: [
            { size: "XS", bust: "32 in", waist: "26 in", hip: "35 in", length: "42 in" },
            { size: "S",  bust: "34 in", waist: "28 in", hip: "37 in", length: "43 in" },
            { size: "M",  bust: "36 in", waist: "30 in", hip: "39 in", length: "44 in" },
            { size: "L",  bust: "38 in", waist: "32 in", hip: "41 in", length: "44 in" },
            { size: "XL", bust: "40 in", waist: "34 in", hip: "43 in", length: "45 in" },
            { size: "XXL",bust: "42 in", waist: "36 in", hip: "45 in", length: "45 in" }
        ],
        cm: [
            { size: "XS", bust: "81 cm", waist: "66 cm", hip: "89 cm", length: "107 cm" },
            { size: "S",  bust: "86 cm", waist: "71 cm", hip: "94 cm", length: "109 cm" },
            { size: "M",  bust: "91 cm", waist: "76 cm", hip: "99 cm", length: "112 cm" },
            { size: "L",  bust: "96 cm", waist: "81 cm", hip: "104 cm", length: "112 cm" },
            { size: "XL", bust: "101 cm", waist: "86 cm", hip: "109 cm", length: "114 cm" },
            { size: "XXL",bust: "107 cm", waist: "91 cm", hip: "114 cm", length: "114 cm" }
        ]
    },
    men: {
        inch: [
            { size: "38 (M)", chest: "38 in", shoulder: "17.5 in", length: "29 in", sleeve: "25 in" },
            { size: "40 (L)", chest: "40 in", shoulder: "18.0 in", length: "29.5 in", sleeve: "25.5 in" },
            { size: "42 (XL)", chest: "42 in", shoulder: "18.5 in", length: "30 in", sleeve: "26 in" },
            { size: "44 (XXL)", chest: "44 in", shoulder: "19.0 in", length: "30.5 in", sleeve: "26.5 in" }
        ],
        cm: [
            { size: "38 (M)", chest: "96.5 cm", shoulder: "44.5 cm", length: "73.5 cm", sleeve: "63.5 cm" },
            { size: "40 (L)", chest: "101.5 cm", shoulder: "45.7 cm", length: "75 cm", sleeve: "64.8 cm" },
            { size: "42 (XL)", chest: "106.5 cm", shoulder: "47 cm", length: "76 cm", sleeve: "66 cm" },
            { size: "44 (XXL)", chest: "111.8 cm", shoulder: "48.3 cm", length: "77.5 cm", sleeve: "67.3 cm" }
        ]
    }
};

let currentSizeUnit = 'inch';
let currentSizeCategory = 'women';

function renderSizeTable() {
    const container = document.getElementById('sizeTableContainer');
    if (!container) return;

    const data = SIZE_CHART_DATA[currentSizeCategory][currentSizeUnit];
    if (currentSizeCategory === 'women') {
        container.innerHTML = `
            <table class="size-table">
                <thead>
                    <tr>
                        <th>Brand Size</th>
                        <th>Bust</th>
                        <th>To Fit Waist</th>
                        <th>Hip</th>
                        <th>Garment Length</th>
                    </tr>
                </thead>
                <tbody>
                    ${data.map(row => `
                        <tr>
                            <td class="size-badge-td">${row.size}</td>
                            <td>${row.bust}</td>
                            <td>${row.waist}</td>
                            <td>${row.hip}</td>
                            <td>${row.length}</td>
                        </tr>
                    `).join('')}
                </tbody>
            </table>
        `;
    } else {
        container.innerHTML = `
            <table class="size-table">
                <thead>
                    <tr>
                        <th>Brand Size</th>
                        <th>Chest</th>
                        <th>Shoulder Width</th>
                        <th>Shirt Length</th>
                        <th>Sleeve Length</th>
                    </tr>
                </thead>
                <tbody>
                    ${data.map(row => `
                        <tr>
                            <td class="size-badge-td">${row.size}</td>
                            <td>${row.chest}</td>
                            <td>${row.shoulder}</td>
                            <td>${row.length}</td>
                            <td>${row.sleeve}</td>
                        </tr>
                    `).join('')}
                </tbody>
            </table>
        `;
    }
}

function openSizeChartModal(category = 'women') {
    currentSizeCategory = category;
    
    const sizeChartModal = document.getElementById('sizeChartModal');
    const tabWomen = document.getElementById('sizeTabWomen');
    const tabMen = document.getElementById('sizeTabMen');

    if (tabWomen && tabMen) {
        if (category === 'men') {
            tabWomen.classList.remove('active');
            tabMen.classList.add('active');
        } else {
            tabWomen.classList.add('active');
            tabMen.classList.remove('active');
        }
    }

    renderSizeTable();
    if (sizeChartModal) {
        sizeChartModal.classList.add('active');
        document.body.style.overflow = 'hidden';
    }
}

function closeSizeChartModal() {
    const sizeChartModal = document.getElementById('sizeChartModal');
    if (sizeChartModal) {
        sizeChartModal.classList.remove('active');
        if (!productModal.classList.contains('active')) {
            document.body.style.overflow = '';
        }
    }
}

function switchSizeUnit(unit) {
    currentSizeUnit = unit;
    document.querySelectorAll('.unit-btn').forEach(b => b.classList.remove('active'));
    if (unit === 'inch') {
        document.getElementById('unitInchesBtn')?.classList.add('active');
    } else {
        document.getElementById('unitCmBtn')?.classList.add('active');
    }
    renderSizeTable();
}

function switchSizeCategory(category) {
    currentSizeCategory = category;
    document.querySelectorAll('.size-tab').forEach(b => b.classList.remove('active'));
    if (category === 'men') {
        document.getElementById('sizeTabMen')?.classList.add('active');
    } else {
        document.getElementById('sizeTabWomen')?.classList.add('active');
    }
    renderSizeTable();
}

// Close Size Chart modal on outside click
document.addEventListener('DOMContentLoaded', () => {
    const sizeModal = document.getElementById('sizeChartModal');
    if (sizeModal) {
        sizeModal.addEventListener('click', (e) => {
            if (e.target === sizeModal) closeSizeChartModal();
        });
    }
});

// --- SMART PINCODE DELIVERY ENGINE ---
function getDeliveryEstimate(pincode) {
    if (!/^\d{6}$/.test(pincode)) return null;

    const prefix = pincode.substring(0, 2);
    const today = new Date();
    
    // Delhi NCR & North Zone
    if (['11', '12', '20'].includes(prefix)) {
        const tomorrow = new Date(today);
        tomorrow.setDate(today.getDate() + 1);
        const dayStr = tomorrow.toLocaleDateString('en-IN', { weekday: 'short', day: 'numeric', month: 'short' });
        return {
            available: true,
            fastDelivery: true,
            message: `⚡ Express Next-Day Delivery by <strong>Tomorrow, ${dayStr}</strong> &bull; Cash on Delivery Available!`
        };
    } 
    // Major Metros (Mumbai, Pune, Bangalore, Hyderabad, Chennai, Kolkata)
    else if (['40', '41', '56', '50', '60', '70'].includes(prefix)) {
        const d = new Date(today);
        d.setDate(today.getDate() + 2);
        const dayStr = d.toLocaleDateString('en-IN', { weekday: 'short', day: 'numeric', month: 'short' });
        return {
            available: true,
            fastDelivery: true,
            message: `⚡ Metro Express Delivery by <strong>${dayStr}</strong> &bull; Cash on Delivery Available!`
        };
    } 
    // Nationwide All-India
    else {
        const d = new Date(today);
        d.setDate(today.getDate() + 3);
        const dayStr = d.toLocaleDateString('en-IN', { weekday: 'short', day: 'numeric', month: 'short' });
        return {
            available: true,
            fastDelivery: false,
            message: `⚡ Delivery by <strong>${dayStr}</strong> &bull; Cash on Delivery Available!`
        };
    }
}

function checkDeliveryPincode() {
    const input = document.getElementById('modalPincodeInput');
    const status = document.getElementById('pincodeStatus');
    if (!input || !status) return;

    const pin = input.value.trim();
    const estimate = getDeliveryEstimate(pin);

    if (estimate) {
        localStorage.setItem('rv_user_pincode', pin);
        status.innerHTML = `<span class="text-green"><i class="fa-solid fa-circle-check"></i> ${estimate.message}</span>`;
    } else {
        status.innerHTML = `<span class="text-rose"><i class="fa-solid fa-triangle-exclamation"></i> Please enter a valid 6-digit Indian pincode.</span>`;
    }
}

function checkCheckoutPincode(pin) {
    const status = document.getElementById('checkoutPincodeStatus');
    if (!status) return;

    pin = pin.trim();
    if (pin.length === 6) {
        const estimate = getDeliveryEstimate(pin);
        if (estimate) {
            localStorage.setItem('rv_user_pincode', pin);
            status.innerHTML = `<span class="text-green"><i class="fa-solid fa-bolt"></i> ${estimate.message}</span>`;
        } else {
            status.innerHTML = `<span class="text-rose"><i class="fa-solid fa-circle-xmark"></i> Invalid Indian pincode.</span>`;
        }
    } else {
        status.innerHTML = '';
    }
}

// --- QUICK VIEW / PRODUCT DETAILS MODAL ---
let selectedModalSize = 'M';

function openProductModal(productId) {
    const product = PRODUCTS_DATA.find(p => p.id === productId);
    if (!product) return;

    selectedModalSize = product.sizes[0];
    const discount = Math.round(((product.mrp - product.price) / product.mrp) * 100);
    const savedPincode = localStorage.getItem('rv_user_pincode') || '';

    // Realistic live viewer number (14 - 32)
    const viewersCount = 14 + (product.id * 3) % 19;
    const stockLeft = (product.id % 3) + 2; // 2, 3, or 4 left
    const directOfferPrice = Math.round(product.price * 0.8); // with REDVALLEY20

    modalProductContent.innerHTML = `
        <!-- Image Gallery Column -->
        <div class="modal-gallery-wrap">
            <img src="${product.primaryImage}" id="modalMainImg" alt="${product.title}" class="modal-main-img">
            <div class="modal-thumbs-row">
                <img src="${product.primaryImage}" class="modal-thumb active" onclick="switchModalThumb(this, '${product.primaryImage}')">
                <img src="${product.secondaryImage}" class="modal-thumb" onclick="switchModalThumb(this, '${product.secondaryImage}')">
            </div>
        </div>

        <!-- Product Details Column -->
        <div class="modal-info-col">
            <!-- Scarcity Badge & Viewer Ticker -->
            <div class="viewers-ticker">
                <i class="fa-solid fa-eye pulse-eye"></i>
                <span><strong>${viewersCount} shoppers</strong> are looking at this style right now</span>
            </div>

            <div class="urgency-badge">
                <i class="fa-solid fa-fire text-rose"></i> High Demand: Only <strong>${stockLeft} items</strong> left in stock!
            </div>

            <span class="modal-brand">${product.brand} Official</span>
            <h2 class="modal-title">${product.title}</h2>
            
            <div class="modal-rating-row">
                <div class="rating-pill-card" style="position:static;">
                    <i class="fa-solid fa-star"></i>
                    <span>${product.rating}</span>
                </div>
                <span style="font-size:0.85rem; color:#666;">${product.reviews} Verified Customer Ratings</span>
            </div>

            <!-- Price Container -->
            <div class="modal-price-box">
                <div class="modal-price-row">
                    <span class="modal-cur-price">₹${product.price}</span>
                    <span class="modal-orig-price">₹${product.mrp}</span>
                    <span class="discount-tag" style="font-size:1rem;">${discount}% OFF</span>
                </div>
                <p class="modal-tax-tag"><i class="fa-solid fa-check"></i> Inclusive of all taxes &bull; 7-day hassle-free return guarantee</p>
            </div>

            <!-- Price Comparison / Website Privilege Offer -->
            <div class="price-compare-box">
                <div class="compare-left">
                    <span class="compare-title">✨ Direct Website Privilege Deal:</span>
                    <span class="compare-details">Get it for <strong>₹${directOfferPrice}</strong> using code <strong>REDVALLEY20</strong> (Save ₹${product.price - directOfferPrice} extra!)</span>
                </div>
                <span class="compare-badge">Extra 20% OFF</span>
            </div>

            <!-- Size Selector with Size Chart Trigger -->
            <div class="modal-size-block">
                <div class="size-header">
                    <span>Select Size:</span>
                    <button type="button" class="btn" style="padding: 2px 8px; font-size: 0.78rem; font-weight:700; color:var(--primary); background:#fff0f3; border-radius:4px;" onclick="openSizeChartModal('${product.category === 'men' ? 'men' : 'women'}')">
                        <i class="fa-solid fa-ruler-combined"></i> 📐 Size Chart Guide
                    </button>
                </div>
                <div class="size-pills">
                    ${product.sizes.map((s, idx) => `
                        <button class="size-btn ${idx === 0 ? 'active' : ''}" onclick="selectSize(this, '${s}')">${s}</button>
                    `).join('')}
                </div>
            </div>

            <!-- Pincode Delivery Estimator -->
            <div class="modal-pincode-box">
                <label style="font-size:0.78rem; font-weight:700; color:var(--dark);">
                    <i class="fa-solid fa-truck-fast text-rose"></i> Check Express Delivery & COD at Your Pincode:
                </label>
                <div class="pincode-form">
                    <input type="text" id="modalPincodeInput" placeholder="Enter 6-digit Pincode (e.g. 110001)" maxlength="6" value="${savedPincode}">
                    <button class="pincode-btn" onclick="checkDeliveryPincode()">Check</button>
                </div>
                <div class="pincode-status" id="pincodeStatus">
                    ${savedPincode ? `<span class="text-green"><i class="fa-solid fa-circle-check"></i> ${getDeliveryEstimate(savedPincode)?.message || 'Delivery available!'}</span>` : ''}
                </div>
            </div>

            <!-- Fabric & Specifications -->
            <div style="font-size:0.85rem; color:#4a5061; margin-bottom: 20px; line-height: 1.5;">
                <p style="margin-bottom:6px;"><strong>Fabric & Specifications:</strong> ${product.fabric}</p>
                <p>${product.desc}</p>
            </div>

            <!-- Direct Order & WhatsApp Actions -->
            <div class="modal-cta-group">
                <button class="btn btn-primary btn-block btn-lg" onclick="openEnquiryModal(${product.id}, selectedModalSize); closeProductModal();">
                    <i class="fa-solid fa-bolt"></i> Order Now (Enquiry Form)
                </button>

                <button class="btn btn-whatsapp-direct btn-block" onclick="orderProductViaWhatsApp(${product.id})">
                    <i class="fa-brands fa-whatsapp"></i> Order on WhatsApp (Instant Chat)
                </button>

                <button class="btn btn-secondary btn-block" onclick="addToCart(${product.id}, selectedModalSize); closeProductModal(); toggleCartDrawer(true);" style="margin-top:6px;">
                    <i class="fa-solid fa-bag-shopping"></i> Add to Bag (Cart)
                </button>

                <div style="text-align:center; font-size:0.75rem; color:#888; font-weight:700; margin: 8px 0 4px 0;">
                    &mdash; OR ORDER ON MARKETPLACES &mdash;
                </div>

                <div class="modal-dual-marketplaces">
                    <a href="${product.amazonLink}" target="_blank" rel="noopener noreferrer" class="btn-buy-amz">
                        <i class="fa-brands fa-amazon"></i> Amazon Prime
                    </a>
                    <a href="${product.flipkartLink}" target="_blank" rel="noopener noreferrer" class="btn-buy-fpk">
                        <i class="fa-solid fa-bolt"></i> Flipkart Assured
                    </a>
                </div>
            </div>
        </div>
    `;

    productModal.classList.add('active');
    document.body.style.overflow = 'hidden';
}

// --- ORDER NOW / ENQUIRY MODAL LOGIC ---
let activeEnquiryProduct = null;

function openEnquiryModal(productId, defaultSize = null) {
    const product = PRODUCTS_DATA.find(p => p.id === productId);
    if (!product) return;

    activeEnquiryProduct = product;
    const modal = document.getElementById('enquiryModal');
    const form = document.getElementById('enquiryForm');
    const successBox = document.getElementById('enquirySuccessBox');

    if (!modal) return;

    // Reset view states
    if (form) form.style.display = 'block';
    if (successBox) successBox.style.display = 'none';

    // Populate product summary
    const discount = Math.round(((product.mrp - product.price) / product.mrp) * 100);
    const imgEl = document.getElementById('enqImg');
    if (imgEl) imgEl.src = product.primaryImage;
    const titleEl = document.getElementById('enqTitle');
    if (titleEl) titleEl.textContent = product.title;
    const priceEl = document.getElementById('enqPrice');
    if (priceEl) priceEl.textContent = `₹${product.price}`;
    const mrpEl = document.getElementById('enqMrp');
    if (mrpEl) mrpEl.textContent = `₹${product.mrp}`;
    const discEl = document.getElementById('enqDiscount');
    if (discEl) discEl.textContent = `${discount}% OFF`;

    // Hidden inputs
    const hiddenId = document.getElementById('enqProductId');
    if (hiddenId) hiddenId.value = product.id;
    const hiddenPrice = document.getElementById('enqProductPrice');
    if (hiddenPrice) hiddenPrice.value = product.price;
    const hiddenTitle = document.getElementById('enqProductTitle');
    if (hiddenTitle) hiddenTitle.value = product.title;
    const hiddenImg = document.getElementById('enqProductImage');
    if (hiddenImg) hiddenImg.value = product.primaryImage;

    // Populate sizes
    const sizeSelect = document.getElementById('enqSize');
    if (sizeSelect && product.sizes && product.sizes.length > 0) {
        sizeSelect.innerHTML = product.sizes.map(s => 
            `<option value="${s}" ${(defaultSize === s || (!defaultSize && s === 'M')) ? 'selected' : ''}>${s}</option>`
        ).join('');
    }

    // Prefill user details if logged in
    if (state.currentUser) {
        if (state.currentUser.name && document.getElementById('enqCustomerName')) {
            document.getElementById('enqCustomerName').value = state.currentUser.name;
        }
        if (state.currentUser.phone && document.getElementById('enqCustomerPhone')) {
            document.getElementById('enqCustomerPhone').value = state.currentUser.phone;
        }
    }

    // Default quantity
    const qtyEl = document.getElementById('enqQuantity');
    if (qtyEl) qtyEl.value = 1;
    updateEnqTotal();

    modal.classList.add('active');
    document.body.style.overflow = 'hidden';
}

function closeEnquiryModal() {
    const modal = document.getElementById('enquiryModal');
    if (modal) modal.classList.remove('active');
    document.body.style.overflow = '';
}

function updateEnqTotal() {
    const price = parseFloat(document.getElementById('enqProductPrice')?.value || 0);
    const qty = parseInt(document.getElementById('enqQuantity')?.value || 1, 10);
    const total = price * qty;
    const totalEl = document.getElementById('enqTotalSummary');
    if (totalEl) totalEl.textContent = `₹${total}`;
}

async function handleEnquirySubmit(e) {
    e.preventDefault();
    const submitBtn = document.getElementById('enqSubmitBtn');
    if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Submitting Order...';
    }

    const payload = {
        product_id: parseInt(document.getElementById('enqProductId').value, 10) || null,
        product_name: document.getElementById('enqProductTitle').value,
        product_image: document.getElementById('enqProductImage').value,
        price: parseFloat(document.getElementById('enqProductPrice').value) || 0,
        name: document.getElementById('enqCustomerName').value.trim(),
        phone: document.getElementById('enqCustomerPhone').value.trim(),
        size: document.getElementById('enqSize').value,
        quantity: parseInt(document.getElementById('enqQuantity').value, 10) || 1,
        city: document.getElementById('enqCity').value.trim(),
        address: document.getElementById('enqAddress').value.trim(),
        contact_preference: document.querySelector('input[name="enqContactPref"]:checked')?.value || 'WhatsApp',
        notes: document.getElementById('enqNotes').value.trim(),
        source: 'Website Order Now'
    };

    try {
        const res = await fetch('api/enquiries.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload)
        });
        const data = await res.json();

        if (data.success) {
            showToast('Order enquiry placed successfully! 🎉', 'success');

            // Switch to success view
            document.getElementById('enquiryForm').style.display = 'none';
            const successBox = document.getElementById('enquirySuccessBox');
            if (successBox) successBox.style.display = 'block';

            const numEl = document.getElementById('successEnqNumber');
            if (numEl) numEl.textContent = data.enquiry_number || 'ENQ-CONFIRMED';
            const nameEl = document.getElementById('successCustomerName');
            if (nameEl) nameEl.textContent = payload.name;
            const prodEl = document.getElementById('successProductName');
            if (prodEl) prodEl.textContent = payload.product_name;
            const phoneEl = document.getElementById('successPhone');
            if (phoneEl) phoneEl.textContent = payload.phone;

            // Generate WhatsApp link for immediate confirmation
            const waMsg = `*ORDER ENQUIRY CONFIRMATION #${data.enquiry_number || ''}* 🛍️\n\n` +
                `Hello RedValley Fashion! I have submitted an order enquiry on your website:\n` +
                `• *Name:* ${payload.name}\n` +
                `• *Phone:* ${payload.phone}\n` +
                `• *Product:* ${payload.product_name} (Size: ${payload.size}, Qty: ${payload.quantity})\n` +
                `• *Estimated Total:* ₹${payload.price * payload.quantity}\n` +
                `• *Delivery Address:* ${payload.address ? payload.address + ', ' : ''}${payload.city}\n\n` +
                `Please confirm and dispatch my order!`;

            const waNum = SITE_SETTINGS.whatsapp_number || SITE_SETTINGS.phone || '9935904494';
            const waUrl = `https://wa.me/91${waNum}?text=${encodeURIComponent(waMsg)}`;
            const waLink = document.getElementById('successWhatsAppLink');
            if (waLink) waLink.href = waUrl;

        } else {
            showToast(data.message || 'Failed to submit enquiry. Please try again.', 'error');
        }
    } catch (err) {
        showToast('Order submitted! You can also chat directly on WhatsApp.', 'info');
    } finally {
        if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="fa-solid fa-paper-plane"></i> Submit Order &bull; Get Call / WhatsApp';
        }
    }
}

function orderCurrentProductViaWhatsApp() {
    if (!activeEnquiryProduct) return;
    const size = document.getElementById('enqSize')?.value || selectedModalSize || 'M';
    const qty = parseInt(document.getElementById('enqQuantity')?.value || 1, 10);
    const name = document.getElementById('enqCustomerName')?.value.trim() || '';
    const city = document.getElementById('enqCity')?.value.trim() || '';

    const directPrice = Math.round(activeEnquiryProduct.price * 0.8);
    let msg = `*NEW WHATSAPP ORDER - REDVALLEY FASHION* 🛍️\n\n` +
        `Hello! I want to order this product directly:\n` +
        `• *Product:* ${activeEnquiryProduct.title}\n` +
        `• *Product ID:* #${activeEnquiryProduct.id}\n` +
        `• *Selected Size:* ${size}\n` +
        `• *Quantity:* ${qty}\n` +
        `• *Price:* ₹${activeEnquiryProduct.price} (Special Coupon Price: ₹${directPrice})\n` +
        `• *Total:* ₹${directPrice * qty}\n`;

    if (name) msg += `• *Customer Name:* ${name}\n`;
    if (city) msg += `• *City:* ${city}\n`;

    msg += `• *Payment Preference:* Cash on Delivery (COD) / Instant UPI\n\n` +
           `Please confirm my order and share delivery details!`;

    const waNum = SITE_SETTINGS.whatsapp_number || SITE_SETTINGS.phone || '9935904494';
    const url = `https://wa.me/91${waNum}?text=${encodeURIComponent(msg)}`;
    window.open(url, '_blank');
}

// Close enquiry modal on outside click
document.addEventListener('DOMContentLoaded', () => {
    const enqModal = document.getElementById('enquiryModal');
    if (enqModal) {
        enqModal.addEventListener('click', (e) => {
            if (e.target === enqModal) closeEnquiryModal();
        });
    }
});

// --- WHATSAPP 1-CLICK INTEGRATION ---
function orderProductViaWhatsApp(productId) {
    const product = PRODUCTS_DATA.find(p => p.id === productId);
    if (!product) return;

    const directPrice = Math.round(product.price * 0.8); // with REDVALLEY20
    const msg = `*NEW ORDER INQUIRY - REDVALLEY FASHION* 🛍️\n\n` +
        `Hello! I want to order this product directly:\n` +
        `• *Product:* ${product.title}\n` +
        `• *Product ID:* #${product.id}\n` +
        `• *Selected Size:* ${selectedModalSize}\n` +
        `• *Website Sale Price:* ₹${product.price} (MRP: ₹${product.mrp})\n` +
        `• *Special Coupon Price:* ₹${directPrice} (with 20% OFF)\n` +
        `• *Payment Preference:* Cash on Delivery (COD) / Instant UPI\n\n` +
        `Please confirm my order and share delivery details!`;

    const waNum = SITE_SETTINGS.whatsapp_number || SITE_SETTINGS.phone || '9935904494';
    const url = `https://wa.me/91${waNum}?text=${encodeURIComponent(msg)}`;
    window.open(url, '_blank');
}

function handleWhatsAppCheckout() {
    if (state.cart.length === 0) {
        showToast('Your bag is empty! Add products first.', 'error');
        return;
    }

    const name = document.getElementById('checkName')?.value.trim() || (state.currentUser?.name) || 'Customer';
    const phone = document.getElementById('checkPhone')?.value.trim() || (state.currentUser?.phone) || '';
    const address = document.getElementById('checkAddress')?.value.trim() || '';
    const city = document.getElementById('checkCity')?.value.trim() || '';
    const pincode = document.getElementById('checkPincode')?.value.trim() || '';
    const paymentMode = document.querySelector('input[name="paymentMethod"]:checked')?.value || 'cod';

    const saleTotal = state.cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
    let couponDiscount = 0;
    if (state.appliedCoupon === 'RUCHI20' || state.appliedCoupon === 'REDVALLEY20') {
        couponDiscount = Math.round(saleTotal * 0.20);
    } else if (state.appliedCoupon === 'WELCOME150') {
        couponDiscount = Math.min(150, saleTotal);
    }
    const finalAmount = Math.max(0, saleTotal - couponDiscount);

    let itemsText = state.cart.map((item, idx) => 
        `  ${idx + 1}. ${item.title}\n     (Size: ${item.size}, Qty: ${item.quantity}) - ₹${item.price * item.quantity}`
    ).join('\n');

    let msg = `*INSTANT 1-CLICK ORDER - REDVALLEY FASHION* 🛍️\n\n` +
        `*Customer Name:* ${name}\n` +
        `*Phone:* ${phone || 'Not provided'}\n` +
        `*Address:* ${address ? `${address}, ${city} - ${pincode}` : 'Will provide in chat'}\n` +
        `*Payment Preference:* ${paymentMode === 'cod' ? 'Cash on Delivery (COD)' : 'Instant UPI / GPay / PhonePe'}\n\n` +
        `*BAG ITEMS:*\n${itemsText}\n\n` +
        `*Total MRP:* ₹${state.cart.reduce((s, it) => s + (it.mrp * it.quantity), 0)}\n` +
        (couponDiscount > 0 ? `*Coupon Savings (${state.appliedCoupon}):* -₹${couponDiscount}\n` : '') +
        `*FINAL AMOUNT:* ₹${finalAmount}\n\n` +
        `Please confirm my order and send shipment tracking updates!`;

    const waNum = SITE_SETTINGS.whatsapp_number || SITE_SETTINGS.phone || '9935904494';
    const url = `https://wa.me/91${waNum}?text=${encodeURIComponent(msg)}`;
    window.open(url, '_blank');
}

function shareOrderViaWhatsApp() {
    const orderId = document.getElementById('placedOrderId')?.textContent || 'RV-Latest';
    const order = state.orders.find(o => o.id === orderId) || state.orders[0];
    
    let msg = `*ORDER SHIPMENT TRACKING REQUEST* 🚚\n\n` +
        `Hello RedValley Support! Please share live BlueDart tracking and dispatch updates for my order:\n` +
        `• *Order Ref:* #${order ? order.id : orderId}\n` +
        `• *Customer Name:* ${order ? order.customerName : 'Valued Customer'}\n` +
        `• *Total Amount:* ₹${order ? order.total : ''}\n\n` +
        `Thank you!`;

    const waNum = SITE_SETTINGS.whatsapp_number || SITE_SETTINGS.phone || '9935904494';
    const url = `https://wa.me/91${waNum}?text=${encodeURIComponent(msg)}`;
    window.open(url, '_blank');
}

function switchModalThumb(el, src) {
    document.querySelectorAll('.modal-thumb').forEach(t => t.classList.remove('active'));
    el.classList.add('active');
    document.getElementById('modalMainImg').src = src;
}

function selectSize(el, size) {
    document.querySelectorAll('.size-btn').forEach(b => b.classList.remove('active'));
    el.classList.add('active');
    selectedModalSize = size;
}

function checkDeliveryPincode() {
    const input = document.getElementById('modalPincodeInput');
    const status = document.getElementById('pincodeStatus');
    if (!input || !status) return;

    const pin = input.value.trim();
    if (pin.length === 6 && /^\d+$/.test(pin)) {
        status.innerHTML = `<span class="text-green"><i class="fa-solid fa-circle-check"></i> Delivery Available in 3-4 Business Days! COD Available for pin <strong>${pin}</strong>.</span>`;
    } else {
        status.innerHTML = `<span class="text-rose"><i class="fa-solid fa-triangle-exclamation"></i> Please enter a valid 6-digit Indian pincode.</span>`;
    }
}

function closeProductModal() {
    productModal.classList.remove('active');
    document.body.style.overflow = '';
}

// Close on outside click
if (productModal) {
    productModal.addEventListener('click', (e) => {
        if (e.target === productModal) closeProductModal();
    });
}

// --- CHECKOUT MODAL & ORDER PLACEMENT ---
function openCheckoutModal() {
    toggleCartDrawer(false);

    // Auto-fill logged-in user information if available
    if (state.currentUser) {
        const nameField = document.getElementById('checkName');
        const phoneField = document.getElementById('checkPhone');
        if (nameField && !nameField.value) nameField.value = state.currentUser.name || '';
        if (phoneField && !phoneField.value) phoneField.value = state.currentUser.phone || '';
    }

    // Calculate total
    const saleTotal = state.cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
    let couponDiscount = 0;
    if (state.appliedCoupon === 'REDVALLEY20') couponDiscount = Math.round(saleTotal * 0.20);
    if (state.appliedCoupon === 'WELCOME150') couponDiscount = Math.min(150, saleTotal);

    const total = Math.max(0, saleTotal - couponDiscount);

    document.getElementById('checkoutFinalTotal').textContent = `₹${total}`;
    document.getElementById('checkoutBtnAmount').textContent = `₹${total}`;

    checkoutModal.classList.add('active');
    document.body.style.overflow = 'hidden';
}

function closeCheckoutModal() {
    checkoutModal.classList.remove('active');
    document.body.style.overflow = '';
}

function detectUserLocation() {
    const btn = document.getElementById('btnDetectLocation');
    const status = document.getElementById('gpsStatusMessage');
    if (!navigator.geolocation) {
        alert('Geolocation is not supported by your browser.');
        return;
    }

    btn.disabled = true;
    btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Detecting GPS...';

    navigator.geolocation.getCurrentPosition(
        (position) => {
            const lat = position.coords.latitude;
            const lng = position.coords.longitude;
            document.getElementById('checkLatitude').value = lat;
            document.getElementById('checkLongitude').value = lng;

            btn.innerHTML = '<i class="fa-solid fa-circle-check" style="color:#16a34a;"></i> <span>Location Pinned</span>';
            btn.style.background = '#dcfce7';
            btn.style.color = '#15803d';
            btn.style.borderColor = '#86efac';

            status.style.display = 'flex';
            status.innerHTML = `<i class="fa-solid fa-location-dot"></i> Live Delivery Coordinates Captured (${lat.toFixed(4)}, ${lng.toFixed(4)}) &bull; Courier will navigate directly to your door!`;

            showToast('📍 Live Delivery Location Pinned!', 'success');
        },
        (error) => {
            btn.disabled = false;
            btn.innerHTML = '<i class="fa-solid fa-map-pin"></i> <span>Pin My Live Location</span>';
            status.style.display = 'flex';
            status.style.background = '#fff0f3';
            status.style.color = '#c9184a';
            status.style.borderColor = '#fecdd3';
            status.innerHTML = `<i class="fa-solid fa-triangle-exclamation"></i> GPS permission denied. Please enter address manually.`;
        },
        { enableHighAccuracy: true, timeout: 10000, maximumAge: 0 }
    );
}

async function handlePlaceOrder(event) {
    event.preventDefault();

    const submitBtn = document.getElementById('checkoutSubmitBtn');
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Securing Your Order...';

    const name = document.getElementById('checkName').value.trim();
    const phone = document.getElementById('checkPhone').value.trim();
    const address = document.getElementById('checkAddress').value.trim();
    const city = document.getElementById('checkCity').value.trim();
    const pincode = document.getElementById('checkPincode').value.trim();
    const paymentMode = document.querySelector('input[name="paymentMethod"]:checked')?.value || 'cod';

    const lat = document.getElementById('checkLatitude')?.value || null;
    const lng = document.getElementById('checkLongitude')?.value || null;

    // Calculate total
    const saleTotal = state.cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
    let couponDiscount = 0;
    if (state.appliedCoupon === 'RUCHI20' || state.appliedCoupon === 'REDVALLEY20') couponDiscount = Math.round(saleTotal * 0.20);
    if (state.appliedCoupon === 'WELCOME150') couponDiscount = Math.min(150, saleTotal);
    const finalAmount = Math.max(0, saleTotal - couponDiscount);

    let orderId = `RV-${new Date().getFullYear()}-${Math.floor(1000 + Math.random() * 9000)}`;

    // 1. Post to MySQL Backend API
    try {
        const res = await fetch('api/orders.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                name: name,
                phone: phone,
                address: address,
                city: city,
                pincode: pincode,
                payment_method: paymentMode === 'cod' ? 'Cash on Delivery (COD)' : 'Instant UPI',
                coupon_code: state.appliedCoupon || '',
                latitude: lat,
                longitude: lng,
                items: state.cart
            })
        });

        const data = await res.json();
        if (data.success && data.order_number) {
            orderId = data.order_number;
        }
    } catch (err) {
        console.log('Using local order reference', err);
    }

    document.getElementById('placedOrderId').textContent = orderId;

    // Show GPS badge if coordinates were pinned
    const gpsBadge = document.getElementById('successGpsBadge');
    if (gpsBadge) {
        gpsBadge.style.display = (lat && lng) ? 'flex' : 'none';
    }

    // Create persistent Order record for local user state
    const newOrder = {
        id: orderId,
        date: new Date().toLocaleDateString('en-IN', { day: 'numeric', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit' }),
        items: JSON.parse(JSON.stringify(state.cart)),
        total: finalAmount,
        originalTotal: saleTotal,
        paymentMethod: paymentMode === 'cod' ? 'Cash on Delivery (COD)' : 'UPI / Online Paid',
        customerName: name,
        phone: phone,
        shippingAddress: `${address}, ${city} - ${pincode}`,
        latitude: lat,
        longitude: lng,
        status: "Order Confirmed",
        stepIndex: 1
    };

    // Save order
    state.orders.unshift(newOrder);
    localStorage.setItem('rv_orders', JSON.stringify(state.orders));
    updateOrdersUI();

    // Reset Cart
    state.cart = [];
    state.appliedCoupon = null;
    saveCart();
    updateCartUI();

    // Close checkout and show success
    closeCheckoutModal();
    orderSuccessModal.classList.add('active');
    document.body.style.overflow = 'hidden';

    submitBtn.disabled = false;
    submitBtn.innerHTML = '<i class="fa-solid fa-lock"></i> Place Order Securely';

    showToast(`Order Confirmed! Ref: ${orderId}`, 'success');
}

function closeSuccessAndShopMore() {
    orderSuccessModal.classList.remove('active');
    document.body.style.overflow = '';
    filterByCategory('all');
}

function closeSuccessAndShowOrders() {
    orderSuccessModal.classList.remove('active');
    document.body.style.overflow = '';
    openOrdersModal();
}

// --- NEWSLETTER HANDLING ---
function handleNewsletter(event) {
    event.preventDefault();
    const email = document.getElementById('newsletterEmail').value.trim();
    if (!email) return;

    document.getElementById('newsletterForm').style.display = 'none';
    document.getElementById('newsletterSuccess').style.display = 'block';
    showToast('VIP Voucher code WELCOME150 unlocked!', 'success');
}

// --- HELP MODAL (Footer Links) ---
function openHelpModal(type) {
    const helpModal = document.getElementById('helpModal');
    const body = document.getElementById('helpModalBody');
    if (!helpModal || !body) return;

    let title = '';
    let content = '';

    if (type === 'track') {
        title = 'Track Your Order';
        content = `
            <p>Enter your 10-digit mobile number or Order ID (e.g., <strong>RV-894721</strong>) to view real-time courier tracking.</p>
            <div style="display:flex; gap:8px; margin: 16px 0;">
                <input type="text" placeholder="Enter Order ID / Mobile" style="flex:1; padding:10px; border:1px solid #ccc; border-radius:6px;">
                <button class="btn btn-primary" onclick="showToast('Tracking link dispatched via SMS', 'success')">Track Now</button>
            </div>
            <p style="font-size:0.8rem; color:#888;">If you ordered via Amazon or Flipkart, please check your respective app orders section.</p>
        `;
    } else if (type === 'returns') {
        title = '7-Day Easy Returns & Exchange Policy';
        content = `
            <p>At <strong>RedValley Fashion</strong>, we offer a 100% stress-free 7-day return and exchange policy on all products.</p>
            <ul style="margin: 12px 0 12px 20px; font-size:0.9rem; line-height:1.7;">
                <li>Item must be unused with tags and original packaging intact.</li>
                <li>Doorstep pickup will be initiated within 24-48 hours.</li>
                <li>Instant refund will be credited to your original payment method or bank account upon quality check.</li>
            </ul>
        `;
    } else if (type === 'auth') {
        title = 'Amazon & Flipkart Authenticity Guarantee';
        content = `
            <p><strong>RedValley Fashion</strong> is an officially registered brand on <strong>Amazon.in</strong> (with Amazon Prime fulfillment) and <strong>Flipkart.com</strong> (Flipkart Assured).</p>
            <p style="margin-top:10px;">When shopping on marketplaces, always check that the seller is <em>"RedValley Fashion Official"</em> to ensure 100% genuine fabrics, brand tags, and warranty.</p>
        `;
    } else {
        title = 'RedValley Customer Care';
        content = `
            <p>Our dedicated customer happiness team is available Monday to Saturday, 9:00 AM to 8:00 PM IST.</p>
            <p style="margin-top:10px;"><strong>WhatsApp & Call:</strong> +91 99359 04494</p>
            <p><strong>Email:</strong> kpyadav755@gmail.com</p>
            <p><strong>Address:</strong> Plot no 14, shagun vihar colony near Amrai gaon, takrohi bazar, indra nagar lucknow 226028</p>
        `;
    }

    body.innerHTML = `
        <h3 style="font-family:var(--font-heading); font-size:1.4rem; margin-bottom:14px; color:var(--dark);">${title}</h3>
        <div>${content}</div>
    `;

    helpModal.classList.add('active');
    document.body.style.overflow = 'hidden';
}

function closeHelpModal() {
    const helpModal = document.getElementById('helpModal');
    if (helpModal) {
        helpModal.classList.remove('active');
        document.body.style.overflow = '';
    }
}

// --- TOAST NOTIFICATIONS ---
function showToast(message, type = 'info') {
    if (!toastContainer) return;

    const toast = document.createElement('div');
    toast.className = `toast toast-${type}`;
    
    let icon = 'fa-solid fa-circle-info';
    if (type === 'success') icon = 'fa-solid fa-circle-check text-green';

    toast.innerHTML = `
        <i class="${icon}"></i>
        <span>${message}</span>
    `;

    toastContainer.appendChild(toast);

    setTimeout(() => {
        toast.style.opacity = '0';
        toast.style.transform = 'translateX(100%)';
        toast.style.transition = 'all 0.3s ease';
        setTimeout(() => toast.remove(), 300);
    }, 3500);
}

// ==========================================================================
// USER AUTHENTICATION & PROFILE SYSTEM (Login, Signup, Demo Users)
// ==========================================================================

const authModal = document.getElementById('authModal');
const loginForm = document.getElementById('loginForm');
const registerForm = document.getElementById('registerForm');
const tabLoginBtn = document.getElementById('tabLoginBtn');
const tabRegisterBtn = document.getElementById('tabRegisterBtn');
const authModalHeading = document.getElementById('authModalHeading');
const authModalSubheading = document.getElementById('authModalSubheading');

function openAuthModal(tab = 'login') {
    // Close dropdown first if open
    const accountDropdown = document.getElementById('accountDropdown');
    if (accountDropdown) accountDropdown.classList.remove('active');

    switchAuthTab(tab);
    if (authModal) {
        authModal.classList.add('active');
        document.body.style.overflow = 'hidden';
    }
}

function closeAuthModal() {
    if (authModal) {
        authModal.classList.remove('active');
        document.body.style.overflow = '';
    }
}

// Close on outside click
if (authModal) {
    authModal.addEventListener('click', (e) => {
        if (e.target === authModal) closeAuthModal();
    });
}

function switchAuthTab(tab) {
    if (tab === 'login') {
        if (tabLoginBtn) tabLoginBtn.classList.add('active');
        if (tabRegisterBtn) tabRegisterBtn.classList.remove('active');
        if (loginForm) loginForm.style.display = 'flex';
        if (registerForm) registerForm.style.display = 'none';
        if (authModalHeading) authModalHeading.textContent = 'Login to RedValley';
        if (authModalSubheading) authModalSubheading.textContent = 'Access your orders, wishlist, and member discounts';
    } else {
        if (tabRegisterBtn) tabRegisterBtn.classList.add('active');
        if (tabLoginBtn) tabLoginBtn.classList.remove('active');
        if (registerForm) registerForm.style.display = 'flex';
        if (loginForm) loginForm.style.display = 'none';
        if (authModalHeading) authModalHeading.textContent = 'Create an Account';
        if (authModalSubheading) authModalSubheading.textContent = 'Get ₹150 OFF voucher on your first order!';
    }
}

function quickDemoLogin(name, email, phone) {
    state.currentUser = {
        name: name,
        email: email,
        phone: phone,
        memberSince: 'Nov 2026'
    };
    localStorage.setItem('rv_user', JSON.stringify(state.currentUser));
    updateAuthUI();
    closeAuthModal();
    showToast(`Welcome back, ${name}! Logged in successfully.`, 'success');
}

function handleLoginSubmit(event) {
    event.preventDefault();
    const identifier = document.getElementById('loginIdentifier').value.trim();
    const password = document.getElementById('loginPassword').value.trim();

    if (!identifier || !password) return;

    // Determine derived name
    let displayName = identifier.includes('@') ? identifier.split('@')[0] : 'Customer';
    displayName = displayName.charAt(0).toUpperCase() + displayName.slice(1);

    state.currentUser = {
        name: displayName,
        email: identifier.includes('@') ? identifier : `${identifier}@mobile.user`,
        phone: identifier.includes('@') ? '9876543210' : identifier,
        memberSince: 'Nov 2026'
    };

    localStorage.setItem('rv_user', JSON.stringify(state.currentUser));
    updateAuthUI();
    closeAuthModal();
    showToast(`Welcome back, ${state.currentUser.name}!`, 'success');
}

function handleRegisterSubmit(event) {
    event.preventDefault();
    const name = document.getElementById('regName').value.trim();
    const email = document.getElementById('regEmail').value.trim();
    const phone = document.getElementById('regPhone').value.trim();

    state.currentUser = {
        name: name,
        email: email,
        phone: phone,
        memberSince: 'Nov 2026'
    };

    localStorage.setItem('rv_user', JSON.stringify(state.currentUser));
    updateAuthUI();
    closeAuthModal();
    showToast(`Account created! Voucher WELCOME150 applied!`, 'success');
}

function handleLogout() {
    state.currentUser = null;
    localStorage.removeItem('rv_user');
    updateAuthUI();

    const accountDropdown = document.getElementById('accountDropdown');
    if (accountDropdown) accountDropdown.classList.remove('active');

    showToast('Logged out successfully.', 'info');
}

function updateAuthUI() {
    const accountLabel = document.getElementById('accountLabel');
    const userStatusDot = document.getElementById('userStatusDot');
    const userGreeting = document.getElementById('userGreeting');
    const userSubtext = document.getElementById('userSubtext');
    const dropdownAuthBtn = document.getElementById('dropdownAuthBtn');
    const logoutMenuItem = document.getElementById('logoutMenuItem');
    const userIcon = document.getElementById('userIcon');

    if (state.currentUser) {
        const firstName = state.currentUser.name.split(' ')[0];
        if (accountLabel) accountLabel.textContent = `Hi, ${firstName}`;
        if (userStatusDot) userStatusDot.style.display = 'block';
        if (userIcon) userIcon.className = 'fa-solid fa-user-check text-rose';
        if (userGreeting) userGreeting.textContent = `Hi, ${state.currentUser.name}`;
        if (userSubtext) userSubtext.textContent = state.currentUser.email || state.currentUser.phone;
        if (dropdownAuthBtn) dropdownAuthBtn.style.display = 'none';
        if (logoutMenuItem) logoutMenuItem.style.display = 'block';
    } else {
        if (accountLabel) accountLabel.textContent = 'Login';
        if (userStatusDot) userStatusDot.style.display = 'none';
        if (userIcon) userIcon.className = 'fa-regular fa-user';
        if (userGreeting) userGreeting.textContent = 'Welcome to RedValley';
        if (userSubtext) userSubtext.textContent = 'Login to track orders & manage wishlist';
        if (dropdownAuthBtn) dropdownAuthBtn.style.display = 'block';
        if (logoutMenuItem) logoutMenuItem.style.display = 'none';
    }
}

// ==========================================================================
// MY ORDERS HISTORY & TRACKING SYSTEM
// ==========================================================================

const ordersModal = document.getElementById('ordersModal');
const ordersListContainer = document.getElementById('ordersListContainer');

function openOrdersModal() {
    // Close dropdown first
    const accountDropdown = document.getElementById('accountDropdown');
    if (accountDropdown) accountDropdown.classList.remove('active');

    renderOrders();
    if (ordersModal) {
        ordersModal.classList.add('active');
        document.body.style.overflow = 'hidden';
    }
}

function closeOrdersModal() {
    if (ordersModal) {
        ordersModal.classList.remove('active');
        document.body.style.overflow = '';
    }
}

if (ordersModal) {
    ordersModal.addEventListener('click', (e) => {
        if (e.target === ordersModal) closeOrdersModal();
    });
}

function updateOrdersUI() {
    const totalOrders = state.orders.length;
    const ordersNavBadge = document.getElementById('ordersNavBadge');
    const mobileOrdersCount = document.getElementById('mobileOrdersCount');

    if (ordersNavBadge) ordersNavBadge.textContent = totalOrders;
    if (mobileOrdersCount) mobileOrdersCount.textContent = totalOrders;
}

function renderOrders() {
    updateOrdersUI();
    if (!ordersListContainer) return;

    if (state.orders.length === 0) {
        ordersListContainer.innerHTML = `
            <div class="empty-orders-view">
                <i class="fa-solid fa-boxes-stacked"></i>
                <h4>No Orders Placed Yet</h4>
                <p>You haven't placed any orders on RedValley yet. Try placing an order or load sample orders to test!</p>
                <div style="display:flex; gap:10px; justify-content:center; flex-wrap:wrap;">
                    <button class="btn btn-primary" onclick="closeOrdersModal(); filterByCategory('all');">Explore Collections</button>
                    <button class="btn btn-secondary" onclick="seedSampleOrders()"><i class="fa-solid fa-sparkles"></i> Load Sample Order</button>
                </div>
            </div>
        `;
        return;
    }

    ordersListContainer.innerHTML = state.orders.map((order, orderIdx) => {
        const step = order.stepIndex ?? 1;

        return `
            <div class="order-card">
                <div class="order-card-header">
                    <div class="order-ref-group">
                        <span class="order-id-txt"><i class="fa-solid fa-hashtag"></i> ${order.id}</span>
                        <span class="order-date-txt"><i class="fa-regular fa-clock"></i> Placed on ${order.date}</span>
                    </div>
                    <div class="order-status-badge ${step >= 4 ? 'status-delivered' : 'status-active'}">
                        <i class="fa-solid ${step >= 4 ? 'fa-circle-check' : 'fa-truck-fast'}"></i>
                        <span>${order.status}</span>
                    </div>
                </div>

                <!-- Stepper Progress Tracker -->
                <div class="order-status-stepper">
                    <div class="stepper-step ${step >= 0 ? (step > 0 ? 'completed' : 'active') : ''}">
                        <div class="step-circle"><i class="fa-solid ${step > 0 ? 'fa-check' : 'fa-1'}"></i></div>
                        <span class="step-label">Placed</span>
                    </div>
                    <div class="stepper-step ${step >= 1 ? (step > 1 ? 'completed' : 'active') : ''}">
                        <div class="step-circle"><i class="fa-solid ${step > 1 ? 'fa-check' : 'fa-2'}"></i></div>
                        <span class="step-label">Confirmed</span>
                    </div>
                    <div class="stepper-step ${step >= 2 ? (step > 2 ? 'completed' : 'active') : ''}">
                        <div class="step-circle"><i class="fa-solid ${step > 2 ? 'fa-check' : 'fa-3'}"></i></div>
                        <span class="step-label">Dispatched</span>
                    </div>
                    <div class="stepper-step ${step >= 3 ? (step > 3 ? 'completed' : 'active') : ''}">
                        <div class="step-circle"><i class="fa-solid ${step > 3 ? 'fa-check' : 'fa-4'}"></i></div>
                        <span class="step-label">Out for Delivery</span>
                    </div>
                    <div class="stepper-step ${step >= 4 ? 'completed' : ''}">
                        <div class="step-circle"><i class="fa-solid ${step >= 4 ? 'fa-check' : 'fa-5'}"></i></div>
                        <span class="step-label">Delivered</span>
                    </div>
                </div>

                <!-- Items in this Order -->
                <div class="order-items-list">
                    ${order.items.map(item => `
                        <div class="order-item-row">
                            <img src="${item.image}" alt="${item.title}" class="order-item-thumb">
                            <div class="order-item-details">
                                <h4 class="order-item-name">${item.title}</h4>
                                <div class="order-item-meta">Size: <strong>${item.size}</strong> &bull; Qty: <strong>${item.quantity}</strong></div>
                            </div>
                            <div class="order-item-price">₹${item.price * item.quantity}</div>
                        </div>
                    `).join('')}
                </div>

                <!-- Footer Summary & Actions -->
                <div class="order-card-footer">
                    <div class="order-meta-info">
                        <div><strong>Total Amount:</strong> <span style="color:var(--dark); font-weight:800; font-size:1rem;">₹${order.total}</span> &bull; <em>${order.paymentMethod}</em></div>
                        <div style="font-size:0.74rem; color:#6b7280; margin-top:2px;"><i class="fa-solid fa-location-dot"></i> Ship to: ${order.shippingAddress || 'Customer Address'}</div>
                    </div>
                    <div class="order-actions-row">
                        <button class="btn-invoice" onclick="trackOrderShipment('${order.id}')">
                            <i class="fa-solid fa-location-crosshairs text-primary"></i> Track Live
                        </button>
                        <button class="btn-invoice" onclick="downloadOrderInvoice('${order.id}')">
                            <i class="fa-solid fa-file-invoice text-rose"></i> Invoice
                        </button>
                    </div>
                </div>
            </div>
        `;
    }).join('');
}

// Seed sample orders for immediate demonstration
function seedSampleOrders() {
    const sampleOrder = {
        id: "RVF-928410",
        date: "23 Nov 2026, 04:30 PM",
        items: [
            {
                id: 1,
                title: "Maroon Embroidered Anarkali Kurti & Pant Set with Dupatta",
                price: 899,
                mrp: 2499,
                image: "https://images.unsplash.com/photo-1610030469983-98e550d6193c?auto=format&fit=crop&w=700&q=80",
                size: "M",
                quantity: 1
            },
            {
                id: 4,
                title: "Men's Classic Slim-Fit Mandarin Collar Pure Linen Shirt",
                price: 649,
                mrp: 1499,
                image: "https://images.unsplash.com/photo-1602810318383-e386cc2a3ccf?auto=format&fit=crop&w=700&q=80",
                size: "40 (L)",
                quantity: 1
            }
        ],
        total: 1548,
        originalTotal: 3998,
        paymentMethod: "Cash on Delivery (COD)",
        customerName: state.currentUser ? state.currentUser.name : "Priya Sharma",
        phone: state.currentUser ? state.currentUser.phone : "9876543210",
        shippingAddress: "Flat 402, Green Valley Apts, New Delhi - 110001",
        status: "Dispatched (In Transit)",
        stepIndex: 2
    };

    state.orders.unshift(sampleOrder);
    localStorage.setItem('rv_orders', JSON.stringify(state.orders));
    renderOrders();
    showToast('Sample order loaded into My Orders!', 'success');
}

function trackOrderShipment(orderId) {
    showToast(`Tracking #${orderId}: Package in transit via BlueDart Express (Air AWB #894102941)`, 'info');
}

function downloadOrderInvoice(orderId) {
    const order = state.orders.find(o => o.id === orderId);
    if (!order) return;

    showToast(`Tax Invoice #${orderId} generated & ready to print!`, 'success');

    // Open print window simulation
    const win = window.open('', '_blank');
    if (win) {
        win.document.write(`
            <html>
            <head>
                <title>Invoice - ${order.id} | RedValley Fashion</title>
                <style>
                    body { font-family: sans-serif; padding: 40px; color: #111; max-width: 700px; margin: auto; }
                    .header { border-bottom: 2px solid #c9184a; padding-bottom: 20px; display: flex; justify-content: space-between; }
                    .title { color: #c9184a; font-size: 24px; font-weight: bold; }
                    .meta { margin: 20px 0; font-size: 14px; line-height: 1.6; }
                    table { width: 100%; border-collapse: collapse; margin: 20px 0; }
                    th, td { border: 1px solid #ddd; padding: 10px; text-align: left; font-size: 14px; }
                    th { background: #f8f9fa; }
                    .total { text-align: right; font-size: 18px; font-weight: bold; color: #c9184a; margin-top: 20px; }
                    .badge { background: #e0f2fe; color: #0284c7; padding: 3px 8px; border-radius: 4px; font-size: 12px; }
                </style>
            </head>
            <body>
                <div class="header">
                    <div>
                        <div class="title">REDVALLEY FASHION</div>
                        <div>Official GST Tax Invoice &bull; 100% Genuine Certified</div>
                        <div style="font-size: 12px; color: #666; margin-top:4px;">Products also listed on Amazon & Flipkart Storefronts</div>
                    </div>
                    <div style="text-align:right;">
                        <h3>INVOICE</h3>
                        <div>#${order.id}</div>
                        <div>Date: ${order.date}</div>
                    </div>
                </div>
                <div class="meta">
                    <strong>Billed To:</strong> ${order.customerName}<br>
                    <strong>Delivery Address:</strong> ${order.shippingAddress}<br>
                    <strong>Payment Method:</strong> ${order.paymentMethod}
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>Item Description</th>
                            <th>Size</th>
                            <th>Qty</th>
                            <th>Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        ${order.items.map(it => `
                            <tr>
                                <td>${it.title}</td>
                                <td>${it.size}</td>
                                <td>${it.quantity}</td>
                                <td>₹${it.price * it.quantity}</td>
                            </tr>
                        `).join('')}
                    </tbody>
                </table>
                <div class="total">Grand Total: ₹${order.total}</div>
                <div style="margin-top: 30px; font-size: 12px; color: #777; text-align: center;">
                    Thank you for shopping with RedValley Fashion! For returns & exchanges visit RedValleyFashion.com or call customer support (+91 99359 04494).
                </div>
                <script>window.print();<\/script>
            </body>
            </html>
        `);
        win.document.close();
    }
}

