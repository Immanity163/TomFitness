<!DOCTYPE html>
<html lang="<?php echo pll_current_language() ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TomFitness</title>
    <script src="https://cdn.tailwindcss.com"></script>
	<?php wp_head(); ?>
</head>
<body class="bg-[#111111] text-white">
    
  <?php get_header(); ?>

    <section class="w-[320px] md:w-[768px] lg:w-[1240px] text-white pt-[30px] pb-[50px] mx-auto">
        <div class="W-full md:w-[768px] lg:w-[1240px] relative h-auto overflow-auto">
        
            <!-- Card -->
            <div class="w-[300px] mx-[10px] mb-[12px] md:mb-[20px] md:w-[700px] lg:w-[600px] md:ml-[22px] md:mr-[46px] lg:ml-[20px] bg-[#202020] rounded-[40px] lg:float-right">
                <!-- Img -->
                <div class="w-full">
                    <img src="<?php the_field("recipe_image"); ?>" alt="Recipe image" class="w-full h-auto object-contain rounded-t-[40px]">
                </div>
            
                <!-- Frame -->
                <div class="p-4">
                    <div>
                        <h2 class="text-[24px] font-inter-400 md:text-[32px] -mx-2"><?php the_title(); ?></h2>
                        <p class="text-[16px] font-inter-400 md:text-[32px] -mx-2 mt-[8px] md:mt-[24px]"><?php pll_e("Protein") ?>: <?php the_field("protein"); ?>g</p>
                        <p class="text-[16px] font-inter-400 md:text-[32px] -mx-2 mt-[8px] md:mt-[24px]"><?php pll_e("Carbohydrates") ?>: <?php the_field("carbs"); ?>g</p>
                        <p class="text-[16px] font-inter-400 md:text-[32px] -mx-2 mt-[8px] md:mt-[24px] flex justify-between"><span><?php pll_e("Fats") ?>: <?php the_field("fats"); ?>g</span><span><?php the_field("servings"); ?> <?php pll_e("servings") ?></span></p>
                    </div>
                </div>
            
                <!-- Ingredient -->
				<?php if ( have_rows('ingredients') ): ?>
                <ul class="mt-0 w-full rounded-b-[20px] md:rounded-b-[40px] overflow-hidden">
					<?php while ( have_rows('ingredients') ): the_row(); ?>
                    <li class="custom-li font-inter-400 py-[6px] pl-[10px] text-[16px] md:text-[28px] h-[30px] md:h-[50px] flex items-center before:content-[''] before:inline-block before:w-[8px] before:h-[8px] md:before:w-[10px] md:before:h-[10px] before:bg-[#D3FC32] before:rounded-full before:mr-[8px] odd:bg-[#151515] even:bg-[#1D1D1D]"><?php the_sub_field("ingredient"); ?> - <?php the_sub_field("amount"); ?>
                  </li>
				<?php endwhile; ?>
                </ul>
				<?php endif; ?>
            </div>

            <!-- Text -->
            <div class="clear-left mx-[10px] lg:clear-none lg:mr-[46px] md:mr-[10px]">
                <p class="font-mulish-400 text-[14px] md:text-[24px]"><?php the_field("recipe_text"); ?></p>
            </div>
        </div>
    </section>

<?php get_footer(); ?>
<?php wp_footer(); ?>
</body>
</html>