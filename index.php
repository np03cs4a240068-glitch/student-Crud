<?php
// 1. Connect
require "db.php";

// 2. Delete, create or update
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  if (isset($_POST["delete"])) {
    $stmt = $conn->prepare("DELETE FROM Students WHERE StudentID=?");
    $stmt->bind_param("i", $_POST["delete"]);
  } elseif (!empty($_POST["id"])) {
    $stmt = $conn->prepare("UPDATE Students SET Name=?, Age=?, City=? WHERE StudentID=?");
    $stmt->bind_param("sisi", $_POST["name"], $_POST["age"], $_POST["city"], $_POST["id"]);
  } else {
    $stmt = $conn->prepare("INSERT INTO Students (Name, Age, City) VALUES (?, ?, ?)");
    $stmt->bind_param("sis", $_POST["name"], $_POST["age"], $_POST["city"]);
  }
  $stmt->execute();
  header("Location: index.php");
  exit;
}

// 3. Load the student being edited
$edit = ["StudentID" => "", "Name" => "", "Age" => "", "City" => ""];
if (isset($_GET["edit"])) {
  $stmt = $conn->prepare("SELECT * FROM Students WHERE StudentID=?");
  $stmt->bind_param("i", $_GET["edit"]);
  $stmt->execute();
  $edit = $stmt->get_result()->fetch_assoc() ?: $edit;
}

// 4. Read all students
$result = $conn->query("SELECT * FROM Students");
function h($text) { return htmlspecialchars($text); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Student Records</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<h1>Student Records</h1>
<form method="post" action="index.php">
  <input type="hidden" name="id" value="<?= h($edit["StudentID"]) ?>">
  <label>Name <input name="name" value="<?= h($edit["Name"]) ?>" required></label>
  <label>Age <input name="age" type="number" min="1" value="<?= h($edit["Age"]) ?>" required></label>
  <label>City <input name="city" value="<?= h($edit["City"]) ?>" required></label>
  <button><?= $edit["StudentID"] ? "Save changes" : "Add student" ?></button>
</form>

<table>
  <tr><th>Name</th><th>Age</th><th>City</th><th>Actions</th></tr>
  <?php while ($row = $result->fetch_assoc()) { ?>
  <tr>
    <td><?= h($row["Name"]) ?></td>
    <td><?= h($row["Age"]) ?></td>
    <td><?= h($row["City"]) ?></td>
    <td>
      <a href="index.php?edit=<?= $row["StudentID"] ?>">Edit</a>
      <form method="post"><button name="delete" value="<?= $row["StudentID"] ?>">Delete</button></form>
    </td>
  </tr>
  <?php } ?>
</table>
</body>
</html>