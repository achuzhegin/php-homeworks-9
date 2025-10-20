<?php
// echo '<pre>';
// $str = basename($_FILES['content']['name']);
// echo "$str" . PHP_EOL;
// var_dump($_FILES);
// echo '</pre>';
$uploaddir = 'upload/';

if (is_dir($uploaddir) && isset($_POST['file_name']) && trim($_POST['file_name']) !== "") {
  $name = $_POST['file_name'];
  $path_parts = pathinfo($_FILES['content']['name']);
  $uploadfile = $uploaddir . basename($name) . "." . $path_parts['extension'];
  if (move_uploaded_file($_FILES['content']['tmp_name'], $uploadfile)) {
      echo "Файл загружен " . $uploadfile . ". Размер файла " . $_FILES['content']['size'] . PHP_EOL; 
      exit;
  }
}
   header("Location: http://localhost:8000" . "/index.html");
exit;