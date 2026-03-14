<?php
require_once 'Database/db_connect.php';

// ==========================================
// ฟังก์ชันช่วย
// ==========================================
function calculateAge(string $dob): int {
    return (int)(new DateTime($dob))->diff(new DateTime())->y;
}

function classifyBMI(float $bmi): array {
    if ($bmi < 18.5) {
        return [
            'status' => 'น้ำหนักน้อย / ผอมเกินไป',
            'color'  => '#3b82f6',
            'bg'     => '#eff6ff',
            'border' => '#93c5fd',
            'advice' => 'ควรเพิ่มปริมาณอาหารที่มีประโยชน์ เช่น โปรตีนจากเนื้อสัตว์ ไข่ ถั่ว และคาร์โบไฮเดรตเชิงซ้อน พร้อมออกกำลังกายเพื่อเสริมสร้างกล้ามเนื้อ และควรปรึกษาแพทย์หรือนักโภชนาการ',
            'icon'   => '📉',
            'tip'    => 'เน้นอาหารโปรตีนสูง + คาร์บเชิงซ้อน',
        ];
    } elseif ($bmi <= 22.9) {
        return [
            'status' => 'น้ำหนักปกติ (สุขภาพดี)',
            'color'  => '#16a34a',
            'bg'     => '#f0fdf4',
            'border' => '#86efac',
            'advice' => 'ยอดเยี่ยม! รักษาระดับนี้ไว้ด้วยการรับประทานอาหารที่หลากหลายครบ 5 หมู่ ออกกำลังกายสม่ำเสมออย่างน้อย 150 นาทีต่อสัปดาห์ และนอนหลับพักผ่อนให้เพียงพอ 7–8 ชั่วโมงต่อคืน',
            'icon'   => '✅',
            'tip'    => 'รักษาสมดุลด้วยการออกกำลังกายสม่ำเสมอ',
        ];
    } elseif ($bmi <= 24.9) {
        return [
            'status' => 'น้ำหนักเกินเล็กน้อย (ท้วม)',
            'color'  => '#ca8a04',
            'bg'     => '#fefce8',
            'border' => '#fde047',
            'advice' => 'ควรปรับลดอาหารที่มีไขมันและน้ำตาลสูง เพิ่มผักและผลไม้ในมื้ออาหาร และเพิ่มกิจกรรมทางกายอย่างน้อย 30 นาทีต่อวัน เช่น เดินเร็ว ว่ายน้ำ หรือปั่นจักรยาน',
            'icon'   => '⚠️',
            'tip'    => 'ลดน้ำตาล + เพิ่มกิจกรรมทางกาย 30 นาที/วัน',
        ];
    } elseif ($bmi <= 29.9) {
        return [
            'status' => 'อ้วน (ระดับ 1)',
            'color'  => '#ea580c',
            'bg'     => '#fff7ed',
            'border' => '#fdba74',
            'advice' => 'ควรพบแพทย์หรือนักโภชนาการเพื่อวางแผนลดน้ำหนักอย่างปลอดภัย ลดอาหารจานด่วนและเครื่องดื่มหวาน เพิ่มการออกกำลังกายแบบแอโรบิก และติดตามผลอย่างสม่ำเสมอ',
            'icon'   => '🔶',
            'tip'    => 'ปรึกษาแพทย์ + วางแผนลดน้ำหนักอย่างปลอดภัย',
        ];
    } else {
        return [
            'status' => 'อ้วนมาก (ระดับ 2)',
            'color'  => '#dc2626',
            'bg'     => '#fef2f2',
            'border' => '#fca5a5',
            'advice' => 'ภาวะนี้เพิ่มความเสี่ยงต่อโรคเบาหวาน ความดันโลหิตสูง และโรคหัวใจ ควรพบแพทย์โดยเร็วเพื่อรับการประเมินสุขภาพและโปรแกรมลดน้ำหนักที่เหมาะสม',
            'icon'   => '🔴',
            'tip'    => 'ควรพบแพทย์โดยเร็วที่สุด',
        ];
    }
}

function thaiDate(string $date): string {
    $months = ['','ม.ค.','ก.พ.','มี.ค.','เม.ย.','พ.ค.','มิ.ย.','ก.ค.','ส.ค.','ก.ย.','ต.ค.','พ.ย.','ธ.ค.'];
    [$y, $m, $d] = explode('-', $date);
    return (int)$d . ' ' . $months[(int)$m] . ' ' . ((int)$y + 543);
}

// ==========================================
// ตรวจสอบว่ามาจาก POST เท่านั้น
// ==========================================
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$fullname = trim($_POST['fullName'] ?? '');
$dob      = trim($_POST['dob']      ?? '');
$weight   = (float)($_POST['weight'] ?? 0);
$height   = (float)($_POST['height'] ?? 0);

// Validate
if (!$fullname || !$dob || $weight <= 0 || $height <= 0) {
    header('Location: index.php?error=' . urlencode('กรุณากรอกข้อมูลให้ครบถ้วนและถูกต้อง'));
    exit;
}

// คำนวณ
$age      = calculateAge($dob);
$height_m = $height / 100;
$bmi      = round($weight / ($height_m * $height_m), 2);
$classify = classifyBMI($bmi);

// บันทึกลง DB
try {
    $stmt = $pdo->prepare("
        INSERT INTO bmi_records (fullname, dob, age, weight, height, bmi, status, advice)
        VALUES (:fullname, :dob, :age, :weight, :height, :bmi, :status, :advice)
    ");
    $stmt->execute([
        ':fullname' => $fullname,
        ':dob'      => $dob,
        ':age'      => $age,
        ':weight'   => $weight,
        ':height'   => $height,
        ':bmi'      => $bmi,
        ':status'   => $classify['status'],
        ':advice'   => $classify['advice'],
    ]);
    $record_id = $pdo->lastInsertId();
} catch (PDOException $e) {
    header('Location: index.php?error=' . urlencode('บันทึกข้อมูลไม่สำเร็จ: ' . $e->getMessage()));
    exit;
}

// น้ำหนักเป้าหมาย (BMI 18.5–22.9)
$ideal_min = round(18.5 * $height_m * $height_m, 1);
$ideal_max = round(22.9 * $height_m * $height_m, 1);
$c = $classify;
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="utf-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>ผลลัพธ์ BMI | HealthCheck Thai</title>
<script src="https://cdn.tailwindcss.com?plugins=forms"></script>
<link rel="preconnect" href="https://fonts.googleapis.com"/>
<link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;600;700;800&display=swap" rel="stylesheet"/>
<style>
  body { font-family: 'Sarabun', sans-serif; }
  .card-shadow { box-shadow: 0 10px 25px -5px rgba(0,0,0,.08), 0 4px 10px -6px rgba(0,0,0,.06); }
  .fade-in { animation: fadeIn .5s ease both; }
  .slide-up { animation: slideUp .5s ease both; }
  .slide-up-2 { animation: slideUp .5s .1s ease both; }
  .slide-up-3 { animation: slideUp .5s .2s ease both; }
  @keyframes fadeIn  { from { opacity:0; } to { opacity:1; } }
  @keyframes slideUp { from { opacity:0; transform:translateY(20px); } to { opacity:1; transform:translateY(0); } }
  .bmi-number { font-size: 5rem; font-weight: 900; line-height: 1; letter-spacing: -2px; }
</style>
</head>
<body class="min-h-screen text-slate-800 antialiased" style="background:<?= $c['bg'] ?>">

<!-- NAV -->
<nav class="bg-white border-b border-gray-100 sticky top-0 z-50">
  <div class="max-w-3xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between">
    <div class="flex items-center gap-2">
      <svg class="w-7 h-7 text-sky-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"/>
      </svg>
      <span class="text-lg font-bold text-sky-800">HealthCheck Thai</span>
    </div>
    <span class="text-xs text-gray-400 bg-gray-100 px-3 py-1 rounded-full">รหัสบันทึก #<?= $record_id ?></span>
  </div>
</nav>

<!-- PAGE HEADER -->
<header class="bg-white border-b border-gray-100 py-6 fade-in">
  <div class="max-w-3xl mx-auto px-4 text-center">
    <p class="text-sm text-gray-400 uppercase tracking-widest mb-1">ผลการประเมิน</p>
    <h1 class="text-2xl font-extrabold text-gray-800">ดัชนีมวลกาย (BMI) ของคุณ</h1>
  </div>
</header>

<main class="max-w-3xl mx-auto px-4 sm:px-6 py-8 space-y-6">

  <!-- ===== BMI HERO CARD ===== -->
  <div class="slide-up bg-white rounded-2xl card-shadow overflow-hidden border" style="border-color:<?= $c['border'] ?>">
    <!-- top accent bar -->
    <div class="h-2" style="background:<?= $c['color'] ?>"></div>

    <div class="p-8">
      <div class="flex flex-col sm:flex-row items-center gap-8">

        <!-- BMI Circle -->
        <div class="flex flex-col items-center justify-center w-48 h-48 rounded-full shrink-0"
             style="background:<?= $c['bg'] ?>; border:4px solid <?= $c['border'] ?>">
          <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">ค่า BMI</p>
          <div class="bmi-number" style="color:<?= $c['color'] ?>"><?= number_format($bmi, 1) ?></div>
        </div>

        <!-- Status & Info -->
        <div class="flex-1 text-center sm:text-left space-y-3">
          <div>
            <p class="text-xs text-gray-400 mb-1">สถานะ</p>
            <p class="text-2xl font-extrabold" style="color:<?= $c['color'] ?>"><?= $c['icon'] ?> <?= htmlspecialchars($c['status']) ?></p>
          </div>
          <div class="grid grid-cols-2 gap-3 pt-1">
            <div class="bg-gray-50 rounded-xl px-4 py-3">
              <p class="text-xs text-gray-400">น้ำหนักเป้าหมาย</p>
              <p class="font-bold text-gray-700"><?= $ideal_min ?> – <?= $ideal_max ?> <span class="font-normal text-xs text-gray-400">กก.</span></p>
            </div>
            <div class="bg-gray-50 rounded-xl px-4 py-3">
              <p class="text-xs text-gray-400">น้ำหนักปัจจุบัน</p>
              <p class="font-bold text-gray-700"><?= $weight ?> <span class="font-normal text-xs text-gray-400">กก.</span></p>
            </div>
          </div>
          <?php if ($bmi >= 18.5 && $bmi <= 22.9): ?>
            <p class="text-sm font-semibold text-green-600">✓ น้ำหนักของคุณอยู่ในเกณฑ์เป้าหมายแล้ว!</p>
          <?php elseif ($bmi < 18.5): ?>
            <p class="text-sm font-semibold" style="color:<?= $c['color'] ?>">
              ควรเพิ่มน้ำหนักอีกประมาณ <?= round($ideal_min - $weight, 1) ?> กก.
            </p>
          <?php else: ?>
            <p class="text-sm font-semibold" style="color:<?= $c['color'] ?>">
              ควรลดน้ำหนักประมาณ <?= round($weight - $ideal_max, 1) ?> กก.
            </p>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>

  <!-- ===== ข้อมูลผู้ใช้ ===== -->
  <div class="slide-up-2 bg-white rounded-2xl card-shadow border border-gray-100 p-6">
    <h2 class="font-bold text-gray-700 text-sm uppercase tracking-wider mb-4 flex items-center gap-2">
      <svg class="w-4 h-4 text-sky-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"/>
      </svg>
      ข้อมูลผู้รับการประเมิน
    </h2>
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 text-sm">
      <div class="bg-gray-50 rounded-xl p-3">
        <p class="text-xs text-gray-400 mb-1">ชื่อ-นามสกุล</p>
        <p class="font-semibold text-gray-800"><?= htmlspecialchars($fullname) ?></p>
      </div>
      <div class="bg-gray-50 rounded-xl p-3">
        <p class="text-xs text-gray-400 mb-1">วันเกิด</p>
        <p class="font-semibold text-gray-800"><?= thaiDate($dob) ?></p>
      </div>
      <div class="bg-gray-50 rounded-xl p-3">
        <p class="text-xs text-gray-400 mb-1">อายุ</p>
        <p class="font-semibold text-gray-800"><?= $age ?> ปี</p>
      </div>
      <div class="bg-gray-50 rounded-xl p-3">
        <p class="text-xs text-gray-400 mb-1">ส่วนสูง</p>
        <p class="font-semibold text-gray-800"><?= $height ?> <span class="text-gray-400 font-normal text-xs">ซม.</span></p>
      </div>
    </div>
  </div>

  <!-- ===== คำแนะนำ ===== -->
  <div class="slide-up-3 rounded-2xl card-shadow border p-6" style="background:<?= $c['bg'] ?>; border-color:<?= $c['border'] ?>">
    <h2 class="font-bold text-sm uppercase tracking-wider mb-3 flex items-center gap-2" style="color:<?= $c['color'] ?>">
      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"/>
      </svg>
      คำแนะนำสำหรับคุณ
    </h2>
    <div class="bg-white rounded-xl p-4 border" style="border-color:<?= $c['border'] ?>">
      <p class="text-xs font-semibold mb-2" style="color:<?= $c['color'] ?>">💡 <?= $c['tip'] ?></p>
      <p class="text-gray-700 leading-relaxed text-sm"><?= htmlspecialchars($c['advice']) ?></p>
    </div>
    <p class="text-xs text-gray-400 mt-3 text-center">* ค่า BMI เป็นเพียงเครื่องมือประเมินเบื้องต้น ควรปรึกษาแพทย์เพื่อการวินิจฉัยที่ถูกต้อง</p>
  </div>

  <!-- ===== เกณฑ์ BMI ===== -->
  <div class="bg-white rounded-2xl card-shadow border border-gray-100 p-6">
    <h2 class="font-bold text-gray-700 text-sm uppercase tracking-wider mb-4">เกณฑ์อ้างอิง BMI</h2>
    <ul class="space-y-2 text-sm">
      <?php
      $ranges = [
        ['ผอมเกินไป',                   '< 18.5',      '#3b82f6','#eff6ff','#bfdbfe'],
        ['น้ำหนักปกติ (สุขภาพดี)',      '18.5 – 22.9', '#16a34a','#f0fdf4','#86efac'],
        ['น้ำหนักเกินเล็กน้อย (ท้วม)', '23.0 – 24.9', '#ca8a04','#fefce8','#fde047'],
        ['อ้วน ระดับ 1',                '25.0 – 29.9', '#ea580c','#fff7ed','#fdba74'],
        ['อ้วนมาก ระดับ 2',             '≥ 30.0',      '#dc2626','#fef2f2','#fca5a5'],
      ];
      foreach ($ranges as [$label, $range, $rcolor, $rbg, $rborder]):
        // ไฮไลท์แถวที่ตรงกับผล BMI ของผู้ใช้
        $active = false;
        if ($label === 'ผอมเกินไป'                   && $bmi < 18.5)               $active = true;
        if ($label === 'น้ำหนักปกติ (สุขภาพดี)'      && $bmi >= 18.5 && $bmi <= 22.9) $active = true;
        if ($label === 'น้ำหนักเกินเล็กน้อย (ท้วม)'  && $bmi >= 23.0 && $bmi <= 24.9) $active = true;
        if ($label === 'อ้วน ระดับ 1'                && $bmi >= 25.0 && $bmi <= 29.9) $active = true;
        if ($label === 'อ้วนมาก ระดับ 2'             && $bmi >= 30.0)               $active = true;
      ?>
      <li class="flex justify-between items-center px-3 py-2 rounded-lg <?= $active ? 'ring-2' : '' ?>"
          style="background:<?= $rbg ?>; border-left:4px solid <?= $rcolor ?>; <?= $active ? "ring-color:{$rcolor};" : '' ?>">
        <span style="color:<?= $rcolor ?>" class="font-medium flex items-center gap-1">
          <?php if ($active): ?><span class="text-xs">◀ คุณอยู่ที่นี่</span><?php endif; ?>
          <?= $label ?>
        </span>
        <span class="text-xs font-bold" style="color:<?= $rcolor ?>"><?= $range ?></span>
      </li>
      <?php endforeach; ?>
    </ul>
  </div>

  <!-- ===== ปุ่มกลับหน้าหลัก ===== -->
  <div class="pt-2 pb-6">
    <a href="index.php"
      class="w-full flex justify-center items-center gap-2 bg-white hover:bg-gray-50 border-2 border-gray-200 hover:border-sky-300 text-gray-700 hover:text-sky-700 font-bold py-4 rounded-2xl card-shadow transition-all hover:-translate-y-0.5">
      <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path d="M10 19l-7-7m0 0l7-7m-7 7h18" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"/>
      </svg>
      กลับหน้าหลัก
    </a>
  </div>

</main>

<!-- FOOTER -->
<footer class="bg-white border-t border-gray-100 py-8">
  <div class="max-w-3xl mx-auto px-4 flex flex-col md:flex-row justify-between items-center gap-3 text-sm text-gray-400">
    <p>© <?= date('Y') ?> Thanik Plabsongkhram. สงวนลิขสิทธิ์.</p>
  </div>
</footer>

</body>
</html>
