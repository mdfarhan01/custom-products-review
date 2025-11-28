document.addEventListener("DOMContentLoaded", function () {
  const cards = document.querySelectorAll(".gallery-card");

  cards.forEach((card) => {
    const inner = card.querySelector(".gallery-inner");
    const slides = Array.from(card.querySelectorAll(".slide"));
    const dots = Array.from(card.querySelectorAll(".dot"));
    const nextBtn = card.querySelector(".next-slide");
    const prevBtn = card.querySelector(".prev-slide");
    const viewBtn = card.querySelector(".details-btn");
    const backBtn = card.querySelector(".back-btn");

    let index = 0;

    function showSlide(i) {
      slides.forEach((s, n) => {
        if (s.tagName.toLowerCase() === "img") {
          s.style.opacity = n === i ? "1" : "0";
          s.style.transition = "opacity 0.3s";
          s.style.position = "absolute";
          s.style.top = "0";
          s.style.left = "0";
          s.style.width = "100%";
        } else {
          s.style.display = n === i ? "block" : "none";
        }
      });

      if (dots.length) {
        dots.forEach((d, n) => d.classList.toggle("active-dot", n === i));
      }
    }

    // init
    showSlide(index);

    if (nextBtn) {
      nextBtn.addEventListener("click", function (e) {
        e.preventDefault();
        if (!slides.length) return;
        index = (index + 1) % slides.length;
        showSlide(index);
      });
    }

    if (prevBtn) {
      prevBtn.addEventListener("click", function (e) {
        e.preventDefault();
        if (!slides.length) return;
        index = (index - 1 + slides.length) % slides.length;
        showSlide(index);
      });
    }

    if (dots.length) {
      dots.forEach((dot, i) => {
        dot.addEventListener("click", function () {
          index = i;
          showSlide(index);
        });
      });
    }

    // Flip logic
    const frontDetailsBtn =
      card.querySelector(".front .details-btn") ||
      card.querySelector(".details-btn");
    if (frontDetailsBtn) {
      frontDetailsBtn.addEventListener("click", function (e) {
        e.preventDefault();
        inner.classList.add("flipped");
      });
    }

    if (backBtn) {
      backBtn.addEventListener("click", function (e) {
        e.preventDefault();
        inner.classList.remove("flipped");
      });
    }
  });
});