<!--<script type="text/javascript" src="<?php echo base_url()?>/assets/PDFObject-master/pdfobject.js"></script>-->
<!--<script type="text/javascript" src="<?php echo base_url()?>/assets/zmagnifier/zmagnifier.js"></script>-->
<script>
// $(document).ready(function(){ // this is commented to make other functions usable outside of this function.

// /!*Pointer*/" "/!*get_top_channels('+test+')*/" 
// search this 2 code above and uncomment to make the genre clickable and show top channel and for viewing all rated channels in that genre 
let pieChart;
let pieChart1;
let barChart;
let barChart1;
let barChart2;
let barChart3;
let barChart4;

let TotalSurvey;
let PopularChannels = [];
let OtherGenresWatched = [];
let ProgramRecommendations = [];
let ViewersAge = [];
let MostWatchedGenre = [];
let Participants = [];

//new add
let HWPD = [];
let SWCH = [];
let ViewerRecommendation= [];
let NewChannelsWatched = [];

display_chart();
get_others_genres_watched();
get_program_recommendations();
get_viewer_age_range();
get_total_survey();
popular_channel_byGenre();	
get_survey_participants();
get_viewer_HWPD();
get_viewer_SWVC();
get_viewer_recommendation();
get_new_channels_watched();

$('#sel1').change(function(){
	var data = this.value;
	popular_channel_byGenre(data);
	// console.log(data);
});	

function Reload(){
	display_chart();
	get_total_survey();
	popular_channel_byGenre();	
	get_survey_participants();
	get_others_genres_watched();
	get_viewer_age_range();
	get_program_recommendations();
	get_viewer_HWPD();
	get_viewer_SWVC();
	get_viewer_recommendation();
	get_new_channels_watched();
}

// $("#view").on("click",function(e){
// 	var data = this.value;
// 	get_detailed_info(data);
// });


function get_total_survey()
{
	var datefrom = $("#datefrom").val();
	var dateto   = $("#dateto").val();
	$.ajax({
		type: 'ajax',
		method:'get',
		url: '<?php echo base_url() ?>csurvey_report_new/get_total_survey',
		data:{datefrom: datefrom, dateto:dateto},
		async: false,
		dataType: 'json',
		success: function(data){
			// alert(data[0].program_recommendations);	
			// console.log(data);
			var html = '';
			html += '<p>Total surveys completed: <strong>'+data+'</strong></p>';
			$('#Submissions').html(html);
			TotalSurvey = data;
		},
        error: function(){
            alert('Could not get Data from Database');
        }
	});
}

function get_program_recommendations(){
	// alert(genre);
	var datefrom = $("#datefrom").val();
	var dateto   = $("#dateto").val();
	$.ajax({
		type: 'ajax',
		method:'get',
		url: '<?php echo base_url() ?>csurvey_report_new/get_program_recommendations',
		data:{datefrom: datefrom, dateto:dateto},
		async: false,
		dataType: 'json',
		success: function(data){
			// alert(data[0].program_recommendations);	
			// var html = '';
			var html = [];
			var i=0;
			ProgramRecommendations = data;
			for(i; i<data.length; i++){
				// html += '<li class="list-group-item">'+data[i].program_recommendations+'</li>';
				html.push('<li class="list-group-item">'+data[i].program_recommendations+'</li>');
			}
			setupPagination(html, 'programRecommendations', 'pagination3', 8);
			// $('#programRecommendations').html(html);
		},
        error: function(){
            alert('Could not get Data from Database');
        }
	});
}

function get_viewer_age_range(){
	// alert(genre);
	if (barChart) {
		barChart.destroy();
	}
	var datefrom = $("#datefrom").val();
	var dateto   = $("#dateto").val();
	$.ajax({
		type: 'ajax',
		method:'get',
		url: '<?php echo base_url() ?>csurvey_report_new/get_viewer_age_range',
		data:{datefrom: datefrom, dateto:dateto},
		async: false,
		dataType: 'json',
		success: function(data){
			// alert(data[0].program_recommendations);	
			var html = '';
			var i=0;
			let totalCount = data.reduce((sum, item) => sum + item.count, 0);
			const allAge = ["Ages 0-12", "Ages 13-28", "Ages 29-44", "Ages 45-60", "Ages 61-70"];
			var dataArray = [];			
			// alert(data);
			ViewersAge = data;
			for(i; i<data.length; i++){
				var votes = data[i].count;
				var percentage = votes / totalCount * 100; 
				var TopChannelsByAge ="'"+data[i].name+"'";
				html += '<li class="list-group-item Pointer" onclick="get_top_channels_byAge('+TopChannelsByAge+');"><strong>'+allAge[i]+' ('+data[i].name+'):</strong>'+percentage.toFixed(2)+'%</li>';
				// html += '<tr><td>'+data[i].viewer_age_range+'</td><td>'+percentage.toFixed(2)+'%</td></tr>';
				// getalldata(TopChannelsByAge);
				dataArray.push(percentage.toFixed(2));
			}
			$('#ageRange').html(html);
			//-----------bar chart---------------------//
			var ctxBar = document.getElementById('barChart').getContext('2d');
			barChart = new Chart(ctxBar, {
			  type: 'bar',
			  data: {
			    labels: allAge,
			    datasets: [{
			      label: 'percentage',
			      data: dataArray,
			      backgroundColor: '#36A2EB'
			    }]
			  },
			  options: {
			    responsive: true,
			    scales: {
			      yAxes: [{
			        ticks: {
			          beginAtZero: true,
			          max: 100
			        }
			      }]
			    }
			  }
			});
			//-----------bar chart---------------------//
		},
        error: function(){
            alert('Could not get Data from Database');
        }
	});
}

function get_viewer_HWPD(){
	// alert(genre);
	if (barChart1) {
		barChart1.destroy();
	}
	var datefrom = $("#datefrom").val();
	var dateto   = $("#dateto").val();
	$.ajax({
		type: 'ajax',
		method:'get',
		url: '<?php echo base_url() ?>csurvey_report_new/get_viewer_HWPD',
		data:{datefrom: datefrom, dateto:dateto},
		async: false,
		dataType: 'json',
		success: function(data){
			HWPD = data;
			// alert(data[0].program_recommendations);	
			var html = '';
			var i=0;
			let totalCount = data.reduce((sum, item) => sum + item.count, 0);
			const allAge = ["Less than 1 hour", "1–2 hours", "3–4 hours", "5–6 hours", "More than 6 hours"];
			var dataArray = [];			
			// alert(data);
			// ViewersAge = data;
			for(i; i<data.length; i++){
				var votes = data[i].count;
				var percentage = votes / totalCount * 100; 
				var TopChannelsByAge ="'"+data[i].name+"'";
				html += '<li class="list-group-item Pointer" onclick="get_top_channels_byAge('+TopChannelsByAge+');"><strong>'+allAge[i]+' ('+data[i].name+'):</strong>'+percentage.toFixed(2)+'%</li>';

				dataArray.push(percentage.toFixed(2));
			}
			$('#raw-dataWHPD').html(html);
			// //-----------bar chart---------------------//
			var ctxBar = document.getElementById('barChartHWPD').getContext('2d');
			barChart1 = new Chart(ctxBar, {
			  type: 'horizontalBar', //bar
			  data: {
			    labels: allAge,
			    datasets: [{
			      label: 'percentage',
			      data: dataArray,
			      backgroundColor: '#36A2EB'
			    }]
			  },
			  options: {
			    responsive: true,
			    scales: {
			      xAxes: [{//yAxes
			        ticks: {
			          beginAtZero: true,
			          max: 100
			        }
			      }]
			    }
			  }
			});
			//-----------bar chart---------------------//
		},
        error: function(){
            alert('Could not get Data from Database');
        }
	});
}


function get_viewer_SWVC(){
	// alert(genre);
	if (barChart2) {
		barChart2.destroy();
	}
	var datefrom = $("#datefrom").val();
	var dateto   = $("#dateto").val();
	$.ajax({
		type: 'ajax',
		method:'get',
		url: '<?php echo base_url() ?>csurvey_report_new/get_viewer_SWVC',
		data:{datefrom: datefrom, dateto:dateto},
		async: false,
		dataType: 'json',
		success: function(data){
			SWCH = data;
			// alert(data[0].program_recommendations);	
			var html = '';
			var i=0;
			let totalCount = data.reduce((sum, item) => sum + item.count, 0);
			const allAge = ["Very satisfied", "Satisfied", "Neutral", "Unsatisfied", "Very unsatisfied"];
			var dataArray = [];			
			// alert(data);
			// ViewersAge = data;
			for(i; i<data.length; i++){
				var votes = data[i].count;
				var percentage = votes / totalCount * 100; 
				var TopChannelsByAge ="'"+data[i].name+"'";
				html += '<li class="list-group-item Pointer" onclick="get_top_channels_byAge('+TopChannelsByAge+');"><strong>'+allAge[i]+' ('+data[i].name+'):</strong>'+percentage.toFixed(2)+'%</li>';

				dataArray.push(percentage.toFixed(2));
			}
			$('#raw-dataSWVC').html(html);
			// //-----------bar chart---------------------//
			var ctxBar = document.getElementById('barChartSWVC').getContext('2d');
			barChart2 = new Chart(ctxBar, {
			  type: 'horizontalBar', //bar
			  data: {
			    labels: allAge,
			    datasets: [{
			      label: 'percentage',
			      data: dataArray,
			      backgroundColor: '#36A2EB'
			    }]
			  },
			  options: {
			    responsive: true,
			    scales: {
			      xAxes: [{//yAxes
			        ticks: {
			          beginAtZero: true,
			          max: 100
			        }
			      }]
			    }
			  }
			});
			//-----------bar chart---------------------//
		},
        error: function(){
            alert('Could not get Data from Database');
        }
	});
}


function get_viewer_recommendation(){
	// alert(genre);
	if (barChart3) {
		barChart3.destroy();
	}
	var datefrom = $("#datefrom").val();
	var dateto   = $("#dateto").val();
	$.ajax({
		type: 'ajax',
		method:'get',
		url: '<?php echo base_url() ?>csurvey_report_new/get_viewer_recommendation',
		data:{datefrom: datefrom, dateto:dateto},
		async: false,
		dataType: 'json',
		success: function(data){
			ViewerRecommendation = data;
			// // alert(data[0].program_recommendations);	
			// var html = '';
			// var i=0;
			// let totalCount = data.reduce((sum, item) => sum + item.count, 0);
			// const allAge = ["Yes", "No"];
			// var dataArray = [];			
			// // alert(data);
			// // ViewersAge = data;
			// for(i; i<data.length; i++){
			// 	var votes = data[i].count;
			// 	var percentage = votes / totalCount * 100; 
			// 	// var TopChannelsByAge ="'"+data[i].name+"'";
			// 	// html += '<li class="list-group-item Pointer" onclick="get_top_channels_byAge('+TopChannelsByAge+');"><strong>'+allAge[i]+' ('+data[i].name+'):</strong>'+percentage.toFixed(2)+'%</li>';

			// 	dataArray.push(percentage.toFixed(2));
			// }
			// $('#ageRange').html(html);
			// //-----------bar chart---------------------//
			// var ctxBar = document.getElementById('barChartRecommended').getContext('2d');
			// barChart3 = new Chart(ctxBar, {
			//   type: 'horizontalBar', //bar
			//   data: {
			//     labels: allAge,
			//     datasets: [{
			//       label: 'percentage',
			//       data: dataArray,
			//       backgroundColor: '#36A2EB'
			//     }]
			//   },
			//   options: {
			//     responsive: true,
			//     scales: {
			//       xAxes: [{//yAxes
			//         ticks: {
			//           beginAtZero: true,
			//           max: 100
			//         }
			//       }]
			//     }
			//   }
			// });
			//-----------bar chart---------------------//
			//-----------pie chart---------------------//
				// console.log(data);
				const allGenres = ["Yes", "No",];
				// Create a map from submitted data
				var submittedData = {};
				data.labels.forEach((label, index) => {
				    submittedData[label] = {
				        count: data.counts[index],
				        color: data.colors[index]
				    };
				});
				let combined = allGenres.map(genre => ({
				    label: genre,
				    count: submittedData[genre] ? submittedData[genre].count : 0, // Set 0 if not found
				    color: submittedData[genre] ? submittedData[genre].color : "#CCCCCC" // Default gray color for missing ones
				}));
				// Sort the combined array based on `count` in descending order
				combined.sort((a, b) => b.count - a.count);
				// Extract sorted values back into the data object
				data.labels = combined.map(item => item.label);
				data.counts = combined.map(item => item.count);
				data.colors = combined.map(item => item.color);

				var ctxPie = document.getElementById("pieChart1").getContext("2d");

				pieChart1 = new Chart(ctxPie, {
					type: "pie",
					data: {
						labels: data['labels'] ,
						datasets: [{
							data: data['counts'] ,
							backgroundColor: data['colors']
						}]
					},
					options: {
						responsive: true,
						legend: { position: "bottom" }
					}
				});
			//-----------pie chart---------------------//
				const totalVotes = Object.values(data['counts']).reduce((sum, votes) => sum + votes, 0);
				// console.log(totalVotes);
				var html ='';	
				var i = 0;
				for(i=0; i<data['labels'].length; i++){
					var votes = data['counts'][i];
					var percentage = votes / totalVotes * 100; 
					var test ="'"+data['labels'][i]+"'";
					// html += '<li class="list-group-item"><span class="color-box" style="background-color:'+data['colors'][i]+'"></span><strong>'+data['labels'][i]+': </strong>'+percentage.toFixed(2)+'%</li>';
					html += '<tr><td class="/!*Pointer*/" onclick="/!*get_top_channels('+test+')*/"><span class="color-box" style="background-color:'+data['colors'][i]+'"></span><strong>'+data['labels'][i]+'</td></strong><td>'+votes+'</td><td>'+percentage.toFixed(2)+'%</td></tr>';
				}
				$('#raw-dataRecommended').html(html);
		},
        error: function(){
            alert('Could not get Data from Database');
        }
	});
}

// function getalldata(test){
// 	test1 = test.replace(/'/g,'');
// 	// console.log(test1);
// 	var datefrom = $("#datefrom").val();
// 	var dateto   = $("#dateto").val();
// 	$.ajax({
// 		type: 'ajax',
// 		method:'get',
// 		url: '<?php echo base_url() ?>csurvey_report_new/getalldata',
// 		data: {test: test, datefrom: datefrom, dateto:dateto},
// 		async: false,
// 		dataType: 'json',
// 		success: function(data){

// 		},
//         error: function(){
//             alert('Could not get Data from Database');
//         }
// 	});
// }

function get_others_genres_watched(){
	// alert(genre);
	var datefrom = $("#datefrom").val();
	var dateto   = $("#dateto").val();
	$.ajax({
		type: 'ajax',
		method:'get',
		url: '<?php echo base_url() ?>csurvey_report_new/get_others_genres_watched',
		data:{datefrom: datefrom, dateto:dateto},
		async: false,
		dataType: 'json',
		success: function(data){
			// console.log(data);
			// alert(data[0].channel);	
			var html = '';
			var i=0;
			let totalCount = data.reduce((sum, item) => sum + item.count, 0);
			OtherGenresWatched = data;
			for(i; i<data.length; i++){
				var votes = data[i].count;
				var percentage = votes / totalCount * 100; 
				// html += '<li class="list-group-item">'+data[i].other_genres+'</li>';
				html += '<tr><td>'+data[i].other_genres+'</td><td>'+percentage.toFixed(2)+'%</td></tr>';
			}
			$('#otherGenres').html(html);
		},
        error: function(){
            alert('Could not get Data from Database');
        }
	});
}

function get_new_channels_watched(){
	// alert(genre);
	var datefrom = $("#datefrom").val();
	var dateto   = $("#dateto").val();
	$.ajax({
		type: 'ajax',
		method:'get',
		url: '<?php echo base_url() ?>csurvey_report_new/get_new_channels_watched',
		data:{datefrom: datefrom, dateto:dateto},
		async: false,
		dataType: 'json',
		success: function(data){
			NewChannelsWatched = data;
			// console.log(data);
			// alert(data[0].channel);	
			var html = '';
			var i=0;
			let totalCount = data.reduce((sum, item) => sum + item.count, 0);
			// OtherGenresWatched = data;
			for(i; i<data.length; i++){
				var votes = data[i].count;
				var percentage = votes / totalCount * 100; 
				var view = "'"+data[i].other_genres+"'";
				var Ct = "'"+data[i].count+"'"; //or totalCount
				// html += '<li class="list-group-item">'+data[i].other_genres+'</li>';
				// html += '<tr><td>'+data[i].other_genres+'</td><td>'+percentage.toFixed(2)+'%</td><td><button class="btn btn-xs btn-primary"  onclick="get_scale_result('+view+','+Ct+');">View</button></td></tr>';
				if(data[i].other_genres != "I haven�t watched any yet"){
					html += '<tr><td>'+data[i].other_genres+'</td><td>'+percentage.toFixed(2)+'%</td><td><button class="btn btn-xs btn-primary"  onclick="get_scale_result('+view+','+Ct+');">View</button></td></tr>';
				}else{
					html += '<tr><td>'+data[i].other_genres+'</td><td>'+percentage.toFixed(2)+'%</td><td></td></tr>';
				}
			}
			$('#NewChannels').html(html);
		},
        error: function(){
            alert('Could not get Data from Database');
        }
	});
}

function popular_channel_byGenre(genre){
	// alert(genre);
	var datefrom = $("#datefrom").val();
	var dateto   = $("#dateto").val();
	$.ajax({
		type: 'ajax',
		method:'get',
		url: '<?php echo base_url() ?>csurvey_report_new/get_popular_channel_data',
		data: {genre: genre, datefrom: datefrom, dateto:dateto},
		async: false,
		dataType: 'json',
		success: function(data){
			// alert(data[0].channel);	
			// var html = '';
			$("#popularChannels").empty();
			var html = [];
			var i=0;
			let totalCount = data.reduce((sum, item) => sum + item.count, 0);
			if(data=='' || data == null){
				// html += '<tr><td colspan="3" style="text-align:center">No records found.</td></tr>';
				html.push('<tr><td colspan="3" style="text-align:center; border-bottom:0px;">No records found.</td></tr>');
			}
			PopularChannels = data;
			for(i; i<data.length; i++){
				var votes = data[i].count;
				var percentage = votes / totalCount * 100; 
				// if(i==0){
				// 	html += '<tr><td width="180px"><strong>'+data[i].genre+'</strong></td><td>'+data[i].channel+'</td><td>'+percentage.toFixed(2)+'%</td></tr>';
				// }else{
				// 	html += '<tr><td><strong>'+data[i].genre+'</strong></td><td>'+data[i].channel+'</td><td>'+percentage.toFixed(2)+'%</td></tr>';
				// }
				html.push('<tr><td width="200px"><strong>'+data[i].genre+'</strong></td><td>'+data[i].channel+'</td><td>'+percentage.toFixed(2)+'%</td></tr>');
			}
			// console.log(html);
			setupPagination(html, 'popularChannels', 'pagination2', 10);
			// $('#popularChannels').html(html);
		},
        error: function(){
            alert('Could not get Data from Database');
        }
	});
}

function get_survey_participants(){//genre
	// alert(genre);
	var datefrom = $("#datefrom").val();
	var dateto   = $("#dateto").val();
	$.ajax({
		type: 'ajax',
		method:'get',
		url: '<?php echo base_url() ?>csurvey_report_new/get_survey_participants',
		data:{datefrom: datefrom, dateto:dateto},// data: {genre: genre},
		async: false,
		dataType: 'json',
		success: function(data){
			// alert(data[0].channel);	
			Participants = data;
			var html = [];
			// var html = '';
			var i=0;
			for(i; i<data.length; i++){
				var participant = data[i].fullname;
				var fullename = participant.toUpperCase();
				// html += '<tr><td style="width:380px;">'+fullename+'</td><td>'+data[i].account_no+'</td><td><button class="btn btn-xs btn-primary"  onclick="get_detailed_info('+data[i].ID+')">View</button></td></tr>';
				html.push('<tr><td style="width:380px;">'+fullename+'</td><td>'+data[i].account_no+'</td><td><button class="btn btn-xs btn-primary"  onclick="get_detailed_info('+data[i].ID+')">View</button></td></tr>');
			}
			setupPagination(html, 'participants', 'pagination1', 10);
			// $('#participants').html(html);
		},
        error: function(){
            alert('Could not get Data from Database');
        }
	});
}



function display_chart(){
	if (pieChart) {
		pieChart.destroy();
	}
	var datefrom = $("#datefrom").val();
	var dateto   = $("#dateto").val();
		$.ajax({
			type: 'ajax',
			method:'get',
			url: '<?php echo base_url() ?>csurvey_report_new/get_survey_data',
			data:{datefrom: datefrom, dateto:dateto},
			async: false,
			dataType: 'json',
			success: function(data){
				MostWatchedGenre = data;
				// console.log(data);
				const allGenres = ["MOVIE", "GENERAL ENTERTAINMENT", "DOCUMENTARIES", "NEWS", "KIDS", "MUSIC", "SPORTS", "LOCAL", "INTERNATIONAL", "LIFESTYLE", "RELIGIOUS"];
				// Create a map from submitted data
				var submittedData = {};
				data.labels.forEach((label, index) => {
				    submittedData[label] = {
				        count: data.counts[index],
				        color: data.colors[index]
				    };
				});
				let combined = allGenres.map(genre => ({
				    label: genre,
				    count: submittedData[genre] ? submittedData[genre].count : 0, // Set 0 if not found
				    color: submittedData[genre] ? submittedData[genre].color : "#CCCCCC" // Default gray color for missing ones
				}));
				// Sort the combined array based on `count` in descending order
				combined.sort((a, b) => b.count - a.count);
				// Extract sorted values back into the data object
				data.labels = combined.map(item => item.label);
				data.counts = combined.map(item => item.count);
				data.colors = combined.map(item => item.color);

				var ctxPie = document.getElementById("pieChart").getContext("2d");

				pieChart = new Chart(ctxPie, {
					type: "pie",
					data: {
						labels: data['labels'] ,
						datasets: [{
							data: data['counts'] ,
							backgroundColor: data['colors']
						}]
					},
					options: {
						responsive: true,
						legend: { position: "bottom" }
					}
				});

				const totalVotes = Object.values(data['counts']).reduce((sum, votes) => sum + votes, 0);
				// console.log(totalVotes);
				var html ='';	
				var i = 0;
				for(i=0; i<data['labels'].length; i++){
					var votes = data['counts'][i];
					var percentage = votes / totalVotes * 100; 
					var test ="'"+data['labels'][i]+"'";
					// html += '<li class="list-group-item"><span class="color-box" style="background-color:'+data['colors'][i]+'"></span><strong>'+data['labels'][i]+': </strong>'+percentage.toFixed(2)+'%</li>';
					html += '<tr><td class="/!*Pointer*/" onclick="/!*get_top_channels('+test+')*/"><span class="color-box" style="background-color:'+data['colors'][i]+'"></span><strong>'+data['labels'][i]+'</td></strong><td>'+percentage.toFixed(2)+'%</td></tr>';
				}
				$('#percent').html(html);
				var html2 = '';
				var x=0;
				html2+='<option value="">All Channels</option>';
				for(x=0; x<allGenres.length; x++){
					html2 += '<option value="'+allGenres[x]+'">'+allGenres[x]+'</option>';
				}
				$('#sel1').html(html2);
			},
            error: function(){
                alert('Could not get Data from Database');
            }
		});
	}


//pagination with no ellipsis
// function setupPagination(data, tableBodyId, paginationId, itemsPerPage) {
//         var currentPage = 1;
//         var totalPages = Math.ceil(data.length / itemsPerPage);

//         function showPage(page) {
//             $("#" + tableBodyId).empty(); // Clear previous content
//             var start = (page - 1) * itemsPerPage;
//             var end = start + itemsPerPage;
//             var paginatedItems = data.slice(start, end);

//             $.each(paginatedItems, function(index, item) { // append the sliced data
//                 $("#" + tableBodyId).append(item); 
//             });

//             updatePagination(page);
//         }

//         function createPagination() {
//             $("#" + paginationId).empty();
//             $("#" + paginationId).append('<li id="' + paginationId + '_prev"><a href="#">Prev</a></li>');

//             for (var i = 1; i <= totalPages; i++) {
//                 $("#" + paginationId).append('<li class="page-item" data-page="' + i + '"><a href="#">' + i + '</a></li>');
//             }

//             $("#" + paginationId).append('<li id="' + paginationId + '_next"><a href="#">Next</a></li>');
//         }

//         function updatePagination(page) {
//             $("#" + paginationId + " li").removeClass("active");
//             $("#" + paginationId + " li[data-page='" + page + "']").addClass("active");

//             $("#" + paginationId + "_prev").toggleClass("disabled", page == 1);
//             $("#" + paginationId + "_next").toggleClass("disabled", page == totalPages);
//         }

//         // Handle pagination click
//         $(document).on("click", "#" + paginationId + " li a", function(e) {
//             e.preventDefault();
//             var page = $(this).parent().data("page");
//             if (page) {
//                 currentPage = page;
//                 showPage(currentPage);
//             }
//         });

//         // Handle Next & Previous buttons
//         $(document).on("click", "#" + paginationId + "_prev", function(e) {
//             e.preventDefault();
//             // if (currentPage > 1) {
//             //     currentPage--;
//             //     showPage(currentPage);
//             // }

// 			if (!$(this).hasClass("disabled") && currentPage > 1) { // Check if not disabled
//        			currentPage--;
//        			showPage(currentPage);
//     		}
//         });

//         $(document).on("click", "#" + paginationId + "_next", function(e) {
//             e.preventDefault();
//             // if (currentPage < totalPages) {
//             //     currentPage++;
//             //     showPage(currentPage);
//             // }
// 			if (!$(this).hasClass("disabled") && currentPage < totalPages) { // Check if not disabled
//        			currentPage++;
//        			showPage(currentPage);
//     		}
//         });

//         // Initialize Pagination
//         createPagination();
//         showPage(currentPage);
// }
//pagination with no ellipsis

//pagination with ellipsis
function setupPagination(data, tableBodyId, paginationId, itemsPerPage) {
    var currentPage = 1;
    var totalPages = Math.ceil(data.length / itemsPerPage);
    var maxVisiblePages = 5; // Adjust this to control how many page numbers are shown

    function showPage(page) {
        $("#" + tableBodyId).empty(); // Clear previous content
        var start = (page - 1) * itemsPerPage;
        var end = start + itemsPerPage;
        var paginatedItems = data.slice(start, end);
		// console.log(data.length);
        $.each(paginatedItems, function(index, item) { // Append sliced data
            $("#" + tableBodyId).append(item); 
        });

        updatePagination(page);
    }

    function createPagination() {
        $("#" + paginationId).empty();
        $("#" + paginationId).append('<li id="' + paginationId + '_prev"><a href="#">Prev</a></li>');
        $("#" + paginationId).append('<ul id="' + paginationId + '_pages" class="pagination"></ul>');
        $("#" + paginationId).append('<li id="' + paginationId + '_next"><a href="#">Next</a></li>');
    }

    function updatePagination(page) {
        var $pages = $("#" + paginationId + "_pages");
        $pages.empty();

        var startPage, endPage;
        if (totalPages <= maxVisiblePages) {
            startPage = 1;
            endPage = totalPages;
        } else {
            var middle = Math.floor(maxVisiblePages / 2);
            if (page <= middle + 1) {
                startPage = 1;
                endPage = maxVisiblePages;
            } else if (page + middle >= totalPages) {
                startPage = totalPages - maxVisiblePages + 1;
                endPage = totalPages;
            } else {
                startPage = page - middle;
                endPage = page + middle;
            }
        }

        // Show first page and ellipsis if necessary
        if (startPage > 1) {
            $pages.append('<li class="page-item" data-page="1"><a href="#">1</a></li>');
            if (startPage > 2) {
                $pages.append('<li class="disabled"><a href="#">...</a></li>');
            }
        }

        // Show the middle pages
        for (var i = startPage; i <= endPage; i++) {
            $pages.append('<li class="page-item ' + (i === page ? 'active' : '') + '" data-page="' + i + '"><a href="#">' + i + '</a></li>');
        }

        // Show ellipsis and last page if necessary
        if (endPage < totalPages) {
            if (endPage < totalPages - 1) {
                $pages.append('<li class="disabled"><a href="#">...</a></li>');
            }
            $pages.append('<li class="page-item" data-page="' + totalPages + '"><a href="#">' + totalPages + '</a></li>');
        }

        $("#" + paginationId + "_prev").toggleClass("disabled", page == 1);
        $("#" + paginationId + "_next").toggleClass("disabled", page == totalPages);
    }

    // Handle pagination click
    $(document).on("click", "#" + paginationId + " li a", function(e) {
        e.preventDefault();
        var page = $(this).parent().data("page");
        if (page) {
            currentPage = page;
            showPage(currentPage);
        }
    });

    // // Handle Next & Previous buttons // this one is bugged due to eventhandlers still referencing the old dataset that was initialized when page loads first.
    // $(document).on("click", "#" + paginationId + "_prev", function(e) {
    //     e.preventDefault();
	// 	if (!$(this).hasClass("disabled") && currentPage > 1) { // Check if not disabled
    //    		currentPage--;
    //    		showPage(currentPage);
    // 	}
    // });

    // $(document).on("click", "#" + paginationId + "_next", function(e) {
    //     e.preventDefault();
	// 	if (!$(this).hasClass("disabled") && currentPage < totalPages) { // Check if not disabled
    //    		currentPage++;
    //    		showPage(currentPage);
    // 	}
    // });

	// Handle Next & Previous buttons (FIXED)
	$(document).off("click", "#" + paginationId + "_prev").on("click", "#" + paginationId + "_prev", function(e) {
	    e.preventDefault();
	    if (!$(this).hasClass("disabled") && currentPage > 1) {
	        currentPage--;
	        showPage(currentPage);
	    }
	});

	$(document).off("click", "#" + paginationId + "_next").on("click", "#" + paginationId + "_next", function(e) {
	    e.preventDefault();
	    if (!$(this).hasClass("disabled") && currentPage < totalPages) {
	        currentPage++;
	        showPage(currentPage);
	    }
	});

	// Handle page number clicks (also needs to be fixed)
	$(document).off("click", "#" + paginationId + " li a").on("click", "#" + paginationId + " li a", function(e) {
	    e.preventDefault();
	    var page = $(this).parent().data("page");
	    if (page) {
	        currentPage = page;
	        showPage(currentPage);
	    }
	});

    createPagination();
    showPage(currentPage);
}
//pagination with ellipsis
// }); // this is the end of document ready function


// function get_top(){
// 	alert("test");
// }

function get_detailed_info(id){
	$('#viewDetailedInfo').html('');
	$.ajax({
		type: 'ajax',
		method:'get',
		url: '<?php echo base_url() ?>csurvey_report_new/get_survey_participants_detailed_info',
		data: {id: id},
		async: false,
		dataType: 'json',
		success: function(data){
			// alert(data[0].channel);	

			var name = data[0].fullname;
			var fullname = name.toUpperCase();
			var html = '';

				html += '<tr><td align="right" style="width:180px;"><strong>Name:</strong></td><td >'+fullname+'</td></tr>'+
						'<tr><td align="right"><strong>Account Number:</strong></td><td>'+data[0].account_no+'</td></tr>'+
						'<tr><td align="right"><strong>Favorite Genre:</strong></td><td >'+data[0].fav_genre+'</td></tr>'+
						'<tr><td align="right"><strong>Channel Choices:</strong></td><td >'+data[0].genre_channels+'</td></tr>'+
						'<tr><td align="right"><strong>Other Genre Choices:</strong></td><td ">'+data[0].other_genres_watched+'</td></tr>'+
						'<tr><td align="right"><strong>Viewer’s Age Range:</strong></td><td >'+data[0].viewer_age_range+'</td></tr>'+
						'<tr><td align="right"><strong>Recommendations:</strong></td><td ">'+data[0].program_recommendations+'</td></tr>';
			
			$('#viewDetailedInfo').html(html);
		},
        error: function(){
            alert('Could not get Data from Database');
        }
	});
	$('#ViewModal').modal('show');
}



function get_scale_result(id,total){
	if (barChart4) {
		barChart4.destroy();
	}
	$('#viewDetailedInfoSatiScale').html('');
	$.ajax({
		type: 'ajax',
		method:'get',
		url: '<?php echo base_url() ?>csurvey_report_new/get_survey_satisfactionScale_info',
		data: {id: id},
		async: false,
		dataType: 'json',
		success: function(data){
			// alert(data[0].channel);	

			// var name = data[0].fullname;
			// var fullname = name.toUpperCase();
			// var html = '';

			// 	html += '<tr><td align="right" style="width:180px;"><strong>1</strong></td><td >'+fullname+'</td></tr>'+
			// 			'<tr><td align="right"><strong>2</strong></td><td>'+data[0].account_no+'</td></tr>'+
			// 			'<tr><td align="right"><strong>3</strong></td><td >'+data[0].fav_genre+'</td></tr>'+
			// 			'<tr><td align="right"><strong>4</strong></td><td >'+data[0].genre_channels+'</td></tr>'+
			// 			'<tr><td align="right"><strong>5</strong></td><td>'+data[0].other_genres_watched+'</td></tr>';
			
			// $('#viewDetailedInfoSatiScale').html(html);


		var html = '';
		var html1 = '';
		html +='<h2 class="modal-title"><strong>'+id+' Details</strong></h2>';
				// '<p> On a scale of 1 to 5, how satisfied are you with the new channels?(1 = Not satisfied at all, 5 = Very satisfied)</p>';

		html1 +='<h4 style="color:black;"> On a scale of 1 to 5, how satisfied are you with the new channels?</h4>'+
				'<h5 style="color:gray;">( 1 = Not satisfied at all, 5 = Very satisfied )</h5>';

		$('#selectedCH').html(html);
		$('#bodytext').html(html1);
		var i=0;
		var dataArray = [];	
		for(i; i<data.length; i++){
			var votes = data[i].count;
			var percentage = votes / total * 100; 
			
			dataArray.push(percentage.toFixed(2));
		}

		//-----------bar chart---------------------//
		const allAge = ["1","2","3","4","5"];
		var ctxBar = document.getElementById('bartest').getContext('2d');
			barChart4 = new Chart(ctxBar, {
			  type: 'bar',
			  data: {
			    labels: allAge,
			    datasets: [{
			      label: 'percentage',
			      data: dataArray,
			      backgroundColor: '#36A2EB'
			    }]
			  },
			  options: {
			    responsive: true,
			    scales: {
			      yAxes: [{
			        ticks: {
			          beginAtZero: true,
			          max: 100
			        }
			      }]
			    }
			  }
			});
		//-----------bar chart---------------------//
		},
        error: function(){
            alert('Could not get Data from Database');
        }
	});
	$('#ViewModalSatiScale').modal('show');
}



function get_top_channels(genre){
	// $('#ViewTopChannelsModal').html('');
	// console.log("test");
	$.ajax({
		type: 'ajax',
		method:'get',
		url: '<?php echo base_url() ?>csurvey_report_new/get_top_channel_data',
		data: {genre: genre},
		async: false,
		dataType: 'json',
		success: function(data){
			// alert(data[0].channel);	
			let totalCount = data.reduce((sum, item) => sum + item.count, 0);

			var slicedData = data.slice(0, 4);
			var html = '';
			var i = 0;

			if(data == ''){
				html += '<tr><td width="15px" height="100px" align="center" style="vertical-align:middle; color:rgba(131, 125, 125, 0.5); text-shadow:8px black;"><strong>NO DATA TO SHOW</strong></td></tr>';
			}

			for(i; i<slicedData.length; i++){
				var votes = slicedData[i].count;
				var percentage = votes / totalCount * 100; 
				html += '<tr><td width="15px">'+(i+1)+'</td><td align="left" style="width:180px;"><strong>'+slicedData[i].channel+'</strong></td><td >'+percentage.toFixed(2)+'%</td></tr>';
			}
			$('#ViewTopChannels').html(html);

			var html2 ='';
			if(i>0){
				var genreDetails ="'"+slicedData[0].genre+"'";
				html2 += '<button  type="button" name="" class="btn btn-xs btn-primary" data-dismiss="modal" style="float: right;" onclick="redirect('+genreDetails+');">View All Rated Channels</button>';
			}
		    	html2+='<button  type="button" name="" class="btn btn-warning btnsize-sud" data-dismiss="modal" style="float: right;">Close</button>';

			$('#footer').html(html2);
		},
        error: function(){
            alert('Could not get Data from Database');
        }
	});
	$('#ViewTopChannelsModal').modal('show');
}


function get_top_channels_byAge(age){
	// $('#ViewTopChannelsModal').html('');
	// console.log("test");
	// console.log(age);
	$('#content1').html('');
	$('#content2').html('');
	$('#content3').html('');

	var datefrom = $("#datefrom").val();
	var dateto   = $("#dateto").val();
	$.ajax({
		type: 'ajax',
		method:'get',
		url: '<?php echo base_url() ?>csurvey_report_new/get_top_channels_byAge',
		data: {age: age, datefrom: datefrom, dateto:dateto},
		async: false,
		dataType: 'json',
		success: function(data){

			var html = '';
			html = '<h2 class="modal-title"><strong>'+age+'</strong></h2>';
			$('#header').html(html);

			var i = 0;
			var columnSize = Math.ceil(data.length / 3); 
			var html1 = '';
			var ctr = 1;

			for(i; i<data.length; i++){ 
				// var calc = i / columnSize;
				// console.log(columnSize);
				// console.log((i + 1) % columnSize);
				html1 += '<tr><td align="left" style="vertical-align:middle; width:180px; height:25px; font-size:11px;"><strong>'+data[i].channel+'</strong></td><td style="font-size:11px; vertical-align:middle;">'+data[i].count+'</td></tr>';
				if ((i + 1) % columnSize === 0 || i === data.length - 1) { //if it reaches columnSize or reaches the end of data, push the content to html.
   				    $('#content' + ctr).html(html1);
   				    html1 = '';
   				    ctr++;
   				}
			}

			var html2 = '';
			html2 +='<button  type="button" name="" class="btn btn-warning btnsize-sud" data-dismiss="modal" style="float: right;">Close</button>';
			$('#footer1').html(html2);

			var html3 = '';
			html3 += '<tr><td align="center" style="vertical-align:middle; color:rgba(131, 125, 125, 0.5); text-shadow:8px black;"><strong>NO DATA TO SHOW</strong></td></tr>';
			if(data == '' && $('#content1').html().trim() === '' && $('#content2').html().trim() === '' && $('#content3').html().trim() === ''){
				html3 += '<tr><td width="15px" height="100px" align="center" style="vertical-align:middle; color:rgba(131, 125, 125, 0.5); text-shadow:8px black;"><strong>NO DATA TO SHOW</strong></td></tr>';
				$('#content1').html(html3); 
				$('#content2').html(html3);
				$('#content3').html(html3);
			}
			if( data != '' && $('#content1').html().trim() === ''){
				$('#content1').html(html3); 
			}
			if( data != '' && $('#content2').html().trim() === ''){
				$('#content2').html(html3); 
			}
			if( data != '' && $('#content3').html().trim() === ''){
				$('#content3').html(html3); 
			}

		},
        error: function(){
            alert('Could not get Data from Database');
        }
	});
	$('#PerAgeViewerChannelModal').modal('show');
}


function redirect(pickedGenre){
	$('#ViewTopChannelsModal').modal('hide');
	// console.log(test)
	$("#sel1").val(pickedGenre);
	popular_channel_byGenre(pickedGenre);

	// document.getElementById("preferences").scrollIntoView({
   	// 	behavior: "smooth",
	// 	block: 'center' 
	// });
	// setTimeout(() => {
    // window.scrollBy({ top: -50, behavior: "smooth" }); // Adjust by -50px
	// }, 500); 



	const element = document.getElementById('preferences');
	// Scroll to the element
	element.scrollIntoView({ behavior: 'smooth', block: 'center' });

	// Apply the border and border radius styles
	element.style.border = '1px solid #67a0f5';
	element.style.borderRadius = '8px'; // Adjust border radius as needed
	element.style.padding = '4px'; // Optional: Add padding to make the border more visible

	// Remove the border after a few seconds
	setTimeout(() => {
		window.scrollBy({ top: -50, behavior: "smooth" });
	}, 500); 

	setTimeout(() => {
		element.classList.add("fading-border");
		element.style.border = "0px solid transparent"; // Border fades out
		element.style.borderRadius = "0"; // Radius fades out
	}, 1500);
}


function download_excel(){
	var baseUrl = "<?php echo base_url(); ?>";
	var datefrom = $("#datefrom").val();
	var dateto   = $("#dateto").val();
	$.ajax({
      url: "<?php echo base_url() ?>csurvey_report_new/download_excel",
      type: "POST",
	  data:{ 
			 datefrom: datefrom, 
			 dateto:dateto, 
			 TotalSurvey: TotalSurvey, 
			 PopularChannels: PopularChannels, 
			 OtherGenresWatched: OtherGenresWatched, 
			 ProgramRecommendations: ProgramRecommendations, 
			 ViewersAge: ViewersAge, 
			 MostWatchedGenre: MostWatchedGenre, 
			 Participants: Participants,
			 HWPD: HWPD, 
			 SWCH: SWCH, 
			 ViewerRecommendation: ViewerRecommendation, 
			 NewChannelsWatched: NewChannelsWatched
			},
	//   async: false,
	//   dataType: 'json',
    //   data: datastring,
      success: function(response) {
		// console.log(Participants); 	console.log(MostWatchedGenre);
		// // window.open(response,'_blank');
		// // console.log(baseUrl+'cassets/Templates/Excel1.xls');
		// console.log(response);
		// var test = baseUrl+'cassets/SurveyReport/SurveyReport ( '+response+' ).xlsx';
		var test = baseUrl+'cassets/SurveyReport/NewSurveyReport.xlsx';
	console.log(response);
        window.open(test);
      }, 
      complete: function() {
        // Hide loading spinner after request completes (regardless of success or error)
        // document.getElementById("loading-spinner").classList.add("hidden");
      }
    });
}


function show(test){
	var get = "survey-1";
	var blocked = "survey-2"
	if(test == "S2"){
		var get = "survey-2";
		var blocked = "survey-1";
	}
	var select = document.getElementById(get);
	var disable = document.getElementById(blocked);

	select.style.display="block";
	disable.style.display="none";
}

</script>
