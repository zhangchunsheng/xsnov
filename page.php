<?php get_header(); ?>
<Section id="main">
<div class="container">
<div class="content inner mt30">
<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
<div class="single-header">
<h1 class="mb10"><?php the_title();?></h1>
</div>
<div class="page-content">
<?php the_content();?> 
</div>
<?php endwhile;  endif;?>
</div>
</div>
</section>
<?php get_footer(); ?>