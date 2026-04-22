<?php
require_once(realpath($_SERVER["DOCUMENT_ROOT"] . '/shopnew') .'/libs/init.php');
$column = array('id' ,'id', 'type_category', 'username_post', 'money', 'sale','status' , 'created_at');
$start = Anti_xss($_POST['start']);
$length = Anti_xss($_POST['length']);
$username = Anti_xss($_POST['username']);
$type = Anti_xss($_POST['type']);
    if(!@$user){
        die(JsonMsg('error','Bạn chưa đăng nhập'));
    }elseif($data_user['level'] != 'admin'){
        die(JsonMsg('error','Bạn không có quyền truy cập trang này'));
    }else{
       
        $sql_type = '';
        $sql_username = '';

        if($type != ''){ // lọc loại tài khoản
            $sql_type = "AND `type_category` = '{$type}'";
        }

        if($username != ''){ // lọc người đăng
            $sql_username = "AND `username_post` = '{$username}'";
        }

        if(isset($_POST['order'])){ // lọc theo thứ tự
            $orderby = 'ORDER BY `'.$column[$_POST['order']['0']['column']].'` '.$_POST['order']['0']['dir'].'';
        }else{
            $orderby = "ORDER BY `id` DESC";
        }
        $data = [];
        // lấy giá trị name ở bộ lọc
        $sql_query = "SELECT * FROM `accounts` WHERE `type_category` = '{$type}'";
        $query = $db->get_row($sql_query);
        if(!$query){
            $output = array(
                "draw" => intval($_POST["draw"]),
                "recordsTotal" => 0,
                "recordsFiltered" => 0,
                "data" =>  $data,
            );
            die(json_encode($output));
        }
        
        $detail_query = json_decode($query['detail'], true); // lấy detail
        $arr_query = $detail_query['data']; // lấy data trong detail
        $i = 0;
        $sql = []; // Khởi tạo biến $sql là một mảng trống

        for ($a = 0; $a < count($arr_query); $a++) {
            if ($arr_query[$a]['type'] != 'password') {
                $arr_name = $arr_query[$a]['name']; // lấy giá trị từ bên ngoại
                $id = $arr_query[$a]['id'];
                
                if (isset($_POST['data'][$i]['value']) && is_string($_POST['data'][$i]['value'])) {
                    $arr_value = Anti_xss($_POST['data'][$i]['value']);
                    $sql[] = "AND JSON_UNQUOTE(JSON_EXTRACT(JSON_EXTRACT(`detail`, '$.data[$id]'), '$.$arr_name')) = '{$arr_value}'"; // câu lệnh lọc giá trị array đa mảng
                }
                $i += 1;
            }
        }
       
        $implode = implode("", $sql);
        foreach($db->get_list("SELECT * FROM `accounts` WHERE `id` != '0' $sql_type $sql_username $implode $orderby LIMIT $start, $length") as $info){
            $query_product = $db->get_row("SELECT * FROM `subcategory` WHERE `type_category` = '{$info['type_category']}'");
            $detail_product = json_decode($query_product['detail'], true);
            $arr_img = json_decode($info['image'], true); 
            $detail = json_decode($info['detail'], true);
            $arr_detail = $detail['data'];
            if($info['status'] == 'on'){
                $status = 'Chưa bán';
            }elseif($info['status'] == 'off'){
                $status = 'Đã bán';
            }
            $json = array();
            $json[] = '<input type="checkbox" data-id="'.$info['id'].'" name="checkbox"
                                            class="form-check-input" value="'.$info['id'].'" />';
            $json[] = $info['id'];
            $json[] = $info['type'] == 'ACCOUNT' ? '<img width="100px" src="'.DOMAIN.'/'.$arr_img[0].'">':'<img width="100px" src="'.DOMAIN.'/'.$detail_product['thumb'].'">';
            $json[] = $info['username_post'];
            $json[] = decodecryptData($arr_detail[0]['value']);
            $json[] = number_format($info['money']);
            $json[] = ''.$info['sale'].'%';
            $json[] = $status;
            $json[] = '<a class="btn btn-info btn-sm" href="/cpanel/account/edit/'.$info['id'].'" target="_blank"><i class="fa fa-pen"></i></a>';
            $json[] = '<button type="button" class="btn btn-danger btn-sm" onclick="confirmAction('.$info['id'].')"><i class="fa fa-trash"></i></button>';
            $json[] = date('H:i d-m-Y',$info['created_at']);
            $data[] = $json;
        }
        $output = array(
            "draw" => intval($_POST["draw"]),
            "recordsTotal" => $db->num_rows("SELECT * FROM `accounts` WHERE `type_category` = '{$type}'"),
            "recordsFiltered" => $db->num_rows("SELECT * FROM `accounts` WHERE `id` != '0' $sql_type $sql_username $implode"),
            "data" =>  $data,
        );
        die(json_encode($output));
    }