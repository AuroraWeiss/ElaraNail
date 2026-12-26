<?php
declare(strict_types=1);
header('Content-Type: text/css; charset=utf-8');
header('X-Content-Type-Options: nosniff');
$theme=json_decode(file_get_contents(__DIR__.'/../app/academy.json'),true)['colors'];
echo ':root{';
foreach(['paper','nude','pink','ink','gold','accent','serif','sans'] as $key){
 $value=$theme[$key]??'';
 if(preg_match('/^(#[a-fA-F0-9]{6}|[a-zA-Z ]{1,50})$/D',$value)) echo "--$key:$value;";
}
echo '}';
