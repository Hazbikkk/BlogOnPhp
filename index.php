
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/index.css">
</head>
<body>
    <div class="main">
        <h1>Блог</h1>
        <nav>
            <a href="backend/Blog.php">
                Твой блог
            </a>
        </nav>
        <div class="list">
            <?php


            $posts = json_decode(file_get_contents('BD/data.json'), true);

            foreach($posts as $post)
                {
                    ?>
                        <div class="post">
                        <?php
                    ?> <font class="title" face="Times New Roman" size="6" color=black><b> <?php echo "Название: " . $post['title'] ?> </b></font> <br>
                        <img src="imgs/<?php
                        if($post['img'] == 'default.jpg')
                            {
                                $post['img'] = '';
                                echo 'default.jpg';
                            }
                        echo $post['img']
                        ?>" width="200" class="img">
                    <font class="text" face="Times New Roman" size="4" color=black> <?php echo $post['text'] . " "  ?> </b></font> <br>
                    <font class="author" face="Times New Roman" size="4" color=black> <?php echo "Автор: " . $post['author']  . " " ?> </b></font> <br> 

                    <form method="DELETE" action="backend/delete.php">
                        <button>Удалить</button>
                    </form>
                        </div>
            <?php
                }

            ?>
        </div>
    </div>
</body>
</html>