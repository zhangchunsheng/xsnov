<section id="footer" class="mt30">
<?php if ( is_front_page() ) { ?>
<div class="friend-link container">
<em>友情链接</em>
<?php wp_list_bookmarks('title_li=&categorize=0&before=&after='); ?></div>
<?php } ?>
<div class="footer-menu  text-center">
<?php wp_nav_menu( array( 'theme_location' => 'foot-nav', 'menu_class' => 'footer-menu-con', 'container'=>'','fallback_cb' => 'default_menu',) ); ?>
</div>
<div class="copy-right text-center">
<p>Copyright © <?php the_time('Y');?> <?php bloginfo('url');?> All Rights Reserved 版权所有 <?php bloginfo('name');?></p>
<p><?php bloginfo('name');?> <a target="_blank" href="http://www.miibeian.gov.cn/" rel="nofollow"><?php the_field('btm-icp','option') ?></a>&nbsp;<a href="<?php bloginfo("url");?>/sitemap.xml" target="_blank"><?php _e('网站地图','xs')?></a><?php the_field('tjgj','option') ?></p>
<p><?php the_field('footer-info','option') ?></p>
<div class="wechat mt10">
<img src="<?php if( get_field('wechat','option') ): ?>
<?php the_field('wechat','option');?><?php else :?>
<?php bloginfo('template_url');?>/images/wechat.png
<?php endif;?>" alt="<?php bloginfo('name');?>微信扫一扫" title="<?php bloginfo('name');?>微信扫一扫">
</div>
<p class="mt10">欢迎关注我的公众号 / 阅读更多</p>
</div>
</section>
<?php wp_footer(); ?>
<script>
(function(){
    var bp = document.createElement('script');
    var curProtocol = window.location.protocol.split(':')[0];
    if (curProtocol === 'https') {
        bp.src = 'https://zz.bdstatic.com/linksubmit/push.js';
    }
    else {
        bp.src = 'http://push.zhanzhang.baidu.com/push.js';
    }
    var s = document.getElementsByTagName("script")[0];
    s.parentNode.insertBefore(bp, s);
})();
</script>
</body>
</html>