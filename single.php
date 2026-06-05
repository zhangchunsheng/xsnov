<?php get_header(); ?>
<Section id="main" class="singe-bg">
<div class="container">
<div class="content">
<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
<article>
<div class="single-header">
<h1><?php the_title(); ?></h1>
<div class="single-meta">
<span class="cate"><?php _e('小说名','xs')?>：<a href="<?php $tags = get_the_terms( get_the_ID(), 'post_tag');if ($tags){echo get_term_link($tags[0]->term_taxonomy_id);}?>"  target="_blank"><?php $tag = get_the_tags(); if ($tag) {$tag = $tag[0]; echo $tag->name;}?></a></span>
<span class="time"><?php _e('时间','xs')?>：<?php the_time('Y-n-j / G:i:s'); ?></span>
<span class="author"><?php _e('作者','xs')?>：<?php the_author(); ?></span>
<span class="num"><?php _e('字数','xs')?>：<?php echo count_words()?></span>
</div>
</div>
<div class="entry-content">
<?php the_content();?> 
</div>
</article>
<nav class="nav-single" class="clearfix">
<?php
$prev_post = get_previous_post(true,'','post_tag');
if (!empty( $prev_post )): ?>
  <a title="<?php echo $prev_post->post_title; ?>" href="<?php echo get_permalink( $prev_post->ID ); ?>" rel="prev">上一章</a><span>|</span>
  <?php  else:?>
  <a class="none"> 上一章</a>
<?php endif; ?>
<?php $tag = get_the_terms( get_the_ID(), 'post_tag');echo '<a href="'.get_term_link($tag[0]->term_taxonomy_id).'">'."目录".'</a>';?><span>|</span>
<?php
$next_post = get_next_post(true,'','post_tag');
if (!empty( $next_post )): ?>
  <a title="<?php echo $next_post->post_title; ?>" href="<?php echo get_permalink( $next_post->ID ); ?>" rel="next">下一章</a>
    <?php else:?>
  <a class="none"> 下一章</a>
<?php endif; ?>

</nav>
<?php endwhile;  endif;?>
</div>
</div>
</section>
<?php wp_footer(); ?>