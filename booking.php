<?php
// London Cert Experts booking handler. Upload to the site root, next to booking.html.
const RESEND_API_KEY = '';   // optional: paste a Resend API key to send through Resend (best delivery). Leave '' to use the server's own mail().
const FROM_ADDR = 'noreply@londoncertexperts.co.uk';
const FROM_NAME = 'London Cert Experts';
const OWNER = 'info@londoncertexperts.co.uk';
const SITE = 'https://londoncertexperts.co.uk';
date_default_timezone_set('Europe/London');
ini_set('display_errors','0');
header('Content-Type: application/json; charset=utf-8');
$SERVICES = json_decode(<<<'JSON'
{"eicr": {"n": "EICR Inspection", "o": [["1\u20133 bedroom", 89.99], ["4\u20135 bedroom", 99.99], ["Above 5 bedroom", 100.99], ["Commercial, up to 12 circuits", 120]]}, "gas-safety": {"n": "Gas Safety Certificate", "o": [["1\u20132 appliances", 69], ["3 appliances", 79], ["4 appliances", 89], ["5 appliances", 99]]}, "fire-alarm": {"n": "Fire Alarm Certification", "o": [["1\u20133 alarms", 59], ["4\u20136 alarms", 69], ["7\u201312 alarms", 79]]}, "emergency-lighting": {"n": "Emergency Lighting", "o": [["1\u20133 circuits", 59], ["4\u20136 circuits", 69], ["7\u201310 circuits", 79]]}, "fra": {"n": "Fire Risk Assessment", "o": [["Studio", 99], ["1\u20133 bedroom", 129], ["4 bedroom", 139], ["5 bedroom", 149], ["6 bedroom", 159], ["Communal property", 119]]}, "epc": {"n": "Energy Performance Certificate", "o": [["Studio", 89], ["1 bedroom", 99], ["2\u20133 bedroom", 109], ["4\u20135 bedroom", 119], ["6\u20137 bedroom", 129], ["7+ bedroom HMO", 139]]}, "pat-testing": {"n": "PAT Testing", "o": [["Up to 12 items", 49], ["Up to 25 items", 62], ["Up to 50 items", 87], ["Up to 100 items", 137]]}}
JSON
, true);
function out($a,$c=200){http_response_code($c);echo json_encode($a);exit;}
function h($s){return htmlspecialchars((string)$s,ENT_QUOTES,'UTF-8');}
function f($k,$m=200){return mb_substr(trim(preg_replace('/\s+/u',' ',strip_tags((string)($_POST[$k]??'')))),0,$m);}
function money($n){$n=round($n,2);return '£'.($n==floor($n)?number_format($n,0):number_format($n,2));}
if(!function_exists('lce_send')){function lce_send($to,$subject,$html,$text,$reply){
  if(RESEND_API_KEY!==''){$ch=curl_init('https://api.resend.com/emails');
    curl_setopt_array($ch,[CURLOPT_POST=>true,CURLOPT_RETURNTRANSFER=>true,CURLOPT_TIMEOUT=>15,CURLOPT_HTTPHEADER=>['Authorization: Bearer '.RESEND_API_KEY,'Content-Type: application/json'],
      CURLOPT_POSTFIELDS=>json_encode(['from'=>FROM_NAME.' <'.FROM_ADDR.'>','to'=>[$to],'subject'=>$subject,'html'=>$html,'text'=>$text,'reply_to'=>$reply])]);
    $r=curl_exec($ch);$c=curl_getinfo($ch,CURLINFO_HTTP_CODE);curl_close($ch);if($c<200||$c>=300)error_log('Resend '.$c.' '.$r);return $c>=200&&$c<300;}
  $bd='lce'.md5(uniqid('',true));
  $hd="From: ".FROM_NAME." <".FROM_ADDR.">\r\nReply-To: $reply\r\nMIME-Version: 1.0\r\nContent-Type: multipart/alternative; boundary=\"$bd\"\r\n";
  $body="--$bd\r\nContent-Type: text/plain; charset=UTF-8\r\nContent-Transfer-Encoding: base64\r\n\r\n".chunk_split(base64_encode($text))."--$bd\r\nContent-Type: text/html; charset=UTF-8\r\nContent-Transfer-Encoding: base64\r\n\r\n".chunk_split(base64_encode($html))."--$bd--";
  return mail($to,'=?UTF-8?B?'.base64_encode($subject).'?=',$body,$hd,'-f'.FROM_ADDR);}}

if(isset($_GET['check']))out(['ok'=>true,'php'=>PHP_VERSION,'mail'=>function_exists('mail'),'curl'=>function_exists('curl_init'),'resend'=>RESEND_API_KEY!=='']);
if(($_SERVER['REQUEST_METHOD']??'')!=='POST')out(['ok'=>false,'error'=>'Invalid request.'],405);
if(f('_gotcha')!=='')out(['ok'=>true,'ref'=>'LCE']);
$tf=sys_get_temp_dir().'/lce_'.md5($_SERVER['REMOTE_ADDR']??'x');$n=(is_file($tf)&&time()-filemtime($tf)<3600)?(int)@file_get_contents($tf):0;
if($n>=6)out(['ok'=>false,'error'=>'Too many requests. Please email '.OWNER.'.'],429);
@file_put_contents($tf,(string)($n+1));
$name=f('name',100);$email=f('email',150);$phone=f('phone',40);$addr=f('address',200);$pc=f('postcode',12);$ptype=f('ptype',30);$role=f('role',30);$slot=f('slot',60);
$access=mb_substr(trim(strip_tags((string)($_POST['access']??''))),0,500);$wa=!empty($_POST['wa_optin']);
$d=DateTime::createFromFormat('!Y-m-d',f('date',10));$d2=DateTime::createFromFormat('!Y-m-d',f('date2',10));$today=new DateTime('today');
if($name===''||$addr===''||$pc===''||strlen($phone)<7)out(['ok'=>false,'error'=>'Please fill in all required fields.'],422);
if(!filter_var($email,FILTER_VALIDATE_EMAIL))out(['ok'=>false,'error'=>'Please enter a valid email address.'],422);
if(!$d||$d<=$today||(int)$d->format('N')>5)out(['ok'=>false,'error'=>'Please choose a weekday (Monday to Friday) from tomorrow onwards.'],422);
$lines=[];$sub=0;$keys=[];
foreach($SERVICES as $k=>$v){if(isset($_POST['svc_'.$k])){$i=max(0,min(count($v['o'])-1,(int)($_POST['opt_'.$k]??0)));$lines[]=[$v['n'],$v['o'][$i][0],(float)$v['o'][$i][1]];$sub+=$v['o'][$i][1];$keys[]=$k;}}
if(!$lines)out(['ok'=>false,'error'=>'Please choose at least one service.'],422);
$disc=(count($keys)>1&&(in_array('eicr',$keys)||in_array('fra',$keys)))?round($sub*.1,2):0;$total=round($sub-$disc,2);
$ref='LCE-'.date('ymd').'-'.strtoupper(substr(bin2hex(random_bytes(3)),0,5));
$dateTxt=$d->format('l j F Y');$alt=$d2?$d2->format('l j F Y'):'';

$H3='<h3 style="margin:22px 0 6px;font-size:16px;color:#5c0a14;border-bottom:2px solid #c9a24a;padding-bottom:4px">';
$tr=function($l,$v){return '<tr><td style="padding:5px 0;color:#5d5154;width:36%;vertical-align:top">'.h($l).'</td><td style="padding:5px 0;vertical-align:top"><b>'.nl2br(h($v)).'</b></td></tr>';};
$T='<table width="100%" cellpadding="0" cellspacing="0" style="font-size:15px">';
$svcRows='';$svcTxt='';
foreach($lines as $l){$svcRows.='<tr><td style="padding:8px 0;border-bottom:1px solid #eee">'.h($l[0]).'<br><span style="color:#5d5154;font-size:13px">'.h($l[1]).'</span></td><td style="padding:8px 0;border-bottom:1px solid #eee;text-align:right"><b>'.money($l[2]).'</b></td></tr>';$svcTxt.='- '.$l[0].' ('.$l[1].'): '.money($l[2])."\n";}
if($disc){$svcRows.='<tr><td style="padding:8px 0;color:#1d5b2a">10% multi-service discount</td><td style="padding:8px 0;text-align:right;color:#1d5b2a"><b>-'.money($disc).'</b></td></tr>';$svcTxt.='- 10% multi-service discount: -'.money($disc)."\n";}
$svcRows.='<tr><td style="padding:10px 0;font-size:17px"><b>Estimated total</b></td><td style="padding:10px 0;text-align:right;font-size:17px;color:#a8111e"><b>'.money($total).'</b></td></tr>';$svcTxt.='Estimated total: '.money($total)."\n";
$details=$H3.'Appointment</h3>'.$T.$tr('Preferred date',$dateTxt).$tr('Time',$slot).($alt?$tr('Alternative date',$alt):'').'</table>'
 .$H3.'Property</h3>'.$T.$tr('Address',$addr).$tr('Postcode',$pc).$tr('Type',$ptype).($access!==''?$tr('Access notes',$access):'').'</table>'
 .$H3.'Contact details</h3>'.$T.$tr('Name',$name).$tr('Phone',$phone).$tr('Email',$email).$tr('I am a',$role).'</table>';
$detTxt="Preferred date: $dateTxt\nTime: $slot\n".($alt?"Alternative date: $alt\n":'')."Address: $addr, $pc ($ptype)\n".($access!==''?"Access notes: $access\n":'')."Name: $name\nPhone: $phone\nEmail: $email\nRole: $role\n";
function shell($title,$intro,$body){return '<!DOCTYPE html><html><head><meta charset="utf-8"></head><body style="margin:0;background:#f6f3f1;font-family:Arial,Helvetica,sans-serif;color:#1d1517"><table width="100%" cellpadding="0" cellspacing="0"><tr><td align="center" style="padding:20px 10px"><table width="600" cellpadding="0" cellspacing="0" style="max-width:600px;width:100%;background:#fff;border-radius:10px;overflow:hidden;border-top:5px solid #c9a24a"><tr><td style="background:#5c0a14;color:#efe0b0;padding:20px 26px;font-size:20px;font-weight:bold">London Cert Experts</td></tr><tr><td style="padding:26px;font-size:15px;line-height:1.55"><h2 style="margin:0 0 10px;font-size:21px;color:#5c0a14">'.$title.'</h2>'.$intro.$body.'</td></tr></table></td></tr></table></body></html>';}
$waUrl=SITE.'/whatsapp.html?ref='.urlencode($ref);
$svcBlock=$H3.'Services and price</h3><table width="100%" cellpadding="0" cellspacing="0" style="font-size:15px">'.$svcRows.'</table>';
$cust=shell('Booking request received','<p>Hi '.h(explode(' ',$name)[0]).', thank you for your booking request. Your reference is <b>'.h($ref).'</b>.</p><p>There is nothing to pay now. We will confirm availability and your final price by email.</p>',
  $svcBlock.$details.'<h3 style="margin:22px 0 6px;font-size:16px;color:#5c0a14">Need to change something?</h3><p>Reply to this email or write to <a href="mailto:'.OWNER.'" style="color:#a8111e">'.OWNER.'</a>, or message us on WhatsApp.</p><p><a href="'.h($waUrl).'" style="display:inline-block;background:#25d366;color:#053;padding:12px 20px;border-radius:8px;text-decoration:none;font-weight:bold">Message us on WhatsApp</a></p><p style="font-size:12px;color:#8a7d80;margin-top:22px">This is an automated message from '.FROM_ADDR.'. Replies go to '.OWNER.'.</p>');
$custTxt="Hi ".explode(' ',$name)[0].", thank you for your booking request. Reference: $ref\nNothing to pay now. We will confirm availability and the final price by email.\n\nSERVICES\n$svcTxt\nDETAILS\n$detTxt\nTo change anything, reply to this email or write to ".OWNER." or message us on WhatsApp: $waUrl\n";
$own=shell('New booking request '.h($ref),'<p>Submitted '.date('j M Y, H:i').'. WhatsApp contact OK: <b>'.($wa?'Yes':'No').'</b>. Reply to this email to reach the customer.</p>',$svcBlock.$details);
$ownTxt="New booking request $ref\nWhatsApp contact OK: ".($wa?'Yes':'No')."\n\n$svcTxt\n$detTxt";
$okO=lce_send(OWNER,'New booking request '.$ref.': '.$name.', '.$d->format('D j M'),$own,$ownTxt,$email);
$okC=lce_send($email,'Your booking request '.$ref.' | London Cert Experts',$cust,$custTxt,OWNER);
if(!$okO)out(['ok'=>false,'error'=>'We could not send your request. Please email '.OWNER.'.','fallback'=>true],500);
out(['ok'=>true,'ref'=>$ref,'mailed'=>$okC]);
