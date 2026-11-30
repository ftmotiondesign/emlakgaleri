<?php
require __DIR__.'/bootstrap.php';
session_set_cookie_params(['httponly'=>true,'secure'=>!empty($_SERVER['HTTPS'])&&$_SERVER['HTTPS']!=='off','samesite'=>'Strict']);session_start();
$error='';$setup=!(int)$db->query('SELECT COUNT(*) FROM admins')->fetchColumn();
if($_SERVER['REQUEST_METHOD']==='POST'){
 check_csrf();
 try{
 $action=field('action');
 if($action==='setup'&&$setup){
 if(!isset($c['setup_key'])||strlen($c['setup_key'])<20||!hash_equals($c['setup_key'],field('setup_key')))throw new RuntimeException('Kurulum anahtarı geçersiz.');
 if(strlen(field('password'))<12||!field('username'))throw new RuntimeException('En az 12 karakterli şifre ve kullanıcı adı girin.');
 $db->prepare('INSERT INTO admins(username,password_hash) VALUES (?,?)')->execute([field('username'),password_hash(field('password'),PASSWORD_DEFAULT)]);
 }elseif($action==='login'){
 $q=$db->prepare('SELECT * FROM admins WHERE username=?');$q->execute([field('username')]);$u=$q->fetch();
 if(!$u||!password_verify(field('password'),$u['password_hash'])){sleep(1);throw new RuntimeException('Giriş bilgileri hatalı.');}
 session_regenerate_id(true);$_SESSION['admin']=$u['id'];
 }elseif(!empty($_SESSION['admin'])){
 if($action==='logout'){session_destroy();}
 elseif($action==='settings'){
 $b=business();foreach(['ad','hakkimizda','telefon','whatsapp','adres'] as $k)$b[$k]=field($k);
 foreach(['harita','googleYorum'] as $k)$b[$k]=url(field($k));
 foreach(['sahibinden','hepsiemlak','emlakjet'] as $k)$b['platformlar'][$k]=url(field($k));
 $b['renk']=preg_match('/^#[0-9a-fA-F]{6}$/',field('renk'))?field('renk'):'#e97935';
 $logo=upload('logo');if($logo)$b['logo']=$logo[0];
 if(isset($_POST['remove_logo']))$b['logo']='';
 $b['baglantilar']=[];foreach(explode("\n",field('links')) as $line){$parts=explode('|',$line,3);if(count($parts)>=2&&url(trim($parts[1])))$b['baglantilar'][]=['baslik'=>trim($parts[0]),'url'=>url(trim($parts[1])),'aciklama'=>trim($parts[2]??'')];}
 $db->prepare('INSERT INTO settings(id,data) VALUES(1,?) ON DUPLICATE KEY UPDATE data=VALUES(data)')->execute([json_encode($b,JSON_UNESCAPED_UNICODE)]);
 }elseif($action==='listing'){
 $id=(int)field('id');$old=[];if($id){$q=$db->prepare('SELECT data FROM listings WHERE id=?');$q->execute([$id]);$old=json_decode((string)$q->fetchColumn(),true)?:[];}
 $p=[];foreach(['baslik','tur','kategori','konum','fiyat','metrekare','kat','oda','ilanNo','aciklama'] as $k)$p[$k]=field($k);
 if(!$p['baslik']||!in_array($p['tur'],['Satılık','Kiralık'],true)||!in_array($p['kategori'],['Konut','Arsa','İşyeri'],true))throw new RuntimeException('İlan bilgilerini kontrol edin.');
 $p['link']=url(field('link'));$pics=isset($_POST['replace_photos'])?[]:($old['fotograflar']??[]);
 $pics=array_merge($pics,upload('photos',isset($_POST['watermark'])?business()['ad']:''));
 if(count($pics)>12)throw new RuntimeException('İlan başına en fazla 12 fotoğraf.');
 $p['fotograflar']=$pics;$p['resim']=$pics[0]??'';$args=[json_encode($p,JSON_UNESCAPED_UNICODE),isset($_POST['active'])?1:0,isset($_POST['featured'])?1:0];
 if($id){$args[]=$id;$db->prepare('UPDATE listings SET data=?,active=?,featured=? WHERE id=?')->execute($args);}
 else{$db->prepare('INSERT INTO listings(data,active,featured) VALUES(?,?,?)')->execute($args);}
 }elseif($action==='delete'){$db->prepare('DELETE FROM listings WHERE id=?')->execute([(int)field('id')]);}
 elseif($action==='password'){
 $q=$db->prepare('SELECT password_hash FROM admins WHERE id=?');$q->execute([$_SESSION['admin']]);if(!password_verify(field('old_password'),(string)$q->fetchColumn())||strlen(field('password'))<12)throw new RuntimeException('Mevcut şifreyi ve yeni şifreyi kontrol edin.');
 $db->prepare('UPDATE admins SET password_hash=? WHERE id=?')->execute([password_hash(field('password'),PASSWORD_DEFAULT),$_SESSION['admin']]);session_regenerate_id(true);
 }
 }else{throw new RuntimeException('Oturum açın.');}
 header('Location: admin.php');exit;
 }catch(Throwable $e){$error=$e instanceof PDOException?'Veritabanı işlemi başarısız.':$e->getMessage();}
}
$logged=!empty($_SESSION['admin']);$b=$logged?business():[];$all=$logged?listings():[];$edit=[];foreach($all as $p)if($p['id']==(int)($_GET['edit']??0))$edit=$p;
function hidden($action){echo '<input type="hidden" name="csrf" value="'.h(csrf()).'"><input type="hidden" name="action" value="'.h($action).'">';}
function input($name,$label,$value='',$type='text'){echo '<label>'.h($label).'<input name="'.h($name).'" type="'.h($type).'" value="'.h($value).'"></label>';}
?>
<!doctype html><html lang="tr"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Emlak Galeri Yönetim</title><style>
*{box-sizing:border-box}body{margin:0;background:#f1f4f5;color:#19242c;font:15px system-ui}header{background:#19242c;color:white;padding:20px}main{max-width:1000px;margin:auto;padding:18px}section{background:white;border:1px solid #e0e5e6;padding:20px;border-radius:16px;margin-bottom:18px}h1,h2{margin:0 0 16px}label{display:block;margin:10px 0;font-weight:600}input:not([type=checkbox]),select,textarea{display:block;width:100%;padding:11px;border:1px solid #ccd5d8;border-radius:8px;font:inherit;margin-top:5px}textarea{min-height:90px}button,.btn{background:#e97935;color:white;border:0;border-radius:8px;padding:12px 18px;font:inherit;text-decoration:none;cursor:pointer}a{color:#945020}.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:12px}.error{background:#fff0ec;color:#a22;padding:12px}.item{border-top:1px solid #ddd;padding:12px 0;display:flex;justify-content:space-between;gap:10px;flex-wrap:wrap}.danger{background:#a33}nav{display:flex;gap:14px;flex-wrap:wrap;margin-bottom:18px}nav a{color:#19242c}small{color:#687780}
</style><header><strong>EMLAK GALERİ | Yönetim Paneli</strong></header><main>
<?php if($error):?><p class="error"><?=h($error)?></p><?php endif;?>
<?php if(!$logged):?><section><h2><?=$setup?'İlk kurulum':'Yönetici girişi'?></h2><form method="post"><?php hidden($setup?'setup':'login');if($setup)input('setup_key','Kurulum anahtarı','','password');input('username','Kullanıcı adı');input('password','Şifre','','password');?><button><?=$setup?'Yönetici oluştur':'Giriş yap'?></button></form></section>
<?php else:?>
<nav><a href="./">Siteyi aç</a><a href="#settings">Firma ayarları</a><a href="#listings">İlanlar</a><a href="#security">Şifre</a><form method="post"><?php hidden('logout');?><button>Çıkış</button></form></nav>
<section id="settings"><h2>Firma ayarları</h2><form method="post" enctype="multipart/form-data"><?php hidden('settings');?><div class="grid"><?php foreach(['ad'=>'Firma adı','telefon'=>'Telefon','whatsapp'=>'WhatsApp (90 ile)','adres'=>'Adres','harita'=>'Harita URL','googleYorum'=>'Google yorum URL'] as $k=>$label)input($k,$label,$b[$k]);foreach($b['platformlar'] as $k=>$v)input($k,$k.' URL',$v);input('renk','Tema rengi',$b['renk'],'color');?></div>
<label>Logo<input type="file" name="logo" accept="image/jpeg,image/png,image/webp"></label><?php if($b['logo']):?><img src="<?=h($b['logo'])?>" width="100" alt="Logo"><label><input type="checkbox" name="remove_logo"> Logoyu kaldır</label><?php endif;?>
<label>Hakkımızda<textarea name="hakkimizda"><?=h($b['hakkimizda'])?></textarea></label>
<label>Ek bağlantılar (her satır: Başlık | URL | Açıklama)<textarea name="links"><?php foreach($b['baglantilar'] as $l)echo h($l['baslik'].' | '.$l['url'].' | '.$l['aciklama'])."\n";?></textarea></label><button>Firma bilgilerini kaydet</button></form></section>
<section id="listings"><h2>İlanlar (<?=count($all)?>)</h2><?php foreach($all as $p):?><div class="item"><div><strong><?=h($p['baslik'])?></strong><br><small><?=h($p['fiyat'])?> · <?=$p['active']?'Aktif':'Pasif'?> · <?=$p['featured']?'Öne çıkan':'Normal'?></small></div><a href="?edit=<?=$p['id']?>#editor">Düzenle</a><form method="post" onsubmit="return confirm('İlan silinsin mi?')"><?php hidden('delete');?><input type="hidden" name="id" value="<?=$p['id']?>"><button class="danger">Sil</button></form></div><?php endforeach;?></section>
<section id="editor"><h2><?=$edit?'İlanı düzenle':'Yeni ilan ekle'?></h2><?php if($edit):?><a href="admin.php#editor">Yeni ilan</a><?php endif;?><form method="post" enctype="multipart/form-data"><?php hidden('listing');?><input type="hidden" name="id" value="<?=h($edit['id']??0)?>"><div class="grid"><?php foreach(['baslik'=>'İlan başlığı','konum'=>'Konum','fiyat'=>'Fiyat','metrekare'=>'Metrekare','kat'=>'Kat','oda'=>'Oda','ilanNo'=>'İlan numarası','link'=>'Harici ilan URL'] as $k=>$label)input($k,$label,$edit[$k]??'');?>
<?php foreach(['tur'=>['Satılık','Kiralık'],'kategori'=>['Konut','Arsa','İşyeri']] as $k=>$opts):?><label><?=h($k)?><select name="<?=$k?>"><?php foreach($opts as $v):?><option <?=($edit[$k]??'')===$v?'selected':''?>><?=h($v)?></option><?php endforeach;?></select></label><?php endforeach;?></div>
<label>Açıklama<textarea name="aciklama"><?=h($edit['aciklama']??'')?></textarea></label><?php foreach($edit['fotograflar']??[] as $pic):?><img src="<?=h($pic)?>" width="100" alt="İlan fotoğrafı"> <?php endforeach;?>
<label>Fotoğraflar (en fazla 12)<input type="file" name="photos[]" multiple accept="image/jpeg,image/png,image/webp"></label><label><input type="checkbox" name="replace_photos"> Eski fotoğrafları değiştir</label><label><input type="checkbox" name="watermark" checked> Firma adı filigranı ekle</label><label><input type="checkbox" name="active" <?=($edit['active']??1)?'checked':''?>> Yayında</label><label><input type="checkbox" name="featured" <?=($edit['featured']??0)?'checked':''?>> Öne çıkar</label><button>İlanı kaydet</button></form></section>
<section id="security"><h2>Şifre değiştir</h2><form method="post"><?php hidden('password');input('old_password','Mevcut şifre','','password');input('password','Yeni şifre (en az 12 karakter)','','password');?><button>Şifreyi güncelle</button></form></section>
<?php endif;?></main></html>