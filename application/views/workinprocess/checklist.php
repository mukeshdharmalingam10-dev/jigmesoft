<ul class="nav nav-tabs cad d-flex">
    <li class="active"><a data-toggle="tab" href="#management_check_list">CHECK LIST</a></li>
</ul>

<div class="tab-content p-t20">
    <div id="management_check_list" class="tab-pane fade in active">
        <div class="mb-3 pl-0 ml-2 text-royal-blue f-14">CHECK LIST</div>
        <div id="mag_check_list_details"></div>
    </div>
</div>

<div class="card border-0" style="display: flex; justify-content: flex-end; align-items: center; gap: 10px;">
    <div class="card-footer clearfix bgc-white border-0 p-3">
        <button class="btn btn-info btn-sm mar-l-5rem pull-right" id="management_check_list_btn">SAVE</button>
    </div>
    <div class="card-footer clearfix bgc-white border-0 p-3">
        <button class="btn btn-info btn-sm mar-l-5rem pull-right" id="sendmail_check_list_btn">SEND MAIL</button>
    </div>
</div>







<div class="modal fade" id="sendMailModal" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-lg" role="document" style="max-width: 600px !important;">
    <div class="modal-content">

      <div class="modal-header" style="display: flex; justify-content: space-between; align-items: center;">
    
    <div>
        <h5 class="modal-title">New Message</h5>
    </div>

    <div>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>

</div>

      <div class="modal-body">

        <div class="form-group row">
            <label class="col-sm-1 col-form-label">To</label>
            <div class="col-sm-11">
                <input type="text" id="mail_to" class="form-control" placeholder="Enter recipients">
            </div>
        </div>

        <div class="form-group row">
            <label class="col-sm-1 col-form-label">Subject</label>
            <div class="col-sm-11">
                <input type="text" id="mail_subject" class="form-control" placeholder="Subject" value="Request for Missing Details.">
            </div>
        </div>

        <div class="form-group" >
            <textarea id="mail_body" class="form-control" rows="50"  style="height: 200px !important;" placeholder="Write your message here..."></textarea>
        </div>

      </div>

      <div class="modal-footer">
        <button class="btn btn-info btn-sm mar-l-5rem " type="button" id="sendMailFinalBtn" class="btn btn-primary">Send</button>
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
      </div>

    </div>
  </div>
</div>