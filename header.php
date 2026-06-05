<!DOCTYPE html>
<html id="doc">
<head>
<link rel="icon" href="<?php the_field('fav','option')?>" type="image/x-icon" />
<link rel="shortcut icon" href="<?php the_field('fav','option')?>" type="image/x-icon" />
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">  
<meta http-equiv="Cache-Control" content="no-transform" /> 
<meta http-equiv="Cache-Control" content="no-siteapp" />
<meta name="applicable-device" content="pc,mobile">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<?php get_template_part( 'content/seo' ); ?>
<?php wp_head(); ?>
<!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
<!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
<!--[if lt IE 9]>
<script src="http://cdn.bootcss.com/html5shiv/3.7.2/html5shiv.min.js"></script>
<script src="http://cdn.bootcss.com/respond.js/1.4.2/respond.min.js"></script>
<![endif]-->
</head>
<body <?php body_class(); ?>>
<header id="header">
<div class="header-top mt20 mb20">
<div class="container">
<div class="header-logo pull-left">
<?php $page_id = get_queried_object(); if ( is_front_page() ) { ?><h1  style="text-indent:-99999px;height:0;"><?php the_field('keywords',$page_id);?></h1><?php } ?>
<?php if( get_field('logo','option') ): ?>
<a title="<?php bloginfo('description')?>" class="logo-url" href="<?php bloginfo('url')?>">
<img src="<?php the_field('logo','option'); ?>" alt="<?php bloginfo('name')?>"  title="<?php bloginfo('name')?>"/>
</a>
<?php else : ?>
<a title="<?php bloginfo('description')?>" class="logo-url" href="<?php bloginfo('url')?>">
<img src="<?php bloginfo('template_url'); ?>/images/logo.png" alt="<?php bloginfo('name')?>" title="<?php bloginfo('name')?>"/>
</a>
<?php endif; ?>
</div>
<div class="search-box pull-right hidden-xs">
<form method="get" action="<?php bloginfo('url'); ?>" >
<input type="text" name="s" class="text" autocomplete="off"  placeholder="输入搜索内容">
<button class="btn-search"> <i class="fa fa-search"></i></button>
</form>
</div>
<div class="button visible-xs-block">
<div class="menu-toggle">
<span></span>
</div>
</div>
</div>
</div>
<div class="header-menu">
<?php wp_nav_menu( array( 'theme_location' => 'main-nav', 'menu_class' => 'container', 'container'=>'','fallback_cb' => 'default_menu',) ); ?>
</div>
</header>