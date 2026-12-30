<?php $boss=$u['user_type']==='employer';
function btn($page,$id,$label,$extra=''){echo '<form method="post" action="index.php?p='.$page.'" style="display:inline-block;margin:4px 6px 0 0"><input type="hidden" name="id" value="'.(int)$id.'">'.$extra.'<button>'.$label.'</button></form>';}
function status($s){return '<input type="hidden" name="status" value="'.$s.'">';}
if($page==='swipe'&&!$boss){echo '<h1>Match jobs</h1>';$skip=$_SESSION['skip']??[];$next=null;
 foreach(rows('SELECT * FROM jobs WHERE id NOT IN (SELECT job_id FROM applications WHERE employee_id=?) ORDER BY id DESC',[$u['id']]) as $j)if(!in_array($j['id'],$skip)){$next=$j;break;}
 if($next){$j=$next;echo '<div class="card narrow" id="deck"><h2>'.e($j['title']).'</h2><b>'.e($j['company']).'</b><p>'.e($j['location'].' | '.$j['salary'].' | '.$j['workplace_type']).'</p><p>'.e($j['description']).'</p>';btn('skip',$j['id'],'Skip');btn('apply',$j['id'],'Interested','<input type="hidden" name="job_id" value="'.(int)$j['id'].'">');echo '</div>';
 echo '<p style="text-align:center">Swipe the card right to apply or left to skip, or use the buttons.</p><script>(()=>{const d=document.getElementById("deck");let x;d.ontouchstart=e=>x=e.touches[0].clientX;d.ontouchend=e=>{const m=e.changedTouches[0].clientX-x;if(Math.abs(m)>80)d.querySelectorAll("form")[m>0?1:0].submit()}})()</script>';}
 else echo '<div class="card">No more jobs to show. Check back later.</div>';
}elseif($page==='myjobs'&&$boss){echo '<h1>My job posts</h1>';
 foreach(rows('SELECT j.*,(SELECT COUNT(*) FROM applications WHERE job_id=j.id) total FROM jobs j WHERE employer_id=? ORDER BY id DESC',[$u['id']]) as $j){echo '<div class="card"><h2>'.e($j['title']).'</h2><p>'.e($j['company'].' | '.$j['location']).' | '.$j['total'].' applicants</p><a class="btn" href="index.php?p=applications&job='.$j['id'].'">View applicants</a> <a class="btn" href="index.php?p=editjob&id='.$j['id'].'">Edit</a> ';btn('deletejob',$j['id'],'Delete','<input type="checkbox" required style="display:inline;width:auto" aria-label="Confirm delete"> ');echo '</div>';}
}elseif($page==='editjob'&&$boss){$j=rows('SELECT * FROM jobs WHERE id=? AND employer_id=?',[(int)($_GET['id']??0),$u['id']])[0]??null;
 if($j){echo '<h1>Edit job</h1><form class="card grid" method="post" action="index.php?p=editjob"><input type="hidden" name="id" value="'.$j['id'].'">';foreach(['title','company','employment_type','experience','salary','location','job_type','workplace_type','industry','description'] as $k)echo '<label>'.ucwords(str_replace('_',' ',$k)).'<input name="'.$k.'" value="'.e($j[$k]).'"></label>';echo '<button>Save changes</button></form>';}else echo '<p>Job not found.</p>';
}elseif($page==='applications'){echo '<h1>Applications and invitations</h1>';
 $sql='SELECT a.*,j.title,j.company,c.name candidate FROM applications a JOIN jobs j ON j.id=a.job_id JOIN users c ON c.id=a.employee_id WHERE '.($boss?'j.employer_id=?':'a.employee_id=?');$args=[$u['id']];
 if($boss&&!empty($_GET['job'])){$sql.=' AND j.id=?';$args[]=(int)$_GET['job'];}
 $list=rows($sql.' ORDER BY a.id DESC',$args);if(!$list)echo '<div class="card">Nothing here yet.</div>';
 foreach($list as $a){echo '<div class="card"><h2>'.e($a['title']).'</h2><p>'.e($boss?$a['candidate']:$a['company']).' | <b>'.e($a['status']).($a['status']==='Accepted'?' (match)':'').'</b></p>';
  if($a['status']===($boss?'Applied':'Invited')){btn('status',$a['id'],'Accept',status('Accepted'));btn('status',$a['id'],$boss?'Reject':'Decline',status($boss?'Rejected':'Declined'));}
  if($boss&&$a['status']==='Accepted')echo '<form method="post" action="index.php?p=schedule"><input type="hidden" name="id" value="'.$a['id'].'"><label>Interview date and time<input type="datetime-local" name="when" required></label><label>Mode<select name="mode"><option>Video call</option><option>In person</option><option>Phone</option></select></label><label>Notes<input name="notes"></label><button>Schedule interview</button></form>';
  echo '</div>';}
}else echo '<h1>Page not available for this account</h1>';
