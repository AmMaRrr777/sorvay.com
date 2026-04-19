<?php
// كلمة المرور الخاصة بك (غيِّرها إلى ما تريد)
$admin_password = 'Research2026';  // يمكنك تغييرها

session_start();
if (!isset($_POST['password']) && (!isset($_SESSION['survey_admin']) || $_SESSION['survey_admin'] !== true)) {
    // عرض نموذج دخول
    echo '<!DOCTYPE html>
    <html dir="rtl">
    <head><meta charset="UTF-8"><title>تسجيل الدخول للباحث</title><style>body{font-family:sans-serif;background:#eef;text-align:center;padding:4rem;}input{padding:0.8rem;margin:1rem;}</style></head>
    <body>
        <form method="POST">
            <h2>لوحة تحكم الباحث</h2>
            <input type="password" name="password" placeholder="كلمة المرور" autofocus>
            <button type="submit">دخول</button>
        </form>
    </body>
    </html>';
    if (isset($_POST['password']) && $_POST['password'] === $admin_password) {
        $_SESSION['survey_admin'] = true;
        header('Location: admin.php');
        exit;
    }
    exit;
}

// بعد التحقق نعرض البيانات
if (!file_exists('responses.json')) {
    echo "لا توجد بيانات بعد.";
    exit;
}
$data = json_decode(file_get_contents('responses.json'), true);
$total = count($data);
?>
<!DOCTYPE html>
<html dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>لوحة تحليل الاستبيان</title>
    <style>
        body{font-family:Tajawal, sans-serif;background:#f4f7fc;padding:2rem;}
        .container{max-width:1400px;margin:auto;background:white;border-radius:28px;padding:1.5rem;}
        table{width:100%;border-collapse:collapse;margin-top:1rem;}
        th,td{border:1px solid #ccc;padding:8px;text-align:center;vertical-align:top;}
        th{background:#0b2b3f;color:white;}
        .export-btn{background:#2c7da0;color:white;padding:0.5rem 1rem;border-radius:30px;text-decoration:none;}
        hr{margin:1rem 0;}
    </style>
</head>
<body>
<div class="container">
    <h1>📊 بيانات الاستبيان (<?= $total ?> مشارك)</h1>
    <a href="?export=csv" class="export-btn">📥 تصدير إلى CSV</a>
    <hr>
    <table>
        <tr><th>#</th><th>التاريخ</th><th>المحافظة</th><th>سنوات الخبرة</th><th>متوسط الإجابات (1-5)</th><th>تفاصيل</th></tr>
        <?php foreach($data as $idx => $resp): 
            $avg = array_sum($resp['answers']) / count($resp['answers']);
            $date = isset($resp['submitted_at']) ? $resp['submitted_at'] : '-';
            $region = $resp['demographics']['region'] ?? '-';
            $exp = $resp['demographics']['exp'] ?? '-';
        ?>
        <tr>
            <td><?= $idx+1 ?></td>
            <td><?= date('Y-m-d H:i', strtotime($date)) ?></td>
            <td><?= htmlspecialchars($region) ?></td>
            <td><?= htmlspecialchars($exp) ?></td>
            <td><?= round($avg,2) ?></td>
            <td><details><summary>عرض الإجابات</summary><pre><?= json_encode($resp['answers'], JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE) ?></pre></details></td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>
</body>
</html>
<?php
// تصدير CSV
if (isset($_GET['export']) && $_GET['export'] === 'csv') {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="survey_data.csv"');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['#', 'التاريخ', 'المحافظة', 'الجهة', 'الخبرة', 'الوظيفة', 'متوسط الدرجة', 'جميع الإجابات (JSON)']);
    foreach($data as $i=>$r){
        fputcsv($out, [
            $i+1,
            $r['submitted_at'],
            $r['demographics']['region'] ?? '',
            $r['demographics']['entity'] ?? '',
            $r['demographics']['exp'] ?? '',
            $r['demographics']['role'] ?? '',
            round(array_sum($r['answers'])/count($r['answers']),2),
            json_encode($r['answers'])
        ]);
    }
    exit;
}
?>