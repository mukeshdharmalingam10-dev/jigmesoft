
<!DOCTYPE html>
<html>
<head>
	<title></title>
</head>
<style>
body {
    font-family: "Helvetica Neue",Helvetica,Arial,sans-serif;
    font-size:12px;
    font-weight:normal;
}
.b-0{
   border-top:none!important;
}
.table-responsive {
overflow-x: unset !important;
}

.ord-procs-cell {
    width: 25%;
    padding-top:2px!important;
    padding-left:4px!important;
    padding-right:4px!important;
    padding-bottom:4px!important;
}

.tbl-procs-border {
    border: 1px solid #ddd!important;
}
.table > tbody > tr > td {
    /*border-top:0px!important;*/
    
}
td.process-value,
td.process-title,
.process-titles,
.process-main-heads,
.process-main-value,
td.process-main-head {
    font-size: 11px;
      padding:0px 0px 0px 0px!important;
}
td.process-title {
    background: #f3f3f3;
    width: 20% !important;
    text-align: right;
     padding:0px 0px 0px 0px!important;
}
td.process-title2 {
    background: #f3f3f3;
    width: 35% !important;
    text-align: right;
     padding:0px 0px 0px 0px!important;
}
th.process-title12 {
    background: #f3f3f3;
    font-weight: normal !important;   
          
   padding:5px 6px  !important;

    
}
td.process-titles {
    background: #f3f3f3;
    width: 30% !important;
    text-align: right;
    color:#f3f3f3;
    padding:3px 0px!important;
}

td.process-main-head {
    background: #022b61;
    color: #ffffff;
    text-align: center;
}

td.process-main-heads {
    background: #e8e8e8;
    color: #050505;
    text-align: left;
}

.address-row td {
    padding-top: 7x;
    padding-bottom: 7px;
    line-height: 1.3;
}
/*.tables{*/
/*    margin-bottom: 5px!important;*/
/*}*/
.card-body{
    margin:6px!important;
}
table.table.tbl-procs-border {
    margin-bottom: 0;
}
.table {
    /*background: #F7F7F7!important;*/
}

td .process-valuemid{
 text-align:left;
 width:3%;
}
td .process-valuemids{
 text-align:left;
 width:3%;
 color:#f3f3f3;
}
.text-right{
    text-align:right;
}
.text-center{
    text-align:center;
}




.details >tr > td {
    /* Remove this to prevent full borders on all td */
    /* border:1px solid black; */
}

table.details {
    width: 100%;
    border-collapse: collapse;
    border: 1px solid black; /* Outer border */
}

table.details thead tr th {
    border: 1px solid black; /* Full border on header cells */
    text-align: center;
}

table.details tbody tr td {
     border-left: 1px solid black;
    border-right: 1px solid black;
    border-bottom: 1px solid black;   /* ✅ row end line */
    vertical-align: middle;
}

table.details tbody tr td:first-child {
    border-left: none;
}

table.details tbody tr td:last-child {
    border-right: none;
}

.details1 {
    border-collapse: collapse;
    width: 100%;
    font-size: 13px;
    margin:10px 5px 5px 0px;
}

.details11 {
    text-align: right !important;
    padding-right: 10px; /* optional – gives breathing space from border */
   
}


.details1 th {
    border: 1px solid #000;
    background: #f3f3f3;
    font-weight: normal;
    padding: 6px 4px;
    text-align: center;
}

.details1 td {
    border: 1px solid #000;
    padding: 2px 4px;
}

.details1 td.center { text-align: center; }
.details1 td.right  { text-align: right; }

/* 🔥 THIS IS THE KEY FIX */
.top-align td {
    vertical-align: top;
}


</style>
<body>
<?php   
//print_r($assortmentdata['data']); 
//print_r($assortmentdata['data']);
$company_datas = $company_data;

$subcompany_datas = $subcompany_data[0]; 
$pack_head_cons = $pack_head_cons;  

$pack_data = $particulars_data;

$size = $getassortmentsize_data;

//$size1 = $size[0]['selected_size'];


if($Assort_type == 7 || $Assort_type == 8){
    $sizeStr = $size[0]['selected_size'];
   $sizes = [];

foreach (explode(',', $sizeStr) as $sz) {
    $sizes[] = [
        'size_name' => trim($sz)
    ];
}

  
}else{
    $sizes = $size;
}


?>


<table  width="100%"> 
 
        
</table>

<table cellspacing="0" cellpadding="3" border="0" width="100%" style="margin-top:10px" >
        <tr>
         <td align="center" style="border-bottom:1px solid #151515;font-size:18px;padding-bottom:10px"><b>Packing List </b></td>
         </tr>
       </table>
<table style="margin-top:2px" border="0" width="100%">
        <tr>    
        <td width="50%" style="padding-bottom:0px"><b>Consignor:</b>  </td>
        <td width="50%" style="padding-bottom:0px" align="center"> <b>Packing List Details<b> </td>
        </tr>
</table>
<table width="100%"  class="table">
    <tr>
       <td width="45%" >
  <table class="table" width="100%" style="border:1px solid black;">
      <tbody>
                                          <tr >
                                                <td class="process-title"> Name</td>
                                                 <td class="process-valuemid">:</td>
                                                <td class="process-value"><?php echo $subcompany_datas['companyname'];?></td>
                                            </tr>
                                             <tr class="address-row" >
                                                <td class="process-title">Address</td>
                                                 <td class="process-valuemid">:</td>
                                                <td class="process-value"></b> <?php echo $subcompany_datas['address'];?>, <?php echo $subcompany_datas['city'];?> - <?php echo $subcompany_datas['pincode'];?>.
           <?php echo $subcompany_datas['state'];?>, <?php echo $subcompany_datas['country'];?>.<?php echo $subcompany_datas['address'];?>, <?php echo $subcompany_datas['city'];?> - <?php echo $subcompany_datas['pincode'];?>.
           <?php echo $subcompany_datas['state'];?>, <?php echo $subcompany_datas['country'];?>.</td>
                                            </tr>
                                            <tr>
                                                <td class="process-title">GST No</td>
                                                 <td class="process-valuemid">:</td>
                                                <td class="process-value"><?php echo $subcompany_datas['gst_no']; ?></td>
                                            </tr>
                                             <tr>
                                                <td class="process-title">IE Code</td>
                                                 <td class="process-valuemid">:</td>
                                                <td class="process-value"><?php echo $subcompany_datas['IECODE']; ?></td>
                                            </tr>
                                              <tr>
                                                <td class="process-title">Cont. Details</td>
                                                 <td class="process-valuemid">:</td>
                                                <td class="process-value"><?php echo $company_data['merchantMobile']; ?></td>
                                            </tr>
                                             
            </tbody>
  </table>
   <table class="table" width="100%" style="margin-top:3px">
      <tbody>
        <tr ><td class="process-value" ><b>Consignee:</b></td></tr>
                </tbody>
        </table>
  <table class="table" width="100%" style="border:1px solid black;margin-top:3px" >
      <tbody>
                                          <tr >
                                                <td class="process-title"> Name</td>
                                                 <td class="process-valuemid">:</td>
                                                <td class="process-value"> <?php echo $pack_head_cons['consigneeAgent']['name']; ?></td>
                                            </tr>
                                             <tr class="address-row">
                                                <td class="process-title">Address</td>
                                                 <td class="process-valuemid">:</td>
                                               <?php if (!empty($pack_head_cons['consigneeAgent'])): ?>
<td class="process-main-value">
    
    <?php echo $pack_head_cons['consigneeAgent']['address']; ?>,
   
</td>
<?php endif; ?>
                                            </tr>
                                             <tr>
                                                <td class="process-title">e-mail</td>
                                                 <td class="process-valuemid">:</td>
                                               <?php if (!empty($pack_head_cons['consigneeAgent'])): ?>
<td class="process-main-value">
    
   
    <?php echo $pack_head_cons['consigneeAgent']['emailid']; ?> 
    
</td>
<?php endif; ?>
                                            </tr>
                                            <tr>
                                                <td class="process-title">Cont. Details</td>
                                                 <td class="process-valuemid">:</td>
                                               <?php if (!empty($pack_head_cons['consigneeAgent'])): ?>
<td class="process-main-value">
    
   
    <?php echo $pack_head_cons['consigneeAgent']['phone']; ?> 
    
</td>
<?php endif; ?>
                                            </tr>
                                           
            </tbody>
  </table>

        </td>
         <td width="2%"  style="border:0px "></td>
          <td width="53%" style="border:1px solid black;">
            <table class="table" width="100%">
                                        <tbody>
                                          <tr>
                                                <td class="process-title2">Invoice No:</td>
                                                 <td class="process-valuemid">:</td>
                                                <td class="process-value"></td>
                                            </tr>
                                             <tr>
                                                <td class="process-title2">Invoice Date</td>
                                                 <td class="process-valuemid">:</td>
                                                <td class="process-value"></td>
                                            </tr>
                                             <tr>
                                                <td class="process-title2">Packing List Page No</td>
                                                 <td class="process-valuemid">:</td>
                                                <td class="process-value"></td>
                                            </tr>
                                             <tr>
                                                <td class="process-title2">Buyer's P.O. No</td>
                                                 <td class="process-valuemid">:</td>
                                                <td class="process-value">
                                                    <?php echo !empty($packiglist_header['packigheader'][0]['pono_enq_refno']) ? $packiglist_header['packigheader'][0]['pono_enq_refno'] : ''; ?>
                           
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="process-title2">Buyer's P.O. Date</td>
                                                 <td class="process-valuemid">:</td>
                                                <td class="process-value">
                                                   <?php echo !empty($packiglist_header['packigheader'][0]['po_enquiry_date']) ? $packiglist_header['packigheader'][0]['po_enquiry_date'] : ''; ?>
                           
                                            </td>
                                            </tr>
                                            <tr>
                                                <td class="process-title2">Country of Origin</td>
                                                 <td class="process-valuemid">:</td>
                                                <td class="process-value">
                                                    <?php echo !empty($packiglist_header['packigheader'][0]['ContryofOrigin']) ? $packiglist_header['packigheader'][0]['ContryofOrigin'] : ''; ?>
                          
                                                </td>
                                            </tr>
                                             <tr>
                                                <td class="process-title2">Country of Destination</td>
                                                 <td class="process-valuemid">:</td>
                                                <td class="process-value">
                                                     <?php echo !empty($packiglist_header['packigheader'][0]['ContryofDestination']) ? $packiglist_header['packigheader'][0]['ContryofDestination'] : ''; ?>
                           
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="process-title2">Mode of Shipment</td>
                                                 <td class="process-valuemid">:</td>
                                                <td class="process-value">
                                                     <?php echo !empty($packiglist_header['packigheader'][0]['po_shipment_mode']) ? $packiglist_header['packigheader'][0]['po_shipment_mode'] : ''; ?>
                           
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="process-title2">Port of Loading</td>
                                                 <td class="process-valuemid">:</td>
                                                <td class="process-value">
                                                    <?php echo !empty($packiglist_header['packigheader'][0]['PortofLoading']['portname']) ? $packiglist_header['packigheader'][0]['PortofLoading']['portname'] : ''; ?>,
                                <?php echo !empty($packiglist_header['packigheader'][0]['PortofLoading']['portcity']) ? $packiglist_header['packigheader'][0]['PortofLoading']['portcity'] : ''; ?>
                      
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="process-title2">Port of Final Discharge</td>
                                                 <td class="process-valuemid">:</td>
                                                <td class="process-value">
                                                    <?php echo !empty($packiglist_header['packigheader'][0]['PortofFinalDischarge']['portname']) ? $packiglist_header['packigheader'][0]['PortofFinalDischarge']['portname'] : ''; ?>,
                                <?php echo !empty($packiglist_header['packigheader'][0]['PortofFinalDischarge']['portcity']) ? $packiglist_header['packigheader'][0]['PortofFinalDischarge']['portcity'] : ''; ?>
                      
                                                </td>
                                            </tr>
                                           
                                          </tbody>
                                          </table>
          </td>
      </tr>
      </table>
      <table  width="100%">
       
         <td align="left" style="border-bottom:1px solid font-size:20px; padding-bottom: 5px;padding-top: 5px;"><b> Material Issued Details:</b></td>
         </tr>
       </table>
     <table class="details" width="100%" style="border:1px solid black;" >
  <thead>
    <tr width="100%">
       <th width="5%" class="process-title12">S.No.</th>
      <th width="6%" class="process-title12" >Carton No. <br> </th>
      <th width="6%" class="process-title12" >Style No.<br> </th>
      <th width="6%" class="process-title12" >HS Code</th>
      <th width="8%" class="process-title12" >Unit Packing Code (UPC)</th>
      <th width="10%" class="process-title12" >Description of Goods</th>
      <th width="8%"class="process-title12" >Combo / Colour</th>
        <?php foreach ($sizes as $sz) { ?>
        <th width="4%" class="process-title12" ><?php echo $sz['size_name']; ?></th>
    <?php } ?> 
     
     <?php  if($Assort_type == 7 || $Assort_type == 8){?> 
       <th width="5%" class="process-title12" >Qty. Per Colour</th> 
        <th width="5%"  class="process-title12">Qty. Per Carton</th>
        <?php }else {?> 
         <th width="5%" class="process-title12" >Qty. Per Carton</th> 
        <th width="5%"  class="process-title12">UOM</th>
        <?php }?>
    
      <th width="6%" class="process-title12" >No. of Cartons</th>
      <th width="5%" class="process-title12" >Total Qty</th>
      <th width="5%" class="process-title12" >UOM</th>
      <th width="5%" class="process-title12">Net Wt (Kgs)</th>
      <th width="5%" class="process-title12">Gross Wt (Kgs)</th>
      
    </tr>
  </thead>
  
    <tbody>
<?php 
$totalCartons = 0;
$totalQty     = 0;
$totalNetWt   = 0;
$totalGrossWt = 0;


function showVal($val, $decimals = null) {
    if ($val === '' || $val === null) return '';
    if ((float)$val == 0) return '';

    return ($decimals !== null)
        ? number_format((float)$val, $decimals)
        : $val;
}

foreach ($assortmentdata['data'] as $index => $r) { ?>

<?php
    $sizeStartIndex = 8;
    $sizeCount = count($sizes);
    $afterSizeIndex = $sizeStartIndex + $sizeCount;

    $cartno1  = $r[2] ?? 0;
$style1    = $r[ 3] ?? 0;
$hscode1    = $r[ 4] ?? 0;
$isRowEmpty1 = (
   
    (float)$cartno1  == 0 &&
    (float)$style1    == 0 &&
    (float)$hscode1    == 0
   
);
?>

<tr>
    <td align="center"> <?php echo  $isRowEmpty1 ? '' : preg_replace('/[^0-9]/', '', $r[1]); ?></td>
    
    <td style="padding-left:4px;"><?php echo $r[2]; ?></td>
    <td style="padding-left:4px;" ><?php echo $r[3]; ?></td>
    <td style="padding-left:4px;" ><?php echo $r[4]; ?></td>
    <td style="padding-left:4px;" ><?php echo $r[5]; ?></td>
    <td style="padding-left:4px;" ><?php echo $r[7]; ?></td>
    <td style="padding-left:4px;" ><?php echo $r[6]; ?></td>

    <!-- 🔥 Dynamic size columns -->
    <?php

        for ($i = 0; $i < $sizeCount; $i++) {
            $val = $r[$sizeStartIndex + $i] ?? '-';
            echo '<td align="right" style="padding-right:4px;">'.($val !== '' ? $val : '-').'</td>';
        }

       
$noOfCartons1  = $r[$afterSizeIndex + 2] ?? 0;
$totalQty1    = $r[$afterSizeIndex + 3] ?? 0;
$isRowEmpty = (
   
    (float)$noOfCartons1  == 0 &&
    (float)$totalQty1    == 0 
   
);

        
    ?>

    <!-- 🔥 Dynamic columns AFTER sizes -->
    <td align="right" style="padding-right:4px;"><?php echo $r[$afterSizeIndex]; ?></td>       <!-- Qty per carton -->
    <td align="center" style="padding-right:4px;"><?php echo $r[$afterSizeIndex + 1]; ?></td>  <!-- UOM -->
    <td align="right" style="padding-right:4px;" ><?php echo $r[$afterSizeIndex + 2]; ?></td>   <!-- No of cartons -->
    <td align="right" style="padding-right:4px;" ><?php echo $r[$afterSizeIndex + 3]; ?></td>   <!-- Total Qty -->
    <td align="center" style="padding-right:4px;" > <?php echo $isRowEmpty ? '' : $r[$afterSizeIndex + 4]; ?></td>  <!-- UOM -->
   <td align="right" style="padding-right:4px;" ><?php echo showVal((float)$r[$afterSizeIndex + 5], 3); ?></td>   <!-- Net Wt -->
    <td align="right" style="padding-right:4px;" ><?php echo showVal((float)$r[$afterSizeIndex + 6], 3); ?></td>   <!-- Gross Wt -->
    
</tr>


<?php
    $totalCartons += (float) ($r[$afterSizeIndex + 2] ?? 0); // No. of Cartons
    $totalQty     += (float) ($r[$afterSizeIndex + 3] ?? 0); // Total Qty
    $totalNetWt   += (float) ($r[$afterSizeIndex + 5] ?? 0); // Net Wt
    $totalGrossWt += (float) ($r[$afterSizeIndex + 6] ?? 0); // Gross Wt
} 
?>
<!-- <tr>
    <td colspan="100%" style="padding:0; border-top:1px solid #000;"></td>
</tr> -->



<tr style="font-weight:bold; background:#f3f3f3; height:30px">
    <!-- S.No to Qty per Carton -->
    <td style="padding:10px 6px;" colspan="<?php echo 7 + $sizeCount + 2; ?>" align="right">
        TOTAL
    </td>

    <!-- No. of Cartons -->
    <td style="padding:12px 6px;" align="right"><?php echo number_format($totalCartons, 0); ?></td>

    <!-- Total Qty -->
    <td style="padding:12px 6px;" align="right"><?php echo number_format($totalQty, 0); ?></td>

    <!-- UOM -->
    <td style="padding:12px 6px;" align="center">—</td>

    <!-- Net Wt -->
    <td style="padding:12px 6px;" align="right"><?php echo number_format($totalNetWt, 3); ?></td>

    <!-- Gross Wt -->
    <td style="padding:12px 6px;" align="right"><?php echo number_format($totalGrossWt, 3); ?></td>
</tr>

  </tbody>
</table>


     

      </table>
      <table width="100%">
    <tr class="top-align">
        <td style="width:10%; padding:20px 6px; vertical-align:top;">
            <b>Declaration:</b>
        </td>
        <td style="width:80%; padding:20px 6px; vertical-align:top;">
            <?php echo $summery_data['packig'][0]['Declaration']; ?>
        </td>
    </tr>
        </table>

      <table width="100%" >
    
       
    <tr class="top-align">

        <!-- LEFT TABLE -->
        <td width="27%">
            <table class="details1">
                <thead>
                     <tr><th colspan="4" style="text-align:center;">Particulars</th></tr>
                    <tr>
                        <th width="3%">S.No.</th>
                        <th width="45%">Carton Dimension<br>(L × W × H) – Inches</th>
                        <th width="20%">No. of Cartons</th>
                        <th width="22%">CBM</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                     $total_cartons = 0;
                   $total_cbm = 0;
                    foreach ($pack_data['data'] as $index => $r) { 
                        $total_cartons += (int)$r[3];
                       $total_cbm     += (float)$r[4];
                        ?>
                    <tr>
                        <td class="center"><?php echo $index + 1; ?></td>
                        <td class="center"><?php echo $r[2]; ?></td>
                        <td class="right"><?php echo $r[3]; ?></td>
                        <td class="right"><?php echo number_format((float)$r[4], 3); ?></td>
                    </tr>
                    <?php } ?>
                </tbody>
                 <tfoot>
        <tr style="font-weight:bold; background:#f3f3f3;">
            <td colspan="2" class="right">Total</td>
            <td class="right"><?php echo $total_cartons; ?></td>
            <td class="right"><?php echo number_format($total_cbm, 3); ?></td>
        </tr>
    </tfoot>
            </table>
        </td>

        <td width="1%"></td>

        <!-- SUMMARY TABLE -->
        <td width="22%">
            <table class="details1">
                <tbody>
                    <tr><th colspan="2" style="text-align:center;">Summary</th></tr>
                    <tr><td>Total No. of Cartons:</td><td class="right"><?php echo $summery_data['summery'][0]['total_no_of_cartons']; ?></td></tr>
                    <tr><td>Total Quantity (Pcs / Set):</td><td class="right"><?php echo $summery_data['summery'][0]['Total_Qty']; ?></td></tr>
                    <tr><td>Total Net Weight (Kgs):</td><td class="right"><?php echo $summery_data['summery'][0]['Net_Wt']; ?></td></tr>
                    <tr><td>Total Gross Weight (Kgs):</td><td class="right"><?php echo $summery_data['summery'][0]['Gross_Wt']; ?></td></tr>
                    <tr><td>Total CBM:</td><td class="right"><?php echo number_format((float)$summery_data['cbm'][0]['total_cbm'], 3); ?>
</td></tr>
                    
                </tbody>
            </table>
        </td>
        <td width="1%"></td>
        <!-- PACKING DETAILS -->
        <td width="25%">
            <table class="details1">
    <tbody>
        <tr>
            <th colspan="2">Packing Details</th>
        </tr>

        <tr>
            <td style="width:37%; padding:14px 0;padding-left:4px">Packing Type:</td>
            <td style="width:63%; padding:14px 0; padding-left:4px">
                <?php echo $summery_data['packig'][0]['packingType']; ?>
            </td>
        </tr>

        <tr>
            <td style="padding:14px 0;padding-left:4px">Markings on Carton:</td>
            <td style="padding:14px 0;padding-left:4px">
                <?php echo $summery_data['packig'][0]['Markings_on_Carton']; ?>
            </td>
        </tr>
    </tbody>
</table>
        </td>

       <td width="6%"></td>

        <!-- SIGNATURE -->
       <td width="15%" >
    <table class="details11" style="margin-top: 10px; width:100%;">
        <tbody>
            <tr>
                <td class="sign-td" style="height:100px;">
                    For (<?php echo $subcompany_datas['companyname']; ?>)
                </td>
            </tr>
            <tr>
                <td class="sign-td">
                    Authorised Signatory
                </td>
            </tr>
        </tbody>
    </table>
</td>

    </tr>
</table>


      

</body>
</html> 
 