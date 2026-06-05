<?php 
/**
 * Template Name: 首页
 * 作者：小兽
 */
get_header(); ?>
<section id="main">
<div class="container">
<?php get_template_part( 'template/section1' ); ?>
<?php get_template_part( 'template/section2' ); ?>
<?php get_template_part( 'template/section3' ); ?>
</div>
</section>
<?php get_footer();?>