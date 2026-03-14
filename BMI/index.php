<?php
$error = $_GET['error'] ?? '';
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="utf-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>คำนวณ BMI | HealthCheck Thai</title>
<script src="https://cdn.tailwindcss.com?plugins=forms"></script>
<link rel="preconnect" href="https://fonts.googleapis.com"/>
<link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;600;700;800&display=swap" rel="stylesheet"/>
<style>
  body { font-family: 'Sarabun', sans-serif; }
  .card-shadow { box-shadow: 0 10px 25px -5px rgba(0,0,0,.08), 0 4px 10px -6px rgba(0,0,0,.06); }
  .gradient-bg { background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%); }
</style>
</head>
<body class="bg-gray-50 text-slate-800 antialiased min-h-screen">

<!-- NAV -->
<nav class="bg-white border-b border-gray-100 sticky top-0 z-50">
  <div class="max-w-5xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between">
    <div class="flex items-center gap-2">
      <svg class="w-8 h-8 text-sky-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"/>
      </svg>
      <span class="text-xl font-bold text-sky-800 tracking-tight">HealthCheck Thai</span>
    </div>
  </div>
</nav>

<!-- HERO -->
<header class="gradient-bg py-10 border-b border-sky-100">
  <div class="max-w-5xl mx-auto px-4 text-center">
    <h1 class="text-3xl md:text-4xl font-extrabold text-sky-800 mb-2">โปรแกรมคำนวณดัชนีมวลกาย (BMI)</h1>
    <p class="text-sky-600 font-light">กรอกข้อมูลด้านล่างเพื่อคำนวณและบันทึกผล BMI ของคุณ</p>
  </div>
</header>

<!-- MAIN -->
<main class="max-w-5xl mx-auto px-4 sm:px-6 py-10 grid lg:grid-cols-12 gap-8 items-start">

  <!-- FORM CARD -->
  <section class="lg:col-span-7 bg-white p-8 rounded-2xl card-shadow border border-gray-100">
    <div class="flex items-center gap-3 mb-7">
      <div class="p-3 bg-sky-100 rounded-full text-sky-600">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"/>
        </svg>
      </div>
      <h2 class="text-xl font-bold text-gray-800">กรอกข้อมูลส่วนตัว</h2>
    </div>

    <?php if ($error): ?>
      <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-700 rounded-xl text-sm font-medium flex items-center gap-2">
        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"/>
        </svg>
        <?= htmlspecialchars($error) ?>
      </div>
    <?php endif; ?>

    <form method="POST" action="result.php" id="bmiForm" class="space-y-5">

      <!-- ชื่อ-นามสกุล -->
      <div class="space-y-1">
        <label class="block text-sm font-semibold text-gray-700" for="fullName">
          ชื่อ-นามสกุล <span class="text-red-500">*</span>
        </label>
        <input type="text" id="fullName" name="fullName" required
          placeholder="เช่น นายสมชาย ใจดี"
          class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-sky-500 focus:ring-2 focus:ring-sky-100 outline-none transition-all"/>
      </div>

      <!-- วันเกิด + อายุ -->
      <div class="grid grid-cols-2 gap-4">
        <div class="space-y-1">
          <label class="block text-sm font-semibold text-gray-700" for="dob">
            วันเกิด <span class="text-red-500">*</span>
          </label>
          <input type="date" id="dob" name="dob" required
            max="<?= date('Y-m-d') ?>"
            class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-sky-500 focus:ring-2 focus:ring-sky-100 outline-none transition-all"/>
        </div>
        <div class="space-y-1">
          <label class="block text-sm font-semibold text-gray-700">อายุ (คำนวณอัตโนมัติ)</label>
          <div id="agePreview"
            class="w-full px-4 rounded-xl border border-dashed border-gray-200 bg-gray-50 text-gray-400 text-sm h-[50px] flex items-center">
            — กรอกวันเกิดเพื่อดูอายุ —
          </div>
        </div>
      </div>

      <!-- น้ำหนัก + ส่วนสูง -->
      <div class="grid grid-cols-2 gap-4">
        <div class="space-y-1">
          <label class="block text-sm font-semibold text-gray-700" for="weight">
            น้ำหนัก <span class="text-red-500">*</span>
          </label>
          <div class="relative">
            <input type="number" id="weight" name="weight" required step="0.1" min="1" max="300"
              placeholder="0.0"
              class="w-full px-4 py-3 pr-14 rounded-xl border border-gray-200 focus:border-sky-500 focus:ring-2 focus:ring-sky-100 outline-none transition-all"/>
            <span class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 text-sm font-medium">กก.</span>
          </div>
        </div>
        <div class="space-y-1">
          <label class="block text-sm font-semibold text-gray-700" for="height">
            ส่วนสูง <span class="text-red-500">*</span>
          </label>
          <div class="relative">
            <input type="number" id="height" name="height" required min="50" max="300"
              placeholder="0"
              class="w-full px-4 py-3 pr-14 rounded-xl border border-gray-200 focus:border-sky-500 focus:ring-2 focus:ring-sky-100 outline-none transition-all"/>
            <span class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 text-sm font-medium">ซม.</span>
          </div>
        </div>
      </div>

      <!-- ปุ่ม Clear + Submit -->
      <div class="grid grid-cols-2 gap-4 pt-2">
        <button type="button" id="clearBtn"
          class="w-full border-2 border-gray-200 hover:border-red-300 bg-white hover:bg-red-50 text-gray-600 hover:text-red-600 font-bold py-3.5 rounded-xl transition-all flex justify-center items-center gap-2">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path d="M6 18L18 6M6 6l12 12" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"/>
          </svg>
          ล้างข้อมูล
        </button>
        <button type="submit"
          class="w-full bg-sky-600 hover:bg-sky-700 text-white font-bold py-3.5 rounded-xl shadow-lg shadow-sky-200 transition-all hover:-translate-y-0.5 flex justify-center items-center gap-2">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"/>
          </svg>
          ยืนยันและคำนวณ
        </button>
      </div>

    </form>
  </section>

  <!-- SIDEBAR -->
  <aside class="lg:col-span-5 space-y-6">
    <div class="bg-white p-7 rounded-2xl card-shadow border border-gray-100">
      <h3 class="text-base font-bold text-gray-800 mb-4 flex items-center gap-2">
        <svg class="w-5 h-5 text-sky-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"/>
        </svg>
        เกณฑ์ BMI สำหรับคนเอเชีย
      </h3>
      <ul class="space-y-2 text-sm">
        <?php
        $ranges = [
          ['ผอมเกินไป',                   '< 18.5',      '#3b82f6','#eff6ff','#bfdbfe'],
          ['น้ำหนักปกติ (สุขภาพดี)',      '18.5 – 22.9', '#16a34a','#f0fdf4','#86efac'],
          ['น้ำหนักเกินเล็กน้อย (ท้วม)', '23.0 – 24.9', '#ca8a04','#fefce8','#fde047'],
          ['อ้วน ระดับ 1',                '25.0 – 29.9', '#ea580c','#fff7ed','#fdba74'],
          ['อ้วนมาก ระดับ 2',             '≥ 30.0',      '#dc2626','#fef2f2','#fca5a5'],
        ];
        foreach ($ranges as [$label, $range, $color, $bg, $border]): ?>
        <li class="flex justify-between items-center px-3 py-2 rounded-lg"
            style="background:<?= $bg ?>; border-left:4px solid <?= $color ?>">
          <span style="color:<?= $color ?>" class="font-medium"><?= $label ?></span>
          <span class="text-xs font-bold" style="color:<?= $color ?>"><?= $range ?></span>
        </li>
        <?php endforeach; ?>
      </ul>
      <p class="text-xs text-gray-400 mt-3">* ใช้เกณฑ์ WHO สำหรับประชากรเอเชีย</p>
    </div>

    <div class="bg-sky-700 text-white p-6 rounded-2xl card-shadow">
      <h3 class="font-bold text-base mb-3">📐 สูตรคำนวณ BMI</h3>
      <div class="bg-sky-800 rounded-xl p-3 text-center font-mono text-sm">
        BMI = น้ำหนัก (กก.) ÷ ส่วนสูง² (ม.)
      </div>
      <p class="text-sky-200 text-sm mt-3">เช่น หนัก 65 กก. สูง 170 ซม. → 65 ÷ 1.70² = <strong>22.5</strong></p>
    </div>
  </aside>

</main>

<!-- FOOTER -->
<footer class="bg-white border-t border-gray-100 py-8">
  <div class="max-w-5xl mx-auto px-4 flex flex-col md:flex-row justify-between items-center gap-3 text-sm text-gray-400">
    <p>© <?= date('Y') ?> Thanik Plabsongkhram. สงวนลิขสิทธิ์.</p>
  </div>
</footer>

<script>
  // อายุ Preview
  document.getElementById('dob').addEventListener('change', function () {
    const dob   = new Date(this.value);
    const today = new Date();
    const el    = document.getElementById('agePreview');
    if (!this.value || dob > today) {
      el.textContent = '— กรอกวันเกิดเพื่อดูอายุ —';
      el.className = 'w-full px-4 rounded-xl border border-dashed border-gray-200 bg-gray-50 text-gray-400 text-sm h-[50px] flex items-center';
      return;
    }
    let years  = today.getFullYear() - dob.getFullYear();
    let months = today.getMonth()    - dob.getMonth();
    let days   = today.getDate()     - dob.getDate();
    if (days   < 0) months--;
    if (months < 0) { years--; months += 12; }
    el.textContent = years + ' ปี ' + Math.abs(months) + ' เดือน';
    el.className = 'w-full px-4 rounded-xl border border-sky-200 bg-sky-50 text-sky-700 font-semibold text-sm h-[50px] flex items-center';
  });

  // Clear Button
  document.getElementById('clearBtn').addEventListener('click', function () {
    document.getElementById('bmiForm').reset();
    const el = document.getElementById('agePreview');
    el.textContent = '— กรอกวันเกิดเพื่อดูอายุ —';
    el.className = 'w-full px-4 rounded-xl border border-dashed border-gray-200 bg-gray-50 text-gray-400 text-sm h-[50px] flex items-center';
  });
</script>

</body>
</html>
