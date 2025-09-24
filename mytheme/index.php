<?php get_header(); ?>

<main>
    <div class="slider">
        <div class="slider__container">
            <div class="slider__track">

                <!-- Слайд 1 -->
                <div class="slider__slide">
                    <div class="slider__content">
                        <h1 class="slider__title">
                            <?php echo get_theme_mod('slide1_title', 'Бетонные работы <span class="accent"><br>под ключ</span>'); ?>
                        </h1>
                        <h2 class="slider__subtitle">
                            <?php echo get_theme_mod('slide1_subtitle', 'в Новокузнецке'); ?>
                        </h2>
                        <p class="slider__text">Фундаменты, стяжки, лестницы и отмостки — быстро, надёжно и с гарантией до 5 лет</p>
                        <a href="<?php echo get_theme_mod('slide1_button_url', '#'); ?>" class="slider__btn btn">
                            <?php echo get_theme_mod('slide1_button_text', 'Оставить заявку'); ?>
                        </a>
                    </div>
                    <div class="slider__image">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/bannerBannder-first.png" alt="Бетонные работы">
                    </div>
                </div>


                <!-- Слайд 2 -->
                <div class="slider__slide">
                    <div class="slider__content">
                        <h1 class="slider__title">Качественные фундаменты</h1>
                        <h2 class="slider__subtitle">Для любого типа зданий</h2>
                        <p class="slider__text">Проектирование и заливка фундаментов любой сложности с соблюдением всех
                            строительных норм</p>
                        <button class="slider__btn btn">Оставить заявку</button>
                    </div>
                    <div class="slider__image">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/bannerBannder-first.png" alt="Фундамент">
                    </div>
                </div>

                <!-- Слайд 3 -->
                <div class="slider__slide">
                    <div class="slider__content">
                        <h1 class="slider__title">Прочные стяжки пола</h1>
                        <h2 class="slider__subtitle">Для квартир и коммерческих помещений</h2>
                        <p class="slider__text">Идеально ровные стяжки с использованием современных материалов и
                            технологий</p>
                        <button class="slider__btn btn">Оставить заявку</button>
                    </div>
                    <div class="slider__image">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/bannerBannder-first.png" alt="Стяжки пола">
                    </div>
                </div>

            </div>
        </div>

        <!-- Стрелки -->
        <button class="slider__arrow slider__arrow--prev" aria-label="Предыдущий слайд">&#10094;</button>
        <button class="slider__arrow slider__arrow--next" aria-label="Следующий слайд">&#10095;</button>

        <!-- Точки -->
        <div class="slider__controls">
            <button class="slider__dot slider__dot--active" aria-label="Слайд 1"></button>
            <button class="slider__dot" aria-label="Слайд 2"></button>
            <button class="slider__dot" aria-label="Слайд 3"></button>
        </div>
    </div>
</main>
<?php get_footer(); ?>