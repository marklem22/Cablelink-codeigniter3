<div class="panel panel-default">
    <div class="panel-body">
    	<?php
			$elems=array(
				array(
					'name'			=>'first_name',
					'class'			=>'form-control input-sm',
					'id'			=>'first-name',
					'value'			=>$first_name,		
					'placeholder'	=>'Your First Name'
				),
				array(
					'name'			=>'middle_name',
					'class'			=>'form-control input-sm',
					'id'			=>'middle-name',
					'value'			=>$middle_name,	
					'placeholder'	=>'Your Middle Name'
				),
				array(
					'name'			=>'last_name',
					'class'			=>'form-control input-sm',
					'id'			=>'last-name',
					'value'			=>$last_name,	
					'placeholder'	=>'Your Last Name'
				),
				array(
					'name'			=>'gender',
					'class'			=>'form-control input-sm',
					'id'			=>'gender',
					'selected'		=>$gender
				),
				array(
					'name'			=>'address',
					'class'			=>'form-control input-sm',
					'id'			=>'address',
					'value'			=>$address,	
					'placeholder'	=>'Your Address',
					'rows'			=>'2'
				),
				array(
					'name'			=>'mobile',
					'class'			=>'form-control input-sm',
					'id'			=>'mobile',
					'value'			=>$mobile,	
					'placeholder'	=>'e.g. 0900 000 0000',
				),
				array(
					'name'			=>'telephone',
					'class'			=>'form-control input-sm',
					'id'			=>'telephone',
					'value'			=>$telephone,	
					'placeholder'	=>'e.g. +63 000 0000',
				)
			);
			
			foreach($elems as $value) {
				echo '<div class="form-group">'.PHP_EOL;
				if($value['name']=='gender'){
					echo form_dropdown($value,array(''=>'','male'=>'Male','female'=>'Female'));
				}elseif($value['name']=='address'){
					echo form_textarea($value);
				}else{
					echo form_input($value);
				}
				echo '<span class="help-block '.$value['id'].'"></span>'.PHP_EOL; 
				echo '<span class="form-control-feedback '.$value['id'].' ten"></span>'.PHP_EOL;
				echo '</div>'.PHP_EOL;
			}
		?>    
	</div>
</div>