<?php
/**
 * Main Index Fallback Template
 *
 * @package Adarsh_Hindi_Vidyalaya
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( is_home() || is_front_page() ) {
	get_template_part( 'front-page' );
	return;
}

get_header();
?>

<main class="py-12 sm:py-16 bg-white min-h-[60vh]">
	<div class="max-w-4xl mx-auto px-4 sm:px-6 space-y-8">
		<?php if ( have_posts() ) : ?>
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<article <?php post_class( 'bg-[#F8FAFF] p-6 sm:p-8 rounded-3xl border border-blue-100 shadow-sm space-y-3 reveal' ); ?>>
					<h2 class="heading-font text-2xl font-black text-blue-950">
						<a href="<?php the_permalink(); ?>" class="hover:text-blue-700 transition"><?php the_title(); ?></a>
					</h2>
					<div class="text-sm text-slate-600 leading-relaxed space-y-3">
						<?php the_content(); ?>
					</div>
				</article>
			<?php endwhile; ?>
		<?php else : ?>
			<p class="text-center text-slate-600">No content found.</p>
		<?php endif; ?>
	</div>
</main>

<?php
get_footer();
