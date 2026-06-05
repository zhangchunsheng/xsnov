<div class="section3 inner mt30">
<h3>最新更新</h3>
<table>
<tbody>
<?php 
$args = array(
'posts_per_page' => 20,      // 显示多少条
'orderby' => 'date',         // 时间排序
'order' => 'desc',           // 降序（递减，由大到小）    
'ignore_sticky_posts' => 1	,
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
<?php endwhile; wp_reset_query(); ?>
</tbody>
</table>
</div>