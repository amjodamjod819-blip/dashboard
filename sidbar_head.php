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

  <!-- مكتبة Supabase -->
  <script src="https://cdn.jsdelivr.net/npm/@supabase/supabase-js@2"></script>

</head>

<body>
  <!-- الشريط الجانبي -->
  <aside class="sidebar">
  <div class="sidebar-header">
    <h2>الهيئة القومية</h2>
    <p>لتوزيع الكهرباء</p>
  </div>

  <nav class="menu">
    <a href="index.php" class="active">الصفحة الرئيسية</a>
    <a href="reports.php">البلاغات</a>
    <a href="emp.php">الموظفون</a>
    <a href="reports_summary.php">التقارير</a>
   <a href="#" id="open-settings">الإعدادات</a>
    
    <a href="#" class="logout" onclick="return confirmLogout(event)">تسجيل الخروج</a>

  </nav>
</aside>


  <!-- المحتوى الرئيسي -->
  <main class="main">
    <!-- الشريط العلوي -->
    <header class="topbar">
      <div class="search">
        <input type="text" id="a" placeholder="ابحث عن بلاغ أو اسم...">
        <button class="ser">بحث</button>
      </div>

      <!--  زر فتح نافذة إنشاء بلاغ واضافة موظف-->
       <button class="add-btn" onclick="showForm()">+اضافة بلاغ</button>
       <button class="add-btn" onclick="showEmployeeForm()">+ إضافة موظف</button>
    </header>



  <!-- ------- نافذة إنشاء بلاغ ---------->
  <div class="popup-overlay" id="popup">
    <div class="popup">
      <h2>إضافة بلاغ جديد</h2>
      <form onsubmit="submitReport(event)">
        <input type="text" id="area" placeholder="المنطقة" required>
        <input type="text" id="type" placeholder="نوع العطل" required>
        <textarea id="description" rows="4" placeholder="الوصف..." required></textarea>
        <button type="submit" class="send">إرسال البلاغ</button>
        <button type="button" class="cancel" onclick="cancelForm()">إلغاء</button>
      </form>
    </div>
  </div>

<!----------------نافذة اضافة موظف------------------------->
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

  
<!--=========== نافذة الإعدادات ===============-->
<div id="settings-modal" class="modal">
  <div class="modal-content">
    <span class="close-settings">&times;</span>
    <h3>الإعدادات</h3>

    <!-- تغيير كلمة المرور -->
    <div class="settings-section">
      <h4>تغيير كلمة المرور</h4>
      <input type="password" id="current-password" placeholder="كلمة المرور الحالية">
      <input type="password" id="new-password" placeholder="كلمة المرور الجديدة">
      <button id="change-password-btn">تغيير كلمة المرور</button>
      <p class="success" id="password-success"></p>
      <p class="error" id="password-error"></p>
    </div>

    <!-- الوضع الليلي -->
    <div class="settings-section">
      <h4>الوضع الليلي</h4>
      <button id="toggle-dark-mode">تبديل الوضع الليلي</button>
    </div>
  </div>
</div>
<!--=================نهاية نافذة الاعدادات==========================-->
 


<script>

  // Supabase setup


// فتح وإغلاق نافذة الإعدادات
const openSettingsBtn = document.getElementById("open-settings");
const settingsModal = document.getElementById("settings-modal");
const closeSettings = document.querySelector(".close-settings");

openSettingsBtn.addEventListener("click", () => settingsModal.style.display = "block");
closeSettings.addEventListener("click", () => settingsModal.style.display = "none");
window.addEventListener("click", (event) => {
  if(event.target == settingsModal) settingsModal.style.display = "none";
});

// تغيير كلمة المرور
const changePasswordBtn = document.getElementById("change-password-btn");
const currentPasswordInput = document.getElementById("current-password");
const newPasswordInput = document.getElementById("new-password");
const passwordSuccess = document.getElementById("password-success");
const passwordError = document.getElementById("password-error");

changePasswordBtn.addEventListener("click", async () => {
  passwordSuccess.textContent = "";
  passwordError.textContent = "";

  const currentPassword = currentPasswordInput.value.trim();
  const newPassword = newPasswordInput.value.trim();

  if(!currentPassword || !newPassword) {
    passwordError.textContent = "يرجى ملء جميع الحقول";
    return;
  }

  // إعادة تسجيل الدخول للتأكد من صحة كلمة المرور الحالية
  const user = supabase.auth.getUser();
  const email = (await user).data.user.email; // البريد الحالي للمستخدم

  const { error: loginError } = await supabase.auth.signInWithPassword({
    email: email,
    password: currentPassword
  });

  if(loginError) {
    passwordError.textContent = "كلمة المرور الحالية غير صحيحة";
    return;
  }

  // تغيير كلمة المرور
  const { error } = await supabase.auth.updateUser({ password: newPassword });

  if(error) {
    passwordError.textContent = error.message;
  } else {
    passwordSuccess.textContent = "تم تغيير كلمة المرور بنجاح!";
    currentPasswordInput.value = "";
    newPasswordInput.value = "";
  }
});

//============ ا=======================لوضع الليلي
/*===========
const toggleDarkModeBtn = document.getElementById("toggle-dark-mode");
toggleDarkModeBtn.addEventListener("click", () => {
  document.body.classList.toggle("dark-mode");
});
======================*/




/*==============زر تسجيل الخروج============= */


function confirmLogout(e) {
  e.preventDefault();

  Swal.fire({
    title: 'هل تريد تسجيل الخروج؟',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonText: 'نعم،تسجيل الخروج',
    cancelButtonText: 'إلغاء',
    reverseButtons: true
  }).then((result) => {
    if (result.isConfirmed) {
      window.location.href = "login.html"; // إعادة التوجيه
    }
  });

  return false;
}

</script>

<script src="script.js" defer></script>


</body>
</html>