document.addEventListener("DOMContentLoaded", function () {
  const faqItems = document.querySelectorAll(".faq-item");

  faqItems.forEach(function (item) {
    const questionBtn = item.querySelector(".faq-question");
    const answer = item.querySelector(".faq-answer");

    // Initially hide the answer with no height
    answer.style.maxHeight = "0px";
    answer.style.overflow = "hidden";
    answer.style.transition = "max-height 0.4s ease";

    questionBtn.addEventListener("click", function () {
      const isActive = item.classList.contains("active");

      // Close all answers (optional: only one open at a time)
      faqItems.forEach(function (other) {
        other.classList.remove("active");
        const otherAnswer = other.querySelector(".faq-answer");
        otherAnswer.style.maxHeight = "0px";
      });

      if (!isActive) {
        item.classList.add("active");
        answer.style.maxHeight = answer.scrollHeight + "px";
      } else {
        item.classList.remove("active");
        answer.style.maxHeight = "0px";
      }
    });
  });
});
