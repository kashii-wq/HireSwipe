<?php $o=$_SESSION['otp']??null;if($o&&$o['uid']!=$u['id'])$o=null;?>
<div class="card narrow"><h1>Phone verification</h1><p>Status: <b><?=verified($u)?'Verified ('.e($u['phone']).')':'Not verified'?></b></p>
<form method="post" action="index.php?p=otp"><?=token()?><label>Phone number<input name="phone" value="<?=e($o['phone']??$u['phone'])?>" required></label><button name="send" value="1">Send test OTP</button></form>
<?php if($o):?><p class="notice">Test OTP (no SMS is sent): <b><?=e($o['code'])?></b>. Valid for 5 minutes.</p><form method="post" action="index.php?p=otp"><?=token()?><label>Enter the code<input name="code" inputmode="numeric" maxlength="6" required></label><button>Verify</button></form><?php endif;?>
<p><a href="index.php?p=<?=$u['onboarding_done']?'dashboard':'onboarding'?>">Continue</a></p></div>
