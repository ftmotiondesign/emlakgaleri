<?php
declare(strict_types=1);
function h($v): string {return htmlspecialchars((string)$v, ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');}
if(!is_file(__DIR__.'/config.php')) {http_response_code(503);exit('Önce config.example.php dosyasını config.php olarak kopyalayıp veritabanı bilgilerini girin.');}
$c=require __DIR__.'/config.php';
try {$db=new PDO('mysql:host='.$c['host'].';dbname='.$c['database'].';charset=utf8mb4',$c['user'],$c['password'],[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false]);}
catch(Throwable $e){http_response_code(503);exit('Veritabanı bağlantısı kurulamadı. Hosting ayarlarını kontrol edin.');}
function defaults(): array {return ['ad'=>'Emlak Galeri','logo'=>'','logo_only'=>false,'show_admin_link'=>true,'subtitle'=>'GAYRİMENKUL DANIŞMANLIĞI','about_image'=>'','about_title'=>'Gayrimenkulde güvenilir yol arkadaşınız.','about_extra'=>'İlanlarımızı inceleyebilir, sorularınız için bize kolayca ulaşabilirsiniz.','renk'=>'#e97935','hakkimizda'=>'Gayrimenkul danışmanlığı hizmetleri.','telefon'=>'','whatsapp'=>'','email'=>'','adres'=>'','harita'=>'','googleYorum'=>'','platformlar'=>['sahibinden'=>'','hepsiemlak'=>'','emlakjet'=>''],'baglantilar'=>[]];}
function business(): array {global $db;$r=$db->query('SELECT data FROM settings WHERE id=1')->fetchColumn();return array_replace(defaults(),json_decode((string)$r,true)?:[]);}
function listings(bool $public=false): array {global $db;$rows=$db->query('SELECT * FROM listings '.($public?'WHERE active=1 ':'').'ORDER BY featured DESC,id DESC')->fetchAll();return array_map(function($r){return array_merge(json_decode($r['data'],true)?:[],['id'=>(int)$r['id'],'active'=>(int)$r['active'],'featured'=>(int)$r['featured']]);},$rows);}
function url($v): string {$v=trim((string)$v);return filter_var($v,FILTER_VALIDATE_URL)&&in_array(parse_url($v,PHP_URL_SCHEME),['http','https'],true)?$v:'';}
function field($key): string {return trim((string)($_POST[$key]??''));}
function csrf(): string {return $_SESSION['csrf']??=bin2hex(random_bytes(32));}
function check_csrf(): void {if(!hash_equals(csrf(),(string)($_POST['csrf']??''))){http_response_code(403);exit('Geçersiz istek.');}}
function upload(string $key,string $watermark=''): array {
 if(!isset($_FILES[$key]))return [];
 $f=$_FILES[$key];$out=[];$count=count((array)$f['name']);if($count>12)throw new RuntimeException('En fazla 12 fotoğraf yükleyin.');
 for($i=0;$i<$count;$i++){
  $err=((array)$f['error'])[$i];if($err===UPLOAD_ERR_NO_FILE)continue;
  $tmp=((array)$f['tmp_name'])[$i];if($err!==UPLOAD_ERR_OK||!is_uploaded_file($tmp)||filesize($tmp)>10000000)throw new RuntimeException('Fotoğraf yükleme hatası (en fazla 10 MB).');
  $info=@getimagesize($tmp);if(!$info||$info[0]*$info[1]>24000000||!in_array($info[2],[IMAGETYPE_JPEG,IMAGETYPE_PNG,IMAGETYPE_WEBP],true))throw new RuntimeException('JPG, PNG veya WebP kullanın.');
  $im=match($info[2]){IMAGETYPE_JPEG=>imagecreatefromjpeg($tmp),IMAGETYPE_PNG=>imagecreatefrompng($tmp),IMAGETYPE_WEBP=>imagecreatefromwebp($tmp)};if(!$im)throw new RuntimeException('Görsel okunamadı.');
  $ratio=min(1,1800/max(imagesx($im),imagesy($im)));if($ratio<1){$new=imagescale($im,max(1,(int)(imagesx($im)*$ratio)));imagedestroy($im);$im=$new;}
  imagealphablending($im,false);imagesavealpha($im,true);imagealphablending($im,true);
  if($watermark!==''){$w=imagesx($im);$ht=imagesy($im);$label=substr(preg_replace('/[^ -~]/','',$watermark),0,50);$x=max(0,$w-strlen($label)*9-16);imagefilledrectangle($im,$x,max(0,$ht-28),$w,$ht,imagecolorallocatealpha($im,0,0,0,45));imagestring($im,5,$x+5,max(0,$ht-23),$label,imagecolorallocate($im,255,255,255));}
  if(!is_dir(__DIR__.'/uploads'))mkdir(__DIR__.'/uploads',0755,true);
  $path='uploads/'.bin2hex(random_bytes(16)).'.png';if(!imagepng($im,__DIR__.'/'.$path,5))throw new RuntimeException('Fotoğraf kaydedilemedi.');imagedestroy($im);$out[]=$path;
 }
 return $out;
}

// Dinamik platform kayıtları. Eski üç platformun bağlantıları ilk kullanımda korunur.
function channels(array $b): array {
 if(isset($b['channels']) && is_array($b['channels'])) return $b['channels'];
 $out=[];foreach(['sahibinden'=>['sahibinden.com','#c09b00'],'hepsiemlak'=>['hepsiemlak','#e96b24'],'emlakjet'=>['emlakjet','#df285e']] as $key=>$info){
 $link=url($b['platformlar'][$key]??'');
 $out[]=['id'=>$key,'name'=>$info[0],'url'=>$link,'logo'=>'','color'=>$info[1],'button'=>'İlanlarımızı Görüntüle','description'=>'','active'=>$link!==''?1:0,'order'=>count($out)+1];
 }return $out;
}
function save_business(array $b): void {global $db;$db->prepare('INSERT INTO settings(id,data) VALUES(1,?) ON DUPLICATE KEY UPDATE data=VALUES(data)')->execute([json_encode($b,JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR)]);}
function channel_text($v,int $max): string {$v=trim((string)$v);return function_exists('mb_substr')?mb_substr($v,0,$max,'UTF-8'):implode('',array_slice(preg_split('//u',$v,-1,PREG_SPLIT_NO_EMPTY)?:[],0,$max));}
function channel_color($v): string {return preg_match('/^#[0-9a-fA-F]{6}$/D',(string)$v)?(string)$v:'#19242c';}

function banner_settings(array $b): array {
 return array_replace(['enabled'=>true,'eyebrow'=>$b['ad'].(!empty($b['subtitle'])?' · '.$b['subtitle']:''),'heading'=>$b['slogan']??'Gayrimenkulde güvenilir çözüm ortağınız.','description'=>'Alım, satım ve kiralama ihtiyaçlarınız için doğru adımı birlikte atalım.','image'=>$b['banner']??'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?w=1500&q=85','mobile'=>'','align'=>'left','color'=>'#ffffff','shade'=>60,'height'=>340,'mobile_height'=>320,'position'=>'center','buttons'=>[['label'=>'Almak İstiyorum','action'=>'buyLead','url'=>'','message'=>'','enabled'=>true],['label'=>'Satmak İstiyorum','action'=>'sellLead','url'=>'','message'=>'','enabled'=>true]]],is_array($b['hero_settings']??null)?$b['hero_settings']:[]);
}
function hero_image($v): string {return preg_match('~^uploads/[a-f0-9]{32}\\.png$~D',(string)$v)?(string)$v:url($v);}
