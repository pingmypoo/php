<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>การใช้ ๊User-define Fuction ฟังก์ชั่นสร้างขึ้นเอง</title>
</head>
<body>
    <?php
        echo "ผลบวกของ 10 กับ 20 คือ " . sum(10, 20) . "<br>";
        echo "ผลบวกของ 15 กับ 25 คือ " . sum(15, 25) . "<br>";
        $a = 30; $b = 45;
        echo "ผลบวกของ $a กับ $b คือ " . sum($a, $b) . "<br>";
        echo "<hr>";
        $num = 50;
        $new_value = add_five($num);
        echo "ค่าของ num ก่อนเรียกใช้ฟังก์ชั่น add_five() คือ $num<br>";
        echo "ค่าของ num หลังเรียกใช้ฟังก์ชั่น add_five() คือ $new_value<br>";

    ?>
    <h2>ตัวอย่าง function ที่มีพารามิเตอร์ตายตัว</h2>
    <?php
    //สร้าง function sumListNumbers ที่รับพารามิเตอร์หลายตัว
        function sumListofNumbers(...$x){
            $n = 0;
            $len = count($x);
            for($i=0; $i<$len; $i++){
                $n += $x[$i];

            }
            return $n;
        }
        //เรียกใช้
        echo "ผลบวกของตัวเลข 5, 10, 15 คือ " . sumListofNumbers(5, 10, 15) . "<br>";
        echo "ผลบวกของตัวเลข 1, 2, 3, 4, 5, 6, 7, 8, 9, 10 คือ "
            . sumListofNumbers(1, 2, 3, 4, 5, 6, 7, 8, 9, 10) . "<br>";
        
        //สร้างFunction รัยนามสกุล
        function myFamily($lastName, ...$firstNames){
            $len = count($firstNames);
            for($i=0; $i<$len; $i++){
                echo "สวัสดี คุณ " . $firstNames[$i]. " " . $lastName . "<br>";
            }
        }
        // เรียกใช้ Function myFamily
        myFamily("สวยใส", "นิก", "สมชาย", "สมหมาย", "สมศรี");
        
    ?>
    <h2>ตัวอย่างฟังก์ชั่นที่มีพารามิเตอร์ เริ่มต้น</h2>

    <?php
        function thai_date($strDate="now"){
            $strYear = date("Y", strtotime($strDate)) + 543;
            $strMonth = date("n", strtotime($strDate));
            $strDay = date("j", strtotime($strDate));

            $thaiMonthNames = ["", "มกราคม", "กุมภาพันธ์", "มีนาคม", 
                                "เมษายน", "พฤษภาคม", "มิถุนายน", 
                                "กรกฎาคม", "สิงหาคม", "กันยายน", 
                                "ตุลาคม", "พฤศจิกายน", "ธันวาคม"];

            $strMonthThai = $thaiMonthNames[$strMonth];
            return "$strDay $strMonthThai พ.ศ. $strYear";

        }
        echo thai_date("2025-12-11") . "<br>";
        echo thai_date(); //ใช้ค่าเริ่มต้น
    
    
    ?>
</body>
</html>

<?php //function php_udf
    function sum($num1, $num2){
        $result = $num1 + $num2;
        return $result;
    }
    function add_five($num){
        $value = $num + 5;
        return $value;
    }
?>