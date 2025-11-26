<?php
if(file_exists('posts.txt')){
    $posts = file('posts.txt', FILE_IGNORE_NEW_LINES);
    foreach(array_reverse($posts) as $p){
        list($autor,$msg,$img) = explode('|', $p);
        echo '<div class="post">';
        echo "<strong>$autor</strong>";
        echo "<p>$msg</p>";
        if($img) echo "<img src='$img'>";
        echo '</div>';
    }
}
?>

