const slides = document.querySelectorAll(".slide");
const dots = document.querySelectorAll(".dot");
const prevBtn = document.querySelector(".hero-arrow-left");
const nextBtn = document.querySelector(".hero-arrow-right");
const langButtons = document.querySelectorAll(".lang-switch");
let index = 0;
let timer = null;

const i18n = {
    en: {
        title_home: "Election Commission Portal",
        title_about: "About - Election Commission Portal",
        title_news: "News - Election Commission Portal",
        title_contact: "Contact - Election Commission Portal",
        faq: "FAQ",
        lang_ne: "Nepali",
        lang_en: "English",
        org_name: "Election Commission Nepal",
        org_location: "Kantipath, Kathmandu",
        nav_home: "Home",
        nav_about: "About",
        nav_news: "News",
        nav_contact: "Contact",
        latest_updates: "Latest updates",
        ticker: "Election Date Announced | Voter List Updated | Candidate Registration Open",
        hero_1: "Free and Fair Elections",
        hero_2: "Please cast your vote",
        hero_3: "Transparent Democratic Process",
        latest_news: "Latest News",
        sidebar_title: "Notice Board",
        notice_1: "Election Schedule Published",
        notice_2: "Nomination Form Notice",
        notice_3: "Press Release 2026",
        home_news_1_t: "Election Schedule Published",
        home_news_1_d: "The official election schedule has been published by the commission.",
        home_news_2_t: "Voter List Updated",
        home_news_2_d: "Updated voter list has been made available for public verification.",
        home_news_3_t: "Nomination Registration Open",
        home_news_3_d: "Candidate nomination registration has opened for the upcoming election cycle.",
        about_title: "About Election Commission Portal",
        about_p1: "This portal provides election updates, notices, and verified public information for citizens.",
        about_p2: "Our goal is to support a transparent and fair democratic process with timely communication.",
        all_news: "All News",
        news_1_d: "The election schedule has been published for all provinces and districts.",
        news_2_t: "Voter List Revision Window Open",
        news_2_d: "Citizens can now check and update voter details at designated local offices.",
        news_3_t: "Candidate Nomination Guidelines Released",
        news_3_d: "Guidelines and compliance requirements for candidate nomination are now available.",
        contact_title: "Contact",
        contact_email: "Email: info@election-portal.local",
        contact_phone: "Phone: +977-01-0000000",
        contact_office: "Office: Kathmandu, Nepal",
        footer: "Election Commission Portal"
    },
    ne: {
        title_home: "निर्वाचन आयोग पोर्टल",
        title_about: "हाम्रो बारेमा - निर्वाचन आयोग पोर्टल",
        title_news: "समाचार - निर्वाचन आयोग पोर्टल",
        title_contact: "सम्पर्क - निर्वाचन आयोग पोर्टल",
        faq: "प्रश्नोत्तर",
        lang_ne: "नेपाली",
        lang_en: "English",
        org_name: "निर्वाचन आयोग नेपाल",
        org_location: "कान्तिपथ, काठमाडौं",
        nav_home: "होम",
        nav_about: "हाम्रो बारेमा",
        nav_news: "समाचार",
        nav_contact: "सम्पर्क",
        latest_updates: "ताजा अपडेट",
        ticker: "निर्वाचन मिति घोषणा | मतदाता सूची अद्यावधिक | उम्मेदवारी दर्ता खुला",
        hero_1: "स्वतन्त्र र निष्पक्ष निर्वाचन",
        hero_2: "कृपया मतदान गर्नुहोस्",
        hero_3: "पारदर्शी लोकतान्त्रिक प्रक्रिया",
        latest_news: "नयाँ समाचार",
        sidebar_title: "सूचना पाटी",
        notice_1: "निर्वाचन तालिका प्रकाशित",
        notice_2: "मनोनयन फारम सूचना",
        notice_3: "प्रेस विज्ञप्ति २०२६",
        home_news_1_t: "निर्वाचन तालिका प्रकाशित",
        home_news_1_d: "आयोगले आधिकारिक निर्वाचन तालिका प्रकाशित गरेको छ।",
        home_news_2_t: "मतदाता सूची अद्यावधिक",
        home_news_2_d: "सार्वजनिक अवलोकनका लागि अद्यावधिक मतदाता सूची उपलब्ध गराइएको छ।",
        home_news_3_t: "उम्मेदवारी दर्ता खुला",
        home_news_3_d: "आगामी निर्वाचनका लागि उम्मेदवारी दर्ता प्रक्रिया सुरु भएको छ।",
        about_title: "निर्वाचन आयोग पोर्टल बारे",
        about_p1: "यस पोर्टलले नागरिकका लागि निर्वाचनसम्बन्धी अद्यावधिक, सूचना र प्रमाणित सार्वजनिक जानकारी उपलब्ध गराउँछ।",
        about_p2: "हाम्रो लक्ष्य समयमै सञ्चारमार्फत पारदर्शी र निष्पक्ष लोकतान्त्रिक प्रक्रिया समर्थन गर्नु हो।",
        all_news: "सबै समाचार",
        news_1_d: "सबै प्रदेश र जिल्लाका लागि निर्वाचन तालिका प्रकाशित गरिएको छ।",
        news_2_t: "मतदाता सूची सच्याउने अवधि खुला",
        news_2_d: "नागरिकहरूले स्थानीय कार्यालयमा मतदाता विवरण जाँच तथा अद्यावधिक गर्न सक्छन्।",
        news_3_t: "उम्मेदवार मनोनयन निर्देशिका जारी",
        news_3_d: "उम्मेदवार मनोनयनका लागि आवश्यक मापदण्ड र निर्देशिका सार्वजनिक गरिएको छ।",
        contact_title: "सम्पर्क",
        contact_email: "इमेल: info@election-portal.local",
        contact_phone: "फोन: +977-01-0000000",
        contact_office: "कार्यालय: काठमाडौं, नेपाल",
        footer: "निर्वाचन आयोग पोर्टल"
    }
};

function showSlide(nextIndex) {
    if (slides.length === 0) {
        return;
    }
    slides[index].classList.remove("active");
    if (dots[index]) dots[index].classList.remove("active");
    index = (nextIndex + slides.length) % slides.length;
    slides[index].classList.add("active");
    if (dots[index]) dots[index].classList.add("active");
}

function autoRun() {
    if (slides.length < 2) return;
    timer = setInterval(() => {
        showSlide(index + 1);
    }, 4500);
}

if (slides.length > 0) {
    if (prevBtn) prevBtn.addEventListener("click", () => showSlide(index - 1));
    if (nextBtn) nextBtn.addEventListener("click", () => showSlide(index + 1));
    autoRun();
}

function applyLanguage(lang) {
    const selected = i18n[lang] ? lang : "en";
    const dict = i18n[selected];
    document.documentElement.lang = selected;
    localStorage.setItem("site_lang", selected);

    document.querySelectorAll("[data-i18n]").forEach((el) => {
        const key = el.getAttribute("data-i18n");
        if (dict[key]) {
            el.textContent = dict[key];
        }
    });

    const titleEl = document.querySelector("title[data-i18n]");
    if (titleEl) {
        const key = titleEl.getAttribute("data-i18n");
        if (dict[key]) {
            titleEl.textContent = dict[key];
        }
    }

    langButtons.forEach((btn) => {
        btn.classList.toggle("active", btn.dataset.lang === selected);
    });
}

langButtons.forEach((btn) => {
    btn.addEventListener("click", (e) => {
        e.preventDefault();
        applyLanguage(btn.dataset.lang || "en");
    });
});

applyLanguage(localStorage.getItem("site_lang") || "en");
