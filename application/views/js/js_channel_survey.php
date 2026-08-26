<!--<script type="text/javascript" src="<?php echo base_url()?>/assets/PDFObject-master/pdfobject.js"></script>-->
<!--<script type="text/javascript" src="<?php echo base_url()?>/assets/zmagnifier/zmagnifier.js"></script>-->

<script>

function clickGenre(genre2){
		// try {	

		// 	// document.querySelectorAll("div").forEach(div => { //query all div tag
		// 	//     if (window.getComputedStyle(div).display === "table-row-group") {
		// 	//         div.style.display = "none"; // Hide the div
		// 	// 		console.log("Hiding div:", div);
		// 	//     }
		// 	// });

		// 	$("#fav_genre").val(genre2);

		// 	let getTargetID = showHideChannels(genre2);
		// 	if (getTargetID !== '') {
		// 		var element = document.getElementById(getTargetID);
		// 		if (element.style.display === 'none' || element.style.display === '') {
		// 			element.style.display = 'table-row-group';
		// 		} else {
		// 			element.style.display = 'none';
		// 		}
		// 	}

		// } catch (error) {
		//     console.error("An error occurred:", error);
		//     alert("An error occurred: " + error.message);
		// }

		//----------------------------------------------------------------------------------------
		// Select the element
		// const element = document.querySelector('label[for="fav_genre"]');
		const element = document.getElementById('target1');
		// Scroll to the element
		element.scrollIntoView({ behavior: 'smooth', block: 'center' });

		// Apply the border and border radius styles
		element.style.border = '1px solid #67a0f5';
		element.style.borderRadius = '8px'; // Adjust border radius as needed
		element.style.padding = '4px'; // Optional: Add padding to make the border more visible

		// Remove the border after a few seconds
		setTimeout(() => {
			element.style.border = 'none'; // Remove border
			element.style.borderRadius = '0'; // Reset border radius
		}, 3000); // 3 seconds delay
}

document.getElementById('account_no').addEventListener('input', function (e) {
	  this.value = this.value.slice(0, 9); //
});

function showHideChannels(getGenre){
		// this is where the channels listing shows 
		setTimeout(function() {
			// JsAjax('showGenreChannels', 'path=self;data=?&Genre=' + getGenre);
			showGenreChannels(getGenre);
		},100);

		var targetId;
		switch(getGenre) {
			case 'MOVIE': targetId = 'loadChannels1'; break;
			case 'LOCAL': targetId = 'loadChannels2'; break;
			case 'GENERAL ENTERTAINMENT': targetId = 'loadChannels3'; break;
			case 'NEWS': targetId = 'loadChannels4'; break;
			case 'LIFESTYLE': targetId = 'loadChannels5'; break;
			case 'DOCUMENTARIES': targetId = 'loadChannels6'; break;
			case 'SPORTS': targetId = 'loadChannels7'; break;
			case 'RELIGIOUS': targetId = 'loadChannels8'; break;
			case 'KIDS': targetId = 'loadChannels9'; break;
			case 'MUSIC': targetId = 'loadChannels10'; break;
			case 'INTERNATIONAL': targetId = 'loadChannels11'; break;
			default: targetId = ''; break;
		}
		return targetId;
	}


function showGenreChannels(genre){

	var channels = new Array(); 

	if(genre == 'MOVIE'){
		channels = [
     		"14 CINEMO!",
     		"33 TVN MOVIES PINOY",
			"34 STUDIO UNIVERSAL",
     		"39 HITS MOVIES",
     		"44 TMC",
     		"46 HBO",
     		"47 TAP MOVIES",
     		"48 TAP ACTION FLIX",
     		"49 THRILL",
     		"51 VIVA CINEMA",
     		"52 PBO",
     		"53 CINEMA ONE",
     		"101 SOLARFLIX",
     		"223 CCM",
     		"224 LOTUS MACAU SD",
     		"301 CINEMAWORLD HD",
     		// "302 LOTUS MACAU SD",
     		"303 HBO HD",
			"311 LOTUS MACAU HD"
    	];
		channelGenre = 'loadChannels1';

	}else if(genre == 'LOCAL'){
		channels = [
      		"2 ALL TV",
      		"4 RH TV",
      		"5 DZME RADYO TV",
      		"6 PTV 4",
      		"7 TELERADYO SERBISYO",
      		"8 KAPAMILYA CHANNEL",
      		"9 JEEPNEY TV",
      		"10 TV 5",
      		"11 ONE PH",
      		"12 GMA 7",
      		"13 GTV",
      		"15 IBC 13",
      		"16 ONE SPORTS",
      		"17 NET 25",
      		"59 CLS HUB",
      		"99 UNTV-37",
      		"102 RJ TV",
      		"103 RP TV",
      		"104 A2Z",
      		"213 ONE MEDIA NETWORK",
      		"350 RPTV HD"
    	];
		channelGenre = 'loadChannels2';

	}else if(genre == 'GENERAL ENTERTAINMENT'){
		channels = [
     		"30 WARNER TV",
     		"31 KIX",
     		"32 LIFETIME",
     		"35 TVN PREMIER",
     		"36 ROCK ACTION",
     		"37 ROCK ENTERTAINMENT",
     		"38 AXN",
     		"45 HITS",
     		"50 TAP TV",
     		// "56 TAP EDGE",
			"71 HALLYPOP",
			"230 TAP EDGE",
     		"313 HITS HD",
     		"355 WARNER TV HD"
    	];
		channelGenre = 'loadChannels3';

	}else if(genre == 'NEWS'){
		channels = [
      		"18 ANC",
      		"19 CNN",
      		"20 BBC WORLD",
      		"21 CHANNEL NEWS ASIA",
      		"22 BLOOMBERG",
      		// "71 CGTN NEWS",
      		// "73 DW",
      		"106 EURO NEWS",
			"203 CGTN NEWS",
      		"240 TRT WORLD",
      		"241 ALJAZEERA",
      		"242 ABP NEWS",
      		"249 WION"
   		];		
		channelGenre = 'loadChannels4';

	}else if(genre == 'LIFESTYLE'){
		channels = [
      		"27 METRO CHANNEL",
      		"28 HOME & GARDEN TV", //TV/HGTV
      		"29 ASIAN FOOD NETWORK", //NETWORK/AFN
      		"65 TLC",
      		"244 FASHION TV"
    	];					
		channelGenre = 'loadChannels5';

	}else if(genre == 'DOCUMENTARIES'){
		channels = [
      		"40 CRIME & INVESTIGATION",
      		"43 HISTORY CHANNEL",
      		"62 DISCOVERY ASIA",
      		"63 DISCOVERY CHANNEL",
      		"64 ANIMAL PLANET",
      		"314 CGTN DOCU HD",
      		"352 HISTORY HD"
    	];
		channelGenre = 'loadChannels6';

	}else if(genre == 'SPORTS'){
		channels = [
     		"55 EUROSPORT",
     		// "56 SETANTA SPORTS",
     		"57 MOTORVISION",
     		"58 SOLAR SPORTS",
     		"59 PINOY XTREME/KARERA",
     		"60 PREMIER SPORTS 1",
     		"215 TAP SPORTS",
     		"231 PREMIER FOOTBALL",
     		"235 PREMIER SPORTS 2"
    	];
		channelGenre = 'loadChannels7';

	}else if(genre == 'RELIGIOUS'){
		channels = [
     		"74 TV MARIA",
     		"75 EWTN",
     		"76 TBN",
     		"77 LIGHT TV",
     		"95 SMNI",
     		"96 INC TV"
    	];
		channelGenre = 'loadChannels8';

	}else if(genre == 'KIDS'){
		channels = [
      		"3 K CHANNEL",
      		"23 CARTOONITO",
      		"24 NICKELODEON",
      		"25 ZOOMOO",
      		"26 CARTOON NETWORK",
      		"212 NICK JR"
    	];
		channelGenre = 'loadChannels9';

	}else if(genre == 'MUSIC'){
		channels = [
      		"41 MYX",
      		"42 MTV 90S",
			// "71 HALLYPOP",
      		// "103 HALLYPOP",
      		"353 MTV LIVE HD",
    	];			
		channelGenre = 'loadChannels10';
		
	}else if(genre == 'INTERNATIONAL'){
		channels = [
     		"66 FRANCE 24",
     		"67 VOA",
     		"68 ABC AUSTRALIA",
     		"69 NHK WORLD",
     		"70 ARIRANG",
     		"72 YTN",
     		"73 DW",
     		"105 TV MONDE",
     		"243 BHOJPURI CINEMA",
     		"245 R PLUS GOLD",
     		"246 DHAMAKA MOVIES",
     		"247 MANORANJAN MOVIES",
     		"250 PHOENIX",
     		"251 XING KONG",
     		"252 HUNAN",
     		"253 CCTV 4",
     		"254 TVE",
     		"255 RAI ITALIA",
     		"321 NHK WORLD PREMIUM"
   		];	
		channelGenre = 'loadChannels11';
	}

		var html ='';

		for(i=0; i<channels.length; i++){

		var	text = channels[i];
		var strupper = text.toUpperCase(); 

		var imgCh = strupper+'.jpg';
		if(channels[i] == "59 PINOY XTREME/KARERA") imgCh = strupper.replaceAll("/", " ")+'.jpg';

		html +='<tr>'+
					'<td colspan="4" width="50%" height="20px" valign="Middle">'+
					'<label class="channel-label">&nbsp;&nbsp;&nbsp;<input type="checkbox" name="genre_channels[]" value="'+channels[i]+'" style="transform: scale(1.3);"> '+strupper+'</label>'+
					'</td>'+
			   '</tr>'+
			   '<tr>'+
			   		'<td>'+
			   	    '<img src="<?php echo base_url();?>assets/img/SurveyIMG/Channels IMG/'+genre+'/'+imgCh+'"  onerror="this.onerror=null; this.src=\'<?php echo base_url();?>assets/img/SurveyIMG/Channels IMG/'+genre+'/'+strupper+'.png\'" class="channel-pic" onclick="checkAbove(this)">'+
					'<br></td>'+
			   '</tr>';
		}
		$('#'+channelGenre+'').html(html);
}

function checkAbove(img){
	const prevRow = img.closest("tr").previousElementSibling;
	if (prevRow) {
    const checkbox = prevRow.querySelector('label input[type="checkbox"]');
    	if (checkbox) {
    	  checkbox.checked = !checkbox.checked; // toggle
    	}
 	}
}


function selectGenre(genre1) {
	 	try {

			// document.querySelectorAll("div").forEach(div => {
			//     if (window.getComputedStyle(div).display === "table-row-group") {
			//         div.style.display = "none"; // Hide the div
			// 		console.log("Hiding div:", div);
			//     }
			// });

				const allElements = document.querySelectorAll('div.genre-group'); 
				allElements.forEach(element => {
				const checkboxes = element.querySelectorAll('input[type="checkbox"]');
            	checkboxes.forEach(checkbox => {
                	checkbox.checked = false; 
            	});

				element.style.display = 'none'; 
			});

			let optionTarget = showHideChannels(genre1);
		
			if (optionTarget !== '') {
				// this is to justify it the tbody is already shown or not if not it will show
				var element = document.getElementById(optionTarget);
				// if (element.style.display === 'none' || element.style.display === '') {
					element.style.display = 'table-row-group';
				// }
			
			}
		} catch (error) {
		    console.error("An error occurred:", error);
		    alert("An error occurred: " + error.message);
		}
	}


	function scrollSelectedGenre(selectGenre) {
		// Map genres to their corresponding element IDs (uncomment if needed)
		// var genreMap = {
		//     "MOVIE": "labelMOVIE",
		//     "GENERAL ENTERTAINMENT": "labelGENERALENTERTAINMENT",
		//     "DOCUMENTARIES": "labelDOCUMENTARIES",
		//     "NEWS": "labelNEWS",
		//     "KIDS": "labelKIDS",
		//     "MUSIC": "labelMUSIC",
		//     "SPORTS": "labelSPORTS",
		//     "LOCAL": "labelLOCAL",
		//     "INTERNATIONAL": "labelINTERNATIONAL",
		//     "LIFESTYLE": "labelLIFESTYLE",
		//     "RELIGIOUS": "labelRELIGIOUS"
		// };
		// // Get the target element ID
		// var tbodyID = genreMap[selectGenre];

		var tbodyID = 'genre_channels_label';
		if (tbodyID) {
			const element = document.getElementById(tbodyID);
			if (element) {
				const targetPosition = element.getBoundingClientRect().top + window.pageYOffset - 100;
				const startPosition = window.pageYOffset;
				const distance = targetPosition - startPosition;
				const duration = 1000; // 1000ms = 1 second
				let startTime = null;

				function animation(currentTime) {
					if (!startTime) startTime = currentTime;
					const elapsedTime = currentTime - startTime;
					const progress = Math.min(elapsedTime / duration, 1); // Ensure progress is capped at 1
					const easeInOutQuad = progress < 0.5
						? 2 * progress * progress
						: -1 + (4 - 2 * progress) * progress; // Ease-in-out effect
					window.scrollTo(0, startPosition + (distance * easeInOutQuad));
					if (elapsedTime < duration) requestAnimationFrame(animation);
				}

				requestAnimationFrame(animation);

				// Optionally, you can also show the element if it's hidden
				element.style.display = 'table-row-group';
			}
		}
	}

	
	function clearOtherCheckboxes(selectedCheckbox) {
	  const checkboxes = document.querySelectorAll('input[name="has_watched_new_channels[]"]');
		
	  checkboxes.forEach(checkbox => {
	    if (checkbox !== selectedCheckbox) {
	      checkbox.checked = false;
	    }
	  });
	}

	function SatiScale(selected, ctpart){
		var html ='';
		var specifyTR = document.getElementById(ctpart);

		if((selected=="Studio Universal" || selected=="TVN Movies Pinoy" || selected=="TVN Premier") && !specifyTR ==true){
			const scale = document.getElementById("scale");
			scale.style.display="block";

			let sanitizedId = selected.replace(/ /g, "_");
			html +='<tr class="scale-check" id="'+ctpart+'">'+
						'<td width="50%" height="20px" valign="Middle">'+
							''+selected+''+
						'</td>'+
						'<td> <input type="radio" name="'+sanitizedId+'" value="1" class="custom-radio"> </td>'+
						'<td> <input type="radio" name="'+sanitizedId+'" value="2" class="custom-radio"> </td>'+
						'<td> <input type="radio" name="'+sanitizedId+'" value="3" class="custom-radio"> </td>'+
						'<td> <input type="radio" name="'+sanitizedId+'" value="4" class="custom-radio"> </td>'+
						'<td> <input type="radio" name="'+sanitizedId+'" value="5" class="custom-radio"> </td>'+
					'</tr>';
		
			$('#Satisfaction_scale').append(html);
			const unchk = document.getElementById('clear');
			unchk.checked = false;
		}else if(selected == "I haven’t watched any yet"){
			const scale = document.getElementById("scale");
			scale.style.display="none";
			$('#Satisfaction_scale').empty();
		}else{
			$('#'+ctpart+'').remove();
		}

	}

$(document).ready(function(){

	$("form#MainForm").submit(function(e){
	        e.preventDefault();
	        //alert('nik');
	        var datafromform = new FormData($(this)[0]);
	        $.ajax({
	            url: '<?php echo base_url().'Channel_survey/survey' ?>',
	            type: 'POST',
	            data: datafromform,
	            mimeType: "multipart/form-data",
	            async: true,
	            cache: false,
	            contentType: false,
	            processData: false,
	            success: function(html){
	            	//console.log(data);
	                var obj = $.parseJSON(html);
					$.each(obj, function(key,value){
					// console.log(key);
					// if(!value){
                    //     //alert(html);
                    // }else{
                    //     //alert(key);
                    //     $('#'+key).addClass('has-error has-feedback');//add these classes
                    //     $('#'+key).attr('data-content',value);
                    // }

					if(key==='success' && value===true){
						// alert("submission complete");
						window.location.href = '<?php echo base_url().'survey/success'; ?>';
					}
					if(key==='failed' && value===false){
						// alert("submission failed");
       					$("#FailedSubmitModal").modal("show");
						$("html, body").animate({ scrollTop: 0 }, "slow");
					}
					});
	            }, complete: function(){
	                //displaytable($('#sel1').val());
	                //var hiddis = $('#sel1').val();
	                //alert('hiddis');
	                //displaytable(1);
	            }
	        });
	    });

   //-----------------------------------form/input controls--------------------------------//
//    $('[data-toggle="popover"]').popover({ trigger: 'focus',placement: 'auto', delay: {show: 100, hide: 100}});
//    $(document).on('input','[data-content]', function(){
//         $(this).removeClass('has-error').removeClass('has-feedback');
//         $(this).attr('data-content',null);
//         $(this).popover('hide');
//    });
//   $('[type="file"]').change(function(){
//        // alert('#'+this.id' ~ [type="text"]');
//         $(this).siblings().removeClass('has-error').removeClass('has-feedback');
//         $(this).siblings().attr('data-content',null);
//         $(this).siblings().popover('hide');
//    });
    //-----------------------------------form/input controls--------------------------------//
});
</script>
