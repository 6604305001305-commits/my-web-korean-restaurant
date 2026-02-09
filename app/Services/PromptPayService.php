<?php

namespace App\Services;

use SimpleSoftwareIO\QrCode\Facades\QrCode;

class PromptPayService
{
    // ฟังก์ชันสำหรับเรียกใช้จาก Controller
    public function generateQR($target, $amount = null)
    {
        // 1. สร้าง Payload (รหัส PromptPay)
        $payload = $this->generatePayload($target, $amount);

        // 2. สร้างรูป QR Code (ใช้ SVG เพื่อแก้ปัญหา Error Imagick)
        // ไม่ต้องใช้ base64_encode แล้ว เพราะ SVG เป็น Text
        return QrCode::format('svg')
            ->size(400)
            ->margin(1)
            ->generate($payload);
    }

    // --- ส่วนคำนวณรหัส PromptPay (เหมือนเดิม) ---

    private function generatePayload($target, $amount = null)
    {
        $target = $this->formatTarget($target);

        $data = [
            '00' => '01',
            '01' => $amount ? '12' : '11',
            '29' => '0016A000000677010111' . $this->f('01', $target),
            '53' => '764',
            '58' => 'TH',
        ];

        if ($amount) {
            $data['54'] = number_format($amount, 2, '.', '');
        }

        $payload = $this->serialize($data) . '6304';
        $payload .= $this->crc16($payload);

        return $payload;
    }

    private function formatTarget($target)
    {
        $target = preg_replace('/[^0-9]/', '', $target);
        if (strlen($target) >= 10 && substr($target, 0, 1) == '0') {
            return '0066' . substr($target, 1);
        }
        return $target;
    }

    private function f($id, $value)
    {
        return $id . sprintf('%02d', strlen($value)) . $value;
    }

    private function serialize($data)
    {
        $str = '';
        foreach ($data as $id => $value) {
            $str .= $this->f($id, $value);
        }
        return $str;
    }

    private function crc16($data)
    {
        $crc = 0xFFFF;
        for ($i = 0; $i < strlen($data); $i++) {
            $x = (($crc >> 8) ^ ord($data[$i])) & 0xFF;
            $x ^= $x >> 4;
            $crc = (($crc << 8) ^ ($x << 12) ^ ($x << 5) ^ $x) & 0xFFFF;
        }
        return strtoupper(sprintf('%04x', $crc));
    }
}
