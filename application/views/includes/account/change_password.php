<div class="panel panel-default">
	<div class="panel-heading">
    	<span class="icon-info-sign text-info"></span>
        Before you can change your password, please enter your current password
    </div>
    <div class="panel-body">
    	<?php
			$elems=array(
				array(
					'name'	=>'password',
					'class'	=>'form-control input-sm',
					'id'	=>'current-pass',
					'label'	=>'Your current password'
				),
				array(
					'name'	=>'new_password',
					'class'	=>'form-control input-sm',
					'id'	=>'new-pass',
					'label'	=>'New password'
				),
				array(
					'name'	=>'confirm_password',
					'class'	=>'form-control input-sm',
					'id'	=>'confirm-new-pass',
					'label'	=>'Confirm new password'
				)
			);
			
			foreach($elems as $value) {
				if($value['name']=='new_password'){
					echo '<hr>';
				}
				echo '<div class="form-group">'.PHP_EOL;
				echo form_label($value['label'],'your '.$value['name']).PHP_EOL;
				echo form_password($value).PHP_EOL;
				echo '<span class="help-block '.$value['id'].'"></span>'.PHP_EOL; 
				echo '<span class="form-control-feedback '.$value['id'].' ten"></span>'.PHP_EOL;
				echo '</div>'.PHP_EOL;
			}

		?>    
        </div>
</div>