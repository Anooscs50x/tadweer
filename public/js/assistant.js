const { items, cities } = window.TADWEER;
const log = document.getElementById('log');
const words = {
    1: ['باب', 'ابواب'], 2: ['شباك', 'شبابيك', 'نافذه'], 3: ['خشب', 'اخشاب', 'دعام', 'رفوف'],
    4: ['حديد', 'زوايا'], 5: ['بلوك', 'حجار', 'حجر'], 6: ['بلاط', 'سيراميك'],
    7: ['زينكو', 'سقف'], 8: ['مغسله', 'مجلي', 'حنفيه', 'صحيه'],
};
const clean = (t) => t.replace(/[أإآ]/g, 'ا').replace(/ة/g, 'ه').replace(/ى/g, 'ي').replace(/[ً-ْـ]/g, '');

function say(text, mine = false) {
    const p = document.createElement('p');
    p.className = mine ? 'msg mine' : 'msg';
    p.textContent = text;
    log.append(p);
    return p;
}

function answer(question) {
    const q = clean(question);
    const cats = Object.keys(words).filter((id) => words[id].some((w) => q.includes(w))).map(Number);
    // الأطول أولًا حتى لا تُفهم «شمال غزة» على أنها «غزة»
    const city = [...cities].sort((a, b) => b.length - a.length).find((c) => q.includes(clean(c)));
    const free = /تبرع|مجان|ببلاش/.test(q);
    const cheap = /رخيص|ارخص/.test(q);

    if (!cats.length && !city && !free) {
        say('ما قدرت أحدد المادة. اكتب نوعها، مثل: باب، شباك، خشب، زينكو.');
        return;
    }
    const fits = (i) => (!cats.length || cats.includes(i.category)) && (!free || i.donation);
    let found = items.filter((i) => fits(i) && (!city || i.city === city));
    let intro = 'هاي المواد المناسبة:';
    if (!found.length && city) {
        found = items.filter(fits);
        intro = `ما لقيت في ${city}، بس في مدن ثانية:`;
    }
    if (!found.length) {
        say('ما في مواد مطابقة حاليًا. بتقدر تنشر إعلان «مطلوب».');
        return;
    }
    if (cheap) found.sort((a, b) => a.price - b.price);
    say(intro);
    const list = document.createElement('div');
    list.className = 'hits';
    found.slice(0, 4).forEach((i) => {
        const a = document.createElement('a');
        a.href = i.url;
        const b = document.createElement('b');
        b.textContent = i.title;
        const s = document.createElement('small');
        s.textContent = `${i.size}، ${i.city}، ${i.donation ? 'تبرع' : i.price + ' شيكل'}`;
        a.append(b, s);
        list.append(a);
    });
    log.append(list);
}

function ask(text) {
    say(text, true);
    answer(text);
    log.scrollTop = log.scrollHeight;
}

document.getElementById('ask').addEventListener('submit', (e) => {
    e.preventDefault();
    const input = document.getElementById('question');
    if (input.value.trim()) ask(input.value.trim());
    input.value = '';
});
document.querySelectorAll('.tries button').forEach((b) => b.addEventListener('click', () => ask(b.textContent)));
