<?php
// Require cÃ¡c thÆ° viá»‡n PHP
$root = dirname(__DIR__);
require_once $root . '/config.php';
require_once $root . '/classes/db.php'; // Database
require_once $root . '/classes/session.php'; // Session
require_once $root . '/classes/classdb.php'; // Session
require_once $root . '/classes/RSACrypt.php'; // Function co b?n
require_once $root . '/classes/functions.php'; // Function co b?n
require_once $root . '/version.php';

error_reporting(0);
$db = new DB();
$scheme = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? ($_SERVER['SERVER_NAME'] ?? 'localhost');
$base_url = $scheme . '://' . $host;
$script_name = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
$script_parts = explode('/', trim($script_name, '/'));
$app_base_path = (!empty($script_parts[0])) ? '/' . $script_parts[0] : '/shopnew';
define('APP_BASE_PATH', $app_base_path);
define('DOMAIN', $base_url . APP_BASE_PATH);
define('GOOGLE_APP_ID', $db->site('google_app_id'));
define('GOOGLE_APP_SECRET', $db->site('google_app_secret'));
define('GOOGLE_APP_CALLBACK_URL', DOMAIN . '/login/google');

function rewrite_shop_paths($buffer)
{
    if ($buffer === '' || strpos($buffer, '<') === false) {
        return $buffer;
    }

    $prefix = rtrim(APP_BASE_PATH, '/');
    if ($prefix === '') {
        return $buffer;
    }
    $prefix_trimmed = ltrim($prefix, '/');

    $prepend_prefix = static function ($path) use ($prefix, $prefix_trimmed) {
        if ($path === '') {
            return $prefix . '/';
        }
        if ($path[0] === '/') {
            return '/' . $path;
        }
        if ($path === $prefix_trimmed || str_starts_with($path, $prefix_trimmed . '/')) {
            return '/' . $path;
        }
        return $prefix . '/' . $path;
    };

    $buffer = preg_replace_callback(
        '/(["\'])\/([^"\']*)\1/',
        static function ($m) use ($prepend_prefix) {
            return $m[1] . $prepend_prefix($m[2]) . $m[1];
        },
        $buffer
    );

    $buffer = preg_replace_callback(
        '#url\((["\']?)\/([^\)"\']+)\1\)#',
        static function ($m) use ($prepend_prefix) {
            return 'url(' . $m[1] . $prepend_prefix($m[2]) . $m[1] . ')';
        },
        $buffer
    );

    return $buffer;
}

$request_uri = $_SERVER['REQUEST_URI'] ?? '';
$is_api_request = preg_match('#/(model|models|api|cron)/#', $request_uri) === 1
    || strpos($request_uri, '/libs/mails/notification') !== false
    || strpos($request_uri, '/action/update') !== false;
if (!$is_api_request) {
    ob_start('rewrite_shop_paths');
}
$date = date('Y/m/d H:i:s', time());
$list_api_stc = [
    'MBBANK' => 'https://api.sieuthicode.net/historyapimbbankv2',
    'BIDV' => 'https://api.sieuthicode.net/historyapibidvv2',
    'VCB' => 'https://api.sieuthicode.net/historyapivcbv2',
    'VIETTIN' => 'https://api.sieuthicode.net/historyapiviettinv2',
    'ACB' => 'https://api.sieuthicode.net/historyapiacbv2',
    'VIETTEL' => 'https://api.sieuthicode.net/historyapiviettelv2',
];
$config_listbank = [
    'THESIEURE'      => 'VÃ­ THESIEURE.COM',
    'MOMO'      => 'VÃ­ Ä‘iá»‡n tá»­ MOMO',
    'Zalo Pay'      => 'VÃ­ Ä‘iá»‡n tá»­ Zalo Pay',
    'VietinBank' => 'NgÃ¢n hÃ ng TMCP CÃ´ng thÆ°Æ¡ng Viá»‡t Nam VietinBank',
    'Vietcombank' => 'NgÃ¢n haÌ€ng TMCP NgoaÌ£i ThÆ°Æ¡ng ViÃªÌ£t Nam Vietcombank',
    'BIDV' => 'NgÃ¢n hÃ ng TMCP Äáº§u tÆ° vÃ  PhÃ¡t triá»ƒn Viá»‡t Nam BIDV',
    'Agribank' => 'NgÃ¢n hÃ ng NÃ´ng nghiá»‡p vÃ  PhÃ¡t triá»ƒn NÃ´ng thÃ´n Viá»‡t Nam Agribank',
    'OCB' => 'NgÃ¢n hÃ ng TMCP PhÆ°Æ¡ng ÄÃ´ng OCB',
    'MBBank' => 'NgÃ¢n hÃ ng TMCP QuÃ¢n Ä‘á»™i MBBank',
    'Techcombank' => 'NgÃ¢n hÃ ng TMCP Ká»¹ thÆ°Æ¡ng Viá»‡t Nam Techcombank',
    'ACB' => 'NgÃ¢n hÃ ng TMCP Ã ChÃ¢u ACB',
    'VPBank' => 'NgÃ¢n hÃ ng TMCP Viá»‡t Nam Thá»‹nh VÆ°á»£ng VPBank',
    'TPBank' => 'NgÃ¢n hÃ ng TMCP TiÃªn Phong TPBank',
    'Sacombank' => 'NgÃ¢n hÃ ng TMCP SÃ i GÃ²n ThÆ°Æ¡ng TÃ­n Sacombank',
    'HDBank' => 'NgÃ¢n hÃ ng TMCP PhÃ¡t triá»ƒn ThÃ nh phá»‘ Há»“ ChÃ­ Minh HDBank',
    'VietCapitalBank' => 'NgÃ¢n haÌ€ng TMCP BaÌ‰n ViÃªÌ£t VietCapitalBank',
    'SCB' => 'NgÃ¢n hÃ ng TMCP SÃ i GÃ²n SCB',
    'VIB' => 'NgÃ¢n haÌ€ng TMCP Quá»‘c táº¿ Viá»‡t Nam VIB',
    'SHB' => 'NgÃ¢n hÃ ng TMCP SÃ i GÃ²n - HÃ  Ná»™i SHB',
    'Eximbank' => 'NgÃ¢n hÃ ng TMCP Xuáº¥t Nháº­p kháº©u Viá»‡t Nam Eximbank',
    'MSB' => 'NgÃ¢n haÌ€ng TMCP HaÌ€ng HaÌ‰i MSB',
    'CAKE' => 'TMCP Viá»‡t Nam Thá»‹nh VÆ°á»£ng - NgÃ¢n hÃ ng sá»‘ CAKE by VPBank CAKE',
    'Ubank' => 'TMCP Viá»‡t Nam Thá»‹nh VÆ°á»£ng - NgÃ¢n hÃ ng sá»‘ Ubank by VPBank Ubank',
    'SaigonBank' => 'NgÃ¢n hÃ ng TMCP SÃ i GÃ²n CÃ´ng ThÆ°Æ¡ng SaigonBank',
    'BacABank' => 'NgÃ¢n hÃ ng TMCP Báº¯c Ã BacABank',
    'PVcomBank' => 'NgÃ¢n haÌ€ng TMCP ÄaÌ£i ChuÌng ViÃªÌ£t Nam PVcomBank',
    'Oceanbank' => 'NgÃ¢n hÃ ng ThÆ°Æ¡ng máº¡i TNHH MTV Äáº¡i DÆ°Æ¡ng Oceanbank',
    'NCB' => 'NgÃ¢n hÃ ng TMCP Quá»‘c DÃ¢n NCB',
    'ShinhanBank' => 'NgÃ¢n hÃ ng TNHH MTV Shinhan Viá»‡t Nam ShinhanBank',
    'ABBANK' => 'NgÃ¢n hÃ ng TMCP An BÃ¬nh ABBANK',
    'VietABank' => 'NgÃ¢n hÃ ng TMCP Viá»‡t Ã VietABank',
    'NamABank' => 'NgÃ¢n hÃ ng TMCP Nam Ã NamABank',
    'PGBank' => 'NgÃ¢n hÃ ng TMCP XÄƒng dáº§u Petrolimex PGBank',
    'VietBank' => 'NgÃ¢n hÃ ng TMCP Viá»‡t Nam ThÆ°Æ¡ng TÃ­n VietBank',
    'BaoVietBank' => 'NgÃ¢n hÃ ng TMCP Báº£o Viá»‡t BaoVietBank',
    'SeABank' => 'NgÃ¢n haÌ€ng TMCP ÄÃ´ng Nam AÌ SeABank',
    'COOPBANK' => 'NgÃ¢n hÃ ng Há»£p tÃ¡c xÃ£ Viá»‡t Nam COOPBANK',
    'LienVietPostBank' => 'NgÃ¢n hÃ ng TMCP BÆ°u Äiá»‡n LiÃªn Viá»‡t LienVietPostBank',
    'KienLongBank' => 'NgÃ¢n hÃ ng TMCP KiÃªn Long KienLongBank',
    'KBank' => 'NgÃ¢n hÃ ng Äáº¡i chÃºng TNHH Kasikornbank KBank',
    'GPBank' => 'NgÃ¢n hÃ ng ThÆ°Æ¡ng máº¡i TNHH MTV Dáº§u KhÃ­ ToÃ n Cáº§u GPBank',
    'CBBank' => 'NgÃ¢n hÃ ng ThÆ°Æ¡ng máº¡i TNHH MTV XÃ¢y dá»±ng Viá»‡t Nam CBBank',
    'CIMB' => 'NgÃ¢n hÃ ng TNHH MTV CIMB Viá»‡t Nam CIMB',
    'DBSBank' => 'DBS Bank Ltd - Chi nhÃ¡nh ThÃ nh phá»‘ Há»“ ChÃ­ Minh DBSBank',
    'DongABank' => 'NgÃ¢n hÃ ng TMCP ÄÃ´ng Ã DongABank',
    'KookminHCM' => 'NgÃ¢n hÃ ng Kookmin - Chi nhÃ¡nh ThÃ nh phá»‘ Há»“ ChÃ­ Minh KookminHCM',
    'KookminHN' => 'NgÃ¢n hÃ ng Kookmin - Chi nhÃ¡nh HÃ  Ná»™i KookminHN',
    'Woori' => 'NgÃ¢n hÃ ng TNHH MTV Woori Viá»‡t Nam Woori',
    'VRB' => 'NgÃ¢n hÃ ng LiÃªn doanh Viá»‡t - Nga VRB',
    'StandardChartered' => 'NgÃ¢n hÃ ng TNHH MTV Standard Chartered Bank Viá»‡t Nam StandardChartered',
    'HongLeong' => 'NgÃ¢n hÃ ng TNHH MTV Hong Leong Viá»‡t Nam HongLeong',
    'HSBC' => 'NgÃ¢n hÃ ng TNHH MTV HSBC (Viá»‡t Nam) HSBC',
    'IBKHN' => 'NgÃ¢n haÌ€ng CÃ´ng nghiÃªÌ£p HaÌ€n QuÃ´Ìc - Chi nhaÌnh HaÌ€ NÃ´Ì£i IBKHN',
    'IBKHCM' => 'NgÃ¢n haÌ€ng CÃ´ng nghiÃªÌ£p HaÌ€n QuÃ´Ìc - Chi nhaÌnh TP. HÃ´Ì€ ChiÌ Minh IBKHCM',
    'IndovinaBank' => 'NgÃ¢n hÃ ng TNHH Indovina IndovinaBank',
    'Nonghyup' => 'NgÃ¢n hÃ ng Nonghyup - Chi nhÃ¡nh HÃ  Ná»™i Nonghyup',
    'UnitedOverseas' => 'NgÃ¢n hÃ ng United Overseas - Chi nhÃ¡nh TP. Há»“ ChÃ­ Minh UnitedOverseas',
    'PublicBank' => 'NgÃ¢n hÃ ng TNHH MTV Public Viá»‡t Nam PublicBank',
    'Kasikorn Bank' => 'Kasikorn Bank',
    'Siam Commercial Bank'  => 'Siam Commercial Bank',
    'Bank of Ayudthya'  => 'Bank of Ayudthya',
    'Krungthai Bank'    => 'Krungthai Bank',
    'Bangkok Bank'      => 'Bangkok Bank',
    'ICICI Bank'        => 'ICICI Bank',
    'HDFC Bank'         => 'HDFC Bank',
    'State Bank of India'   => 'State Bank of India',
    'ABA Bank'     => 'ABA Bank Cambodia',
    'Wing Bank' => 'Wing Bank',
    'Maybank'   => 'Maybank',
    'CIMB Clicks Malaysia' => 'CIMB Clicks Malaysia',
    'United Bank for Africa (UBA)'  => 'United Bank for Africa (UBA)',
    'Wise.com'  => 'Wise.com',
    'Binance'   => 'Binance',
    'Bitcoin'   => 'Bitcoin',
    'USDT'      => 'USDT',
    'Payoneer'  => 'Payoneer',
    'AlgÃ©rie Poste' => 'AlgÃ©rie Poste',
    'Paysera'       => 'Paysera',
    'Mercado Pago'  => 'Mercado Pago',
    'Banco Inter'   => 'Banco Inter'
    
];
$arrContextOptions=array(
    "ssl"=>array(
        "verify_peer"=>false,
        "verify_peer_name"=>false,
    ),
); 
//táº¡o session
$session = new Session();
$session->start();
// Kiá»ƒm tra session
if ($session->get() != '') {
    $user = $session->get();
} else {
    $user = '';
}
$onlineUsers = [];
if ($user) {
    // Láº¥y dá»¯ liá»‡u tÃ i khoáº£n
    $sql_get_data_user = "SELECT * FROM `users` WHERE `username` = '{$user}'";
    if ($db->num_rows($sql_get_data_user)) {
        $data_user = $db->get_row($sql_get_data_user);
        if (empty($data_user)) {
            $data_user = "";
        } else {
            $data_user = $data_user;
        }
    }
}
