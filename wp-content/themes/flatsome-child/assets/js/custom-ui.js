jQuery(function($){
  const cta = $('.hq-sticky-cta');
  $(window).on('scroll',function(){
    $(this).scrollTop()>200?cta.fadeIn():cta.fadeOut();
  }).trigger('scroll');
});
