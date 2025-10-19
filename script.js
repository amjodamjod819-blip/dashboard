// ==========================
// مكتبة Supabase 
// ==========================
const SUPABASE_URL = "https://zkfdonpyyviirdcqhxag.supabase.co";
const SUPABASE_KEY =
  "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJzdXBhYmFzZSIsInJlZiI6InprZmRvbnB5eXZpaXJkY3FoeGFnIiwicm9sZSI6ImFub24iLCJpYXQiOjE3NTU1NDgxMDMsImV4cCI6MjA3MTEyNDEwM30.Pswo0EZR2AenoLkENTFN4wU_q5WCdhrpbRcqloypCtk";
const supabase = window.supabase.createClient(SUPABASE_URL, SUPABASE_KEY);

// ==========================
// إظهار وإخفاء نافذة البلاغات
// ==========================
function showForm() {
  document.getElementById("popup").style.display = "flex";
}
function cancelForm() {
  document.getElementById("popup").style.display = "none";
}

// ==========================
// إرسال بلاغ جديد
// ==========================
async function submitReport(e) {
  e.preventDefault();
  const area = document.getElementById("area").value;
  const type = document.getElementById("type").value;
  const description = document.getElementById("description").value;

  const { error } = await supabase
    .from("reports")
    .insert([{ area, type, description, status: "in_progress" }]);

  if (error) {
    alert("❌ حدث خطأ أثناء إرسال البلاغ");
    console.error(error);
  } else {
    alert("✅ تم إرسال البلاغ بنجاح");
    cancelForm();
    loadDashboardData();
  }
}

/*=====================احصاء البلاغات=====================*/
async function fetchReportStats() {
  try {
    // إجمالي البلاغات
    let { count: total, error: totalError } = await supabase
      .from('reports')
      .select('*', { count: 'exact', head: true });
    
    if (totalError) throw totalError;
    document.getElementById('totalReports').textContent = total;

    // البلاغات قيد المعالجة (status = 'in_progress')
    let { count: inProgress, error: inProgressError } = await supabase
      .from('reports')
      .select('*', { count: 'exact', head: true })
      .eq('status', 'in_progress');
    
    if (inProgressError) throw inProgressError;
    document.getElementById('inProgress').textContent = inProgress;

    // البلاغات التي تم حلها (status = 'done')
    let { count: done, error: doneError } = await supabase
      .from('reports')
      .select('*', { count: 'exact', head: true })
      .eq('status', 'done');

    if (doneError) throw doneError;
    document.getElementById('doneReports').textContent = done;

  } catch (err) {
    console.error("Error fetching report stats:", err);
  }
}

// استدعاء الدالة عند تحميل الصفحة
fetchReportStats();




// ==========================
// حذف بلاغ
// ==========================
async function deleteReport(id) {
  if (!confirm("هل أنت متأكد من حذف هذا البلاغ؟")) return;
  const { error } = await supabase.from("reports").delete().eq("id", id);

  if (error) {
    alert("❌ حدث خطأ أثناء الحذف");
    console.error(error);
  } else {
    alert("✅ تم الحذف بنجاح");
    loadDashboardData();
  }
}

// ==========================
// تحميل بيانات البلاغات (منسقة حسب الأعمدة)
// ==========================
async function loadDashboardData() {
  try {
    const { data: reports, error } = await supabase
      .from("reports")
      .select("*")
      .order("created_at", { ascending: false });

    if (error) throw error;

    const table = document.getElementById("reportsTable");
    table.innerHTML = "";

    reports.forEach(r => {
      const row = `
        <tr>
          <td>${r.status}</td>
          <td>${r.area}</td>
          <td>${r.id}</td>
          <td>${r.type}</td>
          <td>
            <button class="delete-btn" onclick="deleteReport(${r.id})">🗑 حذف</button>
          </td>
        </tr>`;
      table.innerHTML += row;
    });

    if (reports.length === 0)
      table.innerHTML = "<tr><td colspan='5'>لا توجد بلاغات</td></tr>";
  } catch (err) {
    console.error(err);
    document.getElementById("reportsTable").innerHTML =
      "<tr><td colspan='5'>حدث خطأ أثناء تحميل البيانات</td></tr>";
  }
}

// ==========================
// نافذة الموظفين
// ==========================
function showEmployeeForm() {
  document.getElementById("popupEmp").style.display = "flex";
}
function cancelEmployeeForm() {
  document.getElementById("popupEmp").style.display = "none";
}

// ==========================
// إضافة موظف جديد
// ==========================

  async function addEmployee(e) {
  e.preventDefault();

  const name = document.getElementById("empName").value.trim();
  const role = document.getElementById("role").value.trim();
  const active = document.getElementById("active").value === "true";

  //  التحقق قبل التنفيذ
  if (name === "" || role === "") {
    Swal.fire({
      icon: "warning",
      title: "⚠ تنبيه",
      text: "يرجى ملء جميع الحقول قبل الإضافة.",
      timer: 2000,
      confirmButtonText: "حسنًا"
    });
    return; // ← إيقاف الإضافة نهائيًا إذا فارغ
  }

  const { error } = await supabase
    .from("employees")
    .insert([{ name, role, active }]);

  if (error) {
    Swal.fire({
      icon: "error",
      title: "❌ خطأ!",
      text: "حدث خطأ أثناء الإضافة، حاول مرة أخرى.",
      confirmButtonText: "حسنًا",
    });
    console.error(error);
  } else {
    Swal.fire({
      icon: "success",
      title: "✅ تم بنجاح!",
      text: "تم إضافة الموظف بنجاح.",
      timer: 2000,
      showConfirmButton: false,
    });
    cancelEmployeeForm();
    loadEmployees();
  }
}
      




// ==========================
// حذف موظف
// ==========================

async function deleteEmployee(id) {
  Swal.fire({
    title: "هل أنت متأكد؟",
    text: "لن تتمكن من استرجاع هذا الموظف بعد الحذف!",
    icon: "warning",
    showCancelButton: true,
    confirmButtonText: "نعم، احذف",
    cancelButtonText: "إلغاء",
  }).then(async (result) => {
    if (result.isConfirmed) {
      const { error } = await supabase.from("employees").delete().eq("id", id);

      if (error) {
        Swal.fire({
          icon: "error",
          title: "❌ خطأ!",
          text: "تعذر حذف الموظف، حاول مرة أخرى.",
        });
      } else {
        Swal.fire({
          icon: "success",
          title: "✅ تم الحذف!",
          text: "تم حذف الموظف بنجاح.",
          timer: 1500,
          showConfirmButton: false,
        });
        loadEmployees(); // ← لتحديث القائمة بعد الحذف
      }
    }
  });
}


// ==========================
// تحميل بيانات الموظفين
// ==========================
async function loadEmployees() {
  try {
    const { data: employees, error } = await supabase
      .from("employees")
      .select("*")
      .order("created_at", { ascending: false });

    if (error) throw error;

    const tbody = document.getElementById("employeesTable");
    tbody.innerHTML = "";

    employees.forEach(emp => {
      const row = `
        <tr>
          <td>${emp.id}</td>
          <td>${emp.name}</td>
          <td>${emp.role}</td>
          <td>${emp.active }</td>
          <td>
            <button class="delete-btn" onclick="deleteEmployee(${emp.id})">🗑 حذف</button>
          </td>
        </tr>`;
      tbody.innerHTML += row;
    });

    if (employees.length === 0)
      tbody.innerHTML = "<tr><td colspan='5'>لا يوجد موظفون</td></tr>";
  } catch (err) {
    console.error("خطأ عند تحميل الموظفين:", err);
  }
}
// ==========================
// تشغيل التحميل عند فتح الصفحة
// ==========================
loadDashboardData();
loadEmployees();


//================login===============

// عناصر HTML
const loginForm = document.getElementById('login-form');
const loginError = document.getElementById('login-error');
const registerForm = document.getElementById('register-form');
const regError = document.getElementById('register-error');
const regSuccess = document.getElementById('register-success');
const forgotBtn = document.getElementById('forgot-btn');
const forgotModal = document.getElementById('forgot-modal');
const closeModal = document.querySelector('.close');
const sendReset = document.getElementById('send-reset');
const forgotEmail = document.getElementById('forgot-email');
const forgotError = document.getElementById('forgot-error');
const forgotSuccess = document.getElementById('forgot-success');

// Switch login/register
const showRegisterBtn = document.getElementById('show-register');
const showLoginBtn = document.getElementById('show-login');
const loginBox = document.querySelector('.login-box');
const registerBox = document.getElementById('register-box');

showRegisterBtn.addEventListener('click', () => {
  loginBox.style.display = 'none';
  registerBox.style.display = 'block';
});


showLoginBtn.addEventListener('click', () => {
  registerBox.style.display = 'none';
  loginBox.style.display = 'block';
});


// تسجيل الدخول
loginForm.addEventListener('submit', async (e) => {
  e.preventDefault();
  loginError.textContent = '';
  const email = document.getElementById('login-email').value;
  const password = document.getElementById('login-password').value;

  const { data, error } = await supabase.auth.signInWithPassword({ email, password });
  if (error) {
    loginError.textContent = error.message;
  } else {
    window.location.href = 'index.php';
  }
});

// تسجيل مستخدم جديد

registerForm.addEventListener('submit', async (e) => {
  e.preventDefault();
  regError.textContent = '';
  regSuccess.textContent = '';

  const email = document.getElementById('reg-email').value;
  const password = document.getElementById('reg-password').value;

  const { data, error } = await supabase.auth.signUp({ email, password });
  if (error) {
    regError.textContent = error.message;
  } else {
    regSuccess.textContent = 'تم إنشاء الحساب بنجاح! يمكنك الآن تسجيل الدخول.';
  }
});


// فتح نافذة نسيت كلمة السر
forgotBtn.addEventListener('click', () => {
  forgotModal.style.display = 'block';
  forgotError.textContent = '';
  forgotSuccess.textContent = '';
});

// إغلاق النافذة
closeModal.addEventListener('click', () => { forgotModal.style.display = 'none'; });
window.onclick = function(event) { if (event.target == forgotModal) forgotModal.style.display = "none"; };

// إرسال رابط إعادة تعيين كلمة السر
sendReset.addEventListener('click', async () => {
  forgotError.textContent = '';
  forgotSuccess.textContent = '';
  const email = forgotEmail.value;
  if (!email) { forgotError.textContent = 'يرجى إدخال البريد الإلكتروني'; return; }

  const { data, error } = await supabase.auth.resetPasswordForEmail(email, { redirectTo: window.location.origin + '/index.html' });
  if (error) { forgotError.textContent = error.message; } 
  else { forgotSuccess.textContent = 'تم إرسال رابط إعادة التعيين إلى بريدك'; }
});






//--------=====-------------زر تسجيل الخروج--------=====-----------//


/*==================================
  function confirmLogout(e) {
    e.preventDefault(); // يمنع الانتقال مباشرة
    let confirmAction = confirm("هل تريد تسجيل الخروج؟");
    if (confirmAction) {
      window.location.href = "login.html"; // ضع هنا صفحة تسجيل الدخول
    }
    return false; // يمنع السلوك الافتراضي للرابط
  }
================================*/

