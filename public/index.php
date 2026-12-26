<?php
declare(strict_types=1);
require __DIR__.'/../app/security.php';
$a=json_decode(file_get_contents(__DIR__.'/../app/academy.json'),true,32,JSON_THROW_ON_ERROR);
$courses=array_column($a['courses'],null,0);
foreach ($courses as $id=>$course) { if (!is_int($id) || $id<1) { http_response_code(500); exit; } }
$languages=array_values(array_intersect($a['languages'],['ro','en','ru']));
$lang=in_array($_GET['lang']??null,$languages,true)?$_GET['lang']:$languages[0];
$database=getenv('APP_MODE')==='database';
$demo=$a['demo']||!$database;
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $status=registerSeat($courses);
    if (!in_array($status,[201,403,409,413,422,429,503],true)) $status=503;
    if ($status===201) $_SESSION['csrf']=bin2hex(random_bytes(32));
    if (($_SERVER['HTTP_ACCEPT']??'')==='application/json') {
        http_response_code($status);
        header('Content-Type: application/json');
        echo json_encode(['pending'=>$status===201,'csrf'=>$_SESSION['csrf']]); exit;
    }
    $_SESSION['flash']=$status;
    header('Location: ?lang='.$lang.'#apply',true,303); exit;
}
if (!in_array($_SERVER['REQUEST_METHOD'],['GET','HEAD'],true)) {
    header('Allow: GET, HEAD, POST'); http_response_code(405); exit;
}
$flash=$_SESSION['flash']??0; unset($_SESSION['flash']);
$csrf=$_SESSION['csrf']; session_write_close();
$slots=[]; $offline=false;
if ($database) {
    try {
        $slots=connectDb()->query('SELECT id,course,date,remaining FROM public.schedule WHERE date>=CURRENT_DATE ORDER BY date,id')->fetchAll();
    } catch (Throwable) { $offline=true; http_response_code(503); }
} else {
    for ($m=1;$m<=5;$m++) foreach(array_keys($courses) as $j=>$id) {
        $date=(new DateTimeImmutable('first day of this month'))->modify("+$m months")->modify('+'.(2+$j*4).' days');
        $slots[]=['id'=>count($slots)+1,'course'=>$id,'date'=>$date->format('Y-m-d'),'remaining'=>$id===6?1:($m+$j+2)%6];
    }
}
$slots=array_values(array_filter($slots,fn($s)=>isset($courses[$s['course']])));
function h(string|int $s):string { return htmlspecialchars((string)$s,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8'); }
function tr(string $s):string {
    global $lang;
    $parts=explode('|',$s);
    return h($parts[['ro'=>0,'en'=>1,'ru'=>2][$lang]]??$parts[0]);
}
function w(int $i):string { global $a; return tr($a['words'][$i]); }
function asset(string|int $name):string { return 'img/'.rawurlencode((string)$name).'.webp'; }
function dateLabel(string $date):string {return (new DateTimeImmutable($date))->format('d.m.Y');}
function linkFor(int $course,int $slot):string {
    global $lang;
    return '?lang='.$lang.'&amp;course='.$course.'&amp;slot='.$slot.'#apply';
}
function note():void {global $demo;if ($demo) echo '<small class="note">'.w(13).'</small>';}
function arrows(string $target):void {
    foreach ([-1,1] as $d) echo '<button type="button" class="circle" data-step="'.$d.'" data-target="'.h($target).'" aria-label="'.w($d===1?18:17).'"><svg width="24" height="24" viewBox="0 0 24 24" stroke="currentColor" fill="none"><path d="M2 12h19m-7-7 7 7-7 7"/></svg></button>';
}
$messages=[
201=>'Cerere înregistrată. Așteaptă confirmarea academiei.|Request received. Await confirmation.|Заявка принята. Дождись подтверждения академии.',
403=>'Reîncarcă pagina.|Reload this page.|Обнови страницу и попробуй снова.',
409=>'Cerere deja trimisă sau grupă indisponibilă.|Already requested or unavailable.|Заявка уже есть или мест нет.',
413=>'Cerere prea mare.|Request too large.|Слишком большой объём данных.',
422=>'Verifică datele introduse.|Check your details.|Проверь введённые данные.',
429=>'Încearcă peste 10 minute.|Try again in 10 minutes.|Повтори через 10 минут.',
503=>'Înscriere indisponibilă momentan.|Registration temporarily unavailable.|Запись временно недоступна.'
];
require __DIR__.'/../app/page.php';
