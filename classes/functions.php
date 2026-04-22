<?php
$rsa = new RSACrypt();
class Redirect
{
    public function __construct($url = null)
    {
        if ($url) {
            echo '<script>location.href="' . $url . '";</script>';
        }
    }
}
function Anti_xss($data)
{
    // Fix &entity\n;
    $data = str_replace(array('&amp;', '&lt;', '&gt;'), array('&amp;amp;', '&amp;lt;', '&amp;gt;'), $data);
    $data = preg_replace('/(&#*\w+)[\x00-\x20]+;/u', '$1;', $data);
    $data = preg_replace('/(&#x*[0-9A-F]+);*/iu', '$1;', $data);
    $data = html_entity_decode($data, ENT_COMPAT, 'UTF-8');

    // Remove any attribute starting with "on" or xmlns
    $data = preg_replace('#(<[^>]+?[\x00-\x20"\'])(?:on|xmlns)[^>]*+>#iu', '$1>', $data);

    // Remove javascript: and vbscript: protocols
    $data = preg_replace('#([a-z]*)[\x00-\x20]*=[\x00-\x20]*([`\'"]*)[\x00-\x20]*j[\x00-\x20]*a[\x00-\x20]*v[\x00-\x20]*a[\x00-\x20]*s[\x00-\x20]*c[\x00-\x20]*r[\x00-\x20]*i[\x00-\x20]*p[\x00-\x20]*t[\x00-\x20]*:#iu', '$1=$2nojavascript...', $data);
    $data = preg_replace('#([a-z]*)[\x00-\x20]*=([\'"]*)[\x00-\x20]*v[\x00-\x20]*b[\x00-\x20]*s[\x00-\x20]*c[\x00-\x20]*r[\x00-\x20]*i[\x00-\x20]*p[\x00-\x20]*t[\x00-\x20]*:#iu', '$1=$2novbscript...', $data);
    $data = preg_replace('#([a-z]*)[\x00-\x20]*=([\'"]*)[\x00-\x20]*-moz-binding[\x00-\x20]*:#u', '$1=$2nomozbinding...', $data);

    // Only works in IE: <span style="width: expression(alert('Ping!'));"></span>
    $data = preg_replace('#(<[^>]+?)style[\x00-\x20]*=[\x00-\x20]*[`\'"]*.*?expression[\x00-\x20]*\([^>]*+>#i', '$1>', $data);
    $data = preg_replace('#(<[^>]+?)style[\x00-\x20]*=[\x00-\x20]*[`\'"]*.*?behaviour[\x00-\x20]*\([^>]*+>#i', '$1>', $data);
    $data = preg_replace('#(<[^>]+?)style[\x00-\x20]*=[\x00-\x20]*[`\'"]*.*?s[\x00-\x20]*c[\x00-\x20]*r[\x00-\x20]*i[\x00-\x20]*p[\x00-\x20]*t[\x00-\x20]*:*[^>]*+>#iu', '$1>', $data);

    // Remove namespaced elements (we do not need them)
    $data = preg_replace('#</*\w+:\w[^>]*+>#i', '', $data);
    $query_string = $_SERVER['QUERY_STRING'];
    $sql_injection = array(
        "union", "coockie", "concat", "alter", "exec", "shell", "wget", "**/", "/**", "0x3a", "null", "DR/**/OP/", "drop", "/*", "*/", "*", "--", ";", "||", "' #", "or 1=1", "'1'='1", "BUN", "S@BUN", "char", "OR%", "`", "[", "]",
        "<", ">", "++", "script", "1,1", "substring", "ascii", "sleep(", "insert", "between", "values", "truncate", "benchmark", "sql", "mysql", "%27", "%22", "(", ")", "<?", "<?php", "?>", "../", "/localhost", "127.0.0.1", "loopback", ":", "%0A",
        "%0D", "%3C", "%3E", "%00", "%2e%2e", "input_file", "execute", "mosconfig", "environ", "scanner", "path=.", "mod=.", "eval\(", "javascript:", "base64_", "boot.ini", "etc/passwd", "self/environ", "md5", "echo.*kae", "=%27$", "'", '"'
    );
    foreach ($sql_injection as $key) {
        if (strlen($query_string) > 255 or strpos(strtolower($query_string), strtolower($key)) !== false) {
            new Redirect("/");
        }
    }
    $data = addslashes(trim($data));
    do {
        // Remove really unwanted tags
        $old_data = $data;
        $data = preg_replace('#</*(?:applet|b(?:ase|gsound|link)|embed|frame(?:set)?|i(?:frame|layer)|l(?:ayer|ink)|meta|object|s(?:cript|tyle)|title|xml)[^>]*+>#i', '', $data);
    } while ($old_data !== $data);
    // we are done...
    return $data;
}
function format_cash($price)
{
    return str_replace(",", ".", number_format($price));
}
function custom_cal_days_in_month($month, $year)
{
    if ($month < 1 || $month > 12 || $year < 0) {
        return false;
    }
    $nextMonth = $month % 12 + 1;
    $nextYear = ($month == 12) ? $year + 1 : $year;
    $lastDayOfNextMonth = mktime(0, 0, 0, $nextMonth, 0, $nextYear);
    $numberOfDays = date('d', $lastDayOfNextMonth);

    return $numberOfDays;
}
function qr_bank($type, $stk, $accountname, $amount, $comment)
{
    if ($type == 'MOMO') {
        $result = 'data:image/png;base64,' . base64_encode(file_get_contents("https://chart.googleapis.com/chart?chs=500x500&cht=qr&chl=2|99|$stk|||0|0|$amount|$comment|transfer_myqr"));
    } else {
        $result = "https://api.vietqr.io/$type/$stk/$amount/$comment/qronly2.jpg?accountName=$accountname";
    }
    return $result;
}
function pagination_client($url, $start, $total, $kmess)
{
    $out[] = '<ul class="el-pager">';
    $neighbors = 2;
    if ($start >= $total) $start = max(0, $total - (($total % $kmess) == 0 ? $kmess : ($total % $kmess)));
    else $start = max(0, (int)$start - ((int)$start % (int)$kmess));
    $base_link = '<li class="number" onclick="location.href=\'' . strtr($url, array('%' => '%%')) . 'page=%d' . '\';">%s</li>';
    $out[] = $start == 0 ? '' : sprintf($base_link, $start / $kmess, '<button type="button" class="btn-prev is-first" disabled="" aria-label="Go to previous page" aria-disabled="true"><i class="el-icon"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1024 1024"><path fill="currentColor" d="M609.408 149.376 277.76 489.6a32 32 0 0 0 0 44.672l331.648 340.352a29.12 29.12 0 0 0 41.728 0 30.592 30.592 0 0 0 0-42.752L339.264 511.936l311.872-319.872a30.592 30.592 0 0 0 0-42.688 29.12 29.12 0 0 0-41.728 0z"></path></svg></i></button>');
    if ($start > $kmess * $neighbors) $out[] = sprintf($base_link, 1, '1');
    if ($start > $kmess * ($neighbors + 1)) $out[] = '<li class="more btn-quicknext el-icon">..</li>';
    for ($nCont = $neighbors; $nCont >= 1; $nCont--) if ($start >= $kmess * $nCont) {
        $tmpStart = $start - $kmess * $nCont;
        $out[] = sprintf($base_link, $tmpStart / $kmess + 1, $tmpStart / $kmess + 1);
    }
    $out[] = '<li class="number is-active">' . ($start / $kmess + 1) . '</li>';
    $tmpMaxPages = (int)(($total - 1) / $kmess) * $kmess;
    for ($nCont = 1; $nCont <= $neighbors; $nCont++) if ($start + $kmess * $nCont <= $tmpMaxPages) {
        $tmpStart = $start + $kmess * $nCont;
        $out[] = sprintf($base_link, $tmpStart / $kmess + 1, $tmpStart / $kmess + 1);
    }
    if ($start + $kmess * ($neighbors + 1) < $tmpMaxPages) $out[] = '<li class="more btn-quicknext el-icon">..</li>';
    if ($start + $kmess * $neighbors < $tmpMaxPages) $out[] = sprintf($base_link, $tmpMaxPages / $kmess + 1, $tmpMaxPages / $kmess + 1);
    if ($start + $kmess < $total) {
        $display_page = ($start + $kmess) > $total ? $total : ($start / $kmess + 2);
        $out[] = sprintf($base_link, $display_page, '<button type="button" class="btn-next is-last" aria-label="Go to next page" aria-disabled="false" fdprocessedid="o0omj"><i class="el-icon"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1024 1024"><path fill="currentColor" d="M340.864 149.312a30.592 30.592 0 0 0 0 42.752L652.736 512 340.864 831.872a30.592 30.592 0 0 0 0 42.752 29.12 29.12 0 0 0 41.728 0L714.24 534.336a32 32 0 0 0 0-44.672L382.592 149.376a29.12 29.12 0 0 0-41.728 0z"></path></svg></i></button>');
    }
    $out[] = '</ul>';
    return implode('', $out);
}

function pagination_account($url, $start, $total, $kmess)
{
    $out[] = '<ul class="el-pager">';
    $neighbors = 2;
    if ($start >= $total) $start = max(0, $total - (($total % $kmess) == 0 ? $kmess : ($total % $kmess)));
    else $start = max(0, (int)$start - ((int)$start % (int)$kmess));
    $base_link = '<li class="number" data-page=%d>%s</li>';
    $out[] = $start == 0 ? '' : sprintf($base_link, $start / $kmess, '<button type="button" class="btn-prev is-first" aria-label="Go to previous page" aria-disabled="true" fdprocessedid="702apg" disabled=""><i class="el-icon"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1024 1024">
    <path fill="currentColor" d="M609.408 149.376 277.76 489.6a32 32 0 0 0 0 44.672l331.648 340.352a29.12 29.12 0 0 0 41.728 0 30.592 30.592 0 0 0 0-42.752L339.264 511.936l311.872-319.872a30.592 30.592 0 0 0 0-42.688 29.12 29.12 0 0 0-41.728 0z"></path>
</svg></i></button>');
    if ($start > $kmess * $neighbors) $out[] = sprintf($base_link, 1, '1');
    if ($start > $kmess * ($neighbors + 1)) $out[] = '<li class="more btn-quicknext el-icon"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1024 1024">
        <path fill="currentColor" d="M176 416a112 112 0 1 1 0 224 112 112 0 0 1 0-224m336 0a112 112 0 1 1 0 224 112 112 0 0 1 0-224m336 0a112 112 0 1 1 0 224 112 112 0 0 1 0-224"></path>
    </svg></li>';
    for ($nCont = $neighbors; $nCont >= 1; $nCont--) if ($start >= $kmess * $nCont) {
        $tmpStart = $start - $kmess * $nCont;
        $out[] = sprintf($base_link, $tmpStart / $kmess + 1, $tmpStart / $kmess + 1);
    }
    $out[] = '<li class="is-active number">' . ($start / $kmess + 1) . '</li>';
    $tmpMaxPages = (int)(($total - 1) / $kmess) * $kmess;
    for ($nCont = 1; $nCont <= $neighbors; $nCont++) if ($start + $kmess * $nCont <= $tmpMaxPages) {
        $tmpStart = $start + $kmess * $nCont;
        $out[] = sprintf($base_link, $tmpStart / $kmess + 1, $tmpStart / $kmess + 1);
    }
    if ($start + $kmess * ($neighbors + 1) < $tmpMaxPages) $out[] = '<li class="number"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1024 1024">
        <path fill="currentColor" d="M176 416a112 112 0 1 1 0 224 112 112 0 0 1 0-224m336 0a112 112 0 1 1 0 224 112 112 0 0 1 0-224m336 0a112 112 0 1 1 0 224 112 112 0 0 1 0-224"></path>
    </svg></li>';
    if ($start + $kmess * $neighbors < $tmpMaxPages) $out[] = sprintf($base_link, $tmpMaxPages / $kmess + 1, $tmpMaxPages / $kmess + 1);
    if ($start + $kmess < $total) {
        $display_page = ($start + $kmess) > $total ? $total : ($start / $kmess + 2);
        $out[] = sprintf($base_link, $display_page, '<button type="button" class="btn-next is-last" aria-label="Go to next page" aria-disabled="false" fdprocessedid="4fbwq9"><i class="el-icon"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1024 1024">
        <path fill="currentColor" d="M340.864 149.312a30.592 30.592 0 0 0 0 42.752L652.736 512 340.864 831.872a30.592 30.592 0 0 0 0 42.752 29.12 29.12 0 0 0 41.728 0L714.24 534.336a32 32 0 0 0 0-44.672L382.592 149.376a29.12 29.12 0 0 0-41.728 0z"></path>
    </svg></i></button>');
    }
    $out[] = '</ul>';
    return implode('', $out);
}
function pagination($url, $start, $total, $kmess)
{
    $out[] = ' <div class="paging_simple_numbers"><ul class="pagination">';
    $neighbors = 2;
    if ($start >= $total) $start = max(0, $total - (($total % $kmess) == 0 ? $kmess : ($total % $kmess)));
    else $start = max(0, (int)$start - ((int)$start % (int)$kmess));
    $base_link = '<li class="paginate_button page-item previous "><a class="page-link" href="' . strtr($url, array('%' => '%%')) . 'page=%d' . '">%s</a></li>';
    $out[] = $start == 0 ? '' : sprintf($base_link, $start / $kmess, 'Previous');
    if ($start > $kmess * $neighbors) $out[] = sprintf($base_link, 1, '1');
    if ($start > $kmess * ($neighbors + 1)) $out[] = '<li class="paginate_button page-item previous disabled"><a class="page-link">...</a></li>';
    for ($nCont = $neighbors; $nCont >= 1; $nCont--) if ($start >= $kmess * $nCont) {
        $tmpStart = $start - $kmess * $nCont;
        $out[] = sprintf($base_link, $tmpStart / $kmess + 1, $tmpStart / $kmess + 1);
    }
    $out[] = '<li class="paginate_button page-item previous active"><a class="page-link">' . ($start / $kmess + 1) . '</a></li>';
    $tmpMaxPages = (int)(($total - 1) / $kmess) * $kmess;
    for ($nCont = 1; $nCont <= $neighbors; $nCont++) if ($start + $kmess * $nCont <= $tmpMaxPages) {
        $tmpStart = $start + $kmess * $nCont;
        $out[] = sprintf($base_link, $tmpStart / $kmess + 1, $tmpStart / $kmess + 1);
    }
    if ($start + $kmess * ($neighbors + 1) < $tmpMaxPages) $out[] = '<li class="paginate_button page-item previous disabled"><a class="page-link">...</a></li>';
    if ($start + $kmess * $neighbors < $tmpMaxPages) $out[] = sprintf($base_link, $tmpMaxPages / $kmess + 1, $tmpMaxPages / $kmess + 1);
    if ($start + $kmess < $total) {
        $display_page = ($start + $kmess) > $total ? $total : ($start / $kmess + 2);
        $out[] = sprintf($base_link, $display_page, 'Next');
    }
    $out[] = '</ul></div>';
    return implode('', $out);
}
function pagination2($url, $start, $total, $kmess)
{
    $out[] = ' <div class="paging_simple_numbers"><ul class="pagination">';
    $neighbors = 2;
    if ($start >= $total) $start = max(0, $total - (($total % $kmess) == 0 ? $kmess : ($total % $kmess)));
    else $start = max(0, (int)$start - ((int)$start % (int)$kmess));
    $base_link = '<li class="paginate_button page-item previous "><a class="page-link" href="' . strtr($url, array('%' => '%%')) . '%d' . '">%s</a></li>';
    $out[] = $start == 0 ? '' : sprintf($base_link, $start / $kmess, 'Previous');
    if ($start > $kmess * $neighbors) $out[] = sprintf($base_link, 1, '1');
    if ($start > $kmess * ($neighbors + 1)) $out[] = '<li class="paginate_button page-item previous disabled"><a class="page-link">...</a></li>';
    for ($nCont = $neighbors; $nCont >= 1; $nCont--) if ($start >= $kmess * $nCont) {
        $tmpStart = $start - $kmess * $nCont;
        $out[] = sprintf($base_link, $tmpStart / $kmess + 1, $tmpStart / $kmess + 1);
    }
    $out[] = '<li class="paginate_button page-item previous active"><a class="page-link">' . ($start / $kmess + 1) . '</a></li>';
    $tmpMaxPages = (int)(($total - 1) / $kmess) * $kmess;
    for ($nCont = 1; $nCont <= $neighbors; $nCont++) if ($start + $kmess * $nCont <= $tmpMaxPages) {
        $tmpStart = $start + $kmess * $nCont;
        $out[] = sprintf($base_link, $tmpStart / $kmess + 1, $tmpStart / $kmess + 1);
    }
    if ($start + $kmess * ($neighbors + 1) < $tmpMaxPages) $out[] = '<li class="paginate_button page-item previous disabled"><a class="page-link">...</a></li>';
    if ($start + $kmess * $neighbors < $tmpMaxPages) $out[] = sprintf($base_link, $tmpMaxPages / $kmess + 1, $tmpMaxPages / $kmess + 1);
    if ($start + $kmess < $total) {
        $display_page = ($start + $kmess) > $total ? $total : ($start / $kmess + 2);
        $out[] = sprintf($base_link, $display_page, 'Next');
    }
    $out[] = '</ul></div>';
    return implode('', $out);
}
function myip()
{
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        $ip = $_SERVER['HTTP_CLIENT_IP'];
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
    } else {
        $ip = $_SERVER['REMOTE_ADDR'];
    }
    return $ip;
}
function curl_get($url)
{
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $data = curl_exec($ch);

    curl_close($ch);
    return $data;
}
function check_email($data)
{
    if (preg_match('/^.+@.+$/', $data, $matches)) {
        return true;
    } else {
        return false;
    }
}
function gettime()
{
    return date('Y/m/d H:i:s', time());
}
function random($string, $int)
{
    return substr(str_shuffle($string), 0, $int);
}
function JsonMsg($status, $msg)
{
    return json_encode(array("status" => $status, "msg" => $msg));
}
function status_withdraw_orders($status)
{
    $statusMapping = [
        '2' => '<button class="el-button el-button--success el-button--small">Đã thanh toán</button>',
        '1' => '<button class="el-button el-button--primary el-button--small">Bị hủy</button>',
        '0' => '<button class="el-button el-button--warning el-button--small">Đang chờ</button>',
    ];
    return $statusMapping[$status] ?? '<span class="ant-tag css-eq3tly ant-tag-red">Khác</span>';
}
function status_withdraw_orders_admin($status)
{
    $statusMapping = [
        '2' => '<span class="badge bg-success rounded-lg text-white" style="background-color: #1A5D1A">Đã thanh toán</span>',
        '1' => '<span class="badge bg-danger rounded-lg text-white" style="background-color: #FF6666">Bị hủy</span>',
        '0' => '<span class="badge bg-warning rounded-lg" style="background-color: #FFC436">Đang chờ</span>',
    ];
    return $statusMapping[$status] ?? '<span class="ant-tag css-eq3tly ant-tag-red">Khác</span>';
}
function getDurationMappingValue($duration)
{
    $durationMapping = array(
        'monthly' => '1 Tháng',
        'twomonthly' => '2 Tháng',
        'quarterly' => '3 Tháng',
        'semi_annually' => '6 Tháng',
        'annually' => '1 Năm',
        'biennially' => '2 Năm',
        'triennially' => '3 Năm'
    );

    return isset($durationMapping[$duration]) ? $durationMapping[$duration] : '';
}
function isValidPassword($password)
{
    // Kiểm tra xem mật khẩu có chứa các ký tự cụ thể (#, &, /) hay không
    if (preg_match('/[#&\/]/', $password)) {
        return false; // Mật khẩu không hợp lệ
    }
    return true; // Mật khẩu hợp lệ
}

function encryptData($data)
{
    global $rsa;
    $rsa->setPrivateKey(realpath($_SERVER["DOCUMENT_ROOT"] . '/shopnew') . '/security/clientPrivate.pem');
    $rsa->setPublicKey(realpath($_SERVER["DOCUMENT_ROOT"] . '/shopnew') . '/security/serverPublic.pem');
    return $rsa->encryptWithPublicKey($data);
}
function decodecryptData($data)
{
    global $rsa;
    $rsa->setPrivateKey(realpath($_SERVER["DOCUMENT_ROOT"] . '/shopnew') . '/security/serverPrivate.pem');
    $rsa->setPublicKey(realpath($_SERVER["DOCUMENT_ROOT"] . '/shopnew') . '/security/clientPublic.pem');
    return $rsa->decryptWithPrivateKey($data);
}
function check_img($img)
{
    $filename = $_FILES[$img]['name'];
    $ext = explode(".", $filename);
    $ext = end($ext);
    $arr_type = ['jpg', 'jpeg', 'png', 'gif'];
    if (in_array($ext, $arr_type)) {
        return true;
    }
}
function parse_order_id($des, $memo)
{
    $re = '/' . $memo . '\d+/im';
    preg_match_all($re, $des, $matches, PREG_SET_ORDER, 0);
    if (count($matches) == 0)
        return null;
    $orderCode = $matches[0][0];
    $prefixLength = strlen($memo);
    $orderId = intval(substr($orderCode, $prefixLength));
    return $orderId;
}
function timeAgo($time_ago)
{
    $time_ago   = date("Y-m-d H:i:s", $time_ago);
    $time_ago   = strtotime($time_ago);
    $cur_time   = time();
    $time_elapsed   = $cur_time - $time_ago;
    $seconds    = $time_elapsed;
    $minutes    = round($time_elapsed / 60);
    $hours      = round($time_elapsed / 3600);
    $days       = round($time_elapsed / 86400);
    $weeks      = round($time_elapsed / 604800);
    $months     = round($time_elapsed / 2600640);
    $years      = round($time_elapsed / 31207680);
    // Seconds
    if ($seconds <= 60) {
        return "$seconds giây trước";
    }
    //Minutes
    else if ($minutes <= 60) {
        return "$minutes phút trước";
    }
    //Hours
    else if ($hours <= 24) {
        return "$hours tiếng trước";
    }
    //Days
    else if ($days <= 7) {
        if ($days == 1) {
            return "Hôm qua";
        } else {
            return "$days ngày trước";
        }
    }
    //Weeks
    else if ($weeks <= 4.3) {
        return "$weeks tuần trước";
    }
    //Months
    else if ($months <= 12) {
        return "$months tháng trước";
    }
    //Years
    else {
        return "$years năm trước";
    }
}
function create_slug($string)
{
    $search = array(
        '#(à|á|ạ|ả|ã|â|ầ|ấ|ậ|ẩ|ẫ|ă|ằ|ắ|ặ|ẳ|ẵ)#',
        '#(è|é|ẹ|ẻ|ẽ|ê|ề|ế|ệ|ể|ễ)#',
        '#(ì|í|ị|ỉ|ĩ)#',
        '#(ò|ó|ọ|ỏ|õ|ô|ồ|ố|ộ|ổ|ỗ|ơ|ờ|ớ|ợ|ở|ỡ)#',
        '#(ù|ú|ụ|ủ|ũ|ư|ừ|ứ|ự|ử|ữ)#',
        '#(ỳ|ý|ỵ|ỷ|ỹ)#',
        '#(đ)#',
        '#(À|Á|Ạ|Ả|Ã|Â|Ầ|Ấ|Ậ|Ẩ|Ẫ|Ă|Ằ|Ắ|Ặ|Ẳ|Ẵ)#',
        '#(È|É|Ẹ|Ẻ|Ẽ|Ê|Ề|Ế|Ệ|Ể|Ễ)#',
        '#(Ì|Í|Ị|Ỉ|Ĩ)#',
        '#(Ò|Ó|Ọ|Ỏ|Õ|Ô|Ồ|Ố|Ộ|Ổ|Ỗ|Ơ|Ờ|Ớ|Ợ|Ở|Ỡ)#',
        '#(Ù|Ú|Ụ|Ủ|Ũ|Ư|Ừ|Ứ|Ự|Ử|Ữ)#',
        '#(Ỳ|Ý|Ỵ|Ỷ|Ỹ)#',
        '#(Đ)#',
        "/[^a-zA-Z0-9\-\_]/",
    );
    $replace = array(
        'a',
        'e',
        'i',
        'o',
        'u',
        'y',
        'd',
        'A',
        'E',
        'I',
        'O',
        'U',
        'Y',
        'D',
        '-',
    );
    $string = preg_replace($search, $replace, $string);
    $string = preg_replace('/(-)+/', '-', $string);
    $string = strtolower($string);
    return $string;
}
function toslug($str)
{
    $str = trim(mb_strtolower($str));
    $str = preg_replace('/(à|á|ạ|ả|ã|â|ầ|ấ|ậ|ẩ|ẫ|ă|ằ|ắ|ặ|ẳ|ẵ)/', 'a', $str);
    $str = preg_replace('/(è|é|ẹ|ẻ|ẽ|ê|ề|ế|ệ|ể|ễ)/', 'e', $str);
    $str = preg_replace('/(ì|í|ị|ỉ|ĩ)/', 'i', $str);
    $str = preg_replace('/(ò|ó|ọ|ỏ|õ|ô|ồ|ố|ộ|ổ|ỗ|ơ|ờ|ớ|ợ|ở|ỡ)/', 'o', $str);
    $str = preg_replace('/(ù|ú|ụ|ủ|ũ|ư|ừ|ứ|ự|ử|ữ)/', 'u', $str);
    $str = preg_replace('/(ỳ|ý|ỵ|ỷ|ỹ)/', 'y', $str);
    $str = preg_replace('/(đ)/', 'd', $str);
    $str = preg_replace('/[^a-z0-9-\s]/', '', $str);
    $str = preg_replace('/([\s]+)/', '', $str);
    return $str;
}
function upload_multiple_file($name, $folder, $i = 0)
{
    $rand = rand(0, 99999999999999);
    $arr_type = ['jpg', 'jpeg', 'png', 'gif'];
    $destination_path = realpath($_SERVER["DOCUMENT_ROOT"] . '/shopnew');
    $path = $destination_path . '/upload/' . $folder . '/'; // patch lưu file
    if ($_FILES[$name]["error"][$i] == 0) {
        $arr = explode(".", $_FILES[$name]["name"][$i]);
        if (in_array(strtolower(end($arr)), $arr_type)) {
            @move_uploaded_file($_FILES[$name]["tmp_name"][$i], $path . md5($_FILES[$name]["name"][$i] . $rand) . "." . end($arr));
        }
        $image = "upload/$folder/" . md5($_FILES[$name]["name"][$i] . $rand) . "." . end($arr);
    }
    return $image;
}
function upload_file($name, $folder)
{ // upload file lên hệ thống
    $rand = rand(0, 99999999999999);
    $arr_type = ['jpg', 'jpeg', 'png', 'gif'];
    $destination_path = realpath($_SERVER["DOCUMENT_ROOT"] . '/shopnew');
    $path = $destination_path . '/upload/' . $folder . '/'; // patch lưu file
    if ($_FILES[$name]["error"] == 0) {
        $arr = explode(".", $_FILES[$name]["name"]);
        if (in_array(strtolower(end($arr)), $arr_type)) {
            @move_uploaded_file($_FILES[$name]["tmp_name"], $path . md5($_FILES[$name]["name"] . $rand) . "." . end($arr));
        }
        $image = "upload/$folder/" . md5($_FILES[$name]["name"] . $rand) . "." . end($arr);
    }
    return $image;
}
function update_file($name, $old_link, $folder)
{ // cập nhật lại link web
    $rand = rand(0, 99999999999999);
    $arr_type = ['jpg', 'jpeg', 'png', 'gif'];
    $destination_path = realpath($_SERVER["DOCUMENT_ROOT"] . '/shopnew');
    $path = $destination_path . '/upload/' . $folder . '/'; // patch lưu file
    if ($_FILES[$name]["error"] == 0) {
        $arr = explode(".", $_FILES[$name]["name"]);
        if (in_array(strtolower(end($arr)), $arr_type)) {
            @move_uploaded_file($_FILES[$name]["tmp_name"], $path . md5($_FILES[$name]["name"] . $rand) . "." . end($arr));
        }
        $image = "upload/$folder/" . md5($_FILES[$name]["name"] . $rand) . "." . end($arr);
    } else {
        $image = $old_link;
    }
    return $image;
}
function to_slug($str)
{
    $str = trim(mb_strtolower($str));
    $str = preg_replace('/(à|á|ạ|ả|ã|â|ầ|ấ|ậ|ẩ|ẫ|ă|ằ|ắ|ặ|ẳ|ẵ)/', 'a', $str);
    $str = preg_replace('/(è|é|ẹ|ẻ|ẽ|ê|ề|ế|ệ|ể|ễ)/', 'e', $str);
    $str = preg_replace('/(ì|í|ị|ỉ|ĩ)/', 'i', $str);
    $str = preg_replace('/(ò|ó|ọ|ỏ|õ|ô|ồ|ố|ộ|ổ|ỗ|ơ|ờ|ớ|ợ|ở|ỡ)/', 'o', $str);
    $str = preg_replace('/(ù|ú|ụ|ủ|ũ|ư|ừ|ứ|ự|ử|ữ)/', 'u', $str);
    $str = preg_replace('/(ỳ|ý|ỵ|ỷ|ỹ)/', 'y', $str);
    $str = preg_replace('/(đ)/', 'd', $str);
    $str = preg_replace('/[^a-z0-9-\s]/', '', $str);
    $str = preg_replace('/([\s]+)/', '-', $str);
    return $str;
}
function generate_csrf_token()
{
    if (!isset($_SESSION["csrf_token"])) {
        $_SESSION["csrf_token"] = base64_encode(openssl_random_pseudo_bytes(32));
    }
    return $_SESSION["csrf_token"];
}
function checkFormatCard($type, $seri, $pin)
{
    $seri = strlen($seri);
    $pin = strlen($pin);
    $data = [];
    if ($type == "Viettel" || $type == "viettel" || $type == "VT" || $type == "VIETTEL") {
        if ($seri != 11 && $seri != 14) {
            $data = ["status" => false, "msg" => "Độ dài seri không phù hợp"];
            return $data;
        }
        if ($pin != 13 && $pin != 15) {
            $data = ["status" => false, "msg" => "Độ dài mã thẻ không phù hợp"];
            return $data;
        }
    }
    if ($type == "Mobifone" || $type == "mobifone" || $type == "Mobi" || $type == "MOBIFONE") {
        if ($seri != 15) {
            $data = ["status" => false, "msg" => "Độ dài seri không phù hợp"];
            return $data;
        }
        if ($pin != 12) {
            $data = ["status" => false, "msg" => "Độ dài mã thẻ không phù hợp"];
            return $data;
        }
    }
    if ($type == "VNMB" || $type == "Vnmb" || $type == "VNM" || $type == "VNMOBI") {
        if ($seri != 16) {
            $data = ["status" => false, "msg" => "Độ dài seri không phù hợp"];
            return $data;
        }
        if ($pin != 12) {
            $data = ["status" => false, "msg" => "Độ dài mã thẻ không phù hợp"];
            return $data;
        }
    }
    if ($type == "Vinaphone" || $type == "vinaphone" || $type == "Vina" || $type == "VINAPHONE") {
        if ($seri != 14) {
            $data = ["status" => false, "msg" => "Độ dài seri không phù hợp"];
            return $data;
        }
        if ($pin != 14) {
            $data = ["status" => false, "msg" => "Độ dài mã thẻ không phù hợp"];
            return $data;
        }
    }
    if ($type == "Garena" || $type == "garena") {
        if ($seri != 9) {
            $data = ["status" => false, "msg" => "Độ dài seri không phù hợp"];
            return $data;
        }
        if ($pin != 16) {
            $data = ["status" => false, "msg" => "Độ dài mã thẻ không phù hợp"];
            return $data;
        }
    }
    if ($type == "Zing" || $type == "zing" || $type == "ZING") {
        if ($seri != 12) {
            $data = ["status" => false, "msg" => "Độ dài seri không phù hợp"];
            return $data;
        }
        if ($pin != 9) {
            $data = ["status" => false, "msg" => "Độ dài mã thẻ không phù hợp"];
            return $data;
        }
    }
    if ($type == "Vcoin" || $type == "VTC") {
        if ($seri != 12) {
            $data = ["status" => false, "msg" => "Độ dài seri không phù hợp"];
            return $data;
        }
        if ($pin != 12) {
            $data = ["status" => false, "msg" => "Độ dài mã thẻ không phù hợp"];
            return $data;
        }
    }
    $data = ["status" => true, "msg" => "Success"];
    return $data;
}
function display_service($status)
{
    $statusMapping = [
        'pending' => '<span class="ws-font-bold ws-text-red-600">Đang chờ</span>',
        'completed' => '<span class="ws-font-bold ws-text-green-600">Hoàn thành</span>',
        'cancelled' => '<span class="ws-font-bold ws-text-red-600">Đã hủy</span>',
        'cancelled_refund' => '<span class="ws-font-bold ws-text-red-600">Hủy đơn hoàn tiền</span>',
        'error_refund' => '<span class="ws-font-bold ws-text-red-600">Lỗi đơn hoàn tiền</span>',
        'progress' => '<span class="ws-font-bold ws-text-red-600">Đang chạy</span>',
        'partial' => '<span class="ws-font-bold ws-text-red-600">Chạy thiếu (Đã hoàn tiền)</span>',
        'processing' => '<span class="ws-font-bold ws-text-red-600">Đang xử lý</span>',
    ];
    return $statusMapping[$status] ?? '<span class="badge bg-warning">Khác</span>';
}
function display_service_admin($status)
{
    $statusMapping = [
        'pending' => '<span class="badge bg-warning">Đang chờ</span>',
        'completed' => '<span class="badge bg-success">Hoàn thành</span>',
        'cancelled' => '<span class="badge bg-danger">Đã hủy</span>',
        'cancelled_refund' => '<span class="badge bg-danger">Hủy đơn hoàn tiền</span>',
        'error_refund' => '<span class="badge bg-danger">Lỗi đơn hoàn tiền</span>',
        'cancelled' => '<span class="badge bg-danger">Đã hủy</span>',
        'progress' => '<span class="badge bg-warning">Đang chạy</span>',
        'partial' => '<span class="badge bg-danger">Chạy thiếu (Đã hoàn tiền)</span>',
        'processing' => '<span class="badge bg-warning">Đang xử lý</span>',
    ];
    return $statusMapping[$status] ?? '<span class="badge bg-warning">Khác</span>';
}
function display_card($status)
{
    $statusMapping = [
        'pending' => '<span class="ws-bg-orange-500 ws-px-2 ws-py-1 ws-rounded ws-text-white ws-font-semibold">Đang chờ xử lý</span>',
        'completed' => '<span class="ws-bg-red-500 ws-px-2 ws-py-1 ws-rounded ws-text-white ws-font-semibold">Thành công</span>',
        'error' => '<span class="ws-bg-red-500 ws-px-2 ws-py-1 ws-rounded ws-text-white ws-font-semibold">Thất bại</span>'
    ];
    return $statusMapping[$status] ?? '<span class="badge bg-warning">Khác</span>';
}
function rank_recharge($top)
{
    $statusMapping = [
        '1' => '/assets/svg/1.svg',
        '2' => '/assets/svg/2.svg',
        '3' => '/assets/svg/3.svg',
        '4' => '/assets/svg/4.svg',
        '5' => '/assets/svg/5.svg',
    ];
    return $statusMapping[$top] ?? '<span class="badge bg-warning">Khác</span>';
}
function status_withdraw($data)
{
    $statuses = array(
        '0' => '<span class="badge bg-info">Đang xử lý</span>',
        '2' => '<span class="badge bg-success">Đã thanh toán</span>',
        '1' => '<span class="badge bg-danger">Hủy</span>'
    );
    return isset($statuses[$data]) ? $statuses[$data] : '';
}
function getHourAndMinute($dateTimeString)
{
    // Tạo đối tượng DateTime
    $dateTime = new DateTime($dateTimeString);

    // Lấy giờ và phút
    $hour = $dateTime->format('H');
    $minute = $dateTime->format('i');

    // Trả về giờ và phút dưới dạng mảng
    return sprintf("%02d:%02d", $hour, $minute);
}
function getFlashSaleStatus($startDateTimeString, $endDateTimeString)
{
    // Lấy thời gian hiện tại
    $currentTime = time();

    // Chuyển đổi chuỗi ngày giờ thành dạng timestamp
    $startTime = strtotime($startDateTimeString);
    $endTime = strtotime($endDateTimeString);

    // So sánh thời gian hiện tại với thời gian bắt đầu và kết thúc của flash sale
    if ($currentTime < $startTime) {
        return array('status' => 1, 'msg' => "Sắp diễn ra");
    } elseif ($currentTime > $endTime) {
        return array('status' => 0, 'msg' => "Đã kết thúc");
    } else {
        return array('status' => 2, 'msg' => "Đang diễn ra");
    }
}


function convertToDateOnly($datetime_string)
{
    $datetime = new DateTime($datetime_string);
    return $datetime->format('Y-m-d H:i:s');
}
function canPlay($spinQuest) {
    $arr = isset($spinQuest['prizes']) ? $spinQuest['prizes'] : [];
    $arr = json_decode($arr,true);
    $totalPercent = 0;

    foreach ($arr as $item) {
        $totalPercent += isset($item['percent']) ? $item['percent'] : 0;
    }

    if ($totalPercent === 0) {
        return false;
    }

    return true;
}

function playGame($spinQuest) {
    $items = isset($spinQuest['prizes']) ? $spinQuest['prizes'] : [];
    $items = json_decode($items,true);
    $weightedItems = [];

    foreach ($items as $index => $item) {
        if ((int)$item['percent'] === 0) {
            continue;
        }

        for ($i = 0; $i < $item['percent']; $i++) {
            $weightedItems[] = $index;
        }
    }

    $randomIndex = $weightedItems[array_rand($weightedItems)] + 1;

    $location = null;
    switch ($randomIndex) {
        case 1:
            $location = 360;
            break;
        case 2:
            $location = 320;
            break;
        case 3:
            $location = 270;
            break;
        case 4:
            $location = 230;
            break;
        case 5:
            $location = 180;
            break;
        case 6:
            $location = 130;
            break;
        case 7:
            $location = 85;
            break;
        case 8:
            $location = 44;
            break;
        default:
            $location = null;
            break;
    }

    return [
        'data'     => isset($items[$randomIndex - 1]) ? $items[$randomIndex - 1] : null,
        'location' => $location
    ];
}
function tryGame($spinQuest) {
    $items = isset($spinQuest['prizes']) ? $spinQuest['prizes'] : [];
    $items = json_decode($items, true);

    if (empty($items)) {
        return [
            'data' => null,
            'location' => null
        ];
    }

    // Randomly select an index from the items
    $randomIndex = array_rand($items) + 1;

    $location = null;
    switch ($randomIndex) {
        case 1:
            $location = 360;
            break;
        case 2:
            $location = 320;
            break;
        case 3:
            $location = 270;
            break;
        case 4:
            $location = 230;
            break;
        case 5:
            $location = 180;
            break;
        case 6:
            $location = 130;
            break;
        case 7:
            $location = 85;
            break;
        case 8:
            $location = 44;
            break;
        default:
            $location = null;
            break;
    }

    return [
        'data'     => isset($items[$randomIndex - 1]) ? $items[$randomIndex - 1] : null,
        'location' => $location
    ];
}
function obfuscateUsername($username) {
    // Lấy ba ký tự cuối
    $lastThree = mb_substr($username, -3);
    // Lấy ba ký tự đầu
    $firstThree = mb_substr($username, 0, 3);
    
    // Tạo chuỗi ẩn với định dạng ***acbc**
    return '***' . $firstThree . $lastThree . '**';
}
function isValidPhoneNumber($phone) {
    // Biểu thức chính quy kiểm tra số điện thoại Việt Nam
    $pattern = '/^(?:\+84|0)(3[2-9]|5[6|8|9]|7[0|6-9]|8[1-5]|9[0-9])[0-9]{7}$/';

    return preg_match($pattern, $phone);
}