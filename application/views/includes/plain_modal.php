<!-- Modal -->
<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="testModalLabel" aria-hidden="true">
    <div class="modal-dialog <?php echo $modal_size?>">
        <div class="modal-content">
            <div class="modal-header modal-header-cablelink">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span class="icon-remove"></span><span aria-hidden="true"></span></button>
                <h4 class="modal-title" id="testModalLabel"><?=$title?></h4>
            </div>
            <div class="modal-body">
                <?php echo $content?>
            </div>
        </div>
    </div>
</div>
<!-- End  Modal -->
