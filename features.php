<?php
if(empty($_SESSION['csrf']))$_SESSION['csrf']=bin2hex(random_bytes(16));
function token(){return '<input type="hidden" name="csrf" value="'.e($_SESSION['csrf']).'">';}
function checkToken(){if(!hash_equals($_SESSION['csrf'],(string)($_POST['csrf']??'')))die('Form expired. Go back and reload.');}
if($u&&$page==='otp'&&$_SERVER['REQUEST_METHOD']==='POST'){
 checkToken();$o=$_SESSION['otp']??null;
 if(isset($_POST['send'])){$ph=preg_replace('/[\s\-()]/','',$_POST['phone']??'');
  if(!preg_match('/^\+?\d{10,15}$/',$ph))flash('Enter a valid phone number (10 to 15 digits).');
  elseif($o&&$o['uid']==$u['id']&&time()-$o['sent']<30)flash('Wait 30 seconds before requesting another code.');
  else{$code=(string)random_int(100000,999999);$_SESSION['otp']=['uid'=>$u['id'],'phone'=>$ph,'code'=>$code,'sent'=>time(),'tries'=>0];}}
 else{if(!$o||$o['uid']!=$u['id'])flash('Request a code first.');
  elseif(time()-$o['sent']>300){unset($_SESSION['otp']);flash('Code expired. Request a new one.');}
  elseif(!hash_equals($o['code'],trim($_POST['code']??''))){if(++$o['tries']>=5){unset($_SESSION['otp']);flash('Too many wrong attempts. Request a new code.');}else{$_SESSION['otp']=$o;flash('Incorrect code. '.(5-$o['tries']).' attempts left.');}}
  else{$pdo->prepare('UPDATE users SET phone=?,verified_phone=?,phone_verified=1 WHERE id=?')->execute([$o['phone'],$o['phone'],$u['id']]);unset($_SESSION['otp']);flash('Phone number verified.');}}
 header('Location: index.php?p=otp');exit;}
function verified($u){return !empty($u['phone_verified'])&&$u['phone']===$u['verified_phone'];}
