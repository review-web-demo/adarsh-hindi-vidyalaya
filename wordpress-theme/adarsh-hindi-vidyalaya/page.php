<?php
/**
 * Standard WordPress Page Template
 *
 * @package Adarsh_Hindi_Vidyalaya
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<main class="py-12 sm:py-16 bg-white min-h-[60vh]">
	<div class="max-w-4xl mx-auto px-4 sm:px-6">
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<article <?php post_class( 'bg-[#F8FAFF] p-6 sm:p-10 rounded-3xl border border-blue-100 shadow-sm space-y-4 reveal' ); ?>>
				<h1 class="heading-font text-2xl sm:text-4xl font-black text-blue-950"><?php the_title(); ?></h1>
				<div class="text-sm sm:text-base text-slate-700 leading-relaxed space-y-4">
					<?php the_content(); ?>
				</div>
			</article>
		<?php endwhile; ?>
	</div>
</main>

<?php
get_footer();
