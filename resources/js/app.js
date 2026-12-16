import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();
// ================= ANIMASI TOMBOL =================

// 1) Efek riak: lingkaran menyebar dari titik klik
document.addEventListener('click', (e) => {
    const el = e.target.closest('button, a');
    if (!el || el.disabled) return;
    if (!/\b(bg-brand-600|bg-brand-100|bg-brand-50|bg-red-50|bg-red-600)\b/.test(el.className)) return;

    const kotak = el.getBoundingClientRect();
    const ukuran = Math.max(kotak.width, kotak.height) * 2;
    // klik lewat keyboard (detail = 0): riak keluar dari tengah tombol
    const x = e.detail === 0 ? kotak.width / 2 : e.clientX - kotak.left;
    const y = e.detail === 0 ? kotak.height / 2 : e.clientY - kotak.top;

    const riak = document.createElement('span');
    riak.className = 'riak-efek';
    riak.style.width = riak.style.height = ukuran + 'px';
    riak.style.left = (x - ukuran / 2) + 'px';
    riak.style.top = (y - ukuran / 2) + 'px';

    if (getComputedStyle(el).position === 'static') el.style.position = 'relative';
    el.style.overflow = 'hidden';
    el.appendChild(riak);
    riak.addEventListener('animationend', () => riak.remove());
});

// 2) Tombol kirim berubah jadi pemutar saat form dikirim (sekaligus mencegah klik ganda)
document.addEventListener('submit', (e) => {
    if (e.defaultPrevented) return; // mis. pengguna menekan Batal pada kotak konfirmasi
    const tombol = e.submitter || e.target.querySelector('button[type="submit"], button:not([type])');
    if (!tombol) return;
    setTimeout(() => tombol.classList.add('memuat'), 0);
});

// Jika pengguna menekan tombol "kembali" di browser, hapus keadaan memuat
window.addEventListener('pageshow', (e) => {
    if (e.persisted) document.querySelectorAll('.memuat').forEach((t) => t.classList.remove('memuat'));
});