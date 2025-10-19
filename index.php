<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>لوحة التحكم - الهيئة القومية لتوزيع الكهرباء</title>

  <!-- ربط ملف CSS الخارجي -->
  <link rel="stylesheet" href="style.css">

   <!----------------------مكتبة sweetalert---------------------->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <!------------- مكتبة Supabase -------------->
  <script src="https://cdn.jsdelivr.net/npm/@supabase/supabase-js@2"></script>

</head>

<body>
  <?php
  include('sidbar_head.php');
  
  ?>

    <!-- بطاقات الإحصاءات -->
    <section class="stats">
      <div class="card"><h3>البلاغات الكلية</h3><p class="num" id="totalReports">...</p></div>
      <div class="card"><h3>قيد المعالجة</h3><p class="num" id="inProgress">...</p></div>
      <div class="card"><h3>تم الحل</h3><p class="num" id="doneReports">...</p></div>
    <!---- <div class="card"><h3>الموظفون النشطون</h3><p class="num" id="activeEmployees">...</p></div>--->
    </section>

    <!-- جدول البلاغات -->
    <section class="reports" id="reports-section">
      <h2>أحدث البلاغات</h2>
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
    </section>

    <!-- الفوتر -->
    <footer class="footer">
      © الهيئة القومية لتوزيع الكهرباء
    </footer>
  </main>



<!------------------------ربط js----------------------->
  <script src="script.js" defer></script> 


</body>
</html>
