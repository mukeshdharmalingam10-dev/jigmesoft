<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
class Mdocumentuser extends CI_Controller {
    public function __construct() {
        parent::__construct();
        fnIfCheckUserLoggedIn();
        $this->load->helper('xssclean');
        $this->load->model('commonmodel');
        $this->load->model('commonusermodel');
        $this->load->model('cadmodel');
        $this->load->model(CNFCOMPANY . 'mcadrequestmodel');
         $this->load->model(CNFCOMPANY . 'mdocumentrequestmodel');
        $this->load->model(CNFCOMPANY . 'orderentrymodel');
        //$this->load->library('form_validation');
        $ArrUserLoggedInfo = fnGetUserLoggedInfo('1');
        $this->companyid = $ArrUserLoggedInfo['companyid'];
        $this->usertype = $ArrUserLoggedInfo['usertype'];
        $this->userid = $ArrUserLoggedInfo['id'];
        $this->mysqldatetime = date('Y-m-d H:i:s');
        $this->limit = LIMITPERPAGE;
        $this->ArrDbCols = array('contactname', 'desgn', 'username', 'mobile', 'status', 'updatedby', 'dateupdated');
        $this->load->helper('pdf');
    }


    public function documentreceivedlist() {
          $data['brands'] = $this->getBrandList();
          //print_r($data['brands']);
       $this->load->view('document/documentreceivedlist', $data);
   }

   public function qadocumentreceivedlist() {
          $data['brands'] = $this->getBrandList();
          //print_r($data['brands']);
       $this->load->view('document/qadocumentreceivedlist', $data);
   }

   public function getBrandList() 
    {
        header('Access-Control-Allow-Origin: *');
        $output = $this->mdocumentrequestmodel->getBrandListt();
        return $output;
    }

    public function documentqueuelist() {
      $data['brands'] = $this->getBrandList();
       $this->load->view('document/documentqueuelist', $data);
   }

    public function getdocQueuelist() {
       $data = $this->mdocumentrequestmodel->getdocQueuelistt();
       echo json_encode($data);
   }

   public function documentinvoicelist() {
      $data['brands'] = $this->getBrandList();
       $this->load->view('document/documentinvoicelist', $data);
   }
    public function getdocinvoicelist() {
       $data = $this->mdocumentrequestmodel->getdocinvoicelistt();
       echo json_encode($data);
   }

}