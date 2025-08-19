<?php $front_page_id = get_option('page_on_front'); ?>
<footer class="hidden lg:flex w-[320px] md:w-[768px] lg:w-[1240px] mx-auto py-10 px-4 bg-[#111111]">
  <!-- Оригинальный футер для lg и выше -->
  <div class="hidden lg:flex justify-start gap-[130px]">
    <!-- Левая часть: Логотип и соцсети -->
    <div>
      <img src="<?php echo get_template_directory_uri(); ?>/img/logo-test.svg" alt="Logo" class="w-auto h-[60px]">
      <div class="flex gap-6 mt-[75px]">
        <a href="<?php the_field("instagram_link",$front_page_id) ?>" class="text-white">
          <img src="<?php echo get_template_directory_uri(); ?>/img/inst.svg" alt="Instagram" class="w-8 h-8">
        </a>
        <a href="<?php the_field("facebook_link",$front_page_id) ?>" class="text-white">
          <img src="<?php echo get_template_directory_uri(); ?>/img/fb.svg" alt="Facebook" class="w-8 h-8">
        </a>
      </div>
    </div>

    <!-- Средняя часть: Навигация -->
    <div class="flex flex-col gap-[24px] text-white text-lg">
      <a href="<?php echo get_permalink(  get_option('page_on_front') ) ?>#PRICE" class="font-mulish-400 text-[32px]"><?php pll_e('Prices'); ?></a>
      <a href="<?php echo get_permalink( get_option('page_on_front') ) ?>#ABOUTME" class="font-mulish-400 text-[32px]"><?php pll_e('About me'); ?></a>
      <a href="<?php echo get_permalink( get_option('page_on_front') ) ?>#CONTACTS" class="font-mulish-400 text-[32px]"><?php pll_e('Contacts'); ?></a>
    </div>

    <!-- Правая часть: Контакты -->
    <div class="flex flex-col gap-4 text-white text-lg font-mulish-400">
      <div class="flex items-start">
        <img src="<?php echo get_template_directory_uri(); ?>/img/location.svg" alt="Location" class="w-[26px] h-[37px] mr-3 mt-1">
        <span class="text-[24px]"><?php the_field("address",$front_page_id) ?></span>
      </div>
      <div class="flex items-center">
        <img src="<?php echo get_template_directory_uri(); ?>/img/tel.svg" alt="Phone" class="w-[34px] h-[32px] mr-3">
        <span class="text-[24px]"><?php the_field("phone_number",$front_page_id) ?></span>
      </div>
      <div class="flex items-center">
        <img src="<?php echo get_template_directory_uri(); ?>/img/email.svg" alt="Email" class="w-[37px] h-[30px] mr-3">
        <span class="text-[24px]"><?php the_field("e-mail",$front_page_id) ?></span>
      </div>
    </div>
  </div>

  <!-- Версия футера для md, скрыта на sm и показана только до lg -->
  <div class="hidden md:flex lg:hidden flex-col text-white text-lg gap-8">
    <!-- Верхний блок: логотип и меню -->
    <div class="flex justify-between pr-[100px]">
      <img src="<?php echo get_template_directory_uri(); ?>/img/logo-test.svg" alt="Logo" class="w-auto h-[60px]">
      <div class="flex flex-col gap-[24px] font-mulish-400 text-[32px]">
        <a href="<?php echo get_permalink( get_option('page_on_front') ) ?>#PRICE"><?php pll_e('Prices'); ?></a>
        <a href="<?php echo get_permalink( get_option('page_on_front') ) ?>#ABOUTME"><?php pll_e('About me'); ?></a>
        <a href="<?php echo get_permalink(  get_option('page_on_front') ) ?>#CONTACTS"><?php pll_e('Contacts'); ?></a>
      </div>
    </div>

    <!-- Соцсети -->
    <div class="flex gap-6">
      <a href="<?php the_field("instagram_link",$front_page_id) ?>">
        <img src="<?php echo get_template_directory_uri(); ?>/img/inst.svg" alt="Instagram" class="w-8 h-8">
      </a>
      <a href="<?php the_field("facebook_link",$front_page_id) ?>">
        <img src="<?php echo get_template_directory_uri(); ?>/img/fb.svg" alt="Facebook" class="w-8 h-8">
      </a>
    </div>

    <!-- Контакты -->
    <div class="flex flex-col gap-4">
      <div class="flex items-start font-mulish-700 text-[24px]">
        <img src="<?php echo get_template_directory_uri(); ?>/img/location.svg" alt="Location" class="w-[26px] h-[37px] mr-3 mt-1">
        <span><?php the_field("address",$front_page_id) ?></span>
      </div>
      <div class="flex items-center font-mulish-700 text-[24px]">
        <img src="<?php echo get_template_directory_uri(); ?>/img/tel.svg" alt="Phone" class="w-[34px] h-[32px] mr-3">
        <span><?php the_field("phone_number",$front_page_id) ?></span>
      </div>
      <div class="flex items-center font-mulish-700 text-[24px]">
        <img src="<?php echo get_template_directory_uri(); ?>/img/email.svg" alt="Email" class="w-[37px] h-[30px] mr-3">
        <span><?php the_field("e-mail",$front_page_id) ?></span>
      </div>
    </div>
  </div>
</footer>
<script>
document.addEventListener('DOMContentLoaded', function () {
  const mobileMenu = document.getElementById('mobileMenu');
  if (mobileMenu) {
    const anchorLinks = mobileMenu.querySelectorAll('a[href^="#"]');
    anchorLinks.forEach(link => {
      link.addEventListener('click', () => {
        mobileMenu.classList.add('hidden');
      });
    });
  }
});
</script>