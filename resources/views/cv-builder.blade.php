@include("partials.language-switcher")
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إنشاء CV للسائق | Edriouche Truck Job</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f8; margin: 0; padding: 20px; color: #222; }
        .container { max-width: 850px; margin: auto; background: #fff; padding: 25px; border-radius: 20px; }
        h1, h2 { text-align: center; }
        .intro { text-align: center; line-height: 1.9; font-size: 17px; }
        .section { margin-top: 25px; padding: 20px; background: #f8fafc; border-radius: 15px; }
        label { display: block; margin-top: 12px; font-weight: bold; }
        input, textarea, select { width: 100%; box-sizing: border-box; padding: 12px; margin-top: 6px; border: 1px solid #ccc; border-radius: 10px; font-size: 16px; }
        textarea { min-height: 90px; }
        .button { display: inline-block; margin: 8px; padding: 13px 20px; background: #1f2937; color: white; text-decoration: none; border-radius: 10px; border: 0; cursor: pointer; font-size: 16px; }
        .buttons { text-align: center; margin-top: 25px; }
        .note { margin-top: 20px; padding: 15px; background: #fff8e1; border-radius: 12px; line-height: 1.9; }
        @media print {
            body { background: #fff; padding: 0; }
            .container { max-width: none; padding: 0; }
            .buttons, .intro, .language-switcher { display: none !important; }
            .section { break-inside: avoid; background: #fff; border: 1px solid #ddd; }
            input, textarea, select { border: 0; border-bottom: 1px solid #bbb; border-radius: 0; padding: 6px 0; }
        }
    </style>
</head>
<body>
<div class="container">
    <h1>🚛 إنشاء CV احترافي للسائق</h1>
    <p class="intro">أنشئ مسودة CV منظمة تساعدك على تقديم نفسك لشركات النقل بطريقة واضحة ومهنية. اكتب معلومات صحيحة فقط، ولا تضف خبرة أو شهادة لا تملكها.</p>
    <form id="driver-cv-form">
        <div class="section">
            <h2>👤 المعلومات الشخصية</h2>
            <label>الاسم الكامل</label><input type="text" name="full_name" autocomplete="name" placeholder="اكتب اسمك الكامل">
            <label>رقم الهاتف</label><input type="tel" name="phone" autocomplete="tel" placeholder="مثال: +212 ...">
            <label>البريد الإلكتروني</label><input type="email" name="email" autocomplete="email" placeholder="example@email.com">
            <label>المدينة</label><input type="text" name="city" placeholder="مثال: طنجة">
            <label>الجنسية</label><input type="text" name="nationality" placeholder="مثال: مغربي">
        </div>
        <div class="section">
            <h2>🪪 رخصة السياقة</h2>
            <label>فئة الرخصة</label><input type="text" name="licence_category" placeholder="مثال: C / C+E">
            <label>سنة الحصول على الرخصة</label><input type="text" name="licence_year" placeholder="مثال: 2020">
            <label>بطاقة السائق المهنية</label>
            <select name="professional_card"><option value="">اختر</option><option>نعم</option><option>لا</option><option>قيد التكوين</option></select>
        </div>
        <div class="section">
            <h2>🚚 الخبرة المهنية</h2>
            <label>سنوات الخبرة</label><input type="text" name="experience_years" placeholder="مثال: 3 سنوات">
            <label>أنواع الشاحنات التي قدتها</label><textarea name="truck_types" placeholder="مثال: شاحنات مقطورة، Volvo، Scania..."></textarea>
            <label>أنواع النقل</label><textarea name="transport_types" placeholder="مثال: نقل البضائع، التبريد، مواد البناء..."></textarea>
            <label>الخبرة المهنية والشركات السابقة</label><textarea name="work_history" placeholder="اذكر الشركات السابقة والمهام التي قمت بها"></textarea>
        </div>
        <div class="section">
            <h2>📜 الشهادات والتكوين</h2>
            <label>الشهادات والتكوينات</label><textarea name="training" placeholder="مثال: ADR، تكوين مهني، سلامة الطرق..."></textarea>
            <label>شهادات إضافية</label><textarea name="certificates" placeholder="اكتب أي شهادة مرتبطة بالعمل"></textarea>
        </div>
        <div class="section">
            <h2>🌍 اللغات</h2>
            <label>اللغات ومستواك فيها</label><textarea name="languages" placeholder="مثال: العربية: ممتاز — الفرنسية: جيد — الإسبانية: متوسط"></textarea>
        </div>
        <div class="section">
            <h2>⭐ المهارات المهنية</h2>
            <label>مهاراتك</label><textarea name="skills" placeholder="مثال: السلامة، فحص الشاحنة، تثبيت الحمولة، الالتزام بالمواعيد..."></textarea>
        </div>
        <div class="section">
            <h2>🎯 الهدف المهني</h2>
            <label>الوظيفة التي تبحث عنها</label><textarea name="career_objective" placeholder="مثال: سائق شاحنة C+E في نقل البضائع"></textarea>
        </div>
        <div class="note"><strong>⚠️ مهم:</strong> لا تضع معلومات غير صحيحة في سيرتك الذاتية. الشركة قد تطلب إثبات الخبرة أو الشهادات أثناء التوظيف.</div>
        <div class="buttons">
            <button type="button" class="button" id="cv-print-button">🖨️ طباعة / حفظ PDF</button>
            <a class="button" href="/companies">🇲🇦 العودة إلى شركات المغرب</a>
            <a class="button" href="/">🏠 الرئيسية</a>
        </div>
    </form>
</div>
<script>
(function () {
    var form = document.getElementById('driver-cv-form');
    var printButton = document.getElementById('cv-print-button');
    var started = false;
    if (!form || !printButton) return;

    form.addEventListener('input', function () {
        if (started) return;
        started = true;
        if (typeof window.gtag === 'function') {
            window.gtag('event', 'cv_builder_start', { page_path: window.location.pathname, transport_type: 'beacon' });
        }
    });

    printButton.addEventListener('click', function () {
        if (typeof window.gtag === 'function') {
            window.gtag('event', 'cv_pdf_export', { page_path: window.location.pathname, transport_type: 'beacon' });
        }
        window.print();
    });
})();
</script>
</body>
</html>
