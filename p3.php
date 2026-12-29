<?php
declare(strict_types=1);

// ปัญหาที่ 3 ค่าคอมมิชชันผิดขั้น
// เงื่อนไขของร้าน: ต่ำกว่า 50,000 ได้ 2% · ตั้งแต่ 50,000 ได้ 3% · ตั้งแต่ 100,000 ได้ 5%
// ไฟล์ตั้งต้น: โค้ดเดิมที่พนักงานยอด 100,000 บาทร้องเรียนว่าได้แค่ 3%

$sales = 100000.0;

if ($sales >= 100000) {
    $rate = 0.05;
} elseif ($sales >= 50000) {
    $rate = 0.03;
} else {
    $rate = 0.02;
}

echo "ยอดขาย " . number_format($sales, 2) . " ได้อัตรา " . ($rate * 100) . "%\n";

// อธิบาย: ทำไมยอด 100,000 ได้ 3%
// เพราะ PHP เช็กเงื่อนไขจากบนลงล่าง และ 100,000 >= 50,000 เป็นจริงตั้งแต่เงื่อนไขแรก
// จึงกำหนด $rate = 0.03 แล้วข้าม elseif ($sales >= 100000) ไป


// TODO 1: เขียนใหม่ด้วย if/elseif ที่เรียงเงื่อนไขถูก
// TODO 2: เขียนอีกแบบด้วย match (true)
// TODO 3: ทดสอบทั้ง 2 แบบกับยอดเหล่านี้ แสดงอัตราและค่าคอมมิชชันด้วย number_format
$testSales = [49999.0, 50000.0, 100000.0];

echo "\n=== ทดสอบแบบที่ 1: if / elseif ===\n";
foreach ($testSales as $sales) {
    if ($sales >= 100000) {
        $rate = 0.05;
    } elseif ($sales >= 50000) {
        $rate = 0.03;
    } else {
        $rate = 0.02;
    }

    $commission = $sales * $rate;
    echo "ยอดขาย " . number_format($sales, 2)
        . " ได้อัตรา " . number_format($rate * 100, 0) . "%"
        . " ค่าคอมมิชชัน " . number_format($commission, 2) . " บาท\n";
}

echo "\n=== ทดสอบแบบที่ 2: match (true) ===\n";
foreach ($testSales as $sales) {
    $rate = match (true) {
        $sales >= 100000 => 0.05,
        $sales >= 50000  => 0.03,
        default          => 0.02,
    };

    $commission = $sales * $rate;
    echo "ยอดขาย " . number_format($sales, 2)
        . " ได้อัตรา " . number_format($rate * 100, 0) . "%"
        . " ค่าคอมมิชชัน " . number_format($commission, 2) . " บาท\n";
}

// หมายเหตุ 2 บรรทัด: แบบใดอ่านง่ายกว่า เพราะอะไร
// แบบ match (true) อ่านง่ายกว่า เพราะจับคู่เงื่อนไขกับค่าอัตราได้สั้นและชัดเจน ไม่มีปีกกาซ้อนกัน
// และคืนค่าใส่ตัวแปรได้โดยตรง จึงช่วยลดโอกาสลืมกำหนดค่าตัวแปรในบางเงื่อนไข