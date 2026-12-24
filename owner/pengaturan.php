<?php
require '../layout.php';
auth('owner');
$defaults=['nama_usaha'=>'Raoton Futsal Booking','lokasi'=>'','kontak'=>'','jam_buka'=>'08:00','jam_tutup'=>'24:00'];
$fields=q('SELECT id,nama,harga_per_jam FROM lapangan WHERE aktif=1 ORDER BY id')->fetchAll();
if($_POST){
    require_csrf();
    if(($_POST['action']??'settings')==='change_password'){
        $ownerId=(int)$_SESSION['u']['id'];
        $current=(string)($_POST['password_lama']??'');
        $new=(string)($_POST['password_baru']??'');
        $record=q("SELECT password FROM users WHERE id=? AND role='owner'",[$ownerId])->fetch();
        if($record&&password_verify($current,$record['password'])&&strlen($new)>=8){
            q("UPDATE users SET password=? WHERE id=? AND role='owner'",[password_hash($new,PASSWORD_DEFAULT),$ownerId]);
            session_regenerate_id(true);
            log_activity('owner_password_changed','Password owner diperbarui');
            flash('Password owner diperbarui.');
        }else flash('Password saat ini tidak cocok atau password baru kurang dari 8 karakter.','danger');
        header('Location: pengaturan.php');exit;
    }
    $values=[];
    foreach($defaults as $key=>$default)$values[$key]=trim((string)($_POST[$key]??$default));
    $prices=$_POST['harga_per_jam']??[];
    $validPrices=is_array($prices);
    foreach($fields as $field){
        $price=is_array($prices)?filter_var($prices[$field['id']]??null,FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]):false;
        if($price===false)$validPrices=false;
    }
    $open=(int)substr($values['jam_buka'],0,2);
    $close=(int)substr($values['jam_tutup'],0,2);
    if(strlen($values['nama_usaha'])<2||strlen($values['nama_usaha'])>100||strlen($values['lokasi'])>255||strlen($values['kontak'])>100||
        !preg_match('/^(0\d|1\d|2[0-3]):00$/',$values['jam_buka'])||!preg_match('/^(0\d|1\d|2[0-3]|24):00$/',$values['jam_tutup'])||$open<8||$close>24||$open>=$close||!$validPrices||!$fields){
        flash('Informasi usaha atau jam operasional tidak valid.','danger');
    }else{
        $pdo->beginTransaction();
        try {
        foreach($values as $key=>$value)q('INSERT INTO business_settings(setting_key,setting_value) VALUES(?,?) ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value)',[$key,$value]);
        foreach($fields as $field){
            $price=(int)filter_var($prices[$field['id']],FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]);
            q('UPDATE lapangan SET harga_per_jam=? WHERE id=? AND aktif=1',[$price,$field['id']]);
        }
        $pdo->commit();
        log_activity('business_settings_updated','Informasi bisnis diperbarui');
        flash('Pengaturan bisnis disimpan.');
        } catch(Throwable $error) {
            if($pdo->inTransaction())$pdo->rollBack();
            error_log($error->getMessage());
            flash('Pengaturan bisnis tidak dapat disimpan.','danger');
        }
    }
    header('Location: pengaturan.php');exit;
}
foreach($defaults as $key=>$default)$defaults[$key]=business_setting($key,$default);
head('Pengaturan Bisnis');?>
<div class="card p-4 mb-4" style="max-width:680px"><form method="post"><?=csrf_field()?><input type="hidden" name="action" value="settings"><label class="form-label">Nama usaha</label><input name="nama_usaha" maxlength="100" value="<?=e($defaults['nama_usaha'])?>" class="form-control mb-3" required><label class="form-label">Alamat / lokasi</label><input name="lokasi" maxlength="255" value="<?=e($defaults['lokasi'])?>" class="form-control mb-3"><label class="form-label">Kontak</label><input name="kontak" maxlength="100" value="<?=e($defaults['kontak'])?>" class="form-control mb-3"><div class="row"><div class="col"><label class="form-label">Buka</label><input type="time" name="jam_buka" value="<?=e($defaults['jam_buka'])?>" class="form-control mb-3" required></div><div class="col"><label class="form-label">Tutup</label><select name="jam_tutup" class="form-select mb-3" required><?php for($hour=9;$hour<=24;$hour++):$value=sprintf('%02d:00',$hour);?><option value="<?=$value?>" <?=$defaults['jam_tutup']===$value?'selected':''?>><?=$value?></option><?php endfor?></select></div></div><h6 class="fw-bold">Harga sewa per jam</h6><?php foreach($fields as $field):?><label class="form-label"><?=e($field['nama'])?></label><input type="number" min="1" name="harga_per_jam[<?=$field['id']?>]" value="<?=e($field['harga_per_jam'])?>" class="form-control mb-3" required><?php endforeach?><button class="btn btn-g">Simpan pengaturan</button></form></div>
<div class="card p-4" style="max-width:680px"><h5 class="fw-bold">Keamanan akun owner</h5><form method="post"><?=csrf_field()?><input type="hidden" name="action" value="change_password"><label class="form-label">Password saat ini</label><input type="password" name="password_lama" class="form-control mb-3" required><label class="form-label">Password baru (minimal 8 karakter)</label><input type="password" name="password_baru" minlength="8" class="form-control mb-3" required><button class="btn btn-g">Ganti password</button></form></div><?php foot();
