<div style="font-size:14px;font-family:AvantGarde-Md-BT , Fallback, sans-serif; margin:20px 0">
    <p class="sub-title-career"><img src="<?php echo base_url().'assets/img/careers/qualifications.png' ?>" />  Qualifications</p>
    <ul>
    	<li><?php echo $career['gender'] ?></li>
        <!--<li><?php //echo $career['age'] ?></li>-->
        <li><?php echo $career['course'] ?></li>
        <?php echo $career['experience']? '<li>'.$career['experience'].'</li>': NULL ?>
    </ul>
    <hr />
    <p class="sub-title-career"><img src="<?php echo base_url().'assets/img/careers/job_description.png' ?>" /> Job Description</p>
    <ul>
    <?php foreach($details as $detail): ?>
      <li><?php echo $detail['detail'] ?></li>
    <?php endforeach; ?>
    </ul>
    <hr />
    <p class="sub-title-career"><img src="<?php echo base_url().'assets/img/careers/company_snapshot.png' ?>" /> Company Snapshot</p>
    <div class="row">
    	<div class="col-md-4 col-lg-3">
        	<ul>
            	<li>
                	<strong>Industry</strong>
                    <p>Entertainment/Media</p>
                </li>
                <li>
                	<strong>Company Size</strong>
                    <p>200-500 Employees</p>
                </li>
                <li>
                	<strong>Dress Code</strong>
                    <p>Office Attire</p>
                </li>
            </ul>
        </div>
        <div class="col-md-4 col-lg-3">
        	<ul>
            	<li>
                	<strong>Spoken Language</strong>
                    <p>Tagalog and English</p>
                </li>
                <li>
                	<strong>Working Hours</strong>
                    <p>Monday - Saturday 8:AM to 5:00PM</p>
                </li>
                <li>
                	<strong>Benefits</strong>
                    <p>Mandatory Benefits</p>
                </li>
            </ul>
        </div>
        <div class="col-md-4 col-lg-6"></div>
    </div>
    <hr />
    <p class="sub-title-career"><img src="<?php echo base_url().'assets/img/careers/company_overview.png' ?>" /> Company Overview</p>
    <ul>
        <li>
            <strong>Cablelink</strong> is one of the fastest growing Cable Television and Broadband Cable Internet service providers in the country today.
            	It's Cable Television operations in Metro Manila is handled by CABLE LINK & HOLDINGS CORPORATION (CLHC), the surviving corporation in the
            	merger of eight (8) Cable TV Companies in the major citiesand municipalities in southern Metro Manila. From Las Piñas City, where it started
            	its operation in 1995, it has expanded its network to Parañaque City (1996), Muntinlupa City (1997), Bacoor, Cavite (1999), Taguig (2002), Imus,
            	Cavite (2002) and Quezon City (2009).
        </li>
    </ul>
    <hr />
    <p class="sub-title-career"><img src="<?php echo base_url().'assets/img/careers/join_us.png' ?>" /> Why join us?</p>
    <ul>
        <li>
            <strong>Cablelink Mission and Vision</strong> 
            <p>is to be a leader in providing quality products and services in the fields of communications, information technology and entertainment to 
            	the communities we serve.</p>
            <p>It is our commitment to reach and continuously serve the urban as well as the rural communities by delivering and providing the best quality
            	products and services to meet the demand and satisfy the needs of our valued customers at an affordable rate as our modest contribution to their
            	social, spiritual, educational and economical development.</p>
        </li>
    </ul>
</div>