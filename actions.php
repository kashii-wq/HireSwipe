<?php
function note($uid,$msg){global $pdo;$pdo->prepare('INSERT INTO notifications(user_id,message) VALUES(?,?)')->execute([$uid,$msg]);}
function rows($sql,$args=[]){global $pdo;$s=$pdo->prepare($sql);$s->execute($args);return $s->fetchAll();}
function go($to){header('Location: index.php?p='.$to);exit;}
if($u&&$_SERVER['REQUEST_METHOD']==='POST'){
 $boss=$u['user_type']==='employer';$id=(int)($_POST['id']??0);
 $mine='SELECT a.*,j.title,j.employer_id FROM applications a JOIN jobs j ON j.id=a.job_id WHERE a.id=? AND '.($boss?'j.employer_id=?':'a.employee_id=?');
 if($page==='skip'){$_SESSION['skip'][]=$id;go('swipe');}
 if($page==='deletejob'&&$boss){if(rows('SELECT id FROM jobs WHERE id=? AND employer_id=?',[$id,$u['id']])){foreach(rows("SELECT employee_id FROM interviews WHERE job_id=? AND status<>'Cancelled'",[$id]) as $x)note($x['employee_id'],'An interview was cancelled because the job was removed.');rows('DELETE FROM interviews WHERE job_id=?',[$id]);rows('DELETE FROM jobs WHERE id=?',[$id]);flash('Job deleted.');}go('myjobs');}
 if($page==='editjob'&&$boss){$v=[];foreach(['title','company','employment_type','experience','salary','location','job_type','workplace_type','industry','description'] as $k)$v[]=trim($_POST[$k]??'');rows('UPDATE jobs SET title=?,company=?,employment_type=?,experience=?,salary=?,location=?,job_type=?,workplace_type=?,industry=?,description=? WHERE id=? AND employer_id=?',array_merge($v,[$id,$u['id']]));flash('Job updated.');go('myjobs');}
 if($page==='status'){$a=rows($mine,[$id,$u['id']])[0]??null;$st=$_POST['status']??'';
  if($a&&in_array($st,['Accepted','Rejected','Declined'])&&$a['status']===($boss?'Applied':'Invited')){rows('UPDATE applications SET status=? WHERE id=?',[$st,$id]);note($boss?$a['employee_id']:$a['employer_id'],$u['name'].': '.$a['title'].' is now '.$st.'.');flash('Saved: '.$st.'.');}go('applications');}
 if($page==='invite'&&$boss){$j=rows('SELECT * FROM jobs WHERE id=? AND employer_id=?',[(int)$_POST['job_id'],$u['id']])[0]??null;$c=rows("SELECT id FROM users WHERE id=? AND user_type='employee'",[$id])[0]??null;
  if($j&&$c){if(rows('SELECT id FROM applications WHERE job_id=? AND employee_id=?',[$j['id'],$id]))flash('This candidate is already linked to that job.');else{rows("INSERT INTO applications(job_id,employee_id,status) VALUES(?,?,'Invited')",[$j['id'],$id]);note($id,'You are invited to apply for '.$j['title'].'. Open Applications to reply.');flash('Invitation sent.');}}go('candidates');}
 if($page==='schedule'&&$boss){$a=rows($mine,[$id,$u['id']])[0]??null;$ts=strtotime($_POST['when']??'');
  if(!$a||$a['status']!=='Accepted')flash('Accept the application first.');
  elseif(!$ts||$ts<time())flash('Choose a future date and time.');
  elseif(rows("SELECT id FROM interviews WHERE job_id=? AND employee_id=? AND status<>'Cancelled'",[$a['job_id'],$a['employee_id']]))flash('Already scheduled. Use Reschedule on the Interviews page.');
  else{$when=date('Y-m-d H:i:s',$ts);$url='https://meet.jit.si/HireSwipe-'.bin2hex(random_bytes(12));
   rows('INSERT INTO interviews(employee_id,employer_id,job_id,interview_date,mode,notes,meeting_url) VALUES(?,?,?,?,?,?,?)',[$a['employee_id'],$u['id'],$a['job_id'],$when,$_POST['mode']??'',$_POST['notes']??'',$url]);
   foreach([$a['employee_id'],$u['id']] as $to)note($to,'Interview scheduled for '.$a['title'].' on '.$when.'. Join: '.$url);flash('Interview scheduled.');}
  go('interviews');}
 if($page==='reschedule'&&$boss){checkToken();$i=rows("SELECT i.*,j.title FROM interviews i LEFT JOIN jobs j ON j.id=i.job_id WHERE i.id=? AND i.employer_id=? AND i.status<>'Cancelled'",[$id,$u['id']])[0]??null;
  if($i){if(($_POST['act']??'')==='cancel'){rows("UPDATE interviews SET status='Cancelled' WHERE id=?",[$id]);$m='Interview cancelled: '.$i['title'].'.';}
   else{$ts=strtotime($_POST['when']??'');if(!$ts||$ts<time()){flash('Choose a future date and time.');go('interviews');}$when=date('Y-m-d H:i:s',$ts);rows("UPDATE interviews SET interview_date=?,status='Rescheduled' WHERE id=?",[$when,$id]);$m='Interview rescheduled: '.$i['title'].' is now '.$when.'. Join: '.$i['meeting_url'];}
   foreach([$i['employee_id'],$u['id']] as $to)note($to,$m);flash('Interview updated.');}go('interviews');}
}
