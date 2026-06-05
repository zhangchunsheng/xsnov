<?php get_header();  
$page_id = get_queried_object();
$current_id = get_queried_object_id();  
 ?>
<Section id="main">
<div class="container">
<div class="book-main inner mt30">
<div class="book-img">
<img src="
<?php if( get_field('image',$page_id) ): ?><?php echo get_template_directory_uri(); ?>/timthumb.php?src=<?php the_field('image',$page_id); ?>&h=240&w=180&zc=1 <?php else :?><?php bloginfo('template_url');?>/images/1.jpg<?php endif;?>">
</div>
<div class="book-info">
<h1><?php single_cat_title(); ?> <em><?php  $author = get_field('author',$page_id);  echo $author[display_name]?> 著</em></h1>
<div class="tag-box mb10">
<?php  
$type = get_field('type',$page_id );if( $type  ): ;?>
<?php foreach( $type as $term ):?>
<a  href="<?php echo get_term_link( $term ); ?>"><?php echo $term->name; ?></a>
<?php endforeach; ?><?php endif; ?>
</div>
<div class="total">
<span><?php the_field('number',$page_id); ?></span><em>万字</em><i>|</i>
<span><?php echo fa_get_tax_views();?></span><em>总点击</em>
</div>
<div class="intro"><?php the_field('info',$page_id); ?></div>
<div class="btn1">
<?php 
$args = array(
'tag_id'   =>$current_id,
'posts_per_page' => 1,      // 显示多少条
'orderby' => 'date',         // 时间排序
'order' => 'asc',           // 降序（递减，由大到小）    
);
query_posts($args); ?>
<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
<a class="green-btn" href="<?php the_permalink(); ?>">免费试读</a>
<?php endwhile;endif;  wp_reset_query();?>
<?php 
$args = array(
'tag_id'   =>$current_id,
'posts_per_page' => 1,      // 显示多少条
'orderby' => 'date',         // 时间排序
'order' => 'desc',           // 降序（递减，由大到小）    
);
query_posts($args); ?>
<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
<a class="green-btn" href="<?php the_permalink(); ?>">最近更新</a>
<?php endwhile;endif;  wp_reset_query();?>
</div>
</div>
</div>

<div class="book-nav mt10">
<ul>
<li class="act"><a class="lang" href="javascript:">目录<i><span id="Count"></span></i></a></li>
</ul>
</div>
<div class="book-catalog inner mt20">
<h3>
正文卷<em>·</em>共<?php echo get_category($page_id)->count;?>章</h3>
<ul>
<?php 
$args = array(
'tag_id'   =>$current_id,
'posts_per_page' => 10000,      // 显示多少条
'orderby' => 'date',         // 时间排序
'order' => 'desc',           // 降序（递减，由大到小）    
);
query_posts($args); ?>
<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
<li id="post-<?php the_ID(); ?>" <?php post_class(); ?>><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></li>
<?php endwhile; endif;?>
<ul>
</div>
</div>
</section>
<?php get_footer(); ?>