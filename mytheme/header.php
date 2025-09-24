<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
  <header class="header">
    <div class="header__content">
      <div class="header__logo">
        <a href="index.html">
          <img src="<?php echo get_template_directory_uri(); ?>/assets/images/logoMain.png" alt="Логотип Бетон (Новосибирск)">
        </a>
      </div>

      <button class="header__burger burger" aria-label="Открыть меню" aria-expanded="false">
        <span></span>
        <span></span>
        <span></span>
      </button>

      <nav class="header__nav nav">
        <ul class="nav__list">
          <li class="nav__item"><a class="nav__link" href="#">О нас</a></li>
          <li class="nav__item"><a class="nav__link" href="#">Услуги</a></li>
          <li class="nav__item"><a class="nav__link" href="#">Наши работы</a></li>
          <li class="nav__item"><a class="nav__link" href="#">Прайс-лист</a></li>
          <li class="nav__item"><a class="nav__link" href="#">Контакты</a></li>
          <li class="nav__item"><a class="nav__link" href="#">Отзывы</a></li>
        </ul>
      </nav>

      <div class="header__contacts contacts">
        <div class="contacts__tools">
          <a class="contacts__calc" href="#calc" title="Расчитать стоимость">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/icons/calcHeader.svg" alt="Рассчитать стоимость">
          </a>
        </div>

        <button class="contacts__toggle" aria-expanded="false">
          <img src="<?php echo get_template_directory_uri(); ?>/assets/icons/pointHeader.svg" alt="Адрес" title="Узнать адрес и телефон">
        </button>

        <div class="contacts__dropdown dropdown">
          <div class="dropdown__address">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/icons/pointHeader.svg" alt="Адрес">
            <span>Новосибирская обл. Бердск, ул. Ленина</span>
          </div>
          <div class="dropdown__phone">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/icons/phoneHeader.svg" alt="Телефон">
            <a href="tel:+79069947798">8 (906) 994-77-98</a>
          </div>
        </div>
      </div>
    </div>
  </header>

  <div class="overlay"></div>

  <script src="js/main.js"></script>
</body>

</html>