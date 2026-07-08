<?php
/**
 * TronBlow.site Faucet Bot
 * v1 - Khusus TronBlow, tanpa USDTBlow
 */

if (PHP_VERSION_ID < 80000) {
    echo "ERROR: PHP 8.0+ required. You have " . PHP_VERSION . "\n";
    exit(1);
}

// ========== BANNER ==========
$cyan   = "\033[1;36m";
$green  = "\033[1;32m";
$yellow = "\033[1;33m";
$red    = "\033[1;31m";
$white  = "\033[1;37m";
$reset  = "\033[0m";

echo $cyan . "
╔══════════════════════════════════════════════════════════════╗
║                                                              ║
║ ████████╗██████╗  ██████╗ ███╗   ██╗██████╗ ██╗      ██████╗  ║
║ ╚══██╔══╝██╔══██╗██╔═══██╗████╗  ██║██╔══██╗██║     ██╔═══██╗ ║
║    ██║   ██████╔╝██║   ██║██╔██╗ ██║██████╔╝██║     ██║   ██║ ║
║    ██║   ██╔══██╗██║   ██║██║╚██╗██║██╔══██╗██║     ██║   ██║ ║
║    ██║   ██║  ██║╚██████╔╝██║ ╚████║██████╔╝███████╗╚██████╔╝ ║
║    ╚═╝   ╚═╝  ╚═╝ ╚═════╝ ╚═╝  ╚═══╝╚═════╝ ╚══════╝ ╚═════╝  ║
║                                                              ║
╠══════════════════════════════════════════════════════════════╣
║ {$green}Bot       {$white}: Auto Claim Tronblow.site                 {$cyan}║
║ {$green}Developer {$white}: @cahaya4jj1                              {$cyan}║
║ {$green}Version   {$white}: v1.0                                     {$cyan}║
║ {$green}Status    {$white}: Ready to Claim...                        {$cyan}║
╚══════════════════════════════════════════════════════════════╝
{$reset}";

// ========== KONFIGURASI ==========
$CONFIG_FILE = __DIR__ . "/tron_config.json";
$LAST_RESPONSE_FILE = __DIR__ . "/tron_last_response.html";
$DEBUG_HTML_FILE = __DIR__ . "/tron_debug.html";

function log_msg(string $msg, string $type = "INFO"): void {
    $colors = [
        "SUCCESS" => "\033[32m", "ERROR" => "\033[31m", "WARN" => "\033[33m",
        "INPUT" => "\033[36m", "DEBUG" => "\033[35m", "INFO" => "\033[0m"
    ];
    $color = $colors[$type] ?? "\033[0m";
    echo $color . "[" . date("H:i:s") . "] [$type] $msg\033[0m\n";
}

function read_line(string $prompt = ""): string {
    if (!empty($prompt)) echo $prompt;
    $handle = fopen("php://stdin", "r");
    $line = fgets($handle);
    fclose($handle);
    return trim($line);
}

function load_config(): ?array {
    global $CONFIG_FILE;
    if (file_exists($CONFIG_FILE)) {
        $json = file_get_contents($CONFIG_FILE);
        $config = json_decode($json, true);
        if (is_array($config) && !empty($config['email']) && !empty($config['cookie'])) {
            return $config;
        }
    }
    return null;
}

function save_config(array $config): void {
    global $CONFIG_FILE;
    file_put_contents($CONFIG_FILE, json_encode($config, JSON_PRETTY_PRINT));
    log_msg("Config saved!", "SUCCESS");
}

function get_page(string $url, string $cookie_string): string|false {
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_SSL_VERIFYHOST => false,
        CURLOPT_ENCODING => '',
        CURLOPT_USERAGENT => 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/127.0.0.0 Mobile Safari/537.36',
        CURLOPT_HTTPHEADER => [
            'Accept: text/html,application/xhtml+xml,application/xml;q=0.9,image/avif,image/webp,image/apng,*/*;q=0.8',
            'Accept-Language: en-GB,en;q=0.9',
            'Sec-Ch-Ua: "Chromium";v="127", "Not)A;Brand";v="99"',
            'Sec-Ch-Ua-Mobile: ?1',
            'Sec-Ch-Ua-Platform: "Android"',
            'Sec-Fetch-Dest: document',
            'Sec-Fetch-Mode: navigate',
            'Sec-Fetch-Site: none',
            'Sec-Fetch-User: ?1',
            'Upgrade-Insecure-Requests: 1'
        ],
        CURLOPT_COOKIE => $cookie_string
    ]);

    $html = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);

    if ($error) {
        log_msg("cURL Error: $error", "ERROR");
        return false;
    }
    if ($http_code !== 200 || empty($html)) {
        log_msg("HTTP $http_code", "ERROR");
        return false;
    }

    return $html;
}

function submit_claim_tron(string $url, string $cookie, string $email, array $math): array {
    $post = http_build_query([
        'action' => 'claim',
        'math_q1' => $math['q1'],
        'math_q2' => $math['q2'],
        'math_op' => $math['op'],
        'email' => $email,
        'math_answer' => $math['answer']
    ]);

    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => $post,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_SSL_VERIFYHOST => false,
        CURLOPT_ENCODING => '',
        CURLOPT_USERAGENT => 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/127.0.0.0 Mobile Safari/537.36',
        CURLOPT_HTTPHEADER => [
            'Accept: text/html,application/xhtml+xml,application/xml;q=0.9',
            'Content-Type: application/x-www-form-urlencoded',
            'Origin: https://tronblow.site',
            'Referer: https://tronblow.site/',
            'Sec-Ch-Ua-Mobile: ?1',
            'Sec-Fetch-Dest: document',
            'Sec-Fetch-Mode: navigate',
            'Sec-Fetch-Site: same-origin',
            'Upgrade-Insecure-Requests: 1'
        ],
        CURLOPT_COOKIE => $cookie
    ]);

    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);

    return ['code' => $http_code, 'body' => (string)$response];
}

function normalize_math_text(string $html): string {
    $html = preg_replace('/<script\b[^>]*>.*?<\/script>/is', '', $html);
    $html = preg_replace('/<style\b[^>]*>.*?<\/style>/is', '', $html);
    $text = strip_tags($html);
    $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $text = str_replace(['−','–','—','‐','‑','‒','&minus;','&ndash;','&mdash;'], '-', $text);
    $text = str_replace(['×','&times;'], '*', $text);
    $text = str_replace(['÷','&divide;'], '/', $text);
    $text = preg_replace('/\s+/u', ' ', $text);
    return trim($text);
}

function extract_math_problem(string $html): array|false {
    $text = normalize_math_text($html);
    $patterns = [
        '/what\s+is\s+(\d+)\s*([+\-*\/])\s*(\d+)\s*=\s*\?/i',
        '/(\d+)\s*([+\-*\/])\s*(\d+)\s*=\s*\?/i',
        '/(\d+)\s*([+\-*\/])\s*(\d+)\s*=/i',
        '/solve[:\s]+(\d+)\s*([+\-*\/])\s*(\d+)/i',
        '/(\d+)\s*([+\-*\/])\s*(\d+)/i'
    ];
    foreach ($patterns as $pattern) {
        if (preg_match($pattern, $text, $m)) {
            return solve_math($m[1], $m[2], $m[3]);
        }
    }
    file_put_contents($GLOBALS['DEBUG_HTML_FILE'], substr($html, 0, 3000));
    return false;
}

function solve_math(string $q1, string $op, string $q2): array {
    $n1 = (int)$q1; $n2 = (int)$q2;
    $answer = match($op) {
        '+' => $n1 + $n2,
        '-' => $n1 - $n2,
        '*' => $n1 * $n2,
        '/' => $n2 != 0 ? $n1 / $n2 : 0,
        default => 0
    };
    log_msg("Math: $q1 $op $q2 = $answer", "SUCCESS");
    return ['q1' => $q1, 'q2' => $q2, 'op' => $op, 'answer' => $answer];
}

function check_response(string $html): array {
    $lower = strtolower($html);
    if (strpos($lower, 'success') !== false || strpos($lower, 'claimed') !== false) {
        return ['status' => 'success', 'msg' => 'Claim SUCCESS'];
    }
    if (strpos($lower, 'wait') !== false || strpos($lower, 'timer') !== false) {
        return ['status' => 'wait', 'msg' => 'Need to wait'];
    }
    if (strpos($lower, 'wrong') !== false || strpos($lower, 'incorrect') !== false) {
        return ['status' => 'wrong', 'msg' => 'Wrong math answer'];
    }
    if (strpos($lower, 'already') !== false || strpos($lower, 'limit') !== false) {
        return ['status' => 'already', 'msg' => 'Already claimed recently'];
    }
    return ['status' => 'unknown', 'msg' => 'Unknown response'];
}

function countdown(int $seconds): void {
    for ($i = $seconds; $i > 0; $i--) {
        echo "\r\033[33m[WAIT] Next claim in {$i}s...\033[0m";
        sleep(1);
    }
    echo "\r\033[32m[INFO] Claiming now!          \033[0m\n";
}

// === MAIN TRONBLOW ===
$config = load_config();
if ($config) {
    log_msg("Loaded config", "SUCCESS");
    echo "  Email: {$config['email']}\n  Delay: {$config['delay']}s\n\n";
    if (read_line("Use saved? (y/n/reconfig): ") === 'n') {
        $config = null;
    }
}

if (!$config) {
    echo "\033[36mEmail FaucetPay:\033[0m ";
    $email = read_line();
    echo "\033[36mCookie browser:\033[0m ";
    $cookie = read_line();
    echo "\033[36mDelay (detik, default 65):\033[0m ";
    $delay = read_line();
    $config = [
        'email' => $email,
        'cookie' => $cookie,
        'delay' => is_numeric($delay) ? (int)$delay : 65
    ];
    if (read_line("Save config? (y/n): ") === 'y') save_config($config);
}

log_msg("BOT STARTED on TronBlow", "SUCCESS");

$cycle = 0;
while (true) {
    $cycle++;
    log_msg("=== CYCLE #$cycle ===", "INFO");

    $html = get_page('https://tronblow.site', $config['cookie']);
    if (!$html) { countdown(30); continue; }

    $math = extract_math_problem($html);
    if (!$math) { log_msg("Math not found", "ERROR"); countdown($config['delay']); continue; }

    $result = submit_claim_tron('https://tronblow.site', $config['cookie'], $config['email'], $math);
    log_msg("HTTP: {$result['code']}", "INFO");

    $status = check_response($result['body']);
    log_msg($status['msg'], $status['status'] === 'success' ? 'SUCCESS' : 'WARN');

    file_put_contents($LAST_RESPONSE_FILE, $result['body']);
    countdown($config['delay']);
}
?>