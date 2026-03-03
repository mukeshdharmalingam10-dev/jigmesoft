<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

    class WorkInProcess extends CI_Controller {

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
            $this->load->model('commonmodel');
            $this->load->model('managementmodel');
            $this->load->model(CNFCOMPANY . "mcadrequestmodel");
            $this->load->model(CNFCOMPANY . 'orderentrymodel');
            $ArrObjsubscriber_id = $this->commonmodel->getsubscriberid($this->userid = $ArrUserLoggedInfo['id']);
            $this->subscriber_id = 'Sub_Id_' . $ArrObjsubscriber_id->subscriber_id;
              $this->subb_id = $ArrObjsubscriber_id->subscriber_id;
        }

        public function index() {
            $VarId = $this->uri->segment(3);
            if ($VarId <> '' && is_numeric(base64_decode(urldecode($VarId))))
            {
                $VarEnqId       = base64_decode(urldecode($VarId));
            }
            $userid_types=$this->userid_type ;
            $ArrCommonHeaderData = $this->commonheaderdata($VarEnqId);
            $data['enquiry_id'] = $VarEnqId;
            $data['type'] = 'orderEntry';
             $subid=$this->subb_id;

           
           
          $subcompany_data = $this->WorkInProcessModel->getsubscribercompanydetail($subid);
          $orderentry_data = $this->WorkInProcessModel->getorderentrycompanydetail($VarEnqId);
            //print_r($ArrCommonHeaderData);

            $getPackingDetails = $this->WorkInProcessModel->getPackingDetailss($VarEnqId);
            //print_r($getPackingDetails);
            $checkDraftorNot = $this->WorkInProcessModel->checkDraftorNot($VarEnqId);
            $draftVal = $this->WorkInProcessModel->get_draft_valuee($VarEnqId);
            $totVal = $this->WorkInProcessModel->get_req_empty_valuee($VarEnqId);
            $this->load->view('workinprocess/details',
                         array('VarEnqId'=>$VarEnqId,
                               'ArrCommonHeaderData' => $ArrCommonHeaderData,
                               'packingDetails' => $getPackingDetails,
                                'checkDraftorNot'=> $checkDraftorNot,
                                'draftVal' => $draftVal,
                                'totVal' => $totVal,'loguserid' => $userid_types,
                                'subcompany_data' => $subcompany_data
                            ));
        }


        public function finaloffer() {
              $VarId = $this->uri->segment(3);
            if ($VarId <> '' && is_numeric(base64_decode(urldecode($VarId))))
            {
                $VarEnqId       = base64_decode(urldecode($VarId));
            }
   
            //$VarEnqId = xssclean($this->input->post('enquiry_id'));
            $userid_types=$this->userid_type ;
           
            $ArrCommonHeaderData = $this->commonheaderdata($VarEnqId);
            $data['enquiry_id'] = $VarEnqId;
            $data['type'] = 'orderEntry';
             $subid=$this->subb_id;

            

           
           
          $subcompany_data = $this->WorkInProcessModel->getsubscribercompanydetail($subid);
          $orderentry_data = $this->WorkInProcessModel->getorderentrycompanydetail($VarEnqId);
            //print_r($ArrCommonHeaderData);

           
            $this->load->view('workinprocess/final_offer',
                         array('VarEnqId'=>$VarEnqId,
                               'ArrCommonHeaderData' => $ArrCommonHeaderData,
                               'loguserid' => $userid_types,
                                'subcompany_data' => $subcompany_data
                            ));
        }

        // ********** ORDER PROCESSING STARTS HERE *********** /

        public function commonheaderdata($VarEnquiryId)
        {
            $sizeChart    = $this->WorkInProcessModel->getSizeChart($VarEnquiryId);
            $sizeMaster   = $this->WorkInProcessModel->getSizeMaster($sizeChart);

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
            // echo "<pre>";
            // print_r($ArrEnquiryDetails);
            // echo "</pre>";
            $ArrCommonHeaderData = array(
                'companyName'       => @$ArrCompanyRes[0]['companyname'], 'companyAddress'    => @$ArrCompanyRes[0]['address'],
                'VarEnquiryId'      => $VarEnquiryId, 'VarHashEnquiryId'  => @$VarHashEnquiryId, 'merchantName'      => @$ArrMerchant[0]['contactname'],
                'merchantMobile'    => @$ArrMerchant[0]['mobile'], 'merchantCode'      => @$ArrMerchant[0]['code'],
                'merchantEmail'     => @$ArrMerchant[0]['username'], 'ArrEnquiryDetails' => $ArrEnquiryDetails,
                'ArrCommonData'     => @$ArrCommonData, 'ArrTeam' => @$ArrTeam[0], 'sizeValue' => $sizeValue
            );
            return $ArrCommonHeaderData;
        }
        
        // ********** ORDER PROCESSING ENDS HERE *********** /

        public function getComboColourDetails() {
            $enqId = xssclean($this->input->post('enquiry_id'));
            $data = $this->WorkInProcessModel->getComboColourDetailss($enqId);
            echo json_encode($data);
        }
        
        public function updateColorComboDetails() {
            $object = xssclean($this->input->post('data'));
            $id = xssclean($this->input->post('enquiry_id'));
            $req_data = json_decode($object);
            $data = $this->WorkInProcessModel->updateColorComboDetailss($req_data, $id);
            echo json_encode($data);
        }

        // ********** PO SIZE WISE QUANTITY BREAKUP STARTS HERE *********** /

        public function getPoSizewiseDetails() {
            $enqId = xssclean($this->input->post('enquiry_id'));
            $data = $this->WorkInProcessModel->getPoSizewiseDetailsS($enqId);
            echo json_encode($data);
        }
        
        public function updatePOSizeDetails() {
            $object = xssclean($this->input->post('data'));
            $id = xssclean($this->input->post('enquiry_id'));
            $req_data = json_decode($object);
            $data = $this->WorkInProcessModel->updatePOSizeDetailss($req_data, $id);
            echo json_encode($data);
        }

        // ********** COMPONENT INTAKE WISE ITEMIZED STARTS HERE *********** /
        public function getOrderEntryComponentItemized() {
            $enqId = xssclean($this->input->post('enquiry_id'));
            $data = $this->WorkInProcessModel->getOrderEntryComponentItemizedd($enqId);
            echo json_encode($data);
        }

        public function updateOrderEntryComponentItemized() {
            $object = xssclean($this->input->post('data'));
            $id = xssclean($this->input->post('enquiry_id'));
            $req_data = json_decode($object);
            $data = $this->WorkInProcessModel->updateOrderEntryComponentItemizedd($req_data, $id);
            echo json_encode($data);
        }

        // ********** PO WISE DELIVERY STARTS HERE *********** /

        public function getPoWiseDeliveryDetails() {
            $enqId = xssclean($this->input->post('enquiry_id'));
            $data = $this->WorkInProcessModel->getPoWiseDeliveryDetailss($enqId);
            echo json_encode($data);
        }
        
        public function updatePoWiseDeliveryDetails() {
            $object = xssclean($this->input->post('data'));
            $id = xssclean($this->input->post('enquiry_id'));
            $req_data = json_decode($object);
            $data = $this->WorkInProcessModel->updatePoWiseDeliveryDetailss($req_data, $id);
            echo json_encode($data);
        }
        
        // ********** COMPLETE GARMENT PROCESS FLOW STARTS HERE *********** /
        public function getOrderEntryCompleteProcess() {
            $enqId = xssclean($this->input->post('enquiry_id'));
            $data = $this->WorkInProcessModel->getOrderEntryCompleteProcesss($enqId);
            echo json_encode($data);
        }

        public function comboFilter() {
            $id = xssclean($this->input->post('id'));
            $data = $this->WorkInProcessModel->comboFilterr($id);
            echo json_encode($data);
        }
        
        public function updatePoCompleteProcess() {
            $object = xssclean($this->input->post('data'));
            $id = xssclean($this->input->post('enquiry_id'));
            $req_data = json_decode($object);
            $data = $this->WorkInProcessModel->updatePoCompleteProcesss($req_data, $id);
            echo json_encode($data);
        }

        // ********** CAD REQUIREMENT DETAILS STARTS HERE *********** /

        public function getCADRequirement() {
            $enqId = xssclean($this->input->post('enquiry_id'));
            $data = $this->WorkInProcessModel->getCADRequirementt($enqId);
            echo json_encode($data);
        }
        
        public function updateCADRequirement() {
            $object = xssclean($this->input->post('data'));
            $id = xssclean($this->input->post('enquiry_id'));
            $req_data = json_decode($object);
            $data = $this->WorkInProcessModel->updateCADRequirementt($req_data, $id);
            echo json_encode($data);
        }
        
        // ********** SAMPLE DETAILS STARTS HERE *********** /

        public function getSampleDetails() {
            $enqId = xssclean($this->input->post('enquiry_id'));
             
            //$data = $this->WorkInProcessModel->getSampleDetailss($enqId);
              $data = $this->WorkInProcessModel->getSampleDetailssa($enqId);
            echo json_encode($data);
        }
        
        public function get_req_empty_value() {
            $enqId = xssclean($this->input->post('enquiry_id'));
            $data = $this->WorkInProcessModel->get_req_empty_valuee($enqId);
            echo json_encode($data);
        }
        
        public function updateSampleDetails() {
            $object = xssclean($this->input->post('data'));
            $id = xssclean($this->input->post('enquiry_id'));
            $req_data = json_decode($object);
            $data = $this->WorkInProcessModel->updateSampleDetailss($req_data, $id);
            echo json_encode($data);
        }
        
        
        // ********** EMBELLISHMENT DETAILS STARTS HERE *********** /

        public function getEmbellishmentDetails() {
            $enqId = xssclean($this->input->post('enquiry_id'));
            $data = $this->WorkInProcessModel->getEmbellishmentDetailss($enqId);
            echo json_encode($data);
        }
        
        public function updateEmbellishmentDetails() {
            $object = xssclean($this->input->post('data'));
            $id = xssclean($this->input->post('enquiry_id'));
            $req_data = json_decode($object);
            $data = $this->WorkInProcessModel->updateEmbellishmentDetailss($req_data, $id);
            echo json_encode($data);
        }
        
        // ********** EMBELLISHMENT APPROVAL DETAILS STARTS HERE *********** /

        public function getEmbellishmentStatusDetails() {
            $enqId = xssclean($this->input->post('enquiry_id'));
            $data = $this->WorkInProcessModel->getEmbellishmentStatusDetailss($enqId);
            echo json_encode($data);
        }
        
        public function updateEmbellishmentStatusDetails() {
            $object = xssclean($this->input->post('data'));
            $id = xssclean($this->input->post('enquiry_id'));
            $req_data = json_decode($object);
            $data = $this->WorkInProcessModel->updateEmbellishmentStatusDetailss($req_data, $id);
            echo json_encode($data);
        }
        
        // ********** EMBELLISHMENT VENDOR DETAILS STARTS HERE *********** /

        public function getEmbellishmentVendorDetails() {
            $enqId = xssclean($this->input->post('enquiry_id'));
            $data = $this->WorkInProcessModel->getEmbellishmentVendorDetailss($enqId);
            echo json_encode($data);
        }
        
        public function updateEmbellishmentVendorDetails() {
            $object = xssclean($this->input->post('data'));
            $id = xssclean($this->input->post('enquiry_id'));
            $req_data = json_decode($object);
            $data = $this->WorkInProcessModel->updateEmbellishmentVendorDetailss($req_data, $id);
            echo json_encode($data);
        }
        
        // ********** BOM 1 SAMPLING APPROVAL DETAILS STARTS HERE *********** /

        public function getBOMSamplingApprovalDetails() {
            $enqId = xssclean($this->input->post('enquiry_id'));
            $data = $this->WorkInProcessModel->getBOMSamplingApprovalDetailss($enqId);
            echo json_encode($data);
        }
        
        public function updateBOMSamplingApprovalDetails() {
            $object = xssclean($this->input->post('data'));
            $id = xssclean($this->input->post('enquiry_id'));
            $req_data = json_decode($object);
            $data = $this->WorkInProcessModel->updateBOMSamplingApprovalDetailss($req_data, $id);
            echo json_encode($data);
        }

        // ********** BOM 1 REQUIREMENT DETAILS STARTS HERE *********** /
        
        public function getBOM1RequirementDetails() {
            $enqId = xssclean($this->input->post('enquiry_id'));
            $data = $this->WorkInProcessModel->getBOM1RequirementDetailss($enqId);
            echo json_encode($data);
        }
        
        public function updateBOM1RequirementDetails() {
            $object = xssclean($this->input->post('data'));
            $id = xssclean($this->input->post('enquiry_id'));
            $req_data = json_decode($object);
            $data = $this->WorkInProcessModel->updateBOM1RequirementDetailss($req_data, $id);
            echo json_encode($data);
        }

        // ********** BOM 1 CONSOLIDATE DETAILS STARTS HERE *********** /

        public function getBOM1ConsolidatedReq() {
            $enqId = xssclean($this->input->post('enquiry_id'));
            $data = $this->WorkInProcessModel->getBOM1ConsolidatedReqq($enqId);
            echo json_encode($data);
        }



        public function updateBom1ReqConsolidated() {
            $object = xssclean($this->input->post('data'));
            $id = xssclean($this->input->post('enquiry_id'));
            $req_data = json_decode($object);
            $data = $this->WorkInProcessModel->updateBom1ReqConsolidatedd($req_data, $id);
            echo json_encode($data);
        }

        // ********** BOM 1 SOURCE APPROVAL DETAILS STARTS HERE *********** /
        
        public function getBOM1Sourcing() {
            $enqId = xssclean($this->input->post('enquiry_id'));
            $data = $this->WorkInProcessModel->getBOM1Sourcingg($enqId);
            echo json_encode($data);
        }

        public function updateBom1Sourcing() {
            $object = xssclean($this->input->post('data'));
            $id = xssclean($this->input->post('enquiry_id'));
            $req_data = json_decode($object);
            $data = $this->WorkInProcessModel->updateBom1Sourcingg($req_data, $id);
            echo json_encode($data);
        }

        // ********** BOM 1 SAMPLE DESPATCH STARTS HERE *********** /
        
        public function get_bom1_sampling_despatch() {
            $enqId = xssclean($this->input->post('enquiry_id'));
            $data = $this->WorkInProcessModel->get_bom1_sampling_despatchh($enqId);
            echo json_encode($data);
        }

        public function update_bom1_sampling_despatch() {
            $object = xssclean($this->input->post('data'));
            $id = xssclean($this->input->post('enquiry_id'));
            $req_data = json_decode($object);
            $data = $this->WorkInProcessModel->update_bom1_sampling_despatchh($req_data, $id);
            echo json_encode($data);
        }

        // asasasas
        // asasasas
        // asasas

        // ********** BOM 2 SAMPLING APPROVAL DETAILS STARTS HERE *********** /

        public function getBOM2SamplingApprovalDetails() {
            $enqId = xssclean($this->input->post('enquiry_id'));
            $data = $this->WorkInProcessModel->getBOM2SamplingApprovalDetailss($enqId);
            echo json_encode($data);
        }
        
        public function updateBOM2SamplingApprovalDetails() {
            $object = xssclean($this->input->post('data'));
            $id = xssclean($this->input->post('enquiry_id'));
            $req_data = json_decode($object);
            $data = $this->WorkInProcessModel->updateBOM2SamplingApprovalDetailss($req_data, $id);
            echo json_encode($data);
        }

        // ********** BOM 2 REQUIREMENT DETAILS STARTS HERE *********** /
        
        public function getBOM2RequirementDetails() {
            $enqId = xssclean($this->input->post('enquiry_id'));
            $data = $this->WorkInProcessModel->getBOM2RequirementDetailss($enqId);
            echo json_encode($data);
        }
        
        public function updateBOM2RequirementDetails() {
            $object = xssclean($this->input->post('data'));
            $id = xssclean($this->input->post('enquiry_id'));
            $req_data = json_decode($object);
            $data = $this->WorkInProcessModel->updateBOM2RequirementDetailss($req_data, $id);
            echo json_encode($data);
        }

        // ********** BOM 2 CONSOLIDATE DETAILS STARTS HERE *********** /

        public function getBOM2ConsolidatedReq() {
            $enqId = xssclean($this->input->post('enquiry_id'));
            $data = $this->WorkInProcessModel->getBOM2ConsolidatedReqq($enqId);
            echo json_encode($data);
        }

        public function updateBom2ReqConsolidated() {
            $object = xssclean($this->input->post('data'));
            $id = xssclean($this->input->post('enquiry_id'));
            $req_data = json_decode($object);
            $data = $this->WorkInProcessModel->updateBom2ReqConsolidatedd($req_data, $id);
            echo json_encode($data);
        }

        // ********** BOM 2 SOURCE APPROVAL DETAILS STARTS HERE *********** /
        
        public function getBOM2Sourcing() {
            $enqId = xssclean($this->input->post('enquiry_id'));
            $data = $this->WorkInProcessModel->getBOM2Sourcingg($enqId);
            echo json_encode($data);
        }

        public function updateBom2Sourcing() {
            $object = xssclean($this->input->post('data'));
            $id = xssclean($this->input->post('enquiry_id'));
            $req_data = json_decode($object);
            $data = $this->WorkInProcessModel->updateBom2Sourcingg($req_data, $id);
            echo json_encode($data);
        }

        // ********** BOM 2 SAMPLE DESPATCH STARTS HERE *********** /
        
        public function get_bom2_sampling_despatch() {
            $enqId = xssclean($this->input->post('enquiry_id'));
            $data = $this->WorkInProcessModel->get_bom2_sampling_despatchh($enqId);
            echo json_encode($data);
        }

        public function update_bom2_sampling_despatch() {
            $object = xssclean($this->input->post('data'));
            $id = xssclean($this->input->post('enquiry_id'));
            $req_data = json_decode($object);
            $data = $this->WorkInProcessModel->update_bom2_sampling_despatchh($req_data, $id);
            echo json_encode($data);
        }

        // // ********** BOM 2 SAMPLING APPROVAL DETAILS STARTS HERE *********** /

        // public function getBOM2SamplingApprovalDetails() {
        //     $enqId = xssclean($this->input->post('enquiry_id'));
        //     $data = $this->WorkInProcessModel->getBOM2SamplingApprovalDetailss($enqId);
        //     echo json_encode($data);
        // }
        
        // public function updateBOM2SamplingApprovalDetails() {
        //     $object = xssclean($this->input->post('data'));
        //     $id = xssclean($this->input->post('enquiry_id'));
        //     $req_data = json_decode($object);
        //     $data = $this->WorkInProcessModel->updateBOM2SamplingApprovalDetailss($req_data, $id);
        //     echo json_encode($data);
        // }

        // // ********** BOM 2 REQUIREMENT DETAILS STARTS HERE *********** /
        
        // public function getBOM2RequirementDetails() {
        //     $enqId = xssclean($this->input->post('enquiry_id'));
        //     $data = $this->WorkInProcessModel->getBOM2RequirementDetailss($enqId);
        //     echo json_encode($data);
        // }
        
        // public function updateBOM2RequirementDetails() {
        //     $object = xssclean($this->input->post('data'));
        //     $id = xssclean($this->input->post('enquiry_id'));
        //     $req_data = json_decode($object);
        //     $data = $this->WorkInProcessModel->updateBOM2RequirementDetailss($req_data, $id);
        //     echo json_encode($data);
        // }

        // // ********** BOM 2 CONSOLIDATE DETAILS STARTS HERE *********** /

        // public function getBOM2ConsolidatedReq() {
        //     $enqId = xssclean($this->input->post('enquiry_id'));
        //     $data = $this->WorkInProcessModel->getBOM2ConsolidatedReqq($enqId);
        //     echo json_encode($data);
        // }

        // public function updateBom2ReqConsolidated() {
        //     $object = xssclean($this->input->post('data'));
        //     $id = xssclean($this->input->post('enquiry_id'));
        //     $req_data = json_decode($object);
        //     $data = $this->WorkInProcessModel->updateBom2ReqConsolidatedd($req_data, $id);
        //     echo json_encode($data);
        // }

        // // ********** BOM 2 SOURCE APPROVAL DETAILS STARTS HERE *********** /
        
        // public function getBOM2Sourcing() {
        //     $enqId = xssclean($this->input->post('enquiry_id'));
        //     $data = $this->WorkInProcessModel->getBOM2Sourcingg($enqId);
        //     echo json_encode($data);
        // }

        // public function updateBom2Sourcing() {
        //     $object = xssclean($this->input->post('data'));
        //     $id = xssclean($this->input->post('enquiry_id'));
        //     $req_data = json_decode($object);
        //     $data = $this->WorkInProcessModel->updateBom2Sourcingg($req_data, $id);
        //     echo json_encode($data);
        // }

        //*************** ORDER ENTRY REMARKS IMAGE DETAILS STARTS HERE *************** //
        
        public function getRemarksNImageDetails() {
            $data = $this->input->post();
            $result = $this->WorkInProcessModel->getRemarksNImageDetailss($data);
            $ArrUserLoggedInfo = fnGetUserLoggedInfo('1');
            $user_id=$this->userid = $ArrUserLoggedInfo['id'];
            $ArrObjsubscriber_id = $this->commonmodel->getsubscriberid($user_id);
            $subscriber_id=$ArrObjsubscriber_id->subscriber_id;
            $result['subscriber_id'] = 'Sub_Id_'.$subscriber_id;
            echo json_encode($result);
        }

        public function updateWipFormDetails() {
           // $testData = "Test data";

          
  
            $ArrExtensions = FILE_EXTENSIONS;
            $id = xssclean($this->input->post('enquiry_id'));
            $type = xssclean($this->input->post('type'));
            $remarks = xssclean($this->input->post('remarks'));

          
           
            $filepath = "";
            if($type=="orderEntry") {
                 $filepath = 'uploads/workinprocess/orderentry'. DIRECTORY_SEPARATOR . $this->subscriber_id . DIRECTORY_SEPARATOR;
                //$filepath = 'uploads/workinprocess/orderentry/';
            }
           
            if($type=="cad") {
                 $filepath = 'uploads/workinprocess/cad'. DIRECTORY_SEPARATOR . $this->subscriber_id . DIRECTORY_SEPARATOR;
            }
            
            if($type=="sample") {
               
                 $filepath = 'uploads/workinprocess/sample'. DIRECTORY_SEPARATOR . $this->subscriber_id . DIRECTORY_SEPARATOR;
            }
            
            if($type=="embellishment") {
                //$filepath = 'uploads/workinprocess/embellishment/';
                 $filepath = 'uploads/workinprocess/embellishment'. DIRECTORY_SEPARATOR . $this->subscriber_id . DIRECTORY_SEPARATOR;
                
            }
            
            if($type=="bom1") {
                
                 $filepath = 'uploads/workinprocess/bom1'. DIRECTORY_SEPARATOR . $this->subscriber_id . DIRECTORY_SEPARATOR;
            }
            
            if($type=="bom2") {
              
                 $filepath = 'uploads/workinprocess/bom2'. DIRECTORY_SEPARATOR . $this->subscriber_id . DIRECTORY_SEPARATOR;
            }
             if($type=="packing") {
               
                 $filepath = 'uploads/workinprocess/packing'. DIRECTORY_SEPARATOR . $this->subscriber_id . DIRECTORY_SEPARATOR;
            }
            
            if($type=="finalinspection") {
                
                 $filepath = 'uploads/workinprocess/finalinspection'. DIRECTORY_SEPARATOR . $this->subscriber_id . DIRECTORY_SEPARATOR;
            }
             if($type=="documentation") {
                
                 $filepath = 'uploads/workinprocess/finalinspection'. DIRECTORY_SEPARATOR . $this->subscriber_id . DIRECTORY_SEPARATOR;
            }

              if (file_exists($filepath)) {
            } else {
            mkdir($filepath, 0777, true);
             }
            
            if (isset($_FILES["myFile"])) {
                  
                $ret = array();
                // echo $_FILES["myFile"]["name"];
                $fName = $_FILES['myFile']['name'];
                $fName = pathinfo($fName, PATHINFO_FILENAME);

                $extension = pathinfo($_FILES["myFile"]["name"], PATHINFO_EXTENSION);
                if (in_array($extension, $ArrExtensions)) {
                    $rand = rand();
                    // $fileName = str_replace('&', '_', $_FILES["myFile"]["name"]);

                    // $fileName = trim($fName).$rand.'.'.$extension;
                    // file_put_contents("error_log", print_r($fileName, true));

                    $fileName = str_replace('&', '_', $_FILES["myFile"]["name"]);
                    $fileName = trim($fName) . $rand . '.' . $extension;
                     $fileName = preg_replace('/\s+/', '_', $fileName); // Replace spaces with underscores
                    $fileName = preg_replace('/[^A-Za-z0-9_\-\.]/', '', $fileName); // Remove unwanted characters

                      /**MAX file size 7 MB**/
                    if ($_FILES["myFile"]["size"] <= MAXUPLSIZE) {
                        if (move_uploaded_file($_FILES["myFile"]["tmp_name"], $filepath . $fileName))
                           
                            $ret[] = $this->WorkInProcessModel->updateWipFormDetailss($type, $id, $fileName, $remarks);
                    } else {
                        $ret[] = 'Err';
                    }
                } else {
                    $ret[] = 'Err';
                }
                echo json_encode($ret);
            }
            else {
                
                $fileName = '';
                $ret[] = $this->WorkInProcessModel->updateWipFormDetailss($type, $id, $fileName, $remarks);
                echo json_encode($ret);
            }
    
        }

        public function updateWipRemarksDetails()
        {
            $data = $this->input->post();
            $result = $this->WorkInProcessModel->updateWipRemarksDetailss($data);
            echo json_encode($result);
        }

        public function deleteImageDetails()
        {
            $data = $this->input->post();
            $result = $this->WorkInProcessModel->deleteImageDetailss($data);
            echo json_encode($result);
        }

        public function orderupdateWipDetails()
        {
       
            $data = $this->input->post();
            $result = $this->WorkInProcessModel->orderupdateWipDetailss($data);
            echo json_encode($result);
        }

        

        //*************** ORDER ENTRY REMARKS IMAGE DETAILS ENDS HERE *************** //

        //*************** ASSORTMENT TYPE STARTS HERE *************** //

        public function assortmentType() {
            $VarId = $this->uri->segment(3);
            if ($VarId <> '' && is_numeric(base64_decode(urldecode($VarId))))
            {
                $VarEnqId       = base64_decode(urldecode($VarId));
            }
            $getAssortmentType =  $this->WorkInProcessModel->getAssortmentType();
            $getAssortmentDetails =  $this->WorkInProcessModel->getAssortmentDetails($VarEnqId);
            $this->load->view('workinprocess/assortment_type', 
                array('VarEnqId'=>$VarEnqId, 'assortmentType' => $getAssortmentType, 
                      'assortmentDetails' => $getAssortmentDetails)
            );
        }
        
        public function updateAssortmentDetails() {
            $data = $this->input->post();
            $result = $this->WorkInProcessModel->updateAssortmentDetailss($data);
            echo json_encode($result);
        }
        
        public function deleteAssortEntry() {
            $ids = xssclean($this->input->post('data'));
            $data = $this->WorkInProcessModel->deleteAssortEntryy($ids);
            echo json_encode($data);
        }

        //*************** ASSORTMENT TYPE ENDS HERE *************** //
        
        //*************** PACKING STARTS HERE *************** //

        public function getPackingDetails() {
            $enqId = xssclean($this->input->post('enquiry_id'));
            $data = $this->WorkInProcessModel->getPackingDetailss($enqId);
            echo json_encode($data);
        }
          public function getPackingDetailsmail() {
            $enqId = xssclean($this->input->post('enquiry_id'));
            $data = $this->WorkInProcessModel->getPackingDetailsmails($enqId);
            echo json_encode($data);
        }
        
        public function updatePackingDetails() {
            $object = xssclean($this->input->post('data'));
            $id = xssclean($this->input->post('enquiry_id'));
            $type = xssclean($this->input->post('assortment_type'));
            $packing_id = xssclean($this->input->post('packing_id'));
            $pck_combo_color_id = xssclean($this->input->post('pck_combo_color_id'));
            $req_data = json_decode($object);
            $data = $this->WorkInProcessModel->updatePackingDetailss($req_data, $id,$type, $packing_id, $pck_combo_color_id);
            echo json_encode($data);
        }

        //*************** PACKING ENDS HERE *************** //

        // ********** MANAGEMENT CHECK LIST DETAILS STARTS HERE *********** /

         public function getManagementChecklistDetails() {
            $enqId = xssclean($this->input->post('enquiry_id'));
            $data = $this->WorkInProcessModel->getManagementChecklistDetailss($enqId);
            
            echo json_encode($data);
        }

//        public function sendEmail___($object)
// {
//     // Debug prints (optional)
//     echo "<pre>";
//     print_r("qqqqqqqqqqq");
//     print_r($object);
//     print_r("qqqqqqqqqqq");
//     echo "</pre>";

//     // Load the Email library
//     $this->load->library('email');

//     // Email configuration
//     $config = array(
//         'protocol'     => 'smtp',
//         'smtp_host'    => 'smtp.gmail.com',
//         'smtp_port'    => 465,
//         'smtp_user'    => 'cloudcloudstorage24@gmail.com',
//         'smtp_pass'    => 'uhyzbbotefcmztky', // App password
//         'smtp_crypto'  => 'ssl', // Use ssl for port 465
//         'mailtype'     => 'html',
//         'charset'      => 'utf-8',
//         'validate'     => TRUE,
//         'newline'      => "\r\n",
//         'crlf'         => "\r\n",
//     );

//     $this->email->initialize($config);

//     $this->email->from('cloudcloudstorage24@gmail.com', 'JigmeSoft');
//     $this->email->to('pavithrathiyagu24@gmail.com');
//     $this->email->subject('Test Mail');

//     $message = "
//         <h2 style='color:#2c3e50;'>JigmeSoft Notification</h2>
//         <p>This is a test email sent from your Work In Process module.</p>
//         <p><b>Status:</b> Mail sending successful.</p>
//     ";

//     $this->email->message($message);

//     // Send email and debug errors if any
//     if (!$this->email->send()) {
//         echo "<h3>Email sending failed!</h3>";
//         echo "<pre>";
//         echo $this->email->print_debugger(); // Show full error
//         echo "</pre>";
//     } else {
//         echo "Email sent successfully!";
//     }
// }


// public function sendEmaillll($object)
// {
//     echo "<pre>";
//     print_r("qqqqqqqqqqq");
//     print_r($object);
//     print_r("qqqqqqqqqqq");
//     echo "</pre>";

//     $this->load->library('email');

//     $config = array(
//         'protocol'     => 'smtp',
//         'smtp_host'    => 'smtp.gmail.com',
//         'smtp_port'    => 465,
//         'smtp_user'    => 'cloudcloudstorage24@gmail.com',
//         'smtp_pass'    => 'uhyzbbotefcmztky',
//         'smtp_crypto'  => 'ssl',
//         'mailtype'     => 'html',
//         'charset'      => 'utf-8',
//         'validate'     => TRUE,
//         'newline'      => "\r\n",
//         'crlf'         => "\r\n",
//     );

//     $this->email->initialize($config);

//     // IMPORTANT: use values from $object
//     $this->email->from('cloudcloudstorage24@gmail.com', 'JigmeSoft');
//     $this->email->to($object['to']);
//     $this->email->subject($object['subject']);
//     $this->email->message($object['body']);  // <-- textarea content

//     if (!$this->email->send()) {
//         echo "<h3>Email sending failed!</h3>";
//         echo "<pre>";
//         echo $this->email->print_debugger();
//         echo "</pre>";
//     } else {
//         echo "Email sent successfully!";
//     }
// }

public function sendEmail_single($object)
{
    // Prepare order ref
    $orderRef = isset($object['order_ref']) && $object['order_ref'] !== '' 
                ? $object['order_ref'] 
                : 'NETKATHIR';

    // Prepare PO refs
    if (isset($object['po_refs'])) {
        if (is_array($object['po_refs'])) {
            $poRefs = implode(' / ', $object['po_refs']);
        } else {
            $poRefs = $object['po_refs'];
        }
    } else {
        $poRefs = 'PO - 1 / PO - 2 / PO - 3';
    }

    // Subject & body
    $subject = isset($object['subject']) ? $object['subject'] : 'No Subject';

     //$subject = "Missing Details.";
    $plainBody = isset($object['body']) ? $object['body'] : '';

    // -------------------------------------------
    //  REMOVE DUPLICATE ORDER REF + PO REF LINES
    // -------------------------------------------
    $plainBody = preg_replace('/Order Ref\. No:.*\n?/i', '', $plainBody);
    $plainBody = preg_replace('/P\.O\. Ref\. No:.*\n?/i', '', $plainBody);

    // Convert text to safe HTML
    $subject_html   = htmlspecialchars($subject, ENT_QUOTES, 'UTF-8');
    $orderRef_html  = htmlspecialchars($orderRef, ENT_QUOTES, 'UTF-8');
    $poRefs_html    = htmlspecialchars($poRefs, ENT_QUOTES, 'UTF-8');
    $body_html      = nl2br(htmlspecialchars($plainBody, ENT_QUOTES, 'UTF-8'));

    // -------------------------------------------
    // HTML Email Template
    // -------------------------------------------
    $html = '
    <div style="font-family: Arial, Helvetica, sans-serif; font-size:14px; color:#333; line-height:1.45; padding:20px; background:#f9f9f9;">
        <div style="max-width:700px; margin:0 auto; border: 1px solid #999; background:#ffffff; padding:20px; border-radius:8px; box-shadow:0 1px 3px rgba(0,0,0,0.06);">

            <h1 style="margin:0 0 12px 0; font-size:22px; color:#1a1a1a; text-align:center;">' . $subject_html . '</h1>

            <p style="margin:6px 0; font-size:15px; text-align:center;">
                <strong>Order Ref. No:</strong> ' . $orderRef_html . '
            </p>

            <p style="margin:6px 0 18px 0; font-size:15px; text-align:center;">
                <strong>P.O. Ref. No:</strong> ' . $poRefs_html . '
            </p>

            <hr style="border:none; border-top:1px solid #eee; margin:18px 0;" />

            <div style="font-size:14px; color:#444;">
                ' . $body_html . '
            </div>

            <p style="margin-top:24px; font-size:12px; color:#999;">
                This is an automated message from JigmeSoft.
            </p>

        </div>
    </div>';

    // -------------------------------------------
    // EMAIL SEND CONFIG
    // -------------------------------------------
    $this->load->library('email');

    $config = array(
        'protocol'     => 'smtp',
        'smtp_host'    => 'smtp.gmail.com',
        'smtp_port'    => 465,
        'smtp_user'    => 'cloudcloudstorage24@gmail.com',
        'smtp_pass'    => 'uhyzbbotefcmztky', 
        'smtp_crypto'  => 'ssl',
        'mailtype'     => 'html',
        'charset'      => 'utf-8',
        'validate'     => TRUE,
        'newline'      => "\r\n",
        'crlf'         => "\r\n",
    );

    $this->email->initialize($config);

    // FROM & TO
    $this->email->from('cloudcloudstorage24@gmail.com', 'JigmeSoft');
    $this->email->to(isset($object['to']) ? $object['to'] : '');

    // SUBJECT + BODY
    $this->email->subject($subject_html);
    $this->email->message($html);

    // SEND
    if (!$this->email->send()) {
       
        return false;
    } else {
      
        return true;
    }
}

public function sendEmail($object)
{
    // Prepare order ref
    $orderRef = isset($object['order_ref']) && $object['order_ref'] !== '' 
                ? $object['order_ref'] 
                : 'NETKATHIR';

    // Prepare PO refs
    if (isset($object['po_refs'])) {
        if (is_array($object['po_refs'])) {
            $poRefs = implode(' / ', $object['po_refs']);
        } else {
            $poRefs = $object['po_refs'];
        }
    } else {
        $poRefs = 'PO - 1 / PO - 2 / PO - 3';
    }

    // Subject & body
    $subject = isset($object['subject']) ? $object['subject'] : 'No Subject';
    //$subject = "Missing Details.";
    $plainBody = isset($object['body']) ? $object['body'] : '';

    // Remove duplicate lines
    $plainBody = preg_replace('/Order Ref\. No:.*\n?/i', '', $plainBody);
    $plainBody = preg_replace('/P\.O\. Ref\. No:.*\n?/i', '', $plainBody);

    $plainBody = str_replace(
    "Kindly provide the following details:",
    "<strong>Kindly provide the following details:</strong>",
    $plainBody
);

$plainBody = str_replace(
    "Regards,",
    "<strong>Regards,</strong>",
    $plainBody
);

$plainBody = preg_replace(
    '/(Pavithra Thiyagu)/',
    '<strong>$1</strong>',
    $plainBody
);

$plainBody = preg_replace(
    '/Date:/',
    '<strong>Date:</strong>',
    $plainBody
);

// Convert to HTML
$body_html = nl2br($plainBody);


    // Convert text to safe HTML
    $subject_html   = htmlspecialchars($subject, ENT_QUOTES, 'UTF-8');
    $orderRef_html  = htmlspecialchars($orderRef, ENT_QUOTES, 'UTF-8');
    $poRefs_html    = htmlspecialchars($poRefs, ENT_QUOTES, 'UTF-8');
    //$body_html      = nl2br(htmlspecialchars($plainBody, ENT_QUOTES, 'UTF-8'));

    // HTML Email Template
    $html = '
    <div style="font-family: Arial; font-size:14px; color:#333; line-height:1.45; padding:20px; background:#f9f9f9;">
        <div style="max-width:700px; margin:0 auto; border:1px solid #999; background:#fff; padding:20px; border-radius:8px;">
            <h1 style="text-align:center; font-size:22px; margin-bottom:12px;">' . $subject_html . '</h1><br><br>
            <p style="text-align:left;"><strong>Order Ref. No:</strong> ' . $orderRef_html . '</p>
            <p style="text-align:left;"><strong>P.O. Ref. No:</strong> ' . $poRefs_html . '</p>
            <hr style="border-top:1px solid #eee;">
            <div>' . $body_html . '</div>
            <p style="margin-top:24px; font-size:12px; color:#999;">This is an automated message from JigmeSoft.</p>
        </div>
    </div>';

    // Email config
    $this->load->library('email');

    $config = [
        'protocol'     => 'smtp',
        'smtp_host'    => 'smtp.gmail.com',
        'smtp_port'    => 465,
        'smtp_user'    => 'cloudcloudstorage24@gmail.com',
        'smtp_pass'    => 'uhyzbbotefcmztky',
        'smtp_crypto'  => 'ssl',
        'mailtype'     => 'html',
        'charset'      => 'utf-8',
        'validate'     => TRUE,
        'newline'      => "\r\n",
        'crlf'         => "\r\n",
    ];

    $this->email->initialize($config);

    // -------------------------------------------
    // MULTIPLE EMAIL SUPPORT
    // -------------------------------------------
    $toRaw = isset($object['to']) ? $object['to'] : '';
    $toEmails = [];

    if (is_string($toRaw)) {
        foreach (explode(',', $toRaw) as $p) {
            $email = trim($p);
            if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $toEmails[] = $email;
            }
        }
    } elseif (is_array($toRaw)) {
        foreach ($toRaw as $p) {
            $email = trim($p);
            if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $toEmails[] = $email;
            }
        }
    }

    $this->email->from('cloudcloudstorage24@gmail.com', 'JigmeSoft');
    $this->email->to($toEmails);

    $this->email->subject($subject_html);
    $this->email->message($html);

    return $this->email->send();
}


  public function sendMailChecklist() {
    $mail_to      = xssclean($this->input->post('to'));
    $mail_subject = xssclean($this->input->post('subject'));
    $mail_body    = $this->input->post('body');
    $enquiry_id   = xssclean($this->input->post('enquiry_id'));

    $emailData = [
        'to'      => $mail_to,
        'subject' => $mail_subject,
        'body'    => $mail_body,
        'enquiry' => $enquiry_id
    ];

    // Call your email function
    $sendResult = $this->sendEmail($emailData);

    // 🔵 RETURN STATUS BACK TO AJAX
    if ($sendResult) {
        echo json_encode(['status' => true]);
    } else {
        echo json_encode(['status' => false]);
    }
        }

        public function updateManagementCheckList() {
            $object = xssclean($this->input->post('data'));
            $id = xssclean($this->input->post('enquiry_id'));
            $req_data = json_decode($object);
             //$this->sendEmail($req_data);  
            $data = $this->WorkInProcessModel->updateManagementCheckListt($req_data, $id);
             
            echo json_encode($data);
        }

        // ********** FINAL INSPECTION STANDARD DETAILS STARTS HERE *********** /

        public function getFinalInspectionStandardDetails() {
            $enqId = xssclean($this->input->post('enquiry_id'));
            $data = $this->WorkInProcessModel->getFinalInspectionStandardDetailss($enqId);
            echo json_encode($data);
        }

          public function getFinalInspectionStandardDetailsoffer() {
            $enqId = xssclean($this->input->post('enquiry_id'));
            $data = $this->WorkInProcessModel->getFinalInspectionStandardDetailsoffers($enqId);
            echo json_encode($data);
        }

         public function getFinalInspectionStandardDetailssreport() {
            $enqId = xssclean($this->input->post('enquiry_id'));
            $data = $this->WorkInProcessModel->getFinalInspectionStandardDetailssreports($enqId);
            echo json_encode($data);
        }

        public function updateFinalInspectionStandard() {
            $object = xssclean($this->input->post('data'));
            $id = xssclean($this->input->post('enquiry_id'));
            $req_data = json_decode($object);
            $data = $this->WorkInProcessModel->updateFinalInspectionStandardd($req_data, $id);
            echo json_encode($data);
        }

         public function updateshippingdetails() {
            $object = xssclean($this->input->post('data'));
            $id = xssclean($this->input->post('enquiry_id'));
            $reqid = xssclean($this->input->post('reqId'));																			
            $req_data = json_decode($object);

            //print_r($reqid);
            $data = $this->WorkInProcessModel->updateshippingdetailss($req_data, $id, $reqid);
            echo json_encode($data);
        }

          public function updateroaddetails() {
            $object = xssclean($this->input->post('data'));
            $id = xssclean($this->input->post('enquiry_id'));
            $req_data = json_decode($object);

            ///print_r($req_data);
            $data = $this->WorkInProcessModel->updateroaddetailss($req_data, $id);
            echo json_encode($data);
        }
         public function updatecertificationdetails() {
            $object = xssclean($this->input->post('data'));
            $id = xssclean($this->input->post('enquiry_id'));
            $req_data = json_decode($object);

            ///print_r($req_data);
            $data = $this->WorkInProcessModel->updatecertificationdetailss($req_data, $id);
            echo json_encode($data);
        }
          public function updategoodsdetails() {
            $object = xssclean($this->input->post('data'));
            $id = xssclean($this->input->post('enquiry_id'));
            $req_data = json_decode($object);

            ///print_r($req_data);
            $data = $this->WorkInProcessModel->updategoodsdetailss($req_data, $id);
            echo json_encode($data);
        }

         public function updatepaymentdetails() {
            $object = xssclean($this->input->post('data'));
            $id = xssclean($this->input->post('enquiry_id'));
            $req_data = json_decode($object);

            ///print_r($req_data);
            $data = $this->WorkInProcessModel->updatepaymentdetailss($req_data, $id);
            echo json_encode($data);
        }
         public function updateFinalInspectionStatusReport() {
            $object = xssclean($this->input->post('data'));
            $id = xssclean($this->input->post('enquiry_id'));
            $req_data = json_decode($object);
            $data = $this->WorkInProcessModel->updateFinalInspectionStatusReport($req_data, $id);
            echo json_encode($data);
        }

         public function updateFinalInspectionStandardd_offer() {
            $object = xssclean($this->input->post('data'));
            $id = xssclean($this->input->post('enquiry_id'));
            $req_data = json_decode($object);
            $data = $this->WorkInProcessModel->updateFinalInspectionStandardd_offer($req_data, $id);
            echo json_encode($data);
        }
         public function updateInvoicedetails() {
            //$object = xssclean($this->input->post('data'));
            $enquiry_id = xssclean($this->input->post('enquiry_id'));
            $request_ids = xssclean($this->input->post('request_ids'));
            $PO_Numbersid = xssclean($this->input->post('PO_Numbers'));
            $InvoiceNo = xssclean($this->input->post('InvoiceNo'));
            $InvoiceNoDate = xssclean($this->input->post('InvoiceNoDate'));
            $PackingListPageNo = xssclean($this->input->post('PackingListPageNo'));

            $bank_name = xssclean($this->input->post('bank_name'));
             $branch_city = xssclean($this->input->post('branch_city'));
            $account_no = xssclean($this->input->post('account_no'));
            $swift_code = xssclean($this->input->post('swift_code'));
            $ifsc_no = xssclean($this->input->post('ifsc_no'));

            $total_qty_1 = xssclean($this->input->post('total_qty_1'));
            $total_qty_2 = xssclean($this->input->post('total_qty_2'));
            $total_ctns_1 = xssclean($this->input->post('total_ctns_1'));
            $total_ctns_2 = xssclean($this->input->post('total_ctns_2'));
            $total_nt_wt_1 = xssclean($this->input->post('total_nt_wt_1'));
            $total_nt_wt_2 = xssclean($this->input->post('total_nt_wt_2'));
            $total_gr_wt_1 = xssclean($this->input->post('total_gr_wt_1'));
            $total_gr_wt_2 = xssclean($this->input->post('total_gr_wt_2'));
            $total_cbm_1 = xssclean($this->input->post('total_cbm_1'));
            $total_cbm_2 = xssclean($this->input->post('total_cbm_2'));

              $invoice_note = xssclean($this->input->post('invoice_note'));
              $invoice_declaration = xssclean($this->input->post('invoice_declaration'));
                $id_usd_type = xssclean($this->input->post('id_usd_type'));
              $usd1 = xssclean($this->input->post('usd1'));
              $usd2 = xssclean($this->input->post('usd2'));
              $usd3 = xssclean($this->input->post('usd3'));
              $igst1 = xssclean($this->input->post('igst1'));
              $igst2 = xssclean($this->input->post('igst2'));

               $roundof = xssclean($this->input->post('roundof'));
               $totalinvoice = xssclean($this->input->post('totalinvoice'));

                $edit_id = xssclean($this->input->post('edit_id'));
                $podate_id = xssclean($this->input->post('podate_id'));
                $consigneename = xssclean($this->input->post('consigneename'));
                $buyername = xssclean($this->input->post('buyername'));

               //print_r($id_usd_type);
               //die();


             

            
               
            //$req_data = json_decode($object);
            $data = $this->WorkInProcessModel->updateInvoicedetails($enquiry_id, $request_ids, $PO_Numbersid, $InvoiceNo, $InvoiceNoDate, $PackingListPageNo, $bank_name
            ,$branch_city, $account_no, $swift_code, $ifsc_no, $total_qty_1, $total_qty_2, $total_ctns_1, $total_ctns_2, $total_nt_wt_1, $total_nt_wt_2, $total_gr_wt_1, 
            $total_gr_wt_2, $total_cbm_1, $total_cbm_2, $invoice_note, $invoice_declaration, $usd1, $usd2, $usd3, $igst1, $igst2, $roundof, $totalinvoice, $edit_id, $podate_id, $consigneename, $buyername, $id_usd_type);
            echo json_encode($data);
        }
        public function updatedocumentinvoice() {
            $object = xssclean($this->input->post('data'));
            $enquiry_id = xssclean($this->input->post('enquiry_id'));
             $request_ids = xssclean($this->input->post('request_ids'));
              $PO_Numbersid = xssclean($this->input->post('PO_Numbers'));
               
            $req_data = json_decode($object);
            $data = $this->WorkInProcessModel->updatedocumentinvoice($req_data, $enquiry_id, $request_ids, $PO_Numbersid);
            echo json_encode($data);
        }
         public function getdocumentinvoice() {
            //$object = xssclean($this->input->post('data'));
            $enquiry_id = xssclean($this->input->post('enquiry_id'));
             $request_ids = xssclean($this->input->post('request_ids'));
              $PO_Numbersid = xssclean($this->input->post('PO_Numbers'));
    
            $data = $this->WorkInProcessModel->getdocumentinvoice($enquiry_id, $request_ids, $PO_Numbersid);
           
            echo json_encode($data);
        }

        // ********** DETAILS OF CONSIGNEE LOGISTICS STARTS HERE *********** /

        public function getDetailsOfConsigneeLogistics() {
            $enqId = xssclean($this->input->post('enquiry_id'));
            $data = $this->WorkInProcessModel->getDetailsOfConsigneeLogisticss($enqId);
            echo json_encode($data);
        }
        
        public function getDetailsOfConsigneeLogistics_doc_request() {
            $enqId = xssclean($this->input->post('enquiry_id'));
            $data = $this->WorkInProcessModel->getDetailsOfConsigneeLogistics_doc_requests($enqId);
            echo json_encode($data);
        }

         public function getshippingDetailsOfDocument() {
            $enqId = xssclean($this->input->post('enquiry_id'));
            $reqId = xssclean($this->input->post('reqId'));
            //print_r($reqId);
            $data = $this->WorkInProcessModel->getshippingDetailsOfDocument($enqId, $reqId);
            echo json_encode($data);
        }

          public function updatedocument_attachment() {
              $object = xssclean($this->input->post('data'));
            $id = xssclean($this->input->post('enquiry_id'));
            $req_data = json_decode($object);
            $data = $this->WorkInProcessModel->updatedocument_attachment($req_data, $id);
            echo json_encode($data);
        }

         public function getroadDetailsOfDocument() {
            $enqId = xssclean($this->input->post('enquiry_id'));
            $data = $this->WorkInProcessModel->getroadDetailsOfDocument($enqId);
            echo json_encode($data);
        }

          public function getattachmentDetailsOfDocument() {
            $enqId = xssclean($this->input->post('enquiry_id'));
            $data = $this->WorkInProcessModel->getattachmentDetailsOfDocument($enqId);
            echo json_encode($data);
        }
         public function getcertificationDetailsOfDocument() {
            $enqId = xssclean($this->input->post('enquiry_id'));
            $data = $this->WorkInProcessModel->getcertificationDetailsOfDocuments($enqId);
            echo json_encode($data);
        }
         public function getgoodsDetailsOfDocument() {
            $enqId = xssclean($this->input->post('enquiry_id'));
            $data = $this->WorkInProcessModel->getgoodsDetailsOfDocuments($enqId);
            echo json_encode($data);
        }
         public function getpaymentDetailsOfDocument() {
            $enqId = xssclean($this->input->post('enquiry_id'));
            $data = $this->WorkInProcessModel->getpaymentDetailsOfDocuments($enqId);
            echo json_encode($data);
        }

        public function updateDetailsOfConsigneeLogistics() {
            $object = xssclean($this->input->post('data'));
            $id = xssclean($this->input->post('enquiry_id'));
            $req_data = json_decode($object);
            $data = $this->WorkInProcessModel->updateDetailsOfConsigneeLogisticss($req_data, $id);
            echo json_encode($data);
        }

        // ********** LAB TESTING ACCEPTANCE INTERNAL STARTS HERE *********** /

        public function getLabTestingAcceptanceInternalDetails() {
            $enqId = xssclean($this->input->post('enquiry_id'));
            $data = $this->WorkInProcessModel->getLabTestingAcceptanceInternalDetailss($enqId);
            echo json_encode($data);
        }

        public function updateLabTestingAcceptanceInternalDetails() {
            $object = xssclean($this->input->post('data'));
            $id = xssclean($this->input->post('enquiry_id'));
            $req_data = json_decode($object);
            $data = $this->WorkInProcessModel->updateLabTestingAcceptanceInternalDetailss($req_data, $id);
            echo json_encode($data);
        }

        // ********** LAB TESTING ACCEPTANCE EXTERNAL STARTS HERE *********** /

        public function getLabTestingAcceptanceExternalDetails() {
            $enqId = xssclean($this->input->post('enquiry_id'));
            $data = $this->WorkInProcessModel->getLabTestingAcceptanceExternalDetailss($enqId);
            echo json_encode($data);
        }

        public function updateLabTestingAcceptanceExternalDetails() {
            $object = xssclean($this->input->post('data'));
            $id = xssclean($this->input->post('enquiry_id'));
            $req_data = json_decode($object);
            $data = $this->WorkInProcessModel->updateLabTestingAcceptanceExternalDetailss($req_data, $id);
            echo json_encode($data);
        }

        // ********** EXTERNAL LAB TESTING AUTHORITY STARTS HERE *********** /

        public function getExternalLabTestingAuthorityDetails() {
            $enqId = xssclean($this->input->post('enquiry_id'));
            $data = $this->WorkInProcessModel->getExternalLabTestingAuthorityDetailss($enqId);
            echo json_encode($data);
        }

        public function updateExternalLabTestingAuthorityDetails() {
            $object = xssclean($this->input->post('data'));
            $id = xssclean($this->input->post('enquiry_id'));
            $req_data = json_decode($object);
            $data = $this->WorkInProcessModel->updateExternalLabTestingAuthorityDetailss($req_data, $id);
            echo json_encode($data);
        }


        // ********** COLOR WISE GARMENT PART DETAILS STARTS HERE *********** /

        public function getColourWiseGarmentPartsDetails() {
            $enqId = xssclean($this->input->post('enquiry_id'));
            $data = $this->WorkInProcessModel->getColourWiseGarmentPartsDetailss($enqId);
            echo json_encode($data);
        }

        public function updateColourWiseGarmentPartsDetails() {
            $object = xssclean($this->input->post('data'));
            $id = xssclean($this->input->post('enquiry_id'));
            $req_data = json_decode($object);
            $data = $this->WorkInProcessModel->updateColourWiseGarmentPartsDetailss($req_data, $id);
            echo json_encode($data);
        }

        // ********** GERMENT PARTS WISE QTY DETAILS STARTS HERE *********** /

        public function getGarmentPartsWiseQtyDetails() {
            $enqId = xssclean($this->input->post('enquiry_id'));
            $data = $this->WorkInProcessModel->getGarmentPartsWiseQtyDetailss($enqId);
            echo json_encode($data);
        }

        // fabric

        // ********** COLOR WISE GARMENT PART DETAILS STARTS HERE *********** /

        public function fabric_program() {
            $VarId = $this->uri->segment(3);
            if ($VarId <> '' && is_numeric(base64_decode(urldecode($VarId))))
            {
                $VarEnqId       = base64_decode(urldecode($VarId));
            }
               $subid=$this->subb_id;
           
              $subcompany_data = $this->WorkInProcessModel->getsubscribercompanydetail($subid);
             $ArrCommonHeaderData = $this->commonheaderdata($VarEnqId);
            $this->load->view('workinprocess/fabric', array('VarEnqId'=>$VarEnqId, 'ArrCommonHeaderData' => $ArrCommonHeaderData,'subcompany_data' => $subcompany_data,));
        }
        
        public function getColourWiseGarmentPartsDetail2s() {
            $enqId = xssclean($this->input->post('enquiry_id'));
            $data = $this->WorkInProcessModel->getColourWiseGarmentPartsDetail2ss($enqId);
            echo json_encode($data);
        }

        public function updateColourWiseGarmentPartsDetail2s() {
            $object = xssclean($this->input->post('data'));
            $id = xssclean($this->input->post('enquiry_id'));
            $req_data = json_decode($object);
            $data = $this->WorkInProcessModel->updateColourWiseGarmentPartsDetail2ss($req_data, $id);
            echo json_encode($data);
        }

        public function getdetailsOfAssortmentType1_2() {
            $object = xssclean($this->input->post('data'));
            $id = xssclean($this->input->post('enquiry_id'));
           
            $assortment_type = xssclean($this->input->post('assortortment_type'));
            $po_ref_no = xssclean($this->input->post('po_ref_no'));
            $req_data = json_decode($object);
             
            $data = $this->WorkInProcessModel->getdetailsOfAssortmentType1_2($req_data, $id, $assortment_type, $po_ref_no);
            echo json_encode($data);
        }
        public function getdetailsOfAssortmentparticulars() {
            $object = xssclean($this->input->post('data'));
            $id = xssclean($this->input->post('enquiry_id'));
           
            $assortment_type = xssclean($this->input->post('assortortment_type'));
            $po_ref_no = xssclean($this->input->post('po_ref_no'));
            $req_data = json_decode($object);
             
            $data = $this->WorkInProcessModel->getdetailsOfAssortmentparticulars($req_data, $id, $assortment_type, $po_ref_no);
            echo json_encode($data);
        }
       
         public function getdetailsOfAssortmentType3_4() {
            $object = xssclean($this->input->post('data'));
            $id = xssclean($this->input->post('enquiry_id'));
           
            $assortment_type = xssclean($this->input->post('assortortment_type'));
            $po_ref_no = xssclean($this->input->post('po_ref_no'));
            $req_data = json_decode($object);
             
            $data = $this->WorkInProcessModel->getdetailsOfAssortmentType3_4($req_data, $id, $assortment_type, $po_ref_no);
            echo json_encode($data);
        }
        public function getdetailsOfAssortmentType5_6() {
            $object = xssclean($this->input->post('data'));
            $id = xssclean($this->input->post('enquiry_id'));
           
            $assortment_type = xssclean($this->input->post('assortortment_type'));
            $po_ref_no = xssclean($this->input->post('po_ref_no'));
            $req_data = json_decode($object);
             
            $data = $this->WorkInProcessModel->getdetailsOfAssortmentType5_6($req_data, $id, $assortment_type, $po_ref_no);
            echo json_encode($data);
        }

        public function getdetailsOfAssortmentType7_8() {
            $object = xssclean($this->input->post('data'));
            $id = xssclean($this->input->post('enquiry_id'));
           
            $assortment_type = xssclean($this->input->post('assortortment_type'));
            $po_ref_no = xssclean($this->input->post('po_ref_no'));
            $req_data = json_decode($object);
             
            $data = $this->WorkInProcessModel->getdetailsOfAssortmentType7_8($req_data, $id, $assortment_type, $po_ref_no);
            echo json_encode($data);
        }
        public function getdetailsOfAssortmentType7_8_1() {
            $object = xssclean($this->input->post('data'));
            $id = xssclean($this->input->post('enquiry_id'));
           
            $assortment_type = xssclean($this->input->post('assortortment_type'));
            $po_ref_no = xssclean($this->input->post('po_ref_no'));
            $req_data = json_decode($object);
             
            $data = $this->WorkInProcessModel->getdetailsOfAssortmentType7_8_1($req_data, $id, $assortment_type, $po_ref_no);
            echo json_encode($data);
        }

         public function updateparticularAssortmentDetails() {
            $object = xssclean($this->input->post('data'));
            $id = xssclean($this->input->post('enquiry_id'));
           $assortment_type = xssclean($this->input->post('assortortment_type'));
            $po_ref_no = xssclean($this->input->post('po_ref_no'));
            $packingType = xssclean($this->input->post('packingType'));
            $MarkingsonCarton = xssclean($this->input->post('MarkingsonCarton'));
            $Declaration = xssclean($this->input->post('Declaration'));
            $request_id = xssclean($this->input->post('request_id'));
            $PackingListPageNo = xssclean($this->input->post('PackingListPageNo'));

            //print_r("dfsdfsd".$PackingListPageNo);
            //die;


          
            $req_data = json_decode($object);
             //print_r($req_data);
            $data = $this->WorkInProcessModel->updateparticularAssortmentDetails($req_data, $id, $assortment_type, $po_ref_no ,$packingType,$MarkingsonCarton,$Declaration,$request_id,$PackingListPageNo);
            echo json_encode($data);
        }

         public function updateAssortmentSCSSDetails() {
            $object = xssclean($this->input->post('data'));
            $id = xssclean($this->input->post('enquiry_id'));
           
            $assortment_type = xssclean($this->input->post('assortortment_type'));
            $po_ref_no = xssclean($this->input->post('po_ref_no'));
            $all_size = xssclean($this->input->post('all_size'));
            $req_data = json_decode($object);
             //print_r($req_data);
            $data = $this->WorkInProcessModel->updateAssortmentSCSSDetails($req_data, $id, $assortment_type, $po_ref_no, $all_size);
            echo json_encode($data);
        }
        
         public function updateAssortmentacasDetails() {
            $object = xssclean($this->input->post('data'));
            $id = xssclean($this->input->post('enquiry_id'));
           
            $assortment_type = xssclean($this->input->post('assortortment_type'));
            $po_ref_no = xssclean($this->input->post('po_ref_no'));
            $all_size = xssclean($this->input->post('all_size'));
            $req_data = json_decode($object);
             //print_r($req_data);
            $data = $this->WorkInProcessModel->updateAssortmentacasDetails($req_data, $id, $assortment_type, $po_ref_no, $all_size);
            echo json_encode($data);
        }
         public function updateAssortmentacas1Details() {
            $object = xssclean($this->input->post('data'));
            $id = xssclean($this->input->post('enquiry_id'));
           
            $assortment_type = xssclean($this->input->post('assortortment_type'));
            $po_ref_no = xssclean($this->input->post('po_ref_no'));
            $all_size = xssclean($this->input->post('all_size'));
            $req_data = json_decode($object);
             //print_r($req_data);
            $data = $this->WorkInProcessModel->updateAssortmentacas1Details($req_data, $id, $assortment_type, $po_ref_no, $all_size);
            echo json_encode($data);
        }

        public function get_fab_size_garment_part_wise() {
            $enqId = xssclean($this->input->post('enquiry_id'));
            $data = $this->WorkInProcessModel->get_fab_size_garment_part_wisee($enqId);
            echo json_encode($data);
        }

        // ********** SIZE WISE GARMENT PARTS DETAILS STARTS HERE *********** /

        public function getSizeWiseGarmentPartsDetails() {
            $enqId = xssclean($this->input->post('enquiry_id'));
            $data = $this->WorkInProcessModel->getSizeWiseGarmentPartsDetailss($enqId);
            echo json_encode($data);
        }

        public function updateSizeWiseGarmentPartsDetails() {
            $object = xssclean($this->input->post('data'));
            $id = xssclean($this->input->post('enquiry_id'));
            $req_data = json_decode($object);
            $data = $this->WorkInProcessModel->updateSizeWiseGarmentPartsDetailss($req_data, $id);
            echo json_encode($data);
        }

        // ********** FABRIC CONSUMPTION CALCULATION DETAILS STARTS HERE *********** /

        public function getFabricConsumptionCalcDetails() {
            $enqId = xssclean($this->input->post('enquiry_id'));
            $data = $this->WorkInProcessModel->getFabricConsumptionCalcDetailss($enqId);
            echo json_encode($data);
        }

        public function updateFabricConsumptionCalcDetails() {
            $object = xssclean($this->input->post('data'));
            $id = xssclean($this->input->post('enquiry_id'));
            $req_data = json_decode($object);
            $data = $this->WorkInProcessModel->updateFabricConsumptionCalcDetailss($req_data, $id);
            echo json_encode($data);
        }

        // ********** FABRIC PROCESS LOSS DETAILS STARTS HERE *********** /

        public function getFabricProcessLossDetails() {
            $enqId = xssclean($this->input->post('enquiry_id'));
            $data = $this->WorkInProcessModel->getFabricProcessLossDetailss($enqId);
            echo json_encode($data);
        }

        // ********** FABRIC PROCESS LOSS DETAILS STARTS HERE *********** /

        public function getFabricSizeSpecCodeDetails() {
            $enqId = xssclean($this->input->post('enquiry_id'));
            $data = $this->WorkInProcessModel->getFabricSizeSpecCodeDetailss($enqId);
            echo json_encode($data);
        }

        // ********** SIZE WISE REQUIRED FINISHING DIA / DIMENSION STARTS HERE (table 7)*********** /

        public function get_sizewise_dia_dimension() {
            $enqId = xssclean($this->input->post('enquiry_id'));
            $data = $this->WorkInProcessModel->get_sizewise_dia_dimensionn($enqId);
            echo json_encode($data);
        }

        public function update_sizewise_dia_dimension() {
            $object = xssclean($this->input->post('data'));
            $id = xssclean($this->input->post('enquiry_id'));
            $req_data = json_decode($object);
            $data = $this->WorkInProcessModel->update_sizewise_dia_dimensionn($req_data, $id);
            echo json_encode($data);
        }

        // ********** SIZE WISE REQUIRED FINISHING DIA / DIMENSION ENDS HERE *********** /

        // ********** ITEMIZED FABRIC REQUIREMENT DETAILS STARTS HERE *********** /

        public function getItemizedFabricRequirementDetails() {
            $enqId = xssclean($this->input->post('enquiry_id'));
            $data = $this->WorkInProcessModel->getItemizedFabricRequirementDetailss($enqId);
            echo json_encode($data);
        }

        public function updateItemizedFabricRequirementDetails() {
            $object = xssclean($this->input->post('data'));
            $id = xssclean($this->input->post('enquiry_id'));
            $req_data = json_decode($object);
            $data = $this->WorkInProcessModel->updateItemizedFabricRequirementDetailss($req_data, $id);
            echo json_encode($data);
        }

        // ********** YARN DYEING COLOUR WISE QTY DETAILS STARTS HERE *********** /

        public function getYarnDyeingColourWiseQtyDetails() {
            $enqId = xssclean($this->input->post('enquiry_id'));
            $data = $this->WorkInProcessModel->getYarnDyeingColourWiseQtyDetailss($enqId);
            echo json_encode($data);
        }

        // ********** YARN SINGLE DOUBLE DYE BATH DETAILS STARTS HERE *********** /

        public function getSingleDoubleDyeBathDetails() {
            $enqId = xssclean($this->input->post('enquiry_id'));
            $data = $this->WorkInProcessModel->getSingleDoubleDyeBathDetailss($enqId);
            echo json_encode($data);
        }

        // ********** YARN PROGRAMME DETAILS STARTS HERE *********** /

        public function getYarnProgrammeDetails() {
            $enqId = xssclean($this->input->post('enquiry_id'));
            $data = $this->WorkInProcessModel->getYarnProgrammeDetailss($enqId);
            echo json_encode($data);
        }

        public function updateYarnProgrammeDetails() {
            $object = xssclean($this->input->post('data'));
            $id = xssclean($this->input->post('enquiry_id'));
            $req_data = json_decode($object);
            $data = $this->WorkInProcessModel->updateYarnProgrammeDetailss($req_data, $id);
            echo json_encode($data);
        }

        // ********** YARN REQUIREMENT DETAILS STARTS HERE *********** /

        public function getYarnRequirementDetails() {
            $enqId = xssclean($this->input->post('enquiry_id'));
            $data = $this->WorkInProcessModel->getYarnRequirementDetailss($enqId);
            echo json_encode($data);
        }

        public function updateYarnRequirementDetails() {
            $object = xssclean($this->input->post('data'));
            $id = xssclean($this->input->post('enquiry_id'));
            $req_data = json_decode($object);
            $data = $this->WorkInProcessModel->updateYarnRequirementDetailss($req_data, $id);
            echo json_encode($data);
        }

        // ********** KNITTING PROGRAMME DETAILS STARTS HERE *********** /

        public function getKnittingProgrammeDetails() {
            $enqId = xssclean($this->input->post('enquiry_id'));
            $data = $this->WorkInProcessModel->getKnittingProgrammeDetailss($enqId);
            echo json_encode($data);
        }

        public function updateKnittingProgrammeDetails() {
            $object = xssclean($this->input->post('data'));
            $id = xssclean($this->input->post('enquiry_id'));
            $req_data = json_decode($object);
            $data = $this->WorkInProcessModel->updateKnittingProgrammeDetailss($req_data, $id);
            echo json_encode($data);
        }

        // ********** KNITTING PROGRAMME ITEMIZED YARN REQUIREMENT DETAILS STARTS HERE *********** /

        public function getKnittingProgrammeItemizedYarnRequirementDetails() {
            $enqId = xssclean($this->input->post('enquiry_id'));
            $data = $this->WorkInProcessModel->getKnittingProgrammeItemizedYarnRequirementDetailss($enqId);
            echo json_encode($data);
        }

        // ********** KNITTING PROGRAMME ITEMIZED YARN REQUIREMENT DETAILS ENDS HERE *********** /

        
        // ************************ DYEING STARTS HERE ************************* /

        // ******** FABRIC DYEING PROGRAMME - COLOUR & DIA WISE QTY. DETAILS (FD, SDB & DDB) STARTS HERE ********* /

        public function getFabricDyeingProgramme_qty() {
            $enqId = xssclean($this->input->post('enquiry_id'));
            $data = $this->WorkInProcessModel->getFabricDyeingProgramme_qtyy($enqId);
            echo json_encode($data);
        }

        // ******** FABRIC DYEING PROGRAMME - COLOUR & DIA WISE QTY. DETAILS (FD, SDB & DDB) ends HERE ********* /

        // ******** FABRIC DYEING PROGRAMME - COLOUR REFERENCE & FINISHING DETAILS (FD, SDB & DDB) STARTS HERE ********* /

        public function getFabricDyeingProgramme_finish() {
            $enqId = xssclean($this->input->post('enquiry_id'));
            $data = $this->WorkInProcessModel->getFabricDyeingProgramme_finishh($enqId);
            echo json_encode($data);
        }

        public function updateFabricDyeingProgrammeDetails() {
            $object = xssclean($this->input->post('data'));
            $id = xssclean($this->input->post('enquiry_id'));
            $req_data = json_decode($object);
            $data = $this->WorkInProcessModel->updateFabricDyeingProgrammeDetailss($req_data, $id);
            echo json_encode($data);
        }

        // ******** FABRIC DYEING PROGRAMME - COLOUR REFERENCE & FINISHING DETAILS (FD, SDB & DDB) ends HERE ********* /

        // ******** YARN DYEING PROGRAMME - COLOUR WISE QTY. DETAILS CONSOLIDATED (YDS & YDJ) STARTS HERE ********* /

        public function getYarnDyeingProgramme_qty() {
            $enqId = xssclean($this->input->post('enquiry_id'));
            $data = $this->WorkInProcessModel->getYarnDyeingProgramme_qtyy($enqId);
            echo json_encode($data);
        }

        // ******** YARN DYEING PROGRAMME - COLOUR WISE QTY. DETAILS CONSOLIDATED (YDS & YDJ) ends HERE ********* /

        // ******** YARN DYEING PROGRAMME - COLOUR REFERENCE & FINISHING DETAILS (YDS & YDJ) STARTS HERE ********* /

        public function getYarnDyeingProgramme_finish() {
            $enqId = xssclean($this->input->post('enquiry_id'));
            $data = $this->WorkInProcessModel->getYarnDyeingProgramme_finishh($enqId);
            echo json_encode($data);
        }

        public function updateYarnDyeingProgrammeDetails() {
            $object = xssclean($this->input->post('data'));
            $id = xssclean($this->input->post('enquiry_id'));
            $req_data = json_decode($object);
            $data = $this->WorkInProcessModel->updateYarnDyeingProgrammeDetailss($req_data, $id);
            echo json_encode($data);
        }

        // ******** YARN DYEING PROGRAMME - COLOUR REFERENCE & FINISHING DETAILS (YDS & YDJ) ENDS HERE ********* /

        // ************************ DYEING ENDS HERE ************************* /

        // ************************ COMPACTING ENDS HERE ************************* /

        // ******** FABRIC WASHING COMPACTING & HEAT SETTING DETAILS STARTS HERE ********* /

        public function getFabricWashingCompatingDetails() {
            $enqId = xssclean($this->input->post('enquiry_id'));
            $data = $this->WorkInProcessModel->getFabricWashingCompatingDetailss($enqId);
            echo json_encode($data);
        }

        public function updateFabricWashingCompatingDetails() {
            $object = xssclean($this->input->post('data'));
            $id = xssclean($this->input->post('enquiry_id'));
            $req_data = json_decode($object);
            $data = $this->WorkInProcessModel->updateFabricWashingCompatingDetailss($req_data, $id);
            echo json_encode($data);
        }

        // ******** FABRIC WASHING COMPACTING & HEAT SETTING DETAILS ENDS HERE ********* /

        // ************************ COMPACTING STARTS HERE ************************* /
        
        public function get_component_wise_packing() {
            $enqId = xssclean($this->input->post('enquiry_id'));
            $data = $this->WorkInProcessModel->get_component_wise_packingg($enqId);
            echo json_encode($data);
        }
        
        public function update_component_wise_packing() {
            $object = xssclean($this->input->post('data'));
            $id = xssclean($this->input->post('enquiry_id'));
            $req_data = json_decode($object);
            $data = $this->WorkInProcessModel->update_component_wise_packingg($req_data, $id);
            echo json_encode($data);
        }
        
        // ************************ COMPACTING ENDS HERE ************************* /
        
        // ************************ COMMON TABLE STARTS HERE ************************* /

        public function getCADCommonTableDetails() {
            $enqId = xssclean($this->input->post('enquiry_id'));
            $data = $this->WorkInProcessModel->getCADCommonTableDetailss($enqId);
            
             echo json_encode($data);
           
        }

        public function getSampleCommonTableDetails() {
            $enqId = xssclean($this->input->post('enquiry_id'));
            $data = $this->WorkInProcessModel->getSampleCommonTableDetailss($enqId);
            echo json_encode($data);
        }

        public function getBomCommonTableDetails() {
            $enqId = xssclean($this->input->post('enquiry_id'));
            $data = $this->WorkInProcessModel->getBomCommonTableDetailss($enqId);
            echo json_encode($data);
        }

        public function getBom2CommonTableDetails() {
            $enqId = xssclean($this->input->post('enquiry_id'));
            $data = $this->WorkInProcessModel->getBom2CommonTableDetailss($enqId);
            echo json_encode($data);
        }

        public function UpdateOrderProcess() {
            $enqId = xssclean($this->input->post('enquiry_id'));
            $total_order_qty = xssclean($this->input->post('total_order_qty'));
            $uom = xssclean($this->input->post('uom'));
            $season = xssclean($this->input->post('season'));
            $class = xssclean($this->input->post('class'));
            $divi_dept = xssclean($this->input->post('divi_dept'));
            $sub_class = xssclean($this->input->post('sub_class'));
            $data = $this->WorkInProcessModel->UpdateOrderProcesss($enqId, $total_order_qty, $uom, $season, $class, $divi_dept, $sub_class);
            echo json_encode($data);
        }
        
        public function updateSampleDespatchApproval() {
            $object = xssclean($this->input->post('data'));
            $id = xssclean($this->input->post('enquiry_id'));
            $req_data = json_decode($object);
            $data = $this->WorkInProcessModel->updateSampleDespatchApprovall($req_data, $id);
            echo json_encode($data);
        }

        // ************************ COMMON TABLE ENDS HERE ************************* /
        
    }

?>