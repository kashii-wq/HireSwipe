<?php $boss=$u['user_type']==='employer';$me=$boss?'employer_id':'employee_id';$them=$boss?'employee_id':'employer_id';
$list=rows("SELECT i.*,o.name,o.profile_image,o.profile,j.title,j.company FROM interviews i JOIN users o ON o.id=i.$them LEFT JOIN jobs j ON j.id=i.job_id WHERE i.$me=? ORDER BY i.status='Cancelled',i.interview_date",[$u['id']]);
echo '<h1>Interviews</h1>';if(!$list)echo '<div class="card">No interviews yet.</div>';
foreach($list as $i){$pr=prof($i);$img=$i['profile_image']?:($pr['picture']??'');$who=$boss?$i['name']:($i['company']?:($pr['company']??$i['name']));
 echo '<div class="card">'.($img?'<img src="'.e($img).'" alt="" style="width:56px;height:56px;border-radius:50%;object-fit:cover">':'<b style="font-size:28px">'.e(mb_substr($who,0,1)).'</b>').'<h2>'.e($who).'</h2><p>'.e($i['title']??'Job removed').'<br>'.e(date('d M Y, h:i A',strtotime($i['interview_date']))).' | '.e($i['mode']).' | <b>'.e($i['status']).'</b></p>'.($i['notes']?'<p>'.e($i['notes']).'</p>':'');
 if($i['status']!=='Cancelled'){if($i['meeting_url'])echo '<a class="btn" target="_blank" rel="noopener" href="'.e($i['meeting_url']).'">Join Interview</a>';
  if($boss){echo '<form method="post" action="index.php?p=reschedule">'.token().'<input type="hidden" name="id" value="'.$i['id'].'"><label>New date and time<input type="datetime-local" name="when" required></label><button name="act" value="move">Reschedule</button> <button name="act" value="cancel" formnovalidate onclick="this.form.when.required=false">Cancel interview</button></form>';}}
 echo '</div>';}
