// FAQ Accordion
document.addEventListener('DOMContentLoaded', function () {
  const faqQuestions = document.querySelectorAll('.faq-question');

  faqQuestions.forEach(function (question) {
    question.addEventListener('click', function () {
      const answer = this.nextElementSibling;
      const icon = this.querySelector('i');
      const isOpen = answer.style.display === 'block';

      // Tutup semua
      document.querySelectorAll('.faq-answer').forEach(function (a) {
        a.style.display = 'none';
      });
      document.querySelectorAll('.faq-question').forEach(function (q) {
        q.classList.remove('active');
        const i = q.querySelector('i');
        if (i) { i.className = 'bi bi-plus'; }
      });

      // Buka yang diklik (kalau belum terbuka)
      if (!isOpen) {
        answer.style.display = 'block';
        this.classList.add('active');
        if (icon) icon.className = 'bi bi-dash';
      }
    });
  });
});
