<?php 
    $requestData = $requestData[0];
?>

<?php $this->load->view(CNFCOMPANY.'template/pageheader');?>
<link rel="stylesheet" type="text/css" href="<?php echo base_url();?>assets/css/datatables.min.css">
<link rel="stylesheet" type="text/css" href="<?php echo base_url();?>assets/css/bootstrap-datepicker.min.css" />
<link rel="stylesheet" type="text/css" href="<?php echo base_url();?>assets/css/select2.min.css" />
<link rel="stylesheet" type="text/css" href="<?php echo base_url();?>assets/css/uploadfile-order.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.css"  />
<link rel="stylesheet" type="text/css" href="<?php echo base_url();?>assets/css/wip.css" />

<!-- *********************** JEXCEL CSS LOADS HERE ************************-->
<link rel="stylesheet" type="text/css" href="<?= base_url() ?>assets/css/jexcelNew/jspreadsheet.css" />
<link rel="stylesheet" type="text/css" href="<?= base_url() ?>assets/css/jexcelNew/jsuites.css" />

<!-- *********************** JEXCEL SCRIPTS LOADS HERE ************************-->
<script type="text/javascript" src="<?php echo base_url(); ?>assets/js/ajax.js"></script>
<script type="text/javascript" src="<?php echo base_url(); ?>assets/js/vue.min.js"></script>
<script type="text/javascript" src="<?php echo base_url(); ?>assets/js/jexcelNew/jexcel.js"></script>
<script type="text/javascript" src="<?php echo base_url(); ?>assets/js/jexcelNew/jsuites.js"></script>
<script type="text/javascript" src="<?php echo base_url(); ?>assets/js/jexcel/numeral.min.js"></script>

<!-- *************** CUSTOM STYLE HERE ********* -->
<style>
table.table.tbl-procs-border {
    margin-bottom: 0;
}

 #shipping_details_sheet{
        min-height: 200px;
        position: relative;
        overflow: visible;
        pointer-events: auto;
    }
    #road_transport_details_sheet{
        min-height: 200px;
        position: relative;
        overflow: visible;
        pointer-events: auto;
    }
 #certification_details_sheet{
        min-height: 200px;
        position: relative;
        overflow: visible;
        pointer-events: auto;
    }

    #goods_details_sheet{
        min-height: 200px;
        position: relative;
        overflow: visible;
        pointer-events: auto;
    }
     #payment_details_sheet{
        min-height: 200px;
        position: relative;
        overflow: visible;
        pointer-events: auto;
    }

    

    


    

    
</style>

<body class="hold-transition layout-top-nav">
    <div class="wrapper">
        <?php $this->load->view(CNFCOMPANY . 'template/templateheader'); ?>
        <div class="content px-4">
            <!-- *********************** ORDER PROCESSING START HERE ************************-->
            <?php require('request_orderprocessing.php'); ?>
            <!-- *********************** ORDER PROCESSING ENDS HERE ************************-->

             <div class="card-header pb-3 bgc-white border-0 " style="">
                    <div class="card-title f-20">
                        <b style="font-size: 20px !important; padding-left: 5px; margin-left: 3px;color: #333">DOCUMENTATION PROCESS</b>
                    </div>
                </div>
                <div class="col-12 pb-3 px-0">
                    <div class="col-12 px-0" style="border-top: 1px solid #022b61;"></div>
                </div>
            
           
 <ul  id="mainTabs" class="nav nav-pills pt-2 px-3">
                    <li class="active"><a data-toggle="tab" href="#order_entry">ORDER ENTRY</a></li>
                    <li><a data-toggle="tab" href="#packing">PACKING </a></li>
                    <li><a data-toggle="tab" href="#cad">DOCUMENTATION DETAILS</a></li>
                    
                    <div class="pull-right">
                    <a id="backbtns" class="btn custbtn btn-sm mx-3 btn-royal-blue btn-text-slide-x">Back</a>
                    </div>
                </ul>

                    <div class="tab-content mt-1">
                        <div id="order_entry" class="tab-pane fade in active">
                           <ul class="nav nav-tabs order-entry d-flex">
    <li class="active"><a data-toggle="tab" href="#combo_colour">Combo / Colour Wise Qty. Break-up</a></li>
    <li><a data-toggle="tab" href="#po_wise_delivery">P.O. Wise Delivery Schedule</a></li>
    <li><a data-toggle="tab" href="#complete_garment">DETAILS OF CONSIGNEE & LOGISTICS FIRMS</a></li>
</ul>

<div class="tab-content p-t20">
    <div id="combo_colour" class="tab-pane fade in active">
        <div class="mb-3 pl-0 ml-2 text-royal-blue f-14 txt-upcs">Combo / Colour Wise Qty. Break-up</div>
        <div id="comboColourSizeSheet" class="table-responsive"></div>
        <!-- pagination -->
        <div class="col-12 text-right pr-3 py-3">
            
           <!-- <button class="btn btn-sm btn-royal-blue  px-3 pag-active">1</button>
             -->
           <button class="btn btn-sm btn-royal-blue btn-text-slide-x px-3 pag-active"  style="color: white!important;">1</button>
           
            <span class="mar-lr-10 bf-af-pg">...</span>
            <a class="btn btn-sm btn-royal-blue order-entry btnNext"> 
                Next <i class="btn-text-2 move-right fa fa-arrow-right text-120 align-text-bottom mr-2"></i>
            </a>
            
        </div>
         <!-- FORM DETAILS STARTS HERE -->
<div class="col-12 pr-3 py-3">
    
</div>

<div class="col-12 pr-3 py-3">
    <label class="cus-label"> Attachment </label>
    
   
    
    <div class="row">
        <ul class="upload-list-view orderEntryImageView" style="list-style: none;">
        </ul>
    </div>
</div>


<!-- FORM DETAILS ENDS HERE -->

       

    </div>
    <div id="po_wise_delivery" class="tab-pane fade in">
        <div class="mb-3 pl-0 ml-2 text-royal-blue f-14 txt-upcs">P.O. Wise Delivery Schedule</div>
        <div id="poSizeWiseSheet" class="table-responsive"></div>
        <!-- pagination -->
        <div class="col-12 text-right pr-3 py-3">
            <a class="btn btn-sm btn-royal-blue order-entry btnPrevious">
                <i class="btn-text-2  move-left fa fa-arrow-left text-120 align-text-bottom mr-2"></i> Previous
            </a>
            <span class="mar-lr-10 bf-af-pg">...</span>
            <button class="btn btn-sm btn-royal-blue px-3 pag-active" style="color: white!important;">2</button>
            <span class="mar-lr-10 bf-af-pg">...</span>
            <a class="btn btn-sm btn-royal-blue order-entry btnNext">
                Next <i class="btn-text-2 move-right fa fa-arrow-right text-120 align-text-bottom mr-2"></i>
            </a>
           
        </div>

    </div>
   
   
    <div id="complete_garment" class="tab-pane fade">
        <div class="mb-3 pl-0 ml-2 text-royal-blue f-14 txt-upcs">DETAILS OF CONSIGNEE & LOGISTICS FIRMS</div>
          <div id="consignee_details" class="table-responsive"></div>
        <!-- pagination -->
        <div class="col-12 text-right pr-3 py-3">
            <a class="btn btn-sm btn-royal-blue order-entry btnPrevious">
                <i class="btn-text-2  move-left fa fa-arrow-left text-120 align-text-bottom mr-2"></i> Previous
            </a>
            <span class="mar-lr-10 bf-af-pg">...</span>
            <button class="btn btn-sm btn-royal-blue px-3 pag-active" style="color: white!important;">3</button>
           
        </div>

    </div>
</div>


                        </div>

                         <div id="packing" class="tab-pane fade">
                            <?php 
    $packingHead = $packingDetails['packingDetails'];
    //echo sizeof($packingDetails['packingDetails']);
    // echo "<pre>";
    // print_r($packingHead);
    // echo "</pre>";
 ?> 
 <ul class="nav nav-tabs sample d-flex">
    <li class="active"><a data-toggle="tab" href="#sample_submission_details">PACKING DETAILS</a></li>
</ul>

<!-- <div class="tab-content p-t20">

    <div class="nav nav-tabs sample d-flex">PACKING DETAILS
        
        <?php if(sizeof($packingHead) > 0) { ?>
            <div class="pull-right" style="float: right !important;">
        <a id="backbtns" style=" text-transform: none!important;font-size: 13px !important;" class="btn custbtn btn-sm mx-3 btn-royal-blue btn-text-slide-x" href="<?php echo base_url(); ?>WorkInProcess/assortmentType/<?php echo urlencode(base64_encode($VarEnqId)) ?>/edit">Edit Assortment Type</a>
        </div>
        <?php } else { ?>
             <div class="pull-right" >
        <a id="backbtns" style=" text-transform: none!important;" class="btn custbtn btn-sm mx-3 btn-royal-blue btn-text-slide-x" href="<?php echo base_url(); ?>WorkInProcess/assortmentType/<?php echo urlencode(base64_encode($VarEnqId)) ?>">Add Assortment type</a>
         </div>
        <?php }  ?>
       </div>

        </div>
        <div> -->
            <div class="tab-content " style="padding-top: 10px;">
    <div class="nav nav-tabs sample d-flex justify-content-between align-items-center text-royal-blue pt-10 ">
        <span style="padding-left: 15px;">PACKING DETAILS</span>
       
    </div>
</div>


<ul class="nav nav-tabs sample d-flex" style="padding-top: 10px;">
    <?php
        foreach ($packingHead as $key => $valueHead) {
            $assort_typee = $valueHead['assortment_type'];
            if( $assort_typee == "1" || $assort_typee == "2" || $assort_typee == "3" || $assort_typee == "4") {
        ?>
            <li class="<?php if($key == 0) echo ' active'?>">
                <a data-toggle="tab" href="#dying_cost_grid_<?php echo $valueHead['pck_id']; ?>"><?php echo $valueHead['po_enq']; ?></a>
            </li>

    <?php  } else { ?>
        <li class="<?php if($key == 0) echo ' active'?>">
            <a data-toggle="tab" href="#dying_cost_grid_a<?php echo $valueHead['assortment_type']; ?>_<?php echo $valueHead['pck_id']; ?>"><?php echo $valueHead['po_enq']; ?></a>
        </li>
    <?php  } }  ?>
</ul>

<div class="tab-content p-t20">
    <?php 
        foreach ($packingHead as $key => $valueHead) 
        { 
            $assort_typee = $valueHead['assortment_type'];
            if( $assort_typee == "1" || $assort_typee == "2" || $assort_typee == "3" || $assort_typee == "4") {
    ?>
        
        <div id="dying_cost_grid_<?php echo $valueHead['pck_id']; ?>" class="tab-pane fade <?php if($key == 0) echo ' in active'?>">
            <div class="mb-3  ml-2 text-royal-blue f-14 " style="padding-left: 15px;">
        <span class="text-bold text-royal-blue" >PO.NO : <?php echo $valueHead['po_enq']; ?>&nbsp;&nbsp;/&nbsp;&nbsp;ASSORTMENT TYPE  : <?php echo $valueHead['assort_type_name']; ?></span>
                <!-- <span class="text-bold text-royal-blue">/ASSORTMENT TYPE: <?php echo $valueHead['assort_type_name']; ?></span>  -->
            </div>
            <div id="packingTables<?php echo $valueHead['pck_id']; ?>"></div>
             <a href="<?= base_url('request/Packingrequest/index/' . urlencode(base64_encode($VarEnqId)) . '/' . urlencode(base64_encode($assort_typee)). '/' . urlencode(base64_encode($valueHead['po_enq'])).'/' . urlencode(base64_encode($reqId))) ?>" 
   class="btn btn-info btn-sm">
    PACKING REQUEST
</a> 
            
        </div> 
         
    <?php } 
        else if( $assort_typee == "5" || $assort_typee == "6" || $assort_typee == "7" || $assort_typee == "8") 
        { 
    ?>
    <div id="dying_cost_grid_a<?php echo $valueHead['assortment_type'] ?>_<?php echo $valueHead['pck_id']; ?>" class="tab-pane fade <?php if($key == 0) echo ' in active'?>">
    <?php 
        foreach ($valueHead['packingTableData'] as $key1 => $itemsPacking) 
        {
            $assort_idd = 'aa'.$itemsPacking['details']['pck_id']. $itemsPacking['details']['enquiry_id']. $itemsPacking['details']['pck_combo_color_id'];
    ?>   
        <div class="mb-1 pl-0 ml-2 text-royal-blue f-14 ">
                <span class="text-bold text-royal-blue">PO.NO : </span><?php echo $valueHead['po_enq']; ?> 
                <span class="text-bold text-royal-blue">&nbsp;&nbsp;/&nbsp;&nbsp;  ASSORTMENT TYPE11 - <?php echo $key1+1?>: </span> <?php echo $valueHead['assort_type_name']; ?>
        </div>
        <div id="packingTables<?php echo $assort_idd ?>">

           
        </div>
        <a href="<?= base_url('request/Packingrequest/index/' . urlencode(base64_encode($VarEnqId)) . '/' . urlencode(base64_encode($assort_typee)). '/' . urlencode(base64_encode($valueHead['po_enq'])).'/' . urlencode(base64_encode($reqId))) ?>" 
   class="btn btn-info btn-sm">
    PACKING REQUEST
</a> 
        
        <?php $ponumber=$valueHead['po_enq'];?>
         <!-- <div class="card-footer clearfix bgc-white border-0 p-3">
            <button class="btn btn-info btn-sm mar-l-5rem pull-right" id="savePckAss<?php echo $assort_idd; ?>_btn">Packing Request</button>
        </div> -->
         <!-- <a href="<?= base_url('request/Packingrequest/index/' . urlencode(base64_encode($VarEnqId)) . '/' . urlencode(base64_encode($assort_typee)). '/' . urlencode(base64_encode($ponumber))) ?>" 
   class="btn btn-info btn-sm">
    PACKING REQUEST22
</a> -->
         
    <?php } echo '</div>'; 
    
    }
     
    } ?>  
     
</div>
 


<!-- COMMON TABLES STARTS HERE -->
<div class="card border-0">
    <div class="card-header p-3 border-0 bgc-white tbl-head mt-5 mb-1">
        <div class="card-title text-white f-14 text-500"> PACKING DETAILS</div>
    </div>
    <div class="card-body border-0 p-0 collapse show">
        <div class="table-responsive">
            <div id="componentWisePackingCodeDetails" class="col-12 p-0"></div>
        </div>
    </div>
   
</div>
</div>
                        <div id="cad" class="tab-pane fade">
                            <ul class="nav nav-tabs order-entry d-flex">
   
      <li class="active" ><a data-toggle="tab" href="#shipping_details">SHIPPING DETAILS  </a></li>
      <li><a data-toggle="tab" href="#road_transport_details">ROAD TRANSPORT DETAILS </a></li>
      <li><a data-toggle="tab" href="#certification_details">CERTIFICATION DETAILS</a></li>
      <li><a data-toggle="tab" href="#goods_received_details">GOODS RECEIVED DETAILS </a></li>
    
    
</ul>

<div class="tab-content p-t20">
    
    <div id="shipping_details" class="tab-pane fade in active">
        <div class="mb-3 pl-0 ml-2 text-royal-blue f-14 txt-upcs">SHIPPING DOCUMENTATION DETAILS (TO CLEARING & FORWARDING)</div>
        <div id="shipping_details_sheet" class="table-responsive"></div>
        <!-- pagination -->
         <div class="d-flex justify-content-end">
         <button class="btn btn-info btn-sm mar-l-5rem" id="Raise_Export_invoice_btn">Raise Export Invoice</button>
         
            <span class="mar-lr-10 bf-af-pg">...</span>
            <button class="btn btn-sm btn-royal-blue px-3 pag-active" style="color: white!important;">1</button>
            <span class="mar-lr-10 bf-af-pg">...</span>
            <a class="btn btn-sm btn-royal-blue order-entry btnNext">
                Next <i class="btn-text-2 move-right fa fa-arrow-right text-120 align-text-bottom mr-2"></i>
            </a>
            <button class="btn btn-info btn-sm mar-l-5rem" id="shipping_document_details_btn">SAVE</button>
        </div>
        </div>

    </div>
    <div id="road_transport_details" class="tab-pane fade">     
        <div class="mb-3 pl-0 ml-2 text-royal-blue f-14 txt-upcs">ROAD TRANSPORT DETAILS - PORT CONNECTIVITY.</div>   
        <div id="road_transport_details_sheet" class="table-responsive"></div>
        <!-- pagination -->
        <div class="col-12 text-right pr-3 py-3">
            <a class="btn btn-sm btn-royal-blue order-entry btnPrevious">
                <i class="btn-text-2  move-left fa fa-arrow-left text-120 align-text-bottom mr-2"></i> Previous
            </a>
            <span class="mar-lr-10 bf-af-pg">...</span>
            <button class="btn btn-sm btn-royal-blue px-3 pag-active" style="color: white!important;">2</button>
            <span class="mar-lr-10 bf-af-pg">...</span>
            <a class="btn btn-sm btn-royal-blue order-entry btnNext">
                Next <i class="btn-text-2 move-right fa fa-arrow-right text-120 align-text-bottom mr-2"></i>
            </a>
            <button class="btn btn-info btn-sm mar-l-5rem" id="road_document_details_btn">SAVE</button>
        </div>

    </div>
    <div id="certification_details" class="tab-pane fade">
        <div class="mb-3 pl-0 ml-2 text-royal-blue f-14 txt-upcs">CERTIFICATION DETAILS</div>
        <div id="certification_details_sheet"  class="table-responsive"></div>
        <!-- pagination -->
        <div class="col-12 text-right pr-3 py-3">
            <a class="btn btn-sm btn-royal-blue order-entry btnPrevious">
                <i class="btn-text-2  move-left fa fa-arrow-left text-120 align-text-bottom mr-2"></i> Previous
            </a>
            <span class="mar-lr-10 bf-af-pg">...</span>
            <button class="btn btn-sm btn-royal-blue px-3 pag-active" style="color: white!important;">3</button>
            <span class="mar-lr-10 bf-af-pg">...</span>
            <a class="btn btn-sm btn-royal-blue order-entry btnNext">
                Next <i class="btn-text-2 move-right fa fa-arrow-right text-120 align-text-bottom mr-2"></i>
            </a>
            <button class="btn btn-info btn-sm mar-l-5rem" id="certification_document_details_btn">SAVE</button>
        </div>
    </div>
    <div id="goods_received_details" class="tab-pane fade">
        <div class="mb-3 pl-0 ml-2 text-royal-blue f-14 txt-upcs">GOODS RECEIVED DETAILS FROM CLEARING & FORWARDING AGENTS</div>
        <div id="goods_details_sheet" class="table-responsive"></div>
        <!-- pagination -->
        <div class="col-12 text-right pr-3 py-3">
            <a class="btn btn-sm btn-royal-blue order-entry btnPrevious">
                <i class="btn-text-2  move-left fa fa-arrow-left text-120 align-text-bottom mr-2"></i> Previous
            </a>
            <span class="mar-lr-10 bf-af-pg">...</span>
            <button class="btn btn-sm btn-royal-blue px-3 pag-active" style="color: white!important;">4</button>
             <span class="mar-lr-10 bf-af-pg">...</span>
            <!-- <a class="btn btn-sm btn-royal-blue order-entry btnNext">
                Next <i class="btn-text-2 move-right fa fa-arrow-right text-120 align-text-bottom mr-2"></i>
            </a> -->
            <button class="btn btn-info btn-sm mar-l-5rem" id="goods_document_details_btn">SAVE</button>
        </div>

    </div>
    <div id="document_payment_details" class="tab-pane fade">
      
    </div>

    
     <div class="mb-3 pl-0 ml-2 text-royal-blue f-14 txt-upcs">DOCUMENTS FOR PAYMENT CLEARANCE</div>
          <div id="payment_details_sheet" class="table-responsive"></div>
           <!-- pagination -->
        <div class="col-12 text-right pr-3 py-3">
             
            <button class="btn btn-info btn-sm mar-l-5rem" id="payment_document_details_btn">SAVE</button>
        </div>

        <div class="card border-0">
                <div class="card-header p-3 border-0 bgc-white tbl-head mb-1">
                    <div class="card-title text-white f-14 text-500">DOCUMENT REQUEST</div>
                </div>
                <div id="cadRequest"></div>
            </div>
            
            <div class="card border-0 mar-t-3">
                <div class="card-header p-3 border-0 bgc-white tbl-head mb-1">
                    <div class="card-title text-white f-14 text-500">ATTACHMENT & REFERENCE DETAILS</div>
                </div>
                <div id="attachReference"></div>
            </div>

             <form class="row no-rad-form add-form-mar mar-t-3" id="reqOrderProcessingForm">
                <div class="row">
                    <!-- First Column -->
                    <div class="col-sm-4">
                        <div class="form-group row">
                            <div class="col-sm-4 col-form-label text-sm-right pr-0">
                                <label for="id-form-field-focus-1" class="mb-0">
                                    <span class="mandatory">*</span>Request Type
                                </label>
                            </div>
                            <div class="col-sm-8">
                                <select class="cus-sel form-control js-example-basic-single mgmt" id="req_type" name="req_type" readonly>
                                    <option value="" disabled hidden>Select</option>
                                    <option value="REGULAR" <?php if($requestData['req_type']=="REGULAR") echo "selected=\"selected\""; ?> >REGULAR</option>
                                    <option value="PRIORITY" <?php if($requestData['req_type']=="PRIORITY") echo "selected=\"selected\""; ?> >PRIORITY</option>
                                    <option value="HIGH PRIORITY" <?php if($requestData['req_type']=="HIGH PRIORITY") echo "selected=\"selected\""; ?> >HIGH PRIORITY</option>
                                    <option value="IMMEDIATE" <?php if($requestData['req_type']=="IMMEDIATE") echo "selected=\"selected\""; ?> >IMMEDIATE</option>
                                </select>
                                <div class="herr" id="err_req_type"></div>
                            </div>
                        </div>
                        <div class="form-group row">
                            <div class="col-sm-4 col-form-label text-sm-right pr-0">
                                <label for="id-form-field-focus-1" class="mb-0">
                                    <span class="mandatory">*</span>Request Date & Time
                                </label>
                            </div>
                            <div class="col-sm-8">
                                <input type="text" id="req_date" name="req_date" class="form-control" readonly value="<?php echo $requestData["req_date"]?>" placeholder="Auto Update">
                                <div class="herr" id="err_req_date"></div>
                            </div>

                        </div>
                        <div class="form-group row">
                            <div class="col-sm-4 col-form-label text-sm-right pr-0">
                                <label for="id-form-field-focus-1" class="mb-0">
                                Cutoff Date & Time
                                </label>
                            </div>
                            <div class="col-sm-8">
                                <input type="text" id="cutoff_date" name="cutoff_date" class="form-control date" placeholder="Free Select" value="<?php echo $requestData["cutoff_date"]?>" readonly>
                                <div class="herr" id="err_cutoff_date"></div>
                            </div>
                        </div>
                        <div class="form-group row">
                            <div class="col-sm-4 col-form-label text-sm-right pr-0">
                                <label for="id-form-field-focus-1" class="mb-0">
                                    <span class="mandatory">*</span>Merchant Note
                                </label>
                            </div>
                            <div class="col-sm-8">
                                <textarea id="merchant_note" name="merchant_note" class="form-control h-90" placeholder="Auto Update" readonly><?php echo $requestData["merchant_note"]?></textarea>
                                <div class="herr" id="err_merchant_note"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Second Column -->
                    <div class="col-sm-4">
                        <div class="form-group row">
                            <div class="col-sm-4 col-form-label text-sm-right pr-0">
                                <label for="id-form-field-focus-1" class="mb-0">
                                    <span class="mandatory">*</span>Authorization Status
                                </label>
                            </div>
                            <div class="col-sm-8">
                                <!-- <input type="text" class="form-control mgmt" id="auth_status" name="auth_status" autocomplete="off" placeholder="Auto Update" value="<?php echo $requestData['auth_status']; ?>"> -->
                                <select class="cus-sel form-control js-example-basic-single mgmt" id="auth_status" name="auth_status">
                                    <option value="" disabled hidden>Select</option>
                                    <option value="0" <?php if($requestData['mgmt_approval']=="0") echo "selected=\"selected\""; ?>>PENDING</option>
                                    <option value="3" <?php if($requestData['mgmt_approval']=="3") echo "selected=\"selected\""; ?>>PENDING-RR</option>
                                    <option value="1" <?php if($requestData['mgmt_approval']=="1") echo "selected=\"selected\""; ?>>AUTHORIZED</option>
                                    <option value="2" <?php if($requestData['mgmt_approval']=="2") echo "selected=\"selected\""; ?>>DECLINED</option>
                                </select>
                                <div class="herr" id="err_auth_status"></div>
                            </div>
                        </div>
                        <div class="form-group row">
                            <div class="col-sm-4 col-form-label text-sm-right pr-0">
                                <label for="id-form-field-focus-1" class="mb-0">
                                    <span class="mandatory">*</span>Authorization Type
                                </label>
                            </div>
                            <div class="col-sm-8">
                                <input type="text" class="form-control mgmt" id="auth_type" name="auth_type" autocomplete="off" placeholder="Auto Update" value="<?php echo $requestData['auth_type']; ?>">
                                <div class="herr" id="err_auth_type"></div>
                            </div>

                        </div>
                        <div class="form-group row">
                            <div class="col-sm-4 col-form-label text-sm-right pr-0">
                                <label for="id-form-field-focus-1" class="mb-0">
                                Authorized By
                                </label>
                            </div>
                            <div class="col-sm-8">
                                <input type="text" class="form-control mgmt" id="auth_by" name="auth_by" autocomplete="off" placeholder="Auto Update" value="<?php echo $requestData['auth_name']; ?>">
                                <div class="herr" id="err_auth_by"></div>
                            </div>
                        </div>
                        <div class="form-group row">
                            <div class="col-sm-4 col-form-label text-sm-right pr-0">
                                <label for="id-form-field-focus-1" class="mb-0">
                                    <span class="mandatory">*</span>Authorized Date & Time
                                </label>
                            </div>
                            <div class="col-sm-8">
                                <input type="text" class="form-control mgmt" id="auth_date" name="auth_date" autocomplete="off" placeholder="Auto Update" value="<?php echo $requestData['auth_date']; ?>">
                                <div class="herr" id="err_auth_date"></div>
                            </div>
                        </div>
                        <div class="form-group row">
                            <div class="col-sm-4 col-form-label text-sm-right pr-0">
                                <label for="id-form-field-focus-1" class="mb-0">
                                    <span class="mandatory">*</span>Management Remarks
                                </label>
                            </div>
                            <div class="col-sm-8">
                                <input type="text" class="form-control mgmt" id="mgmt_remark" name="mgmt_remark" autocomplete="off" placeholder="Auto Update" value="<?php echo $requestData['mgmt_remark']; ?>">
                                <div class="herr" id="err_mgmt_remark"></div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Third Column -->
                    <div class="col-sm-4">
                        <div class="form-group row">
                            <div class="col-sm-4 col-form-label text-sm-right pr-0">
                                <label for="id-form-field-focus-1" class="mb-0">
                                    <span class="mandatory">*</span>Request Status
                                </label>
                            </div>
                            <div class="col-sm-8">
                                 <select class="cus-sel form-control mgmt js-example-basic-single" id="req_status" name="req_status">
                                    <option value="" disabled hidden>Select</option>
                                    <option value="0" <?php if($requestData['deprt_approval']=="0") echo "selected=\"selected\""; ?>>PENDING</option>
                                    <option value="1" <?php if($requestData['deprt_approval']=="1") echo "selected=\"selected\""; ?>>ACCEPTED</option>
                                </select>
                                <div class="herr" id="err_req_status"></div>
                            </div>
                        </div>
                        <div class="form-group row">
                            <div class="col-sm-4 col-form-label text-sm-right pr-0">
                                <label for="id-form-field-focus-1" class="mb-0">
                                    <span class="mandatory">*</span>Assigned CAD Queue No.
                                </label>
                            </div>
                            <div class="col-sm-8">
                                <input type="text" class="form-control mgmt" id="queue_no" name="queue_no" placeholder="Auto Update" value="<?php echo $requestData['ref_queue_no']; ?>">
                                <div class="herr" id="err_queue_no"></div>
                            </div>

                        </div>
                        <div class="form-group row">
                            <div class="col-sm-4 col-form-label text-sm-right pr-0">
                                <label for="id-form-field-focus-1" class="mb-0">
                                Q. No. Assigned Date & Time
                                </label>
                            </div>
                            <div class="col-sm-8">
                                <input type="text" class="form-control mgmt" id="que_assign_date" name="que_assign_date" placeholder="Auto Update" value="<?php echo $requestData['que_assign_date']; ?>">
                                <div class="herr" id="err_que_assign_date"></div>
                            </div>
                        </div>
                        <div class="form-group row">
                            <div class="col-sm-4 col-form-label text-sm-right pr-0">
                                <label for="id-form-field-focus-1" class="mb-0">
                                    <span class="mandatory">*</span>CAD Dept. Remarks
                                </label>
                            </div>
                            <div class="col-sm-8">
                                <textarea rows="5" id="dep_remarks" name="dep_remarks" class="form-control h-90 mgmt" placeholder="Auto Update"><?php echo $requestData['dep_remarks']; ?></textarea>
                                <div class="herr" id="err_dep_remarks"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12 pr-3 pt-3">
                        <label class="cus-label"> Attachment </label>
                    </div>
                    
                    <div class="row">
                        <ul class="upload-list-view ImageView" style="list-style: none;">
                        </ul>
                    </div>

                    <!-- <div class="col-12 text-right pr-3 py-3">                
                        <a class="btn btn-info btn-sm mar-l-5rem" id="getValues">SAVE</a>
                    </div> -->
                </div>
            </form>





</div>


                        </div>
                        
                </div>
          
        </div>

        

        <?php $this->load->view(CNFCOMPANY . 'template/templatefooter'); ?>
        <div class="control-sidebar-bg"></div>
    </div>
    <!-- <script src="<?php echo base_url();?>assets/js/datatables.min.js"></script> -->
   
    <script>
        var enquiry_id = <?php echo $VarEnqId; ?>;
        var reqId = <?php echo $reqId; ?>;
    </script>

    <script src="<?php echo base_url();?>assets/js/datatables.min.js"></script>
        <?php $this->load->view(CNFCOMPANY . 'template/pagefooter'); ?>

        <!-- <script type="text/javascript" src="<?php echo base_url(); ?>assets/js/jquery.uploadfile.min.js?s=<?php echo str_rand(5) ?>"></script>
        <script type="text/javascript" src="<?php echo base_url(); ?>assets/js/bootstrap-datepicker.min.js"></script>
        <script type="text/javascript" src="<?php echo base_url(); ?>assets/js/loadingoverlay.min.js"></script>
        <script type="text/javascript" src="<?php echo base_url(); ?>assets/ace/node_modules/sweetalert2/dist/sweetalert2.all.js"></script>
     -->

        
    <script type="text/javascript" src="<?php echo base_url(); ?>assets/js/jquery.uploadfile.min.js?s=<?php echo str_rand(5) ?>"></script>
    <script type="text/javascript" src="<?php echo base_url(); ?>assets/js/bootstrap-datepicker.min.js"></script>
    <script type="text/javascript" src="<?php echo base_url(); ?>assets/js/loadingoverlay.min.js"></script>
    <script type="text/javascript" src="<?php echo base_url(); ?>assets/ace/node_modules/sweetalert2/dist/sweetalert2.all.js"></script>
    <script type="text/javascript" src="<?php echo base_url(); ?>assets/custom/request/cad/documentDeptDetails.js"></script>
    <script type="text/javascript" src="<?php echo base_url(); ?>assets/custom/datepair.js"></script>
    <script type="text/javascript" src="<?php echo base_url(); ?>assets/js/select2.min.js"></script>
    <link rel="stylesheet"
 href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    

    <script>

        $(document).ready(function() {

            $(".mgmt").prop('disabled', true);

            function matchStart(params, data) {
                params.term = params.term || '';
                if (data.text.toUpperCase().indexOf(params.term.toUpperCase()) == 0) {
                    return data;
                }
                return false;
            }

            $('.js-example-basic-single').select2({
                placeholder: "Select",
                matcher: function(params, data) {
                    return matchStart(params, data);
                },
            });

            $('b[role="presentation"]').hide();
            $('.select2-selection__arrow').append('<span class="arrow-select2-ji"><span>');
            
        });

    </script>