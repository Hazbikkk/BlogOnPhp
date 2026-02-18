<?php

require_once __DIR__ . '/Post.php';

function add()
{
    $add = Post::addPost($_POST['title'], $_POST['text'], $_POST['author'], $_POST['img']);

    

    if($add === true)
    {
        header("Location: /index.php");
    }
    else
        {
            echo "503 ERROR";
        }
}

add();

?>