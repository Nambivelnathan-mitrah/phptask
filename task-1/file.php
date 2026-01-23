<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>File Upload Form</h2>
<form method = "POST" action = "uploadfile.php" enctype="multipart/form-data">
   <label for="file">File name:</label>
   <input type="file" name="uploadfile" >
   <input type="submit" name="submit" value="Upload" >
</form>
</body>
</html>

<?php
   echo "<b>File to be uploaded: </b>" . $_FILES["uploadfile"]["name"] . "<br>";
   echo "<b>Type: </b>" . $_FILES["uploadfile"]["type"] . "<br>";
   echo "<b>File Size: </b>" . $_FILES["uploadfile"]["size"]/1024 . "<br>";
   echo "<b>Store in: </b>" . $_FILES["uploadfile"]["tmp_name"] . "<br>";

   if (file_exists($_FILES["uploadfile"]["name"])){
      echo "<h3>The file already exists</h3>";
   } else {
      move_uploaded_file($_FILES["uploadfile"]["tmp_name"], $_FILES["uploadfile"]["name"]);
      echo "<h3>File Successfully Uploaded</h3>";
   }

/*
   if ($_FILES["uploadfile"]["error"] > 0) {
      switch ($_FILES["uploadfile"]["error"]) {
         case UPLOAD_ERR_INI_SIZE:
            echo "<h3>The uploaded file exceeds the upload_max_filesize directive in php.ini.</h3>";
            break;
         case UPLOAD_ERR_FORM_SIZE:
            echo "<h3>The uploaded file exceeds the MAX_FILE_SIZE directive in the HTML form.</h3>";
            break;
         case UPLOAD_ERR_PARTIAL:
            echo "<h3>The file was only partially uploaded.</h3>";
            break;
         case UPLOAD_ERR_NO_FILE:
            echo "<h3>No file was uploaded.</h3>";
            break;
         case UPLOAD_ERR_NO_TMP_DIR:
            echo "<h3>Missing a temporary folder.</h3>";
            break;
         case UPLOAD_ERR_CANT_WRITE:
            echo "<h3>Failed to write file to disk.</h3>";
            break;
         case UPLOAD_ERR_EXTENSION:
            echo "<h3>File upload stopped by extension.</h3>";
            break;
         default:
            echo "<h3>Unknown upload error.</h3>";
      }
   } else {
      move_uploaded_file($_FILES["uploadfile"]["tmp_name"], $target_file);
      echo "<h3>File Successfully Uploaded</h3>";
   }
      */
?>