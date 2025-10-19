<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="style.css">
  <!-----------------------------------مكتبة supabase--------------->

  <script src="https://cdn.jsdelivr.net/npm/@supabase/supabase-js@2"></script>

  <!----------------------مكتبة sweetalert---------------------->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <title>Document</title>
</head>
<body>
  <?php
  include('sidbar_head.php');
?>
 <!-- الشريط الجانبي ------------------------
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
------------------------------->
  <!-- المحتوى الرئيسي -->
   
<main class="content">
  <div class="header">
    <h1>قائمة الموظفين</h1>
  </div>

  <table>
    <thead>
      <tr>
        <th>الرقم</th>
        <th>الاسم</th>
        <th>الوظيفة</th>
        <th>الحالة</th>
        <th>الخيارات</th>
      </tr>
    </thead>
    <tbody id="employeesTable">
      <tr><td colspan="5">  جاري التحميل.......</td></tr>
    </tbody>
  </table>
</main>


<!-- نافذة إضافة موظف -->
<div id="popupEmp" class="popupemp">
  <div class="popup-content">
    <h2> اضافة موظف جديد</h2>
    <input type="text" id="empName" placeholder="اسم الموظف" required><br>
    <input type="text" id="role" placeholder="الوظيفة" required> <br>
    <input type="text" id="active" placeholder="الحالة" required> <br>

    <div class="buttons">
      <button onclick="addEmployee(event)">اضافة</button>
      <button class="cancel" onclick="cancelEmployeeForm()">إلغاء</button>
    </div>
  </div>
  </div>

    

     <!------------------------ربط js----------------------->
  <script src="script.js" defer></script>


</body>
</html>