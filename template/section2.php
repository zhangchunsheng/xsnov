<?php $xslx = get_field('xs-lx',$page_id);if( $xslx ): ?>
<div class="section2 inner mt30">
<?php foreach( $xslx as $key=> $value ): //var_dump($value);?>
<div class="type">
<h3><a href="<?php echo get_term_link( $value ); ?>" target="_blank"><?php echo $value->name; ?></a></h3>
<ul>
<?php 
$args = array( 'categories' => $value->term_id); 
$categories = get_category_tags($args);
foreach( $categories as $key=> $value ): 
?>
<?php if( $key==0 ){?>
<li class="top">
<div class="book-img">
<a href="<?php echo get_term_link( $value ); ?>"  target="_blank"><img src="<?php if( get_field('image', $value) ): ?><?php echo get_template_directory_uri(); ?>/timthumb.php?src=<?php the_field('image', $value); ?>&h=100&w=80&zc=1" alt="<?php echo $value->name; ?><?php else :?><?php bloginfo('template_url');?>/images/1.jpg<?php endif;?>" alt="<?php echo $value->name; ?>"></a>
</div>
<div class="book-info">
<h2><a href="<?php echo get_term_link( $value ); ?>"  target="_blank" title="<?php echo $value->name; ?>"><?php echo $value->name; ?></a></h2>
<p><?php the_field('info', $value); ?></p>
</div>
</li>
<?php }  elseif( $key >0 && $key<5 ) { ?>
<li class="btm"><a href="<?php echo get_term_link( $value ); ?>"><?php echo $value->name; ?></a></li>
<?php } else{ ?>
<?php };?>
<?php endforeach; ?>
</ul>
</div>
<?php endforeach; ?>
</div>
<?php else:?>
<?php endif; ?>