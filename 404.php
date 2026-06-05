<?php get_header(); ?>
<Section id="main">
<div class="container">
<div class="section3 inner mt30">
<table>
<tbody>
<?php 
 $paged = get_query_var( 'paged' ) ? get_query_var( 'paged' ) : 1;
$args = array(
'paged' => $paged,
'orderby' => 'date',         // 时间排序
'order' => 'desc',           // 降序（递减，由大到小）    
);
query_posts($args); while (have_posts()) : the_post();?>
<tr>
<td class="hidden-xs"><a class="type" href="javascript:">「<?php  $post_tags = wp_get_post_tags($post->ID);$tag = $post_tags[0];$type = get_field('type',$tag );if( $type  ): ;?>
<?php foreach( $type as $term ):?><?php echo $term->name; ?><?php endforeach; ?><?php endif; ?>」</a></td>
<td class="hidden-xs"><a href="<?php $tags = get_the_terms( get_the_ID(), 'post_tag');if ($tags){echo get_term_link($tags[0]->term_taxonomy_id);}?>"  target="_blank"><?php $tag = get_the_tags(); if ($tag) {$tag = $tag[0]; echo $tag->name;}?></a></td>
<td><a class="chapter" href="<?php the_permalink() ?>" target="_blank"><?php the_title();?></a></td>
<td class="hidden-xs"><a class="writer" href="javascript:"><?php  $author = get_field('author',$tag);  echo $author[display_name];?></a></td>
<td><em class="time"><?php the_time('Y-n-j / G:i:s'); ?></em></td>
</tr>
<?php endwhile;  wp_reset_query();?>
</tbody>
</table>
<div class="page-nav mt20"><?php if(function_exists('wpdx_paging_nav')) wpdx_paging_nav();wp_reset_query();  ?></div>
</div>
</div>
</section>
<?php get_footer(); ?>