<?php $front_page_id = get_option('page_on_front'); ?>
<!-- Header -->
  <header class="w-full bg-[#111111]">
    <div class="w-[320px] h-[50px] md:w-[768px] md:h-[100px] lg:w-[1240px]  mx-auto flex justify-between items-center py-2 md:py-4 lg:py-[30px] lg:whitespace-nowrap">
        
        <!-- Logo -->
		<a href="<?php echo get_permalink($front_page_id) ?>">
        <div class="py-[10px] md:py-[28px] lg:pt-[10px]">
            <img src="<?php echo get_template_directory_uri(); ?>/img/logo-test.svg" alt="Logo" class="w-[140px] h-[28px] md:w-[220px] md:h-[40px] lg:w-[278px] lg:h-[58px]">
        </div>
    </a>
        <!-- Language -->
        <select onchange="if (this.value) window.location.href=this.value;" class="hidden lg:block bg-[#111111] ml-[111px] text-white text-[24px] md:text-[32px] px-2 py-1 rounded font-mulish-400">
			<?php if(pll_current_language() == "en"): ?>
          <option value="<?php echo get_permalink( pll_get_post( get_the_ID(), 'en' ) ); ?>">EN</option>
          <option value="<?php echo get_permalink( pll_get_post( get_the_ID(), 'cs' ) ); ?>">CZ</option>
			<?php else: ?>
			<option value="<?php echo get_permalink( pll_get_post( get_the_ID(), 'cs' ) ); ?>">CZ</option>
			<option value="<?php echo get_permalink( pll_get_post( get_the_ID(), 'en' ) ); ?>">EN</option>
			<?php endif;?>
        </select>
		
    
        <!-- Navigation -->
        <ul class="hidden lg:flex lg:space-x-[24px] lg:ml-[32px]">
            <li><a href="<?php echo get_permalink( get_option('page_on_front') ) ?>#ABOUTME" class="text-[#FEFEFE] hover:text-gray-300 font-mulish-400 text-[32px]"><?php pll_e('About me'); ?></a></li>
            <li><a href="<?php echo get_permalink( get_option('page_on_front') ) ?>#PRICE" class="text-[#FEFEFE] hover:text-gray-300 font-mulish-400 text-[32px]"><?php pll_e('Prices'); ?></a></li>
            <li><a href="/recipe-list-cz/" class="text-[#FEFEFE] hover:text-gray-300 font-mulish-400 text-[32px]"><?php pll_e('Recipes'); ?></a></li>
            <li><a href="<?php echo get_permalink( get_option('page_on_front') ) ?>#CONTACTS" class="text-[#FEFEFE] hover:text-gray-300 font-mulish-400 text-[32px]"><?php pll_e('Contacts'); ?></a></li>
        </ul>
    
        <!-- Start Now -->
        <a href="<?php echo get_permalink( get_option('page_on_front') ) ?>#CONTACTS" class="hidden font-mulish-400 lg:text-[32px] lg:ml-[24px] bg-[#D3FC32] text-[#333333] text-center lg:flex items-center justify-center w-[175px] h-[50px] rounded-[20px] hover:opacity-80">
            <?php pll_e('Start now'); ?>
        </a>
    
        <!-- Burger -->
        <button
          type="button"
          class="lg:hidden z-[1000]"
          id="navToggle"
          title="Navigation"
        >

  <svg width="36" height="36" viewBox="0 0 100 100" fill="#c6ff00">
    <rect class="top-bar" x="0" y="15" width="100" height="12"/>
    <rect class="mid-bar" x="0" y="44" width="100" height="12"/>
    <rect class="bot-bar" x="0" y="73" width="100" height="12"/>
  </svg>
</button>

<!-- Menu -->
<nav id="mobileMenu" class="hidden fixed top-0 left-0 w-full h-full bg-black text-white z-50 p-6">
  <div class="flex justify-between items-center">

    <!-- Logo -->
    <div class="flex items-center gap-2 h-[28px] w-[140px] md:w-[220px] md:h-[40px]">
      <img src="<?php echo get_template_directory_uri(); ?>/img/logo-test.svg" alt="TomFitness Logo" class="-m-2 -mt-4">
    </div>


    <button id="closeMenu" class="relative w-[24px] h-[24px] md:w-[52px] md:h-[52px] -mt-2">
      <span class="absolute left-0 top-1/2 w-full h-0.5 md: bg-lime-400 rotate-45 transform origin-center"></span>
      <span class="absolute left-0 top-1/2 w-full h-0.5 bg-lime-400 -rotate-45 transform origin-center"></span>
    </button> 
  </div>

      <!-- Burger About Me and language -->
  <ul class="mt-10 space-y-6 text-[24px] md:text-[32px] font-mulish-400">
    <li class="flex justify-between md:justify-start md:gap-[60px]">
      <a href="<?php echo get_permalink( get_option('page_on_front') ) ?>#ABOUTME"><?php pll_e('About me'); ?></a>
      <select onchange="if (this.value) window.location.href=this.value;" class="bg-black text-white text-[24px] md:text-[32px] px-2 py-1 rounded">
			<?php if(pll_current_language() == "en"): ?>
          <option value="<?php echo get_permalink( pll_get_post( get_the_ID(), 'en' ) ); ?>">EN</option>
          <option value="<?php echo get_permalink( pll_get_post( get_the_ID(), 'cs' ) ); ?>">CZ</option>
			<?php else: ?>
			<option value="<?php echo get_permalink( pll_get_post( get_the_ID(), 'cs' ) ); ?>">CZ</option>
			<option value="<?php echo get_permalink( pll_get_post( get_the_ID(), 'en' ) ); ?>">EN</option>
			<?php endif;?>
      </select>
    </li>
    <li><a href="<?php echo get_permalink( get_option('page_on_front') ) ?>#PRICE"><?php pll_e('Prices'); ?></a></li>
    <li><a href="/recipe-list-cz/"><?php pll_e('Recipes'); ?></a></li>

    <!-- Contacts and Start now -->
    <li class="flex flex-col md:flex-row items-start md:items-center gap-2 md:gap-[75px]">
      <a href="<?php echo get_permalink( get_option('page_on_front') ) ?>#CONTACTS"><?php pll_e('Contacts'); ?></a>
      <button class="bg-[#D3FC32] text-black w-full md:w-[175px] h-[40px] md:h-[50px] rounded-[20px] flex items-center justify-center"><?php pll_e('Start now'); ?></button>
    </li>
   </ul>   

  <div class="mt-10 space-y-4 text-sm">
    <div class="hidden md:block font-mulish-400 text-[40px] text-lime-400">Tom<span class="text-white">Fitness</span></div>
    <div class="flex gap-4">
      <a href="<?php the_field("instagram_link",$front_page_id) ?>" aria-label="Instagram">
        <img src="<?php echo get_template_directory_uri(); ?>/img/inst.svg" alt="Instagram" class="w-[25px] h-[25px] md:w-[35px] md:h-[35px]">
      </a>
      <a href="<?php the_field("facebook_link",$front_page_id) ?>" aria-label="Facebook">
        <img src="<?php echo get_template_directory_uri(); ?>/img/fb.svg" alt="Facebook" class="w-[23px] h-[23px] md:w-[32px] md:h-[32px]">
      </a>
    </div>

    <div class="flex flex-col gap-4 text-white">
      <div class="flex items-start items-center">
    <img src="<?php echo get_template_directory_uri(); ?>/img/location.svg" alt="Location" class="w-[14px] h-[20px] md:w-[26px] md:h-[37px] mr-2 mt-1 md:m">
    <span class="font-mulish-700 text-[12px] md:text-[24px] leading-relaxed"><?php the_field("address",$front_page_id) ?></span>
</div>
<div class="flex items-center">
    <img src="<?php echo get_template_directory_uri(); ?>/img/tel.svg" alt="Phone" class="w-[18px] h-[17px] md:w-[33px] md:h-[32px] mr-2">
    <span class="font-mulish-700 text-[12px] md:text-[24px] leading-relaxed"><?php the_field("phone_number",$front_page_id) ?></span>
</div>
<div class="flex items-center">
    <img src="<?php echo get_template_directory_uri(); ?>/img/email.svg" alt="Email" class="w-[20px] h-[17px] md:w-[37px] md:h-[30px] mr-2">
    <span class="font-mulish-700 text-[12px] md:text-[24px] leading-relaxed"><?php the_field("e-mail",$front_page_id) ?></span>
</div>

    </div>
  </div>
</nav>
</div>
    </header>