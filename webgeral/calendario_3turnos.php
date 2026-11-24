<?php
if (!isset($_SESSION['a'])) exit;
$tz3 = new DateTimeZone('Europe/Lisbon');
$today3 = new DateTimeImmutable('today', $tz3);
$month3 = isset($_GET['mes3']) && is_string($_GET['mes3']) && preg_match('/^(20[0-9]{2})-(0[1-9]|1[0-2])$/D', $_GET['mes3']) ? $_GET['mes3'] : $today3->format('Y-m');
if ($month3 > '2050-12') $month3 = '2050-12';
$first3 = new DateTimeImmutable($month3.'-01', $tz3);
$anchor3 = new DateTimeImmutable('2026-11-23', $tz3);
$team3 = isset($_GET['equipa3']) && in_array($_GET['equipa3'], array('A','B','C'), true) ? $_GET['equipa3'] : 'A';
$names3 = array('Noite','Tarde','Manhã');
$colors3 = array('Noite'=>'#6c757d','Tarde'=>'#007bff','Manhã'=>'#ffc107','Folga'=>'#28a745');
$year3 = (int)$first3->format('Y');
$hol3 = array('01-01'=>'Ano Novo','04-25'=>'Dia da Liberdade','05-01'=>'Dia do Trabalhador','06-10'=>'Dia de Portugal','08-15'=>'Assunção','08-19'=>'Feriado municipal de Esposende','10-05'=>'Implantação da República','11-01'=>'Todos os Santos','12-01'=>'Restauração da Independência','12-08'=>'Imaculada Conceição','12-25'=>'Natal');
$e3 = (new DateTimeImmutable($year3.'-03-21',$tz3))->modify('+'.easter_days($year3).' days');
foreach(array(-47=>'Carnaval (facultativo)',-2=>'Sexta-feira Santa',0=>'Páscoa',60=>'Corpo de Deus') as $offset=>$name3) $hol3[$e3->modify(sprintf('%+d days',$offset))->format('m-d')]=$name3;
$todayHol3 = $hol3;
if ($year3 !== (int)$today3->format('Y')) {
    $todayHol3 = array_filter($hol3, function($name){return !in_array($name,array('Carnaval (facultativo)','Sexta-feira Santa','Páscoa','Corpo de Deus'),true);});
    $ty3=(int)$today3->format('Y');
    $te3=(new DateTimeImmutable($ty3.'-03-21',$tz3))->modify('+'.easter_days($ty3).' days');
    foreach(array(-47=>'Carnaval (facultativo)',-2=>'Sexta-feira Santa',0=>'Páscoa',60=>'Corpo de Deus') as $o3=>$n3) $todayHol3[$te3->modify(sprintf('%+d days',$o3))->format('m-d')]=$n3;
}
$carnavalFolga3 = true; // alterar para false se a empresa trabalhar no Carnaval
function cal3_shift($date,$anchor,$team) { $w=(int)floor((int)$anchor->diff($date)->format('%r%a')/7); return (($w+ord($team)-65)%3+3)%3; }
function cal3_url($month,$team) {return htmlspecialchars('?'.http_build_query(array_merge($_GET,array('a'=>'calendario','mes3'=>$month,'equipa3'=>$team,'cal3nav'=>'1'))).'#cal3-panel',ENT_QUOTES,'UTF-8');}
$months3=array('Janeiro','Fevereiro','Março','Abril','Maio','Junho','Julho','Agosto','Setembro','Outubro','Novembro','Dezembro');
?>
<section class="mx-auto my-2 p-1" style="max-width:650px">


<div class="row g-2 my-2">
<?php foreach(array('A','B','C') as $t3):
$actual3 = (int)$today3->format('N')>=6 || (isset($todayHol3[$today3->format('m-d')]) && ($carnavalFolga3 || strpos($todayHol3[$today3->format('m-d')],'Carnaval')!==0)) ? 'Folga' : $names3[cal3_shift($today3,$anchor3,$t3)]; ?>
<div class="col-4"><a href="<?=cal3_url($month3,$t3)?>" class="turno-card <?= $team3===$t3?'selected':'' ?>" style="text-decoration:none;<?= $team3===$t3?'background:'.$colors3[$actual3].';':'' ?>"><span class="turno-label"><?=$t3?></span><span class="badge" style="background:<?=$colors3[$actual3]?>;color:<?=$actual3==='Manhã'?'#222':'#fff'?>"><?=htmlspecialchars($actual3)?></span></a></div>
<?php endforeach; ?></div>
<div class="calendar-header rounded-top p-3 d-flex align-items-center justify-content-between gap-1">
<?php if($month3>'2000-01'): ?><a class="btn btn-light btn-sm" href="<?=cal3_url($first3->modify('-1 month')->format('Y-m'),$team3)?>">‹ <span class="d-none d-sm-inline">Anterior</span></a><?php else: ?><span></span><?php endif; ?>
<div class="text-center flex-grow-1"><span class="badge bg-danger text-white"><?=$team3?></span><h4 class="text-white mb-0"><?=$months3[(int)$first3->format('n')-1]?> <?=$year3?></h4></div>
<?php if($month3<'2050-12'): ?><a class="btn btn-light btn-sm" href="<?=cal3_url($first3->modify('+1 month')->format('Y-m'),$team3)?>"><span class="d-none d-sm-inline">Próximo</span> ›</a><?php else: ?><span></span><?php endif; ?>
</div>
<div class="my-2"><label for="cal3-jump">Ir para mês:</label> <input type="month" id="cal3-jump" min="2000-01" max="2050-12" value="<?= $month3 ?>"> <button type="button" id="cal3-go" class="btn btn-primary btn-sm">Ir</button></div>
<div style="display:grid;grid-template-columns:repeat(7,minmax(0,1fr));gap:3px;text-align:center;font-size:12px">
<?php foreach(array('Seg','Ter','Qua','Qui','Sex','Sáb','Dom') as $d3) echo '<strong>'.$d3.'</strong>'; for($i3=1;$i3<(int)$first3->format('N');$i3++) echo '<div></div>'; for($i3=1;$i3<=(int)$first3->format('t');$i3++):
$d3=$first3->modify('+'.($i3-1).' days');$h3=isset($hol3[$d3->format('m-d')])?$hol3[$d3->format('m-d')]:'';$off3=(int)$d3->format('N')>=6 || ($h3!=='' && ($carnavalFolga3 || strpos($h3,'Carnaval')!==0));$shift3=$off3?'Folga':$names3[cal3_shift($d3,$anchor3,$team3)]; ?>
<div style="background:<?=$colors3[$shift3]?>;color:<?=$shift3==='Manhã'?'#222':'#fff'?>;border-radius:6px;padding:8px 1px;min-height:48px;<?=$d3==$today3?'outline:2px solid #dc3545;':''?>" title="<?=htmlspecialchars($h3?:$shift3,ENT_QUOTES,'UTF-8')?>"><strong><?=$i3?><?=$h3?' ★':''?></strong></div>
<?php endfor; ?></div>
<p class="mt-3 small">★ Feriado</p>
<?php foreach($hol3 as $key3=>$label3) if(substr($key3,0,2)===$first3->format('m')) echo '<div class="small">★ '.substr($key3,3).' — '.htmlspecialchars($label3,ENT_QUOTES,'UTF-8').'</div>'; ?>
</section>
<script>
(function(){var b=document.getElementById('cal3-go');b.addEventListener('click',function(){var m=document.getElementById('cal3-jump').value;if(!/^20[0-9]{2}-(0[1-9]|1[0-2])$/.test(m)||m>'2050-12')return;var u=new URL(window.location.href);u.searchParams.set('a','calendario');u.searchParams.set('mes3',m);u.searchParams.set('cal3nav','1');u.searchParams.set('equipa3',<?=json_encode($team3)?>);u.hash='cal3-panel';window.location.href=u.toString();});})();
</script>
