<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Student Records</title>
</head>
<body>

<?php
$file = "students.txt";

// -------- SAVE NEW RECORD --------
if (isset($_POST['save'])) {

   
    $id     = htmlspecialchars($_POST['IdNum']);
    $fname  = htmlspecialchars($_POST['FirstName']);
    $lname  = htmlspecialchars($_POST['LastName']);
    $course = htmlspecialchars($_POST['Course']);
    $year = htmlspecialchars($_POST['Year']);

   
    $line = "$id | $fname | $lname | $course | $year\n";

    
    $handle = fopen($file, "a");
    fwrite($handle, $line);
    fclose($handle);

    echo "<p>Student saved!</p>";
}

// -------- CLEAR ALL RECORDS --------
if (isset($_POST['clear'])) {
   
    $handle = fopen($file, "w");
    fclose($handle);
    echo "<p>All records cleared!</p>";
}

// -------- DISPLAY CURRENT RECORDS --------
if (file_exists($file)) {
    echo "<h3>Registered Students</h3><pre>";
    echo htmlspecialchars(file_get_contents($file));
    echo "</pre>";
}
?>

<p><a href="index.php">Back to Registration Form</a></p>

</body>
</html>