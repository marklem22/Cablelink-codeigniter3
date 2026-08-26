<script>
//$.noConflict();
$(document).ready(function(){
displaytable();

//------------------for selecting data to update--------------------  
    $(document).on('click','.glyphicon-wrench', function(){
        //alert("success");
        var rownum = this.id;
        $("#hid").val(rownum);
        $("#name").val($("#name-"+rownum).text());
        $("#title").val($("#title-"+rownum).text());
        $("#body").val($("#body-"+rownum).text());
        $("#linktarget").val($("#link-"+rownum).text());
        $("#mobileimg").val($("#home-"+rownum).text());
        $("#desktopimg").val($("#small-"+rownum).text());


    });
//------------------for selecting data to update-------------------- 

//------------------for selecting data to Delete-------------------- 
    $(document).on('click','.glyphicon-trash', function(){
        var del_no = confirm("Are you sure you want to delete this?")
        if (del_no==false){
        }else{
            var id_del= this.id;
            //alert(id_del);
            $.ajax({
                type: 'ajax',
                method: 'get',
                async: false,
                url: '<?php echo  base_url() ?>chighlight/delete_highlight_data',
                data: {id:id_del},
                dataType: 'json',
                success: function(output){
                    if(output== true){
                        var tempval = $('#sel1').val();
                        displaytable(tempval);
                        $('#highlight-form').trigger("reset");
                        $('#sel1').val(tempval);
                    }
                }
            });
        }
    });
//------------------for selecting data to Delete-------------------- 

//------------------for cancel selection-------------------- 
$('#btn_cancel').click(function(){
    var tempval = $('#sel1').val();
    displaytable(tempval);
    $('#highlight-form').trigger("reset");
    $('#sel1').val(tempval);
}); 
//------------------for cancel selection-------------------- 

//------------------for selecting Hiden and displayed---------------
    function displaytable(){
            $.ajax({
                type: 'ajax',
                method: 'get',
                url: '<?php echo  base_url() ?>chighlight/get_highlight_data',
                //data:{selected: selected},
                async: false,
                dataType: 'json',
                success: function(data){
                    //console.log(data);
                    var html ='';
                    var i;
                    for(i=0; i<data.length; i++){
                        html +='<tr class="tbody">'+
                                        '<td id="name-'+data[i].ID+'" class="md-td"  style="width: 75px" title="'+data[i].name+'">'+data[i].name+'</td>'+
                                        '<td id="title-'+data[i].ID+'" class="md-td" style="width: 75px" title="'+data[i].title+'">'+data[i].title+'</td>'+
                                        '<td id="body-'+data[i].ID+'"  class="md-td" style="width: 100px" title="'+data[i].body+'">'+data[i].body+'</td>'+
                                        '<td id="home-'+data[i].ID+'" class="md-td"  style="width: 90px" title="'+data[i].img_home+'">'+data[i].img_home+'</td>'+
                                        '<td id="small-'+data[i].ID+'" class="md-td" style="width: 90px" title="'+data[i].img_sm+'">'+data[i].img_sm+'</td>'+
                                        '<td id="link-'+data[i].ID+'" class="md-td" style="width: 100px" title="'+data[i].highlight_link+'">'+data[i].highlight_link+'</td>'+
                                        '<td class="md-td edidel">'+
                                        '<div id="'+data[i].ID+'" class="glyphicon glyphicon-wrench" style="color: #1a75ff;" title="Edit"></div>'+
                                        '&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp'+
                                        '<div id="'+data[i].ID+'" class="glyphicon glyphicon-trash" style="color: #ff1a1a;" title="Delete"></div></td>'+
                                        '<!--Hidden td-->'+
                                        '<!--Hidin td-->'+
                                '</tr>';
                    }
                    $('#showdata').html(html);
                },
                error: function(){
                    alert('Could not get Data from Database');
                }
            });
        //});
    }
//------------------for selecting Hiden and displayed---------------

//-----------------------for uploading file-------------------------
    $("form#highlight-form").submit(function(e){
        e.preventDefault();
        //alert('nik');
        var datafromform = new FormData($(this)[0]);

        $.ajax({
            url: '<?php echo base_url().'chighlight/upload_now' ?>',
            type: 'POST',
            data: datafromform,
            mimeType: "multipart/form-data",
            async: true,
            cache: false,
            contentType: false,
            processData: false,
            success: function(html){
                var obj = $.parseJSON(html);
                //alert(html);
                $.each(obj, function(key,value){
                  //alert(key+'-'+value);
                    //alert(key);
                    var elem=$("[name='"+ key +"']");// get every element using name
                    if(!value){
                        //alert(html);
                    }else{
                        //alert(key);
                        $('#'+key).addClass('has-error has-feedback');//add these classes
                        $('#'+key).attr('data-content',value);
                    }

                    if(key==='save_update' && value===true){
                        var tempval = $('#sel1').val();
                        displaytable(tempval);
                        alert('Successfuly added');
                        $('#highlight-form').trigger("reset");
                        $('#sel1').val(tempval);
                    }
                    if(key==='save_update' && value===false){
                        var tempval = $('#sel1').val();
                        displaytable(tempval);
                        alert('Success updated ');
                        $('#highlight-form').trigger("reset");
                        $('#sel1').val(tempval);
                    }

                });
                //alert(obj);
            }, complete: function(){
                //displaytable($('#sel1').val());
                //var hiddis = $('#sel1').val();
                //alert('hiddis');
                //displaytable(1);
            }
        });
    });
   //-----------------------------------form/input controls--------------------------------//
   $('[data-toggle="popover"]').popover({ trigger: 'focus',placement: 'auto', delay: {show: 100, hide: 100}});
   $(document).on('input','[data-content]', function(){
        $(this).removeClass('has-error').removeClass('has-feedback');
        $(this).attr('data-content',null);
        $(this).popover('hide');
   });
  $('[type="file"]').change(function(){
       // alert('#'+this.id' ~ [type="text"]');
        $(this).siblings().removeClass('has-error').removeClass('has-feedback');
        $(this).siblings().attr('data-content',null);
        $(this).siblings().popover('hide');
   });
//-----------------------for uploading file-------------------------
});
</script>