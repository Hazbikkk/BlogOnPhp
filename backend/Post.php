<?php

class Post
{

    
    
    private $title;
    private $text;
    private $author;


    public function __construct($title, $text, $author)
    {
        $this->title = $title;
        $this->text = $text;
        $this->author = $author;

    }

    public static function addPost($title, $text, $author, $img)
    {
        // СОХРАНИЛИ КАК ОБЪЕКТ
        $new = new self($title, $text, $author);
        
        //КАРТИНКА

        $unique_name = uniqid("img_", true) . ".jpg"; //создаём уникальное название

        $appruv_extensions = ['jpg', 'png'];

        $extension = strtolower(pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION));

        
        if($extension != "")
            {
                if(!in_array($extension, $appruv_extensions))
            {
                session_start();
                $_SESSION['error'] = "ОШИБКА В ФОРМАТЕ ФАЙЛА";
                header("Location: /backend/error.php");
                exit;
            }
            }

        

        // Сохраняем в json файле(к сожалению БД мне лень подключать и маяться фигнёй)
        $posts = json_decode(file_get_contents(__DIR__ . '/../BD/data.json'), true);

        if($_FILES['file']['name'] == "")
            {
                $unique_name = 'default.jpg';
            }

        $post = [
            'title' => $title,
            'text' => $text,
            'author' => $author,
            'img' => $unique_name,
        ];
        $posts[] = $post;
        file_put_contents(__DIR__ . '/../BD/data.json', json_encode($posts));

        // Добавления файла в папку imgs

        

        move_uploaded_file($_FILES['file']['tmp_name'], '../imgs/' . $unique_name);

        


        return true;

    }

    public function deletePost()
    {
        
    }

}

?>