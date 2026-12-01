document.addEventListener("DOMContentLoaded", () => {
  const section = document.querySelector(".testimonials");
  if (!section) return;

  const viewport = section.querySelector(".testimonial-carousel");
  const track = section.querySelector(".testimonial-track");
  const cards = [...track.querySelectorAll(".testimonial-card")];

  const prev = section.querySelector("#testimonialPrev");
  const next = section.querySelector("#testimonialNext");
  const status = section.querySelector("#testimonialStatus");

  // Start with Enaram LLC centered on desktop.
  let currentIndex = 2;
  let touchStartX = 0;

  function updateCarousel(animate = true) {
    if (!cards.length) return;

    currentIndex = Math.max(0, Math.min(currentIndex, cards.length - 1));

    const activeCard = cards[currentIndex];

    track.style.transition = animate ? "" : "none";

    const viewportWidth = viewport.clientWidth;
    const cardCenter = activeCard.offsetLeft + activeCard.offsetWidth / 2;

    const maxOffset = Math.max(0, track.scrollWidth - viewportWidth);

    const targetOffset = Math.max(
      0,
      Math.min(cardCenter - viewportWidth / 2, maxOffset),
    );

    track.style.transform = `translate3d(${-targetOffset}px, 0, 0)`;

    cards.forEach((card, index) => {
      card.classList.toggle("active", index === currentIndex);
    });

    prev.disabled = currentIndex === 0;
    next.disabled = currentIndex === cards.length - 1;

    status.textContent = `Showing review ${currentIndex + 1} of ${cards.length}`;
  }

  function goTo(index) {
    currentIndex = index;
    updateCarousel();
  }

  prev.addEventListener("click", () => {
    goTo(currentIndex - 1);
  });

  next.addEventListener("click", () => {
    goTo(currentIndex + 1);
  });

  // Keyboard navigation when carousel is focused.
  viewport.tabIndex = 0;

  viewport.addEventListener("keydown", (event) => {
    if (event.key === "ArrowRight") {
      event.preventDefault();
      goTo(currentIndex + 1);
    }

    if (event.key === "ArrowLeft") {
      event.preventDefault();
      goTo(currentIndex - 1);
    }
  });

  // Swipe support for touch devices.
  viewport.addEventListener(
    "touchstart",
    (event) => {
      touchStartX = event.changedTouches[0].screenX;
    },
    { passive: true },
  );

  viewport.addEventListener(
    "touchend",
    (event) => {
      const difference = touchStartX - event.changedTouches[0].screenX;

      if (Math.abs(difference) < 45) return;

      if (difference > 0) {
        goTo(currentIndex + 1);
      } else {
        goTo(currentIndex - 1);
      }
    },
    { passive: true },
  );

  // Recalculate positioning when cards resize.
  if ("ResizeObserver" in window) {
    const observer = new ResizeObserver(() => {
      updateCarousel(false);
    });
    observer.observe(viewport);
  } else {
    window.addEventListener("resize", () => {
      updateCarousel(false);
    });
  }

  updateCarousel(false);


  async function loadTrustpilotRating() {
    try {
      const response = await fetch("/api/trustpilot-summary.php", {
        cache: "no-store",
      });

      if (!response.ok) return;

      const data = await response.json();

      const rating = Number(data.rating);
      const count = Number(data.reviewCount);

      if (
        !Number.isFinite(rating) ||
        rating < 0 ||
        rating > 5 ||
        !Number.isInteger(count) ||
        count < 0
      ) {
        return;
      }

      section.querySelector("#trustpilotRating").textContent =
        `${rating.toFixed(1)}/5`;

      section.querySelector("#trustpilotReviewCount").textContent =
        `(${count.toLocaleString("en-IN")} reviews)`;
    } catch (error) {
      // Retain the last verified values in the HTML.
      console.warn("Trustpilot summary unavailable.");
    }
  }

  loadTrustpilotRating();
});
