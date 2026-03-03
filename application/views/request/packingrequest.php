<?php $this->load->view(CNFCOMPANY.'template/pageheader');?>
<link rel="stylesheet" type="text/css" href="<?php echo base_url();?>assets/css/datatables.min.css">
<link rel="stylesheet" type="text/css" href="<?php echo base_url();?>assets/css/bootstrap-datepicker.min.css" />
<link rel="stylesheet" type="text/css" href="<?php echo base_url();?>assets/css/select2.min.css" />
<link rel="stylesheet" type="text/css" href="<?php echo base_url();?>assets/css/uploadfile-order.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.css"  />
<link rel="stylesheet" type="text/css" href="<?php echo base_url();?>assets/css/wip.css" />

<link rel="stylesheet" href="<?php echo base_url();?>assets/plugins/date-time/css/bootstrap-datetimepicker.min.css">

<!-- *********************** JEXCEL CSS LOADS HERE ************************-->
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

.particulars-btn-group{
     margin-left: 10px !important;
}
</style>
<?php 
//print_r($Assort_id);
             if($Assort_id >= '1' && $Assort_id <= '4'){
          $allsizes = implode(',', array_column($getassortmentsize_data, 'size_name'));
            }else{
          $allsizes=  $getassortmentsize_data[0]['selected_size'];
            }
           $assortmentname = $assortment_name[0]['type'];
          
?>



<body class="hold-transition layout-top-nav">
    <div class="wrapper">
        <?php $this->load->view(CNFCOMPANY . 'template/templateheader'); ?>
        <div class="content px-4">
            <!-- *********************** ORDER PROCESSING START HERE ************************-->
            <?php require('request_orderprocessing.php'); ?>
            <!-- *********************** ORDER PROCESSING ENDS HERE ************************-->

            <div class="card border-0">
                <div class="card-header pb-3 bgc-white border-0 " style="">
            <div class="card-title f-20 text-center">
                <b style="font-size: 20px !important; padding-left: 5px; margin-left: 3px;color: #333">Packing List</b>
            </div>
        </div>
          <div class="col-12 pb-3 px-0">
            <div class="col-12 px-0" style="border-top: 1px solid #022b61;"></div>
        </div>

     <div class="order-processing">
            <table id="" class="table">
                <tbody style="width: 100%">
                    <tr>
                        <td class="ord-procs-cell"  style="width: 22%;">
                            <table class="table tbl-procs-border" style="width: 100%;">
                            <tbody>
                                <tr>
                                    <td class="process-main-head text-left" style="text-align: center;">
                                        <strong>Consignor</strong>
                                    </td>
                                </tr>
                                <tr >
                                    <td class="process-main-value"><b style="font-size: 16px !Important">Address:</b> <?php echo $subcompany_datas['address'];?>, <?php echo $subcompany_datas['city'];?> - <?php echo $subcompany_datas['pincode'];?>.
           <?php echo $subcompany_datas['state'];?>, <?php echo $subcompany_datas['country'];?>.</td>
                                </tr>
                                 <tr >
                                    <td class="process-main-value"><b style="font-size: 16px !Important" >GST No: </b><?php echo $subcompany_datas['gst_no']; ?>.<br><b style="font-size: 16px !Important"> IE Code:</b> <?php echo $subcompany_datas['IECODE']; ?>.</td>
                                </tr>
                                 
                                 <tr >
                                    <td class="process-main-value"><b style="font-size: 16px !Important" >Contact Details: </b><?php echo @$ArrCommonHeaderData['merchantMobile'] ?>.
                                   </td>
                                </tr>

                                 
                            </tbody>
                           
                            </table>
                        </td>
                        
                         <td class="ord-procs-cell"  style="width: 22%;">
                            <table class="table tbl-procs-border" style="width: 100%;">
                            <tbody>
                                <tr>
                                    <td class="process-main-head text-left" style="text-align: center;">
                                        <strong>Consignee</strong>
                                    </td>
                                </tr>
                                <tr >
                                    <?php if (!empty($pack_head_cons['consigneeAgent'])): ?>
<td class="process-main-value">
    <b style="font-size: 16px !important">Address:</b>
     <?php echo $pack_head_cons['consigneeAgent']['name']; ?>,
    <?php echo $pack_head_cons['consigneeAgent']['address']; ?>,
    <?php echo $pack_head_cons['consigneeAgent']['emailid']; ?> -
    <?php echo $pack_head_cons['consigneeAgent']['phone']; ?>.
</td>
<?php endif; ?>
                                </tr>
                                 

                                 
                            </tbody>
                            </table>
                        </td>
                        
                         <td class="ord-procs-cell" style="width:56%;">
    <table class="table tbl-procs-border w-100">
        <tbody>
            <tr>
                <tr>
    <td colspan="2" class="process-main-head text-center">
        <strong>Packing List Details</strong>
    </td>
</tr>

                <!-- LEFT 50% -->
                <td style="width:50%; vertical-align: top;">
                    <table class="table tbl-procs-border w-100">
                        <tbody>
                            <tr>
                                <td class="process-title">Invoice No</td>
                                <td class="process-value" colspan="3">
                                    <input class="inp-full-wd" id="InvoiceNo" type="text"  value="<?php echo !empty($summery_data['packig'][0]['invoice_no']) ? $summery_data['packig'][0]['invoice_no'] : ''; ?>" placeholder="Free Text"  readonly/>
                           
                                </td>
                            </tr>
                            <tr>
                               
                                <td class="process-title">Invoice No Date2 :</td>
                               
                                 <td class="process-value" colspan="3">
                                     <input class="inp-full-wd"id="InvoiceNoDate"type="date"value="<?= $summery_data['packig'][0]['invoice_date'] ?? ''; ?>" />
                                    </td>

                            </tr>
                             <tr>
                                <td class="process-title">Packing List Page No</td>
                                <td class="process-value" colspan="3">
                                    <input class="inp-full-wd" id="PackingListPageNo" type="text"  value="<?= $summery_data['packig'][0]['PackingListPageNo'] ?? ''; ?>"  placeholder="Free Text" />
                                </td>
                            </tr>
                             <tr>
                                <td class="process-title">Buyer's P.O.No:</td>
                                <td class="process-value" colspan="3">
                                    <?php echo !empty($packiglist_header['packigheader'][0]['pono_enq_refno']) ? $packiglist_header['packigheader'][0]['pono_enq_refno'] : ''; ?>
                           
                                </td>
                            </tr>
                             <tr>
                                <td class="process-title">Buyer's P.O.No Date:</td>
                                <td class="process-value" colspan="3">
                                    <?php echo !empty($packiglist_header['packigheader'][0]['po_enquiry_date']) ? $packiglist_header['packigheader'][0]['po_enquiry_date'] : ''; ?>
                           
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </td>

                <!-- RIGHT 50% -->
                <td style="width:50%; vertical-align: top;">
                     <table class="table tbl-procs-border w-100">
                        <tbody>
                            <tr>
                               
                                <td class="process-title">Contry of Origin</td>
                                <td class="process-value" colspan="3">
                                  
                                    <?php echo !empty($packiglist_header['packigheader'][0]['ContryofOrigin']) ? $packiglist_header['packigheader'][0]['ContryofOrigin'] : ''; ?>
                           
                                </td>
                            </tr>
                            <tr>
                                <td class="process-title">Contry of Destination:</td>
                                <td class="process-value" colspan="3">
                                    <?php echo !empty($packiglist_header['packigheader'][0]['ContryofDestination']) ? $packiglist_header['packigheader'][0]['ContryofDestination'] : ''; ?>
                           
                                </td>
                            </tr>
                             <tr>
                                <td class="process-title">Mode of Shipment</td>
                                <td class="process-value" colspan="3">
                                   
                                    <?php echo !empty($packiglist_header['packigheader'][0]['po_shipment_mode']) ? $packiglist_header['packigheader'][0]['po_shipment_mode'] : ''; ?>
                           
                                </td>
                            </tr>
                             <tr>
                                <td class="process-title">Port of Loading</td>
                                <td class="process-value" colspan="3">
                                <?php echo !empty($packiglist_header['packigheader'][0]['PortofLoading']['portname']) ? $packiglist_header['packigheader'][0]['PortofLoading']['portname'] : ''; ?>,
                                <?php echo !empty($packiglist_header['packigheader'][0]['PortofLoading']['portcity']) ? $packiglist_header['packigheader'][0]['PortofLoading']['portcity'] : ''; ?>
                      
                                </td>
                            </tr>
                             <tr>
                                <td class="process-title">Port of Final Discharge</td>
                                <td class="process-value" colspan="3">
                                <?php echo !empty($packiglist_header['packigheader'][0]['PortofFinalDischarge']['portname']) ? $packiglist_header['packigheader'][0]['PortofFinalDischarge']['portname'] : ''; ?>,
                                <?php echo !empty($packiglist_header['packigheader'][0]['PortofFinalDischarge']['portcity']) ? $packiglist_header['packigheader'][0]['PortofFinalDischarge']['portcity'] : ''; ?>
                      
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </td>
            </tr>
        </tbody>
    </table>
    </td>
                        
                         <!-- <td class="ord-procs-cell"  style="width: 30%;">
                            <table class="table tbl-procs-border" style="width: 100%;">
                            <tbody>
                                <tr>
                                    <td class="process-main-head" colspan="4">
                                        <strong>INTERNAL REFERENCE NO.</strong>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="process-title">WIP No</td>
                                    <td class="process-value" colspan="3">
                                    <?php echo $ArrCommonHeaderData['ArrEnquiryDetails']['isriorcode']; ?>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="process-title">Date & Time:</td>
                                    <td class="process-value" colspan="3">
                                    <?php
                                        echo isset($ArrCommonHeaderData['ArrEnquiryDetails']['formattedDateUpdated']) ? date('d-m-Y h:i A', strtotime($ArrCommonHeaderData['ArrEnquiryDetails']['wipdatecreated'])) : date('d-m-Y h:i A');
                                    ?>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="process-title">Total Order Qty.</td>
                                    <td class="process-value" colspan="2">
                                        <?php echo $ArrCommonHeaderData['ArrEnquiryDetails']['exporderqty']; ?>
                                    </td>
                                    <td class="pad-0">
                                    <table class="table mar-b-0">
                                        <tbody>
                                            <tr>
                                                <td class="process-title">UOM</td>
                                                <td class="process-value" colspan="3">
                                                    <?php echo $ArrCommonHeaderData['ArrEnquiryDetails']['pcsorset_text']; ?>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                    </td>
                                </tr>
                            </tbody>
                            </table>
                        </td> -->

                    </tr>
                </tbody>
            </table>
        </div>

        <div class="card border-0">
                <div class="card-header p-3 border-0 bgc-white tbl-head mb-1">
                    <div class="card-title text-white f-14 text-500"><?php echo $assortmentname ?></div>
                </div>
                <div id="consignee_details"></div>

                <div class="col-12 text-right pr-3 py-3">  
                    <?php
                    if($Assort_id == '1' || $Assort_id == '2' || $Assort_id == '3' || $Assort_id == '4'){
                     ?>
                     <!-- <a class="btn btn-info btn-sm mar-l-5rem" id="assortment_scss_btn">SAVE22</a> -->
                      <a class="btn btn-info btn-sm mar-l-5rem" id="assortment_acas_btn">SAVE</a>
                     <a class="btn btn-info btn-sm mar-l-5rem" id="assortment_acas_btn1">Next</a>
                     <?php   
                    }   
                   
                    if($Assort_id == '7' || $Assort_id == '8' ){
                     ?>
                     <a class="btn btn-info btn-sm mar-l-5rem" id="assortment_acas_btn">SAVE</a>
                      <a class="btn btn-info btn-sm mar-l-5rem" id="assortment_acas_btn1">Next</a>
                     <?php   
                    }   
                    ?>           
                        
                    </div>
            </div>
                
            </div>
             <div class="order-processing">
            <table id="" class="table">
           <tr style="width: 100%; height: 20px; padding-top: 15px;">
                              
                                <td class="process-value" colspan="3">
                                  Declaration: <input class="inp-full-wd" id="Declaration" type="text"  value="<?php echo !empty($summery_data['packig'][0]['Declaration']) ? $summery_data['packig'][0]['Declaration'] : ''; ?>" placeholder="Free Text" />
                           
                                </td>
                            </tr> 
                                    </div>
                                    </table>
            
           <div class="order-processing">
            <table id="" class="table" style="text-align:left;">
                <tbody style="width: 100%">
                      <tr>
                        <td class="ord-procs-cell"  style="width: 22%;">
                            <div style="background: #f3f3f3; width: 40% 158.238px!important;text-align: center;padding: 10px 1px 10px 1px!important;" >Particulars</div>
                            <div id="particulars"></div>
                            </td>
                             <td class="ord-procs-cell"  style="width: 5%;">
                                    </td>
                             <td class="ord-procs-cell"  style="width: 22%;">
                               <table class=" w-100">
                        <tbody>
                            <tr style="width: 100%; height: 40px;">
                                <td class="process-title  w-100 ">Summary    </td>
                               <td class="process-title  w-100">   </td>
                            </tr>
                            <tr style="width: 100%; height: 40px;">
                                <td class="process-title1" style="width: 70%;">Total No. of Cartons:    </td>
                                <td class="process-value " style="width: 30%;text-align: right;" >
                                    <?php echo !empty($summery_data['summery'][0]['total_no_of_cartons']) ? $summery_data['summery'][0]['total_no_of_cartons'] : ''; ?>
                                 </td>
                            </tr>
                             <tr style="width: 100%; height: 40px;">
                                <td class="process-title11 " style="width: 70%;">Total Quantity (Pcs. / Set) :</td>
                                <td class="process-value" colspan="3" style="width: 30%;text-align: right;" >
                                                 
           
      <?php echo !empty($summery_data['summery'][0]['Total_Qty']) ? $summery_data['summery'][0]['Total_Qty'] : ''; ?>
                           
                                </td>
                            </tr>
                             <tr style="width: 100%; height: 40px;">
                                <td class="process-title11" style="width: 70%;text-align: left;">Total Net Weight (Kgs):</td>
                                <td class="process-value" colspan="3" style="width: 30%;text-align: right;">
                                   
                         
       <?php echo !empty($summery_data['summery'][0]['Net_Wt']) ? $summery_data['summery'][0]['Net_Wt'] : ''; ?>
           
                                </td>
                            </tr>
                             <tr style="width: 100%; height: 40px;">
                                <td class="process-title11" style="width: 70%;text-align: left;">Total Gross Weight (Kgs):</td>
                                <td class="process-value" colspan="3" style="width: 30%;text-align: right;">
                                    
      <?php echo !empty($summery_data['summery'][0]['Gross_Wt']) ? $summery_data['summery'][0]['Gross_Wt'] : ''; ?>
     
                                  
                                </td>
                            </tr>   
                             <tr style="width: 100%; height: 40px;">
                                <td class="process-title11" style="width: 70%;">Total CBM:</td>
                                <td class="process-value" colspan="3" style="width: 30%;text-align: right;">
                                  
     <?php
echo !empty($summery_data['cbm'][0]['total_cbm'])
    ? number_format((float)$summery_data['cbm'][0]['total_cbm'], 3)
    : '';
?>  
                           
                                </td>
                            </tr>  
                            </tbody>
                            </table>
                            </td>
                           
                             <td class="ord-procs-cell"  style="width: 25%;">
                               
                                 <table class=" w-100">
                        <tbody>
                            <tr style="width: 100%; height: 40px;">
                                <td class="process-title  w-100 ">Packing Details    </td>
                               <td class="process-title  w-100">   </td>
                            </tr>
                            <tr>
                                <td class="process-title1">Packing Type:    </td>
                                <td class="process-value"  >
                                   <input class="inp-full-wd" id="Packing-Type" type="text"  value="<?php echo !empty($summery_data['packig'][0]['packingType']) ? $summery_data['packig'][0]['packingType'] : ''; ?>" placeholder="Free Text" />
                                </td>
                            </tr>
                            <tr>
                                <td class="process-title11">Markings on Carton :</td>
                               <td class="process-value" >
                                   <input class="inp-full-wd" id="Markings-on-Carton" type="text"  value="<?php echo !empty($summery_data['packig'][0]['Markings_on_Carton']) ? $summery_data['packig'][0]['Markings_on_Carton'] : ''; ?>" placeholder="Free Text" />
                                </td>
                                
                            </tr>
                            <tr style="width: 100%; height: 40px;">
                              
                               
                            </tr>
                            </tbody>
                            </table>
                                
                            </td>
                            <td class="ord-procs-cell"  style="width: 2%;">
                                    </td>
 <td class="ord-procs-cell"  style="width: 20%;">
                                    </br > </br >
   For  (<?php echo $subcompany_datas['companyname']; ?>	)												
 
        </br > </br >   </br > </br > </br > </br ></br > </br >
     
    Authorised Signatory												

     
    </td>
   											



                            </tr>

                    </tbody>
            </table>

          
               <div class="particulars-btn-group" style="display: flex; justify-content: flex-end;margin-right:10px">
    <a class="btn btn-info btn-sm mar-l-5rem" style="margin-right:10px" id="Particulars_btn"><b>Save</b></a>
   
    <div style="margin-right:10px">
        <form method="post" action="<?php echo base_url();?>request/Packingrequest/Packingrequest_print">
          <input type="hidden" name="enquiry_id" value="<?php echo $VarEnqId; ?>">
           <input type="hidden" name="Assort_id" value="<?php echo $Assort_id; ?>">
         
          <input type="hidden" name="PO_Number" value="<?php echo $PO_Number; ?>">
          <button type="submit" class="btn btn-info" id="generate">Print</button>
        </form>
      </div>
     <div>
        <form method="post" action="<?php echo base_url();?>request/Packingrequest/Packingrequest_pdf">
          <input type="hidden" name="enquiry_id" value="<?php echo $VarEnqId; ?>">
           <input type="hidden" name="Assort_id" value="<?php echo $Assort_id; ?>">
         
          <input type="hidden" name="PO_Number" value="<?php echo $PO_Number; ?>">
          <button type="submit" class="btn btn-info" id="generate">Generate Pdf</button>
        </form>
      </div>
    <!-- <a class="btn btn-info btn-sm mar-l-5rem">Generate PDF</a> -->
    </div>


        </div>

        

        <?php $this->load->view(CNFCOMPANY . 'template/templatefooter'); ?>
        <div class="control-sidebar-bg"></div>
    </div>
    <!-- <script src="<?php echo base_url();?>assets/js/datatables.min.js"></script> -->
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js" crossorigin="anonymous"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/js/app.min.js?rn=<?php echo CNFJSCSSRANDNO ?>"></script>
    <script src="<?php echo base_url(); ?>assets/js/demo.js?rn=<?php echo CNFJSCSSRANDNO ?>"></script>
  </body>
</html>
  <script>
  
    window.enquiry_id = <?php echo json_encode($VarEnqId); ?>;
    window.assort_id  = <?php echo json_encode($Assort_id); ?>;
    window.assort_allsize_datas = <?php echo json_encode($allsizes); ?>;
    window.po_ref_number = <?php echo json_encode($PO_Number); ?>;
    window.styleNameRefNumber = <?php echo json_encode($styleNameRefNo); ?>;
     window.req_id_no = <?php echo json_encode($req_id_no); ?>;
     

    //console.log(window.assort_allsize_datas);
    //alert(window.assort_allsize_datas);
</script>   
    <script type="text/javascript" src="<?php echo base_url(); ?>assets/js/jquery.uploadfile.min.js?s=<?php echo str_rand(5) ?>"></script>
    <script type="text/javascript" src="<?php echo base_url(); ?>assets/js/loadingoverlay.min.js"></script>
    <script type="text/javascript" src="<?php echo base_url(); ?>assets/ace/node_modules/sweetalert2/dist/sweetalert2.all.js"></script>
    <script type="text/javascript" src="<?php echo base_url(); ?>assets/custom/request/packingrequest.js"></script>
    <script type="text/javascript" src="<?php echo base_url(); ?>assets/js/select2.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/bootstrap/moment.min.js" type="text/javascript"></script>
    <script src="<?php echo base_url(); ?>assets/plugins/date-time/js/bootstrap-datetimepicker.min.js"></script>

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

            $('.date').datetimepicker({
                //defaultDate: moment(),
                format:'DD/MM/YYYY hh:mm A',
            });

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