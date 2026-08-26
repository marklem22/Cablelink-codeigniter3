<script type="text/javascript">
$(function(){

  $('.panel-title').click( function() {
    $(this).css('color', 'grey');
      if ($(this).hasClass('collapsed')) {
        $('.panel-title').not(this).each(function(){
          $(this).css('color', 'grey');
        });
        $(this).css('color', '#0046b0');
      }
  });

  $('.link').click(function(e){
    e.preventDefault();
    var content = $(this).attr('rel');
    $('.active').removeClass('active');
    $(this).addClass('active');
    $('.content').hide();
    $('#'+content).show();
    $('.hidden').removeClass('hidden');
    $(this).parents('li').addClass('active');
});


  // $('.onlinepayment').on('click',function(){
  // 	$('.onlinepayment').removeClass('hidden');
  //   $('.onlinepayment').addClass('active');
  //   $('.otherpaymentcenter').removeClass('active');
  //   $('.otherpaymentcenter').addClass('hidden');
  //   $('.digitalpartners').addClass('hidden');
  //   $('.digitalpartners').removeClass('active');
  //   $('.overthecounter').addClass('hidden');
  //   $('.overthecounter').removeClass('active');
    
  // });

  // $('.otherpaymentcenter').on('click',function(){
  // 	$('.otherpaymentcenter').removeClass('hidden');
  //   $('.otherpaymentcenter').addClass('active');
  // 	$('.onlinepayment').addClass('hidden');
  //   $('.onlinepayment').removeClass('active');
  //   $('.digitalpartners').addClass('hidden');
  //   $('.digitalpartners').removeClass('active');
  //   $('.overthecounter').addClass('hidden');
  //   $('.overthecounter').removeClass('active');
  // });

  // $('.digitalpartners').on('click',function(){
  // 	$('.otherpaymentcenter').addClass('hidden');
  //   $('.otherpaymentcenter').removeClass('active');
  // 	$('.onlinepayment').addClass('hidden');
  //   $('.onlinepayment').removeClass('active');
  //   $('.digitalpartners').addClass('active');
  //   $('.digitalpartners').removeClass('hidden');
  //   $('.overthecounter').addClass('hidden');
  //   $('.overthecounter').removeClass('active');
    
  // });


  // $('.overthecounter').on('click',function(){
  //   $('.overthecounter').removeClass('hidden');
  //   $('.overthecounter').addClass('active');
  // 	$('.onlinepayment').addClass('hidden');
  //   $('.onlinepayment').removeClass('active');
  //   $('.digitalpartners').addClass('hidden');
  //   $('.digitalpartners').removeClass('active');
  //   $('.otherpaymentcenter').addClass('hidden');
  //   $('.otherpaymentcenter').removeClass('active');
  // });

});

</script>