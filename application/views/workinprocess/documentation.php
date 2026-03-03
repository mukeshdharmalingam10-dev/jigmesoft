<ul class="nav nav-tabs documentation d-flex">
    <li class="active"><a data-toggle="tab" href="#details_of_consignee">DOCUMENTATION DETAILS </a></li>
</ul>

<div class="tab-content p-t20">
    <div id="details_of_consignee" class="tab-pane fade in active">
        <div class="mb-3 pl-0 ml-2 text-royal-blue f-14 ">DETAILS OF CONSIGNEE & LOGISTICS FIRMS																																																																									
</div>
       
        
        <div class="col-12 text-right pr-3 py-3">
             <div id="consignee_details" class="table-responsive"></div>
         <?php if ($loguserid == 3): ?>
        <a href="<?= base_url('request/Documentrequest/index/' . urlencode(base64_encode($VarEnqId))) ?>" 
           class="btn btn-info btn-sm">
          DOCUMENT REQUEST
        </a>
      <?php endif; ?>
      &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<button class="btn btn-sm btn-royal-blue pag-active text-white" style="color: white!important;" >1</button>
      <span class="mar-lr-10 bf-af-pg" >...</span>
           
            <a class="btn btn-sm btn-royal-blue documentation btnNext">
                Next <i class="btn-text-2 move-right fa fa-arrow-right text-120 align-text-bottom mr-2"></i>
            </a>
             &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<button class="btn btn-info btn-sm ml-3" id="consignee_details_btn">SAVE</button>

           
        </div>
    </div>
</div>

<!-- COMMON TABLES STARTS HERE -->

<div class="card border-0">
    <div class="card-header p-3 border-0 bgc-white tbl-head mb-1 mt-3">
        <div class="card-title text-white f-14 text-500">SHIPPING DOCUMENTATION DETAILS (TO CLEARING & FORWARDING)																																																																									
</div>
    </div>
    <div class="card-body border-0 p-0 collapse show">
        <div class="table-responsive">
            <div id="shipping_details_sheet" class="col-12 p-0"></div>
        </div>
    </div>
    <!-- <div class="card-footer clearfix bgc-white border-0 p-3">
        <button class="btn btn-sm btn-info mar-l-5rem pull-right">SAVE</button>
    </div> -->
</div>
<div class="card border-0">
    <div class="card-header p-3 border-0 bgc-white tbl-head mb-1 mt-5">
        <div class="card-title text-white f-14 text-500">ROAD TRANSPORT DETAILS - PORT CONNECTIVITY																																																																									
</div>
    </div>
    <div class="card-body border-0 p-0 collapse show">
        <div class="table-responsive">
            <div id="road_transport_details_sheet" class="col-12 p-0"></div>
        </div>
    </div>
    <!-- <div class="card-footer clearfix bgc-white border-0 p-3">
        <button class="btn btn-sm btn-info mar-l-5rem pull-right">SAVE</button>
    </div> -->
</div>
<div class="card border-0">
    <div class="card-header p-3 border-0 bgc-white tbl-head mb-1 mt-5">
        <div class="card-title text-white f-14 text-500">CERTIFICATION DETAILS																																																																									
																																																																									
</div>
    </div>
    <div class="card-body border-0 p-0 collapse show">
        <div class="table-responsive">
            <div id="certification_details_sheet" class="col-12 p-0"></div>
        </div>
    </div>
    <!-- <div class="card-footer clearfix bgc-white border-0 p-3">
        <button class="btn btn-sm btn-info mar-l-5rem pull-right">SAVE</button>
    </div> -->
</div>
<div class="card border-0">
    <div class="card-header p-3 border-0 bgc-white tbl-head mb-1 mt-5">
        <div class="card-title text-white f-14 text-500">GOODS RECEIVED DETAILS FROM CLEARING & FORWARDING AGENTS</div>
    </div>
    <div class="card-body border-0 p-0 collapse show">
        <div class="table-responsive">
            <div id="goods_details_sheet" class="col-12 p-0"></div>
        </div>
    </div>
    <!-- <div class="card-footer clearfix bgc-white border-0 p-3">
        <button class="btn btn-sm btn-info mar-l-5rem pull-right">SAVE</button>
    </div> -->
</div>


<div class="card border-0">
    <div class="card-header p-3 border-0 bgc-white tbl-head mb-1 mt-5">
        <div class="card-title text-white f-14 text-500">DOCUMENTS FOR PAYMENT CLEARANCE</div>
    </div>
    <div class="card-body border-0 p-0 collapse show">
        <div class="table-responsive">
            <div id="payment_details_sheet" class="col-12 p-0"></div>
        </div>
    </div>
    <!-- <div class="card-footer clearfix bgc-white border-0 p-3">
        <button class="btn btn-sm btn-info mar-l-5rem pull-right">SAVE</button>
    </div> -->
</div>



<!-- COMMON TABLES ENDS HERE -->

<!-- FORM DETAILS STARTS HERE -->
<div class="col-12 pr-3 py-3">
      <?php if ($loguserid == 3) { ?>
    <label class="pull-left cus-label"> Remarks </label>
    <textarea id="packingRemarks" name="packingRemarks" class="form-control custom-textarea documentation_remarks"
        placeholder="Free Text"></textarea>
        <?php } ?>
</div>

<div class="col-12 pr-3 py-3">
    <label class="cus-label"> Attachment </label>
      <?php if ($loguserid == 3) { ?>
    <div id="documentImageUpload" class="pdt10"></div>
     <?php } ?> 
</div>
<div class="row">
    <ul class="upload-list-view orderEntryImageView" style="list-style: none;">
    </ul>
</div>

<div class="col-12 pr-3 py-3 text-right">
    <button class="btn btn-info mar-l-5rem" id="document_orderEntryFormSubmit">SAVE</button>
</div>
<!-- FORM DETAILS ENDS HERE -->

<script>


function get_shipping_details_of_document() {
        var data = new FormData();
        data.append('enquiry_id', enquiry_id);
        let request = $.ajax({
            type: "POST",
            url: base_path + 'WorkInProcess/getshippingDetailsOfDocument',
            data: data,
            processData: false,
            contentType: false,
            cache: false,
            success: function (data) {
                let resData = JSON.parse(data);
                append_shipping_details_of_document(resData);
            },
            error: function () {
                console.log("Error");
            }
        });
    }
function safeCalendarRender(instance, cell, col, row, value) {

    // If value exists, NEVER override
    if (value && value !== '') {
        return value;
    }

    // Empty cell → show icon (only visual hint)
    cell.innerHTML = '<i class="fa fa-calendar" style="color:#bbb;"></i>';
    return '';
}
    
    function append_shipping_details_of_document(data) {
        $('#shipping_details_sheet').html('');
         let fi_statuss = [
           { 'id': "0", 'name': 'Pending' },
           { 'id': "1", 'name': 'Attached' }
          
        
        ];
        let shipping_details_list = {
            data: data.data,
            columns: [
            { title:'mode', width:'0%',align:'center',type:'hidden'},
            { title:'id', width:'0%',align:'center',type:'hidden'},
             {title: 'P.O. No. /\n Enq. Ref. No.',width: '8%',align: 'center',readOnly: true},
            {title: 'Combo / Colour',width: '8%',align: 'center',readOnly: true},
            {title: 'P.O. Qty. /\n Sample Qty.',width: '6%',align: 'center',readOnly: true},
            {title: 'Shipment\n Qty.',width: '6%',align: 'center',readOnly: true},
            { title: 'Pcs. / Set', width: '6%', align: 'center',readOnly: true},
            {title: 'Invoice No. / Date',width: '8%',align: 'center',readOnly: true },
            {title: 'Date',width: '8%',align: 'center',readOnly: true },
           {title: 'Packing List Details',width: '8%',align: 'center',type: 'dropdown',source: fi_statuss,readOnly: true},
            {title: 'E. Invoice No. ',width: '7%',align: 'center',readOnly: true},
            {title: 'Date',width: '8%',align: 'center',readOnly: true },
            { title: 'E. Way Bill No. ', width: '7%',align: 'center',readOnly: true}, 
            {title: 'Date',width: '8%',align: 'center',readOnly: true }, 
            { title: 'Freight Insurance\n Policy No. ', width: '7%', align: 'center', readOnly: true },
            {title: 'Date',width: '8%',align: 'center',readOnly: true },  
            { title:'enquiry_id', width:'0%',align:'center',type:'hidden'},
        ],
            minDimensions: [4, 1],
            allowDeleteColumn: false,
            allowInsertRow: true,
            allowInsertColumn: false,
        };
    
        var shipping_details_list_vm = new Vue({
            el: '#shipping_details_sheet',
            mounted: function () {
                let spreadsheet = jexcel(this.$el, shipping_details_list);
                Object.assign(this, spreadsheet);
            },
            methods: {
                submitData: function () {
                    let data = this.getData();
                    shipping_document_details_vm(data);
                },
                
            }
        });

        //shipping_details_list_vm.submitData();
    }

    // ******************************************************************************** 
    // ROAD TRASPORT DETAILS STARTS HERE 



    function get_road_details_of_document() {
        var data = new FormData();
        data.append('enquiry_id', enquiry_id);
        let request = $.ajax({
            type: "POST",
            url: base_path + 'WorkInProcess/getroadDetailsOfDocument',
            data: data,
            processData: false,
            contentType: false,
            cache: false,
            success: function (data) {
                let resData = JSON.parse(data);
                append_road_details_of_document(resData);
            },
            error: function () {
                console.log("Error");
            }
        });
    }
function safeCalendarRender(instance, cell, col, row, value) {

    // If value exists, NEVER override
    if (value && value !== '') {
        return value;
    }

    // Empty cell → show icon (only visual hint)
    cell.innerHTML = '<i class="fa fa-calendar" style="color:#bbb;"></i>';
    return '';
}
    
    function append_road_details_of_document(data) {
        $('#road_transport_details_sheet').html('');
         let fi_statuss = [
           { 'id': "0", 'name': 'Pending' },
           { 'id': "1", 'name': 'Attached' }
          
        
        ];
        let road_details_list = {
            data: data.data,
            columns: [
            { title:'mode', width:'0%',align:'center',type:'hidden'},
            { title:'id', width:'0%',align:'center',type:'hidden'},
            {title: 'P.O. No. /\n Enq. Ref. No.',width: '8%',align: 'center',readOnly: true},
            {title: 'Combo / Colour',width: '9%',align: 'center',readOnly: true},
            {title: 'P.O. Qty. /\n Sample Qty.',width: '6%',align: 'center',readOnly: true },
            {title: 'Shipment\n Qty.',width: '6%',align: 'center',readOnly: true},
            {title: 'Pcs. / Set',width: '6%',align: 'center',readOnly: true},
            {title: 'Transporter: Name ',width: '14%',align: 'center',readOnly: true},
            {title: 'Transporter: Address ',width: '14%',align: 'center',readOnly: true},
            {title: 'Vehicle No.',width: '7%',align: 'center',readOnly: true},
            {title: 'Driver Name',width: '7%',align: 'center',readOnly: true},
            {title: 'Driver \n Mobile No.',width: '7%',align: 'center',readOnly: true},  
            {title: 'Connecting \n Port Name ',width: '7%',align: 'center',readOnly: true},
            {title: 'Vehicle Start \n Date & Time',width: '10%',align: 'center',readOnly: true},
            {title: 'Goods Handover \n Date & Time',width: '10%',align: 'center',readOnly: true},
            { title:'enquiry_id', width:'0%',align:'center',type:'hidden'},
        ],
            minDimensions: [4, 1],
            allowDeleteColumn: false,
            allowInsertRow: true,
            allowInsertColumn: false,
        };
    
        var road_details_list_vm = new Vue({
            el: '#road_transport_details_sheet',
            mounted: function () {
                let spreadsheet = jexcel(this.$el, road_details_list);
                Object.assign(this, spreadsheet);
            },
            methods: {
                submitData: function () {
                    let data = this.getData();
                    road_document_details_vm(data);
                },
                
            }
        });

        
    }
   
    // ******************************************************************************** 
    // ROAD cERTIFICATION DETAILS ENDS HERE 


    function get_certification_details_of_document() {
        var data = new FormData();
        data.append('enquiry_id', enquiry_id);
        let request = $.ajax({
            type: "POST",
            url: base_path + 'WorkInProcess/getcertificationDetailsOfDocument',
            data: data,
            processData: false,
            contentType: false,
            cache: false,
            success: function (data) {
                let resData = JSON.parse(data);
                append_certification_details_of_document(resData);
            },
            error: function () {
                console.log("Error");
            }
        });
    }
function safeCalendarRender(instance, cell, col, row, value) {

    // If value exists, NEVER override
    if (value && value !== '') {
        return value;
    }

    // Empty cell → show icon (only visual hint)
    cell.innerHTML = '<i class="fa fa-calendar" style="color:#bbb;"></i>';
    return '';
}
    
    function append_certification_details_of_document(data) {
        $('#certification_details_sheet').html('');
         let fi_statuss = [
           { 'id': "0", 'name': 'Pending' },
           { 'id': "1", 'name': 'Attached' }
          
        
        ];
        let certification_details_list = {
            data: data.data,
            columns: [
            { title:'mode', width:'0%',align:'center',type:'hidden'},
            { title:'id', width:'0%',align:'center',type:'hidden'},
            {title: 'P.O. No. /\n Enq. Ref. No.',width: '8%',align: 'center',readOnly: true},
            {title: 'Combo / Colour',width: '8%',align: 'center',readOnly: true},
            {title: 'P.O. Qty. /\n Sample Qty.',width: '6%',align: 'center',readOnly: true},
            {title: 'Shipment\n Qty.',width: '6%',align: 'center',readOnly: true},
            { title: 'Pcs. / Set', width: '6%', align: 'center',readOnly: true},
            {title: 'Cert. of Origin \n Ref. No.  ',width: '8%',align: 'center',readOnly: true },
            {title: 'Date',width: '8%',align: 'center',readOnly: true },
            {title: 'Inspection Cert. \n Ref. No.',width: '8%',align: 'center',readOnly: true},
            {title: 'Date ',width: '7%',align: 'center',readOnly: true},
            {title: 'Customs Shipping \n Bill Ref. No.',width: '8%',align: 'center',readOnly: true}, 
            {title: 'Date',width: '8%',align: 'center',readOnly: true },
           
            { title: 'Bill Of Exchange  \n Ref. No. ', width: '7%',align: 'center',readOnly: true}, 
            {title: 'Date',width: '8%',align: 'center',readOnly: true }, 
            { title: 'Letter of Under-taking \n Ref. No. ', width: '7%', align: 'center', readOnly: true },
            {title: 'Date',width: '8%',align: 'center',readOnly: true },  
            { title:'enquiry_id', width:'0%',align:'center',type:'hidden'},
        ],
            minDimensions: [4, 1],
            allowDeleteColumn: false,
            allowInsertRow: true,
            allowInsertColumn: false,
        };
    
        var certification_details_list_vm = new Vue({
            el: '#certification_details_sheet',
            mounted: function () {
                let spreadsheet = jexcel(this.$el, certification_details_list);
                Object.assign(this, spreadsheet);
            },
            methods: {
                submitData: function () {
                    let data = this.getData();
                    certification_document_details_vm(data);
                },
                
            }
        });

    }
    // ********************************************************************************

    // ******************************************************************************** 
    // GOODS RECEIVED DETAILS STARTS HERE 

    function get_goods_details_of_document() {
        var data = new FormData();
        data.append('enquiry_id', enquiry_id);
        let request = $.ajax({
            type: "POST",
            url: base_path + 'WorkInProcess/getgoodsDetailsOfDocument',
            data: data,
            processData: false,
            contentType: false,
            cache: false,
            success: function (data) {
                let resData = JSON.parse(data);
                append_goods_details_of_document(resData);
            },
            error: function () {
                console.log("Error");
            }
        });
    }
function safeCalendarRender(instance, cell, col, row, value) {

    // If value exists, NEVER override
    if (value && value !== '') {
        return value;
    }

    // Empty cell → show icon (only visual hint)
    cell.innerHTML = '<i class="fa fa-calendar" style="color:#bbb;"></i>';
    return '';
}
    
    function append_goods_details_of_document(data) {
        $('#goods_details_sheet').html('');
         let fi_statuss = [
           { 'id': "0", 'name': 'Pending' },
           { 'id': "1", 'name': 'Attached' }
          
        
        ];
        let goods_details_list = {
            data: data.data,
            columns: [
            { title:'mode', width:'0%',align:'center',type:'hidden'},
            { title:'id', width:'0%',align:'center',type:'hidden'},
            { title: 'P.O. No. /\n Enq. Ref. No.',width: '8%',align: 'center',readOnly: true},
            { title: 'Combo / Colour', width: '8%', align: 'center', readOnly: true},
            {title: 'P.O. Qty. /\n Sample Qty.',width: '6%',align: 'center',readOnly: true},
            {title: 'Shipment Qty.',width: '6%',align: 'center',readOnly: true},
            {title: 'Pcs. / Set',width: '6%',align: 'center',readOnly: true},
            {title: 'Goods Recd. Note\n Ref. No. ', width: '8%',align: 'center',readOnly: true},
             {title: 'Date ', width: '8%',align: 'center',readOnly: true},
            {title: 'GRN Received From',width: '8%',align: 'center',readOnly: true},
            {title: 'E Mail ID \n Mobile No.',width: '7%', align: 'center', readOnly: true},
            {title: 'Bill of Lading \n Ref. No. ',width: '7%',align: 'center',readOnly: true},  
            {title: 'Date ',width: '7%',align: 'center',readOnly: true},  
            {title: 'BL Received From',width: '7%', align: 'center',readOnly: true},
            {title: 'E Mail ID \n Mobile No.',width: '7%',align: 'center',readOnly: true},
        ],
            minDimensions: [4, 1],
            allowDeleteColumn: false,
            allowInsertRow: true,
            allowInsertColumn: false,
        };
    
        var goods_details_list_vm = new Vue({
            el: '#goods_details_sheet',
            mounted: function () {
                let spreadsheet = jexcel(this.$el, goods_details_list);
                Object.assign(this, spreadsheet);
            },
            methods: {
                submitData: function () {
                    let data = this.getData();
                    goods_document_details_vm(data);
                },
                
            }
        });


    }
    // ********************************************************************************

   
    // ******************************************************************************** 
    // GOODS payment DETAILS ENDS HERE 

    
    // ********************************************************************************

   

    // ******************************************************************************** 
    // SHIPPING PAYMENT DETAILS START HERE 

    function get_payment_details_of_document() {
        var data = new FormData();
        data.append('enquiry_id', enquiry_id);
        let request = $.ajax({
            type: "POST",
            url: base_path + 'WorkInProcess/getpaymentDetailsOfDocument',
            data: data,
            processData: false,
            contentType: false,
            cache: false,
            success: function (data) {
                let resData = JSON.parse(data);
                append_payment_details_of_document(resData);
            },
            error: function () {
                console.log("Error");
            }
        });
    }
function safeCalendarRender(instance, cell, col, row, value) {

    // If value exists, NEVER override
    if (value && value !== '') {
        return value;
    }

    // Empty cell → show icon (only visual hint)
    cell.innerHTML = '<i class="fa fa-calendar" style="color:#bbb;"></i>';
    return '';
}
    
    function append_payment_details_of_document(data) {
        $('#payment_details_sheet').html('');
         let doc_submission = [
           { 'id': "0", 'name': 'Direct to Consignee' },
           { 'id': "1", 'name': 'Through Bank' }
          
        
        ];

         let list_doc_sent = [
           { 'id': "0", 'name': 'Invoice' },
           { 'id': "1", 'name': 'Packing List' },
           { 'id': "2", 'name': 'Bill of Lading' },
           { 'id': "3", 'name': 'Certificate of Origin' },
           { 'id': "4", 'name': 'Insurance' },
           { 'id': "5", 'name': 'Inspection Certificate' },
           { 'id': "6", 'name': 'Customs Shipping Bill' },
           { 'id': "7", 'name': 'Bill of Exchange' },
           { 'id': "8", 'name': 'Letter of Undertaking If Any' },
          
        
        ];

        let bill_cleared = [
           { 'id': "0", 'name': 'Pending' },
           { 'id': "1", 'name': 'cleared' }
          
        
        ];
        let payment_details_list = {
            data: data.data,
            columns: [
            { title:'mode', width:'0%',align:'center',type:'hidden'},
            { title:'id', width:'0%',align:'center',type:'hidden'},
           {title: 'P.O. No. /\n Enq. Ref. No.',width: '8%',align: 'center',readOnly: true},
            {title: 'Combo / Colour',width: '8%',align: 'center',readOnly: true},
            {title: 'P.O. Qty. /\n Sample Qty.',width: '6%',align: 'center',readOnly: true},
            {title: 'Shipment\n Qty.',width: '6%',align: 'center',readOnly: true },
            {title: 'Pcs. / Set',width: '6%',align: 'center',readOnly: true},
             {title: 'Document\n Submission Mode',width: '8%',align: 'center',type: 'dropdown',source: doc_submission,readOnly: true},
            {title: 'List of Documents\n Sent or Submitted',width: '12%',align: 'center',type: 'dropdown',source: list_doc_sent,readOnly: true},
            {title: 'Airway Bill No.',width: '7%',align: 'center',readOnly: true},  
            {title: 'Date',width: '7%',align: 'center',type: 'calendar',readOnly: true},  
            {title: 'Bill Cleared Status\n By Consignee',width: '7%',align: 'center',type: 'dropdown',source: bill_cleared,readOnly: true},
            {title: 'Date',width: '7%',align: 'center',readOnly: true},
            { title:'enquiry_id', width:'0%',align:'center',type:'hidden'},
        ],
            minDimensions: [4, 1],
            allowDeleteColumn: false,
            allowInsertRow: true,
            allowInsertColumn: false,
        };
    
        var payment_details_list_vm = new Vue({
            el: '#payment_details_sheet',
            mounted: function () {
                let spreadsheet = jexcel(this.$el, payment_details_list);
                Object.assign(this, spreadsheet);
            },
            methods: {
                submitData: function () {
                    let data = this.getData();
                    payment_document_details_vm(data);
                },
                
            }
        });

        //payment_details_list_vm.submitData();
    }
    // ********************************************************************************

</script>

