<?php
$autor = $_POST['autor'];
$msg = $_POST['msg'];

if(isset($_FILES['imagem']) && $_FILES['imagem']['name'] != ""){
    $img = 'uploads/' . time() . "_" . basename($_FILES['imagem']['name']);
    move_uploaded_file($_FILES['imagem']['tmp_name'], $img);
} else { 
    $img = ''; 
}

$fp = fopen('posts.txt','a');
fwrite($fp, "$autor|$msg|$img\n");
fclose($fp);

header('Location: index.php');
?>
