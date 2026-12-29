<?php
declare(strict_types=1);

// ปัญหาที่ 5 ใบแจ้งหนี้ครบกำหนดเมื่อไร
// ไฟล์ตั้งต้น: พนักงานนับวันด้วยมือและพิมพ์ข้อมูลเอง ให้โปรแกรมทำแทน

date_default_timezone_set('Asia/Bangkok');

$invoiceNo    = 42;
$invoiceDate  = '2027-01-15';
$creditDays   = 45;
$customerName = '  ร้านข้าวมันไก่ป้าแดง  ';

$thaiMonths = ['', 'มกราคม', 'กุมภาพันธ์', 'มีนาคม', 'เมษายน', 'พฤษภาคม', 'มิถุนายน',
               'กรกฎาคม', 'สิงหาคม', 'กันยายน', 'ตุลาคม', 'พฤศจิกายน', 'ธันวาคม'];

// TODO 1: เลขที่เอกสาร INV-00042 ด้วย str_pad
$docNo = 'INV-' . str_pad((string)$invoiceNo, 5, '0', STR_PAD_LEFT);

// TODO 2: ตัดช่องว่างชื่อลูกค้า แล้วตรวจว่าไม่เกิน 30 ตัวอักษรด้วย mb_strlen
$cleanCustomerName = trim($customerName);
$nameLength        = mb_strlen($cleanCustomerName, 'UTF-8');
$nameStatus        = ($nameLength <= 30) ? "ผ่าน ({$nameLength} ตัวอักษร)" : "เกินกำหนด ({$nameLength} ตัวอักษร)";

// TODO 3: หาวันครบกำหนดด้วย DateTimeImmutable และ modify
$issueDateObj = new DateTimeImmutable($invoiceDate);
$dueDateObj   = $issueDateObj->modify("+{$creditDays} days");

// TODO 4: แสดงวันที่ออกและวันครบกำหนดแบบไทย พ.ศ.
$formatThaiDate = function (DateTimeImmutable $date) use ($thaiMonths): string {
    $day   = (int)$date->format('j');
    $month = $thaiMonths[(int)$date->format('n')];
    $year  = (int)$date->format('Y') + 543;
    return "{$day} {$month} {$year}";
};

echo "เลขที่: {$docNo}\n";
echo "ลูกค้า: {$cleanCustomerName} [{$nameStatus}]\n";
echo "วันที่ออก: " . $formatThaiDate($issueDateObj) . "\n";
echo "ครบกำหนด ({$creditDays} วัน): " . $formatThaiDate($dueDateObj) . "\n";