<?php
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');
session_start();
function reply($v,$status=200){http_response_code($status);echo json_encode($v,JSON_UNESCAPED_UNICODE);exit;}
$game=isset($_GET['game'])?$_GET['game']:'';
if(!in_array($game,array('catch','reflex'),true))reply(array('error'=>'Jogo inválido.'),400);
$action=isset($_GET['action'])?$_GET['action']:'';
$method=$_SERVER['REQUEST_METHOD'];
if($action==='start' && $method==='POST'){
 $token=bin2hex(random_bytes(24));$_SESSION['jg_run']=array('token'=>$token,'game'=>$game,'start'=>time());reply(array('token'=>$token));
}
if(!(($action==='ranking' && $method==='GET')||($action==='save' && $method==='POST')))reply(array('error'=>'Pedido inválido.'),405);
if($action==='save'){
 $raw=file_get_contents('php://input',false,null,0,2049);$d=json_decode($raw,true);$run=isset($_SESSION['jg_run'])?$_SESSION['jg_run']:null;
 if(!is_array($d)||strlen($raw)>2048||!isset($d['nome'],$d['pontos'],$d['token'])||!is_string($d['nome'])||!is_string($d['token'])||!is_int($d['pontos'])||!preg_match('/^[\p{L}\p{N} _.-]{2,20}$/u',trim($d['nome']))||$d['pontos']<1||$d['pontos']>($game==='catch'?50000:300))reply(array('error'=>'Nome ou pontos inválidos.'),422);
 if(!$run||$run['game']!==$game||!hash_equals($run['token'],$d['token'])||time()-$run['start']<29||time()-$run['start']>600)reply(array('error'=>'Partida inválida ou expirada.'),409);
}
$path=__DIR__.'/.jogos_'.$game.'.json';$lock=fopen($path.'.lock','c');if(!$lock||!flock($lock,LOCK_EX))reply(array('error'=>'Ranking indisponível.'),503);
$rows=file_exists($path)?json_decode(file_get_contents($path),true):array();if(!is_array($rows))reply(array('error'=>'Ranking necessita de manutenção.'),500);
if($action==='save'){
 $rows[]=array('nome'=>trim($d['nome']),'pontos'=>$d['pontos'],'ts'=>time());
}
usort($rows,function($a,$b){return $b['pontos']<=>$a['pontos'] ?: $a['ts']<=>$b['ts'];});
function unique_players($rows){
 $seen=array();$out=array();
 foreach($rows as $r){
  $name=trim($r['nome']);
  $duplicate=false;
  foreach($seen as $old){if(preg_match('/^'.preg_quote($name,'/').'$/iuD',$old)===1){$duplicate=true;break;}}
  if(!$duplicate){$seen[]=$name;$out[]=$r;}
 }
 return $out;
}
$week=(new DateTimeImmutable('monday this week',new DateTimeZone('Europe/Lisbon')))->setTime(0,0)->getTimestamp();
$weekly=array_values(array_filter($rows,function($r)use($week){return $r['ts'] >= $week;}));
$rows=unique_players($rows);
$weekly=unique_players($weekly);
if($action==='save'){
 $keep=array_merge(array_slice($rows,0,100),array_slice($weekly,0,100));$keep=array_values(array_unique($keep,SORT_REGULAR));$tmp=tempnam(__DIR__,'jg_');$json=json_encode($keep,JSON_UNESCAPED_UNICODE);if(!$tmp||$json===false||file_put_contents($tmp,$json)!==strlen($json)||!rename($tmp,$path)){if($tmp&&file_exists($tmp))unlink($tmp);reply(array('error'=>'Erro ao guardar.'),500);}unset($_SESSION['jg_run']);
}
flock($lock,LOCK_UN);fclose($lock);
function top10($rows){return array_map(function($r){return array('nome'=>$r['nome'],'pontos'=>$r['pontos']);},array_slice($rows,0,10));}
reply(array('ok'=>true,'ranking'=>top10($rows),'weekly'=>top10($weekly)));