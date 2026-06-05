<?php get_header();  
$page_id = get_queried_object();
$current_id = get_queried_object_id();  
?>
<h1  style="text-indent:-99999px;height:0;"><?php the_field('keywords',$page_id);?></h1>
<Section id="main">
<div class="container">
<div class="section1 inner mt30">
<h3><?php single_tag_title();?></h3>
<ul>
<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
<li>
<div class="book-img">
<a href="<?php $tags = get_the_terms( get_the_ID(), 'post_tag');if ($tags){echo get_term_link($tags[0]->term_taxonomy_id);}?>"  target="_blank">
<img src="
<?php $post_tags = wp_get_post_tags($post->ID);
$tag = $post_tags[0];if( get_field('image',$tag) ): ?>
<?php echo get_template_directory_uri(); ?>/timthumb.php?src=<?php 
$post_tags = wp_get_post_tags($post->ID);
$tag = $post_tags[0];
the_field('image',$tag); ?>&h=100&w=80&zc=1 <?php else :?><?php bloginfo('template_url');?>/images/1.jpg<?php endif;?>"></a>
</div>
<div class="book-info">
<h2><a href="<?php $tags = get_the_terms( get_the_ID(), 'post_tag');if ($tags){echo get_term_link($tags[0]->term_taxonomy_id);}?>"  target="_blank"><?php $tag = get_the_tags(); if ($tag) {$tag = $tag[0]; echo $tag->name;}?></a></h2>
<p><?php  the_field('info',$tag); ?></p>
<div class="book-meta">
<span class="author"><i class="fa fa-user"></i><?php  $author = get_field('author',$tag);  echo $author[display_name];?></span>
<span class="type"><?php single_tag_title();?></span>
</div>
</div>
</li>
<?php endwhile; endif;?>
</ul>
<div class="page-nav mt20"><?php if(function_exists('wpdx_paging_nav')) wpdx_paging_nav();wp_reset_query();  ?></div>
</div>
<?php get_template_part( 'template/section3' ); ?>
</div>
</section>
<?php get_footer(); ?>