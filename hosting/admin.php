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

 $b['slogan']=field('slogan');if(!$b['slogan'])$b['slogan']='Gayrimenkulde güvenilir çözüm ortağınız.';
 $banner=upload('banner');if($banner)$b['banner']=$banner[0];if(isset($_POST['remove_banner']))unset($b['banner']);
 $b['show_listings']=isset($_POST['show_listings']);
 $b['renk']=preg_match('/^#[0-9a-fA-F]{6}$/',field('renk'))?field('renk'):'#e97935';
 $logo=upload('logo');if($logo)$b['logo']=$logo[0];
 if(isset($_POST['remove_logo']))$b['logo']='';
 $b['baglantilar']=[];foreach(explode("\n",field('links')) as $line){$parts=explode('|',$line,3);if(count($parts)>=2&&url(trim($parts[1])))$b['baglantilar'][]=['baslik'=>trim($parts[0]),'url'=>url(trim($parts[1])),'aciklama'=>trim($parts[2]??'')];}
 $db->prepare('INSERT INTO settings(id,data) VALUES(1,?) ON DUPLICATE KEY UPDATE data=VALUES(data)')->execute([json_encode($b,JSON_UNESCAPED_UNICODE)]);
 }elseif($action==='channel_settings'){
 $b=business();$b['channels']=channels($b);$b['channel_title']=channel_text(field('channel_title'),100)?:'İlanlarımızı Keşfedin';$b['channel_description']=channel_text(field('channel_description'),250);$b['channel_eyebrow']=channel_text(field('channel_eyebrow'),60);$b['channel_show']=isset($_POST['channel_show']);save_business($b);header('Location: admin.php#channels');exit;
 }elseif($action==='channel_save'){
 $b=business();$items=channels($b);$id=field('channel_id');$index=null;foreach($items as $i=>$item){if($item['id']===$id){$index=$i;break;}}
 if($id!==''&&$index===null)throw new RuntimeException('Platform bulunamadı.');
 if($index===null&&count($items)>=60)throw new RuntimeException('En fazla 60 platform eklenebilir.');
 $old=$index===null?[]:$items[$index];$name=channel_text(field('channel_name'),80);$link=url(field('channel_url'));$enabled=isset($_POST['channel_active']);
 if($name==='')throw new RuntimeException('Platform adı gerekli.');if(field('channel_url')!==''&&!$link)throw new RuntimeException('Geçerli bir HTTP veya HTTPS bağlantısı girin.');if($enabled&&!$link)throw new RuntimeException('Aktif platform için bağlantı gerekli.');
 $logo=$old['logo']??'';$uploaded=upload('channel_logo');if($uploaded)$logo=$uploaded[0];if(isset($_POST['remove_channel_logo']))$logo='';
 $item=['id'=>$old['id']??bin2hex(random_bytes(10)),'name'=>$name,'url'=>$link,'logo'=>$logo,'color'=>channel_color(field('channel_color')),'button'=>channel_text(field('channel_button'),60)?:'Görüntüle','description'=>channel_text(field('channel_note'),160),'active'=>$enabled?1:0,'order'=>max(0,min(9999,(int)field('channel_order')))];
 if($index===null)$items[]=$item;else $items[$index]=$item;$b['channels']=array_values($items);save_business($b);header('Location: admin.php#channels');exit;
 }elseif($action==='channel_delete'||$action==='channel_toggle'){
 $b=business();$items=channels($b);$id=field('channel_id');foreach($items as $i=>$item){if($item['id']!==$id)continue;if($action==='channel_delete')unset($items[$i]);else{if(empty($item['active'])&&!url($item['url']))throw new RuntimeException('Önce platform bağlantısı girin.');$items[$i]['active']=empty($item['active'])?1:0;}break;}
 $b['channels']=array_values($items);save_business($b);header('Location: admin.php#channels');exit;
 }elseif($action==='quick_listing'){
 $link=url(field('link'));$host=strtolower((string)parse_url($link,PHP_URL_HOST));$platform='';
 foreach(['sahibinden.com'=>'Sahibinden.com','hepsiemlak.com'=>'Hepsiemlak','emlakjet.com'=>'Emlakjet'] as $domain=>$name){if($host===$domain||str_ends_with($host,'.'.$domain)){$platform=$name;break;}}
 if(!$platform)throw new RuntimeException('Sahibinden, Hepsiemlak veya Emlakjet ilan bağlantısı girin.');
 foreach(listings() as $existing){if(($existing['link']??'')===$link)throw new RuntimeException('Bu bağlantı zaten kayıtlı.');}
 $pics=upload('quick_photo');$title=field('quick_title');
 $p=['baslik'=>$title!==''?$title:$platform.' ilanı','tur'=>field('quick_type'),'kategori'=>field('quick_category'),'konum'=>'','fiyat'=>field('quick_price'),'metrekare'=>'','kat'=>'','oda'=>'','ilanNo'=>'','aciklama'=>'','link'=>$link,'fotograflar'=>$pics,'resim'=>$pics[0]??'','quick'=>true,'platform'=>$platform];
 if(!in_array($p['tur'],['','Satılık','Kiralık'],true)||!in_array($p['kategori'],['','Konut','Arsa','İşyeri'],true))throw new RuntimeException('Geçersiz kategori.');
 $db->prepare('INSERT INTO listings(data,active,featured) VALUES(?,?,?)')->execute([json_encode($p,JSON_UNESCAPED_UNICODE),1,($pics&&isset($_POST['featured']))?1:0]);
 }elseif($action==='listing'){
 $id=(int)field('id');$old=[];if($id){$q=$db->prepare('SELECT data FROM listings WHERE id=?');$q->execute([$id]);$old=json_decode((string)$q->fetchColumn(),true)?:[];}
 $p=[];foreach(['baslik','tur','kategori','konum','fiyat','metrekare','kat','oda','ilanNo','aciklama'] as $k)$p[$k]=field($k);
 if(!$p['baslik']||!in_array($p['tur'],!empty($old['quick'])?['','Satılık','Kiralık']:['Satılık','Kiralık'],true)||!in_array($p['kategori'],!empty($old['quick'])?['','Konut','Arsa','İşyeri']:['Konut','Arsa','İşyeri'],true))throw new RuntimeException('İlan bilgilerini kontrol edin.');
 $p['link']=url(field('link'));if(!empty($old['quick'])){$p['quick']=true;$p['platform']=$old['platform']??'';}$pics=isset($_POST['replace_photos'])?[]:($old['fotograflar']??[]);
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
<nav><a href="./">Siteyi aç</a><a href="#settings">Firma ayarları</a><a href="#channels">Platformlar / Bağlantılar</a><a href="#listings">İlanlar</a><a href="#quick">+ Hızlı ilan</a><a href="#security">Şifre</a><form method="post"><?php hidden('logout');?><button>Çıkış</button></form></nav>
<section id="settings"><h2>Firma ayarları</h2><form method="post" enctype="multipart/form-data"><?php hidden('settings');?><div class="grid"><?php foreach(['ad'=>'Firma adı','telefon'=>'Telefon','whatsapp'=>'WhatsApp (90 ile)','adres'=>'Adres','harita'=>'Harita URL','googleYorum'=>'Google yorum URL'] as $k=>$label)input($k,$label,$b[$k]);input('renk','Tema rengi',$b['renk'],'color');?></div>
<?php input('slogan','Ana sayfa sloganı',$b['slogan']??'Gayrimenkulde güvenilir çözüm ortağınız.');?><label>Kurumsal banner fotoğrafı<input type="file" name="banner" accept="image/jpeg,image/png,image/webp"></label><?php if(!empty($b['banner'])):?><img src="<?=h($b['banner'])?>" width="180" alt="Banner"><label><input type="checkbox" name="remove_banner"> Varsayılan banner kullan</label><?php endif;?><label><input type="checkbox" name="show_listings" <?=!empty($b['show_listings'])?'checked':''?>> Sitede isteğe bağlı ilan vitrini ve hızlı ilanları göster</label><label>Logo<input type="file" name="logo" accept="image/jpeg,image/png,image/webp"></label><?php if($b['logo']):?><img src="<?=h($b['logo'])?>" width="100" alt="Logo"><label><input type="checkbox" name="remove_logo"> Logoyu kaldır</label><?php endif;?>
<label>Hakkımızda<textarea name="hakkimizda"><?=h($b['hakkimizda'])?></textarea></label>
<label>Ek bağlantılar (her satır: Başlık | URL | Açıklama)<textarea name="links"><?php foreach($b['baglantilar'] as $l)echo h($l['baslik'].' | '.$l['url'].' | '.$l['aciklama'])."\n";?></textarea></label><button>Firma bilgilerini kaydet</button></form></section>
<section id="channels"><h2>Platformlar ve satış kanalları</h2><p>İlan siteleri, e-ticaret mağazaları, rezervasyon, sosyal medya ve diğer bağlantıları tek bölümden yönetin. Bağlantılar yeni sekmede açılır.</p>
<form method="post"><?php hidden('channel_settings');?><div class="grid"><?php input('channel_eyebrow','Üst etiket',$b['channel_eyebrow']??'TÜM İLANLARIMIZ');input('channel_title','Bölüm başlığı',$b['channel_title']??'İlanlarımızı Keşfedin');input('channel_description','Bölüm açıklaması',$b['channel_description']??'Tüm güncel portföyümüze tercih ettiğiniz platformdan ulaşın.');?></div><label><input type="checkbox" name="channel_show" <?=($b['channel_show']??true)?'checked':''?>> Ana sayfada bu bölümü göster</label><button>Bölüm ayarlarını kaydet</button></form><hr>
<?php $channelItems=channels($b);usort($channelItems,fn($x,$y)=>($x['order']??0)<=>($y['order']??0));$channelEdit=[];foreach($channelItems as $item)if($item['id']===($_GET['channel_edit']??''))$channelEdit=$item; ?>
<h3>Kayıtlı platformlar (<?=count($channelItems)?>)</h3>
<?php foreach($channelItems as $item):?><div class="item"><div><?php if(!empty($item['logo'])):?><img src="<?=h($item['logo'])?>" width="64" alt="" style="max-height:40px;object-fit:contain;vertical-align:middle"><?php endif;?> <strong><?=h($item['name'])?></strong><br><small>Sıra: <?=h($item['order'])?> · <?=!empty($item['active'])?'Aktif':'Pasif'?> · <?=h($item['url']?:'Bağlantı eklenmedi')?></small></div><a href="?channel_edit=<?=h(rawurlencode($item['id']))?>#channel-editor">Düzenle</a><form method="post"><?php hidden('channel_toggle');?><input type="hidden" name="channel_id" value="<?=h($item['id'])?>"><button><?=!empty($item['active'])?'Gizle':'Aktif et'?></button></form><form method="post" onsubmit="return confirm('Bu platform silinsin mi?')"><?php hidden('channel_delete');?><input type="hidden" name="channel_id" value="<?=h($item['id'])?>"><button class="danger">Sil</button></form></div><?php endforeach;?>
</section><section id="channel-editor"><h2><?=$channelEdit?'Platformu düzenle':'Yeni platform ekle'?></h2><?php if($channelEdit):?><a href="admin.php#channel-editor">+ Yeni platform</a><?php endif;?>
<form method="post" enctype="multipart/form-data"><?php hidden('channel_save');?><input type="hidden" name="channel_id" value="<?=h($channelEdit['id']??'')?>"><div class="grid"><?php input('channel_name','Platform adı',$channelEdit['name']??'');input('channel_url','Mağaza / hizmet bağlantısı',$channelEdit['url']??'','url');input('channel_button','Buton yazısı',$channelEdit['button']??'Görüntüle');input('channel_note','Kısa açıklama (isteğe bağlı)',$channelEdit['description']??'');input('channel_order','Gösterim sırası',$channelEdit['order']??count($channelItems)+1,'number');input('channel_color','Yazı rengi',$channelEdit['color']??'#19242c','color');?></div>
<label>Platform logosu (isteğe bağlı)<input type="file" name="channel_logo" accept="image/jpeg,image/png,image/webp"></label><?php if(!empty($channelEdit['logo'])):?><img src="<?=h($channelEdit['logo'])?>" width="100" alt="Platform logosu"><label><input type="checkbox" name="remove_channel_logo"> Logoyu kaldır</label><?php endif;?>
<label><input type="checkbox" name="channel_active" <?=($channelEdit['active']??1)?'checked':''?>> Ana sayfada göster</label><button>Platformu kaydet</button></form><p><small>Örnek: Arabam.com, Trendyol, Hepsiburada, Yemeksepeti, Instagram veya kendi bağlantınız. Yalnızca kullanım hakkınız olan logoları yükleyin.</small></p></section><section id="listings"><p><small>İlan modülü isteğe bağlıdır. Firma ayarlarından vitrini açabilirsiniz. Mevcut kayıtlar korunur.</small></p><h2>İlanlar (<?=count($all)?>)</h2><?php foreach($all as $p):?><div class="item"><div><strong><?=h($p['baslik'])?></strong><br><small><?=h($p['fiyat'])?> · <?=$p['active']?'Aktif':'Pasif'?> · <?=$p['featured']?'Öne çıkan':'Normal'?></small></div><a href="?edit=<?=$p['id']?>#editor">Düzenle</a><form method="post" onsubmit="return confirm('İlan silinsin mi?')"><?php hidden('delete');?><input type="hidden" name="id" value="<?=$p['id']?>"><button class="danger">Sil</button></form></div><?php endforeach;?></section>
<section id="quick"><h2>Link ile hızlı ilan ekle</h2><p>Sadece ilan bağlantısı yeterli. Fotoğraf eklemezsen ilan, bağlantı kartı olarak yayınlanır.</p><form method="post" enctype="multipart/form-data"><?php hidden('quick_listing');?><label>İlan bağlantısı<input type="url" name="link" required placeholder="https://www.sahibinden.com/ilan/..."></label><details><summary>İsteğe bağlı vitrin bilgileri</summary><div class="grid"><?php input('quick_title','İlan başlığı');input('quick_price','Fiyat');?><label>İlan türü<select name="quick_type"><option value="">Belirtilmedi</option><option>Satılık</option><option>Kiralık</option></select></label><label>Kategori<select name="quick_category"><option value="">Belirtilmedi</option><option>Konut</option><option>Arsa</option><option>İşyeri</option></select></label></div><label>Fotoğraf<input type="file" name="quick_photo" accept="image/jpeg,image/png,image/webp"></label><label><input type="checkbox" name="featured" checked> Fotoğraf varsa vitrinde göster</label></details><button>Bağlantıyı yayınla</button></form></section><section id="editor"><h2><?=$edit?'İlanı düzenle':'Yeni ilan ekle'?></h2><?php if($edit):?><a href="admin.php#editor">Yeni ilan</a><?php endif;?><form method="post" enctype="multipart/form-data"><?php hidden('listing');?><input type="hidden" name="id" value="<?=h($edit['id']??0)?>"><div class="grid"><?php foreach(['baslik'=>'İlan başlığı','konum'=>'Konum','fiyat'=>'Fiyat','metrekare'=>'Metrekare','kat'=>'Kat','oda'=>'Oda','ilanNo'=>'İlan numarası','link'=>'Harici ilan URL'] as $k=>$label)input($k,$label,$edit[$k]??'');?>
<?php foreach(['tur'=>['','Satılık','Kiralık'],'kategori'=>['','Konut','Arsa','İşyeri']] as $k=>$opts):?><label><?=h($k)?><select name="<?=$k?>"><?php foreach($opts as $v):?><option <?=($edit[$k]??'')===$v?'selected':''?>><?=h($v)?></option><?php endforeach;?></select></label><?php endforeach;?></div>
<label>Açıklama<textarea name="aciklama"><?=h($edit['aciklama']??'')?></textarea></label><?php foreach($edit['fotograflar']??[] as $pic):?><img src="<?=h($pic)?>" width="100" alt="İlan fotoğrafı"> <?php endforeach;?>
<label>Fotoğraflar (en fazla 12)<input type="file" name="photos[]" multiple accept="image/jpeg,image/png,image/webp"></label><label><input type="checkbox" name="replace_photos"> Eski fotoğrafları değiştir</label><label><input type="checkbox" name="watermark" checked> Firma adı filigranı ekle</label><label><input type="checkbox" name="active" <?=($edit['active']??1)?'checked':''?>> Yayında</label><label><input type="checkbox" name="featured" <?=($edit['featured']??0)?'checked':''?>> Öne çıkar</label><button>İlanı kaydet</button></form></section>
<section id="security"><h2>Şifre değiştir</h2><form method="post"><?php hidden('password');input('old_password','Mevcut şifre','','password');input('password','Yeni şifre (en az 12 karakter)','','password');?><button>Şifreyi güncelle</button></form></section>
<?php endif;?></main></html>