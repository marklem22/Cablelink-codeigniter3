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



});

</script>