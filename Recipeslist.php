<?php
/*
Template Name: Recipe list
*/ ?>
<!DOCTYPE html>
<html lang="cz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TomFitness</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.google.com/share?selection.family=IBM+Plex+Sans|Mulish:ital,wght@0,200..1000;1,200..1000" rel="stylesheet">
    <link href="https://fonts.google.com/share?selection.family=IBM+Plex+Sans|Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900|Mulish:ital,wght@0,200..1000;1,200..1000" rel="stylesheet">
	<?php wp_head(); ?>
</head>
<body class="bg-[#111111] text-white">
    <?php get_header(); ?>
    
	<?php
$current_lang = pll_current_language(); 
$args = array(
    'post_type'      => 'post', 
    'posts_per_page' => 10,
    'orderby'        => 'date',
    'order'          => 'DESC',
    'lang'           => $current_lang, 
);
$query = new WP_Query($args);
?>
    

    <section class="mt-[20px] lg:mt-[40px]">
        <div class="w-full max-w-[320px] md:max-w-[768px] lg:max-w-[1240px] mx-auto flex justify-center grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-x-[20px] gap-y-[20px]">
			<?php
if ($query->have_posts()) :
    while ($query->have_posts()) : $query->the_post(); ?>
            <!-- Card 1 -->
            <div class="w-full h-[510px] bg-[#1D1D1D] rounded-[20px] overflow-hidden flex flex-col">
                <img src="<?php the_field("recipe_image", get_the_ID()) ?>" alt="" class="w-full h-[250px] block rounded-[20px]">
                <div class="p-4 flex-grow">
                    <h3 class="text-[24px] text-white mt-[14px]"><?php the_title(); ?></h3>
                    <p class="font-inter-400 text-[18px] mt-[10px] text-white">
                        <?php the_field("recipe_short_description", get_the_ID()) ?></p>
                </div>
                <div class="flex justify-between items-center mt-auto mb-[17px] ml-[17px]">
                    <div class="flex items-center text-white font-inter-400 text-[16px] pb-[11px] md:pb-[17px]">
                        <img src="<?php echo get_template_directory_uri(); ?>/img/time.png" alt="Clock" class="w-6 h-6 mr-2"> <?php the_field("recipe_time", get_the_ID()) ?>
                    </div>
                    <a href="<?php echo get_permalink(); ?>" class="text-[18px] flex items-center mr-[8px] md:mr-[14px] pb-[8px] md:pb-[14px] font-inter-400">
                        <?php pll_e('Read more') ?>
                        <img src="<?php echo get_template_directory_uri(); ?>/img/arrow.svg" alt="" class="pb-[15px]">
                    </a>
                </div>
            </div>
    
			    <?php endwhile;
    wp_reset_postdata();
endif;
?>

        </div>
    </section>
    
<?php get_footer(); ?>
<?php wp_footer(); ?>
    
    <script src="../js/test.js"></script>
</body>
</html>