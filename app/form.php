<?php
$channels=[];
if (!$demo && in_array('whatsapp',$a['methods'],true) && preg_match('/^[0-9]{7,15}$/D',$a['whatsapp'])) $channels['whatsapp']='https://wa.me/'.$a['whatsapp'];
if (!$demo && in_array('email',$a['methods'],true) && filter_var($a['email'],FILTER_VALIDATE_EMAIL)) $channels['email']='mailto:'.$a['email'];
?>
<section id="apply"><h2><?=w(24)?></h2>
<p><?=$database?($a['demo']?tr('Test • Datele se salvează. Folosește doar date fictive.|Test • Data is saved. Use fictional details.|Тест • Данные сохраняются. Используй вымышленные контакты.'):tr($a['terms'])):w(26)?></p>
<form action="?lang=<?=$lang?>#apply" method="post" id="registration" data-demo="<?=$database?'0':'1'?>">
<input type="hidden" name="csrf" value="<?=h($csrf)?>">
<label><?=tr('Nume și prenume|Full name|Имя и фамилия')?> *<input name="fullname" autocomplete="name" required minlength="2" maxlength="100"></label>
<label><?=tr('Telefon|Phone|Телефон')?> *<input name="phone" type="tel" autocomplete="tel" required pattern="[+0-9 \(\).\-]{7,30}" maxlength="30"></label>
<label>Email *<input name="email" type="email" autocomplete="email" maxlength="180" required></label>
<label><?=tr('Cursul dorit|Course|Курс')?> *<select name="course" required><option value="">—</option>
<?php foreach($courses as $id=>$c):?><option value="<?=$id?>" <?=($_GET['course']??'')===(string)$id?'selected':''?>><?=tr($c[4])?></option><?php endforeach?></select></label>
<label><?=tr('Data cursului|Course date|Дата курса')?> *<select name="slot" required><option value=""><?=w(22)?></option>
<?php foreach($slots as $s):if($s['remaining']>0):?><option value="<?=(int)$s['id']?>" data-course="<?=(int)$s['course']?>" <?=($_GET['slot']??'')===(string)$s['id']?'selected':''?>><?=dateLabel($s['date'])?> · <?=w(10)?>: <?=(int)$s['remaining']?></option><?php endif;endforeach?></select></label>
<label><?=tr('Nivelul de experiență|Experience|Опыт')?> *<select name="level" required><option value="">—</option>
<?php foreach($a['levels'] as $i=>$l):?><option value="<?=(int)$i?>"><?=tr($l)?></option><?php endforeach?></select></label>
<label><?=tr('Mesaj suplimentar|Message|Сообщение')?><textarea name="message" maxlength="1500"></textarea></label>
<label class="wide"><input type="checkbox" name="consent" value="yes" required> <?=tr('Sunt de acord cu prelucrarea datelor.|I consent to data processing.|Согласна на обработку данных.')?></label>
<div class="wide"><button type="button" class="textlink" data-open="privacy"><?=w(14)?></button></div>
<div class="wide row"><?php if(in_array('form',$a['methods'],true)):?><button type="submit" class="btn" <?=$offline?'disabled':''?>><?=w(25)?></button><?php endif?>
<?php foreach($channels as $key=>$link):?><button type="button" data-link="<?=h($link)?>" class="textlink"><?=$key==='email'?'Email':'WhatsApp'?></button><?php endforeach?></div>
<output class="wide" role="status"><?=$flash?tr($messages[$flash]):''?></output>
<?php foreach($messages+[200=>$a['words'][26]] as $code=>$text):?><span hidden id="result<?=$code?>"><?=tr($text)?></span><?php endforeach?></form></section>
