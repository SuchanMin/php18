<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ประมวลผลด้านมวลกาย</title>
</head>
<body>
    <h1>ประมวลผลด้านมวลกาย</h1>
    <form action = "bmi_result.php"  method = "post">

    ชื่อ-สกุล : <br>
    <input type = "text" name ="fullname" required> <br> <br>

    วันเกิด : <br>
    <input type = "date" name ="birthday" require><br><br>

    น้ำหนัก (กิโกกรัม) : <br>
    <input type ="number" name ="weight" step ="0.1" require><br><br>

    ส่วนสูง (เซนติเมตร) : <br>
    <input type ="number" name ="height" step ="0.1" require><br><br>

    <input type="submit" value="Calculate BMI">

</from>
</body>
</html> 