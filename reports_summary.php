<!DOCTYPE html>
<html lang="ar">
<head>
  <meta charset="UTF-8">
  <title>تقارير البلاغات</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="style.css">
     <!--  Supabase & JavaScript Logic -->
  <script src="https://cdn.jsdelivr.net/npm/@supabase/supabase-js@2"></script>

  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<!-------------------مكتبة تحميل ملف XLSX.js------------------->
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
<!----------------------------مكتبة تحميلpdf------------
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
------------------------------------------------------------------------------------------------>


  <!-- 🎨 تنسيق CSS Inline --------------->
  <style>
  

    #filters {
      margin: 20px;
      padding: 5px;
      display: flex;
      justify-content: center;
      gap: 8px;
      flex-wrap: wrap;
    }
  

    #filters button, #searchByDate {
      padding: 8px 12px;
      border: none;
      background: #457b9d;
      color: white;
      cursor: pointer;
      border-radius: 5px;
      transition: 0.3s;
    }

    #filters button:hover {
      background: #0a3b5e;
      font-size: 18px;
    }
    #filters input{
      width: 130px;
    }

    #downloadCSV, #downloadJSON, #downloadChart {
      padding: 10px 14px;
      background: #38b000;
      color: white;
      border: none;
      margin: 5px;
      cursor: pointer;
      border-radius: 5px;
      font-size: 20px;
    }

    #downloadCSV:hover, #downloadJSON:hover {
      background: #2d6a4f;
    }

    #chartContainer {
      width: 80%;
      margin: 30px auto;
      background: white;
      padding: 15px;
      box-shadow: 0px 2px 8px rgba(0,0,0,0.2);
      border-radius: 8px;
    }
  </style>
  

</head>
<body >
  <?php
  include('sidbar_head.php');
?>

  <!-- ✅ رأس الصفحة --
  <header>
    <h1>📊 لوحة تقارير البلاغات</h1>
  </header>
------------------------->
  <!-- ✅ فلاتر الوقت -->
  <section id="filters">
    <button data-filter="today">بلاغات اليوم</button>
    <button data-filter="week">بلاغات الأسبوع الماضي</button>
    <button data-filter="month">بلاغات الشهر الماضي</button>
    <button data-filter="all">كل البلاغات</button>
    <input type="date" id="customDate">
    <button id="searchByDate" >بحث بتاريخ محدد</button>
  </section>

  <!-- ✅ جدول عرض البيانات -->
  <section>
    <table border="1" id="reportsTable">
      <thead>
        <tr>
          <th>#</th>
          <th>نوع البلاغ</th>
          <th>الوصف</th>
          <th>تاريخ الإدخال</th>
        </tr>
      </thead>
      <tbody>
        <!-- سيتم تعبئة البيانات تلقائيًا -->
      </tbody>
    </table>
  </section>

  <!-- ✅ زر تحميل التقارير -->
  <section>
    <button id="downloadCSV">📥 تحميل exel</button>
    <button id="downloadJSON">📥 تحميل pdf</button> 

  </section>

  <!-- ✅ إحصاء أنواع البلاغات -->
  <section id="chartContainer">
    <h2>📈 أكثر أنواع البلاغات شيوعًا</h2>
   <canvas id="reportChart"></canvas>  
<button id="downloadChart">📥 تحميل الرسم البياني</button>
  </section>



  <script>
    
    //=========  الربط مع قاعدة البيانات=================
    
// ==========================
const SUPABASE_URL = "https://zkfdonpyyviirdcqhxag.supabase.co";
const SUPABASE_KEY =
  "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJzdXBhYmFzZSIsInJlZiI6InprZmRvbnB5eXZpaXJkY3FoeGFnIiwicm9sZSI6ImFub24iLCJpYXQiOjE3NTU1NDgxMDMsImV4cCI6MjA3MTEyNDEwM30.Pswo0EZR2AenoLkENTFN4wU_q5WCdhrpbRcqloypCtk";
const supabase = window.supabase.createClient(SUPABASE_URL, SUPABASE_KEY);

    // مصفوفة لتخزين البلاغات محليًا

  let reports = [];
  const tbody = document.querySelector('#reportsTable tbody');
  const downloadCSV = document.getElementById('downloadCSV');
  const downloadJSON = document.getElementById('downloadJSON');
  const chartCanvas = document.getElementById('reportChart');
  const btnToday = document.querySelector('[data-filter="today"]');
  const btnWeek = document.querySelector('[data-filter="week"]');
  const btnMonth = document.querySelector('[data-filter="month"]');
  const btnAll = document.querySelector('[data-filter="all"]');
  const customDateInput = document.getElementById('customDate');
  const btnSearchByDate = document.getElementById('searchByDate');

  let chart;
  let currentFilter = 'all';
  let customDate = null;

  // دالة مساعدة لتنسيق التاريخ بالأرقام فقط: YYYY-MM-DD HH:MM
  function formatDateNumeric(dateStr) {
    const d = new Date(dateStr);
    const pad = n => n.toString().padStart(2, '0');
    const yyyy = d.getFullYear();
    const mm = pad(d.getMonth() + 1);
    const dd = pad(d.getDate());
    const hh = pad(d.getHours());
    const min = pad(d.getMinutes());
    return `${yyyy}-${mm}-${dd} ${hh}:${min}`;
  }

  // دالة فلترة محسنة لكل الأزرار
  function filterReports() {
    if (currentFilter === 'all') return reports; // عرض كل البلاغات بدون فلترة

    const today = new Date();
    today.setHours(0,0,0,0);

    return reports.filter(r => {
      const created = new Date(r.created_at);
      created.setHours(0,0,0,0);

      if (currentFilter === 'today') return created.getTime() === today.getTime();

      if (currentFilter === 'week') {
        const oneWeekAgo = new Date(today);
        oneWeekAgo.setDate(today.getDate() - 7);
        return created >= oneWeekAgo && created <= today;
      }

      if (currentFilter === 'month') {
        const oneMonthAgo = new Date(today);
        oneMonthAgo.setDate(today.getDate() - 30);
        return created >= oneMonthAgo && created <= today;
      }

      if (currentFilter === 'custom' && customDate) {
        // تصحيح UTC: تحويل التاريخ المحدد إلى نطاق يوم كامل UTC
        const start = new Date(customDate + "T00:00:00Z");
        const end = new Date(customDate + "T23:59:59Z");
        return created >= start && created <= end;
      }

      return true;
    });
  }

  // عرض الجدول والـ Chart بعد الفلترة
  function renderFiltered() {
    const filtered = filterReports();
    renderTable(filtered);
    renderChart(filtered);
  }

  function renderTable(list) {
    tbody.innerHTML = '';
    list.forEach((r, i) => {
      const tr = document.createElement('tr');
      tr.innerHTML = `
        <td>${i+1}</td>
        <td>${r.type}</td>
        <td>${r.description || ''}</td>
        <td>${formatDateNumeric(r.created_at)}</td>
      `;
      tbody.appendChild(tr);
    });
  }

  function renderChart(list) {
    const counts = {};
    list.forEach(r => counts[r.type] = (counts[r.type] || 0) + 1);

    const labels = Object.keys(counts);
    const data = Object.values(counts);

    if(chart) chart.destroy();

    chart = new Chart(chartCanvas, {
      type: 'bar',
      data: { labels, datasets:[{label:'عدد البلاغات', data, backgroundColor:'#0096c7'}] },
      options: { responsive:true, plugins:{legend:{display:false}} }
    });
  }

  // ربط أزرار الفلترة
  btnToday.addEventListener('click', () => { currentFilter='today'; customDate=null; renderFiltered(); });
  btnWeek.addEventListener('click', () => { currentFilter='week'; customDate=null; renderFiltered(); });
  btnMonth.addEventListener('click', () => { currentFilter='month'; customDate=null; renderFiltered(); });
  btnAll.addEventListener('click', () => { currentFilter='all'; customDate=null; renderFiltered(); });
  btnSearchByDate.addEventListener('click', () => {
    if(customDateInput.value){
      currentFilter='custom';
      customDate = customDateInput.value;
      renderFiltered();
    }
  });

  // تحميل CSV
  /*downloadCSV.addEventListener('click', () => {
    const list = filterReports();
    const cols = ['id','type','description','created_at'];
    const rows = [cols.join(',')].concat(
      list.map(r => cols.map(c=>`"${(r[c]||'').toString().replace(/"/g,'""')}"`).join(','))
    );
    const blob = new Blob([rows.join('\n')], {type:'text/csv'});
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a'); a.href=url; a.download='reports.csv'; a.click(); URL.revokeObjectURL(url);
  });    */

downloadCSV.addEventListener('click', () => {
  const list = filterReports(); // ✅ جلب البيانات

  // ✅ تحديد الأعمدة المطلوبة كما في CSV
  const cols = ['id', 'type', 'description', 'created_at'];

  // ✅ تجهيز البيانات بنفس ترتيب الأعمدة
  const formattedData = list.map(item => {
    return {
      id: item.id || '',
      type: item.type || '',
      description: item.description || '',
      created_at: item.created_at || ''
    };
  });

  // ✅ إنشاء ملف Excel
  const worksheet = XLSX.utils.json_to_sheet(formattedData, { header: cols });
  const workbook = XLSX.utils.book_new();
  XLSX.utils.book_append_sheet(workbook, worksheet, "Reports");

  // ✅ تنزيل ملف Excel
  XLSX.writeFile(workbook, "reports.xlsx");
});


/*
  // تحميل JSON
  downloadJSON.addEventListener('click', () => {
    const list = filterReports();
    const blob = new Blob([JSON.stringify(list, null, 2)], {type:'application/json'});
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a'); a.href=url; a.download='reports.json'; a.click(); URL.revokeObjectURL(url);
  });
   */
// تحميل PDF
downloadJSON.addEventListener('click', async () => {
  const { jsPDF } = window.jspdf; // ✅ مكتبة jsPDF
  const list = filterReports(); // ✅ نفس الدالة الحالية التي تجلب البيانات

  const pdf = new jsPDF(); // ✅ إنشاء ملف PDF جديد
  let y = 10; // مسافة السطر في الـ PDF

  // ✅ تحويل البيانات إلى نص داخل الـ PDF
  list.forEach((item, index) => {
    pdf.text(`Report #${index + 1}: ${JSON.stringify(item)}`, 10, y);
    y += 10;
    if (y > 280) { // إذا امتلأت الصفحة
      pdf.addPage();
      y = 10;
    }
  });

  // ✅ حفظ الملف كـ PDF 
  pdf.save('reports.pdf');
});




  //تحميل الرسم البياني
  const downloadChartBtn = document.getElementById('downloadChart');

downloadChartBtn.addEventListener('click', () => {
  if(chart){
    const url = chart.toBase64Image(); // تحويل الرسم إلى صورة Base64
    const a = document.createElement('a');
    a.href = url;
    a.download = 'chart.png'; // اسم الملف
    a.click();
  }
});


  // تحميل البيانات عند فتح الصفحة
  loadReports();

  async function loadReports() {
    const { data, error } = await supabase
      .from('reports')
      .select('id,type,description,created_at');

    if(error){
      console.error('خطأ في جلب البلاغات:', error);
      return;
    }

    reports = data;
    renderFiltered();
  }

</script>




</body>
</html>

