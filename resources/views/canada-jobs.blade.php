@php
$locale = app()->getLocale();
$rtl = $locale === 'ar';
$content = [
'ar' => [
'title' => 'العمل في كندا لسائقي الشاحنات',
'intro' => 'دليل عملي للسائق المغربي: البحث عن عروض رسمية، فهم قانون العمل والهجرة، والتحقق من شروط رخصة القيادة قبل اتخاذ أي قرار.',
'jobs' => '🔎 البحث عن عروض سائقي الشاحنات',
'jobs_text' => 'استخدم المصادر الحكومية، وتحقق من اسم صاحب العمل ومكان العمل والأجر وشروط التقديم. اختر الإعلانات التي تقبل المرشحين الدوليين.',
'foreign' => 'عروض مفتوحة للمرشحين من خارج كندا',
'temporary' => 'عروض برنامج العمال الأجانب المؤقتين',
'law' => '⚖️ قانون العمل والهجرة في كندا',
'permit' => '1. تصريح العمل',
'permit_text' => 'عرض العمل وحده لا يمنحك الحق في العمل. قد تحتاج إلى تصريح عمل خاص بصاحب العمل، وقد يحتاج صاحب العمل إلى LMIA إيجابي قبل تقديم طلبك. توجد استثناءات حسب البرنامج والحالة.',
'lmia' => '2. ما هو LMIA؟',
'lmia_text' => 'هو تقييم لسوق العمل قد يحتاجه صاحب العمل لتوظيف عامل أجنبي. عبارة LMIA requested تعني أن الطلب قُدّم أو طُلب، ولا تعني أن الموافقة صدرت أو أن تصريح العمل مضمون.',
'rights' => '3. حقوق العامل الأجنبي',
'rights_text' => 'تحمي القوانين الكندية العمال الأجانب. يجب دفع الأجر المتفق عليه واحترام قواعد السلامة وتسليمك نسخة من عقد العمل الموقّع. لا يجوز لصاحب العمل أو وكيل التوظيف أخذ جواز سفرك أو تصريح عملك أو تحميلك رسوم التوظيف المحظورة. احتفظ بنسخة من العقد والمراسلات.',
'licence' => '4. رخصة قيادة الشاحنات الثقيلة',
'licence_text' => 'الرخصة المغربية لا تمنح تلقائيًا حق قيادة شاحنة تجارية في كندا. تختلف شروط الاعتراف بالرخصة والتدريب والاختبارات حسب المقاطعة. مثال: أونتاريو تشترط على حامل رخصة تجارية من بلد آخر إكمال تدريب إلزامي لا يقل عن 103.5 ساعة قبل اختبار الطريق للحصول على Class A. كما تتطلب إجراءات الترخيص إثبات الإقامة القانونية والأهلية للعمل في أونتاريو. تحقق من الجهة الحكومية للمقاطعة قبل السفر أو قبول العرض.',
'francophone_title' => '5. مسار Mobilité francophone (C16) خارج كيبيك',
'francophone_text' => 'قد يتيح هذا المسار تصريح عمل مرتبطاً بصاحب العمل دون LMIA إذا كانت الوظيفة خارج كيبيك. يجب إثبات مستوى NCLC 5 على الأقل في التحدث والاستماع بالفرنسية. قبل التقديم، يرسل صاحب العمل عرض التوظيف عبر Employer Portal باستخدام رمز الإعفاء C16، ويدفع رسم امتثال صاحب العمل البالغ 230 دولاراً كندياً، ثم يسلّم العامل رقم العرض المكوّن من 7 أرقام. يمكن إثبات اللغة بنتائج TEF/TCF للتحدث والاستماع أو وثائق دراسة بالفرنسية؛ وصف اللغة بأنها جيدة لا يغني عن الإثبات. هذا مسار قانوني محتمل وليس عرض عمل أو ضماناً للتوظيف.',
'family_title' => '6. مرافقة الزوجة والأطفال',
'family_text' => 'قد تكون الزوجة مؤهلة لتصريح عمل مفتوح إذا كان العامل يحمل تصريحاً صالحاً، ويعمل أو سيعمل في NOC 73300 (سائقو شاحنات النقل) المدرج ضمن قائمة محددة من وظائف TEER 3، ويعيش أو يخطط للعيش والعمل في كندا، ويبقى تصريح العامل صالحاً 16 شهراً على الأقل بعد تقديم طلب الزوجة. الأطفال القاصرون القادمون من خارج كندا يجب أن يطلبوا تصريح دراسة قبل الدخول؛ وتوضح IRCC أن خطاب القبول غير مطلوب عندما يرافق الطفل والداً يتقدم بطلب تصريح عمل. لكل فرد شروطه وموافقته الخاصة.',
'age_title' => '7. أثر العمر على الإقامة الدائمة',
'age_text' => 'في عوامل الاختيار لبرنامج العامل الماهر الفدرالي (FSW)، يحصل من يبلغ 47 سنة فأكثر على صفر نقطة للعمر. لذلك يقلل العمر 56 عاماً من نقاط مسار الإقامة الدائمة القائم على النقاط، لكنه لا يعني وحده رفض تصريح عمل مؤقت عبر C16؛ فالتصريح المؤقت له شروط منفصلة.',
'francophone_source' => 'IRCC — شروط مسار Mobilité francophone',
'francophone_apply_source' => 'IRCC — إثبات الفرنسية وخطوات التقديم',
'family_source' => 'IRCC — أهلية تصريح العمل المفتوح للزوجة',
'children_source' => 'IRCC — تصاريح دراسة الأطفال القاصرين',
'age_source' => 'IRCC — نقاط العمر في برنامج العامل الماهر الفدرالي',
'fraud' => '🛡️ كيف تتجنب الاحتيال؟',
'fraud_text' => 'لا تدفع لوسيط مقابل وعد بعقد أو تأشيرة أو LMIA. تحقق من الشركة عبر قنواتها الرسمية، واقرأ الإعلان كاملًا، ولا ترسل وثائق حساسة قبل التأكد من الجهة المستقبلة.',
'official' => '📚 المصادر الحكومية الرسمية',
'disclaimer' => 'تنبيه: هذه الصفحة للتوعية والمعلومات العامة وليست استشارة قانونية أو ضمانًا للحصول على وظيفة أو تصريح عمل. تحقق من أحدث الشروط لدى الجهات الكندية الرسمية قبل دفع أي رسوم أو تقديم أي طلب.',
'updated' => 'آخر مراجعة للروابط',
'home' => 'العودة إلى الصفحة الرئيسية',
],
'es' => [
'title' => 'Trabajar en Canadá como camionero',
'intro' => 'Guía práctica para conductores marroquíes: ofertas oficiales, legislación laboral e inmigración y requisitos de conducción.',
'jobs' => '🔎 Buscar ofertas de camionero',
'jobs_text' => 'Utiliza fuentes oficiales y comprueba la empresa, el lugar de trabajo, el salario y quién puede solicitar el puesto.',
'foreign' => 'Ofertas para candidatos desde fuera de Canadá',
'temporary' => 'Ofertas para trabajadores extranjeros temporales',
'law' => '⚖️ Legislación laboral y migratoria',
'permit' => '1. Permiso de trabajo',
'permit_text' => 'Una oferta de empleo por sí sola no autoriza a trabajar. Puede ser necesario un permiso vinculado al empleador y, en muchos casos, una LMIA positiva.',
'lmia' => '2. ¿Qué es una LMIA?',
'lmia_text' => 'Es una evaluación del mercado laboral que puede necesitar el empleador. “LMIA requested” no significa que esté aprobada ni garantiza un permiso de trabajo.',
'rights' => '3. Derechos del trabajador extranjero',
'rights_text' => 'La legislación canadiense protege a los trabajadores extranjeros. El empleador debe pagar lo acordado, respetar la seguridad laboral y entregarte una copia del contrato firmado. Ni él ni el reclutador pueden retener tu pasaporte o permiso de trabajo ni cobrarte tasas de contratación prohibidas.',
'licence' => '4. Licencia para camiones pesados',
'licence_text' => 'El permiso marroquí no autoriza automáticamente a conducir un camión comercial en Canadá. Los requisitos varían según la provincia. Por ejemplo, Ontario exige a quienes poseen una licencia comercial de otro país completar al menos 103,5 horas de formación obligatoria antes del examen práctico para obtener la Class A. También exige acreditar residencia legal y autorización para trabajar en Ontario al tramitar la licencia. Comprueba las normas oficiales antes de viajar o aceptar la oferta.',
'francophone_title' => '5. Movilidad francófona (C16) fuera de Quebec',
'francophone_text' => 'Esta vía puede permitir un permiso de trabajo vinculado al empleador sin LMIA si el empleo está fuera de Quebec. El trabajador debe acreditar al menos NCLC 5 en expresión oral y comprensión auditiva en francés. Antes de la solicitud, el empleador debe presentar la oferta en el Employer Portal con la exención C16, pagar la tasa de cumplimiento del empleador de 230 CAD y entregar el número de oferta de 7 dígitos. La prueba puede incluir resultados TEF/TCF de expresión oral y comprensión auditiva o documentos de estudios en francés; decir que se habla bien francés no sustituye la prueba. Es una vía legal posible, no una oferta de empleo ni una garantía de contratación.',
'family_title' => '6. Acompañamiento de la esposa y los hijos',
'family_text' => 'La esposa puede ser elegible para un permiso de trabajo abierto si el trabajador tiene un permiso válido, trabaja o trabajará en el NOC 73300 (conductores de camiones de transporte), incluido en la lista de determinadas ocupaciones TEER 3, vive o prevé vivir y trabajar en Canadá y su permiso sigue siendo válido al menos 16 meses después de la solicitud de la esposa. Los hijos menores que lleguen desde el extranjero deben solicitar un permiso de estudios antes de entrar; IRCC indica que no se exige carta de aceptación cuando acompañan a un progenitor que solicita un permiso de trabajo. Cada familiar debe cumplir sus propios requisitos.',
'age_title' => '7. Efecto de la edad en la residencia permanente',
'age_text' => 'En los factores de selección del Programa Federal de Trabajadores Cualificados (FSW), las personas de 47 años o más reciben 0 puntos por edad. A los 56 años esto reduce la puntuación de la vía de residencia permanente basada en puntos, pero no significa por sí solo que se deniegue un permiso temporal C16, que tiene requisitos distintos.',
'francophone_source' => 'IRCC — Requisitos de Movilidad Francófona',
'francophone_apply_source' => 'IRCC — Prueba de francés y pasos para solicitar',
'family_source' => 'IRCC — Elegibilidad del permiso de trabajo abierto para el cónyuge',
'children_source' => 'IRCC — Permisos de estudio para menores',
'age_source' => 'IRCC — Puntos por edad en el Programa Federal de Trabajadores Cualificados',
'fraud' => '🛡️ Evitar estafas',
'fraud_text' => 'No pagues a intermediarios por promesas de contrato, visado o LMIA. Verifica la empresa por canales oficiales y conserva una copia del contrato y de las comunicaciones.',
'official' => '📚 Fuentes oficiales',
'disclaimer' => 'Aviso: información general, no asesoramiento jurídico ni garantía de empleo o permiso. Comprueba siempre los requisitos vigentes en fuentes oficiales.',
'updated' => 'Última revisión de los enlaces',
'home' => 'Volver al inicio',
],
'fr' => [
'title' => 'Travailler au Canada comme chauffeur routier',
'intro' => 'Guide pratique pour les conducteurs marocains : offres officielles, droit du travail, immigration et permis de conduire.',
'jobs' => '🔎 Rechercher des offres de chauffeur routier',
'jobs_text' => 'Utilisez les sources officielles et vérifiez l’employeur, le lieu de travail, le salaire et les conditions de candidature.',
'foreign' => 'Offres ouvertes aux candidats de l’étranger',
'temporary' => 'Offres pour travailleurs étrangers temporaires',
'law' => '⚖️ Droit du travail et immigration',
'permit' => '1. Permis de travail',
'permit_text' => 'Une offre d’emploi ne donne pas à elle seule le droit de travailler. Un permis lié à l’employeur peut être nécessaire, ainsi qu’une EIMT/LMIA positive dans de nombreux cas.',
'lmia' => '2. Qu’est-ce qu’une EIMT/LMIA ?',
'lmia_text' => 'Il s’agit d’une évaluation du marché du travail que l’employeur peut devoir obtenir. « LMIA requested » ne signifie pas que la demande est approuvée ni que le permis est garanti.',
'rights' => '3. Droits du travailleur étranger',
'rights_text' => 'La loi canadienne protège les travailleurs étrangers. L’employeur doit payer le salaire convenu et respecter la sécurité au travail. Il doit remettre une copie du contrat signé. Ni l’employeur ni le recruteur ne peuvent retenir votre passeport ou votre permis de travail ni vous facturer des frais de recrutement interdits.',
'licence' => '4. Permis de conduire poids lourds',
'licence_text' => 'Le permis marocain ne donne pas automatiquement le droit de conduire un camion commercial au Canada. Les exigences varient selon la province. Par exemple, l’Ontario exige des titulaires d’un permis commercial étranger au moins 103,5 heures de formation obligatoire avant l’examen pratique pour obtenir la classe A. La demande de permis exige aussi une preuve de résidence légale et du droit de travailler en Ontario. Vérifiez les règles officielles avant de voyager ou d’accepter une offre.',
'francophone_title' => '5. Mobilité francophone (C16) hors Québec',
'francophone_text' => 'Cette voie peut permettre un permis de travail lié à un employeur sans EIMT/LMIA si l’emploi se situe hors Québec. Le travailleur doit prouver un niveau NCLC 5 au minimum en expression orale et compréhension orale en français. Avant la demande, l’employeur doit soumettre l’offre dans le Portail des employeurs sous le code d’exemption C16, payer les frais de conformité de 230 CAD et remettre le numéro d’offre à 7 chiffres. La preuve peut comprendre les résultats TEF/TCF pour l’expression et la compréhension orales ou des documents d’études en français; dire que l’on parle bien français ne remplace pas cette preuve. Il s’agit d’une voie légale possible, pas d’une offre d’emploi ni d’une garantie d’embauche.',
'family_title' => '6. Accompagnement de l’épouse et des enfants',
'family_text' => 'L’épouse peut être admissible à un permis de travail ouvert si le travailleur détient un permis valide, travaille ou travaillera dans la profession CNP 73300 (conducteurs de camions de transport), incluse dans la liste de certaines professions TEER 3, vit ou prévoit vivre et travailler au Canada et si son permis reste valide au moins 16 mois après la demande de l’épouse. Les enfants mineurs venant de l’étranger doivent demander un permis d’études avant l’entrée; IRCC précise qu’une lettre d’acceptation n’est pas exigée lorsqu’ils accompagnent un parent qui demande un permis de travail. Chaque membre doit satisfaire à ses propres conditions.',
'age_title' => '7. Effet de l’âge sur la résidence permanente',
'age_text' => 'Dans les facteurs de sélection du Programme fédéral des travailleurs qualifiés (FSW), les personnes de 47 ans ou plus obtiennent 0 point pour l’âge. À 56 ans, cela réduit le score de la voie de résidence permanente fondée sur des points, mais ne signifie pas à lui seul un refus d’un permis temporaire C16, qui répond à des critères différents.',
'francophone_source' => 'IRCC — Conditions de Mobilité francophone',
'francophone_apply_source' => 'IRCC — Preuve de français et étapes de demande',
'family_source' => 'IRCC — Admissibilité au permis de travail ouvert du conjoint',
'children_source' => 'IRCC — Permis d’études pour les enfants mineurs',
'age_source' => 'IRCC — Points d’âge du Programme fédéral des travailleurs qualifiés',
'fraud' => '🛡️ Éviter les arnaques',
'fraud_text' => 'Ne payez pas un intermédiaire pour une promesse de contrat, de visa ou de LMIA. Vérifiez l’entreprise par ses canaux officiels et conservez une copie du contrat et des échanges.',
'official' => '📚 Sources officielles',
'disclaimer' => 'Avis : informations générales, sans valeur de conseil juridique ni garantie d’emploi ou de permis. Vérifiez toujours les exigences actuelles auprès des autorités canadiennes.',
'updated' => 'Dernière vérification des liens',
'home' => 'Retour à l’accueil',
],
'en' => [
'title' => 'Canada Truck Driver Jobs and Work Rules',
'intro' => 'A practical guide for Moroccan drivers: official job searches, employment and immigration rules, and commercial driving licence requirements.',
'jobs' => '🔎 Search truck driver jobs',
'jobs_text' => 'Use official sources and verify the employer, work location, pay and who is eligible to apply.',
'foreign' => 'Jobs open to candidates outside Canada',
'temporary' => 'Temporary foreign worker job listings',
'law' => '⚖️ Canadian employment and immigration rules',
'permit' => '1. Work permit',
'permit_text' => 'A job offer alone does not authorize you to work. You may need an employer-specific work permit, and in many cases the employer needs a positive LMIA first.',
'lmia' => '2. What is an LMIA?',
'lmia_text' => 'A Labour Market Impact Assessment may be required for an employer to hire a foreign worker. “LMIA requested” does not mean it was approved or that a work permit is guaranteed.',
'rights' => '3. Foreign worker rights',
'rights_text' => 'Canadian law protects foreign workers. Employers must pay agreed wages and respect workplace safety. They must provide a signed copy of the employment agreement. Neither the employer nor recruiter may keep your passport or work permit or charge prohibited recruitment fees. Keep copies of your contract and communications.',
'licence' => '4. Commercial truck driving licence',
'licence_text' => 'A Moroccan licence does not automatically authorize commercial truck driving in Canada. Requirements vary by province. For example, Ontario requires holders of a commercial licence from another country to complete at least 103.5 hours of mandatory entry-level training before the Class A road test. Applicants must also prove legal residence and eligibility to work in Ontario when applying for the licence. Check the provincial rules before travelling or accepting an offer.',
'francophone_title' => '5. Francophone Mobility (C16) outside Quebec',
'francophone_text' => 'This route may allow an employer-specific work permit without an LMIA when the job is outside Quebec. The worker must prove at least NCLC 5 in French speaking and listening. Before the application, the employer must submit the offer through the Employer Portal using exemption code C16, pay the CAD 230 employer compliance fee and give the worker the 7-digit offer number. Proof can include TEF/TCF speaking and listening results or documents showing French-language studies; describing your French as “good” is not enough without evidence. This is a possible legal route, not a job offer or a hiring guarantee.',
'family_title' => '6. Accompanying spouse and children',
'family_text' => 'The spouse may qualify for an open work permit if the worker holds a valid work permit, is or will be employed in NOC 73300 (Transport truck drivers), which appears on the selected TEER 3 occupation list, plans to live and work in Canada, and the worker’s permit remains valid for at least 16 months after the spouse applies. Minor children coming from outside Canada must apply for study permits before entering; IRCC says a letter of acceptance is not required when they accompany a parent applying for a work permit. Each family member must meet their own requirements.',
'age_title' => '7. How age affects permanent residence',
'age_text' => 'Under the Federal Skilled Worker selection factors, applicants aged 47 or older receive 0 age points. At age 56, this reduces the score in the points-based permanent-residence route, but it does not by itself mean a temporary C16 work permit will be refused; that permit has separate requirements.',
'francophone_source' => 'IRCC — Francophone Mobility eligibility',
'francophone_apply_source' => 'IRCC — French-language proof and application steps',
'family_source' => 'IRCC — Spouse open work permit eligibility',
'children_source' => 'IRCC — Study permits for minor children',
'age_source' => 'IRCC — Federal Skilled Worker age points',
'fraud' => '🛡️ Avoid recruitment scams',
'fraud_text' => 'Do not pay an intermediary for a promise of a job contract, visa or LMIA. Verify the employer through official channels and keep copies of contracts and communications.',
'official' => '📚 Official government sources',
'disclaimer' => 'Notice: General information only, not legal advice and not a guarantee of employment or a work permit. Always check current requirements with Canadian authorities.',
'updated' => 'Links last reviewed',
'home' => 'Back to homepage',
],
];
$t = $content[$locale] ?? $content['ar'];
@endphp
<!DOCTYPE html>
<html lang="{{ in_array($locale, ['ar','es','fr','en']) ? $locale : 'ar' }}" dir="{{ $rtl ? 'rtl' : 'ltr' }}">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>{{ $t['title'] }} | Edriouche Truck Job</title>
<meta name="description" content="{{ $t['intro'] }}">
<link rel="canonical" href="https://edriouchetruckjobs.ma/canada-jobs">
<meta property="og:type" content="website">
<meta property="og:site_name" content="Edriouche Truck Job">
<meta property="og:title" content="{{ $t['title'] }} | Edriouche Truck Job">
<meta property="og:description" content="{{ $t['intro'] }}">
<meta property="og:url" content="https://edriouchetruckjobs.ma/canada-jobs">
<meta name="twitter:card" content="summary">
<meta name="twitter:title" content="{{ $t['title'] }} | Edriouche Truck Job">
<meta name="twitter:description" content="{{ $t['intro'] }}">
<style>
body{margin:0;background:#f4f7fb;color:#172033;font-family:Arial,sans-serif;line-height:1.8}
header{background:#15304b;color:#fff;padding:24px 16px;text-align:center}
header a{color:#fff}main{max-width:960px;margin:22px auto;padding:0 14px}
.card{background:#fff;border:1px solid #dbe4ee;border-radius:14px;padding:20px;margin:16px 0}
h1,h2{line-height:1.4}h2{color:#15304b}
.links a{display:block;padding:10px 12px;margin:8px 0;background:#eef5fc;border-radius:8px;color:#064f91;text-decoration:none;overflow-wrap:anywhere}
.warning{background:#fff7e6;border-color:#f2d08a}
small{color:#526174}.toplinks a{margin:0 8px;color:white}
footer{text-align:center;padding:22px;color:#526174}
</style>
</head>
<body>
<header>
<div class="toplinks">
<a href="/lang/ar?redirect=%2Fcanada-jobs">🇲🇦 العربية</a>
<a href="/lang/es?redirect=%2Fcanada-jobs">🇪🇸 Español</a>
<a href="/lang/fr?redirect=%2Fcanada-jobs">🇫🇷 Français</a>
<a href="/lang/en?redirect=%2Fcanada-jobs">🇬🇧 English</a>
</div>
<h1>🇨🇦 {{ $t['title'] }}</h1>
<p>{{ $t['intro'] }}</p>
</header>
<main>
<section class="card">
<h2>{{ $t['jobs'] }}</h2>
<p>{{ $t['jobs_text'] }}</p>
<div class="links">
<a href="https://www.jobbank.gc.ca/findajob/foreign-candidates" target="_blank" rel="noopener">{{ $t['foreign'] }}</a>
<a href="https://www.jobbank.gc.ca/jobsearch/jobsearch?searchstring=truck+driver+lmia" target="_blank" rel="noopener">{{ $t['temporary'] }}</a>
</div>
</section>
<section class="card">
<h2>@if($locale==='ar')🆕 فرص كندية تمت مراجعتها في 20 نوفمبر 2026 @elseif($locale==='es')🆕 Ofertas canadienses revisadas el 20 de noviembre de 2026 @elseif($locale==='fr')🆕 Offres canadiennes vérifiées le 20 novembre 2026 @else 🆕 Canadian vacancies reviewed on 20 November 2026 @endif</h2>
<div class="card warning">
<h3>Fourty Seven Logistics Ltd — Long-haul truck driver</h3>
<p><strong>@if($locale==='ar')🇨🇦 أبوتسفورد (Abbotsford)، بريتيش كولومبيا · منصب واحد · 38.50 دولاراً كندياً/ساعة · 50 ساعة أسبوعياً · آخر أجل 10 ديسمبر 2026 @elseif($locale==='es')🇨🇦 Abbotsford, Columbia Británica · 1 puesto · 38,50 CAD/hora · 50 horas semanales · cierre: 10 de diciembre de 2026 @elseif($locale==='fr')🇨🇦 Abbotsford, Colombie-Britannique · 1 poste · 38,50 CAD/heure · 50 heures par semaine · clôture : 10 décembre 2026 @else 🇨🇦 Abbotsford, British Columbia · 1 vacancy · CAD $38.50/hour · 50 hours/week · closes 10 December 2026 @endif</strong></p>
<p>@if($locale==='ar')نشر Job Bank الإعلان في 19 نوفمبر 2026 (رقم الإعلان 3723562). عقد دائم بدوام كامل، منصب واحد، 38.50 دولاراً كندياً في الساعة و50 ساعة أسبوعياً؛ الخبرة غير مطلوبة ويذكر الإعلان التدريب، ويشترط الإنجليزية وشهادة الثانوية ورخصة Class 1 أو A. المعدات: Flatbed أو شاحنة مستقيمة بثلاثة محاور أو أكثر. حالة LMIA: غير مذكورة في الإعلان. تنبيه: تعذر إعادة فتح قسم «من يمكنه التقديم» في صفحة Job Bank الأصلية خلال مراجعة 20 نوفمبر؛ لذلك قبول الطلب من المغرب غير مؤكد في هذه المراجعة، ولا يعني الإعلان توفير تصريح عمل. تحقق من الأهلية مباشرة قبل إرسال الوثائق.@elseif($locale==='es')Publicado en Job Bank el 19 de noviembre de 2026 (n.º 3723562). Contrato permanente a tiempo completo, 1 puesto, 38,50 CAD/hora y 50 horas semanales; no exige experiencia e indica formación, pero requiere inglés, certificado de secundaria y licencia Class 1 o A. Equipo: flatbed o camión rígido de tres ejes o más. LMIA: no mencionada en el anuncio. Aviso: no se pudo volver a abrir la sección «Quién puede solicitar» de la página original de Job Bank durante la revisión del 20 de noviembre; por tanto, la aceptación de solicitudes desde Marruecos no está confirmada en esta revisión y el anuncio no garantiza permiso de trabajo. Verifique la elegibilidad directamente antes de enviar documentos.@elseif($locale==='fr')Publiée sur Guichet-Emplois le 19 novembre 2026 (nº 3723562). Contrat permanent à temps plein, 1 poste, 38,50 CAD/heure et 50 heures par semaine ; aucune expérience exigée et une formation est indiquée, mais l’anglais, un diplôme d’études secondaires et le permis Class 1 ou A sont requis. Équipement : plateau (flatbed) ou camion porteur de trois essieux ou plus. EIMT/LMIA : non mentionnée dans l’annonce. Attention : la rubrique « Qui peut postuler » de la page originale de Guichet-Emplois n’a pas pu être rouverte lors de la vérification du 20 novembre ; l’acceptation des candidatures depuis le Maroc n’est donc pas confirmée dans cette vérification et l’annonce ne garantit pas de permis de travail. Vérifiez directement l’admissibilité avant d’envoyer des documents.@else Posted on Job Bank on 19 November 2026 (job no. 3723562). Permanent full-time, 1 vacancy, CAD $38.50/hour and 50 hours/week; no experience required and training is indicated, but English, secondary school and a Class 1 or A licence are required. Equipment: flatbed or straight truck with three or more axles. LMIA: not mentioned in the posting. Caution: the “Who can apply” section of the original Job Bank page could not be reopened during the 20 November review, so acceptance of applications from Morocco is not confirmed in this review, and the posting does not guarantee a work permit. Verify eligibility directly before sending documents.@endif</p>
<p>@if($locale==='ar')للمتقدم من المغرب: الرخصة المغربية C+E لا تعادل تلقائياً Class 1. تذكر ICBC أن حاملي رخصة Class 1 الصادرة خارج كندا يجب عليهم إكمال تدريب MELT للحصول على Class 1 في بريتيش كولومبيا. قد يكون C16 خياراً فقط إذا وافق صاحب العمل على تقديم عرض التوظيف بهذا الإعفاء، وكان العمل خارج كيبيك، وثبت مستوى NCLC 5 في التحدث والاستماع بالفرنسية، واستوفيت بقية الشروط. قبول الطلب من الخارج لا يعني أن الشركة ستوفر تصريح العمل.@elseif($locale==='es')Para candidatos desde Marruecos: la C+E marroquí no equivale automáticamente a la Class 1. ICBC indica que quienes tienen una Class 1 expedida fuera de Canadá deben completar el curso MELT para obtener la Class 1 en Columbia Británica. C16 solo podría ser una opción si el empleador presenta la oferta con esa exención, el empleo está fuera de Quebec, se acredita NCLC 5 en expresión oral y comprensión auditiva en francés y se cumplen los demás requisitos. Aceptar solicitudes desde el extranjero no significa que la empresa vaya a tramitar un permiso de trabajo.@elseif($locale==='fr')Pour un candidat du Maroc : le permis C+E marocain n’équivaut pas automatiquement au Class 1. ICBC indique que les titulaires d’un Class 1 délivré hors du Canada doivent suivre la formation MELT pour obtenir un Class 1 en Colombie-Britannique. C16 ne serait envisageable que si l’employeur soumet l’offre sous cette exemption, que le poste est hors Québec, que le niveau NCLC 5 en expression et compréhension orales en français est prouvé et que les autres conditions sont remplies. L’acceptation des candidatures depuis l’étranger ne signifie pas que l’employeur fournira un permis de travail.@else For applicants from Morocco: a Moroccan C+E licence is not automatically equivalent to Class 1. ICBC says Class 1 licence holders whose licence was issued outside Canada must complete MELT to obtain a BC Class 1. C16 may be possible only if the employer submits the offer under that exemption, the job is outside Quebec, the worker proves NCLC 5 in French speaking and listening, and all other requirements are met. Acceptance of overseas applications does not mean the employer will arrange a work permit.@endif</p>
<p>@if($locale==='ar')المستندات والمهارات المذكورة: شهادة الثانوية، دفتر السائق، تقارير الفحص قبل الرحلة وأثناءها وبعدها، التحقق من صلاحية الرخصة، والاستعداد للسفر والرحلات الليلية.@elseif($locale==='es')Documentos y capacidades: certificado de secundaria, libro de registro del conductor, informes de inspección antes, durante y después del viaje, comprobación de la validez del permiso y disponibilidad para viajes largos y nocturnos.@elseif($locale==='fr')Documents et aptitudes : diplôme d’études secondaires, carnet de route, rapports d’inspection avant, pendant et après le trajet, vérification de la validité du permis et disponibilité pour les longs trajets et les nuitées.@else Documents and capabilities: secondary school certificate, driver logbook, pre-trip, en-route and post-trip inspection reports, licence validity check, and willingness to travel long distances and overnight.@endif</p>
<p>@if($locale==='ar')يذكر الإعلان أيضاً دعم الوافدين الجدد واللاجئين عبر المساعدة في الاعتراف بالمؤهلات وبرامج الإرشاد، ولا يشترط خبرة عمل كندية. هذا الدعم لا يعني توفير تأشيرة أو تصريح عمل.@elseif($locale==='es')El anuncio también indica apoyo a recién llegados y refugiados mediante reconocimiento de credenciales y mentoría, y no exige experiencia laboral canadiense. Este apoyo no equivale a patrocinio de visado ni a una garantía de permiso de trabajo.@elseif($locale==='fr')L’annonce indique aussi un soutien aux nouveaux arrivants et aux réfugiés pour la reconnaissance des titres et le mentorat, sans exiger d’expérience de travail au Canada. Ce soutien ne constitue pas un parrainage de visa ni une garantie de permis de travail.@else The posting also says the employer supports newcomers and refugees through foreign-credential recognition and mentorship, and does not require Canadian work experience. This support is not a visa sponsorship or a work-permit guarantee.@endif</p>
<a href="https://www.jobbank.gc.ca/jobsearch/jobposting/50765143" target="_blank" rel="noopener">@if($locale==='ar')إعلان Job Bank الأصلي والتقديم @elseif($locale==='es')Anuncio original de Job Bank y solicitud @elseif($locale==='fr')Annonce originale Guichet-Emplois et candidature @else Original Job Bank posting and application @endif</a>
<a href="https://www.icbc.com/driver-licensing/types-licences/Get-your-commercial-driver-licence" target="_blank" rel="noopener">ICBC — Class 1 licence and MELT</a>
</div>

<div class="card">
<h3>Rapid Express (2039823 Ontario Inc.) — Long-haul truck driver</h3>
<p><strong>@if($locale==='ar')🇨🇦 أوكفيل، أونتاريو · 5 مناصب · 36–37.50 دولاراً كندياً/ساعة (قابل للتفاوض) · 40–60 ساعة أسبوعياً · آخر أجل 24 نوفمبر 2026 @elseif($locale==='es')🇨🇦 Oakville, Ontario · 5 puestos · 36–37,50 CAD/hora (a negociar) · 40–60 horas semanales · cierre: 24 de noviembre de 2026 @elseif($locale==='fr')🇨🇦 Oakville, Ontario · 5 postes · 36–37,50 CAD/heure (à négocier) · 40–60 heures par semaine · clôture : 24 novembre 2026 @else 🇨🇦 Oakville, Ontario · 5 vacancies · CAD $36–$37.50/hour (to be negotiated) · 40–60 hours/week · closes 24 November 2026 @endif</strong></p>
<p>@if($locale==='ar')نُشر في Job Bank يوم 11 سبتمبر 2026 (رقم الإعلان 3659739). عقد دائم بدوام كامل، مع ساعات إضافية مطلوبة وجدول مرن. يشترط الإنجليزية وشهادة الثانوية؛ لا تشترط الخبرة ويذكر الإعلان التدريب. الرخصة المطلوبة: AZ Class مع اعتماد فرامل الهواء Z. يذكر Job Bank أن متقدمين من خارج كندا، حتى من لا يملكون تصريح عمل كندياً صالحاً، يمكنهم التقديم. حالة LMIA: غير مذكورة في هذا الإعلان. لا يحدد الأجر إن كان إجمالياً أم صافياً.@elseif($locale==='es')Publicado en Job Bank el 11 de septiembre de 2026 (n.º 3659739). Contrato permanente a tiempo completo, con horas extraordinarias obligatorias y horario flexible. Requiere inglés y certificado de secundaria; no exige experiencia e indica formación. Licencia requerida: AZ Class con endoso de frenos de aire Z. Job Bank indica que también pueden solicitar candidatos de fuera de Canadá, incluso sin permiso de trabajo canadiense válido. LMIA: no mencionada en este anuncio. No se especifica si el salario es bruto o neto.@elseif($locale==='fr')Publiée sur Guichet-Emplois le 11 septembre 2026 (nº 3659739). Contrat permanent à temps plein, heures supplémentaires requises et horaires flexibles. Anglais et diplôme d’études secondaires requis ; aucune expérience exigée et une formation est indiquée. Permis requis : AZ Class avec mention de freins à air Z. Guichet-Emplois indique que les candidats de l’étranger, même sans permis de travail canadien valide, peuvent postuler. EIMT/LMIA : non mentionnée dans cette annonce. Le salaire n’est pas indiqué comme brut ou net.@else Posted on Job Bank on 11 September 2026 (job number 3659739). Permanent full-time, overtime required and flexible hours. English and a secondary school certificate are required; no experience is required and training is indicated. Required licence: AZ Class with Air Brake Z endorsement. Job Bank says candidates from outside Canada, including those without a valid Canadian work permit, may apply. LMIA: not mentioned in this posting. The wage is not identified as gross or net.@endif</p>
<p>@if($locale==='ar')بالنسبة للمرشح من المغرب: C+E المغربية لا تعادل تلقائياً AZ. للحصول على Class A في أونتاريو، يلزم إثبات الإقامة الرئيسية في أونتاريو والوجود القانوني والأهلية للعمل، كما يجب على حامل رخصة تجارية أجنبية إكمال تدريب MELT الإلزامي (103.5 ساعة على الأقل) قبل اختبار الطريق، والحصول على اعتماد Z لفرامل الهواء. قد يكون C16 خياراً فقط إذا وافق صاحب العمل على تقديم العرض بهذا الإعفاء واستوفيت شروط الفرنسية NCLC 5 في التحدث والاستماع وبقية الشروط؛ الإعلان لا يَعِد بتصريح عمل.@elseif($locale==='es')Para el candidato de Marruecos: la C+E marroquí no equivale automáticamente a la AZ. Para obtener la Class A en Ontario, se exige acreditar residencia principal en Ontario, presencia legal y autorización para trabajar. Quienes tienen una licencia comercial extranjera también deben completar la formación MELT obligatoria (al menos 103,5 horas) antes del examen práctico y obtener el endoso Z para frenos de aire. C16 solo sería posible si el empleador acepta presentar la oferta bajo esa exención y se acredita NCLC 5 en expresión oral y comprensión auditiva en francés, además de cumplir los demás requisitos; el anuncio no promete permiso de trabajo.@elseif($locale==='fr')Pour le candidat du Maroc : le permis C+E marocain n’équivaut pas automatiquement à l’AZ. Pour obtenir le Class A en Ontario, il faut prouver que l’Ontario est la résidence principale, que la présence au Canada est légale et que le candidat est autorisé à travailler. Les titulaires d’un permis commercial étranger doivent aussi suivre la formation MELT obligatoire (au moins 103,5 heures) avant l’examen routier et obtenir la mention Z pour les freins à air. C16 ne serait possible que si l’employeur accepte de soumettre l’offre sous cette exemption et si le niveau NCLC 5 en expression et compréhension orales en français ainsi que les autres conditions sont remplis ; l’annonce ne promet pas de permis de travail.@else For an applicant from Morocco: a Moroccan C+E licence is not automatically equivalent to AZ. To obtain an Ontario Class A licence, the applicant must prove Ontario is their primary residence, that their presence in Canada is legal and that they are eligible to work. Holders of a foreign commercial licence must also complete mandatory MELT training (at least 103.5 hours) before the road test and obtain the Z air-brake endorsement. C16 would be possible only if the employer agrees to submit the offer under that exemption and the worker proves NCLC 5 in French speaking and listening, along with all other requirements; the posting does not promise a work permit.@endif</p>
<a href="https://www.jobbank.gc.ca/jobsearch/jobposting/50268317" target="_blank" rel="noopener">@if($locale==='ar')إعلان Job Bank الأصلي والتقديم @elseif($locale==='es')Anuncio original de Job Bank y solicitud @elseif($locale==='fr')Annonce originale Guichet-Emplois et candidature @else Original Job Bank posting and application @endif</a>
<a href="https://www.ontario.ca/page/mandatory-training-class-drivers-licence-applicants" target="_blank" rel="noopener">Ontario — Class A mandatory MELT training</a>
<a href="https://safer.fmcsa.dot.gov/query.asp?query_param=MC_MX&amp;query_string=1297263&amp;query_type=queryCarrierSnapshot&amp;searchtype=ANY" target="_blank" rel="noopener">FMCSA — 2039823 Ontario Inc / Rapid Express carrier record</a>
</div>

<div class="card warning">
<h3>Rapid Express — Long-haul truck driver (LMIA requested)</h3>
<p><strong>@if($locale==='ar')🇨🇦 أوكفيل، أونتاريو · 4 مناصب · 36.95–37.50 دولاراً كندياً/ساعة · 40–60 ساعة أسبوعياً · آخر أجل 24 نوفمبر 2026 @elseif($locale==='es')🇨🇦 Oakville, Ontario · 4 puestos · 36,95–37,50 CAD/hora · 40–60 horas semanales · cierre: 24 de noviembre de 2026 @elseif($locale==='fr')🇨🇦 Oakville, Ontario · 4 postes · 36,95–37,50 CAD/heure · 40–60 heures par semaine · clôture : 24 novembre 2026 @else 🇨🇦 Oakville, Ontario · 4 vacancies · CAD $36.95–$37.50/hour · 40–60 hours/week · closes 24 November 2026 @endif</strong></p>
<p>@if($locale==='ar')نُشر في Job Bank يوم 2 أغسطس 2026 (رقم الإعلان 3636607). عقد دائم ودوام كامل؛ الإنجليزية وشهادة الثانوية، ولا تشترط الخبرة ويذكر الإعلان التدريب. الرخصة المطلوبة AZ Class مع اعتماد فرامل الهواء Z. يذكر Job Bank أن متقدمين آخرين من خارج كندا يمكنهم التقديم حتى دون تصريح عمل كندي صالح. حالة LMIA: طلب قيد المعالجة/مطلوب، وليس موافقة إيجابية. الأجر لا يحدد إن كان إجمالياً أم صافياً.@elseif($locale==='es')Publicado en Job Bank el 2 de agosto de 2026 (n.º 3636607). Contrato permanente a tiempo completo; requiere inglés y certificado de secundaria, no exige experiencia e indica formación. Licencia requerida: AZ Class con endoso de frenos de aire Z. Job Bank indica que también pueden solicitar candidatos de fuera de Canadá, incluso sin permiso de trabajo canadiense válido. LMIA: solicitada y pendiente; no es una aprobación positiva. No se especifica si el salario es bruto o neto.@elseif($locale==='fr')Publiée sur Guichet-Emplois le 2 août 2026 (nº 3636607). Contrat permanent à temps plein ; anglais et diplôme d’études secondaires requis, aucune expérience exigée et formation mentionnée. Permis requis : AZ Class avec mention de freins à air Z. Guichet-Emplois indique que les candidats de l’étranger, même sans permis de travail canadien valide, peuvent postuler. EIMT/LMIA : demandée et en attente ; ce n’est pas une approbation positive. Le salaire n’est pas indiqué comme brut ou net.@else Posted on Job Bank on 2 August 2026 (job number 3636607). Permanent full-time; English and a secondary school certificate are required, no experience is required and training is indicated. Required licence: AZ Class with Air Brake Z endorsement. Job Bank says candidates from outside Canada, including those without a valid Canadian work permit, may apply. LMIA: requested and pending, not a positive approval. The posting does not identify the wage as gross or net.@endif</p>
<p>@if($locale==='ar')هذه وظيفة مختلفة عن إعلان Rapid Express رقم 3659739 ذي المناصب الخمسة؛ لا تنقل حالة LMIA من أحد الإعلانين إلى الآخر. لا يضمن طلب LMIA صدور الموافقة أو تصريح العمل. في أونتاريو، يجب الحصول على Class A وZ وفق المتطلبات المحلية، ومنها تدريب MELT الإلزامي لحاملي الرخص التجارية الأجنبية (103.5 ساعة على الأقل)، وإثبات الوجود القانوني والأهلية للعمل في أونتاريو. قد يكون C16 بديلاً فقط إذا وافق صاحب العمل على تقديم العرض بهذا الإعفاء واستوفيت شروط NCLC 5 الفرنسية وبقية الشروط.@elseif($locale==='es')Este es un anuncio distinto del Rapid Express n.º 3659739, que tiene cinco puestos; el estado de LMIA de un anuncio no se aplica al otro. Una solicitud de LMIA no garantiza su aprobación ni un permiso de trabajo. En Ontario se debe obtener la Class A y el endoso Z conforme a los requisitos locales, incluida la formación MELT obligatoria para titulares de licencias comerciales extranjeras (al menos 103,5 horas), y demostrar presencia legal y autorización para trabajar en Ontario. C16 solo podría ser una alternativa si el empleador acepta presentar la oferta bajo esa exención y se cumplen NCLC 5 en francés y los demás requisitos.@elseif($locale==='fr')Il s’agit d’une annonce différente de l’offre Rapid Express nº 3659739 qui comporte cinq postes ; le statut EIMT/LMIA d’une annonce ne s’applique pas à l’autre. Une demande d’EIMT ne garantit ni son approbation ni un permis de travail. En Ontario, il faut obtenir le Class A et la mention Z selon les exigences locales, y compris la formation MELT obligatoire pour les titulaires d’un permis commercial étranger (au moins 103,5 heures), et prouver la présence légale et l’autorisation de travailler en Ontario. C16 ne serait une alternative que si l’employeur accepte de soumettre l’offre sous cette exemption et si le niveau NCLC 5 en français et les autres conditions sont remplis.@else This is a separate Rapid Express posting from job 3659739, which has five vacancies; do not transfer the LMIA status from one posting to the other. An LMIA request does not guarantee approval or a work permit. In Ontario, the applicant must obtain Class A and Z under local rules, including mandatory MELT training for holders of a foreign commercial licence (at least 103.5 hours), and prove legal presence and work eligibility in Ontario. C16 could be an alternative only if the employer agrees to submit the offer under that exemption and the worker meets NCLC 5 French and all other requirements.@endif</p>
<a href="https://www.jobbank.gc.ca/jobsearch/jobposting/49996018" target="_blank" rel="noopener">@if($locale==='ar')إعلان Job Bank الأصلي والتقديم @elseif($locale==='es')Anuncio original de Job Bank y solicitud @elseif($locale==='fr')Annonce originale Guichet-Emplois et candidature @else Original Job Bank posting and application @endif</a>
<a href="https://www.ontario.ca/page/mandatory-training-class-drivers-licence-applicants" target="_blank" rel="noopener">Ontario — Class A mandatory MELT training</a>
</div>

<div class="card warning">
<h3>Legion Transport Corp — Long-haul truck driver (LMIA requested)</h3>
<p><strong>@if($locale==='ar')🇨🇦 وينيبيغ، مانيتوبا · 4 مناصب · 31.55 دولاراً كندياً/ساعة · 40 ساعة أسبوعياً · آخر أجل 25 نوفمبر 2026 @elseif($locale==='es')🇨🇦 Winnipeg, Manitoba · 4 puestos · 31,55 CAD/hora · 40 horas semanales · cierre: 25 de noviembre de 2026 @elseif($locale==='fr')🇨🇦 Winnipeg, Manitoba · 4 postes · 31,55 CAD/heure · 40 heures par semaine · clôture : 25 novembre 2026 @else 🇨🇦 Winnipeg, Manitoba · 4 vacancies · CAD $31.55/hour · 40 hours/week · closes 25 November 2026 @endif</strong></p>
<p>@if($locale==='ar')نُشر في Job Bank يوم 3 سبتمبر 2026 (رقم الإعلان 3664239). عقد دائم ودوام كامل، مع ساعات إضافية مطلوبة. يشترط الإنجليزية وشهادة الثانوية وخبرة من سنة إلى أقل من سنتين؛ ويذكر النقل الطويل والبضائع الخطرة. الرخصة المطلوبة Class 1/1F/A مع اعتماد فرامل الهواء. Job Bank يذكر قبول متقدمين من خارج كندا حتى دون تصريح عمل صالح. حالة LMIA: طلب قيد المراجعة، وليس موافقة إيجابية. الأجر المعلن لا يحدد إن كان إجمالياً أم صافياً.@elseif($locale==='es')Publicado en Job Bank el 3 de septiembre de 2026 (n.º 3664239). Contrato permanente a tiempo completo, con horas extra obligatorias. Requiere inglés, certificado de secundaria y entre 1 y menos de 2 años de experiencia; incluye transporte de larga distancia y mercancías peligrosas. Licencia requerida: Class 1/1F/A con endoso de frenos de aire. Job Bank indica que acepta candidatos de fuera de Canadá incluso sin permiso de trabajo válido. LMIA: solicitud en revisión, no es una aprobación positiva. No se especifica si el salario es bruto o neto.@elseif($locale==='fr')Publiée sur Guichet-Emplois le 3 septembre 2026 (nº 3664239). Contrat permanent à temps plein, heures supplémentaires requises. Anglais, diplôme d’études secondaires et de 1 à moins de 2 ans d’expérience requis ; transport longue distance et marchandises dangereuses. Permis requis : Class 1/1F/A avec mention de freins à air. Guichet-Emplois indique que les candidats de l’étranger peuvent postuler même sans permis de travail valide. EIMT/LMIA : demande en cours d’examen, pas une approbation positive. Le salaire n’est pas indiqué comme brut ou net.@else Posted on Job Bank on 3 September 2026 (job no. 3664239). Permanent full-time, overtime required. Requires English, secondary school and 1 to less than 2 years of experience; long-haul transport and dangerous goods are included. Required licence: Class 1/1F/A with air-brake endorsement. Job Bank says candidates from outside Canada may apply even without a valid work permit. LMIA: requested and under review, not a positive approval. The wage is not identified as gross or net.@endif</p>
<p>@if($locale==='ar')الشركة لديها موقع رسمي يذكر النقل المسطح والحمولات الثقيلة، ويتطابق عنوانه مع عنوان الإعلان. لكن الرخصة المغربية C+E لا تتحول تلقائياً إلى Class 1 في مانيتوبا: لا توجد معاملة تجارية تبادلية للرخص الصادرة خارج كندا والولايات المتحدة. يجب أن يكون المتقدم مقيماً في مانيتوبا، ويحصل أولاً على Class 5 كامل، ثم يكمل MELT الإلزامي (121.5 ساعة على الأقل) واختبارات Class 1 والفرامل الهوائية. لا يذكر الإعلان أن الشركة ستدفع تكاليف التدريب أو ستدعم هذا المسار. قد يكون C16 بديلاً فقط إذا وافق صاحب العمل على تقديم العرض بهذا الإعفاء واستوفيت شروط NCLC 5 الفرنسية في التحدث والاستماع وبقية الشروط.@elseif($locale==='es')La empresa tiene una web oficial que describe transporte flatbed y cargas pesadas, y la dirección coincide con el anuncio. Sin embargo, la C+E marroquí no se convierte automáticamente en Class 1 en Manitoba: no existe reciprocidad comercial para licencias emitidas fuera de Canadá y Estados Unidos. El solicitante debe residir en Manitoba, obtener primero una Class 5 completa y después completar MELT obligatoria (al menos 121,5 horas), las pruebas de Class 1 y de frenos de aire. El anuncio no dice que la empresa pague la formación ni que apoye este proceso. C16 solo podría ser alternativa si el empleador acepta presentar la oferta bajo esa exención y se acreditan NCLC 5 en expresión y comprensión oral en francés y los demás requisitos.@elseif($locale==='fr')L’entreprise dispose d’un site officiel décrivant le transport sur plateau et les charges lourdes ; l’adresse correspond à celle de l’annonce. Toutefois, le permis C+E marocain n’est pas automatiquement converti en Class 1 au Manitoba : il n’existe pas de réciprocité commerciale pour les permis délivrés hors du Canada et des États-Unis. Le candidat doit résider au Manitoba, obtenir d’abord un Class 5 complet, puis suivre la formation MELT obligatoire (au moins 121,5 heures) et réussir les examens Class 1 et freins à air. L’annonce ne précise pas si l’entreprise finance la formation ou soutient cette démarche. C16 ne serait une alternative que si l’employeur accepte de soumettre l’offre sous cette exemption et si le niveau NCLC 5 en expression et compréhension orales en français ainsi que les autres conditions sont remplis.@else The company has an official website describing flatbed and heavy-haul transport, and its address matches the posting. However, a Moroccan C+E licence does not automatically convert to a Manitoba Class 1: there is no commercial licence reciprocity for licences issued outside Canada and the United States. The applicant must reside in Manitoba, first obtain a full Class 5, then complete mandatory MELT training (at least 121.5 hours) and the Class 1 and air-brake tests. The posting does not say whether the employer pays for training or supports this process. C16 could be an alternative only if the employer agrees to submit the offer under that exemption and the worker meets NCLC 5 French speaking and listening and all other requirements.@endif</p>
<a href="https://www.jobbank.gc.ca/jobsearch/jobposting/50217299" target="_blank" rel="noopener">@if($locale==='ar')إعلان Job Bank الأصلي @elseif($locale==='es')Anuncio original de Job Bank @elseif($locale==='fr')Annonce originale Guichet-Emplois @else Original Job Bank posting @endif</a>
<a href="https://legiontransport.co/" target="_blank" rel="noopener">Legion Transport Corp — official website</a>
<a href="https://www.mpi.mb.ca/mandatory-entry-level-training-class-1-licence/" target="_blank" rel="noopener">Manitoba Public Insurance — Class 1 MELT and foreign licence rules</a>
</div>

<div class="card">
<h3>Nu-Tech Freight Brokers — Long-haul truck driver</h3>
<p><strong>@if($locale==='ar')🇨🇦 بالينافاد، أونتاريو · منصب واحد · 37 دولاراً كندياً في الساعة · 50 ساعة أسبوعياً @elseif($locale==='es')🇨🇦 Ballinafad, Ontario · 1 puesto · 37 CAD/hora · 50 horas semanales @elseif($locale==='fr')🇨🇦 Ballinafad, Ontario · 1 poste · 37 CAD/heure · 50 heures par semaine @else 🇨🇦 Ballinafad, Ontario · 1 vacancy · CAD $37/hour · 50 hours/week @endif</strong></p>
<p>@if($locale==='ar')نُشر 14 نوفمبر 2026؛ آخر أجل 28 نوفمبر 2026. لا تشترط الخبرة (التدريب مذكور في الإعلان)، وتشترط رخصة Class 1 أو A واللغة الإنجليزية. Job Bank يذكر أن مرشحين آخرين، بمن فيهم من لا يملكون تصريح عمل كندياً حالياً، يمكنهم التقديم. حالة LMIA: طلب قيد المعالجة وليست موافقة.@elseif($locale==='es')Publicado el 14 de noviembre de 2026; cierre el 28 de noviembre de 2026. No exige experiencia (el anuncio indica formación), pero requiere licencia Class 1 o A e inglés. Job Bank permite solicitar a otros candidatos, incluso sin permiso de trabajo canadiense vigente. LMIA solicitada y en revisión, no aprobada.@elseif($locale==='fr')Publiée le 14 novembre 2026 ; clôture le 28 novembre 2026. Aucune expérience exigée (formation indiquée), mais permis Class 1 ou A et anglais requis. Guichet-Emplois autorise aussi d’autres candidats, même sans permis de travail canadien actuel. EIMT/LMIA demandée et en cours d’examen, non approuvée.@else Posted 14 November 2026; closes 28 November 2026. No experience required (training is indicated in the listing), but a Class 1 or A licence and English are required. Job Bank says other candidates, including those without a current Canadian work permit, may apply. LMIA requested and under review, not approved. @endif</p>
<a href="https://www.jobbank.gc.ca/jobsearch/jobposting/50730827" target="_blank" rel="noopener">@if($locale==='ar')الإعلان الحكومي والتقديم @elseif($locale==='es')Anuncio oficial y solicitud @elseif($locale==='fr')Annonce officielle et candidature @else Official Job Bank listing and application @endif</a>
</div>
<div class="card warning">
<h3>CADY LINES LTD — Winnipeg, Manitoba</h3>
<p>@if($locale==='ar')10 مناصب، 32.50 دولاراً/ساعة، LMIA قيد المراجعة، آخر أجل 6 ديسمبر 2026. لكن الإعلان يقبل فقط المواطنين الكنديين والمقيمين الدائمين والمقيمين المؤقتين الحاصلين على تصريح عمل صالح؛ لذلك لا يناسب المتقدم من المغرب حالياً.@elseif($locale==='es')10 puestos, 32,50 CAD/hora, LMIA en revisión, cierre 6 de diciembre de 2026. Solo acepta ciudadanos canadienses, residentes permanentes o residentes temporales con permiso de trabajo válido; no es adecuada para solicitantes desde Marruecos.@elseif($locale==='fr')10 postes, 32,50 CAD/heure, EIMT en cours d’examen, clôture le 6 décembre 2026. Seuls les citoyens canadiens, résidents permanents ou résidents temporaires titulaires d’un permis valide peuvent postuler ; cette offre ne convient pas aux candidats du Maroc.@else 10 vacancies, CAD $32.50/hour, LMIA under review, closing 6 December 2026. Only Canadian citizens, permanent residents or temporary residents with a valid work permit may apply; it is not open to applicants currently in Morocco. @endif</p>
<a href="https://www.jobbank.gc.ca/jobsearch/jobpostingtfw/50736921" target="_blank" rel="noopener">Job Bank</a>
</div>
<div class="card warning">
<h3>RAJ FREIGHTLINES LTD — Tecumseh, Ontario</h3>
<p>@if($locale==='ar')3 مناصب، 37 دولاراً/ساعة، LMIA قيد المراجعة، آخر أجل 1 ديسمبر 2026. يشترط خبرة سنة إلى أقل من سنتين ورخصة AZ / Class 1 أو A والإنجليزية. الإعلان يقبل فقط من يملك حق العمل في كندا؛ لا يُنصح بالتقديم من المغرب.@elseif($locale==='es')3 puestos, 37 CAD/hora, LMIA en revisión, cierre 1 de diciembre de 2026. Exige entre 1 y menos de 2 años de experiencia, licencia AZ/Class 1 o A e inglés. Solo acepta personas autorizadas para trabajar en Canadá; no se recomienda solicitar desde Marruecos.@elseif($locale==='fr')3 postes, 37 CAD/heure, EIMT en cours d’examen, clôture le 1er décembre 2026. Exige 1 à moins de 2 ans d’expérience, permis AZ/Class 1 ou A et anglais. Seules les personnes autorisées à travailler au Canada peuvent postuler ; candidature depuis le Maroc déconseillée.@else 3 vacancies, CAD $37/hour, LMIA under review, closing 1 December 2026. Requires 1 to less than 2 years of experience, an AZ/Class 1 or A licence and English. Only people authorized to work in Canada may apply; applying from Morocco is not recommended. @endif</p>
<a href="https://www.jobbank.gc.ca/jobsearch/jobpostingtfw/50748440" target="_blank" rel="noopener">Job Bank</a>
</div>
<p><small>@if($locale==='ar')أهلية التقديم لا تعني ضمان موافقة LMIA أو تصريح العمل. تحقق من شروط رخصة الشاحنات في المقاطعة قبل السفر.@elseif($locale==='es')Poder solicitar el puesto no garantiza la aprobación de LMIA ni el permiso de trabajo. Compruebe los requisitos provinciales antes de viajar.@elseif($locale==='fr')L’admissibilité à la candidature ne garantit ni l’approbation de l’EIMT ni le permis de travail. Vérifiez les exigences provinciales avant tout déplacement.@else Eligibility to apply does not guarantee LMIA approval or a work permit. Check provincial commercial-driving licence requirements before travelling. @endif</small></p>
</section>
<section class="card">
<h2>{{ $t['law'] }}</h2>
<h3>{{ $t['permit'] }}</h3><p>{{ $t['permit_text'] }}</p>
<h3>{{ $t['lmia'] }}</h3><p>{{ $t['lmia_text'] }}</p>
<h3>{{ $t['rights'] }}</h3><p>{{ $t['rights_text'] }}</p>
<h3>{{ $t['licence'] }}</h3><p>{{ $t['licence_text'] }}</p>
</section>
<section class="card">
<h2>{{ $t['francophone_title'] }}</h2>
<p>{{ $t['francophone_text'] }}</p>
<h3>{{ $t['family_title'] }}</h3>
<p>{{ $t['family_text'] }}</p>
<h3>{{ $t['age_title'] }}</h3>
<p>{{ $t['age_text'] }}</p>
</section>
<section class="card">
<h2>🧭
@if($locale === 'ar') خطوات التقديم من خارج كندا
@elseif($locale === 'es') Pasos para solicitar empleo desde el extranjero
@elseif($locale === 'fr') Étapes pour postuler depuis l’étranger
@else Practical steps for applying from abroad
@endif
</h2>
<p>
@if($locale === 'ar')
جهّز سيرة ذاتية دقيقة ووثائق خبرتك، وابحث عن إعلان واضح في Job Bank. تحقق من صاحب العمل والأجر وقبول المرشحين من الخارج، واسأل عن تصريح العمل وLMIA عند الحاجة. تحقق من شروط رخصة الشاحنات في المقاطعة. لا تدفع مقابل وعد بعقد أو تأشيرة.
@elseif($locale === 'es')
Prepara un CV veraz y documentos de experiencia. Busca anuncios claros en Job Bank y verifica al empleador, el salario y si acepta candidatos del extranjero. Pregunta por el permiso de trabajo y la LMIA cuando corresponda. Comprueba la licencia exigida en la provincia. No pagues por promesas de contrato o visado.
@elseif($locale === 'fr')
Préparez un CV exact et des justificatifs d’expérience. Recherchez des annonces claires sur Job Bank et vérifiez l’employeur, le salaire et l’admissibilité des candidats étrangers. Renseignez-vous sur le permis de travail et l’EIMT/LMIA si nécessaire. Vérifiez le permis poids lourd exigé dans la province. Ne payez pas pour une promesse de contrat ou de visa.
@else
Prepare an accurate CV and evidence of experience. Search clear Job Bank listings and verify the employer, pay and eligibility for overseas applicants. Ask about the work permit and LMIA where required. Check the commercial licence rules in the province. Never pay for a promise of a job contract or visa.
@endif
</p>
</section>
<section class="card warning">
<h2>{{ $t['fraud'] }}</h2>
<p>{{ $t['fraud_text'] }}</p>
</section>
<section class="card">
<h2>{{ $t['official'] }}</h2>
<div class="links">
<a href="https://www.canada.ca/en/immigration-refugees-citizenship/services/work-canada/employer-specific.html" target="_blank" rel="noopener">Canada.ca — Employer-specific work permits</a>
<a href="https://www.canada.ca/en/immigration-refugees-citizenship/services/work-canada/worker-rights.html" target="_blank" rel="noopener">Canada.ca — Foreign worker rights</a>
<a href="https://www.jobbank.gc.ca/temporary-foreign-workers" target="_blank" rel="noopener">Job Bank — Temporary foreign workers</a>
<a href="https://www.ontario.ca/page/mandatory-training-class-drivers-licence-applicants" target="_blank" rel="noopener">@if($locale==='ar')أونتاريو — التدريب الإلزامي لرخصة الشاحنات Class A @elseif($locale==='es')Ontario — formación obligatoria para la licencia Class A @elseif($locale==='fr')Ontario — formation obligatoire pour le permis de classe A @else Ontario — mandatory training for a Class A truck licence @endif</a>
<a href="https://www.canada.ca/en/immigration-refugees-citizenship/services/work-canada/special-instructions/francophone-mobility/eligibility.html" target="_blank" rel="noopener">{{ $t['francophone_source'] }}</a>
<a href="https://www.canada.ca/en/immigration-refugees-citizenship/services/work-canada/special-instructions/francophone-mobility/apply.html" target="_blank" rel="noopener">{{ $t['francophone_apply_source'] }}</a>
<a href="https://www.canada.ca/en/immigration-refugees-citizenship/services/work-canada/special-instructions/spouses-dependent-children/eligibility.html" target="_blank" rel="noopener">{{ $t['family_source'] }}</a>
<a href="https://www.canada.ca/en/immigration-refugees-citizenship/services/study-canada/study-permit/prepare/minor-children.html" target="_blank" rel="noopener">{{ $t['children_source'] }}</a>
<a href="https://www.canada.ca/en/immigration-refugees-citizenship/services/immigrate-canada/express-entry/who-can-apply/federal-skilled-workers.html" target="_blank" rel="noopener">{{ $t['age_source'] }}</a>
</div>
</section>
<section class="card warning">
<strong>{{ $t['disclaimer'] }}</strong>
<p><small>{{ $t['updated'] }}: {{ now()->format('d/m/Y') }}</small></p>
</section>
<p><a href="/">{{ $t['home'] }}</a></p>
</main>
<footer>Edriouche Truck Job · Information for professional drivers</footer>
@include('partials.growth-navigation')
</body>
</html>
