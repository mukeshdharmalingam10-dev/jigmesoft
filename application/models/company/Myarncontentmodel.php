<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
class myarncontentmodel extends CI_Model {
    public function generateString($n)
    {
        $str_result = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $string = substr(str_shuffle($str_result),0, $n);
        return $string;
    }
    function fnCheck($VarData = '', $VarId = '',$VarCompanyId='') {
        $this->db->from(KN_MASTER_YARN_MISC);
        //$ArrWhere = array('status' => "1");
        if ($VarId <> '') {
            $this->db->where_not_in('id', array($VarId));
        }
        if ($VarData <> '') {
            $ArrWhere['misc_name'] = trim($VarData);
        }
        if ($VarCompanyId <> '') {
            $ArrWhere['companyid'] = $VarCompanyId;
        }
         $ArrWhere['misc_type'] = '2';
        $countAll = $this->db->where($ArrWhere)->count_all_results();
        return $countAll;
    }
    function saveInfo($ArrSaveData) {
        $VarCompanyId = $ArrSaveData['companyid'];
        $VarId = $ArrSaveData['id'];
        $ArrResult = [];
        if ($VarId == "") {
                $ArrSaveData['auth_str'] = $this->generateString(4);
                if ($this->db->insert(KN_MASTER_YARN_MISC, $ArrSaveData)) {
                $VarInsId = $this->db->insert_id();
                $ArrResult['errcode'] = 1;
                $ArrResult['msg'] = '';
                $ArrResult['id'] = $VarInsId;
                $ArrResult['eid'] = urlencode(base64_encode($VarInsId));
            } else {
                $ArrResult['errcode'] = -1;
                $ArrResult['msg'] = "Invalid Data";
            }
        } else {
           
                if ($this->db->update(KN_MASTER_YARN_MISC, $ArrSaveData, array('id' => $VarId))) {
                    $ArrResult['errcode'] = 1;
                    $ArrResult['msg'] = '';
                    $ArrResult['id'] = $VarId;
                    $ArrResult['eid'] = urlencode(base64_encode($VarId));
                } else {
                    $ArrResult['errcode'] = -1;
                    $ArrResult['msg'] = 'Invalid Data';
                }
        }
        return $ArrResult;
    }
    function saveInfobackup($ArrSaveData) {
        $VarCompanyId = $ArrSaveData['companyid'];
        $VarId = $ArrSaveData['id'];
        $ArrResult = [];
        if ($VarId == "") {
            $ArrCheckExist = $this->fnGetInfo($ArrSaveData['misc_name'], 1,'',$ArrSaveData['companyid']);
            if (empty($ArrCheckExist)) {
                unset($ArrSaveData['id']);
                $ArrSaveData['auth_str'] = $this->generateString(4);
                $this->db->insert(KN_MASTER_YARN_MISC, $ArrSaveData);
                $VarInsId = $this->db->insert_id();
                $ArrResult['errcode'] = 1;
                $ArrResult['msg'] = '';
                $ArrResult['id'] = $VarInsId;
                $ArrResult['eid'] = urlencode(base64_encode($VarInsId));
            } else {
                $ArrResult['errcode'] = -1;
                $ArrResult['msg'] = "This yarn content already exists";
            }
        } else {
            $ArrCheckExist = $this->fnCheck($ArrSaveData['misc_name'], $VarId,$ArrSaveData['companyid']);
            if (empty($ArrCheckExist)) {
                if ($this->db->update(KN_MASTER_YARN_MISC, $ArrSaveData, array('id' => $VarId))) {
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
                $ArrResult['msg'] = "This yarn content already exists";
            }

        }
        return $ArrResult;
    }
    function fnGetInfo($VarData, $VarStatus, $VarId = '',$VarCompanyId='') {
        //$this->db->select('id,misc_name,status')->from(KN_MASTER_YARN_MISC);

        $this->db->select('b.id,b.misc_name,b.status,u.subscriber_id'); // Select field
        $this->db->from(KN_MASTER_YARN_MISC . ' AS b');
        $this->db->join(KN_USERS . ' AS u', 'b.updatedby = u.id', 'left');

        if ($VarData <> '') {
            $ArrWhere['b.misc_name'] = trim($VarData);
        }
        // if ($VarStatus <> '') {
        //     $this->db->where_in('status', array($VarStatus));
        // } else {
        //     $this->db->where_in('status', array(1, 2));
        // }
        if ($VarId <> '') {
            $ArrWhere['b.id'] = $VarId;
        }
        if ($VarCompanyId <> '') {
            $ArrWhere['b.companyid'] = $VarCompanyId;
        }

        $ArrWhere['b.misc_type'] = '2';
        if (!empty($ArrWhere)) {
            $this->db->where($ArrWhere);
        }
        return $this->db->get()->result();
    }
      function master_admin_loginid() {
        $this->db->select('proforma_id,subscriber_id')->from(KN_SUBSCRIBERLIST);
        $this->db->where('master_admin_statuss', '1');
        return $this->db->get()->result();
    }
    function fnCount($Varmisc_name = '', $VarStatus = '', $VarAfilter = '') {
        $ArrWhere = array();
        if ($Varmisc_name <> '') {
            $ArrWhere[] = "misc_name like '%" . $Varmisc_name . "%'";
        }
        if ($VarStatus <> '') {
            $ArrWhere[] = "y.status=" . $VarStatus;
        } else {
            $ArrWhere[] = "y.status in(1,2)";
        }
        if ($VarAfilter <> '') {
            $ArrWhere[] = "misc_name LIKE '" . $VarAfilter . "%'";
        }
        $ArrWhere[] = "misc_type = '2' ";
        $VarWhere = '';
        $ArrUserLoggedInfo = fnGetUserLoggedInfo('1');
        if (!empty($ArrWhere)) {
            $VarWhere = 'WHERE ' . implode(" and ", $ArrWhere) . " AND companyid = " . $ArrUserLoggedInfo['companyid'];
        }
        $VarSqlLab = "SELECT count(1) as trec  FROM " . KN_MASTER_YARN_MISC . " AS y $VarWhere ";
        $ObjRows = $this->db->query($VarSqlLab)->row();
        return $ObjRows->trec;
    }
    function fnList($Varmisc_name = '', $VarStatus = '', $VarLimit = 10, $offset = 0, $VarSortBy, $VarSortOrder, $VarAfilter = '',$subscriberidd='',$masterid_sub_id='') {
        $VarSortOrder = ($VarSortOrder == 'desc') ? 'desc' : 'asc';
        $VarSortCols = array('y.misc_name', 'y.status', 'y.dateupdated');
        $VarSortBy = (in_array($VarSortBy, $VarSortCols)) ? $VarSortBy : 'y.dateupdated';
        $VarLimitInfo = $VarLimit;
        if ($offset >= 1) {
            $VarLimitInfo = $offset . "," . $VarLimit;
        }
        $ArrWhere = array();
        if ($Varmisc_name <> '') {
            $ArrWhere[] = "y.misc_name like '%" . $Varmisc_name . "%'";
        }
        if ($VarAfilter <> '') {
            $ArrWhere[] = "y.misc_name LIKE '" . $VarAfilter . "%'";
        }
        if ($subscriberidd != '' && $masterid_sub_id != '') {
            $ArrWhere[] = "u.subscriber_id IN ('$subscriberidd', '$masterid_sub_id')";
          }
        if ($VarStatus <> '') {
            $ArrWhere[] = "y.status=" . $VarStatus;
        } else {
            $ArrWhere[] = "y.status in(1,2)";
        }
        $ArrWhere[] = "y.misc_type = '2' ";
        $ArrUserLoggedInfo = fnGetUserLoggedInfo('1');
        $VarWhere = '';
        if (!empty($ArrWhere)) {
            $VarWhere = 'WHERE ' . implode(" and ", $ArrWhere) . " AND y.companyid = " . $ArrUserLoggedInfo['companyid'];
        }
        // removed limit in below query  . " limit " . $VarLimitInfo   
        $VarSqlLab = "SELECT y.id,y.misc_name,u.subscriber_id,y.datecreated,DATE_FORMAT(y.dateupdated,\"%d-%m-%Y\ %H:%i %p\") as formattedDateUpdated,y.status,contactname,username
                      FROM " . KN_MASTER_YARN_MISC . " AS y LEFT JOIN " . KN_USERS . " AS u ON y.updatedby = u.id " . $VarWhere . " order by " . $VarSortBy . " " . $VarSortOrder;
        $ObjResult = $this->db->query($VarSqlLab);
        
        // $VarSqlLab = "SELECT id,misc_name,datecreated,DATE_FORMAT(dateupdated,\"%d-%m-%Y\ %H:%i %p\") as formattedDateUpdated,status FROM " . KN_MASTER_YARN_MISC . " AS y $VarWhere order by " . $VarSortBy . " " . $VarSortOrder;
        // $ObjResult = $this->db->query($VarSqlLab);
        return $ObjResult;
    }
    function fnChangeComStat($checkboxids, $optvalue) {
        $Arrids = json_decode($checkboxids, true);
        $this->db->where_in('id', $Arrids);
        if ($this->db->update(KN_MASTER_YARN_MISC, array('status' => $optvalue))) {
            return true;
        }
        return false;
    }
}