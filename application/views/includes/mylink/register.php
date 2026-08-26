<form class="register-form active" data-form="register" id="register-form">
    <div class="form-group text-center">
         <input type="text" name="reg-accountname" data-toggle="popover" data-content="" class="form-control input-register" placeholder="Account Name" />
         <span class="help-block"></span>
    </div>
    <div class="row">
        <div class="col-sm-6">
            <div class="form-group text-center">
                <input type="text" name="reg-accountno" data-toggle="popover" data-content="" class="form-control input-register" placeholder="Account Number" maxlength="9" />
                <span class="help-block"></span>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group text-center">
                <input type="text" name="reg-contactno" data-toggle="popover" data-content="" class="form-control input-register" placeholder="Contact Number" />
                <span class="help-block"></span>
            </div>
        </div>
    </div>
    <div class="form-group text-center">
        <input type="text" name="reg-email" data-toggle="popover" data-content="" class="form-control input-register" placeholder="Email address" />
        <span class="help-block"></span>
    </div>
    <div class="form-group text-center">
        <input type="password" name="reg-password" data-toggle="popover" data-content="" class="form-control input-register" placeholder="Password" />
        <span class="help-block"></span>
    </div>
    <div class="form-group text-center">
        <input type="password" name="reg-retpassword" data-toggle="popover" data-content="" class="form-control input-register" placeholder="Re-type Password" />
        <span class="help-block"></span>
    </div>
    <div class="form-group">
        <label class="checkbox-inline">
            <input type="checkbox" name="reg-agreement" data-toggle="popover" data-content="" />
            <span style="font-weight:normal">I agree to the Terms and Condition and Privacy Policy of Cablelink</span>
        </label>
        <span class="help-block"></span>
    </div>
     <div class="form-group" style="text-align:center">
        <button type="submit" class="btn btn-blue btn-register" style="width:180px">Register</button>
    </div>
    <div class="form-group" style="text-align:center;">
    	<a class="text-center" href="<?php echo base_url().'resendemail' ?>">Resend verification email</a>
    </div>
</form>