<?php
require 'connect.php';
echo 'Connected';

if ($_SERVER['REQUEST_METHOD']==="POST") {
	$title = trim($_POST['title']??'');
	$pages = trim($_POST['pages']??'');
	$error='';
	if ($title==='') {
		$error="title_error";
	}
	if ($pages===''||(float)$pages<0) {
		$error="title_error";
	}

	if ($error='') {
		$sql = 'insert into exam_books(title,pages) values (?,?)';
		$stmt = $stmt->prepare($sql);
		$stmt-> execute([$title,$pages,$id]);
	}
}

?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" type="text/css" href="style.css">
	<title>exam</title>
</head>
<body>
<h1>Mock Exam</h1>
<?php 
try {
  $sql = "SELECT * FROM exam_books";
  // Execute the SQL query
  $result = $pdo->query($sql);
  // Process the result set
  if ($result->rowCount() > 0) {
    
    // Output data of each row
    while($row = $result->fetch()) {
    echo "<div class='container'> ";
    echo "<div>";
      echo "<p>Title:". htmlspecialchars($row['title'])." </p> ";
      echo "<p>Pages:" . htmlspecialchars($row['pages']). "</p> ";
      echo "</div>";
      echo "</div>";
    }
    
    unset($result);
  } else {
    echo "No records found.";
  }
} catch(PDOException $e) {
  echo "Error: " . $e->getMessage();
}
?>


</div>
</body>
</html>