<?php
/**
 * The template for displaying Archive pages
 */

get_header(); 

?>

<div class="title gradient">
	<div class="title-column">
		<h1><?php print get_the_archive_title() ?></h1>
		<div class="line yellow"></div>
	</div>
</div>


<div class="posts-container white">
	<div class="posts-list">
		<?php while ( have_posts() ) : the_post(); ?>
		<div class="entry">
			<a href="<?php the_permalink(); ?>"><?php the_post_thumbnail(); ?></a>
			<h4><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h4>
		</div><?php
		endwhile; ?>
	</div>
</div>
<?php 

pagination();

get_footer();

?>