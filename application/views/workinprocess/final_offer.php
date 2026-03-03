    <?php $this->load->view(CNFCOMPANY.'template/pageheader');?>
    <link rel="stylesheet" type="text/css" href="<?php echo base_url();?>assets/css/datatables.min.css">
    <link rel="stylesheet" type="text/css" href="<?php echo base_url();?>assets/css/bootstrap-datepicker.min.css" />
    <link rel="stylesheet" type="text/css" href="<?php echo base_url();?>assets/css/select2.min.css" />
    <link rel="stylesheet" type="text/css" href="<?php echo base_url();?>assets/css/uploadfile-order.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.css"  />
    <link rel="stylesheet" type="text/css" href="<?php echo base_url();?>assets/css/wip.css" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">

    <!-- *********************** JEXCEL CSS LOADS HERE ************************-->
    <link rel="stylesheet" type="text/css" href="<?= base_url() ?>assets/css/jexcelNew/jspreadsheet.css" />
    <link rel="stylesheet" type="text/css" href="<?= base_url() ?>assets/css/jexcelNew/jsuites.css" />

    <!-- *********************** JEXCEL SCRIPTS LOADS HERE ************************-->
      <script>
            var enquiry_id = <?php echo $VarEnqId; ?>;
        </script>
    <script type="text/javascript" src="<?php echo base_url(); ?>assets/js/ajax.js"></script>
    <script type="text/javascript" src="<?php echo base_url(); ?>assets/js/vue.min.js"></script>
    <script type="text/javascript" src="<?php echo base_url(); ?>assets/js/jexcelNew/jexcel.js"></script>
    <script type="text/javascript" src="<?php echo base_url(); ?>assets/js/jexcelNew/jsuites.js"></script>
    <script type="text/javascript" src="<?php echo base_url(); ?>assets/js/jexcel/numeral.min.js"></script>
    <script type="text/javascript" src="<?php echo base_url();?>assets/js/new/adminlte.js"></script>
    <script src="<?php echo base_url(); ?>assets/js/jquery.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/custom/wipdetailsoffer.js"></script>
    <script type="text/javascript" src="<?php echo base_url(); ?>assets/custom/wipdetails.js"></script>
          




    <!-- *************** CUSTOM STYLE HERE ********* -->
    <style>
    table.table.tbl-procs-border {
        margin-bottom: 0;
    }

    #table-responsive{
        min-height: unset;
        overflow: unset;
        
    }
        #comboColourSizeSheet{
        min-height: 200px;
        position: relative;
        overflow: visible;
        pointer-events: auto;
                }

                #poSizeWiseSheet{
        min-height: 200px;
        position: relative;
        overflow: visible;
        pointer-events: auto;
                }
                #oe_component_intake_wise{
        min-height: 200px;
        position: relative;
        overflow: visible;
        pointer-events: auto;
                }
            
    #poWiseDelivery {
        min-height: 200px;
        position: relative;
        overflow: visible;
        pointer-events: auto;
    }
    #oe_complete_process {
        min-height: 200px;
        position: relative;
        overflow: visible;
        pointer-events: auto;
    }
    #cad_requirementDetails{
        min-height: 200px;
        position: relative;
        overflow: visible;
        pointer-events: auto;
    }
    #sample_submissionDetails{
        min-height: 200px;
        position: relative;
        overflow: visible;
        pointer-events: auto;
    }
    #embellishmentVendorDetails{
        min-height: 200px;
        position: relative;
        overflow: visible;
        pointer-events: auto;
    }
    .table-responsive.cus-ovrflw {
        min-height: 200px;
        max-height: 650px; 
        overflow-x: auto;
        overflow-y: auto;
        
        
    }
    #embellishmentDetails{
        min-height: 200px;
        position: relative;
        overflow: visible;
        pointer-events: auto;
        
    }
    #samplingApprovalDetails{
        min-height: 200px;
        position: relative;
        overflow: visible;
        pointer-events: auto;
        

    }
    #bom1requirementQtyConsolidated{
        min-height: 200px;
        position: relative;
        overflow: visible;
        pointer-events: auto;
    }
    #bom1_sourcingDetails{
        min-height: 200px;
        position: relative;
        overflow: visible;
        pointer-events: auto;
    }
    #samplingApprovalDetails2{
        min-height: 200px;
        position: relative;
        overflow: visible;
        pointer-events: auto;
        
    }

    #bom2_sourcingDetails{
        min-height: 200px;
        position: relative;
        overflow: visible;
        pointer-events: auto;
    }
    #bom2requirementQtyConsolidated{
        min-height: 200px;
        position: relative;
        overflow: visible;
        pointer-events: auto;
    }

    #finalInspectionStandardsDetails{
        min-height: 200px;
        position: relative;
        overflow: visible;
        pointer-events: auto;
    }
    #consignee_details{
        min-height: 200px;
        position: relative;
        overflow: visible;
        pointer-events: auto;
    }



    .table-responsive.cus-ovrflw {
    transition: max-height 0.3s ease;
    }

    .card-title1 {
        color: white; /* Text color */
        text-align: center; /* Center text horizontally */
        font-size: 12px; /* Font size */
        font-weight: 500; /* Font weight */
    }


    /* #BOM1requirementDetails > .jexcel_content {
        overflow: unset !important;
    
    } */

    /* #BOM1requirementDetails > .jexcel_content {
        /* overflow: unset !important;
        max-height: 600px;
        overflow-y: auto;
        overflow-x: hidden;
        
        line-height: 10px;
        position: relative; */
        overflow-x: hidden;  /* Allow dropdowns to appear outside */
        /* max-height: 600px;
        overflow-y: auto; */
            
    
    }

    #BOM1requirementDetails > .jexcel_content {
    
        max-width: 100%;
    overflow-x: auto;
        overflow: visible !important;  
        
            
    
    } */

    #BOM1requirementDetails  {
        min-height: 200px;
        position: relative;
        overflow: visible;
        pointer-events: auto;
        
    }


    #BOM2requirementDetails{
        min-height: 200px;
        position: relative;
        overflow: visible;
        pointer-events: auto;
    }

    #BOM2requirementDetails > .jexcel_content {
        overflow: unset !important;
    }

    .your-dropdown-class {
        z-index: 9999; /* Increase the z-index to ensure it is on top */
    }
    

    .mb-3 {
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding: 0 20px;
            }

            /* Fullscreen button styling */
            #fullscreen-toggle , #fullscreen-toggle1{
                background-color: #ebecec; /* YouTube Red */
                color: #022b61; /* Icon color */
                font-size: 20px; /* Icon size */
                
                
                border-color: #D0D1D1;
                border: none; /* Remove default border */
                border: none; /* Remove default border */
                border-radius: 15%; /* Rounded button */
            
                cursor: pointer; /* Pointer cursor on hover */
                transition: background-color 0.3s ease, transform 0.3s ease; /* Smooth hover effect */
            }

            /* Hover effect for the button */
            #fullscreen-toggle:hover , #fullscreen-toggle1:hover{
                background-color: #022b61; /* Darker red (similar to YouTube hover effect) */
                color: white; /* Icon color */
                transform: scale(1.1); /* Slightly enlarge the button */
            }

            /* Optional: Button focus effect for accessibility */
            #fullscreen-toggle:focus,#fullscreen-toggle1:focus {
                outline: none; /* Remove outline on focus */
            
            }

            /* Icon adjustment (optional, in case you need more control over the icon) */
            #fullscreen-toggle i,#fullscreen-toggle1 i {
                font-size: 10x; /* Adjust icon size */
            }



    #requirement, #requirement2 {
        width: 100%;
        max-height: 90vh; /* Set a maximum height for the content */
        overflow: auto; /* Allow scrolling inside the content */
        display: block;
        flex-grow: 1; /* Allow the content to grow and fill the available space */
        background-color: white;
    }

    ##requirement2{
        width: 100%;
        max-height: 90vh; /* Set a maximum height for the content */
        overflow: auto; /* Allow scrolling inside the content */
        display: block;
        flex-grow: 1; /* Allow the content to grow and fill the available space */
        background-color: white;
    }


    .table-responsive {
        position: relative;
        overflow: hidden; /* Prevents dropdown from overflowing outside the table */
    }


    .jexcel_dropdown_list {
        z-index: 9999; /* Ensure the dropdown appears on top */
    }

    /* Optional: If you want to make the dropdown appear above the cell */
    .jexcel td .jexcel_dropdown {
        position: absolute;
        z-index: 9999; /* Bring it on top */
    }


    select {
    width: 250px;
    }

    option {
    white-space: pre-line; /* Ensure line breaks are respected */
    padding: 5px;
    }

    .custom-loader {
        margin: 20px auto;
        width: 40px;
        height: 40px;
        border: 4px solid #f3f3f3;
        border-top: 4px solid #3498db;
        border-radius: 50%;
        animation: spin 1s linear infinite;
    }

    @keyframes spin {
        0%   { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }


    #samplingApprovalDetails .jexcel > tbody > tr > td.jexcel_calendar .jexcel_calendar-popup {
        position: absolute;
        top: 120%;  /* Move it further below the cell */
        left: 0;    /* Align it with the left edge of the cell */
        z-index: 9999;  /* Ensure it stays on top */
        background-color: yellow !important; /* Temporary background for debugging */
    }

    .nav.nav-tabs.sample.d-flex {
        display: flex;
        justify-content: space-between;  /* Distributes space between the text and button */
        align-items: center;  /* Vertically centers the content */
        width: 100%;  /* Ensures the container takes up the full width */
    }

    .pull-right {
        margin-left: auto; /* This pushes the button to the right */
    }


    /* .jcalendar .jcalendar-container {
        position: fixed !important; 
        top: -59.5938px !important; 
        left: 1018.16px !important;
    } */

        
        /* .jcalendar-focus{
            position: absolute !important;
            right: 0 !important;
    .jcalendar-container{
            position: absolute !important;
            top:0px !important;
            left: 0px !important;
            right: 2px !important;
            display: flex;
            justify-content: flex-end;

            
        }

        } */

        /* .jcalendar-focus{
            position: absolute !important;
            right: 0 !important;
    .jcalendar-container{
            position: absolute !important;
            top:0px !important;
            left: 0px !important;
            right: 2px !important;
            display: flex;
            justify-content: flex-end;

            
        }

        }

        .jexcel_content {
        position: static !important;
    } */


        body.col15-cal-open .jcalendar-focus {
        position: absolute !important;
        right: 0 !important;
    }

    body.col15-cal-open .jcalendar-container {
        position: absolute !important;
        top: 0 !important;
        left: 0 !important;
        right: 2px !important;
        display: flex;
        justify-content: flex-end;
        z-index: 99999 !important;
    }

    /* Your original rule */
    .jexcel_content { position: static !important; }

        
        
    .btn-edit-mode {
        background-color: #ebecec !important;
        color: #022B61 !important;
        border: 1px solid #D0D1D1 !important;
    }

    .btn-save-mode {
        background-color: #008BFE !important;
        color: white !important;
        border: 1px solid #D0D1D1 !important;
    }





    
    </style>

    <!-- <style>
    .table-responsive {
        max-width: 100%;
        overflow-x: auto;
        position: relative;  /* Make sure the table container is positioned */
    }

    .jspreadsheet {
        table-layout: fixed; /* Fix the layout so columns don't stretch excessively */
        overflow-x: auto;    /* Allow horizontal scrolling */
    }

    .jexcel_dropdown_list {
        max-height: 150px;   /* Limit height to prevent the dropdown from expanding too much */
        overflow-y: auto;    /* Allow scrolling if dropdown list is too long */
    }
        </style> -->
    <body class="hold-transition layout-top-nav">
        <div class="wrapper">
            <?php $this->load->view(CNFCOMPANY . 'template/templateheader'); ?>

            <div class="content px-4">

                <!-- *********************** ORDER PROCESSING START HERE ************************-->

                <?php require('order_processing_edit.php'); ?>

                <!-- *********************** ORDER PROCESSING ENDS HERE ************************-->

                <!-- *********************** WIP DETAILS START HERE ************************-->
                <div class="card-header pb-3 bgc-white border-0 " style="">
                    <div class="card-title f-20">
                        <b style="font-size: 20px !important; padding-left: 5px; margin-left: 3px;color: #022b61">FINAL INSPECTION  DETAILS</b>
                    </div>
                </div>
                <div class="col-12 pb-2 px-0">
                    <div class="col-12 px-0" style="border-top: 1px solid #022b61;"></div>
                </div>
                 
  


               

                    <div class="tab-content p-t5">
    <div id="final_inspection_standards" class="tab-pane fade in active">
    <div class="mb-3 pl-0 ml-2 text-royal-blue f-14 "> P.O. WISE FINAL INSPECTION  DETAILS

     <div class="col-12 text-right pr-3 py-3">
           
            <!-- <button class="btn btn-sm btn-info mar-l-5rem" id="final_inspection_offer_btn" >OFFER F.I.</button> -->
            <button class="btn btn-sm btn-info mar-l-5rem" style="background-color:#ebecec !important; color: #022B61 !important;border: 1px solid #D0D1D1 !important;" id="final_inspection_standard_btn" onclick="window.location.href='<?php echo base_url(); ?>/WorkInProcess/index/<?php echo base64_encode($VarEnqId); ?>'">Back</button>
        </div>
    </div>
    
   
        <div id="finalInspectionStandardsDetails" class="table-responsive"></div>
        
        <div class="col-12 text-right pr-3 py-3">
           
            <!-- <button class="btn btn-sm btn-info mar-l-5rem" id="final_inspection_offer_btn" >OFFER F.I.</button> -->
            <button class="btn btn-sm btn-info mar-l-5rem" id="final_inspection_standard_btn_offer">SAVE</button>
        </div>

    </div>
</div>


                <!-- *********************** WIP DETAILS ENDS HERE ************************-->


            </div>
      <script type="text/javascript" src="<?php echo base_url(); ?>assets/js/jquery.uploadfile.min.js?s=<?php echo str_rand(5) ?>"></script>
        <script type="text/javascript" src="<?php echo base_url(); ?>assets/js/bootstrap-datepicker.min.js"></script>
        <script type="text/javascript" src="<?php echo base_url(); ?>assets/js/loadingoverlay.min.js"></script>
        <script type="text/javascript" src="<?php echo base_url(); ?>assets/ace/node_modules/sweetalert2/dist/sweetalert2.all.js"></script>
         
       
            <?php $this->load->view(CNFCOMPANY . 'template/templatefooter'); ?>
            <div class="control-sidebar-bg"></div>
        </div><!-- ./wrapper -->

        </body>
        <script src="<?php echo base_url();?>assets/js/datatables.min.js"></script>
        <?php $this->load->view(CNFCOMPANY . 'template/pagefooter'); ?>

       

     <script type="text/javascript" src="<?php echo base_url(); ?>assets/custom/datepair.js"></script>
        <script>
            var enquiry_id = <?php echo $VarEnqId; ?>;
            // *************** order entry tab panel previous and next trigger *************** 
            $('#backbtns').click(function () {
            let $active = $('.nav-pills > li.active');
            let $prev = $active.prev('li');
            
            if ($prev.length) {
                $prev.find('a').trigger('click');
            }
        });
        

