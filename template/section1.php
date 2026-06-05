<div class="section1 inner mt30">
<h3>编辑推荐</h3>
<ul>
<?php 
$page_id = get_queried_object();
$tjxs = get_field('tj-xs',$page_id);
if( $tjxs ): ?><?php foreach( $tjxs as $key=> $value ): ?>
<li>
<div class="book-img">
<a href="<?php echo get_term_link( $value ); ?>"  target="_blank"><img src="<?php if( get_field('image', $value) ): ?><?php echo get_template_directory_uri(); ?>/timthumb.php?src=<?php the_field('image', $value); ?>&h=100&w=80&zc=1" alt="<?php echo $value->name; ?><?php else :?><?php bloginfo('template_url');?>/images/1.jpg<?php endif;?>"></a>
</div>
<div class="book-info">
<h2><a href="<?php echo get_term_link( $value ); ?>"  target="_blank" title="<?php echo $value->name; ?>"><?php echo $value->name; ?></a></h2>
<p><?php the_field('info', $value); ?></p>
<div class="book-meta">
<span class="author"><i class="fa fa-user"></i><?php  $author = get_field('author',$value);  echo $author[display_name]?></span>
<span class="type"><?php  $type = get_field('type',$value); echo $type[0]->name;?></span>
</div>
</div>
</li>
<?php endforeach; ?>
<?php else:?>
<?php endif; ?>
</ul>
</div>