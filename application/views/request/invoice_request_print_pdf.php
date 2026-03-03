<?php $this->load->view(CNFCOMPANY.'template/pageheader');?>
<link rel="stylesheet" type="text/css" href="<?php echo base_url();?>assets/css/datatables.min.css">
<link rel="stylesheet" type="text/css" href="<?php echo base_url();?>assets/css/bootstrap-datepicker.min.css" />
<link rel="stylesheet" type="text/css" href="<?php echo base_url();?>assets/css/select2.min.css" />
<link rel="stylesheet" type="text/css" href="<?php echo base_url();?>assets/css/uploadfile-order.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.css"  />
<link rel="stylesheet" type="text/css" href="<?php echo base_url();?>assets/css/wip.css" />

<link rel="stylesheet" href="<?php echo base_url();?>assets/plugins/date-time/css/bootstrap-datetimepicker.min.css">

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

/* .process-title {
    background: #f3f3f3;
    width: 100% !important;
    text-align: left;
     padding:0px 0px 0px 0px!important;
} */

.inp-full-wd1 {
    width: 100% !important;
    text-align: left;
    padding:0px 0px 0px 5px!important;
    height: 20px !important;
    color: black !important;
    
   
}
.inp-full-wd {
    color: black !important;
}
.process-titleinvoice {
    background: #f3f3f3;
    width: 40% !important;
    text-align: left;
    padding:0px 0px 0px 5px!important; 
     
}
.process-valueinvoice{
 text-align:left;
 width:60% !important;
 color: black !important;
 padding:0px 0px 0px 5px!important;

}

.process-titleinvoice3 {
    background: #f3f3f3;
    width: 40% !important;
    text-align: left;
    padding:28px 0px 30px 5px!important; 
     
}
.process-valueinvoice3{
 text-align:left;
 width:60% !important;
 color: black !important;
 padding:28px 0px 30px 5px!important;

}

.process-titleinvoice1 {
    background: #f3f3f3;
    width: 40% !important;
    text-align: left;
    padding:0px 0px 0px 5px!important; 
     
}


.process-valueinvoice1{
 text-align:left;
 width:60% !important;
 color: black !important;
 padding:0px 0px 0px 5px!important;

}
.process-titlecountry {
    background: #f3f3f3;
    width: 45% !important;
    text-align: left;
     padding:5px 0px 8px 5px!important;
     
}
.process-valuecountry{
 text-align:left;
 width:55% !important;
 color: black !important;
  padding:5px 0px 8px 5px!important;

}

.process-title3 {
    background: #f3f3f3;
    width: 30% !important;
    text-align: left;
     padding:0px 0px 0px 5px!important;
     
}
.process-value3{
 text-align:left;
 width:45% !important;
 color:#f3f3f3;

}
.process-value33{
 text-align:left;
 width:25% !important;
 color:#f3f3f3;
}
.process-titlebank{
  background: #f3f3f3;
    width: 25% !important;
    text-align: left;
     padding:0px 0px 0px 5px!important;
       
}
.process-valuebank{
 text-align:left;
 width:70% !important;
 color:#f3f3f3;
}

  
.process-title41 {
    background: #f3f3f3;
    width: 25% !important;
    text-align: left;
     padding:0px 0px 0px 0px!important;
     height: 30px !important;   
}
.process-title42 {
    background: #f3f3f3;
    width: 30% !important;
    text-align: left;
     padding:0px 0px 0px 0px!important;
}
.process-title43 {
    background: #f3f3f3;
    width: 50% !important;
    text-align: left;
     padding:0px 0px 0px 0px!important;
}

.process-title4 {
    background: #f3f3f3;
    width: 25% !important;
    text-align: left;
     padding:0px 0px 0px 5px!important;
}
.process-value5{
 text-align:left;
 width:30% !important;
 color:#f3f3f3;
}
.process-value6{
 text-align:left;
 width:50% !important;
 color:#f3f3f3;
}

.bordered-table {
    width: 100%;
    border-collapse: collapse;
}

.bordered-table td {
    border: 1px solid #000;
    padding: 8px;
    vertical-align: top;
}

/* Fixed Box Height */
.note-box {
    height: 210px;
}

.declaration-box {
    height: 205px;
}

/* Textarea Style */
.text-area-box {
    width: 100%;
    height: 80%;
    border: none;
    resize: none;        /* prevents resizing */
    outline: none;
}





</style>




<body class="hold-transition layout-top-nav">
    <div class="wrapper">
        <?php $this->load->view(CNFCOMPANY . 'template/templateheader'); ?>
        <div class="content px-4">
             <?php 
    $subcompany_datas = $subcompany_data[0];

    //print_r($subcompany_datas);
?>
           <!-- *********************** ORDER PROCESSING ENDS HERE ************************-->

            <div class="card border-0">
                <div class="card-header pb-3 bgc-white border-0 " style="">
            <div class="card-title f-20 text-center">
                <b style="font-size: 20px !important; padding-left: 5px; margin-left: 3px;color: #333">Invoice List</b>
            </div>
        </div>
          <div class="col-12 pb-3 px-0">
            <div class="col-12 px-0" style="border-top: 1px solid #022b61;"></div>
        </div>

     <div class="order-processing">
            <table id="" class="table">
                <tbody style="width: 100%">
                    <tr>
                        <td class="ord-procs-cell"  style="width: 50%;">
                            <table class="table tbl-procs-border" style="width: 100%;">
                            <tbody>
                                <tr>
                                    <!-- <td class="process-main-head text-left" style="text-align: center;">
                                        <strong>Consignor</strong>
                                    </td> -->
                                    <td  style="text-align: center;">
                                        <strong>Consignor</strong>
                                    </td>
                                </tr>
                                 <tr>
                                <td class="process-titleinvoice">Name:</td>
                                <td class="process-valueinvoice" colspan="3">
                                    <?php echo $subcompany_datas['contactperson'] ?? ''; ?>
                                </td>
                            </tr>
                             <tr>
                                <td class="process-titleinvoice">Address:</td>
                                <td class="process-valueinvoice" colspan="3">
                                      <?php echo $subcompany_datas['address'] ?? ''; ?>
                                      , <?php echo $subcompany_datas['city'];?> - <?php echo $subcompany_datas['pincode'];?>.
                                       <?php echo $subcompany_datas['state'];?>, <?php echo $subcompany_datas['country'];?>.
                                </td>
                            </tr>
                            <tr>
                                <td class="process-titleinvoice">GST No:</td>
                                <td class="process-valueinvoice" colspan="3">
                                      <?php echo $subcompany_datas['gst_no'] ?? ''; ?>
                                                         </td>
                            </tr>
                             <tr>
                                <td class="process-titleinvoice">IE Code:</td>
                                <td class="process-valueinvoice" colspan="3">
                                      <?php echo $subcompany_datas['IECODE'] ?? ''; ?>
                                                         </td>
                            </tr>
                            <tr>
                                <td class="process-titleinvoice">Contact Details:</td>
                                <td class="process-valueinvoice" colspan="3">
                                      <?php echo  @$ArrCommonHeaderData['merchantMobile']; ?>.
                                                         </td>
                            </tr>
                               

                                 
                            </tbody>
                           
                            </table>
                             <table class="table tbl-procs-border" style="width: 100%; " >
                            <tbody >
                                <tr>
                                    <!-- <td class="process-main-head text-left" style="text-align: center;">
                                        <strong>Consignee</strong>
                                    </td> -->
                                     <td  style="text-align: center;">
                                        <strong>Consignee</strong>
                                    </td>
                                </tr>

                                  <tr>
                                <td class="process-titleinvoice">Name:</td>
                                <td class="process-valueinvoice" colspan="3">
                                    <?php echo $pack_head_cons['consigneeAgent']['name'] ?? ''; ?>
                                </td>
                            </tr>
                             <tr>
                                <td class="process-titleinvoice">Address:</td>
                                <!-- <td class="process-valueinvoice" colspan="3">
                                      <?php echo $pack_head_cons['consigneeAgent']['address'] ?? ''; ?>
                                      , <?php echo $pack_head_cons['consigneeAgent']['city'] ?? '';?> - <?php echo $pack_head_cons['consigneeAgent']['pincode'] ?? '';?>.
                                       <?php echo $pack_head_cons['consigneeAgent']['state']?? '';?>, <?php echo $pack_head_cons['consigneeAgent']['country'] ?? '';?>.
                                </td> -->
                                <td class="process-valueinvoice" colspan="3">
                                      <?php echo $pack_head_cons['consigneeAgent']['address'] ?? ''; ?>
                                         </td>
                            </tr>
                           
                            <tr>
                                <td class="process-titleinvoice">Contact Details:</td>
                                <td class="process-valueinvoice" colspan="3">
                                      <?php echo  @$ArrCommonHeaderData['merchantMobile']; ?>.
                                                         </td>
                            </tr>
                               
                                
                                 

                                 
                            </tbody>
                            </table>
                        </td>
                        
                         <!-- <td class="ord-procs-cell"  style="width: 22%;">
                           
                        </td> -->
                        
                         <td class="ord-procs-cell" style="width:50%;"  >
    <table class="table tbl-procs-border w-100" >
        <tbody>
            <tr>
                <tr>
   
</tr>
                <!-- LEFT 50% -->
                <td style="width:100%; vertical-align: top;"  >
                    <table class="table tbl-procs-border w-100" >
                        <tbody>
                            <tr>
                                <td class="process-titleinvoice">Invoice No :</td>
                                <td class="process-valueinvoice" colspan="3">
                                    <?php echo $invoice_details['invoice_data'][0]['invoice_no'] ?? ''; ?>
                                </td>
                            </tr>
                            <tr>
                                <td class="process-titleinvoice">Invoice  Date :</td>
                                <td class="process-valueinvoice" colspan="3">
                                     <?php echo $invoice_details['invoice_data'][0]['invoice_date'] ?? ''; ?>
                                    </td>
                            </tr>
                             <tr>
                                <td class="process-titleinvoice">Exporter Ref. No:</td>
                                <td class="process-valueinvoice" colspan="3">
                                    <?php echo $invoice_details['invoice_data'][0]['expeted_ref_no'] ?? ''; ?>
                                </td>
                            </tr>
                             <tr>
                                <td class="process-titleinvoice1">Buyer's P.O.No:</td>
                                <td class="process-valueinvoice1" colspan="3">
                                    <?php echo !empty($packiglist_header['packigheader'][0]['pono_enq_refno']) ? $packiglist_header['packigheader'][0]['pono_enq_refno'] : ''; ?>
                           
                                </td>
                            </tr>
                             <tr>
                                <td class="process-titleinvoice1">Buyer's P.O.No Date:</td>
                                <td class="process-valueinvoice1" colspan="3">
                                    <?php echo !empty($packiglist_header['packigheader'][0]['po_enquiry_date']) ? $packiglist_header['packigheader'][0]['po_enquiry_date'] : ''; ?>
                           
                                </td>
                            </tr>
                             <tr>
                                <td class="process-titleinvoice1">Mode of Shipment :</td>
                                <td class="process-valueinvoice1" colspan="3">
                                   
                                    <?php echo !empty($packiglist_header['packigheader'][0]['po_shipment_mode']) ? $packiglist_header['packigheader'][0]['po_shipment_mode'] : ''; ?>
                           
                                </td>
                            </tr>
                            
                            
                        </tbody>
                    </table>
                </td>

                <!-- RIGHT 50% -->
                
            </tr>
        </tbody>
    </table>
    

                                    <table class="table tbl-procs-border" style="width: 100%; " >
                            <tbody >
                                <tr>
                                  
                                     <td  style="text-align: center;">
                                        <strong>Buyer(If other than consignee):</strong>
                                    </td>
                                </tr>

                                  <tr>
                                <td class="process-titleinvoice">Name:</td>
                                <td class="process-valueinvoice" colspan="3">
                                    <?php echo $pack_head_cons['importerconsignee']['name'] ?? ''; ?>
                                </td>
                            </tr>
                             <tr>
                                <td class="process-titleinvoice">Address:</td>
                                <!-- <td class="process-valueinvoice" colspan="3">
                                      <?php echo $pack_head_cons['importerconsignee']['address'] ?? ''; ?>
                                      , <?php echo $pack_head_cons['importerconsignee']['city'] ?? '';?> - <?php echo $pack_head_cons['consigneeAgent']['pincode'] ?? '';?>.
                                       <?php echo $pack_head_cons['importerconsignee']['state']?? '';?>, <?php echo $pack_head_cons['consigneeAgent']['country'] ?? '';?>.
                                </td> -->
                                <td class="process-valueinvoice" colspan="3">
                                      <?php echo $pack_head_cons['importerconsignee']['address'] ?? ''; ?>
                                         </td>
                            </tr>
                           
                            <tr>
                                <td class="process-titleinvoice">Contact Details:</td>
                                <td class="process-valueinvoice" colspan="3">
                                      <?php echo $pack_head_cons['importerconsignee']['phone'] ?? ''; ?>
                                                         </td>
                            </tr>
                               
                                
                                 

                                 
                            </tbody>
                            </table>

    </td>
                        
                    </tr>
                </tbody>
            </table>




        <table class="table">
    <tbody>
        <tr >
            <td style="width:25% ;padding-left:30px;" >
                
                               
                             <strong>Pre-Carriage By:</strong><br><br>
                              
                                    <?php echo !empty($packiglist_header['packigheader'][0]['ContryofDestination']) ? $packiglist_header['packigheader'][0]['ContryofDestination'] : ''; ?>
                           
                                
                           
        </td>
            <td style="width:25%">
              
                               <strong> Place of Receipt by Pre-Carriage:</strong><br><br>
                              
                                    <?php echo !empty($packiglist_header['packigheader'][0]['PortofLoading']['portname']) ? $packiglist_header['packigheader'][0]['PortofLoading']['portname'] : ''; ?>,
                                <?php echo !empty($packiglist_header['packigheader'][0]['PortofLoading']['portcity']) ? $packiglist_header['packigheader'][0]['PortofLoading']['portcity'] : ''; ?>
                      
                            
            </td>
            <td style="width:50%">
             <strong>Terms of Delivery & Payment:</strong><br><br>
                              
                                    <?php echo !empty($packiglist_header['packigheader'][0]['PortofFinalDischarge']['portname']) ? $packiglist_header['packigheader'][0]['PortofFinalDischarge']['portname'] : ''; ?>,
                                <?php echo !empty($packiglist_header['packigheader'][0]['PortofFinalDischarge']['portcity']) ? $packiglist_header['packigheader'][0]['PortofFinalDischarge']['portcity'] : ''; ?>
                      
                           
            </td>
        </tr>
    </tbody>
</table>
 <table class="table">
    <tbody>
        <tr >
            <td style="width:25% ;padding-left:30px;" >
                
                               
                             <strong>Port of Loading:</strong><br><br>
                              
                                     <?php echo !empty($packiglist_header['packigheader'][0]['PortofLoading']['portname']) ? $packiglist_header['packigheader'][0]['PortofLoading']['portname'] : ''; ?>,
                                <?php echo !empty($packiglist_header['packigheader'][0]['PortofLoading']['portcity']) ? $packiglist_header['packigheader'][0]['PortofLoading']['portcity'] : ''; ?>
                      
                                
                           
        </td>
            <td style="width:25%">
              
                               <strong>Port of Final Discharge:</strong><br><br>
                              
                                   <?php echo !empty($packiglist_header['packigheader'][0]['PortofFinalDischarge']['portname']) ? $packiglist_header['packigheader'][0]['PortofFinalDischarge']['portname'] : ''; ?>,
                                <?php echo !empty($packiglist_header['packigheader'][0]['PortofFinalDischarge']['portcity']) ? $packiglist_header['packigheader'][0]['PortofFinalDischarge']['portcity'] : ''; ?>
                      
                            
            </td>
            <td style="width:25%">
             <strong>Contry of Origin:</strong><br><br>
                               <?php echo !empty($packiglist_header['packigheader'][0]['ContryofOrigin']) ? $packiglist_header['packigheader'][0]['ContryofOrigin'] : ''; ?>
                           
                           
            </td>
             <td style="width:25%">
             <strong>Contry of Destination:</strong><br><br>
                              
                                     <?php echo !empty($packiglist_header['packigheader'][0]['ContryofDestination']) ? $packiglist_header['packigheader'][0]['ContryofDestination'] : ''; ?>
                           
                           
            </td>
        </tr>
    </tbody>
</table>

        </div>

        <div class="card border-0" style="border top: 1px solid #022b61">
                <!-- <div class="card-header p-3 border-0 bgc-white tbl-head mb-1">
                    <div class="card-title text-white f-14 text-500">dsfdfs</div>
                </div> -->
                <div id="consignee_details"></div>

            <div class="d-flex justify-content-end mt-3">
    <!-- <button type="submit" class="btn btn-info" id="invoice_btn">Save11</button> -->
</div>
                        
                    </div>
            </div>
                
            </div>
             <div class="order-processing">
            
           <div class="order-processing">
            <table id="" class="table" >
                <tbody style="width: 100%">
                      <tr>
                        
                              <td class="ord-procs-cell"  style="width: 1%;">
                                    </td>
                           
                             <td class="ord-procs-cell"  style="width: 25%;">
                               
                                 <table class="w-100" style="border: 1px solid #000;">
    <tbody>

        <tr style="height:40px;">
            <td class="process-title" colspan="2" style="text-align:center;">
                Our Bankers Name & Address
            </td>
        </tr>

        <tr>
          
            <td class="process-titlebank">Bankers Name:    </td>
            <td class="process-valuebank">
               <input class="inp-full-wd" 
           id="bank_name" 
           type="text"
           value="<?php echo $invoice_details['invoice_data'][0]['bank_name'] ?? ''; ?>"
           placeholder="Bankers Name" />
            </td>
        </tr>

        <tr>
           
            <td class="process-titlebank">Branch and City:    </td>
            <td class="process-valuebank">
                <input class="inp-full-wd" id="branch_city" type="text"
                    value="<?php echo $invoice_details['invoice_data'][0]['branch_city'] ?? ''; ?>"
                    placeholder="Branch and City" />
            </td>
        </tr>

        <tr>
            
             <td class="process-titlebank">AC/NO:    </td>
            <td class="process-valuebank">
                <input class="inp-full-wd" id="account_no" type="text"
                    value="<?php echo $invoice_details['invoice_data'][0]['account_no'] ?? ''; ?>"
                    placeholder="AC/NO:" />
            </td>
        </tr>

        <tr>
          <td class="process-titlebank">SWIFT CODE:    </td>
            <td class="process-valuebank">
                <input class="inp-full-wd" id="swift_code" type="text"
                    value="<?php echo $invoice_details['invoice_data'][0]['swift_code'] ?? ''; ?>"
                    placeholder="SWIFT CODE" />
            </td>
        </tr>

        <tr>
           
         <td class="process-titlebank">IFSC NO:    </td>
            <td class="process-valuebank">
                <input class="inp-full-wd" id="ifsc_no" type="text"
                    value="<?php echo $invoice_details['invoice_data'][0]['ifsc_no'] ?? ''; ?>"
                    placeholder="IFSC NO" />
            </td>
        </tr>

    </tbody>
</table>

                            <table class=" w-100" style="margin-top:20px">
                        <tbody style="border: 1px solid #000;">
                            <tr style="height:40px;">
                                <td class="process-title "style="text-align:left;" colspan="2">
                                 TOTAL SUMMARY</td>
                                <td class="process-title " style="text-align:left;">UOM</td>
                            </tr>
                            <tr>
                                <td class="process-title3">TOTAL QTY:    </td>
                                <td class="process-value3"  >
                                   <input class="inp-full-wd" id="total_qty_1" type="text"  value="<?php echo $invoice_details['invoice_data'][0]['total_qty_1'] ?? ''; ?>" placeholder="Free Text" />
                                </td>
                                <td class="process-value33"  >
                                   <input class="inp-full-wd" id="total_qty_2" type="text"  value="<?php echo $invoice_details['invoice_data'][0]['total_qty_2'] ?? ''; ?>" placeholder="psc||set" />
                                </td>
                            </tr>
                            <tr>
                                <td class="process-title3">TOTAL CTNS :</td>
                               <td class="process-value3" >
                                   <input class="inp-full-wd" id="total_ctns_1" type="text"  value="<?php echo $invoice_details['invoice_data'][0]['total_ctns_1'] ?? ''; ?>" placeholder="Free Text" />
                                </td>
                                <td class="process-value33" >
                                   <input class="inp-full-wd" id="total_ctns_2" type="text"  value="<?php echo $invoice_details['invoice_data'][0]['total_ctns_2'] ?? ''; ?>" placeholder="Nos." />
                                </td>
                                
                            </tr>
                            <tr>
                                <td class="process-title3">TOTAL NT.WT:    </td>
                                <td class="process-value3"  >
                                   <input class="inp-full-wd" id="total_nt_wt_1" type="text"  value="<?php echo $invoice_details['invoice_data'][0]['total_nt_wt_1'] ?? ''; ?>" placeholder="Free Text" />
                                </td>
                                <td class="process-value33"  >
                                   <input class="inp-full-wd" id="total_nt_wt_1" type="text"  value="<?php echo $invoice_details['invoice_data'][0]['total_nt_wt_2'] ?? ''; ?>" placeholder="Kgs" />
                                </td>
                            </tr>
                            <tr>
                                <td class="process-title3">TOTAL GR WT :</td>
                               <td class="process-value3" >
                                   <input class="inp-full-wd" id="total_gr_wt_1" type="text"  value="<?php echo $invoice_details['invoice_data'][0]['total_gr_wt_1'] ?? ''; ?>" placeholder="Free Text" />
                                </td>  <td class="process-value33" >
                                   <input class="inp-full-wd" id="total_gr_wt_2" type="text"  value="<?php echo $invoice_details['invoice_data'][0]['total_gr_wt_2'] ?? ''; ?>" placeholder="kgs" />
                                </td>
                                
                            </tr>
                            <tr>
                                <td class="process-title3">TOTAL CBM:</td>
                               <td class="process-value" >
                                   <input class="inp-full-wd" id="total_cbm_1" type="text"  value="<?php echo $invoice_details['invoice_data'][0]['total_cbm_1'] ?? ''; ?>" placeholder="Free Text" />
                                </td> 
                                <td class="process-value33" >
                                   <input class="inp-full-wd" id="total_cbm_2" type="text"  value="<?php echo $invoice_details['invoice_data'][0]['total_cbm_2'] ?? ''; ?>" placeholder="CBM" />
                                </td>
                                
                            </tr>
                           
                            </tbody>
                            </table>
                                
                            </td>
                            <td class="ord-procs-cell"  style="width: 1%;">
                                    </td>
                                     <td class="ord-procs-cell"  style="width: 30%;">
                                       <table class="bordered-table w-100">
    <tr>
        <td class="note-box">
            <strong>Note:</strong><br>
             <?php 
$invoice_note = $invoice_details['invoice_data'][0]['invoice_note'] ?? '';
?>
          <textarea class="text-area-box"
          id="invoice_note"
          placeholder="Enter Notes here..."><?php echo htmlspecialchars($invoice_note); ?></textarea>
        </td>
    </tr>
</table>

<table class="bordered-table w-100 mt-22" style="margin-top:20px">
    <tr>
        <td class="declaration-box" >
            <strong>Declaration:</strong><br>
<?php 
$invoice_declaration = $invoice_details['invoice_data'][0]['invoice_declaration'] ?? '';
?>
            <textarea class="text-area-box" id="invoice_declaration"
                placeholder="Enter Declaration here..."> <?php echo htmlspecialchars($invoice_declaration); ?></textarea>
        </td>
    </tr>
</table>

                                    </td>
                                     <td class="ord-procs-cell"  style="width: 1%;">
                                    </td>
                                    
 <td class="ord-procs-cell"  style="width: 20%;">
     <table class=" w-100" style="border: 1px solid #000;">
                        <tbody>
                           
                            <tr>
                                <td class="process-title41" style="text-align: center;"><?php echo isset($invoice_details['invoice_data'][0]['usd_type']) ? $invoice_details['invoice_data'][0]['usd_type'] : ''; ?>    </td>
                                <td class="process-title42" style="text-align: center;">Exc. Rate    </td>
                                <td class="process-title43" style="text-align: center;">INR    </td>
                            </tr>
                            <tr> 
                    <td class="process-title4 "> <input 
    class="inp-full-wd text-right"   id="id_usd1" type="text"     readonly
    value="<?php echo isset($invoice_details['invoice_data'][0]['usd1']) 
            ? number_format((float)$invoice_details['invoice_data'][0]['usd1'], 2, '.', '') : '0.00'; ?>" 
    placeholder="0.00" 
/>
                              </td>
                               <td class="process-value5" >
                                   <input class="inp-full-wd text-right" id="id_usd2" type="text"   value="<?php 
        echo isset($invoice_details['invoice_data'][0]['usd2']) 
            ? number_format((float)$invoice_details['invoice_data'][0]['usd2'], 2, '.', '') : '0.00'; 
    ?>"  
    placeholder="0.00" 
/>      </td>
                                <td class="process-value6" >
<input class="inp-full-wd text-right usd-field" id="id_usd3" type="text"   
    value="<?php 
        echo isset($invoice_details['invoice_data'][0]['usd3']) 
        ? number_format((float)$invoice_details['invoice_data'][0]['usd3'], 2, '.', '') : '0.00'; ?>" 
    placeholder="0.00" 
/>                          </td>
                                
                            </tr>
                            <tr>
                                <td class="process-title4">IGST(%):    </td>
                                <td class="process-value5"  >
                                   <input 
    class="inp-full-wd text-right tax-field" id="igst1" type="text"   
      value="<?php 
        echo isset($invoice_details['invoice_data'][0]['igst1']) 
            ? number_format((float)$invoice_details['invoice_data'][0]['igst1'], 2, '.', '') : '0.00'; 
    ?>"  
    placeholder="0.00" 
/>                    </td>
                                <td class="process-value6"  >
                                   <input 
    class="inp-full-wd text-right tax-field" id="igst2" type="text"   value="<?php 
        echo isset($invoice_details['invoice_data'][0]['igst2']) 
            ? number_format((float)$invoice_details['invoice_data'][0]['igst2'], 2, '.', '') : '0.00'; 
    ?>" 
    placeholder="0.00" 
/>     </td>
                            </tr>
                            <tr>
                               
                                <td class="process-title4" colspan="2">Rounded Off	: </td>
                                <td class="process-value6" >
                                   <input 
    class="inp-full-wd text-right round-field" 
    id="roundof" 
    type="text"   
    value="<?php 
        echo isset($invoice_details['invoice_data'][0]['roundof']) 
            ? number_format((float)$invoice_details['invoice_data'][0]['roundof'], 2, '.', '') 
            : '0.00'; 
    ?>" 
    placeholder="0.00" 
/>     </td>
                                
                            </tr>
                            <tr>
                                <td class="process-title4" colspan="2">TOTAL INVOICE VALUE: </td>
                               
                                <td class="process-value5" >
                                  <input 
    class="inp-full-wd text-right total-field" 
    id="total_invoice" 
    type="text"   
    value="<?php 
        echo isset($invoice_details['invoice_data'][0]['totalinvoice']) 
            ? number_format((float)$invoice_details['invoice_data'][0]['totalinvoice'], 2, '.', '') 
            : '0.00'; 
    ?>" 
    placeholder="0.00" 
/></td>
                                 <td class="process-value5" >
                                   <input class="inp-full-wd" id="edit_id"  type="hidden"    value="<?php echo $invoice_details['invoice_data'][0]['id'] ?? ''; ?>" placeholder="Free Text" />
                                   <input class="inp-full-wd" id="podate_id"  type="hidden"    value="<?php echo $packiglist_header['packigheader'][0]['po_enquiry_date'] ?? ''; ?>" placeholder="Free Text" />
                                   <input class="inp-full-wd" id="consigneename"  type="hidden"   value="<?php echo $subcompany_datas['contactperson'] ?? ''; ?>" placeholder="Free Text" />
                                   <input class="inp-full-wd" id="buyername"  type="hidden"    value="<?php echo $pack_head_cons['importerconsignee']['name'] ?? ''; ?>" placeholder="Free Text" />
                               
                               
                                </td>
                                
                            </tr>
                            <tr style="width: 100%; height: 40px;">
                              
                               
                            </tr>
                            </tbody>
                            </table>
                           <div style="width:100%; text-align:right; margin-top:40px;">
    For (<?php echo $subcompany_datas['companyname']; ?>)
    <br><br><br><br><br><br><br><br><br>
    Authorised Signatory
</div>
    </td>
     <td class="ord-procs-cell"  style="width: 1%;">
                                    </td>
   											



                            </tr>

                    </tbody>
            </table>

          
               <div class="particulars-btn-group" style="display: flex; justify-content: flex-end;margin-right:10px">
   
    
     <div style="display:flex; gap:10px; ">
        <div>
        <form method="post" action="<?php echo base_url();?>request/Documentrequest/Shipmentinvoice_print_page">
          <input type="hidden" name="enquiry_id" value="<?php echo $VarEnqId; ?>">
           <input type="hidden" name="invoice_no" value="<?php echo $invoice_details['invoice_data'][0]['invoice_no']; ?>">
           <input type="hidden" name="request_id" value="<?php echo $invoice_details['invoice_data'][0]['request_id']; ?>">
         
          <input type="hidden" name="PO_Number" value="<?php echo $packiglist_header['packigheader'][0]['pono_enq_refno']; ?>">
          <button type="submit" class="btn btn-info" id="generate">Print</button>
        </form>
      </div>
     <div>
        <form method="post" action="<?php echo base_url();?>request/Documentrequest/Shipmentinvoice_pdf_page">
          <input type="hidden" name="enquiry_id" value="<?php echo $VarEnqId; ?>">
           <input type="hidden" name="invoice_no" value="<?php echo $invoice_details['invoice_data'][0]['invoice_no']; ?>">
           <input type="hidden" name="request_id" value="<?php echo $invoice_details['invoice_data'][0]['request_id']; ?>">
         
          <input type="hidden" name="PO_Number" value="<?php echo $packiglist_header['packigheader'][0]['pono_enq_refno']; ?>">
          <button type="submit" class="btn btn-info" id="generate">Generate Pdf</button>
        </form>
      </div>
      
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
   
      //alert('<?php echo $PO_Number; ?>');
   window.enquiry_id = <?php echo json_encode($VarEnqId); ?>;
    window.request_id  = <?php echo json_encode($request_id); ?>;
    window.po_ref_number = <?php echo json_encode($PO_Number); ?>;
     window.styleNameRefNumber = <?php echo json_encode($styleNameRefNo); ?>;
     
     

    //console.log(window.assort_allsize_datas);
    //alert(window.assort_allsize_datas);
</script>   
    <script type="text/javascript" src="<?php echo base_url(); ?>assets/js/jquery.uploadfile.min.js?s=<?php echo str_rand(5) ?>"></script>
    <script type="text/javascript" src="<?php echo base_url(); ?>assets/js/loadingoverlay.min.js"></script>
    <script type="text/javascript" src="<?php echo base_url(); ?>assets/ace/node_modules/sweetalert2/dist/sweetalert2.all.js"></script>
    <script type="text/javascript" src="<?php echo base_url(); ?>assets/custom/request/invoice_request.js"></script>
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



            document.getElementById('id_usd2').addEventListener('input', function () {

    let val1 = parseFloat(document.getElementById('id_usd1').value) || 0;
    let val2 = parseFloat(document.getElementById('id_usd2').value) || 0;

    let result = val1 * val2;

    document.getElementById('id_usd3').value = result;
});

document.getElementById('id_usd2').addEventListener('input', function () {

    let val1 = parseFloat(document.getElementById('id_usd1').value) || 0;
    let val2 = parseFloat(document.getElementById('id_usd2').value) || 0;

    let result = val1 * val2;

    document.getElementById('id_usd3').value = result;
});

document.getElementById('igst1').addEventListener('input', function () {

    let vall1 = parseFloat(document.getElementById('id_usd3').value) || 0;
    let vall2 = parseFloat(document.getElementById('igst1').value) || 0;

    let result1 = vall1 * vall2;

    document.getElementById('igst2').value = result1;
});

document.getElementById('roundof').addEventListener('input', function () {

    let valle1 = parseFloat(document.getElementById('id_usd3').value) || 0;
    let valle2 = parseFloat(document.getElementById('igst2').value) || 0;
    let valle3 = parseFloat(document.getElementById('roundof').value) || 0;

    let result2 = valle1 + valle2 + valle3;

    document.getElementById('total_invoice').value = result2.toFixed(2);
});
            
        });
    </script>