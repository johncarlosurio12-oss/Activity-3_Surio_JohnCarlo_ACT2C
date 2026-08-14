<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Activity#3: Grade Evaluation</title>
</head>
<body>
<?php

$Subject_1 = "MAD";
$grade1 = 96;

$Subject_2 = "DSA";
$grade2 = 95;

$Subject_3 = "IM";
$grade3 = 94;

$Subject_4 = "DCN";
$grade4 = 89;

$Subject_5 = "WA";
$grade5 = 97;

$average = ($grade1 + $grade2 + $grade3 + $grade4 + $grade5) / 5;

if ($average >= 90) {
    $letter = "A";
} elseif ($average >= 80) {
    $letter = "B";
} elseif ($average >= 70) {
    $letter = "C";
} elseif ($average >= 60) {
    $letter = "D";
} else {
    $letter = "F";
}

if ($average >= 74.5) {
    $remark = "Passed";
} else {
    $remark = "Failed";
}

echo"Grade Evaluation<br><br>";

echo "$Subject_1 : $grade1<br>";
echo "$Subject_2 : $grade2<br>";
echo "$Subject_3 : $grade3<br>";
echo "$Subject_4 : $grade4<br>";
echo "$Subject_5 : $grade5<br><br>";

echo "Average: " . number_format($average, 2) . "<br>";
echo "Letter Grade: $letter<br>";
echo "Remark: $remark";

?>
</body>
</html>