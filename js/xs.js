jQuery(document).ready(function($) {
			 if ($(window).width() > 768) {	
	$('.header-menu-con li').hover(function() {
			  $(this).children('ul').show();
        },
        function() {
			$(this).children('ul').hide();
        });
	 }


$('#header .button').on('click', function() {
			if ($(this).toggleClass('active').hasClass('active')) {
				$('.header-menu').addClass('active');
			} else {
				$('.header-menu').removeClass('active');
			}
		});
});

