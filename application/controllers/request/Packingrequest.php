<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

    class Packingrequest extends CI_Controller {

        public function __construct() {
            parent::__construct();
            //error_reporting(E_ALL);
            $this->load->helper('xssclean');
            fnIfCheckUserLoggedIn();
            $this->load->model(CNFCOMPANY . 'menquirymodel');
            $this->load->model(CNFCOMPANY . 'workinprogressmodel');
            $ArrUserLoggedInfo = fnGetUserLoggedInfo('1');
            $this->companyid = $ArrUserLoggedInfo['companyid'];
            $this->userid = $ArrUserLoggedInfo['id'];
            $this->userid_type = $ArrUserLoggedInfo['usertype'];
            $this->mysqldatetime = date('Y-m-d H:i:s');
            $this->load->model('WorkInProcessModel');
            $this->load->model('RequestCadModel');
            $this->load->model('commonmodel');
            $this->load->model('managementmodel');
            $this->load->model(CNFCOMPANY . "mcadrequestmodel");
            $this->load->model(CNFCOMPANY . 'orderentrymodel');
            $ArrObjsubscriber_id = $this->commonmodel->getsubscriberid($this->userid = $ArrUserLoggedInfo['id']);
            $this->subscriber_id = 'Sub_Id_' . $ArrObjsubscriber_id->subscriber_id;

             $this->subb_id = $ArrObjsubscriber_id->subscriber_id;
        }

        public function index() {
               $VarEnqId   = '';
$Assort_id = '';
$PO_Number = '';
$req_id_no = '';

$VarId = $this->uri->segment(4);
if ($VarId <> '' && is_numeric(base64_decode(urldecode($VarId)))) {
    $VarEnqId = base64_decode(urldecode($VarId));
}

$Assortment_id = $this->uri->segment(5);
if ($Assortment_id <> '' && is_numeric(base64_decode(urldecode($Assortment_id)))) {
    $Assort_id = base64_decode(urldecode($Assortment_id));
}

$PONo = $this->uri->segment(6);
if ($PONo <> '') {
    $PO_Number = base64_decode(urldecode($PONo)); // allow string
}

$req_id = $this->uri->segment(7);
if ($req_id <> '') {
    $req_id_no = base64_decode(urldecode($req_id)); // allow string
}

//print_r($req_id_no);


            //print_r($Assort_id);
              //print_r($PO_Number);
            $ArrCommonHeaderData = $this->commonheaderdata($VarEnqId);
            $styleNameRefNo = $ArrCommonHeaderData['ArrEnquiryDetails']['stylenamerefno'];
          
            $subid=$this->subb_id;
           
            $subcompany_data = $this->RequestCadModel->getsubscribercompanydetail($subid);
            if($Assort_id >= '1' && $Assort_id <= '4'){
            $sizeChart = $this->WorkInProcessModel->getSizeChart($VarEnqId);
            $getassortmentsize_data = $this->WorkInProcessModel->getSizeMaster($sizeChart);
            }else{
             $getassortmentsize_data = $this->WorkInProcessModel->getassortmentsize($VarEnqId, $Assort_id, $PO_Number);
          
            }
            $assortment_name=$this->WorkInProcessModel->getAssortmentName($Assort_id);
            $summery_data = $this->WorkInProcessModel->getsummery_data($VarEnqId, $Assort_id, $PO_Number);
            $packiglist_header = $this->WorkInProcessModel->packiglist_header($VarEnqId, $PO_Number);
            $pack_head_cons = $this->WorkInProcessModel->packiglist_header_consignee($VarEnqId, $PO_Number);


             //print_r($summery_data);
            //$summery_data = $this->WorkInProcessModel->getsummery_data($VarEnqId, '7', $PO_Number);
            //print_r($summery_data);

            //print_r($getassortmentsize_data);
            
            $this->load->view('request/packingrequest', 
                         array('VarEnqId'=>$VarEnqId, 'ArrCommonHeaderData' => $ArrCommonHeaderData, 'subcompany_data' => $subcompany_data,'Assort_id' => $Assort_id,'PO_Number' => $PO_Number, 'getassortmentsize_data' => $getassortmentsize_data, 'assortment_name' => $assortment_name, 'styleNameRefNo' => $styleNameRefNo, 'summery_data' => $summery_data, 'packiglist_header' => $packiglist_header, 'pack_head_cons' => $pack_head_cons, 'req_id_no' => $req_id_no));
        } 

         public function Packingrequest_pdf()
        {

         $VarEnqId = $_POST['enquiry_id'];
          $Assort_id = $_POST['Assort_id'];
          $PO_Number = $_POST['PO_Number'];
            $subid=$this->subb_id;

           $summery_data = $this->WorkInProcessModel->getsummery_data($VarEnqId, $Assort_id, $PO_Number);
            $packiglist_header = $this->WorkInProcessModel->packiglist_header($VarEnqId, $PO_Number);
            //$pack_head_cons = 
            //$data = $this->WorkInProcessModel->getdetailsOfAssortmentparticulars( $VarEnqId, $Assort_id, $PO_Number);
          
             if($Assort_id >= '1' && $Assort_id <= '4'){
            $sizeChart = $this->WorkInProcessModel->getSizeChart($VarEnqId);
            $getassortmentsize_data = $this->WorkInProcessModel->getSizeMaster($sizeChart);
            $output ['assortmentdata'] = $this->WorkInProcessModel->getdetailsOfAssortmentType1_2_pdf($VarEnqId, $Assort_id, $PO_Number);
           
            }else{
             $getassortmentsize_data = $this->WorkInProcessModel->getassortmentsize($VarEnqId, $Assort_id, $PO_Number);
             $output ['assortmentdata'] = $this->WorkInProcessModel->getdetailsOfAssortmentType7_8_1_pdf($VarEnqId, $Assort_id, $PO_Number);
           
            }
             $output['Assort_type'] = $Assort_id;
             $output['company_data'] = $this->commonheaderdata($VarEnqId);
            $output['subcompany_data'] = $this->RequestCadModel->getsubscribercompanydetail($subid);
            $output['summery_data'] = $this->WorkInProcessModel->getsummery_data($VarEnqId, $Assort_id, $PO_Number);
            $output['pack_head_cons'] = $this->WorkInProcessModel->packiglist_header_consignee($VarEnqId, $PO_Number);
            $output ['packiglist_header'] = $this->WorkInProcessModel->packiglist_header($VarEnqId, $PO_Number);
            $output ['particulars_data'] = $this->WorkInProcessModel->getdetailsOfAssortmentparticulars1( $VarEnqId, $Assort_id, $PO_Number);
             $output ['getassortmentsize_data'] = $getassortmentsize_data;
          
        //    $output['surplusDatas'] = $this->RequestBomModel->getsurplusData($stm_ref_no);
        //     $output['surplusDatasspi'] = $this->RequestBomModel->getsurplusDataspi($stm_ref_no);
        //     $output['subcompany_data'] = $this->RequestBomModel->getsubscribercompanydetail($subid);

        //    //print_r($output['surplusDatas']);
        //    $output['surplus_data'] = $this->RequestBomModel->getStockTransferDetailss($stm_ref_no);


             $this->load->view('request/doc/packing_assort1_pdf',$output);
            // Get output html
        $html = $this->output->get_output();
       // $html='<h1>Welcome to CodexWorld.com</h1>';
        // Load pdf library
        $this->load->library('Dompdfs');
        
        // Load HTML content
        $this->dompdf->loadHtml($html);
        
        // (Optional) Setup the paper size and orientation
        $this->dompdf->setPaper('A4', 'landscape');
        
        // Render the HTML as PDF
        $this->dompdf->render();
        
        // Output the generated PDF (1 = download and 0 = preview)
        $this->dompdf->stream("proformainvoice.pdf", array("Attachment"=>0));
        
           
        }
         public function Packingrequest_print()
        {

         $VarEnqId = $_POST['enquiry_id'];
          $Assort_id = $_POST['Assort_id'];
          $PO_Number = $_POST['PO_Number'];
            $subid=$this->subb_id;

           $summery_data = $this->WorkInProcessModel->getsummery_data($VarEnqId, $Assort_id, $PO_Number);
            $packiglist_header = $this->WorkInProcessModel->packiglist_header($VarEnqId, $PO_Number);
            //$pack_head_cons = 
            //$data = $this->WorkInProcessModel->getdetailsOfAssortmentparticulars( $VarEnqId, $Assort_id, $PO_Number);
          
             if($Assort_id >= '1' && $Assort_id <= '4'){
            $sizeChart = $this->WorkInProcessModel->getSizeChart($VarEnqId);
            $getassortmentsize_data = $this->WorkInProcessModel->getSizeMaster($sizeChart);
            $output ['assortmentdata'] = $this->WorkInProcessModel->getdetailsOfAssortmentType1_2_pdf($VarEnqId, $Assort_id, $PO_Number);
           
            }else{
             $getassortmentsize_data = $this->WorkInProcessModel->getassortmentsize($VarEnqId, $Assort_id, $PO_Number);
             $output ['assortmentdata'] = $this->WorkInProcessModel->getdetailsOfAssortmentType7_8_1_pdf($VarEnqId, $Assort_id, $PO_Number);
           
            }
             $output['Assort_type'] = $Assort_id;
             $output['company_data'] = $this->commonheaderdata($VarEnqId);
            $output['subcompany_data'] = $this->RequestCadModel->getsubscribercompanydetail($subid);
            $output['summery_data'] = $this->WorkInProcessModel->getsummery_data($VarEnqId, $Assort_id, $PO_Number);
            $output['pack_head_cons'] = $this->WorkInProcessModel->packiglist_header_consignee($VarEnqId, $PO_Number);
            $output ['packiglist_header'] = $this->WorkInProcessModel->packiglist_header($VarEnqId, $PO_Number);
            $output ['particulars_data'] = $this->WorkInProcessModel->getdetailsOfAssortmentparticulars1( $VarEnqId, $Assort_id, $PO_Number);
             $output ['getassortmentsize_data'] = $getassortmentsize_data;
          
        //    $output['surplusDatas'] = $this->RequestBomModel->getsurplusData($stm_ref_no);
        //     $output['surplusDatasspi'] = $this->RequestBomModel->getsurplusDataspi($stm_ref_no);
        //     $output['subcompany_data'] = $this->RequestBomModel->getsubscribercompanydetail($subid);

        //    //print_r($output['surplusDatas']);
        //    $output['surplus_data'] = $this->RequestBomModel->getStockTransferDetailss($stm_ref_no);


             $this->load->view('request/doc/packing_assort1_print',$output);
            
        
           
        }
        
         public function commonheaderdata($VarEnquiryId)
        {
            $sizeChart    = $this->RequestCadModel->getSizeChart($VarEnquiryId);
            $sizeMaster   = $this->RequestCadModel->getSizeMaster($sizeChart);
    
            $sizeArray = [];
            foreach ($sizeMaster as $key => $value) {
                array_push($sizeArray, $value['size_name']);
            }
            $sizeValue = implode(", ",$sizeArray);
    
            $ArrCompanyRes       = $this->companymodel->fnGetCompanyInfo($this->companyid);
            $ArrEnquiryDetails   = $this->orderentrymodel->fnGetOrderEnquiryInfo($VarEnquiryId, $this->companyid);
            $ArrEnquiryDetails   = @$ArrEnquiryDetails[0];
            $VarHashEnquiryId    = $this->uri->segment(3);
            $ArrMerchant         = $this->commonmodel->getMerchantData($this->companyid, 1, $ArrEnquiryDetails['merchantid']);
            $ArrTeam             = $this->commonmodel->getTeamDetails($this->companyid, $ArrEnquiryDetails['merchantid']);
            $ArrCommonData       = $this->orderentrymodel->getCommonData($VarEnquiryId, $this->companyid);
            $ArrMgmt             = $this->commonmodel->getMgmtDetails($this->companyid, $ArrEnquiryDetails['mgmtid']);
            // echo "<pre>";
            // print_r($ArrEnquiryDetails);
            // echo "</pre>";
            $ArrCommonHeaderData = array(
                'companyName'       => @$ArrCompanyRes[0]['companyname'], 'companyAddress'    => @$ArrCompanyRes[0]['address'],
                'VarEnquiryId'      => $VarEnquiryId, 'VarHashEnquiryId'  => @$VarHashEnquiryId, 'merchantName'      => @$ArrMerchant[0]['contactname'],
                'merchantMobile'    => @$ArrMerchant[0]['mobile'], 'merchantCode'      => @$ArrMerchant[0]['code'],
                'merchantEmail'     => @$ArrMerchant[0]['username'], 'ArrEnquiryDetails' => $ArrEnquiryDetails,
                'ArrCommonData'     => @$ArrCommonData, 'ArrTeam' => @$ArrTeam[0], 'sizeValue' => $sizeValue,
                'companyAddress'    => @$ArrCompanyRes[0]['address'], 'companyMobile' => @$ArrCompanyRes[0]['mobile'],
                'companyEmail' => @$ArrCompanyRes[0]['emailid'], 'ArrMgmt' => @$ArrMgmt[0]
            );
            return $ArrCommonHeaderData;
        }

    }