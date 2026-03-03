<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
class Mdocumentrequestmodel extends CI_Model {

    /*function getOrderEntryDataFromFifthTbl($VarReferenceId = '', $VarCompanyId = '') {
        $VarSql             = "SELECT jsondatagrid FROM " . ORDERENTRY_FIFTHTBL . " WHERE referenceid = '$VarReferenceId' AND companyid = '$VarCompanyId' ";
        $ArrFromFifthTblRes = $this->db->query($VarSql)->row();
        $ArrFromFifthTbl    = json_decode($ArrFromFifthTblRes->jsondatagrid, true);
        if (empty($ArrFromFifthTbl)) {
            $ArrFifthTbl = [];
        } else {
            foreach ($ArrFromFifthTbl as $item) {
                $ArrFifthTbl[] = array($item[0], $item[1], $item[2], $item[4]);
            }
        }
        return $ArrFifthTbl;
    }*/

     public function __construct()
    {
        parent::__construct();
        fnIfCheckUserLoggedIn();
        $ArrUserLoggedInfo   = fnGetUserLoggedInfo('1');
        $this->companyid     = $ArrUserLoggedInfo['companyid'];
        $this->subscriberid     = $ArrUserLoggedInfo['subscriber_id'];
        $this->mysqldate     = date('Y-m-d');
        $this->mysqldatetime = date('Y-m-d H:i:s');
        $this->userid        = $ArrUserLoggedInfo['id'];

       
    }

     public function getBrandListt()
    {
        $userInfo = fnGetUserLoggedInfo(1);
        $this->db->from(KN_MASTER_BRANDS);
        $this->db->where('companyid', $userInfo['companyid']);
	    $query = $this->db->get();
	    $result = $query->result();
	    return $result;
    }

    public function getdocQueuelistt_OLD() {

        $sql = "SELECT a.*, c.brandname, b.isriorcode, f.contactname as auth_name
                FROM tbl_request as a 
                INNER JOIN kn_order_enquiry as b on a.enquiry_id=b.id 
                INNER JOIN ".KN_MASTER_BRANDS." as c on b.brandId=c.id 
                INNER JOIN ".KN_USERS." as f on a.auth_by=f.id
                WHERE a.flag IN(1,2) AND a.type = 13 and a.mgmt_approval=1 and a.deprt_approval=1 and a.qa_approval=0 and a.subscriberid = " . $this->db->escape($this->subscriberid)." ORDER BY a.log DESC";
        $result = $this->db->query($sql)->result_array();

        $cad_sql = "SELECT  a.request_id, a.job_status, e.que_assign_date as que_assign_date, a.log as recent_update,a.job_status_upd_dt as job_sta_upd, e.log as recent_update2
                FROM tbl_documentation_consignee as a 
                LEFT JOIN tbl_request as e on a.request_id=e.request_id
                WHERE e.flag IN(1,2) AND e.type = 13 and e.mgmt_approval=1 and e.deprt_approval=1 and e.qa_approval=0 ";
        $cad_data = $this->db->query($cad_sql)->result_array();

        $jobStatus = [ 'IN-QUEUE', 'SCHEDULED', 'RESCHEDULED', 'Q.A. REQ. SENT.', 'COMPLETED', 'Q.A. RR SENT', 'RE-WORK PEND.','RE-WORK IN PROG.','WORK IN PROG.' ];


        foreach ($result as $key => $res) {
            $arr = $jArr = $recent_up1 = [];
             
            foreach ($cad_data as $key2 => $value) {
                if($value['request_id'] == $res['request_id'])
                {
                    $recent_update = strtotime(date($value['recent_update']));
                    $recent_update2 = strtotime(date($value['recent_update2']));
                    if ($recent_update < $recent_update2) {
                        //$result[$key]['recent_update'] = $value['recent_update2'];
                        if($value['job_sta_upd']==''){
                             //$recent_up = date('d/m/Y h:i A',strtotime($value['recent_update2']));
                              $recent_up = $value['que_assign_date'];
                        }else{
                       $recent_up = $value['job_sta_upd'];
                        }
                        
                    }
                    else {
                          $recent_up = $value['job_sta_upd'];
                        if($value['job_sta_upd']==''){
                           $recent_up = date('d/m/Y h:i A',strtotime($res['log']));
                             //$recent_up = $res['log'];
                        }
                        
                           //$recent_up = $value['job_sta_upd'];
                        

                    }
                    if($value['job_status'] == 4)
                    {
                        $jobStatusTag = '<span class="text-light knGreenColor bg-dark"><strong>'.$jobStatus[$value['job_status']].'</strong></span>';
                    }
                    else if($value['job_status'] == 5 || $value['job_status'] == 6 ||$value['job_status'] == 7)
                    {
                        $jobStatusTag = '<span class="text-light knRedColor bg-dark"><strong>'.$jobStatus[$value['job_status']].'</strong></span>';
                    }
                    else
                    {
                        $jobStatusTag = '<span class="text-light knOrangeColor bg-dark"><strong>'.$jobStatus[$value['job_status']].'</strong></span>';
                    }
                    array_push($arr, 'CAD');
                    array_push($jArr, $jobStatusTag);
                    array_push($recent_up1, $recent_up);

                    //print_r($recent_up1);
                }

                 
       $doc_status = '<span class="text-light knOrangeColor bg-dark"><strong>IN-QUEUE</strong></span>';

foreach ($jArr as $val) {
    if (trim(strtoupper($val)) !== 'IN-QUEUE') {
        $doc_status = '<span class="text-light knRedColor bg-dark"><strong>SHIPMENT-PENDING</strong></span>';
        break;
    }
}


            }

          
        
            // $dis_arr = array_unique($arr);
            // $j_dis_arr = array_unique($jArr);
            $result[$key]['cad_request_for'] = 'D&L Process';
            $result[$key]['cad_requirement'] = 'Shipment Booking';
            $result[$key]['job_status'] =  $doc_status;
            $result[$key]['recent_update'] = implode(' <br /> ', $recent_up1);
        }

        $mer_sql = "SELECT b.contactname as merchant_name 
                FROM tbl_request as a
                inner join ".KN_USERS." as b on a.req_by=b.id 
                WHERE a.flag IN(1,2) AND a.type = 13 and a.mgmt_approval=1 and a.deprt_approval=1 and a.qa_approval=0";
        $mer_result = $this->db->query($mer_sql)->result_array();

        foreach ($result as $key => $value) {
            $result[$key]['merchant_name'] = $mer_result[$key]['merchant_name'];
        }

        return $result;
    }



    public function getdocQueuelistt_111()
{
    /* ------------------ MAIN REQUEST DATA ------------------ */
    $sql = "SELECT a.*, c.brandname, b.isriorcode, f.contactname as auth_name
            FROM tbl_request as a 
            INNER JOIN kn_order_enquiry as b ON a.enquiry_id = b.id 
            INNER JOIN ".KN_MASTER_BRANDS." as c ON b.brandId = c.id 
            INNER JOIN ".KN_USERS." as f ON a.auth_by = f.id
            WHERE a.flag IN (1,2)
              AND a.type = 13
              AND a.mgmt_approval = 1
              AND a.deprt_approval = 1
              AND a.qa_approval = 0
              AND a.subscriberid = ".$this->db->escape($this->subscriberid)."
            ORDER BY a.log DESC";

    $result = $this->db->query($sql)->result_array();


    /* ------------------ CAD DATA ------------------ */
    $cad_sql = "SELECT a.request_id,
                       a.job_status,
                       a.job_status_upd_dt,
                       a.log as recent_update,
                       e.que_assign_date,
                       e.log as recent_update2
                FROM tbl_documentation_consignee as a
                LEFT JOIN tbl_request as e ON a.request_id = e.request_id
                WHERE e.flag IN (1,2)
                  AND e.type = 13
                  AND e.mgmt_approval = 1
                  AND e.deprt_approval = 1
                  AND e.qa_approval = 0";

    $cad_data = $this->db->query($cad_sql)->result_array();


    /* ------------------ JOB STATUS MAP ------------------ */
    $jobStatus = [
        'IN-QUEUE',
        'SCHEDULED',
        'RESCHEDULED',
        'Q.A. REQ. SENT.',
        'COMPLETED',
        'Q.A. RR SENT',
        'RE-WORK PEND.',
        'RE-WORK IN PROG.',
        'WORK IN PROG.'
    ];


    /* ------------------ PROCESS EACH REQUEST ------------------ */
    foreach ($result as $key => $res) {

        $jArr = [];
        $recent_up1 = [];

        foreach ($cad_data as $value) {

            if ($value['request_id'] != $res['request_id']) {
                continue;
            }

            /* -------- RECENT UPDATE DATE -------- */
            $recent_update  = strtotime($value['recent_update']);
            $recent_update2 = strtotime($value['recent_update2']);

            if ($recent_update < $recent_update2) {
                $recent_up = empty($value['job_status_upd_dt'])
                    ? $value['que_assign_date']
                    : $value['job_status_upd_dt'];
            } else {
                $recent_up = empty($value['job_status_upd_dt'])
                    ? date('d/m/Y h:i A', strtotime($res['log']))
                    : $value['job_status_upd_dt'];
            }

            if (!empty($recent_up)) {
                $recent_up1[] = $recent_up;
            }

            /* -------- STORE RAW JOB STATUS -------- */
            $jArr[] = $jobStatus[$value['job_status']];
        }


        /* ------------------ DOC STATUS LOGIC ------------------ */
        $allInQueue = true;

        foreach ($jArr as $status) {
            if (trim($status) !== 'IN-QUEUE') {
                $allInQueue = false;
                break;
            }
        }

        $doc_status = $allInQueue
            ? '<span class="text-light knOrangeColor bg-dark"><strong>IN-QUEUE</strong></span>'
            : '<span class="text-light knRedColor bg-dark"><strong>SHIPMENT-PENDING</strong></span>';


        /* ------------------ LATEST UPDATE ONLY ------------------ */
        $latest_update = '';

        if (!empty($recent_up1)) {
            $timestamps = array_map(function ($date) {
                return strtotime($date);
            }, $recent_up1);

            $latest_update = date('d/m/Y h:i A', max($timestamps));
        }


        /* ------------------ FINAL ASSIGNMENTS ------------------ */
        $result[$key]['cad_request_for'] = 'D&L Process';
        $result[$key]['cad_requirement'] = 'Shipment Booking';
        $result[$key]['job_status'] = $doc_status;
        $result[$key]['recent_update'] = $latest_update;
    }


    /* ------------------ MERCHANT NAME ------------------ */
    $mer_sql = "SELECT b.contactname as merchant_name
                FROM tbl_request as a
                INNER JOIN ".KN_USERS." as b ON a.req_by = b.id
                WHERE a.flag IN (1,2)
                  AND a.type = 13
                  AND a.mgmt_approval = 1
                  AND a.deprt_approval = 1
                  AND a.qa_approval = 0";

    $mer_result = $this->db->query($mer_sql)->result_array();

    foreach ($result as $key => $value) {
        $result[$key]['merchant_name'] = $mer_result[$key]['merchant_name'] ?? '';
    }

    return $result;
}


public function getdocQueuelistt()
{
    /* ------------------ MAIN REQUEST DATA ------------------ */
    $sql = "SELECT a.*, c.brandname, b.isriorcode, f.contactname as auth_name
            FROM tbl_request as a 
            INNER JOIN kn_order_enquiry as b ON a.enquiry_id = b.id 
            INNER JOIN ".KN_MASTER_BRANDS." as c ON b.brandId = c.id 
            INNER JOIN ".KN_USERS." as f ON a.auth_by = f.id
            WHERE a.flag IN (1,2)
              AND a.type = 13
              AND a.mgmt_approval = 1
              AND a.deprt_approval = 1
              AND a.qa_approval = 0
              AND a.subscriberid = ".$this->db->escape($this->subscriberid)."
            ORDER BY a.log DESC";

    $result = $this->db->query($sql)->result_array();


    /* ------------------ CAD DATA ------------------ */
    $cad_sql = "SELECT a.request_id,
                       a.job_status,
                       a.job_status_upd_dt,
                       a.log as recent_update,
                       e.que_assign_date,
                       e.log as request_log
                FROM tbl_documentation_consignee as a
                LEFT JOIN tbl_request as e ON a.request_id = e.request_id
                WHERE e.flag IN (1,2)
                  AND e.type = 13
                  AND e.mgmt_approval = 1
                  AND e.deprt_approval = 1
                  AND e.qa_approval = 0";

    $cad_data = $this->db->query($cad_sql)->result_array();


    /* ------------------ JOB STATUS MAP ------------------ */
    $jobStatus = [
        'IN-QUEUE',
        'SCHEDULED',
        'RESCHEDULED',
        'Q.A. REQ. SENT.',
        'COMPLETED',
        'Q.A. RR SENT',
        'RE-WORK PEND.',
        'RE-WORK IN PROG.',
        'WORK IN PROG.'
    ];


    /* ------------------ PROCESS EACH REQUEST ------------------ */
    foreach ($result as $key => $res) {

        $jArr = [];
        $recent_up1 = [];

        foreach ($cad_data as $value) {

            if ($value['request_id'] != $res['request_id']) {
                continue;
            }

            /* -------- PICK UPDATE DATE (WITH FALLBACK) -------- */
            if (!empty($value['job_status_upd_dt'])) {
                $recent_up = $value['job_status_upd_dt'];
            } elseif (!empty($value['que_assign_date'])) {
                $recent_up = $value['que_assign_date'];
            } else {
                $recent_up = $value['request_log']; // fallback to log date
            }

            if (!empty($recent_up)) {
                $recent_up1[] = $recent_up;
            }

            /* -------- STORE RAW JOB STATUS -------- */
            $jArr[] = $jobStatus[$value['job_status']];
        }


        /* ------------------ DOC STATUS LOGIC ------------------ */
        $allInQueue = true;

        foreach ($jArr as $status) {
            if (trim($status) !== 'IN-QUEUE') {
                $allInQueue = false;
                break;
            }
        }

        $doc_status = $allInQueue
            ? '<span class="text-light knOrangeColor bg-dark"><strong>IN-QUEUE</strong></span>'
            : '<span class="text-light knRedColor bg-dark"><strong>SHIPMENT-PENDING</strong></span>';


        /* ------------------ GET LATEST DATE ONLY ------------------ */
        $latest_update = '';

        //PRINT_R($recent_up1);

        // if (!empty($recent_up1)) {
        //     $timestamps = array_map(function ($date) {
        //         return strtotime($date);
        //     }, $recent_up1);

        //     $latest_update = date('d/m/Y h:i A', max($timestamps));
        // }

        $latest_update = '';

if (!empty($recent_up1)) {

    // 1. Remove duplicate dates
    $uniqueDates = array_unique($recent_up1);

    // 2. Convert to timestamps
    $timestamps = array_map(function ($date) {
        return DateTime::createFromFormat('d/m/Y h:i A', $date)->getTimestamp();
    }, $uniqueDates);

    // 3. Get latest timestamp
    $latestTs = max($timestamps);

    // 4. Format back to required format
    $latest_update = date('d/m/Y h:i A', $latestTs);
}


        /* ------------------ FINAL ASSIGNMENTS ------------------ */
        $result[$key]['cad_request_for'] = 'D&L Process';
        $result[$key]['cad_requirement'] = 'Shipment Booking';
        $result[$key]['job_status'] = $doc_status;
        ///$result[$key]['recent_update'] = $latest_update;
        $result[$key]['recent_update'] =  $latest_update;
    }


    /* ------------------ MERCHANT NAME ------------------ */
    $mer_sql = "SELECT b.contactname as merchant_name
                FROM tbl_request as a
                INNER JOIN ".KN_USERS." as b ON a.req_by = b.id
                WHERE a.flag IN (1,2)
                  AND a.type = 13
                  AND a.mgmt_approval = 1
                  AND a.deprt_approval = 1
                  AND a.qa_approval = 0";

    $mer_result = $this->db->query($mer_sql)->result_array();

    foreach ($result as $key => $value) {
        $result[$key]['merchant_name'] = $mer_result[$key]['merchant_name'] ?? '';
    }

    return $result;
}


public function getdocinvoicelistt()
{
     /* ------------------ MAIN REQUEST DATA ------------------ */
    $sql = "SELECT a.*, c.brandname, b.isriorcode, f.contactname as auth_name
            FROM tbl_request as a 
            INNER JOIN kn_order_enquiry as b ON a.enquiry_id = b.id 
            INNER JOIN ".KN_MASTER_BRANDS." as c ON b.brandId = c.id 
            INNER JOIN ".KN_USERS." as f ON a.auth_by = f.id
            WHERE a.flag IN (1,2)
              AND a.type = 13
              AND a.mgmt_approval = 1
              AND a.deprt_approval = 1
              AND a.qa_approval = 0
              AND a.subscriberid = ".$this->db->escape($this->subscriberid)."
            ORDER BY a.log DESC";

    $result = $this->db->query($sql)->result_array();

    $mer_sql = "SELECT * from tbl_invoice_table_details  ";

    $mer_result = $this->db->query($mer_sql)->result_array();

    foreach ($mer_result as $key => $value) {
         $result[$key]['po_ref_no'] = $value['po_ref_no'] ?? '';
         $result[$key]['invoice_no'] = $value['invoice_no'] ?? '';
         $result[$key]['invoice_date'] = $value['invoice_date'] ?? '';
         $result[$key]['recent_update'] = $value['log'] ?? '';
         $result[$key]['podate_id'] = $value['podate_id'] ?? '';
         $result[$key]['consigneename'] = $value['consigneename'] ?? '';
         $result[$key]['buyername'] = $value['buyername'] ?? '';
    }


    //print_r($result);
    $result = array_filter($result, function($row) {

    // Remove row if ALL invoice fields are empty
    return !(
        empty($row['po_ref_no']) &&
        empty($row['invoice_no']) &&
        empty($row['invoice_date']) &&
        empty($row['consigneename']) &&
        empty($row['buyername'])
    );

});

$result = array_values($result); // reindex array

//return $result;

    return $result;
}



    
}