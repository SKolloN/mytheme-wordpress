document.addEventListener("DOMContentLoaded", () => {
  const contactsToggle = document.querySelector(".contacts__toggle");
  const contactsDropdown = document.querySelector(".dropdown");
  const burger = document.querySelector(".burger");
  const nav = document.querySelector(".header__nav");
  const overlay = document.querySelector(".overlay");
  const navLinks = document.querySelectorAll(".nav__link");

  // Контакты
  contactsToggle.addEventListener("click", () => {
    const isOpen = contactsDropdown.classList.toggle("active");
    contactsToggle.setAttribute("aria-expanded", isOpen);
  });

  document.addEventListener("click", e => {
    if (!contactsDropdown.contains(e.target) && !contactsToggle.contains(e.target)) {
      contactsDropdown.classList.remove("active");
      contactsToggle.setAttribute("aria-expanded", false);
    }
  });

  // Бургер меню
  burger.addEventListener("click", () => {
    const expanded = burger.classList.toggle("active");
    nav.classList.toggle("active");
    overlay.classList.toggle("active");
    burger.setAttribute("aria-expanded", expanded);
  });

  // Закрытие меню при клике на ссылку
  navLinks.forEach(link => link.addEventListener("click", () => {
    burger.classList.remove("active");
    nav.classList.remove("active");
    overlay.classList.remove("active");
    burger.setAttribute("aria-expanded", false);
  }));

  // Закрытие меню при клике на оверлей
  overlay.addEventListener("click", () => {
    burger.classList.remove("active");
    nav.classList.remove("active");
    overlay.classList.remove("active");
    burger.setAttribute("aria-expanded", false);
  });
});


 const track = document.querySelector(".slider__track");
  const slides = document.querySelectorAll(".slider__slide");
  const dots = document.querySelectorAll(".slider__dot");
  const prevBtn = document.querySelector(".slider__arrow--prev");
  const nextBtn = document.querySelector(".slider__arrow--next");

  if (track && slides.length) {
    let currentSlide = 0;
    const slideCount = slides.length;

    function goToSlide(slideIndex) {
      if (slideIndex < 0) {
        slideIndex = slideCount - 1;
      } else if (slideIndex >= slideCount) {
        slideIndex = 0;
      }

      track.style.transform = `translateX(-${slideIndex * 100}%)`;

      // Обновляем активную точку
      dots.forEach(dot => dot.classList.remove("slider__dot--active"));
      dots[slideIndex].classList.add("slider__dot--active");

      currentSlide = slideIndex;
    }

    // Стрелки
    if (prevBtn) {
      prevBtn.addEventListener("click", () => {
        goToSlide(currentSlide - 1);
      });
    }

    if (nextBtn) {
      nextBtn.addEventListener("click", () => {
        goToSlide(currentSlide + 1);
      });
    }

    // Точки
    dots.forEach((dot, index) => {
      dot.addEventListener("click", () => {
        goToSlide(index);
      });
    });

    //Автопрокрутка
    setInterval(() => {
      goToSlide(currentSlide + 1);
    }, 5000);
  }
