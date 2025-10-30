<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <!-- style bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
    <style>
        form{
            border-radius: 10px;
            width: 650px;
            margin: 80px auto;
            padding: 35px 35px ;
        }
    </style>
<body>
    <div class="container">
        <form action="" method="post" class="shadow" enctype="multipart/form-data">
            <div class="form-group my-2">
                <input type="text" class="form-control" name="name" id="">
            </div>
            <div class="form-group my-2">
                <input type="email" class="form-control" name="email" id="">
            </div>            
            <div class="form-group my-2">
                <input type="password" class="form-control" name="password" id="">
            </div>            
            <div class="form-group my-2">
                <input type="file" class="form-control" name="image" id="">
            </div>            
            <!-- image to upload -->
             <div class="my-3 form-group d-flex justify-content-end">
                <button type="submit" class="btn btn-primary" name="Btnsubmit">Save</button>
             </div>
        </form>
    </div>
</body>
</html>
<?php
    if(isset($_POST['Btnsubmit'])){
        $name = $_POST['name'];
        $email = $_POST['email'];
        $password = htmlspecialchars(password_hash($_POST['password'],PASSWORD_BCRYPT));
        $image = $_FILES['image']['name'];
        $tmp_name = $_FILES['image']['tmp_name']; 
        $path = "./upload/".$image;
        move_uploaded_file($tmp_name,$path);
        echo '
            <img src="./upload/'.$image.'" alt="'.$image.'">
        ';
    }

?>