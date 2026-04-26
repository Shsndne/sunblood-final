// ── Config ──────────────────────────────────────────────────
const API_URL = 'blood_availability.php'; // sesuai nama file di folder pages/

// ── State ────────────────────────────────────────────────────
let hospitals    = [];
let currentSlide = 0;

// ── Fetch data dari API (DB Admin) ───────────────────────────
async function loadData() {
    try {
        const res  = await fetch(API_URL);
        const data = await res.json();

        if (data.error) {
            showError(data.error);
            return;
        }

        hospitals = data;
        renderSlides();
        showSlide(0);
        updateLastUpdate();

    } catch (err) {
        console.warn('API gagal:', err);
        showError('Gagal memuat data. Pastikan server berjalan.');
    }
}

// ── Render semua slide ────────────────────────────────────────
function renderSlides() {
    const container = document.getElementById('slides-container');
    container.innerHTML = '';

    hospitals.forEach((rs, index) => {
        const slide = document.createElement('div');
        slide.className = 'slide' + (index === 0 ? ' active' : '');
        slide.id = 'slide-' + index;

        // Gambar RS
        const gambarHTML = rs.gambar
            ? `<div class="image-container">
                   <img src="/sunbloodmin/${rs.gambar}" alt="${rs.nama}"
                        onerror="this.parentElement.innerHTML='<div class=rs-foto-kosong><i class=bi bi-hospital></i></div>'">
               </div>`
            : `<div class="image-container rs-foto-kosong">
                   <i class="bi bi-hospital" style="font-size:48px;color:#A0182E;"></i>
               </div>`;

        // Grid stok darah — pakai class stock-card sesuai CSS
        const golonganOrder = ['A+','A-','B+','B-','AB+','AB-','O+','O-'];
        const stokHTML = golonganOrder.map(gol => {
            const jumlah = rs.stok[gol] !== undefined ? rs.stok[gol] : '-';
            const status = getStatus(jumlah);
            return `
                <div class="stock-card ${status.class}">
                    <div>${gol}</div>
                    <div style="font-size:1.4rem;">${jumlah}</div>
                    <small>${status.label}</small>
                </div>`;
        }).join('');

        // Golongan kustom di luar 8 standar
        const customStok = Object.keys(rs.stok)
            .filter(g => !golonganOrder.includes(g))
            .map(gol => {
                const jumlah = rs.stok[gol];
                const status = getStatus(jumlah);
                return `
                    <div class="stock-card ${status.class}">
                        <div>${gol}</div>
                        <div style="font-size:1.4rem;">${jumlah}</div>
                        <small>${status.label}</small>
                    </div>`;
            }).join('');

        slide.innerHTML = `
            <div class="hospital">
                <div>
                    ${gambarHTML}
                    <div style="margin-top:12px;">
                        <strong style="color:#A0182E;font-size:1rem;">${rs.nama}</strong><br>
                        <span style="font-size:0.85rem;color:#555;">
                            <i class="bi bi-telephone"></i> ${rs.kontak || '-'}
                        </span><br>
                        <span style="font-size:0.85rem;color:#555;">
                            <i class="bi bi-geo-alt"></i> ${rs.alamat || '-'}
                        </span>
                    </div>
                </div>
                <div class="stocks">
                    ${stokHTML}
                    ${customStok}
                </div>
            </div>`;

        container.appendChild(slide);
    });

    renderDots();
}

// ── Dots navigasi ─────────────────────────────────────────────
function renderDots() {
    const oldDots = document.getElementById('dots-container');
    if (oldDots) oldDots.remove();
    if (hospitals.length <= 1) return;

    const dotsWrap = document.createElement('div');
    dotsWrap.id = 'dots-container';
    dotsWrap.style.cssText = 'text-align:center;margin-top:12px;';

    hospitals.forEach((_, i) => {
        const dot = document.createElement('span');
        dot.style.cssText = `
            display:inline-block;width:10px;height:10px;border-radius:50%;
            background:${i === 0 ? '#A0182E' : '#F7A9A2'};
            margin:0 5px;cursor:pointer;transition:background .2s;`;
        dot.onclick = () => showSlide(i);
        dot.id = 'dot-' + i;
        dotsWrap.appendChild(dot);
    });

    document.querySelector('.nav-controls').before(dotsWrap);
}

// ── Navigasi slide ────────────────────────────────────────────
function showSlide(index) {
    const slides = document.querySelectorAll('.slide');
    slides.forEach(s => s.classList.remove('active'));
    currentSlide = (index + hospitals.length) % hospitals.length;
    const target = document.getElementById('slide-' + currentSlide);
    if (target) target.classList.add('active');

    document.querySelectorAll('#dots-container span').forEach((d, i) => {
        d.style.background = i === currentSlide ? '#A0182E' : '#F7A9A2';
    });
}

function prevSlide() { showSlide(currentSlide - 1); }
function nextSlide() { showSlide(currentSlide + 1); }

// Auto-slide setiap 5 detik
setInterval(nextSlide, 5000);

// ── Status stok ───────────────────────────────────────────────
function getStatus(jumlah) {
    if (jumlah === '-' || jumlah === undefined) return { class: '',      label: 'N/A'      };
    if (jumlah === 0)                           return { class: 'empty', label: 'Habis'    };
    if (jumlah < 10)                            return { class: 'low',   label: 'Tipis'    };
                                                return { class: '',      label: 'Tersedia' };
}

// ── Last update ───────────────────────────────────────────────
function updateLastUpdate() {
    const el = document.getElementById('lastUpdate');
    if (!el) return;
    const now = new Date();
    el.textContent = 'Terakhir diperbarui: ' + now.toLocaleString('id-ID', {
        day:'numeric', month:'long', year:'numeric',
        hour:'2-digit', minute:'2-digit'
    });
}

// ── Error state ───────────────────────────────────────────────
function showError(msg) {
    const container = document.getElementById('slides-container');
    container.innerHTML = `
        <div style="text-align:center;padding:60px 20px;color:#A0182E;">
            <i class="bi bi-exclamation-triangle" style="font-size:48px;display:block;margin-bottom:16px;"></i>
            <p>${msg}</p>
        </div>`;
}

// ── Init ──────────────────────────────────────────────────────
document.addEventListener('DOMContentLoaded', loadData);