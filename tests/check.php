<?php
declare(strict_types=1);
// Local smoke test for demo mode. No database or HTTP required.
if (PHP_SAPI!=='cli') exit;
putenv('APP_MODE=demo');
$_SERVER['REQUEST_METHOD']='GET';
$_SERVER['REMOTE_ADDR']='127.0.0.1';
$_GET=['lang'=>'ru','course'=>'not-a-course','slot'=>'not-a-slot'];
ob_start();
require __DIR__.'/../public/index.php';
$html=ob_get_clean();
$checks=[
 'Language'=>str_contains($html,'lang="ru"'),
 'Escaping'=>h('Тест & <пример> "A"')==='Тест &amp; &lt;пример&gt; &quot;A&quot;',
 'SSR'=>substr_count($html,'<article>')===6,
 'No inline events'=>!preg_match('/\son\w+=/i',$html),
 'CSRF'=>registerSeat($courses)===403,
 'Hidden token'=>str_contains($html,'name="csrf" value="'.$csrf.'"'),
 'No query reflection'=>!str_contains($html,'not-a-slot')&&!str_contains($html,'not-a-course')
];
foreach($checks as $name=>$pass){
 echo $name, $pass?" OK\n":" FAILED\n";
 if(!$pass) exit(1);
}
