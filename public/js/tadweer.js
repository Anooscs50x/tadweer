const burger = document.querySelector('.burger');
burger?.addEventListener('click', () => {
    const open = document.getElementById('nav').classList.toggle('open');
    burger.setAttribute('aria-expanded', open);
});

// النماذج في مرحلة الواجهات: تحقق في المتصفح ثم رسالة، بدون إرسال
document.querySelectorAll('form[data-demo]').forEach((form) => {
    form.addEventListener('submit', (e) => {
        e.preventDefault();
        let note = form.querySelector('.note');
        if (!note) {
            note = document.createElement('p');
            note.className = 'note full';
            note.setAttribute('role', 'status');
            form.append(note);
        }
        note.textContent = form.dataset.demo;
    });
});

// التبرع بدون سعر (القيد CON-04)
const offer = document.getElementById('offer');
offer?.addEventListener('change', () => {
    const field = document.getElementById('price-field');
    const free = offer.value === 'donation';
    field.hidden = free;
    field.querySelector('input').disabled = free;
});
