<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ผลการคำนวณ BMI</title>
</head>
<body>

<?php
function calculateBMI($weight, $height_cm) {
    $height_m = $height_cm / 100;
    return $weight / ($height_m * $height_m);
}

function bmiMeaning($bmi) {
    if ($bmi < 18.5) {
        return "ผอม : ควรรับประทานอาหารให้ครบ 5 หมู่";
    } elseif ($bmi < 23) {
        return "ปกติ : สุขภาพดี ควรรักษาไว้";
    } elseif ($bmi < 25) {
        return "ท้วม : ควรออกกำลังกายมากขึ้น";
    } elseif ($bmi < 30) {
        return "อ้วนระดับ 1 : ควรควบคุมอาหาร";
    } else {
        return "อ้วนระดับ 2 : ควรปรึกษาแพทย์";
    }
}

date_default_timezone_set("Asia/Bangkok");

$fullname = $_POST['fullname'];
$birthday = $_POST['birthday'];
$weight   = $_POST['weight'];
$height   = $_POST['height'];

$birthDate = new DateTime($birthday);
$today     = new DateTime();
$age       = $today->diff($birthDate);

$bmi = calculateBMI($weight, $height);
$bmi_format = number_format($bmi, 2);
?>

<h2>ผลการประเมินดัชนีมวลกาย (BMI)</h2>

ชื่อ-สกุล : <?= $fullname ?><br>
วันเกิด : <?= $birthday ?><br>
อายุ : <?= $age->y ?> ปี <?= $age->d ?> วัน <?= $age->m ?> เดือน<br><br>

น้ำหนัก : <?= $weight ?> กิโลกรัม<br>
ส่วนสูง : <?= $height ?> เซนติเมตร<br><br>

ค่า BMI : <b><?= $bmi_format ?></b><br><br>

ผลการแปลค่า BMI : <br>
<b><?= bmiMeaning($bmi); ?></b>

<br><br>
<a href="bmi_form.php">ย้อนกลับ</a>

</body>
</html>
