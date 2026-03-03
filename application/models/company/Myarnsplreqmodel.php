<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
class myarnsplreqmodel extends CI_Model {
    function fnGetInfo($VarData = '', $VarStatus = '', $VarId = '', $VarCompanyId = '') {
        //$this->db->select('id,yarnsplreq,status');
        //s$this->db->from(KN_MASTER_YARN_SPL_REQ);

        $this->db->select('b.id,b.yarnsplreq,b.status,u.subscriber_id'); // Select field
        $this->db->from(KN_MASTER_YARN_SPL_REQ . ' AS b');
        $this->db->join(KN_USERS . ' AS u', 'b.updatedby = u.id', 'left');
        // if ($VarStatus <> '') {
        //     $this->db->where_in('status', array($VarStatus));
        // } else {
        //     $this->db->where_in('status', array(1, 2));
        // }
        if ($VarId <> '') {
            $ArrWhere['b.id'] = $VarId;
        }
        if ($VarData <> '') {
            $ArrWhere['b.yarnsplreq'] = trim($VarData);
        }
        if ($VarCompanyId <> '') {
            $ArrWhere['b.companyid'] = $VarCompanyId;
        }
        if (@count($ArrWhere) >= 1) {
            $this->db->where($ArrWhere);
        }
        $ArrResultList = $this->db->get()->result_array();
        return $ArrResultList;
    }
    function fnCheck($VarYarn = '', $VarId = '',$VarCompanyId='') {
        $this->db->from(KN_MASTER_YARN_SPL_REQ);
        //$ArrWhere = array('status' => "1");
        if ($VarId <> '') {
            $this->db->where_not_in('id', array($VarId));
        }
        if ($VarYarn <> '') {
            $ArrWhere['yarnsplreq'] = trim($VarYarn);
        }
        if ($VarCompanyId <> '') {
            $ArrWhere['companyid'] = $VarCompanyId;
        }
        return $this->db->where($ArrWhere)->count_all_results();
    }
    function saveInfo($ArrUpdateData) {
        $VarId = $ArrUpdateData['id'];
        if ($VarId == "") {
            $ArrCheckExist = $this->fnGetInfo($ArrUpdateData['yarnsplreq'], 1,'',$ArrUpdateData['companyid']);
            if(empty($ArrCheckExist)) {
                unset($ArrUpdateData['id']);
                $this->db->insert(KN_MASTER_YARN_SPL_REQ, $ArrUpdateData);
                $VarId = $this->db->insert_id();
                $ArrResult['errcode'] = 1;
                $ArrResult['msg'] = '';
                $ArrResult['id'] = $VarId;
                $ArrResult['eid'] = urlencode(base64_encode($VarId));
            } else {
                $ArrResult['errcode'] = -1;
                $ArrResult['msg'] = "This yarn special request already exists";
            }
        } else {
            $ArrCheckExist = $this->fnCheck($ArrUpdateData['yarnsplreq'], $VarId,$ArrUpdateData['companyid']);
            if(empty($ArrCheckExist)) {
                if ($this->db->update(KN_MASTER_YARN_SPL_REQ, $ArrUpdateData, array('id' => $VarId))) {
                    $ArrResult['errcode'] = 1;
                    $ArrResult['msg'] = '';
                    $ArrResult['id'] = $VarId;
                    $ArrResult['eid'] = urlencode(base64_encode($VarId));
                } else {
                    $ArrResult['errcode'] = -1;
                    $ArrResult['msg'] = 'Invalid Data';
                }
            } else {
                $ArrResult['errcode'] = -1;
                $ArrResult['msg'] = "This yarn special request has already exist";
            }
        }
        return $ArrResult;
    }
    function fnCount($VarYarn = '', $VarStatus = '') {
        $userInfo = fnGetUserLoggedInfo(1);
        $ArrWhere = array();
        if ($VarYarn <> '') {
            $ArrWhere[] = "yarnsplreq like '%" . $VarYarn . "%'";
        }
        if ($VarStatus <> '') {
            $ArrWhere[] = "y.status=" . $VarStatus;
        } else {
            $ArrWhere[] = "y.status in(1,2)";
        }
        $ArrWhere[] = "y.companyid = " . $userInfo['companyid'];
        $VarWhere = '';
        if (@$ArrWhere[0] <> '') {
            $VarWhere = implode(" and ", $ArrWhere);
        }
        $VarSqlLab = "SELECT count(1) as trec  FROM " . KN_MASTER_YARN_SPL_REQ . " AS y LEFT JOIN " . KN_USERS . " AS u ON y.updatedby = u.id WHERE " . $VarWhere;
        $ObjRows = $this->db->query($VarSqlLab)->row();
        return $ObjRows->trec;
    }
    function master_admin_loginid() {
        $this->db->select('proforma_id,subscriber_id')->from(KN_SUBSCRIBERLIST);
        $this->db->where('master_admin_statuss', '1');
        return $this->db->get()->result();
    }
    function fnList($VarYarn = '', $VarStatus = '', $VarLimit = 10, $offset = 0, $VarSortBy, $VarSortOrder,$subscriberidd,$masterid_sub_id) {
        $userInfo = fnGetUserLoggedInfo(1);
        $VarSortOrder = ($VarSortOrder == 'desc') ? 'desc' : 'asc';
        $VarSortCols = array('yarnsplreq', 'y.dateupdated', 'y.status', 'u.contactname');
        $VarSortBy = (in_array($VarSortBy, $VarSortCols)) ? $VarSortBy : 'y.dateupdated';
        $VarLimitInfo = $VarLimit;
        if ($offset >= 1) {
            $VarLimitInfo = $offset . "," . $VarLimit;
        }
        $ArrWhere = array();
        if ($VarYarn <> '') {
            $ArrWhere[] = "y.yarnsplreq like '%" . $VarYarn . "%'";
        }
          if ($subscriberidd != '' && $masterid_sub_id != '') {
            $ArrWhere[] = "u.subscriber_id IN ('$subscriberidd', '$masterid_sub_id')";
          }
        if ($VarStatus <> '') {
            $ArrWhere[] = "y.status=" . $VarStatus;
        } else {
            $ArrWhere[] = "y.status in(1,2)";
        }
        $ArrWhere[] = "y.companyid = " . $userInfo['companyid'];
        $VarWhere = '';
        if (@$ArrWhere[0] <> '') {
            $VarWhere = implode(" and ", $ArrWhere);
        }
        //  . " limit " . $VarLimitInfo removed from below query
        $VarSqlLab = "SELECT y.id,yarnsplreq,u.subscriber_id,u.contactname,y.dateupdated,y.status,username FROM " . KN_MASTER_YARN_SPL_REQ . " AS y LEFT JOIN " . KN_USERS . " AS u ON y.updatedby = u.id WHERE " . $VarWhere . " order by " . $VarSortBy . " " . $VarSortOrder;
        $ObjResult = $this->db->query($VarSqlLab);
        return $ObjResult;
    }
    function fnChangeStat($checkboxids, $optvalue) {
        $Arrids = json_decode($checkboxids, true);
        $this->db->where_in('id', $Arrids);
        if ($this->db->update(KN_MASTER_YARN_SPL_REQ, array('status' => $optvalue))) {
            return true;
        }
        return false;
    }
}