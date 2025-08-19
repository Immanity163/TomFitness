<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TomFitness</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.google.com/share?selection.family=IBM+Plex+Sans|Mulish:ital,wght@0,200..1000;1,200..1000" rel="stylesheet">

	<?php wp_head(); ?>
</head>
<body class="bg-[#111111] text-white overflow-x-hidden">
  <?php get_header(); ?>

  <!-- Hero Section -->
  <section class="relative flex justify-center items-center mt-0 pt-0 w-full h-[510px] md:h-[768px] lg:h-[800px]">

<!-- BG < lg -->
<div class="absolute inset-0 bg-cover bg-center bg-no-repeat lg:hidden z-0"
     style="background-image: url('<?php echo get_template_directory_uri(); ?>/img/Background-adapt.png');">
</div>

<!-- BG ≥ lg -->
<div class="absolute inset-0 bg-cover bg-center bg-no-repeat hidden lg:block z-0"
     style="background-image: url('<?php echo get_template_directory_uri(); ?>/img/Background.png');">
</div>

  
    <!-- Contents -->
    <div class="relative z-10 flex h-full w-full max-w-[1240px]">
  
      <!-- Text > 1200px -->
      <div class="hidden lg:flex flex-col justify-center items-start p-8 md:p-12 lg:p-16 text-white w-full">
        <span class="text-[48px] md:text-[72px] lg:text-[85px] font-mulish-900 leading-none m-0">
          <?php the_field("hero_title"); ?>
        </span>
        <span class="text-[48px] md:text-[72px] lg:text-[83px] font-mulish-900 leading-none m-0">
          <?php the_field("hero_title_2"); ?>
        </span>
        <span class="text-[20px] md:text-[28px] lg:text-[32px] mt-4 w-full md:w-[500px] lg:w-[630px] font-mulish-400">
          <?php the_field("Hero_desc"); ?>
        </span>
        <a href="#CONTACTS"
           class="font-mulish-600 mt-8 md:mt-12 lg:mt-16 bg-[#D3FC32] text-black text-center flex items-center justify-center w-[200px] md:w-[250px] lg:w-[300px] h-[50px] md:h-[60px] lg:h-[70px] rounded-[15px] md:rounded-[20px] text-[20px] md:text-[28px] lg:text-[32px] hover:opacity-80">
          <?php pll_e('Book a session'); ?>
        </a>
      </div>
  
      <!-- Text mobile -->
      <div class="relative block items-start lg:hidden ml-[15px] md:mx-auto w-[261px] h-auto md:flex flex-col md:items-center pt-[20px] md:p-12 lg:p-16 text-white">
        <span class="text-[40px] md:text-[56px] text-center font-mulish-900 leading-none mb-[25px] whitespace-nowrap">
          <?php the_field("hero_title"); ?>
          <br class="md:hidden">
          <?php the_field("hero_title_2"); ?>
        </span>
        <span class="w-[280px] md:w-[700px] text-[20px] md:text-[32px] items-start font-mulish-400 md:text-center mb-[22px]">
          <?php the_field("Hero_desc"); ?>
        </span>
        <a href="#"
           class="text-[16px] md:text-[28px] lg:text-[32px] mt-[5px] font-mulish-600 bg-[#D3FC32] text-black text-center flex items-center justify-center w-[150px] h-[44px] md:w-[250px] lg:w-[300px] md:h-[60px] lg:h-[70px] rounded-[15px] md:rounded-[20px] hover:opacity-80">
          <?php pll_e('Book a session'); ?>
        </a>
      </div> 
    </div>
  </section>
  
<div class="block mx-auto lg:hidden w-full md:w-[768px] h-[12px] bg-[#D3FC32]"></div>

<!-- About me — Desktop -->
<section style="background-image: url('<?php echo get_template_directory_uri(); ?>/img/Background3.png');" class="w-full hidden lg:flex justify-center items-center bg-[#0A0A0A] bg-cover bg-center bg-no-repeat relative overflow-visible" id="ABOUTME">
  <div class="relative w-[1240px] h-[610px] flex items-start z-10 overflow-visible">

        <!-- Text block -->
        <div class="w-[590px] p-6 ml-[50px] mt-[75px] text-white text-left z-20">
          <p class="text-[20px] mt-0 font-mulish-700"><?php the_field("about_subtitle"); ?></p>
          <p class="text-[64px] mt-0 whitespace-nowrap font-mulish-700">
            <?php the_field("about_title"); ?>
          </p>
          <p class="text-3xl mt-[30px] font-mulish-600">
			<?php the_field("about_text"); ?>
          </p>
        </div>

        <!-- Trainer photo -->
        <div class="absolute right-[-140px] bottom-[-255px] h-[850px] z-10">
          <img src="<?php echo get_template_directory_uri(); ?>/img/tomas.png" alt="Trainer Photo" class="h-full w-auto object-cover pointer-events-none select-none">
        </div>
  </div>
</section>

<!-- About me — Mobile -->
<section class="flex flex-col lg:hidden bg-[#0A0A0A] text-white w-full md:w-[768px] mx-auto">
  <div class="relative h-[300px] md:h-[500px]">
    <img src="<?php echo get_template_directory_uri(); ?>/img/AbMm.png" alt="Background" class="absolute inset-0 w-full h-full object-cover z-0">
  </div>

  <!-- Text -->
  <div class="px-6 pb-10 z-20">
    <p class="text-[12px] md:text-[20px] font-mulish-700 mb-1"><?php the_field("about_subtitle"); ?></p>
    <p class="text-[24px] md:text-[60px] font-bold font-mulish-700 leading-tight">
      <?php the_field("about_title"); ?>
    </p>
    <p class="text-[18px] md:text-[32px] mt-4 font-mulish-600 leading-relaxed">
<?php the_field("about_text"); ?>
    </p>
  </div>
</section>

<!-- About fitness — PC -->
<section style="background-image: url('<?php echo get_template_directory_uri(); ?>/img/bg-image.png');" class="relative justify-center items-center hidden lg:flex w-full h-[610px] bg-block bg-left bg-no-repeat">
  <div class="w-[1240px] relative">
    <div class="flex relative z-10">
      <!-- Text block -->
      <div class="flex flex-col  w-[510px] text-white text-left ml-[700px]">
        <p class="text-[20px] font-mulish-700 mb-1"><?php the_field("fitness_subtitle_copy"); ?></p>
        <p class="text-[64px] font-mulish-700 leading-tight">
          <?php the_field("fitness_title_copy"); ?>
        </p>
        <p class="text-3xl mt-[30px] font-mulish-600">
			<?php the_field("fintess_text_copy"); ?>
        </p>
      </div>
    </div>
  </div>
</section>

<!-- About fitness — Mobile -->
<section class="flex flex-col lg:hidden bg-[#0F0F0F] text-white w-full md:w-[768px] mx-auto">

  <div class="relative h-[300px] md:h-[500px]">
    <img src="<?php echo get_template_directory_uri(); ?>/img/Background-adapt2.png" alt="Background" class="absolute inset-0 w-full h-full object-cover z-0">
  </div>

  <!-- Text -->
  <div class="z-20 -mt-12 md:-mt-16 px-6"> <!-- Отрицательный margin-top поднимает текст -->
    <div class="flex justify-end mr-[20px]">
      <p class="text-[12px] md:text-[20px] font-mulish-700 mb-1"><?php the_field("fitness_subtitle_copy"); ?></p>
    </div>
    <p class="text-[24px] whitespace-nowrap md:text-[64px] mr-[15px] font-bold text-end font-mulish-700 leading-tight">
      <?php the_field("fitness_title_copy"); ?>
    </p>
    <p class="text-xl mt-4 font-mulish-600 leading-relaxed">
		<?php the_field("fintess_text_copy"); ?>
    </p>
  </div>
</section>

<section class="relative flex justify-center w-full bg-[#111111] overflow-hidden">
    <!-- Ellipse 1 (слева, PNG, pixel-perfect) -->
    <img 
        src="<?php echo get_template_directory_uri(); ?>/img/Ellipse2.png" 
        alt="Ellipse 1" 
        class="ellipse1 hidden lg:flex pointer-events-none absolute left-[160px] top-[140px] z-0 w-[380px] h-[380px] object-contain"
        loading="lazy"
        style="min-width: 320px;"
    />
    <!-- Ellipse 2 (справа, PNG, pixel-perfect) -->
    <img 
        src="<?php echo get_template_directory_uri(); ?>/img/Ellipse1.png" 
        alt="Ellipse 2" 
        class="hidden lg:flex ellipse2 pointer-events-none absolute right-[110px] top-[20px] z-0 w-[300px] h-[300px] object-contain"
        loading="lazy"
        style="min-width: 220px;"
    />
    <!-- Фоновый блок -->
    <div class="relative z-10 w-[320px] md:w-[768px] lg:w-[1240px]  lg:flex">
        <!-- Контент -->
        <div class="block lg:flex lg:flex-col items-center mx-auto text-center">
            <!-- Заголовки -->
            <div class="text-center lg:mt-[60px]">
                <h2 class="text-[13px] md:text-[20px] font-mulish-700 text-white mt-[20px]">
                    <?php the_field("services_subtitle"); ?>
                </h2>
                <p class="font-mulish-700 text-[24px] md:text-[60px] lg:text-[64px] text-white">
                    <?php the_field("services_title"); ?>
                </p>
            </div>
            <!-- Карточки -->
            <div class="flex flex-wrap justify-center gap-[50px] mt-[22px] md:mt-[17px] lg:mt-[40px] mb-[60px]">
                <!-- Карточка 1 -->
                <div class="w-[300px] md:w-[700px] lg:w-[350px] bg-[#202020] p-0 rounded-[20px] shadow-lg overflow-hidden">
                    <img src="<?php the_field("service_image_1");  ?>" alt="Service 1" class="w-full h-[235px] lg:h-auto object-cover">
                    <div class="p-6 text-left">
                        <h3 class="text-[20px] md:text-[32px] text-white font-mulish-700"><?php the_field("service_title_1"); ?></h3>
                        <p class="mt-2 text-[18px] md:text-[24px] text-white font-mulish-500"><?php the_field("service_text_1"); ?></p>
                    </div>
                </div>
                <!-- Карточка 2 -->
                <div class="w-[300px] md:w-[700px] lg:w-[350px] bg-[#202020] p-0 rounded-[20px] shadow-lg overflow-hidden">
                    <img src="<?php the_field("service_image_2");  ?>" alt="Service 2" class="w-full h-[235px] lg:h-auto object-cover">
                    <div class="p-6 text-left">
                        <h3 class="text-[20px] md:text-[32px] font-semibold text-white font-mulish-700"><?php the_field("service_title_2"); ?></h3>
                        <p class="text-[18px] md:text-[24px] text-white mt-2 font-mulish-500"><?php the_field("service_text_2"); ?></p>
                    </div>
                </div>
                <!-- Карточка 3 -->
                <div class="w-[300px] md:w-[700px] lg:w-[350px] bg-[#202020] p-0 rounded-[20px] shadow-lg overflow-hidden">
                    <img src="<?php the_field("service_image_3");  ?>" alt="Service 3" class="w-full h-[235px] lg:h-auto object-cover">
                    <div class="p-6 text-left">
                        <h3 class="text-[20px] md:text-[32px] font-semibold text-white font-mulish-700"><?php the_field("service_title_3"); ?></h3>
                        <p class="text-[18px] md:text-[24px] mt-2 text-white font-mulish-500"><?php the_field("service_text_3"); ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
  </section>



<!-- Benefits Section -->
<section class="flex justify-center w-full bg-[#141414]">
    <!-- Container -->
    <div class="w-[320px] md:w-[768px] lg:w-[1240px] bg-center bg-cover px-6">
        
        <!-- Headlines -->
        <div class="text-center lg:mt-[60px]">
            <h2 class="text-[13px] md:text-[20px] font-mulish-700 text-white"><?php the_field("advantages_title"); ?></h2>
            <p class="font-mulish-700 text-[24px] md:text-[60px] lg:text-[64px] text-white"><?php the_field("advantages_subtitle"); ?></p>
        </div>

        <!-- Block with icons -->
        <div class="block lg:grid lg:grid-cols-2 gap-[50px] mt-[40px] mb-[40px]">

            <!-- First block -->
            <div class="flex items-center gap-[8px] md:gap-[28px] my-[10px]">
                <img src="<?php echo get_template_directory_uri(); ?>/img/icon1.png" alt="Icon 1" class="w-[50px] h-[50px] md:w-[150px] md:h-[150px] ">
                <div>
                    <h3 class="font-mulish-700 text-[18px] md:text-[40px] text-white"><?php the_field("advantage_title_1"); ?></h3>
                    <p class="font-mulish-500 text-[13px] md:text-[24px] text-white"><?php the_field("advantage_text_1"); ?></p>
                </div>
            </div>

            <!-- Second block -->
            <div class="flex items-center gap-[8px] md:gap-[28px] my-[10px]">
                <img src="<?php echo get_template_directory_uri(); ?>/img/icon2.png" alt="Icon 2" class="w-[50px] h-[50px] md:w-[150px] md:h-[150px]">
                <div>
                    <h3 class="font-mulish-700 text-[18px] md:text-[40px] text-white whitespace-nowrap"><?php the_field("advantage_title_2"); ?></h3>
                    <p class="font-mulish-500 text-[13px] md:text-[24px] text-white"><?php the_field("advantage_text_2"); ?></p>
                </div>
            </div>

            <!-- Third block -->
            <div class="flex items-center gap-[8px] md:gap-[28px] my-[10px]">
                <img src="<?php echo get_template_directory_uri(); ?>/img/icon3.png" alt="Icon 3" class="w-[50px] h-[50px] md:w-[150px] md:h-[150px]">
                <div>
                    <h3 class="font-mulish-700 text-[18px] md:text-[40px] text-white whitespace-nowrap"><?php the_field("advantage_title_3"); ?></h3>
                    <p class="font-mulish-500 text-[13px] md:text-[24px] text-white"><?php the_field("advantage_text_3"); ?></p>
                </div>
            </div>

            <!-- Fourth block -->
            <div class="flex items-center gap-[8px] md:gap-[28px] my-[10px]">
                <img src="<?php echo get_template_directory_uri(); ?>/img/icon4.png" alt="Icon 4" class="w-[50px] h-[50px] md:w-[150px] md:h-[150px]">
                <div>
                    <h3 class="font-mulish-700 text-[18px] md:text-[40px] text-white"><?php the_field("advantage_title_4"); ?></h3>
                    <p class="font-mulish-500 text-[13px] md:text-[24px] text-white"><?php the_field("advantage_text_4"); ?></p>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- Services --> 
<section class="flex justify-center font-mulish-500 w-full bg-[#111111]">
    <div class="w-[320px] md:w-[768px] lg:w-[1240px]  flex flex-col items-center" id="PRICE">
        <h2 class="text-[24px] md:text-[60px] lg:text-[64px] font-mulish-700 font-bold text-white lg:mt-[60px]"><?php pll_e('Price <span class="text-[#D3FC32]">list</span>'); ?></h2>

        <!-- Subtitle -->
        <div class="mt-[16px] md:mt-[40px] lg:mt-[34px] bg-[#333333] text-[18px] md:text-[40px] px-6 py-2 w-fit h-fit rounded-[10px] md:rounded-[20px] flex items-center justify-center">
            <?php pll_e('Trainings'); ?>
        </div>

        <!-- List of services -->
		<?php if (have_rows('trainings_price_list')): ?>
        <div class="w-[320px] md:w-[768px] lg:w-[930px] mt-[8px] md:mt-[20px] lg:mt-[24px] text-white text-[40px] px-[10px]">
				<?php while (have_rows('trainings_price_list')): the_row(); ?>

			<!-- Service 3 -->
            <div class="border-b-2 border-[#D3FC32] mb-[40px]">
                <div class="flex justify-between font-mulish-500 text-[16px] md:text-[30px]">
                    <span><?php the_sub_field("service"); ?></span>
                    <span><?php the_sub_field("price"); ?></span>
                </div>
                <div>
                    <p class="font-mulish-500 text-[12px] md:text-[20px] text-[#9E9E9E] lg:mt-[10px]"><?php the_sub_field("service_description"); ?></p>
                </div>
            </div>
			<?php endwhile; ?>
			<?php endif; ?>
        </div>

        <!-- New subtitle -->
        <div class="mt-[26px] md:mt-[40px] lg:mt-[75px] bg-[#333333] text-[18px] md:text-[40px] px-6 py-2 w-fit h-fit rounded-[10px] md:rounded-[20px] flex items-center justify-center whitespace-nowrap">
            <?php pll_e('Diet plans'); ?>
        </div>

        <!-- New list of services -->
		<?php if (have_rows('Diet_plans_price_list')): ?>
        <div class="w-[320px] md:w-[768px] lg:w-[930px] text-white font-mulish-500 text-[40px] px-[10px]">
			<?php while (have_rows('Diet_plans_price_list')): the_row(); ?>
            <!-- Service 1 -->
            <div class="py-4 border-b-2 border-[#D3FC32] mb-[40px]">
                <div class="flex justify-between font-mulish-500 text-[16px] md:text-[30px]">
                    <span><?php the_sub_field("service"); ?></span>
                    <span><?php the_sub_field("price"); ?></span>
                </div>
                <div class="text-left md:w-[570px]">
                    <p class="font-mulish-500 text-[12px] md:text-[20px] text-[#9E9E9E]"><?php the_sub_field("service_description"); ?></p>
                </div>
            </div>
			<?php endwhile; ?>
			<?php endif; ?>
            
        </div>
    </div>
</section>


<!-- Contact me -->
<section class="flex justify-center px-4 md:px-[100px] w-full bg-[#161616]" id="CONTACTS">
    <div class="w-[320px] md:w-[768px] lg:w-[1240px] flex flex-col-reverse lg:flex-row gap-16 ">
      
      <!-- Левая часть (Форма) -->
      <div class="w-[320px] md:w-[768px] lg:w-1/2 font-mulish-700 px-4 lg:ml-[50px]">
  
        <!-- Заголовок DESKTOP -->
        <div class="hidden lg:block">
          <h2 class="text-[20px] font-bold mt-[75px]">
            <?php the_field("contacts_subtitle") ?>
          </h2>
          <p class="text-[40px] md:text-[64px] mt-[12px]">
            <?php the_field("contacts_title") ?>
          </p>
        </div>
  
        <!-- Форма -->
        <form action="<?php echo esc_url( admin_url('admin-post.php') ); ?>" method="POST" class="-mt-[40px] lg:mt-[24px] flex flex-col gap-4">
			<input type="hidden" name="action" value="send_custom_email">
          <div class="flex flex-col">
            <label class="text-lg mb-1"><?php pll_e('Full name'); ?></label>
            <input required type="text" name="your-name" placeholder="<?php pll_e('John Doe'); ?>"
              class="w-full lg:w-[500px] h-[40px] p-2 bg-[#333] text-white rounded-[20px] border border-[#161616] focus:outline-none focus:border-lime-400">
          </div>
  
          <div class="flex flex-col">
            <label class="text-lg mb-1"><?php pll_e('E-mail'); ?></label>
            <input required type="email" name="your-email" placeholder="<?php pll_e('example@gmail.com'); ?>"
              class="w-full lg:w-[500px] h-[40px] p-2 bg-[#333] rounded-[20px] border border-[#161616] focus:outline-none focus:border-lime-400">
          </div>
  
          <div class="flex flex-col">
            <label class="text-lg text-gray-300 mb-1"><?php pll_e('Your question'); ?></label>
            <textarea required name="your-question" placeholder="<?php pll_e('Write your question'); ?>"
              class="w-full lg:w-[500px] h-[160px] p-4 bg-[#333] text-white rounded-[20px] border border-[#161616] focus:outline-none focus:border-lime-400 resize-none"></textarea>
          </div>
          
          <div class="flex">
           <label class="flex items-start gap-3 text-sm text-gray-400">
  <input id="termsCheckbox" type="checkbox" class="w-4 h-4 mt-1 rounded border-gray-300 accent-lime-500 transition duration-150">
  <div class="flex-1">
		<?php the_field("contacts_checkbox_text") ?>
  </div>
</label>
          </div>
          
          <button
            id="submitButton"
            class="mt-4 mb-12 bg-[#D3FC32] text-black font-bold text-xl h-[40px] rounded-[20px] hover:opacity-80 transition w-[250px] w-full lg:w-[250px] mx-auto md:mx-0 block md:inline-block"
          >
            <?php pll_e('Submit'); ?>
          </button>
        </form>
      </div>
  
      <!-- Разделительная вертикальная линия -->
      <div class="hidden lg:block w-[4px] h-[487px] bg-[#D3FC32] rounded-full mt-[218px] mb-[60px]"></div>
  
      <!-- Правая часть (Карта и контакты) -->
      <div class="w-[320px] md:w-[768px] lg:w-1/2 flex flex-col gap-6 px-4">
  
        <!-- Заголовок только для MOBILE -->
        <div class="block lg:hidden mt-[40px] text-center font-mulish-700">
          <h2 class="text-[20px] font-bold">
            <?php the_field("contacts_subtitle") ?>
          </h2>
          <p class="text-[40px] mt-[12px]">
             <?php the_field("contacts_title") ?>
          </p>
        </div>
  
        <div class="mt-[24px] lg:mt-[218px] max-w-[400px] md:rounded-[40px] lg:rounded-[20px] md:max-w-none md:w-full h-[200px] bg-gray-700 rounded-lg overflow-hidden md:mx-auto lg:mx-0">
            <iframe
              src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2560.1510221515455!2d14.36050321252861!3d50.083459271405694!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x470b9573fa67d327%3A0xabd1ea9b02fae014!2sBeEvolution%20-%20Private%20fitness%20studio!5e0!3m2!1scz!2scz!4v1742059295871!5m2!1scz!2scz"
              width="100%"
              height="100%"
              style="border:0;"
              allowfullscreen=""
              loading="lazy"
              referrerpolicy="no-referrer-when-downgrade"
            ></iframe>
          </div>
  
        <!-- Контактная информация -->
        <div class="text-white text-lg md:text-xl">
          <div class="mb-[24px] flex items-start gap-2">
            <img src="<?php echo get_template_directory_uri(); ?>/img/location.svg" alt="Address Icon" class="w-[17px] h-[24px] md:w-[26px] md:h-[37px]">
            <div class="font-mulish-400 text-[16px] md:text-[24px]">
              <p>BeEvolution fitness Praha 6</p>
              <p>Bělohorská 210/131, 169 00 Praha 6-Břevnov</p>
            </div>
          </div>
          <div class="mb-[24px] flex items-center gap-2">
            <img src="<?php echo get_template_directory_uri(); ?>/img/tel.svg" alt="Phone Icon" class="w-[22px] h-[20px] md:w-[34px] md:h-[32px]">
            <span class="font-mulish-400 text-[16px] md:text-[24px]">+420 776 548 464</span>
            <a href="<?php the_field("instagram_link",$front_page_id) ?>" target="_blank" class="ml-auto md:mr-[30px] lg:float-right">
              <img src="<?php echo get_template_directory_uri(); ?>/img/inst.svg" alt="Instagram Icon" class="w-[25px] h-[25px] md:w-[38px] md:h-[38px]">
            </a>
          </div>
          <div class="mb-[24px] flex items-center gap-2">
            <img src="<?php echo get_template_directory_uri(); ?>/img/email.svg" alt="Email Icon" class="w-[25px] h-[20px] md:w-[37px] md:h-[30px]">
            <span class="font-mulish-400 text-[16px] md:text-[24px]">tomas.libal@outlook.cz</span>
            <a href="<?php the_field("facebook_link",$front_page_id) ?>" target="_blank" class="ml-auto md:mr-[30px] lg:float-right">
              <img src="<?php echo get_template_directory_uri(); ?>/img/fb.svg" alt="Facebook Icon" class="w-[25px] h-[25px] md:w-[35px] md:h-[35px]">
            </a>
          </div>
        </div>
      </div>
    </div>
  </section>
  

<!-- Slider -->
<section class="bg-[#1A1A1A] h-auto">
  <div class="w-[320px] md:pt-[57px] md:w-[768px] lg:w-[1240px] mx-auto">
    <!-- Заголовок секции -->
    <h2 class="hidden md:block font-mulish-700  text-[64px] font-bold text-center text-white mb-[12px] lg:mb-[40px]"><?php the_field("gallery_title") ?></h2>

    <!-- Slider main container -->
    <div class="swiper relative pb-[45px] w-[300px] h-auto md:h-auto md:w-[768px] lg:w-[1240px]">
        <!-- Additional required wrapper -->
		<?php if (have_rows('gallery_images')): ?>
        <div class="swiper-wrapper mt-10 md:mt-0">
          <!-- Slides -->
			<?php while (have_rows('gallery_images')): the_row(); ?>
          <div class="swiper-slide flex justify-center"> 
            <img src="<?php the_sub_field("image"); ?>" alt="" class="rounded-[20px] h-[200px] w-[300px] md:h-[250px] md:w-[330px] lg:h-[300px] lg:w-[400px]">
          </div>
			<?php endwhile; ?>
			<?php endif; ?>

        </div>
      
        <!-- Pagination -->
        <div class="swiper-pagination pb-[10px]"></div>
    
      </div>
    </div>      
      
      
</section>
<?php get_footer() ?>

  


<?php wp_footer(); ?>
<script src="../js/swiper-bundle.min.js"></script>
<script src="../js/swiper.js"></script>
<script src="../js/easy-toggle-state.min.js"></script>
<script src="../js/test.js"></script>
</body>
</html>