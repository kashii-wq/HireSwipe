<?php
require 'config.php';
function back($m,$to='index.php'){flash($m);header('Location: '.$to);exit;}
function login($id){session_regenerate_id(true);$_SESSION['uid']=$id;unset($_SESSION['g_new'],$_SESSION['g_state']);header('Location: index.php?p=dashboard');exit;}
$cfg=is_file(__DIR__.'/google_config.php')?require __DIR__.'/google_config.php':null;
if(!$cfg||empty($cfg['client_id'])||empty($cfg['client_secret']))back('Google sign-in is not configured yet. See README.md.');
if(empty($_SESSION['csrf']))$_SESSION['csrf']=bin2hex(random_bytes(16));
if($_SERVER['REQUEST_METHOD']==='POST'){
 $g=$_SESSION['g_new']??null;$type=$_POST['type']??'';
 if(!$g||!hash_equals($_SESSION['csrf'],(string)($_POST['csrf']??''))||!in_array($type,['employee','employer']))back('Please try Google sign-in again.');
 try{$pdo->prepare('INSERT INTO users(name,email,password,user_type,google_id) VALUES(?,?,?,?,?)')->execute([$g['name'],$g['email'],password_hash(bin2hex(random_bytes(32)),PASSWORD_DEFAULT),$type,$g['sub']]);}catch(PDOException $x){back('That account already exists. Sign in instead.');}
 login($pdo->lastInsertId());
}
if(!isset($_GET['code'])){
 if(isset($_GET['error']))back('Google sign-in was cancelled.');
 $_SESSION['g_state']=bin2hex(random_bytes(16));
 header('Location: https://accounts.google.com/o/oauth2/v2/auth?'.http_build_query(['client_id'=>$cfg['client_id'],'redirect_uri'=>$cfg['redirect_uri'],'response_type'=>'code','scope'=>'openid email profile','state'=>$_SESSION['g_state'],'nonce'=>$_SESSION['g_state'],'prompt'=>'select_account']));exit;
}
$state=$_SESSION['g_state']??'';unset($_SESSION['g_state']);
if(!$state||!hash_equals($state,(string)($_GET['state']??'')))back('Sign-in session expired. Try again.');
$c=curl_init('https://oauth2.googleapis.com/token');
curl_setopt_array($c,[CURLOPT_POST=>true,CURLOPT_RETURNTRANSFER=>true,CURLOPT_TIMEOUT=>20,CURLOPT_POSTFIELDS=>http_build_query(['code'=>$_GET['code'],'client_id'=>$cfg['client_id'],'client_secret'=>$cfg['client_secret'],'redirect_uri'=>$cfg['redirect_uri'],'grant_type'=>'authorization_code'])]);
$t=json_decode((string)curl_exec($c),true);
/* The ID token comes straight from Google over verified HTTPS; its claims are checked below. */
$part=explode('.',$t['id_token']??'')[1]??'';
$g=json_decode((string)base64_decode(strtr($part,'-_','+/')),true);
if(!$g||($g['aud']??'')!==$cfg['client_id']||!in_array($g['iss']??'',['https://accounts.google.com','accounts.google.com'])||($g['exp']??0)<time()||($g['nonce']??'')!==$state||empty($g['email_verified']))back('Google could not verify your account.');
$find=$pdo->prepare('SELECT id FROM users WHERE google_id=?');$find->execute([$g['sub']]);$id=$find->fetchColumn();
if(!empty($_SESSION['uid'])){
 if($id&&$id!=$_SESSION['uid'])back('That Google account is linked to another user.','index.php?p=profile');
 $pdo->prepare('UPDATE users SET google_id=? WHERE id=?')->execute([$g['sub'],$_SESSION['uid']]);back('Google account linked.','index.php?p=profile');
}
if($id)login($id);
$find=$pdo->prepare('SELECT id FROM users WHERE email=?');$find->execute([$g['email']]);
if($find->fetch())back('An account with this email exists. Sign in with your password, then use Link Google on your Profile page.');
$_SESSION['g_new']=['sub'=>$g['sub'],'email'=>$g['email'],'name'=>trim(($g['given_name']??'').' '.($g['family_name']??''))?:$g['email']];
?><!doctype html><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>HireSwipe</title><link rel="stylesheet" href="style.css">
<div class="authmain"><form class="card auth" method="post"><h1>Choose your role</h1><p><?=e($_SESSION['g_new']['name'])?> (<?=e($g['email'])?>)</p><input type="hidden" name="csrf" value="<?=e($_SESSION['csrf'])?>"><label>I am an<select name="type"><option value="employee">Employee</option><option value="employer">Employer</option></select></label><button>Create account</button></form></div>
