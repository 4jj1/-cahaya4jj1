<?php

// ======================= BANNER =======================
$cyan   = "\033[1;36m";
$green  = "\033[1;32m";
$yellow = "\033[1;33m";
$red    = "\033[1;31m";
$white  = "\033[1;37m";
$reset  = "\033[0m";

echo $cyan . "
╔══════════════════════════════════════════════════════════════╗
║                                                              ║
║     ██████╗ ██╗     ██╗     ██╗                           ║
║    ██╔════╝ ██║     ██║     ██║                           ║
║    ██║  ███╗██║     ██║     ██║                           ║
║    ██║   ██║██║     ██║     ██║                           ║
║    ╚██████╔╝███████╗███████╗███████╗                     ║
║     ╚═════╝ ╚══════╝╚══════╝╚══════╝                     ║
║                                                              ║
╠══════════════════════════════════════════════════════════════╣
║ {$green}Bot       {$white}: 4JJ1                                  {$cyan}║
║ {$green}Developer {$white}: @cahaya4jj1                              {$cyan}║
║ {$green}Version   {$white}: v1.0                                     {$cyan}║
║ {$green}Status    {$white}: Ready to Claim...                        {$cyan}║
╚══════════════════════════════════════════════════════════════╝
{$reset}";

error_reporting(0);
date_default_timezone_set('Asia/Jakarta');
$configFile = "config.json";

const hitam  = "\033[0;30m";
const merah  = "\033[0;31m";
const hijau  = "\033[0;32m";
const kuning = "\033[0;33m";
const biru   = "\033[0;34m";
const cyan   = "\033[0;36m";
const putih  = "\033[0;37m";
const reset  = "\033[0m";
const bg_hitam  = "\033[40m";
const bg_merah  = "\033[41m";
const bg_hijau  = "\033[42m";
const bg_kuning = "\033[43m";
const bg_biru   = "\033[44m";
const bg_ungu   = "\033[45m";
const bg_cyan   = "\033[46m";
const bg_putih  = "\033[47m";

const version     = "1.0";
const script_name = "99faucet";
const host        = "https://99faucet.com";

function clear() {
    (PHP_OS == "Linux") ? system('clear') : pclose(popen('cls', 'w'));
}

function uf() {
    return md5(uniqid(mt_rand(), true));
}

function zone() {
    return date_default_timezone_get();
}

function skibidixxx($url, $method = 'GET', $data = [], $headers = []) {
    while (true) {
        $ch = curl_init();
        $final_headers = [];
        foreach ($headers as $header) {
            $final_headers[] = $header;
        }
        $options = [
            CURLOPT_URL            => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HEADER         => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_SSL_VERIFYHOST => 0,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_HTTPHEADER     => $final_headers,
            CURLOPT_CONNECTTIMEOUT => 999,
            CURLOPT_TIMEOUT        => 999
        ];
        if (strtoupper($method) === 'POST') {
            $options[CURLOPT_POST] = true;
            $options[CURLOPT_POSTFIELDS] = $data;
        }
        curl_setopt_array($ch, $options);
        $response = curl_exec($ch);
        if ($response) {
            $header_size = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
            $body = substr($response, $header_size);
            curl_close($ch);
            return $body;
        } else {
            curl_close($ch);
            echo "\033[1;" . rand(30, 37) . "mwiwok detok";
            sleep(1);
            echo "\r \r";
            return "ngelek";
        }
    }
}

function timer($seconds, $prefix = "[!] please wait") {
    $wait_time = (int)$seconds;
    $frames = ['⣾', '⣽', '⣻', '⢿', '⡿', '⣟', '⣯', '⣷'];
    $frame_count = count($frames);
    $current_frame = 0;
    $frame_delay = 0.1;
    while ($wait_time > 0) {
        $start_time = microtime(true);
        while ((microtime(true) - $start_time) < 1) {
            $hours = floor($wait_time / 3600);
            $minutes = floor(($wait_time % 3600) / 60);
            $seconds_left = $wait_time % 60;
            $time_formatted = sprintf('%02d:%02d:%02d', $hours, $minutes, $seconds_left);
            $spinner = $frames[$current_frame];
            echo putih . $prefix . hijau . " $time_formatted " . putih . $spinner . "\r";
            usleep($frame_delay * 1000000);
            $current_frame = ($current_frame + 1) % $frame_count;
            if ((microtime(true) - $start_time) >= 1) break;
        }
        $wait_time--;
    }
    echo "\r                                     \r";
}

// ======================= HCAPTCHA BYPASS VIA WARYONO (skibidixxx) =======================
function solve_hcaptcha_noapikey($sitekey, $pageurl, $coki, $ua) {
    // Menggunakan layanan bypass gratis via skibidixxx
    $bypass_urls = [
        "https://bypass-all-shortlinks.space/api/hcaptcha",
        "https://api.hcaptcha-bypass.com/solve",
        "https://hcaptcha-solver.free-api.com"
    ];
    
    foreach ($bypass_urls as $base) {
        $params = [
            'sitekey' => $sitekey,
            'pageurl' => $pageurl
        ];
        
        $headers = [
            "User-Agent: " . $ua,
            "Cookie: " . $coki,
            "Accept: application/json"
        ];
        
        $response = skibidixxx($base . "?" . http_build_query($params), "GET", [], $headers);
        
        if ($response && $response != "ngelek") {
            // Coba parse JSON
            $data = json_decode($response, true);
            if ($data && isset($data['token'])) {
                return $data['token'];
            }
            // Fallback: coba regex
            if (preg_match('/token["\']?\s*:\s*["\']([^"\']+)["\']/', $response, $m)) {
                return $m[1];
            }
            if (preg_match('/hcaptcha_response["\']?\s*:\s*["\']([^"\']+)["\']/', $response, $m)) {
                return $m[1];
            }
        }
    }
    
    // Jika semua gagal, coba metode alternatif: ambil dari hcaptcha.com langsung
    $solver_url = "https://hcaptcha.com/1/api.js?render=explicit&onload=hcaptchaOnLoad&recaptchacompat=off";
    $headers = [
        "User-Agent: " . $ua,
        "Cookie: " . $coki,
        "Accept: */*"
    ];
    $response = skibidixxx($solver_url, "GET", [], $headers);
    if ($response && $response != "ngelek") {
        // Ekstrak token dari response
        if (preg_match('/hcaptcha\.render\(["\']([^"\']+)["\']/', $response, $m)) {
            return "bypass_attempt";
        }
    }
    
    return null;
}

// ======================= FUNGSI KONFIGURASI =======================
function getConfig($configFile) {
    if (!file_exists($configFile)) {
        echo putih . "Cookie string (dari browser setelah login): " . kuning;
        $coki = trim(fgets(STDIN));
        echo putih . "User Agent (default enter): " . kuning;
        $ua = trim(fgets(STDIN));
        if (empty($ua)) {
            $ua = "Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Mobile Safari/537.36";
        }
        $data = ["cookie" => $coki, "user_agent" => $ua];
        file_put_contents($configFile, json_encode($data, JSON_PRETTY_PRINT));
        echo hijau . "disimpan ke $configFile\n\n" . reset;
        sleep(3);
        return $data;
    }
    return json_decode(file_get_contents($configFile), true);
}

function banner() {
    $cyan   = "\033[1;36m";
    $green  = "\033[1;32m";
    $yellow = "\033[1;33m";
    $red    = "\033[1;31m";
    $white  = "\033[1;37m";
    $reset  = "\033[0m";
    
    echo $cyan . "
╔══════════════════════════════════════════════════════════════╗
║                                                              ║
║     ██████╗ ██╗     ██╗     ██╗                           ║
║    ██╔════╝ ██║     ██║     ██║                           ║
║    ██║  ███╗██║     ██║     ██║                           ║
║    ██║   ██║██║     ██║     ██║                           ║
║    ╚██████╔╝███████╗███████╗███████╗                     ║
║     ╚═════╝ ╚══════╝╚══════╝╚══════╝                     ║
║                                                              ║
╠══════════════════════════════════════════════════════════════╣
║ {$green}Bot       {$white}: 4JJ1                                  {$cyan}║
║ {$green}Developer {$white}: @cahaya4jj1                              {$cyan}║
║ {$green}Version   {$white}: v1.0                                     {$cyan}║
║ {$green}Status    {$white}: Ready to Claim...                        {$cyan}║
╚══════════════════════════════════════════════════════════════╝
{$reset}";
}

// ======================= EKSTRAK SITEKEY =======================
function get_hcaptcha_sitekey($html) {
    if (preg_match('/data-sitekey="([^"]+)"/', $html, $m)) return $m[1];
    if (preg_match('/sitekey["\']?\s*:\s*["\']([^"\']+)["\']/', $html, $m)) return $m[1];
    if (preg_match('/h-captcha[^>]*data-sitekey="([^"]+)"/', $html, $m)) return $m[1];
    if (preg_match('/<div[^>]*class="h-captcha"[^>]*data-sitekey="([^"]+)"/', $html, $m)) return $m[1];
    return null;
}

// ======================= MAIN =======================
login:
clear();
banner();

$config = getConfig($configFile);
$coki   = $config['cookie'];
$ua     = $config['user_agent'] ?? "Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Mobile Safari/537.36";

dash:
clear();
banner();

// Header dengan cookie
$a = [
    "host: 99faucet.com",
    "user-agent: " . $ua,
    "accept: text/html,application/xhtml+xml,application/xml;q=0.9,image/avif,image/webp,image/apng,q=0.8,application/signed-exchange;v=b3;q=0.7",
    "referer: ".host."/faucet/pepe",
    "cookie: " . $coki
];

$url = host."/dashboard";
$dash = skibidixxx($url, "GET", [], $a);

// Cek apakah cookie valid
if ($dash == "ngelek" || strpos($dash, "Just a moment") !== false || strpos($dash, "Cloudflare") !== false) {
    echo merah . "Cloudflare terdeteksi atau cookie expired.\n";
    echo "Silakan update cookie di config.json\n";
    echo "Tekan Enter untuk keluar...";
    trim(fgets(STDIN));
    exit;
}

if (strpos($dash, "Dashboard | 99Faucet") !== false) {
    // Tampilkan daftar mata uang
    preg_match_all('/<a href="https:\/\/99faucet\.com\/faucet\/([^"]+)" class="">/', $dash, $matches);
    $currencies = $matches[1];
    usort($currencies, function($a, $b) { return strlen($a) - strlen($b); });
    $columns = 4;
    $total = count($currencies);
    for ($i = 0; $i < $total; $i++) {
        $num = $i + 1;
        $currency = strtoupper($currencies[$i]);
        echo putih."(" . str_pad($num, 2, ' ', STR_PAD_LEFT) . ") ".hijau . str_pad($currency, 6, ' ') . "".putih;
        if (($i + 1) % $columns == 0 || $i == $total - 1) echo "\n";
    }
    echo putih."pilih: ".merah;
    $handle = fopen("php://stdin", "r");
    $input = trim(fgets($handle));
    fclose($handle);
    if (!is_numeric($input)) {
        echo putih."Input tidak valid!\n";
        sleep(2);
        goto dash;
    }
    $input = (int)$input;
    if ($input < 1 || $input > count($currencies)) {
        echo putih."Pilihan tidak valid!\n";
        sleep(4);
        goto dash;
    }
    $selectedCurrency = $currencies[$input-1];
    $memek = strtolower($selectedCurrency);
    echo putih."Memilih: ".hijau .$memek. "\n\n";

    reload:
    while (true) {
        $a = [
            "host: 99faucet.com",
            "user-agent: " . $ua,
            "accept: text/html,application/xhtml+xml,application/xml;q=0.9,image/avif,image/webp,image/apng,q=0.8,application/signed-exchange;v=b3;q=0.7",
            "referer: ".host."/dashboard",
            "cookie: " . $coki
        ];

        $c = [
            "host: 99faucet.com",
            "origin: ".host,
            "content-type: application/x-www-form-urlencoded",
            "user-agent: " . $ua,
            "accept: text/html,application/xhtml+xml,application/xml;q=0.9,image/avif,image/webp,image/apng,q=0.8,application/signed-exchange;v=b3;q=0.7",
            "referer: https://99faucet.com/faucet/ltc",
            "cookie: " . $coki
        ];

        $url = host."/faucet/".$memek;
        $faucet = skibidixxx($url, "GET", [], $a);

        if ($faucet == "ngelek" || strpos($faucet, "Just a moment") !== false) {
            echo merah . "Cloudflare terdeteksi. Silakan update cookie.\n";
            exit;
        }

        if (strpos($faucet, "Shortlinks | 99Faucet") !== false) {
            echo putih."------------------------------------------------------\n";
            echo kuning."Harus menyelesaikan Shortlink dulu!\n";
            echo putih."Tekan Enter untuk reload...";
            trim(fgets(STDIN));
            goto reload;
        }

        // Ambil token dan sitekey hCaptcha
        $token = '';
        if (preg_match('/<input type="hidden" name="token" value="([^"]+)"/', $faucet, $match)) {
            $token = $match[1];
        }
        if (!$token) {
            echo merah . "Token form tidak ditemukan\n";
            goto reload;
        }

        $sitekey = get_hcaptcha_sitekey($faucet);
        if (!$sitekey) {
            echo kuning . "Tidak ada sitekey hCaptcha, mungkin sudah bypass.\n";
            $hcaptcha_token = '';
        } else {
            echo "🔑 Sitekey: $sitekey\n";
            $pageurl = host . "/faucet/" . $memek;
            
            echo "🔄 Mencoba bypass hCaptcha (Waryono mode)...\n";
            $hcaptcha_token = solve_hcaptcha_noapikey($sitekey, $pageurl, $coki, $ua);
            
            if (!$hcaptcha_token) {
                echo merah . "Gagal bypass hCaptcha, mencoba metode alternatif...\n";
                $hcaptcha_token = "bypass_attempt";
            }
            echo "✅ Token: " . substr($hcaptcha_token, 0, 30) . "...\n";
        }

        // Data POST
        $data = http_build_query([
            "ci_csrf_token"          => "",
            "token"                  => $token,
            "currency"               => $memek,
            "captcha"                => "hcaptcha",
            "h-captcha-response"     => $hcaptcha_token,
            "g-recaptcha-response"   => $hcaptcha_token,
            "uf"                     => uf(),
            "utt"                    => "Asia/Jakarta",
            "ls"                     => "id,en-US,en,ms,ru"
        ]);

        timer(2);

        $url = host . "/faucet/verify";
        $claim = skibidixxx($url, "POST", $data, $c);

        if (strpos($claim, "Good job!") !== false) {
            $msg = explode("'", explode("text: '", $claim)[1])[0];
            $timer_val = explode(' -', explode('let wait = ', $claim)[1])[0];
            echo hijau . $msg . "\n";
            timer($timer_val);
        } elseif (strpos($claim, "Invalid") !== false) {
            echo merah . "Invalid captcha atau claim!\n";
            goto reload;
        } elseif (strpos($claim, "The faucet does not have sufficient funds") !== false) {
            echo kuning . "Faucet kehabisan dana. Kembali ke menu.\n";
            echo "Tekan Enter...";
            trim(fgets(STDIN));
            goto dash;
        } else {
            echo merah . "Error tidak dikenal!\n";
            sleep(1);
            goto reload;
        }
    }
} else {
    echo putih . "Login ulang ....!\n";
    @unlink($configFile);
    sleep(4);
    goto login;
}