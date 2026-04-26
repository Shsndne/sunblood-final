let currentSlide = 0;
let slidesData = [];

// Path API - sesuaikan dengan lokasi file
const API_URL = '../api/blood_availability.php';

function loadSlides() {
  $.getJSON(API_URL)
    .done(function (data) {
      slidesData = data;
      renderSlides();
      showSlide(0);
      updateNavButtons();
    })
    .fail(function () {
      // Fallback ke JSON statis kalau API gagal
      $.getJSON('../assets/data/bloodAvailability.json')
        .done(function (data) {
          slidesData = data;
          renderSlides();
          showSlide(0);
          updateNavButtons();
        })
        .fail(function () {
          $("#slides-container").html("<p style='padding:20px;color:#A0182E;'>Gagal memuat data ketersediaan darah.</p>");
        });
    });
}

function renderSlides() {
  const $container = $("#slides-container");
  $container.empty();

  $.each(slidesData, function (index, rs) {
    const stocksHtml = $.map(rs.stok, function (jumlah, gol) {
      const warna = jumlah === 0 ? '#c1121f' : jumlah <= 5 ? '#f77f00' : '#2a9d8f';
      return `<div class="stock-card" style="background:${warna};">${gol}<br>${jumlah}<small>kantong</small></div>`;
    }).join("");

    const slide = `
      <div class="slide">
        <h2>${rs.nama}</h2>
        <div class="hospital">
          <div class="image-container">
            <img src="${rs.gambar}" alt="${rs.nama}">
            <a href="${rs.kontak}" class="btn btn-contact">Hubungi RS</a>
          </div>
          <div class="stocks">
            ${stocksHtml}
          </div>
        </div>
      </div>
    `;
    $container.append(slide);
  });

  if (slidesData.length > 0) {
    $("#lastUpdate").text("Terakhir diperbarui " + slidesData[0].update);
  }
}

function showSlide(index) {
  if (index >= 0 && index < slidesData.length) {
    currentSlide = index;
    $(".slide").removeClass("active").eq(index).addClass("active");
    if (slidesData[index]) {
      $("#lastUpdate").text("Terakhir diperbarui " + slidesData[index].update);
    }
    updateNavButtons();
  }
}

function updateNavButtons() {
  const prevButton = $(".carousel-btn[onclick='prevSlide()']");
  const nextButton = $(".carousel-btn[onclick='nextSlide()']");

  prevButton.prop("disabled", currentSlide === 0)
    .css({ opacity: currentSlide === 0 ? "0.7" : "1", cursor: currentSlide === 0 ? "not-allowed" : "pointer" });

  const atEnd = currentSlide === slidesData.length - 1;
  nextButton.prop("disabled", atEnd)
    .css({ opacity: atEnd ? "0.7" : "1", cursor: atEnd ? "not-allowed" : "pointer" });
}

function nextSlide() {
  if (currentSlide < slidesData.length - 1) showSlide(currentSlide + 1);
}

function prevSlide() {
  if (currentSlide > 0) showSlide(currentSlide - 1);
}

$(document).ready(function () {
  loadSlides();
});
