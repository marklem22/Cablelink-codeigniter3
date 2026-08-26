<!-- <link rel="stylesheet" href="https://cdn.datatables.net/1.10.25/css/dataTables.bootstrap.min.css"> -->
<style>
.card-header,
.card-body, 
.table-container tbody, 
.table thead th,
.card-body select,
.table td{
  font-family: AvantGarde-Bk-BT, Fallback, sans-serif;
  letter-spacing: 0.5px ;
  font-size: 14px;
  line-height: 1.42857143;
  color: #333;
}

.modaldesign td{
  border-top:0px !important; 
  padding:0px 8px 5px 8px !important;
}

.modal-body{
  padding:15px;
}

.modal-content {
  border-radius: 10px; /* Makes modal corners rounded */
}

.pagination{
  margin:0px;
}

.fading-border {
    transition: border 0.5s ease-in-out, border-radius 0.5s ease-in-out;
}
</style>

<!-- <div class="container my-5" style="margin-bottom:0px !important;"> -->

    <!--selection of survey-->
    <!-- <div  class="card">
        <div class="card-header">
            View Survey Report
        </div>
        <div class="card-body">
          <div class="col-sm-1 vertical-al captiontextarea" class="Pointer"><p class="Pointer" id="S1" onclick="show(this.id)">Survey 1</p></div>
          <div class="col-sm-1 vertical-al captiontextarea" class="Pointer"><p class="Pointer" id="S2" onclick="show(this.id)">Survey 2</p></div>
        </div>
    </div>
</div> -->

<!-- <div id="survey-1" style="display:block"> -->
<div class="container my-5">
<div  class="card">
    <div class="card-header">
        Excel Data Export
    </div>
    <div class="card-body">
      <div>
	 			<div class="col-sm-1 vertical-al captiontextarea" style="justify-content: center; align-items:center; font-weight:bold;">Date From:</div>
				<div class="col-sm-2 vertical-al captiontextarea" ><input id="datefrom" type="date" data-toggle="popover" name="datefrom" style="width: 150px;"/></div>
				<div class="col-sm-1 vertical-al captiontextarea" >&nbsp;</div>
	 			<div class="col-sm-1 vertical-al captiontextarea" style="justify-content: center; align-items:center; font-weight:bold;">Date To:</div>
				<div class="col-sm-2 vertical-al captiontextarea" ><input id="dateto" type="date" data-toggle="popover" name="dateto" style="width: 150px;"/></div>
				<div class="col-sm-2 vertical-al captiontextarea" ><button class="btn btn-xs btn-primary" onclick="Reload();">Select</button></div>
        <div class="col-sm-3 vertical-al captiontextarea" style="justify-content: right; align-items:right;"><button class="btn btn-xs btn-primary" style="background:#2f9d2f; border-color:#1c841c" onclick="download_excel();">Excel</button></div>
	 		</div>
    </div>
</div>

    <!-- Participation Rate -->
    <div class="card">
      <div class="card-header">
          Survey Submissions
      </div>
      <div class="card-body" id="Submissions">
        <!-- <p>Total surveys completed: <strong>150</strong></p>
        <p>Total invited: <strong>200</strong></p>
        <p>Participation Rate: <strong>75%</strong></p> -->
      </div>
    </div>

    <!-- Demographic Summary -->
    <div class="card">
      <div class="card-header">
        Demographic Summary
      </div>
      <div class="card-body">
        <table class="table table-bordered">
          <thead>
            <tr>
              <th style="border:0px;" width="380">Name</th>
              <th style="border:0px;">Account Number</th>
            </tr>
          </thead>
          <tbody>
              <tr>
                <td colspan="100%" style="padding:0px">
                  <div class="table-container">
                    <table class="table table-striped table-bordered" style="margin-bottom:0px;">
                      <tbody id="participants">
                      </tbody>
                    </table>
                  </div>
                </td>
              </tr>
          </tbody>
        </table>
        <nav>
          <ul id="pagination1" class="pagination"></ul>
         </nav>
      </div>
    </div>

    <!-- Most Watched Genre Report with Pie Chart -->
    <div class="card">
      <div class="card-header">
        Most Watched Genre
      </div>
      <div class="card-body">
        <div class="row">
          <div class="col-md-6">
            <!-- Pie Chart Canvas  seems like width and height are not adjusted from 300-->
            <canvas id="pieChart" width="50" height="50"></canvas>
          </div>
          <div class="col-md-6">
            <ul class="list-group">
				        <div id="genrePercentage">
                    <table class="table /!*table-striped*/ table-bordered">
                        <thead>
                          <th colspan="2" class="card-header" style="border-bottom:none;">Genre Popularity</th>
                        </thead>
                        <tbody id="percent"></tbody>
                    </table>  
                </div>
            </ul>
          </div>
        </div>
      </div>
    </div>

    <!-- Channel / Program Preferences -->
    <div class="card" id="preferences">
      <div class="card-header">
        Channel / Program Preferences
      </div>
      <div class="card-body">
          <div style="padding-bottom:9px;">
            <select class="form-control" style="width:250px;" id="sel1">
            </select>
          </div>
          <!-- <div class="table-container"> -->
        <table class="table table-striped table-bordered"><!--id="test"-->
          <thead>
            <tr>
              <th style="width:237px; border:0px;">Genre</th>
              <th colspan="2" style="border:0px;">Popular Channels/Programs</th>
            </tr>
          </thead>
            <tbody> 
              <tr>
                <td colspan="100%" style="padding:0px">
                  <div class="table-container">
                    <table class="table table-striped table-bordered" style="margin-bottom:0px;">
                      <tbody id="popularChannels">
                      </tbody>
                    </table>
                  </div>
                </td>
              </tr>
            </tbody>
        </table>
          <nav>
            <ul id="pagination2" class="pagination"></ul>
          </nav>
        <!-- </div> -->
      </div>
    </div>

    <!-- Other Genre Preferences -->
    <div class="card">
      <div class="card-header">
        Other Genres Watched
      </div>
      <div class="card-body">
        <p>Apart from the usual favorites, many viewers watch additional genres such as:</p>
          <div>
          <!-- <ul class="list-group">
            <li class="list-group-item">Comedy</li>
            <li class="list-group-item">Drama</li>
            <li class="list-group-item">Reality TV</li>
          </ul> -->
          <table class="table table-striped table-bordered"><!--id="test"-->
          <thead>
            <tr>
              <!-- <th>Genre</th>
              <th>Popular Channels/Programs</th> -->
            </tr>
          </thead>
            <tbody> 
              <tr>
                <td colspan="100%" style="padding:0px">
                  <div class="table-container">
                    <table class="table table-striped table-bordered" style="margin-bottom:0px;">
                      <tbody id="otherGenres">
                      </tbody>
                    </table>
                  </div>
                </td>
              </tr>
            </tbody>
          <!-- <tbody id="otherGenres">
          </tbody> -->
        </table>
          </div>
      </div>
    </div>

    <!-- Viewer Demographics with Bar Chart -->
    <div class="card">
      <div class="card-header">
        Viewer Age Range
      </div>
      <div class="card-body">
        <div class="row">
          <div class="col-md-6">
            <!-- Bar Chart Canvas -->
            <canvas id="barChart" width="400" height="300"></canvas>
          </div>
          <div class="col-md-6">
            <ul class="list-group">
              <!-- <li class="list-group-item"><strong>18-25:</strong> 20%</li>
              <li class="list-group-item"><strong>26-35:</strong> 35%</li>
              <li class="list-group-item"><strong>36-45:</strong> 25%</li>
              <li class="list-group-item"><strong>46+:</strong> 20%</li> -->
              <div id="ageRange"></div>
            </ul>
          </div>
        </div>
      </div>
    </div>


    <!-- How many hours per day -->
    <div class="card">
      <div class="card-header">
        Watched hours per day
      </div>
      <div class="card-body">
        <div class="row">
          <div class="col-md-6">
            <!-- Bar Chart Canvas -->
            <canvas id="barChartHWPD" width="400" height="300"></canvas>
          </div>
          <div class="col-md-6">
            <ul class="list-group">
              <div id="raw-dataWHPD"></div>
            </ul>
          </div>
        </div>
      </div>
    </div>

    <!-- Satisfied with variety of channels -->
    <div class="card">
      <div class="card-header">
        Variety of channels
      </div>
      <div class="card-body">
        <div class="row">
          <div class="col-md-6">
            <!-- Bar Chart Canvas -->
            <canvas id="barChartSWVC" width="400" height="300"></canvas>
          </div>
          <!-- <div class="col-md-6">
            <canvas id="barChartRecommended" width="400" height="155"></canvas>
          </div> -->
          <div class="col-md-6">
            <ul class="list-group">
              <div id="raw-dataSWVC"></div>
            </ul>
          </div>
        </div>
      </div>
    </div>


    <!-- Cablelink Recommended -->
    <div class="card">
      <div class="card-header">
        Cablelink Recommended
      </div>
      <div class="card-body">
        <div class="row">
          <div class="col-md-6">
            <!-- Bar Chart Canvas -->
            <canvas id="pieChart1" height="200"></canvas><!--300-->
          </div>
          <!-- <div class="col-md-6">
            <ul class="list-group">
              <div id="raw-dataRecommended"></div>
            </ul>
          </div> -->

        <div class="col-md-6">
            <ul class="list-group">
				        <div id="percentage">
                    <table class="table /!*table-striped*/ table-bordered">
                        <thead>
                          <th width="100px" class="card-header" style="border-bottom:none;">Answer</th>
                          <th width="50px" class="card-header" style="border-bottom:none;">Count</th>
                          <th width="50px" class="card-header" style="border-bottom:none;">Percentage</th>
                        </thead>
                        <tbody id="raw-dataRecommended"></tbody>
                    </table>  
                </div>
            </ul>
          </div>

        </div>
      </div>
    </div>


    <!-- Other Genre Preferences -->
    <div class="card">
      <div class="card-header">
        For New Channels Awareness & Feedback 
      </div>
      <div class="card-body">
        <!-- <p>Apart from the usual favorites, many viewers watch additional genres such as:</p> -->
          <div>
          <!-- <ul class="list-group">
            <li class="list-group-item">Comedy</li>
            <li class="list-group-item">Drama</li>
            <li class="list-group-item">Reality TV</li>
          </ul> -->
          <table class="table table-striped table-bordered"><!--id="test"-->
          <thead>
            <tr>
              <!-- <th>Genre</th>
              <th>Popular Channels/Programs</th> -->
            </tr>
          </thead>
            <tbody> 
              <tr>
                <td colspan="100%" style="padding:0px">
                  <div class="table-container" style="height:162px !important;">
                    <table class="table table-striped table-bordered" style="margin-bottom:0px;">
                      <tbody id="NewChannels">
                      </tbody>
                    </table>
                  </div>
                </td>
              </tr>
            </tbody>
          <!-- <tbody id="otherGenres">
          </tbody> -->
        </table>
          </div>
      </div>
    </div>




    <!-- Program Recommendations -->
    <div class="card">
      <div class="card-header">
        Program Recommendations
      </div>
      <div class="card-body">
        <!-- <ul class="list-group">
          <li class="list-group-item">More local content</li>
          <li class="list-group-item">Interactive shows</li>
          <li class="list-group-item">More documentaries and educational content</li>
        </ul> -->
          <div class="table-container">
            <div id="programRecommendations">
          </div>
        </div>
          <nav>
              <ul id="pagination3" class="pagination"></ul>
            </nav>
      </div>
    </div>
</div>




<!-- </embed> -->

<!--MODAL-->
<div id="ViewModal" class="modal fade" role="dialog" style="padding-top:150px;background: rgba(0, 0, 0, 0.5);">
    <div class="modal-dialog modal-md">
        <!-- Modal content-->
        <div class="modal-content">
          <div class="modal-header">
             <h2 class="modal-title"><strong>Survey Details</strong></h2>
		          <!-- <button type="button" class="close" data-dismiss="modal">&times;</button> -->
          </div>
            <div class="modal-body">
                <div align="center">
                  <div>
                    <table class="table" style="margin-bottom:0px;">
                      <tbody id="viewDetailedInfo" class="modaldesign">
                      </tbody>
                    </table>
                  </div>
                  <!-- <strong><span class="glyphicon glyphicon-warning-sign" aria-hidden="true" style="color:orange;font-size: 28px;"></span><p style="color: orange; letter-spacing: 3px;">SUBMISSION FAILED</p></strong> -->
                </div>
            </div>
            <div class="modal-footer">
		          <button  type="button" name="" class="btn btn-warning btnsize-sud" data-dismiss="modal" style="float: right;">Close</button>
            </div>
        </div>
    </div>
</div>
<!--END OF MODAL-->



<!--MODAL-->
<div id="ViewTopChannelsModal" class="modal fade" role="dialog" style="padding-top:150px;background: rgba(0, 0, 0, 0.5);">
    <div class="modal-dialog modal-md">
        <!-- Modal content-->
        <div class="modal-content">
          <div class="modal-header">
             <h2 class="modal-title"><strong>Top Viewed Channels</strong></h2>
		          <!-- <button type="button" class="close" data-dismiss="modal">&times;</button> -->
          </div>
            <div class="modal-body">
                <div align="center">
                  <div>
                    <table class="table" style="margin-bottom:0px;">
                      <tbody id="ViewTopChannels" class="modaldesign">
                      </tbody>
                    </table>
                  </div>
                  <!-- <strong><span class="glyphicon glyphicon-warning-sign" aria-hidden="true" style="color:orange;font-size: 28px;"></span><p style="color: orange; letter-spacing: 3px;">SUBMISSION FAILED</p></strong> -->
                </div>
            </div>
            <div class="modal-footer" id="footer">
              <!-- <button  type="button" name="" class="btn btn-xs btn-primary" data-dismiss="modal" style="float: right;" onclick="redirect();">View All</button> -->
		          <!-- <button  type="button" name="" class="btn btn-warning btnsize-sud" data-dismiss="modal" style="float: right;">Close</button> -->
            </div>
        </div>
    </div>
</div>
<!--END OF MODAL-->


<!--MODAL-->
<div id="PerAgeViewerChannelModal" class="modal fade" role="dialog" style="padding-top:150px;background: rgba(0, 0, 0, 0.5);">
    <div class="modal-dialog modal-lg">
        <!-- Modal content-->
        <div class="modal-content">
          <div class="modal-header" id="header">
             <!-- <h2 class="modal-title"><strong>Top Viewed Channels</strong></h2> -->
		          <!-- <button type="button" class="close" data-dismiss="modal">&times;</button> -->
          </div>
            <div class="modal-body">
                <div align="center">
                  <div>
                    <table class="table" style="margin-bottom:0px;">
                      <tbody id="PerAgeViewerChannel" class="modaldesign">
                          <div class="row">
                            <div class="col" id="content1" style="border-right:1px solid #ccc; color:black;"></div>
                            <div class="col" id="content2" style="border-right:1px solid #ccc; color:black;"></div>
                            <div class="col" id="content3" style="color:black;"></div>
                          <div>
                      </tbody>
                    </table>
                  </div>
                  <!-- <strong><span class="glyphicon glyphicon-warning-sign" aria-hidden="true" style="color:orange;font-size: 28px;"></span><p style="color: orange; letter-spacing: 3px;">SUBMISSION FAILED</p></strong> -->
                </div>
            </div>
            <div class="modal-footer" id="footer1">
              <!-- <button  type="button" name="" class="btn btn-xs btn-primary" data-dismiss="modal" style="float: right;" onclick="redirect();">View All</button> -->
		          <!-- <button  type="button" name="" class="btn btn-warning btnsize-sud" data-dismiss="modal" style="float: right;">Close</button> -->
            </div>
        </div>
    </div>
</div>


<!--MODAL-->
<div id="ViewModalSatiScale" class="modal fade" role="dialog" style="padding-top:150px;background: rgba(0, 0, 0, 0.5);">
    <div class="modal-dialog modal-md">
        <!-- Modal content-->
        <div class="modal-content">
          <div class="modal-header" id="selectedCH">
             <!-- <h2 class="modal-title"><strong>Survey Satisfaction Details</strong></h2> -->
		          <!-- <button type="button" class="close" data-dismiss="modal">&times;</button> -->
          </div>
            <div class="modal-body">
                <div id="bodytext"></div>
                <div align="center">
                  <div>
                    <table class="table" style="margin-bottom:0px;">
                      <tbody id="viewDetailedInfoSatiScale" class="modaldesign">
                        <canvas id="bartest" width="400" height="200"></canvas><!--300,155-->
                      </tbody>
                    </table>
                  </div>
                  <!-- <strong><span class="glyphicon glyphicon-warning-sign" aria-hidden="true" style="color:orange;font-size: 28px;"></span><p style="color: orange; letter-spacing: 3px;">SUBMISSION FAILED</p></strong> -->
                </div>
            </div>
            <div class="modal-footer">
		          <button  type="button" name="" class="btn btn-warning btnsize-sud" data-dismiss="modal" style="float: right;">Close</button>
            </div>
        </div>
    </div>
</div>
<!--END OF MODAL-->

<!--END OF MODAL-->







<!-- </div> -->

<!-- <div id="survey-2" style="display:none">
  <div>ehh TESTING TESTING 123...</div>
</div> -->


