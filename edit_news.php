<?php
session_start();
include 'content.php';
include 'header.php';

$id = $_GET['id'];
$res = $connection->query("SELECT * FROM news WHERE id=$id");
$news = $res->fetch_assoc();

$cats = $connection->query("SELECT * FROM categories");

if($_SERVER['REQUEST_METHOD']==='POST'){
    $title = $_POST['title'];
    $category_id = $_POST['category_id'];
    $details = $_POST['details'];

    $image = $news['image'];
    if(isset($_FILES['image']) && $_FILES['image']['name'] != ''){
        $image = '../uploads/'.time().'_'.basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'],$image);
    }

    $stmt = $conn->prepare("UPDATE news SET title=?, category_id=?, details=?, image=? WHERE id=?");
    $stmt->bind_param("sissi",$title,$category_id,$details,$image,$id);
    if($stmt->execute()) echo "<p>تم تعديل الخبر بنجاح!</p>";
}
?>

<h2>تعديل الخبر</h2>
<form method="POST" enctype="multipart/form-data">
    العنوان: <input type="text" name="title" value="<?= $news['title'] ?>" required><br>
    الفئة: 
    <select name="category_id" required>
        <?php while($cat=$cats->fetch_assoc()){ ?>
            <option value="<?= $cat['id'] ?>" <?= $cat['id']==$news['category_id']?'selected':'' ?>><?= $cat['name'] ?></option>
        <?php } ?>
    </select><br>
    التفاصيل: <textarea name="details" required><?= $news['details'] ?></textarea><br>
    الصورة الحالية: <?= $news['image'] ? "<img src='../{$news['image']}' width='100'>" : "لا توجد صورة" ?><br>
    تغيير الصورة: <input type="file" name="image"><br>
    <button type="submit">تعديل</button>
</form>
