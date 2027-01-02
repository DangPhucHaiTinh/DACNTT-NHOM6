<?php
require_once __DIR__ . '/../includes/bootstrap.php'; require_admin();
$id=filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT)?:0;
$event=['title'=>'','description'=>'','location'=>'','start_at'=>'','end_at'=>'','capacity'=>50,'category_id'=>'','status'=>'published'];
if($id){$s=$pdo->prepare('SELECT * FROM events WHERE id=?');$s->execute([$id]);$event=$s->fetch();if(!$event)exit('Không tìm thấy sự kiện.');}
$errors=[];
if($_SERVER['REQUEST_METHOD']==='POST'){
 verify_csrf();
 $title=trim($_POST['title']??'');$description=trim($_POST['description']??'');$location=trim($_POST['location']??'');
 $start=str_replace('T',' ',$_POST['start_at']??'');$end=str_replace('T',' ',$_POST['end_at']??'');
 $capacity=max(1,(int)($_POST['capacity']??1));$category=(int)($_POST['category_id']??0);
 $status=$_POST['status']??'draft';
 if($title===''||$location===''||$start===''||$end==='')$errors[]='Vui lòng nhập đầy đủ tên, địa điểm và thời gian.';
 if($start!==''&&$end!==''&&strtotime($end)<=strtotime($start))$errors[]='Thời gian kết thúc phải sau thời gian bắt đầu.';
 if(!in_array($status,['draft','published','cancelled'],true))$errors[]='Trạng thái không hợp lệ.';
 $c=$pdo->prepare('SELECT id FROM categories WHERE id=?');$c->execute([$category]);if(!$c->fetch())$errors[]='Vui lòng chọn danh mục hợp lệ.';
 if(!$errors){
  if($id){$s=$pdo->prepare('UPDATE events SET title=?,description=?,location=?,start_at=?,end_at=?,capacity=?,category_id=?,status=? WHERE id=?');$s->execute([$title,$description,$location,$start,$end,$capacity,$category,$status,$id]);}
  else{$s=$pdo->prepare('INSERT INTO events(title,description,location,start_at,end_at,capacity,category_id,status,created_by) VALUES(?,?,?,?,?,?,?,?,?)');$s->execute([$title,$description,$location,$start,$end,$capacity,$category,$status,current_user()['id']]);}
  flash('success','Đã lưu sự kiện.');redirect('/DACNTT-NHOM6-main/admin/events.php');
 }
 $event=array_merge($event,['title'=>$title,'description'=>$description,'location'=>$location,'start_at'=>$start,'end_at'=>$end,'capacity'=>$capacity,'category_id'=>$category,'status'=>$status]);
}
$categories=$pdo->query('SELECT id,name FROM categories ORDER BY name')->fetchAll();$pageTitle=$id?'Sửa sự kiện':'Thêm sự kiện';require __DIR__.'/includes/header.php';
?>
<div class="form-card"><h1><?=e($pageTitle)?></h1><?php foreach($errors as $error):?><div class="alert error"><?=e($error)?></div><?php endforeach;?>
<form method="post"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>">
<label>Tên sự kiện</label><input name="title" required maxlength="200" value="<?=e($event['title'])?>">
<label>Mô tả</label><textarea name="description" rows="5"><?=e($event['description'])?></textarea>
<label>Địa điểm</label><input name="location" required value="<?=e($event['location'])?>">
<label>Thời gian bắt đầu</label><input type="datetime-local" name="start_at" required value="<?=$event['start_at']?date('Y-m-d\TH:i',strtotime($event['start_at'])):''?>">
<label>Thời gian kết thúc</label><input type="datetime-local" name="end_at" required value="<?=$event['end_at']?date('Y-m-d\TH:i',strtotime($event['end_at'])):''?>">
<label>Sức chứa</label><input type="number" min="1" name="capacity" value="<?=(int)$event['capacity']?>">
<label>Danh mục</label><select name="category_id" required><?php foreach($categories as $c):?><option value="<?=(int)$c['id']?>" <?=(int)$event['category_id']===(int)$c['id']?'selected':''?>><?=e($c['name'])?></option><?php endforeach;?></select>
<label>Trạng thái</label><select name="status"><?php foreach(['published','draft','cancelled'] as $st):?><option value="<?=$st?>" <?=$event['status']===$st?'selected':''?>><?=$st?></option><?php endforeach;?></select>
<button class="btn btn-primary">Lưu sự kiện</button> <a class="btn btn-outline" href="/DACNTT-NHOM6-main/admin/events.php">Quay lại</a></form></div>
<?php require __DIR__.'/includes/footer.php';?>
