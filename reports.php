<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>البلاغات</title>
  <link rel="stylesheet" href="style.css">
  <script src="https://cdn.jsdelivr.net/npm/@supabase/supabase-js@2"></script>
</head>
<body>

<?php
  include('sidbar_head.php');
?>
    <!-- الشريط الجانبي --------------
  <aside class="sidebar">
  <div class="sidebar-header">
    <h2>الهيئة القومية</h2>
    <p>لتوزيع الكهرباء</p>
  </div>

  <nav class="menu">
    <a href="index.html" class="active">الصفحة الرئيسية</a>
    <a href="reports.html">البلاغات</a>
    <a href="emp.html">الموظفون</a>
    <a href="reports_summary.html">التقارير</a>
    <a href="settings.html">الإعدادات</a>
    <a href="#" class="logout">تسجيل الخروج</a>
  </nav>
</aside>
----------------------->
  <!-- المحتوى الرئيسي -->
  <main class="content">
    <h1>قائمة البلاغات</h1>

    <table>
        <thead>
          <tr>
            <th>الحالة</th>
            <th>المنطقة</th>
            <th>رمز البلاغ</th>
            <th>النوع</th>
            <th>خيارات</th>
          </tr>
        </thead>
        <tbody id="reportsTable">
          <tr><td colspan="5">جاري تحميل البيانات...</td></tr>
        </tbody>
      </table>
  </main>

     <!------------------------ربط js----------------------->
  <script src="script.js" defer></script>

</body>
</html>
