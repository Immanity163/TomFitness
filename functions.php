<?php 
add_filter('show_admin_bar', '__return_false');

function tomfitness_enqueue_scripts() {
    $theme_uri = get_template_directory_uri();

    // Подключаем скрипты из папки темы
    wp_enqueue_script('swiper-bundle', $theme_uri . '/js/swiper-bundle.min.js', array(), null, true);
    wp_enqueue_script('swiper-init', $theme_uri . '/js/swiper.js', array('swiper-bundle'), null, true);
    wp_enqueue_script('easy-toggle', $theme_uri . '/js/easy-toggle-state.min.js', array(), null, true);
    wp_enqueue_script('custom-script', $theme_uri . '/js/test.js', array(), null, true);
}

add_action('wp_enqueue_scripts', 'tomfitness_enqueue_scripts');

function tomfitness_enqueue_styles() {
    $theme_uri = get_template_directory_uri();

    // Tailwind CDN — подключается напрямую
    wp_enqueue_script('tailwindcdn', 'https://cdn.tailwindcss.com', array(), null, false);

    // Стили из папки темы
    wp_enqueue_style('normalize', $theme_uri . '/styles/normalize.css');
    wp_enqueue_style('custom-style', $theme_uri . '/styles/style.css');
    wp_enqueue_style('swiper-style', $theme_uri . '/styles/swiper-bundle.min.css');

    // Google Fonts
    wp_enqueue_style('google-fonts', 'https://fonts.googleapis.com/css2?family=IBM+Plex+Sans&family=Mulish:ital,wght@0,200..1000;1,200..1000&display=swap', false);
}

add_action('wp_enqueue_scripts', 'tomfitness_enqueue_styles');

add_action('init', 'register_my_polylang_strings');
function register_my_polylang_strings() {
    if (function_exists('pll_register_string')) {
        pll_register_string('About_me', 'About me', 'localize');
		pll_register_string('Prices', 'Prices', 'localize');
		pll_register_string('Recipes', 'Recipes', 'localize');
		pll_register_string('Contacts', 'Contacts', 'localize');
		pll_register_string('cta_header', 'Start now', 'localize');
        pll_register_string('cta_button', 'Book a session', 'localize');
        pll_register_string('Price_list', 'Price <span class="text-[#D3FC32]">list</span>', 'localize');
		pll_register_string('Trainings', 'Trainings', 'localize');
		pll_register_string('Diets', 'Diet plans', 'localize');
		pll_register_string('contacts_name', 'Full name', 'localize');
		pll_register_string('contacts_name_placeholder', 'John Doe', 'localize');
		pll_register_string('contacts_email', 'E-mail', 'localize');
		pll_register_string('contacts_email_placeholder', 'example@gmail.com', 'localize');
		pll_register_string('contacts_question', 'Your question', 'localize');
		pll_register_string('contacts_question_placeholder', 'Write your question', 'localize');
		pll_register_string('contacts_submit', 'Submit', 'localize');
		pll_register_string('recipe_more', 'Read more', 'localize');
		pll_register_string('recipe_more_p', 'Protein', 'localize');
		pll_register_string('recipe_more_c', 'Carbohydrates', 'localize');
		pll_register_string('recipe_more_f', 'Fats', 'localize');
		pll_register_string('recipe_servings', 'servings', 'localize');
    }
}

add_action('admin_post_nopriv_send_custom_email', 'handle_custom_form');
add_action('admin_post_send_custom_email', 'handle_custom_form');

function handle_custom_form() {
    // Проверка и очистка данных
    $name    = sanitize_text_field($_POST['your-name']);
    $email   = sanitize_email($_POST['your-email']);
    $message = sanitize_textarea_field($_POST['your-question']);

    // Составление письма
    $to      = "tomas.libal@outlook.cz";
    $subject = 'New message from your website';
    $body    = "Name: $name\nEmail: $email\nQuestion:\n$message";
    $headers = ['Content-Type: text/plain; charset=UTF-8'];

    // Отправка
    wp_mail($to, $subject, $body, $headers);

    // Перенаправление после отправки
    wp_redirect(home_url());
    exit;
}

?>