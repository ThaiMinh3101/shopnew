<?php

// Main settings
$dwcSetting = [
    'compress'         => true,
    'cache-folder'     => false,
    'minify-css-files' => true,
    'minify-js-files'  => true,
];

// MIME type settings
$dwcMimeType = [
    'css' => 'text/css',
    'js'  => 'text/javascript'
];

// JS and CSS file headers settings
$dwcHeaders = [
    'expire'        => (24 * 60 * 60) * 7, // 7 days in seconds
    'cache-control' => 'must-revalidate',
    'vary'          => 'Accept-Encoding'
];

// Check if cache folder setting is set to 'AUTO'
$cacheDir = ($dwcSetting['cache-folder'] == 'AUTO') ? dirname(__FILE__) . '/dwccache' : $dwcSetting['cache-folder'];

// Check debug mode and clear cache
if (!empty($_GET['dwc-debug']) && isset($_GET['dwc-debug'])) {
    $dwcSetting['compress'] = ($_GET['dwc-debug'] == true) ? false : true;
}

// Clear cache if requested
if (!empty($_GET['dwc-clear-cache']) && isset($_GET['dwc-clear-cache'])) {
    if ($_GET['dwc-clear-cache'] == true) {
        $dwcSetting['compress'] = false;
        if (is_dir($cacheDir)) {
            dwcDeleteDir($cacheDir);
        }
    }
}

// Create necessary cache directories
createCacheDirectories($cacheDir);

// Process CSS and JS files
processFiles();

// Function to create necessary cache directories
function createCacheDirectories($cacheDir)
{
    $subDirs = ['js', 'css'];
    foreach ($subDirs as $dir) {
        $subDirPath = $cacheDir . '/' . $dir;
        if (!is_dir($subDirPath)) {
            mkdir($subDirPath, 0777, true) or die('Unable to create cache folder: ' . $dir);
        }
    }
}

// Process CSS and JS files
function processFiles()
{
    global $cacheDir;

    if (preg_match('/.css/', $_SERVER['QUERY_STRING']) && $GLOBALS['dwcSetting']['minify-css-files']) {
        createAndCompressFile($_SERVER['QUERY_STRING'], 'css');
    }

    if (preg_match('/.js/', $_SERVER['QUERY_STRING']) && $GLOBALS['dwcSetting']['minify-js-files']) {
        createAndCompressFile($_SERVER['QUERY_STRING'], 'js');
    }
}

// Function to create and compress CSS/JS files
function createAndCompressFile($queryString, $fileType)
{
    global $cacheDir, $dwcMimeType;

    $content = @file_get_contents(explode('?', urldecode($queryString))[0]);
    if ($content === false) {
        header("content-type: {$dwcMimeType[$fileType]}; charset: UTF-8");
        $content = ($fileType === 'css') ? '*{ background:red;}.body{background:red;}' : 'alert("DWC: Sorry, On the fly minification of JavaScript FILES will not work on your script, Please disable it. Rest all will work fine")';
        echo $content;
        exit();
    }

    $cache = new DwcCache("$cacheDir/$fileType");
    $md = md5($content);

    $data = $cache->get($md);
    if ($data === false) {
        $compressFunction = ($fileType === 'css') ? 'compressCSS' : 'compressJS';
        $data = $compressFunction($content);
        $cache->set($md, $data);
    }

    compressOutput($data, $dwcMimeType[$fileType], $cache->getTime($md));
}

// Function to compress CSS
function compressCSS($str)
{
    $str = preg_replace('!/\*.*?\*/!s', '', $str);
    $str = preg_replace('/\s*([{}|:;,])\s+/', '$1', $str);
    $str = preg_replace('/\s\s+(.*)/', '$1', $str);
    $str = str_replace(';}', '}', $str);
    return trim($str);
}

// Function to compress JS
function compressJS($js)
{
    $comp = new CompJS($js);
    return trim($comp->compressor_function($js));
}

// Function to compress output
function compressOutput($data, $mime, $timestamp)
{
    global $dwcHeaders;

    $expire = "expires: " . gmdate("D, d M Y H:i:s", time() + $dwcHeaders['expire']) . " GMT";

    ob_start("ob_gzhandler");
    header("content-type: {$mime}; charset: UTF-8");
    header("cache-control: {$dwcHeaders['cache-control']}");
    header($expire);
    header("Vary: {$dwcHeaders['vary']}");
    header('Last-Modified: ' . gmdate('D, d M Y H:i:s', $timestamp) . ' GMT');

    echo $data;
}

// Additional functions to handle cache and compression
class DwcCache
{
    protected $dir;

    function __construct($dir)
    {
        $this->dir = $dir;
    }

    public function get($key)
    {
        if (!is_dir($this->dir)) {
            return false;
        }

        $cache_path = $this->_name($key);

        if (!@file_exists($cache_path)) {
            return false;
        }

        if (!$fp = @fopen($cache_path, 'rb')) {
            return false;
        }

        flock($fp, LOCK_SH);

        if (filesize($cache_path) > 0) {
            $cache = unserialize(fread($fp, filesize($cache_path)));
        } else {
            $cache = null;
        }

        flock($fp, LOCK_UN);
        fclose($fp);

        return $cache;
    }

    private function _name($key)
    {
        return sprintf("%s/%s", $this->dir, sha1($key));
    }

    public function getTime($key)
    {
        $cache_path = $this->_name($key);
        return filemtime($cache_path);
    }

    public function set($key, $data)
    {
        if (!is_dir($this->dir) or !is_writable($this->dir)) {
            return false;
        }

        $cache_path = $this->_name($key);

        if (!$fp = fopen($cache_path, 'wb')) {
            return false;
        }

        if (flock($fp, LOCK_EX)) {
            fwrite($fp, serialize($data));
            flock($fp, LOCK_UN);
        } else {
            return false;
        }
        fclose($fp);
        @chmod($cache_path, 0777);
        return true;
    }
}


class CompJS
{
    const LF = 10;
    const SP = 32;
    const KPA = 1;
    const DEA = 2;
    const DEAB = 3;

    protected $a = '';
    protected $b = '';
    protected $inp = '';
    protected $inpI = 0;
    protected $inpL = 0;
    protected $la = null;
    protected $op = '';

    public function __construct($input)
    {
        $this->inp = str_replace("\r\n", "\n", $input);
        $this->inpL = strlen($this->inp);
    }

    function compressor_function($js)
    {
        $jsmin = new CompJS($js);
        return $jsmin->min();
    }

    protected function min()
    {
        if (0 == strncmp($this->pk(), "\xef", 1)) {
            $this->put();
            $this->put();
            $this->put();
        }

        $this->a = "\n";
        $this->act(self::DEAB);

        while ($this->a !== null) {
            switch ($this->a) {
                case ' ':
                    if ($this->isAN($this->b)) {
                        $this->act(self::KPA);
                    } else {
                        $this->act(self::DEA);
                    }
                    break;

                case "\n":
                    switch ($this->b) {
                        case '{':
                        case '[':
                        case '(':
                        case '+':
                        case '-':
                        case '!':
                        case '~':
                            $this->act(self::KPA);
                            break;

                        case ' ':
                            $this->act(self::DEAB);
                            break;

                        default:
                            if ($this->isAN($this->b)) {
                                $this->act(self::KPA);
                            } else {
                                $this->act(self::DEA);
                            }
                    }
                    break;

                default:
                    switch ($this->b) {
                        case ' ':
                            if ($this->isAN($this->a)) {
                                $this->act(self::KPA);
                                break;
                            }

                            $this->act(self::DEAB);
                            break;

                        case "\n":
                            switch ($this->a) {
                                case '}':
                                case ']':
                                case ')':
                                case '+':
                                case '-':
                                case '"':
                                case "'":
                                    $this->act(self::KPA);
                                    break;

                                default:
                                    if ($this->isAN($this->a)) {
                                        $this->act(self::KPA);
                                    } else {
                                        $this->act(self::DEAB);
                                    }
                            }
                            break;

                        default:
                            $this->act(self::KPA);
                            break;
                    }
            }
        }

        return $this->op;
    }

    protected function pk()
    {
        $this->la = $this->put();
        return $this->la;
    }

    protected function put()
    {
        $c = $this->la;
        $this->la = null;

        if ($c === null) {
            if ($this->inpI < $this->inpL) {
                $c = substr($this->inp, $this->inpI, 1);
                $this->inpI += 1;
            } else {
                $c = null;
            }
        }

        if ($c === "\r") {
            return "\n";
        }

        if ($c === null || $c === "\n" || ord($c) >= self::SP) {
            return $c;
        }

        return ' ';
    }

    protected function act($command)
    {
        switch ($command) {
            case self::KPA:
                $this->op .= $this->a;

            case self::DEA:
                $this->a = $this->b;

                if ($this->a === "'" || $this->a === '"') {
                    for (;;) {
                        $this->op .= $this->a;
                        $this->a = $this->put();

                        if ($this->a === $this->b) {
                            break;
                        }

                        if (ord($this->a) <= self::LF) {
                            throw new CompJSException('Unterminated string literal.');
                        }

                        if ($this->a === '\\') {
                            $this->op .= $this->a;
                            $this->a = $this->put();
                        }
                    }
                }

            case self::DEAB:
                $this->b = $this->nt();

                if (
                    $this->b === '/' && (
                        $this->a === '(' || $this->a === ',' || $this->a === '=' ||
                        $this->a === ':' || $this->a === '[' || $this->a === '!' ||
                        $this->a === '&' || $this->a === '|' || $this->a === '?' ||
                        $this->a === '{' || $this->a === '}' || $this->a === ';' ||
                        $this->a === "\n")
                ) {

                    $this->op .= $this->a . $this->b;

                    for (;;) {
                        $this->a = $this->put();

                        if ($this->a === '[') {
                            for (;;) {
                                $this->op .= $this->a;
                                $this->a = $this->put();

                                if ($this->a === ']') {
                                    break;
                                } elseif ($this->a === '\\') {
                                    $this->op .= $this->a;
                                    $this->a = $this->put();
                                } elseif (ord($this->a) <= self::LF) {
                                    throw new CompJSException('Regex literal.');
                                }
                            }
                        } elseif ($this->a === '/') {
                            break;
                        } elseif ($this->a === '\\') {
                            $this->op .= $this->a;
                            $this->a = $this->put();
                        } elseif (ord($this->a) <= self::LF) {
                            throw new CompJSException('Regex literal.');
                        }

                        $this->op .= $this->a;
                    }

                    $this->b = $this->nt();
                }
        }
    }

    protected function nt()
    {
        $c = $this->put();

        if ($c === '/') {
            switch ($this->pk()) {
                case '/':
                    for (;;) {
                        $c = $this->put();

                        if (ord($c) <= self::LF) {
                            return $c;
                        }
                    }

                case '*':
                    $this->put();

                    for (;;) {
                        switch ($this->put()) {
                            case '*':
                                if ($this->pk() === '/') {
                                    $this->put();
                                    return ' ';
                                }
                                break;

                            case null:
                                throw new CompJSException('Unterminated comment');
                        }
                    }

                default:
                    return $c;
            }
        }

        return $c;
    }

    protected function isAN($c)
    {
        return ord($c) > 126 || $c === '\\' || preg_match('/^[\w\$]$/', $c) === 1;
    }
}


function dwcDeleteDir($dirPath)
{
    if (!is_dir($dirPath)) {
        return; // Nếu đường dẫn không phải là một thư mục, không thực hiện gì cả
    }

    $content = scandir($dirPath); // Lấy danh sách tất cả các tệp và thư mục trong thư mục được chỉ định
    unset($content[0], $content[1]); // Loại bỏ "." và ".." khỏi danh sách

    foreach ($content as $filename) {
        $path = $dirPath . '/' . $filename; // Đường dẫn đầy đủ của tệp hoặc thư mục

        if (is_dir($path)) {
            dwcDeleteDir($path); // Nếu là thư mục, tiếp tục đệ quy để xóa toàn bộ nội dung của thư mục đó
        } else {
            unlink($path); // Nếu là tệp, xóa tệp đó
        }
    }

    rmdir($dirPath); // Sau khi xóa hết nội dung của thư mục, xóa thư mục đó đi
}


function compressor_ob_handler($start_buffer)
{
    static $file_html = false;

    // Nếu không phải là HTML, trả về luồng đầu vào nguyên thủy
    if (!$file_html && stripos($start_buffer, '<html') === false) {
        return $start_buffer;
    }

    // Xác định xem luồng đầu vào có phải là HTML hay không
    if (!$file_html) {
        $file_html = true;
    }

    // Bảo vệ các phần tử như <pre> và <textarea>
    $start_buffer = protect_pretag($start_buffer);
    $start_buffer = protect_textarea($start_buffer);

    // Bảo vệ các dấu gạch chéo
    $start_buffer = protect_escapes($start_buffer);

    // Tiền xử lý các thẻ <script> không có thuộc tính src
    $start_buffer = preg_replace('/<script(?!.*(src\=))[^>]*>(\s+)?<!--/', '<script type="text/javascript"> ', $start_buffer);
    $start_buffer = preg_replace('/(\/\/)?-->(\s+)?<\/script>/', '</script>', $start_buffer);

    // Bảo vệ CDATA
    $start_buffer = preg_replace('/^(?:\s*\/\*\s*<!\[CDATA\[\s*\*\/|\s*\/\/\s*<!\[CDATA\[.*)/', ' ', $start_buffer);
    $start_buffer = preg_replace('/(?:\/\*\s*\]\]>\s*\*\/|\/\/\s*\]\]>)\s*$/', ' ', $start_buffer);
    $start_buffer = preg_replace('/\/\/]](>|&gt;)/', '', $start_buffer);
    $start_buffer = preg_replace('/\/\*<!\[CDATA\[\*\//', ' ', $start_buffer);
    $start_buffer = preg_replace('/\/\*]]>\*\//', ' ', $start_buffer);

    // Xử lý các comment trong mã JavaScript và CSS
    $start_buffer = preg_replace('/(<|<)!--(\s){0,1}?(?!<)(?!(\s+)?.(\s+)?(<)?[ifIFIfiF<!])(<)?\s*.*?\s*--((\s){0,3})?(>|>)/s', ' ', $start_buffer);

    // Nén mã JavaScript trong thẻ <script>
    $start_buffer = preg_replace_callback('/<\s*script(?![^>]*\.js)[^>]*>(.*?)<\/script>/s', 'dwcMinifyJS', $start_buffer);

    // Loại bỏ các khoảng trắng không cần thiết
    $start_buffer = preg_replace('/>[^\S]+</', '> <', $start_buffer);
    $start_buffer = str_replace(["\n", "\t"], ' ', $start_buffer);
    $start_buffer = preg_replace('/\s{3,}/', ' ', $start_buffer);

    // Khôi phục các ký tự newline
    $start_buffer = str_replace('1NS3R7N3WL1N3', "\n", $start_buffer);

    // Chỉnh sửa các thuộc tính src và type trong các thẻ script
    $start_buffer = str_replace(['"src=', '" src=', '\'src=', '\' src=', '"type=', '" type=', '\'type=', '\' type='], '" src=', $start_buffer);

    // Loại bỏ các escapes đã được bảo vệ trước đó
    $start_buffer = clean_escapes($start_buffer);

    return $start_buffer;
}


// Escaping and protecting functions
function clean_escapes($str)
{
    // Xóa các escapes đã được bảo vệ trước đó
    $str = " " . $str;
    $parts = preg_split("/(<\s*dwcescape\s*.*?\s*\/\s*dwcescape\s*>)/Umsxu", $str, -1, PREG_SPLIT_DELIM_CAPTURE);
    $parts = str_replace(['<dwcescape>', '</dwcescape>'], '', $parts);
    foreach ($parts as $idx => $part) {
        if ($idx % 2) {
            $parts[$idx] = base64_decode($part);
        }
    }
    $str = implode('', $parts);
    return substr($str, 1);
}


function protect_escapes($str)
{
    // Bảo vệ các escapes trong chuỗi đầu vào
    $str = " " . $str;
    $parts = preg_split("/(<\s*dwcescape\s*.*?\s*\/\s*dwcescape\s*>)/Umsxu", $str, -1, PREG_SPLIT_DELIM_CAPTURE);
    $parts = str_replace(['<dwcescape>', '</dwcescape>'], '', $parts);
    foreach ($parts as $idx => $part) {
        if ($idx % 2) {
            $parts[$idx] = '<dwcescape>' . base64_encode($part) . '</dwcescape>';
        }
    }
    $str = implode('', $parts);
    return substr($str, 1);
}


function protect_textarea($str)
{
    // Bảo vệ nội dung trong thẻ textarea trước khi xử lý
    $str = " " . $str;
    $parts = preg_split("/(<\s*textarea\s*.*?\s*\/\s*textarea\s*>)/Umsxu", $str, -1, PREG_SPLIT_DELIM_CAPTURE);
    foreach ($parts as $idx => $part) {
        if ($idx % 2) {
            $parts[$idx] = str_replace("\n", "1NS3R7N3WL1N3", $part);
        }
    }
    $str = implode('', $parts);
    return substr($str, 1);
}


function protect_pretag($str)
{
    // Bảo vệ nội dung trong thẻ pre trước khi xử lý
    $str = " " . $str;
    $parts = preg_split("/(<\s*pre\s*.*?\s*\/\s*pre\s*>)/Umsxu", $str, -1, PREG_SPLIT_DELIM_CAPTURE);
    foreach ($parts as $idx => $part) {
        if ($idx % 2) {
            $parts[$idx] = str_replace("\n", "1NS3R7N3WL1N3", $part);
        }
    }
    $str = implode('', $parts);
    return substr($str, 1);
}


function protect_script($str)
{
    // Bảo vệ nội dung trong thẻ script trước khi xử lý
    $str = " " . $str;
    $parts = preg_split("/(<\s*script\s*.*?\s*\/\s*script\s*>)/Umsxu", $str, -1, PREG_SPLIT_DELIM_CAPTURE);
    foreach ($parts as $idx => $part) {
        if ($idx % 2) {
            $parts[$idx] = str_replace("\n", "1NS3R7N3WL1N3", $part);
        }
    }
    $str = implode('', $parts);
    return substr($str, 1);
}


function dwcMinifyJS($js)
{
    global $cacheDir;

    // Kiểm tra và tạo thư mục lưu cache nếu chưa tồn tại
    if (!is_dir($cacheDir . '/inlineJs')) {
        mkdir($cacheDir . '/inlineJs', 0777, true) or die('Unable to create css cache folder');
    }

    // Tạo đối tượng cache
    $cache = new DwcCache($cacheDir . '/inlineJs');
    $md = md5($js[0]);

    // Kiểm tra xem nội dung JS đã được lưu trong cache chưa
    $data = $cache->get($md);

    // Nếu nội dung JS chưa được lưu trong cache
    if ($data === false) {
        // Sử dụng đối tượng CompJS để nén JS
        $comp = new CompJS($js[0]);
        $data = $comp->compressor_function($js[0]);

        // Bảo vệ nội dung script trước khi lưu vào cache
        $data = protect_script($data);

        // Lưu nội dung JS đã được nén vào cache
        $cache->set($md, $data);
    }

    return $data;
}


if ($dwcSetting['compress'] == true) {
    ob_start('compressor_ob_handler');
}
if (isset($GLOBALS['compressor']['clear']) && $GLOBALS['compressor']['clear'] == true) {
    dwcDeleteDir($cacheDir);
}
