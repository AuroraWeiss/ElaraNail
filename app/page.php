<?php
$brand=h($a['name']);
$logo='<a class="brand" href="#top">'.(preg_match('/^[\w-]+\.(webp|png|jpg)$/D',$a['logo'])?'<img src="img/'.h($a['logo']).'" alt="'.$brand.'">':$brand.'<small>NAIL ACADEMY</small>').'</a>';
$headline=explode('/',tr('Arta/manichiurii/începe cu tine.|The art of/manicures/starts with you.|Искусство/маникюра/начинается с тебя.'));
$intro=tr('De la prima tehnică până la propriul tău business în industria beauty. Cursuri practice pentru începătoare și profesioniste.|From your first technique to your own beauty business. Hands-on courses for beginners and professionals.|От первой техники до своего бизнеса в индустрии красоты. Практические курсы для новичков и профессионалов.');
$district=tr('Academie de manichiură · Chișinău|Nail Academy · Chișinău|Академия маникюра · Кишинёв');
$categories=array_map('tr',['Lucrări|Nails|Работы','Înainte și după|Before & after|До и после','Lecții|Lessons|Занятия','Absolvire|Graduation|Выпуск','Studio|Studio|Студия']);
?>
<!doctype html><html lang="<?=$lang?>"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?=$brand?> Nail Academy — <?=w(1)?></title><meta name="description" content="<?=$intro?>">
<meta property="og:title" content="<?=$brand?> Nail Academy"><meta property="og:type" content="website">
<meta property="og:description" content="<?=$intro?>"><meta property="og:image" content="<?=asset($a['slides'][0])?>">
<link rel="stylesheet" href="theme.php"><link rel="stylesheet" href="style.css"><script src="ui.js" defer></script></head>
<body><header><?=$logo?><nav id="nav">
<?php foreach(['about','courses','calendar','gallery','reviews','contact'] as $i=>$id):?><a href="#<?=$id?>"><?=w($i)?></a><?php endforeach?>
</nav><div class="lang"><select aria-label="Language" id="language"><?php foreach($languages as $l):?><option value="<?=$l?>" <?=$l===$lang?'selected':''?>><?=strtoupper($l)?></option><?php endforeach?></select>⌄</div>
<a class="btn" href="#apply"><?=w(6)?> →</a><button id="menu" aria-controls="nav" aria-expanded="false" aria-label="Menu">☰</button></header>
<main id="top"><div class="hero"><div class="intro"><div class="label"><?=$district?></div>
<h1><?=$headline[0]?><br><?=$headline[1]?><br><em><?=$headline[2]?></em></h1><p><?=$intro?></p>
<div class="row"><a href="#courses" class="btn"><?=w(7)?> →</a><a href="#calendar" class="textlink"><?=w(8)?></a></div></div>
<div class="cover"><?php foreach($a['slides'] as $i=>$image):?><img data-slide="hero" src="<?=asset($image)?>" alt="<?=tr('Manichiură|Manicure|Маникюр')?>" <?=$i?'hidden loading="lazy"':'fetchpriority="high"'?>><?php endforeach?>
<div class="controls"><span id="count">01</span><i></i><?=sprintf('%02d',count($a['slides']))?><div><?php arrows('hero')?></div></div></div></div>
<section id="about" class="columns"><img loading="lazy" src="<?=asset($a['portrait'])?>" alt="<?=h($a['trainer'])?>"><div><div class="label"><?=w(0)?></div><h2><?=h($a['trainer'])?></h2><p><?=tr($a['bio'])?></p><strong><?=tr($a['qualification'])?></strong><blockquote><?=tr($a['quote'])?></blockquote><?php note()?></div></section>
<section id="courses"><h2><?=w(1)?></h2><?php note()?><div class="grid">
<?php foreach($courses as [$id,$photo,$level,$price,$title,$desc,$days]):
$next=array_values(array_filter($slots,fn($s)=>$s['course']==$id&&$s['remaining']>0))[0]??null;
$meta=tr($a['levels'][$level]).' · '.count($days).' '.tr(count($days)===1?'zi|day|день':'zile|days|дня').' · '.h($price).' '.h($a['currency']);?>
<article><button class="photo" data-open="c<?=$id?>"><img loading="lazy" src="<?=asset($photo)?>" alt="<?=tr($title)?>"></button>
<h3><?=tr($title)?></h3><strong><?=$meta?></strong><p><?=tr($desc)?></p>
<div><?=$next?dateLabel($next['date']).' · '.w(10).': '.(int)$next['remaining']:w(23)?></div>
<div class="between"><button class="textlink" data-open="c<?=$id?>"><?=w(9)?> →</button>
<?php if($next):?><a class="btn book" href="<?=linkFor($id,$next['id'])?>"><?=w(6)?></a><?php endif?></div>
<dialog id="c<?=$id?>"><h2><?=tr($title)?></h2><?php note()?><strong><?=$meta?></strong><p><?=tr($desc)?></p>
<h3><?=w(20)?></h3><?php foreach($days as $j=>$text):?><p><?=w(21)?> <?=$j+1?> · <?=tr($text)?></p><?php endforeach?>
<?php foreach(array_slice($a['faq'],1,4) as [$q,$answer]):?><strong><?=tr($q)?></strong><p><?=tr($answer)?></p><?php endforeach?>
<?php if($next):?><a class="btn book" href="<?=linkFor($id,$next['id'])?>"><?=w(6)?> →</a><?php endif?></dialog></article>
<?php endforeach?></div></section>
<section id="calendar"><div class="between"><h2><?=w(2)?></h2>
<select id="filter" aria-label="<?=w(1)?>"><option value=""><?=w(12)?></option>
<?php foreach($courses as $id=>$c):?><option value="<?=$id?>"><?=tr($c[4])?></option><?php endforeach?></select></div><?php note()?>
<div class="between"><h3 id="month" data-start="<?=h($slots[0]['date']??date('Y-m-d'))?>"></h3><div><?php arrows('calendar')?></div></div>
<?php foreach($slots as $s):?>
<div class="event" data-month="<?=h(substr($s['date'],0,7))?>" data-course="<?=(int)$s['course']?>"><strong><?=dateLabel($s['date'])?></strong>
<button data-open="c<?=(int)$s['course']?>"><?=tr($courses[$s['course']][4])?></button>
<?php if($s['remaining']>0):?><span><?=w(10)?>: <?=(int)$s['remaining']?></span><a class="textlink book" href="<?=linkFor($s['course'],$s['id'])?>"><?=w(6)?> →</a><?php else:?><span><?=w(11)?></span><?php endif?></div>
<?php endforeach?><p id="empty"><?=$offline?tr($messages[503]):w(23)?></p></section>
<section id="gallery"><h2><?=w(3)?></h2><div id="tabs"><button data-cat="" aria-pressed="true"><?=w(12)?></button>
<?php foreach($categories as $i=>$title):?><button data-cat="<?=$i?>" aria-pressed="false"><?=$title?></button><?php endforeach?></div>
<div id="shots"><?php foreach($a['gallery'] as [$img,$cat]):?><button data-group="<?=(int)$cat?>"><img src="<?=asset($img)?>" alt="<?=$categories[$cat]?>" loading="lazy"></button><?php endforeach?></div>
<dialog id="photo" class="large"><img alt=""><div class="between"><span></span><div><?php arrows('gallery')?></div></div></dialog></section>
<section class="why"><h2><?=tr('De ce|Why|Почему')?> <?=$brand?>?</h2><div class="grid">
<?php foreach($a['benefits'] as $i=>$b):?><h3><em>0<?=$i+1?></em> <?=tr($b)?></h3><?php endforeach?></div></section>
<section id="reviews"><div class="label"><?=w(4)?></div><div id="quote" aria-live="polite">
<?php foreach($a['reviews'] as $i=>$r):?><div data-slide="reviews" <?=$i?'hidden':''?>><blockquote>“<?=tr($r[2])?>”</blockquote>
<?php if(isset($r[3])):?><img loading="lazy" src="<?=asset($r[3])?>" alt=""><?php endif?>
<strong><?=h($r[0])?> · <?=tr($courses[$r[1]][4])?></strong>
<?php if(preg_match('/^[\w-]+\.mp4$/D',$r[4]??'')):?><video controls src="img/<?=h($r[4])?>"></video><?php endif?></div><?php endforeach?></div><?php note();arrows('reviews')?></section>
<?php require __DIR__.'/form.php';?>
<section class="faq"><h2><?=tr('Întrebări frecvente|Common questions|Частые вопросы')?></h2>
<?php foreach($a['faq'] as [$q,$answer]):?><details><summary><?=tr($q)?></summary><p><?=tr($answer)?></p></details><?php endforeach?></section></main>
<footer id="contact"><?=$logo?><div><h3><?=w(5)?></h3><?php note()?><p><?=h($a['address'].' · '.$a['hours'])?></p>
<a href="https://www.google.com/maps/search/?api=1&amp;query=<?=rawurlencode($a['map'])?>" target="_blank" rel="noopener noreferrer">Google Maps →</a></div>
<div><p><?=h($a['phone'])?></p><?=h($a['email'])?><p>
<?php foreach($a['socials'] as $title=>$url): if(filter_var($url,FILTER_VALIDATE_URL)&&str_starts_with($url,'https://')):?><a href="<?=h($url)?>"><?=h($title)?></a> <?php else:?><?=h($title)?> <?php endif;endforeach?></p></div>
<div><?php foreach([14=>'privacy',15=>'terms'] as $i=>$key):?><p><button data-open="<?=$key?>"><?=w($i)?></button></p>
<dialog id="<?=$key?>"><h3><?=w($i)?></h3><p><?=tr($a[$key])?></p><?=h($a['email'])?></dialog><?php endforeach?></div></footer>
<?php if(isset($channels['whatsapp'])):?><a id="wa" href="<?=h($channels['whatsapp'])?>" aria-label="WhatsApp"><svg width="29" height="29" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M3 21l1.5-5A9.5 9.5 0 1 1 8 20z M8 7l2 3-1 1q1 3 4 4l1-1 3 2q-1 3-5 1t-6-8z"/></svg></a><?php elseif($demo):?><button id="wa" data-open="demo" aria-label="WhatsApp"><svg width="29" height="29" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M3 21l1.5-5A9.5 9.5 0 1 1 8 20z M8 7l2 3-1 1q1 3 4 4l1-1 3 2q-1 3-5 1t-6-8z"/></svg></button><dialog id="demo"><h3>WhatsApp</h3><?=tr('Contact demonstrativ|Sample contact|Демонстрационный контакт')?></dialog><?php endif?>
<a class="btn sticky" href="#apply"><?=w(6)?> →</a><template id="dismiss"><button class="circle close" aria-label="<?=w(16)?>">×</button></template>
</body></html>
