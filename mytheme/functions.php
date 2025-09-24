<?php
function mytheme_scripts() {
    wp_enqueue_style('main-style', get_template_directory_uri() . '/css/main.css');
    wp_enqueue_style('header-style', get_template_directory_uri() . '/css/header.css');
    wp_enqueue_style('reset-style', get_template_directory_uri() . '/css/reset.css');
    wp_enqueue_style('variables-style', get_template_directory_uri() . '/css/variables.css');
    
    wp_enqueue_script('main-js', get_template_directory_uri() . '/js/main.js', array(), false, true);
}
add_action('wp_enqueue_scripts', 'mytheme_scripts');

// Customizer для баннера
function mytheme_customize_register($wp_customize) {

    // Секция баннера
    $wp_customize->add_section('banner_section', array(
        'title' => __('Изменение баннера на сайте', 'mytheme'),
        'priority' => 30,
    ));

    // Заголовок слайда 1
    $wp_customize->add_setting('slide1_title', array(
        'default' => 'Бетонные работы <span class="accent"><br>под ключ</span>',
        'transport' => 'refresh',
    ));
    $wp_customize->add_control('slide1_title_control', array(
        'label' => __('Заголовок слайда 1', 'mytheme'),
        'section' => 'banner_section',
        'settings' => 'slide1_title',
        'type' => 'textarea',
    ));

    // Подзаголовок слайда 1
    $wp_customize->add_setting('slide1_subtitle', array(
        'default' => 'в Новокузнецке',
        'transport' => 'refresh',
    ));
    $wp_customize->add_control('slide1_subtitle_control', array(
        'label' => __('Подзаголовок слайда 1', 'mytheme'),
        'section' => 'banner_section',
        'settings' => 'slide1_subtitle',
        'type' => 'text',
    ));

    // Текст кнопки слайда 1
    $wp_customize->add_setting('slide1_button_text', array(
        'default' => 'Оставить заявку',
        'transport' => 'refresh',
    ));
    $wp_customize->add_control('slide1_button_text_control', array(
        'label' => __('Текст кнопки слайда 1', 'mytheme'),
        'section' => 'banner_section',
        'settings' => 'slide1_button_text',
        'type' => 'text',
    ));

    // Ссылка кнопки слайда 1
    $wp_customize->add_setting('slide1_button_url', array(
        'default' => '#',
        'transport' => 'refresh',
    ));
    $wp_customize->add_control('slide1_button_url_control', array(
        'label' => __('Ссылка кнопки слайда 1', 'mytheme'),
        'section' => 'banner_section',
        'settings' => 'slide1_button_url',
        'type' => 'url',
    ));

}
add_action('customize_register', 'mytheme_customize_register');
