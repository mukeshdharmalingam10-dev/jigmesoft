<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');
class Membellishmenttypemodel extends CI_Model {
    function fnGetInfo($VarData = '', $VarStatus = '', $VarId = '') {

        //$this->db->select('id,embellname,updatedby,status,datecreated,dateupdated'); // Select field

        //$this->db->from(KN_MASTER_EMBELLISHMENT_TYPE);

        $this->db->select('b.id,b.embellname,b.updatedby,b.status,b.datecreated,b.dateupdated,u.subscriber_id'); // Select field
        $this->db->from(KN_MASTER_EMBELLISHMENT_TYPE . ' AS b');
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
            $ArrWhere['b.embellname'] = trim($VarData);

        }
        if (!empty($ArrWhere)) {

            $this->db->where($ArrWhere);

        }
        $ArrResultList = $this->db->get()->result_array();

        return $ArrResultList;

    }

     function master_admin_loginid() {
        $this->db->select('proforma_id,subscriber_id')->from(KN_SUBSCRIBERLIST);
        $this->db->where('master_admin_statuss', '1');
        return $this->db->get()->result();
    }
    function fnCheck($VarData = '', $VarId = '',$VarCompanyId='') {
        $this->db->from(KN_MASTER_EMBELLISHMENT_TYPE);
        $ArrWhere = array('status' => "1");
        if ($VarId <> '') {
            $this->db->where_not_in('id', array($VarId));

        }
        if ($VarData <> '') {
            $ArrWhere['embellname'] = trim($VarData);

        }
        if ($VarCompanyId <> '') {
            $ArrWhere['companyid'] = $VarCompanyId;

        }
        $countAll = $this->db->where($ArrWhere)->count_all_results();
        return $countAll;
    }

    function saveInfo($ArrUpdateData) {
        $VarId = $ArrUpdateData['id'];
        if ($VarId == "") {
            $ArrCheckExist = $this->fnGetInfo($ArrUpdateData['embellname'], 1);
            if (empty($ArrCheckExist)) {
                unset($ArrUpdateData['id']);
                $this->db->insert(KN_MASTER_EMBELLISHMENT_TYPE, $ArrUpdateData);
                $VarId = $this->db->insert_id();
                $ArrResult['errcode'] = 1;
                $ArrResult['msg'] = '';
                $ArrResult['id'] = $VarId;
                $ArrResult['eid'] = urlencode(base64_encode($VarId));
            } else {
                $ArrResult['errcode'] = -1;
                $ArrResult['msg'] = "This embellishment type already exists";
            }
        } else {
            $VarAlreadyExists = $this->fnCheck($ArrUpdateData['embellname'], $VarId,$ArrUpdateData['companyid']);
            if (empty($VarAlreadyExists)) {
                if ($this->db->update(KN_MASTER_EMBELLISHMENT_TYPE, $ArrUpdateData, array('id' => $VarId))) {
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
                $ArrResult['msg'] = "This embellishment type already exists";

            }

        }

        return $ArrResult;

    }
    public function whereCond($VarName = '', $VarStatus = '',$VarCompanyId='') {
        if ($VarName <> '') {
            $ArrWhere[] = "embellname LIKE '%" . $VarName . "%'";
        }
        if ($VarStatus <> '') {
            $ArrWhere[] = "m.status = " . $VarStatus;
        } else {
            $ArrWhere[] = "m.status in(1,2)";
        }
        if ($VarCompanyId <> '') {
            $ArrWhere[] = "m.companyid = ".$VarCompanyId;
        }
        $VarWhere = " WHERE ". implode(" AND ", $ArrWhere);
        return $VarWhere;
    }

    public function fnCount($VarName = '', $VarStatus = '',$VarCompanyId='') {
        $VarWhere = $this->whereCond($VarName, $VarStatus,$VarCompanyId);
        $VarSql = "SELECT count(1) as trec  FROM ".KN_MASTER_EMBELLISHMENT_TYPE." AS m".$VarWhere;
        $ObjRows = $this->db->query($VarSql)->row();
        return $ObjRows->trec;
    }

    function fnList($VarName = '', $VarStatus = '',$VarCompanyId='',$VarLimit = 10, $offset = 0, $VarSortBy, $VarSortOrder,$subscriberidd,$masterid_sub_id) {
        
        $VarSortOrder = ($VarSortOrder == 'desc') ? 'desc' : 'asc';
        $VarSortCols = array('embellname', 'm.status', 'updatedby', 'm.dateupdated');
        $VarSortBy = (in_array($VarSortBy, $VarSortCols)) ? $VarSortBy : 'dateupdated';
        $VarLimitInfo = $VarLimit;
        if ($offset >= 1) {
            $VarLimitInfo = $offset . "," . $VarLimit;
        }
    //    if ($subscriberidd != '' && $masterid_sub_id != '') {
    //     print_r($subscriberidd.$masterid_sub_id);
    //     $subscriberidd   = (int)$subscriberidd;
    //     $masterid_sub_id = (int)$masterid_sub_id;
    //     $extraWhere = "u.subscriber_id IN ($subscriberidd, $masterid_sub_id)";
    // }

     $VarWhere = $this->whereCond($VarName, $VarStatus,$VarCompanyId);
     $extraCond = " u.subscriber_id IN ($subscriberidd, $masterid_sub_id) ";

      if (!empty(trim($VarWhere))) {
       $VarWhere .= " AND " . $extraCond;
    } else {
       $VarWhere = " WHERE " . $extraCond;
      }
       
        //removed this  . " limit " . $VarLimitInfo line in below query
        $VarSql = "SELECT m.id,embellname,u.subscriber_id, m.dateupdated,m.status,contactname,username FROM " . KN_MASTER_EMBELLISHMENT_TYPE . " AS m 
        LEFT JOIN ".KN_USERS." AS u ON m.updatedby = u.id ". $VarWhere . " order by " . $VarSortBy . " " . $VarSortOrder;
        return $this->db->query($VarSql);
    }
    function changeStatus($VarCheckBoxId, $VarStatus) {
        $ArrId = json_decode($VarCheckBoxId, true);
        $this->db->where_in('id', $ArrId);
        $this->db->update(KN_MASTER_EMBELLISHMENT_TYPE, array('status' => $VarStatus));

    }


}