<?php 

    require_once __DIR__ ."/database.php";
    $query = "SELECT * FROM post";
 
    $post = [];

  
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Posts</title>
    <style> 
        table, tr {
            width: 80%;
            margin: 0 auto;
            border :1px solid #3333;
            border-collapse: collapse;
            table-border:  1px;
        }
    </style>
</head>
<body>
    <h1>Post</h1>

    <table>
       
        <tr>
            <th>Title</th>
            <th>Author</th>
            <th>Content</th>
            

        </tr>

        <?php foreach($posts as $post): ?>
            <tr>
               
             <td><?= $post['title'] ?></td>
             <td><?= $post['author'] ?></td>
             <td><?= $post['content'] ?></td>
             
</tr>
        <?php endforeach ?>
</table>
</body>
</html>