<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

    class Documentrequest extends CI_Controller {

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
                 $VarId = $this->uri->segment(4);
            if ($VarId <> '' && is_numeric(base64_decode(urldecode($VarId))))
            {
                $VarEnqId       = base64_decode(urldecode($VarId));
            }
            $ArrCommonHeaderData = $this->commonheaderdata($VarEnqId);
            $subid=$this->subb_id;
           
            $subcompany_data = $this->RequestCadModel->getsubscribercompanydetail($subid);
            $this->load->view('request/documentrequest', 
                         array('VarEnqId'=>$VarEnqId, 'ArrCommonHeaderData' => $ArrCommonHeaderData, 'subcompany_data' => $subcompany_data));
        }  
        
         public function Shipmentinvoice() {
              $VarEnqId   = '';
               $request_id = '';
               $PO_Number = '';

$VarId = $this->uri->segment(4);
if ($VarId <> '' && is_numeric(base64_decode(urldecode($VarId)))) {
    $VarEnqId = base64_decode(urldecode($VarId));
}



          $requestt_id = $this->uri->segment(5);
         if ($requestt_id <> '' && is_numeric(base64_decode(urldecode($requestt_id)))) {
              $request_id = base64_decode(urldecode($requestt_id));
               }


               $PONo = $this->uri->segment(6);
               if ($PONo <> '') {
                 $PO_Number = base64_decode(urldecode($PONo)); // allow string
            }


           
            $ArrCommonHeaderData = $this->commonheaderdata($VarEnqId);
            $styleNameRefNo = $ArrCommonHeaderData['ArrEnquiryDetails']['stylenamerefno'];
             $subid=$this->subb_id;
            $subcompany_data = $this->RequestCadModel->getsubscribercompanydetail($subid);

            //print_r($subcompany_data)+
          
           
           
            
            //$assortment_name=$this->WorkInProcessModel->getAssortmentName($Assort_id);
            //$summery_data = $this->WorkInProcessModel->getsummery_data($VarEnqId, $Assort_id, $PO_Number);
            $packiglist_header = $this->WorkInProcessModel->packiglist_header($VarEnqId, $PO_Number);
            $pack_head_cons = $this->WorkInProcessModel->packiglist_header_consignee($VarEnqId, $PO_Number);

             $invoice_details = $this->WorkInProcessModel->shipment_invoice_details($VarEnqId,$request_id, $PO_Number);
            //print_r($invoice_details);


            
            $this->load->view('request/invoice_request', 
                         array('VarEnqId'=>$VarEnqId, 'ArrCommonHeaderData' => $ArrCommonHeaderData, 'subcompany_data' => $subcompany_data,'styleNameRefNo' => $styleNameRefNo,'PO_Number' => $PO_Number, 'request_id' => $request_id,    'packiglist_header' => $packiglist_header, 'pack_head_cons' => $pack_head_cons, 'invoice_details' => $invoice_details));
   
        } 
         public function Shipmentinvoice_print() {
              $VarEnqId   = '';
               $request_id = '';
               $PO_Number = '';

$VarId = $this->uri->segment(4);
if ($VarId <> '' && is_numeric(base64_decode(urldecode($VarId)))) {
    $VarEnqId = base64_decode(urldecode($VarId));
}



          $requestt_id = $this->uri->segment(5);
         if ($requestt_id <> '' && is_numeric(base64_decode(urldecode($requestt_id)))) {
              $request_id = base64_decode(urldecode($requestt_id));
               }


               $PONo = $this->uri->segment(6);
               if ($PONo <> '') {
                 $PO_Number = base64_decode(urldecode($PONo)); // allow string
            }

            //print_r($PO_Number);


           
            $ArrCommonHeaderData = $this->commonheaderdata($VarEnqId);
            $styleNameRefNo = $ArrCommonHeaderData['ArrEnquiryDetails']['stylenamerefno'];
             $subid=$this->subb_id;
            $subcompany_data = $this->RequestCadModel->getsubscribercompanydetail($subid);

            //print_r($subcompany_data)+
          
           
           
            
            //$assortment_name=$this->WorkInProcessModel->getAssortmentName($Assort_id);
            //$summery_data = $this->WorkInProcessModel->getsummery_data($VarEnqId, $Assort_id, $PO_Number);
            $packiglist_header = $this->WorkInProcessModel->packiglist_header($VarEnqId, $PO_Number);
            $pack_head_cons = $this->WorkInProcessModel->packiglist_header_consignee($VarEnqId, $PO_Number);

             $invoice_details = $this->WorkInProcessModel->shipment_invoice_details($VarEnqId,$request_id, $PO_Number);
            //print_r($invoice_details);


            
            $this->load->view('request/invoice_request_print', 
                         array('VarEnqId'=>$VarEnqId, 'ArrCommonHeaderData' => $ArrCommonHeaderData, 'subcompany_data' => $subcompany_data,'styleNameRefNo' => $styleNameRefNo,'PO_Number' => $PO_Number, 'request_id' => $request_id,    'packiglist_header' => $packiglist_header, 'pack_head_cons' => $pack_head_cons, 'invoice_details' => $invoice_details));
   
        }  

         public function Shipmentinvoice_print_pdf() {
              $VarEnqId   = '';
               $request_id = '';
               $PO_Number = '';

$VarId = $this->uri->segment(4);
if ($VarId <> '' && is_numeric(base64_decode(urldecode($VarId)))) {
    $VarEnqId = base64_decode(urldecode($VarId));
}



          $requestt_id = $this->uri->segment(5);
         if ($requestt_id <> '' && is_numeric(base64_decode(urldecode($requestt_id)))) {
              $request_id = base64_decode(urldecode($requestt_id));
               }


               $PONo = $this->uri->segment(6);
               if ($PONo <> '') {
                 $PO_Number = base64_decode(urldecode($PONo)); // allow string
            }


           
            $ArrCommonHeaderData = $this->commonheaderdata($VarEnqId);
            $styleNameRefNo = $ArrCommonHeaderData['ArrEnquiryDetails']['stylenamerefno'];
             $subid=$this->subb_id;
            $subcompany_data = $this->RequestCadModel->getsubscribercompanydetail($subid);

            //print_r($subcompany_data)+
          
           
           
            
            //$assortment_name=$this->WorkInProcessModel->getAssortmentName($Assort_id);
            //$summery_data = $this->WorkInProcessModel->getsummery_data($VarEnqId, $Assort_id, $PO_Number);
            $packiglist_header = $this->WorkInProcessModel->packiglist_header($VarEnqId, $PO_Number);
            $pack_head_cons = $this->WorkInProcessModel->packiglist_header_consignee($VarEnqId, $PO_Number);
             //print_r($pack_head_cons);
             $invoice_details = $this->WorkInProcessModel->shipment_invoice_details($VarEnqId,$request_id, $PO_Number);
            //print_r($invoice_details);


            
             $this->load->view('request/invoice_request_print_pdf', 
                          array('VarEnqId'=>$VarEnqId, 'ArrCommonHeaderData' => $ArrCommonHeaderData, 'subcompany_data' => $subcompany_data,'styleNameRefNo' => $styleNameRefNo,'PO_Number' => $PO_Number, 'request_id' => $request_id,    'packiglist_header' => $packiglist_header, 'pack_head_cons' => $pack_head_cons, 'invoice_details' => $invoice_details));
   
       
       
                         }  

         public function Shipmentinvoice_pdf_page() {
             
                   $VarEnqId = xssclean($this->input->post('enquiry_id'));
                   $invoice_no = xssclean($this->input->post('invoice_no'));
                   $request_id = xssclean($this->input->post('request_id'));
                    $PO_Number = xssclean($this->input->post('PO_Number'));

                   
                   
           
            $ArrCommonHeaderData = $this->commonheaderdata($VarEnqId);
            $styleNameRefNo = $ArrCommonHeaderData['ArrEnquiryDetails']['stylenamerefno'];
            $subid=$this->subb_id;
            $subcompany_data = $this->RequestCadModel->getsubscribercompanydetail($subid);

               $packiglist_header = $this->WorkInProcessModel->packiglist_header($VarEnqId, $PO_Number);
            $pack_head_cons = $this->WorkInProcessModel->packiglist_header_consignee($VarEnqId, $PO_Number);

             $invoice_details = $this->WorkInProcessModel->shipment_invoice_details($VarEnqId,$request_id, $PO_Number);
           //print_r($invoice_details);
              $data = $this->WorkInProcessModel->getdocumentinvoice($VarEnqId,$request_id, $PO_Number);
           
             $output = [];

       $output['ArrCommonHeaderData'] = $ArrCommonHeaderData;
       $output['styleNameRefNo']      = $styleNameRefNo;
       $output['subcompany_data']     = $subcompany_data;
       $output['packiglist_header']   = $packiglist_header;
       $output['pack_head_cons']      = $pack_head_cons;
       $output['invoice_details']     = $invoice_details;
       $output['invoice_data_table']     = $data;

       ///print_r($invoice_details['invoice_data'][0]['invoice_declaration']);
      
        $this->load->view('request/doc/invoice_pdf_page.php',$output);
            
        //print_r($output['invoice_details']);

        
        // Get output html
        $html = $this->output->get_output();
       // $html='<h1>Welcome to CodexWorld.com</h1>';
        // Load pdf library
        $this->load->library('Dompdfs');
        
        // Load HTML content
        $this->dompdf->loadHtml($html);
        
        // (Optional) Setup the paper size and orientation
        //$this->dompdf->setPaper('A4', 'landscape');
         $this->dompdf->setPaper('A4', 'portrate');
        
        // Render the HTML as PDF
        $this->dompdf->render();
        
        // Output the generated PDF (1 = download and 0 = preview)
        $this->dompdf->stream("proformainvoice.pdf", array("Attachment"=>0));
       
       
                         }  

                         public function Shipmentinvoice_print_page() {
             
                   $VarEnqId = xssclean($this->input->post('enquiry_id'));
                   $invoice_no = xssclean($this->input->post('invoice_no'));
                   $request_id = xssclean($this->input->post('request_id'));
                    $PO_Number = xssclean($this->input->post('PO_Number'));

                   
                   
           
            $ArrCommonHeaderData = $this->commonheaderdata($VarEnqId);
            $styleNameRefNo = $ArrCommonHeaderData['ArrEnquiryDetails']['stylenamerefno'];
            $subid=$this->subb_id;
            $subcompany_data = $this->RequestCadModel->getsubscribercompanydetail($subid);

               $packiglist_header = $this->WorkInProcessModel->packiglist_header($VarEnqId, $PO_Number);
            $pack_head_cons = $this->WorkInProcessModel->packiglist_header_consignee($VarEnqId, $PO_Number);

             $invoice_details = $this->WorkInProcessModel->shipment_invoice_details($VarEnqId,$request_id, $PO_Number);
           //print_r($invoice_details);
              $data = $this->WorkInProcessModel->getdocumentinvoice($VarEnqId,$request_id, $PO_Number);
           
             $output = [];

       $output['ArrCommonHeaderData'] = $ArrCommonHeaderData;
       $output['styleNameRefNo']      = $styleNameRefNo;
       $output['subcompany_data']     = $subcompany_data;
       $output['packiglist_header']   = $packiglist_header;
       $output['pack_head_cons']      = $pack_head_cons;
       $output['invoice_details']     = $invoice_details;
       $output['invoice_data_table']     = $data;

       ///print_r($invoice_details['invoice_data'][0]['invoice_declaration']);
      
        $this->load->view('request/doc/invoice_print_page.php',$output);
            
        //print_r($output['invoice_details']);

        
        // Get output html
        $html = $this->output->get_output();
       // $html='<h1>Welcome to CodexWorld.com</h1>';
        // Load pdf library
        $this->load->library('Dompdfs');
        
        // Load HTML content
        $this->dompdf->loadHtml($html);
        
        // (Optional) Setup the paper size and orientation
        //$this->dompdf->setPaper('A4', 'landscape');
         $this->dompdf->setPaper('A4', 'portrate');
        
        // Render the HTML as PDF
        $this->dompdf->render();
        
        // Output the generated PDF (1 = download and 0 = preview)
        $this->dompdf->stream("proformainvoice.pdf", array("Attachment"=>0));
       
       
                         }  

                         
        public function cadDeptDetails() {
             $object = xssclean($this->input->post('data'));
            $id = xssclean($this->input->post('enquiry_id'));
            $req_data = json_decode($object);
            //print_r($req_data);
            
                   $VarId = $this->uri->segment(4);
                   $reqId = $this->uri->segment(6);
            if ($VarId <> '' && is_numeric(base64_decode(urldecode($VarId))))
            {
                $VarEnqId = base64_decode(urldecode($VarId));
            }
    
            if ($reqId <> '' && is_numeric(base64_decode(urldecode($reqId))))
            {
                $reqEnqId = base64_decode(urldecode($reqId));
            }
             $subid=$this->subb_id;
           
        $subcompany_data = $this->RequestCadModel->getsubscribercompanydetail($subid);

            $requestData = $this->RequestCadModel->getRequestDataa($VarEnqId, $reqEnqId);
            //print_r($requestData);die;
            $ArrCommonHeaderData = $this->commonheaderdata($VarEnqId);
             //print_r($ArrCommonHeaderData);
            $this->load->view('document/documentDeptDetails', 
                         array('VarEnqId'=>$VarEnqId, 'pending_status' => 1,
                               'reqId' => $reqEnqId, 
                               'ArrCommonHeaderData' => $ArrCommonHeaderData,
                               'requestData' => $requestData,
                               'subcompany_data' => $subcompany_data,
 
                            ));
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