/* =====================================================
   CLOUDMATE FAQ ACCORDION
   The questions are rendered in the HTML by
   resources/views/components/faq.blade.php (content in
   config/faq.php). This script only switches categories
   and opens/closes answers.
===================================================== */

document.addEventListener("DOMContentLoaded", function () {
  document.querySelectorAll(".cm-faq-section").forEach(initFaq);
});

function initFaq(section) {
  const categories = section.querySelectorAll(".cm-faq-category");
  const groups = section.querySelectorAll(".cm-faq-group");

  const panelLabel = section.querySelector("#faqPanelLabel");
  const panelTitle = section.querySelector("#faqPanelTitle");
  const panelDescription = section.querySelector("#faqPanelDescription");
  const panelCount = section.querySelector("#faqPanelCount");

  /* Close every open answer in the section */
  function closeAll() {
    section.querySelectorAll(".cm-faq-item.active").forEach((item) => {
      item.classList.remove("active");
      item.querySelector(".cm-faq-question").setAttribute("aria-expanded", "false");
    });
  }

  /* ACCORDION: one answer open at a time */
  section.querySelectorAll(".cm-faq-item").forEach((item) => {
    const button = item.querySelector(".cm-faq-question");

    button.addEventListener("click", function () {
      const wasOpen = item.classList.contains("active");

      closeAll();

      if (!wasOpen) {
        item.classList.add("active");
        button.setAttribute("aria-expanded", "true");
      }
    });
  });

  /* CATEGORY SWITCHING */
  categories.forEach((category) => {
    category.addEventListener("click", function () {
      const key = this.dataset.category;
      const group = section.querySelector('.cm-faq-group[data-category="' + key + '"]');

      if (!group) return;

      categories.forEach((item) => {
        item.classList.toggle("active", item === this);
        item.setAttribute("aria-pressed", item === this ? "true" : "false");
      });

      closeAll();

      groups.forEach((g) => {
        g.hidden = g !== group;
      });

      if (panelLabel) panelLabel.textContent = group.dataset.label;
      if (panelTitle) panelTitle.textContent = group.dataset.title;
      if (panelDescription) panelDescription.textContent = group.dataset.description;
      if (panelCount) {
        const count = group.querySelectorAll(".cm-faq-item").length;
        panelCount.textContent = String(count).padStart(2, "0");
      }
    });
  });
}
