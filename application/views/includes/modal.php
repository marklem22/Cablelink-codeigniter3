<!-- Modal -->
<?=form_open($formAction,$formOption)?>
    <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="testModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title" id="testModalLabel"><?=$title?></h4>
                </div>
                <div class="modal-body">
                    <?=$content?>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" data-backdrop="static" onclick="<?=$onClick?>"><?=$button?></button>
                </div>
            </div>
        </div>
    </div>
<?=form_close()?>
<!-- End  Modal -->
