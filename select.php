<?php 
    require_once "conf.php"; 
    require_once $strSiteAbsPath."classes/common/database.php"; 
    $objDbCon = new Database();
    $user_data = array();
    $vendor = array();
    //"select * from tbl_vendor where status=1 AND company_name LIKE '%tzi%'"
    if(!empty($_GET['term'])){
        $sql ="select * from tbl_vendor where company_name LIKE '%".$_GET['term']."%' AND `status` = '1' LIMIT 0,5";
        //echo $sql;
        $users = $objDbCon->sqlCon()->query($sql); 
        // var_dump($objDbCon->getLastQuery());
        if($users->num_rows > 0){
            foreach($users as $key => $val)
            {
                $vendor[] = array(
                "id"=>$val['vendor_id'], 
                "name"=>$val['company_name'], 
                "info"=>"",
                "avatar"=>"https://www.sociocharge.com/members/upload/".$val['logo'],
                "icon"=>'icon-16 icon-person',
                "href"=>"/brand/".str_replace(" ","-",$val['company_name']."-".$val['vendor_id'])
                );
                // $linkBrand = "/brand/".str_replace(" ","-",$val['company_name']."-".$val['vendor_id']);
                // $user_data[$key]['id'] = $val['vendor_id'];
                // $user_data[$key]['name'] = $val['company_name'];
                // $user_data[$key]['info'] = "";
                // $user_data[$key]['avatar'] = "https://www.sociocharge.com/members/upload/".$val['logo'];
                // $user_data[$key]['icon'] = 'icon-16 icon-person';
                //  $user_data[$key]['href'] = $linkBrand;//create absolute profile link
            }
        }
      // var_dump($users);exit;
        $cause = array();
        $sql  = "SELECT * from `tbl_cause` WHERE `company_name` LIKE '%".$_GET['term']."%'  AND `status` = '1' LIMIT 0,5";
        $causeDetail = $objDbCon->sqlCon()->query($sql);
        // var_dump($sql);exit();
        if($causeDetail->num_rows > 0){
            // echo $sql;
            foreach($causeDetail as $keyCause => $valCause)
            {
                // $link = "/profile/".str_replace(" ","-",$val2['cust_name']."-".$val2['id']);
                // $user_data[$key2]['id'] = $val2['id'];
                // $user_data[$key2]['name'] = $val2['cust_name'];
                // $user_data[$key2]['info'] = "";
                // $user_data[$key2]['avatar'] = "https://www.sociocharge.com/".$val2['image'];
                // $user_data[$key2]['icon'] = 'icon-16 icon-person';
                //  $user_data[$key2]['href'] = $link;//create absolute profile link
                $cause[] = array(
                "id"=>$valCause['vendor_id'], 
                "name"=>$valCause['company_name'], 
                "info"=>"",
                "avatar"=>"https://www.sociocharge.com/members/upload/".$valCause['image1'],
                "icon"=>'icon-16 icon-person',
                "href"=>"/cause/".str_replace(" ","-",$valCause['company_name']."-".$valCause['vendor_id'])
                );
            }
        }

        $user = array();
        $sql  = "SELECT * from `tblcustomer1` WHERE (`utype`<>'vendor' OR `utype` IS NULL) AND `cust_name` LIKE '%".$_GET['term']."%'  AND `status` = '1' LIMIT 0,5";
        $users2 = $objDbCon->sqlCon()->query($sql);
        // var_dump($sql);exit();
        if($users2->num_rows > 0){
            //echo "select * from tblcustomer1 where utype IS NULL AND cust_name LIKE '%".$_GET['term']."%' LIMIT 0,5";
            foreach($users2 as $key2 => $val2)
            {
                // $link = "/profile/".str_replace(" ","-",$val2['cust_name']."-".$val2['id']);
                // $user_data[$key2]['id'] = $val2['id'];
                // $user_data[$key2]['name'] = $val2['cust_name'];
                // $user_data[$key2]['info'] = "";
                // $user_data[$key2]['avatar'] = "https://www.sociocharge.com/".$val2['image'];
                // $user_data[$key2]['icon'] = 'icon-16 icon-person';
                //  $user_data[$key2]['href'] = $link;//create absolute profile link
                $user[] = array(
                "id"=>$val2['id'], 
                "name"=>$val2['cust_name'], 
                "info"=>"",
                "avatar"=>"https://www.sociocharge.com/".$val2['image'],
                "icon"=>'icon-16 icon-person',
                "href"=>"/profile/".str_replace(" ","-",$val2['cust_name']."-".$val2['id'])
                );
            }
        } 
        $user_data = array_merge($vendor,$cause,$user);
       // var_dump($user_data);
        header('Content-Type: application/json');
        echo json_encode($user_data);
    }
?> 