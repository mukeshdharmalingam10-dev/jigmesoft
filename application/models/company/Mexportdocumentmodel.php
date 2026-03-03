<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');
class Mexportdocumentmodel extends CI_Model {
    function fnGetInfo($VarData = '', $VarStatus = '', $VarId = '') {

        //$this->db->select('id,exportname,updatedby,status,datecreated,dateupdated'); // Select field

        //$this->db->from(KN_MASTER_EXPORT_DOCUMENT);
        $this->db->select('b.*,u.subscriber_id');
       $this->db->from(KN_MASTER_EXPORT_DOCUMENT . ' AS b');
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
            $ArrWhere['b.exportname'] = trim($VarData);

        }
        if (!empty($ArrWhere)) {

            $this->db->where($ArrWhere);

        }
        $ArrResultList = $this->db->get()->result_array();

        //print_r($ArrResultList);

        return $ArrResultList;

    }
    function fnCheck($VarData = '', $VarId = '',$VarCompanyId='') {
        $this->db->from(KN_MASTER_EXPORT_DOCUMENT);
        $ArrWhere = array('status' => "1");
        if ($VarId <> '') {
            $this->db->where_not_in('id', array($VarId));

        }
        if ($VarData <> '') {
            $ArrWhere['exportname'] = trim($VarData);

        }
        if ($VarCompanyId <> '') {
            $ArrWhere['companyid'] = $VarCompanyId;

        }
        $countAll = $this->db->where($ArrWhere)->count_all_results();
        return $countAll;
    }

    function saveInfo($ArrUpdateData) {
        $VarId = $ArrUpdateData['id'];

        //print_r("vvvvvvvvvvvvvvv".$VarId);
        if ($VarId == "") {
            $ArrCheckExist = $this->fnGetInfo($ArrUpdateData['exportname'], 1);
            //print_r($ArrCheckExist);
            if (empty($ArrCheckExist)) {
                unset($ArrUpdateData['id']);
                $this->db->insert(KN_MASTER_EXPORT_DOCUMENT, $ArrUpdateData);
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
            $VarAlreadyExists = $this->fnCheck($ArrUpdateData['exportname'], $VarId,$ArrUpdateData['companyid']);
            if (empty($VarAlreadyExists)) {
                if ($this->db->update(KN_MASTER_EXPORT_DOCUMENT, $ArrUpdateData, array('id' => $VarId))) {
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
            $ArrWhere[] = "exportname LIKE '%" . $VarName . "%'";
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
        $VarSql = "SELECT count(1) as trec  FROM ".KN_MASTER_EXPORT_DOCUMENT." AS m".$VarWhere;
        $ObjRows = $this->db->query($VarSql)->row();
        return $ObjRows->trec;
    }

    function fnList($VarName = '', $VarStatus = '',$VarCompanyId='',$VarLimit = 10, $offset = 0, $VarSortBy, $VarSortOrder,$subscriberidd,$masterid_sub_id) {
        $VarSortOrder = ($VarSortOrder == 'desc') ? 'desc' : 'asc';
        $VarSortCols = array('exportname', 'm.status', 'updatedby', 'm.dateupdated');
        $VarSortBy = (in_array($VarSortBy, $VarSortCols)) ? $VarSortBy : 'dateupdated';
        $VarLimitInfo = $VarLimit;
        if ($offset >= 1) {
            $VarLimitInfo = $offset . "," . $VarLimit;
        }
          
        //$VarWhere = $this->whereCond($VarName, $VarStatus,$VarCompanyId,$ArrWhere);


          $VarWhere = $this->whereCond($VarName, $VarStatus,$VarCompanyId);
         $extraCond = " u.subscriber_id IN ($subscriberidd, $masterid_sub_id) ";

      if (!empty(trim($VarWhere))) {
       $VarWhere .= " AND " . $extraCond;
    } else {
       $VarWhere = " WHERE " . $extraCond;
      }
       
        //removed this  . " limit " . $VarLimitInfo line in below query
        $VarSql = "SELECT m.id,exportname   ,u.subscriber_id,m.dateupdated,m.status,contactname,username FROM " . KN_MASTER_EXPORT_DOCUMENT . " AS m 
        LEFT JOIN ".KN_USERS." AS u ON m.updatedby = u.id ". $VarWhere . " order by " . $VarSortBy . " " . $VarSortOrder;
        return $this->db->query($VarSql);
    }

      function master_admin_loginid() {
        $this->db->select('proforma_id,subscriber_id')->from(KN_SUBSCRIBERLIST);
        $this->db->where('master_admin_statuss', '1');
        return $this->db->get()->result();
    }

    function changeStatus($VarCheckBoxId, $VarStatus) {
        $ArrId = json_decode($VarCheckBoxId, true);
        $this->db->where_in('id', $ArrId);
        $this->db->update(KN_MASTER_EXPORT_DOCUMENT, array('status' => $VarStatus));

    }


}