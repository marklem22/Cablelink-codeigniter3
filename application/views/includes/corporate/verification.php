<div class="container-container success">
	<div class="thank-container text-center">
        <h2>Enter OTP: <?php echo $this->session->userdata('otp'); ?></h2>
        <form id="OTP" >
            <input type="text" name="otp" placeholder="Enter OTP">
            <button type="submit">Verify</button>
        </form>
    </div>
</div>