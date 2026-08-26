<!--<script type="text/javascript" src="<?php echo base_url()?>/assets/PDFObject-master/pdfobject.js"></script>-->
<!--<script type="text/javascript" src="<?php echo base_url()?>/assets/zmagnifier/zmagnifier.js"></script>-->
<script>
$(document).ready(function(){
display_chart();
get_others_genres_watched();
get_program_recommendations();
get_viewer_age_range();
get_total_survey();
popular_channel_byGenre();	
get_survey_participants();

$('#sel1').change(function(){
	var data = this.value;
	popular_channel_byGenre(data);
	console.log(data);
});	


// $("#view").on("click",function(e){
// 	var data = this.value;
// 	get_detailed_info(data);
// });

function get_total_survey()
{
	$.ajax({
		type: 'ajax',
		method:'get',
		url: '<?php echo base_url() ?>csurvey_report/get_total_survey',
		async: false,
		dataType: 'json',
		success: function(data){
			// alert(data[0].program_recommendations);	
			// console.log(data);
			var html = '';
			html += '<p>Total surveys completed: <strong>'+data+'</strong></p>';
			$('#Submissions').html(html);
		},
        error: function(){
            alert('Could not get Data from Database');
        }
	});
}

function get_program_recommendations(){
	// alert(genre);
	$.ajax({
		type: 'ajax',
		method:'get',
		url: '<?php echo base_url() ?>csurvey_report/get_program_recommendations',
		async: false,
		dataType: 'json',
		success: function(data){
			// alert(data[0].program_recommendations);	
			// var html = '';
			var html = [];
			var i=0;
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
	$.ajax({
		type: 'ajax',
		method:'get',
		url: '<?php echo base_url() ?>csurvey_report/get_viewer_age_range',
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
			for(i; i<data.length; i++){
				var votes = data[i].count;
				var percentage = votes / totalCount * 100; 
				html += '<li class="list-group-item"><strong>'+allAge[i]+' ('+data[i].name+'):</strong>'+percentage.toFixed(2)+'%</li>';
				// html += '<tr><td>'+data[i].viewer_age_range+'</td><td>'+percentage.toFixed(2)+'%</td></tr>';
				dataArray.push(percentage.toFixed(2));
			}
			$('#ageRange').html(html);
			//-----------bar chart---------------------//
			var ctxBar = document.getElementById('barChart').getContext('2d');
			var barChart = new Chart(ctxBar, {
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

function get_others_genres_watched(){
	// alert(genre);
	$.ajax({
		type: 'ajax',
		method:'get',
		url: '<?php echo base_url() ?>csurvey_report/get_others_genres_watched',
		async: false,
		dataType: 'json',
		success: function(data){
			// alert(data[0].channel);	
			var html = '';
			var i=0;
			let totalCount = data.reduce((sum, item) => sum + item.count, 0);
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


function popular_channel_byGenre(genre){
	// alert(genre);
	$.ajax({
		type: 'ajax',
		method:'get',
		url: '<?php echo base_url() ?>csurvey_report/get_popular_channel_data',
		data: {genre: genre},
		async: false,
		dataType: 'json',
		success: function(data){
			// alert(data[0].channel);	
			// var html = '';
			var html = [];
			var i=0
			let totalCount = data.reduce((sum, item) => sum + item.count, 0);
			if(data=='' || data == null){
				// html += '<tr><td colspan="3" style="text-align:center">No records found.</td></tr>';
				html.push('<tr><td colspan="3" style="text-align:center; border-bottom:0px;">No records found.</td></tr>');
			}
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
			setupPagination(html, 'popularChannels', 'pagination2', 10);
			// $('#popularChannels').html(html);
		},
        error: function(){
            alert('Could not get Data from Database');
        }
	});
}

function get_survey_participants(genre){
	// alert(genre);
	$.ajax({
		type: 'ajax',
		method:'get',
		url: '<?php echo base_url() ?>csurvey_report/get_survey_participants',
		data: {genre: genre},
		async: false,
		dataType: 'json',
		success: function(data){
			// alert(data[0].channel);	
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
		$.ajax({
			type: 'ajax',
			method:'get',
			url: '<?php echo base_url() ?>csurvey_report/get_survey_data',
			async: false,
			dataType: 'json',
			success: function(data){
				const allGenres = ["MOVIE", "GENERAL ENTERTAINMENT", "DOCUMENTARIES", "NEWS", "KIDS", "MUSIC", "SPORTS", "LOCAL", "INTERNATIONAL", "LIFESTYLE", "RELIGIOUS"];
				// Create a map from submitted data
				const submittedData = {};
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
				var pieChart = new Chart(ctxPie, {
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
					// html += '<li class="list-group-item"><span class="color-box" style="background-color:'+data['colors'][i]+'"></span><strong>'+data['labels'][i]+': </strong>'+percentage.toFixed(2)+'%</li>';
					html += '<tr><td class="Pointer"><span class="color-box" style="background-color:'+data['colors'][i]+'"></span><strong>'+data['labels'][i]+'</td></strong><td>'+percentage.toFixed(2)+'%</td></tr>';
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
//             if (currentPage > 1) {
//                 currentPage--;
//                 showPage(currentPage);
//             }
//         });

//         $(document).on("click", "#" + paginationId + "_next", function(e) {
//             e.preventDefault();
//             if (currentPage < totalPages) {
//                 currentPage++;
//                 showPage(currentPage);
//             }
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

    // Handle Next & Previous buttons
    $(document).on("click", "#" + paginationId + "_prev", function(e) {
        e.preventDefault();
        if (currentPage > 1) {
            currentPage--;
            showPage(currentPage);
        }
    });

    $(document).on("click", "#" + paginationId + "_next", function(e) {
        e.preventDefault();
        if (currentPage < totalPages) {
            currentPage++;
            showPage(currentPage);
        }
    });

    createPagination();
    showPage(currentPage);
}
//pagination with ellipsis
});


// function get_top(){
// 	alert("test");
// }

function get_detailed_info(id){
	$('#viewDetailedInfo').html('');
	$.ajax({
		type: 'ajax',
		method:'get',
		url: '<?php echo base_url() ?>csurvey_report/get_survey_participants_detailed_info',
		data: {id: id},
		async: false,
		dataType: 'json',
		success: function(data){
			// alert(data[0].channel);	
			var html = '';

				html += '<tr><td align="right" style="width:180px;"><strong>Name:</strong></td><td >'+data[0].fullname+'</td></tr>'+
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


</script>
