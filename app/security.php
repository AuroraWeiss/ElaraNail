<?php
declare(strict_types=1);

ini_set('display_errors','0');
header("Content-Security-Policy: default-src 'none'; script-src 'self'; style-src 'self'; img-src 'self'; font-src 'self'; media-src 'self'; connect-src 'self'; form-action 'self'; base-uri 'none'; frame-ancestors 'none'; object-src 'none'");
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('Referrer-Policy: no-referrer');
header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
header('Cache-Control: no-store');
$local = getenv('LOCAL_HTTP')==='1' && in_array($_SERVER['REMOTE_ADDR'],['127.0.0.1','::1'],true);
if (!$local) header('Strict-Transport-Security: max-age=31536000');
session_name($local?'elara':'__Host-elara');
if (!session_start(['cookie_secure'=>!$local,'cookie_httponly'=>true,'cookie_path'=>'/',
 'cookie_samesite'=>'Lax','use_only_cookies'=>true,'use_strict_mode'=>true])) {
 http_response_code(503); exit;
}
$_SESSION['csrf'] ??= bin2hex(random_bytes(32));

function connectDb(): PDO {
    $dsn=getenv('DB_DSN');
    $secret=getenv('APP_KEY');
    if (!$dsn || !str_starts_with($dsn,'pgsql:') || strlen((string)$secret)<32 || !getenv('DB_USER')) {
        throw new RuntimeException('Configuration');
    }
    return new PDO($dsn,getenv('DB_USER'),getenv('DB_PASSWORD')?:null,[
        PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_EMULATE_PREPARES=>false,
        PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC
    ]);
}
function field(string $key,int $max): string {
    $s=$_POST[$key]??null;
    if (!is_string($s) || preg_match('/[\x00-\x08\x0b\x0c\x0e-\x1f\x7f]/',$s)
        || !preg_match('/^.{0,'.$max.'}$/usD',$s)) throw new InvalidArgumentException();
    return trim($s);
}
function registerSeat(array $courses): int {
    if ((int)($_SERVER['CONTENT_LENGTH']??0)>24000) return 413;
    if (($_SERVER['HTTP_SEC_FETCH_SITE']??'same-origin')==='cross-site'
        || !is_string($_POST['csrf']??null) || !hash_equals($_SESSION['csrf'],$_POST['csrf'])) return 403;
    if (getenv('APP_MODE')!=='database') return 503;
    $now=time();
    if ($now-($_SESSION['since']??0)>=600) {
        $_SESSION['since']=$now; $_SESSION['count']=0;
    }
    if (++$_SESSION['count']>10) return 429;
    try {
        $name=field('fullname',100); $phone=field('phone',30); $email=field('email',180);
        $note=field('message',1500); $level=field('level',1);
        $slot=field('slot',9); $course=field('course',9);
        if (!preg_match("/^[\p{L}][\p{L}\p{M} .'’\-]{1,99}$/uD",$name)
            || !filter_var($email,FILTER_VALIDATE_EMAIL)
            || !preg_match('/^\+?[0-9 ().-]+$/D',$phone)
            || !preg_match('/^[0-9]{7,15}$/D',preg_replace('/\D/','',$phone))
            || !in_array($level,['0','1','2'],true) || field('consent',3)!=='yes'
            || !preg_match('/^[1-9][0-9]{0,8}$/D',$slot)
            || !in_array($course,array_map('strval',array_keys($courses)),true)) return 422;
        $db=connectDb();
        $hash=hash_hmac('sha256',$_SERVER['REMOTE_ADDR'],getenv('APP_KEY'));
        $stmt=$db->prepare('SELECT public.request_seat(?,?,?,?,?,?,?,?)');
        $stmt->execute([$hash,$slot,$course,$name,$phone,$email,$level,$note]);
        return (int)$stmt->fetchColumn();
    } catch (InvalidArgumentException) { return 422; }
      catch (Throwable $e) { error_log('Registration failed: '.get_class($e)); return 503; }
}
