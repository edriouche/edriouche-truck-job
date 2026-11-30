@php
$locale = app()->getLocale();
$rtl = $locale === 'ar';
$copy = [
'ar' => [
'title' => 'فرص سائقي الشاحنات في أوروبا',
'intro' => 'دليل مستقل لفرص فرنسا وبلجيكا وهولندا وألمانيا والبرتغال. هذه الصفحة منفصلة عن عروض إسبانيا، وتفرّق بين إعلان وظيفة محدد وبوابة بحث وترشيح عام.',
'date' => 'آخر مراجعة للمصادر: 30 نوفمبر 2026',
'notice_title' => 'تنبيه قبل التقديم',
'notice' => 'وجود إعلان أو بوابة توظيف لا يعني أن صاحب العمل يقبل مرشحاً من المغرب أو يوفر تصريح عمل. لا تعتبر أي فرصة مؤكدة من المغرب إلا إذا ذكر صاحب العمل ذلك صراحةً. لا تدفع أموالاً لوسيط مقابل عقد أو تأشيرة.',
'lic_title' => 'افهم الوثائق قبل التقديم',
'lic' => 'الرخصة المغربية C+E ليست تلقائياً رخصة أوروبية. وCAP أو Code 95 هو التأهيل المهني، وبطاقة التاكوغراف وثيقة منفصلة، وتصريح العمل/الإقامة إجراء قانوني مستقل. لا تفترض أن أحدها يعوّض الآخر.',
'status' => 'حالة التحقق',
'not_confirmed' => 'قبول المتقدمين من المغرب: غير مؤكد',
'fr' => 'فرنسا',
'fr_text' => 'ابدأ ببوابة France Travail الرسمية وابحث عن Conducteur routier / poids lourd. راجع كل إعلان لمعرفة نوع الرخصة وFIMO/FCO أو التأهيل المطلوب، ومكان العمل، وهل يقبل صاحب العمل طلباً من خارج الاتحاد الأوروبي. لا يوجد في رابط البحث العام ضمان لتأشيرة أو توظيف دولي.',
'fr_link' => 'البحث الرسمي عن وظائف النقل الثقيل في فرنسا',
'be' => 'بلجيكا',
'be_text' => 'بلجيكا لديها أربع خدمات توظيف عامة حسب الإقليم: VDAB في فلاندرز، Forem في والونيا، Actiris في بروكسل، وADG في المجتمع الناطق بالألمانية. ابحث عن Chauffeur CE أو vrachtwagenchauffeur في الخدمة المناسبة لمنطقة العمل. بعض الوظائف تتطلب Code 95 واللغة المحلية. اسأل صاحب العمل صراحةً عن تصريح العمل لمقيم في المغرب.',
'be_link' => 'خدمات التوظيف العامة: VDAB وForem وActiris وADG',
'nl' => 'هولندا',
'nl_text' => 'استعمل Werk.nl التابعة لخدمة التوظيف العامة وابحث عن vrachtwagenchauffeur أو chauffeur CE. تحقق من شرط رخصة CE المعترف بها وCode 95 وبطاقة السائق، واسأل كتابةً عن رعاية تصريح الإقامة والعمل. بعض وكالات التوظيف تقبل مواطني الاتحاد الأوروبي فقط.',
'nl_link' => 'بوابة Werk.nl الرسمية',
'de' => 'ألمانيا',
'de_text' => 'تسمح القواعد الألمانية، وفق المادة 24a من لائحة توظيف الأجانب، بمسارين لسائقي الشاحنات من خارج الاتحاد الأوروبي. المسار الأول لمن لديه بالفعل رخصة قيادة أوروبية/من المنطقة الاقتصادية الأوروبية من الفئة المناسبة وتأهيل مهني أولي أوروبي مطلوب؛ ويمكنه العمل بعد استكمال إجراءات الإقامة وموافقة وكالة العمل الاتحادية. والمسار الثاني لمن لا يملك الرخصة والتأهيل الأوروبيين: يمكن لصاحب العمل توظيفه خلال فترة التأهيل في مهام غير قيادة الشاحنة مهنياً، بشرط عقد يلزمه بالحصول على الرخصة الألمانية والتأهيل المهني خلال 15 شهراً، وأن يقدم صاحب العمل عرضاً محدداً لوظيفة سائق لديه بعد إتمامهما. ويجب أن تكون لدى المرشح رخصة مهنية صالحة من بلده، كما تُستكمل موافقة وكالة العمل وإجراءات التأشيرة قبل بدء العمل. لذلك قد يكون هذا المسار مهماً لحامل الرخصة المغربية C+E، لكنه ليس قبولاً تلقائياً ولا ضماناً للتأشيرة.',
'de_link' => 'الشرح الحكومي الألماني لمسار سائقي الدول الثالثة',
'de_employer' => 'Spedition ELAS: تذكر دعم إجراءات التأشيرة، لكن صفحتها المخصصة للمتقدمين من خارج الاتحاد الأوروبي تفيد بأنها لا تستقبل طلبات جديدة حالياً. لذلك لا نعرضها كفرصة مفتوحة، ولا نؤكد قبول الرخصة المغربية لديها.',
'de_age' => 'في مسار سائقي الشاحنات المنصوص عليه في المادة 24a، من بلغ 45 سنة أو أكثر يحتاج في 2026 إلى راتب إجمالي سنوي لا يقل عن 55,770 يورو أو إثبات تأمين تقاعدي كافٍ. هذا شرط مرتبط بهذا المسار القانوني، وليس قاعدة عامة لكل وظيفة أو لكل أنواع التأشيرات في ألمانيا؛ تحقّق من انطباقه على حالتك لدى البعثة الألمانية أو الجهة المختصة.',
'pt' => 'البرتغال',
'pt_text' => 'لدى IEFP صفحة رسمية مخصصة لوظائف غير المقيمين من دول خارج الاتحاد الأوروبي، وهي موجهة صراحةً لمن يعيش خارج البرتغال. يلزم عقد عمل أو وعد بعقد من شركة برتغالية، وبعد الاختيار يمكن طلب تأشيرة العمل. تحققنا في 8 نوفمبر 2026 من القائمة المخصصة: تعرض 10 عروض، ولا يظهر بينها حالياً منصب سائق شاحنة. هذا لا ينفي وجود وظائف أخرى خارج هذه القناة؛ راجع القائمة الرسمية عند تحديثها.',
'pt_link' => 'بوابة IEFP للتوظيف الدولي من خارج الاتحاد الأوروبي',
'pt_status' => 'تقبل هذه القناة طلبات غير المقيمين من الدول الثالثة؛ لا توجد حالياً وظيفة سائق شاحنة ضمن العروض العشرة.',
'pt_current_link' => 'الاطلاع على قائمة العروض الحالية لغير المقيمين',
'agency_title' => 'وكالة توظيف أوروبية – ليست صاحب العمل',
'agency_text' => 'تعرض Arktis وظائف سائقين في عدة دول أوروبية وتذكر شروط كل إعلان وأجره وآخر أجل. لكنها تعرض أيضاً إعلانات بآجال تقديم سابقة؛ لذلك تحقق من أن الإعلان ما زال مفتوحاً قبل التقديم. تعامل معها كوسيط توظيف، ولا يوجد تأكيد عام بأنها تقبل المتقدمين من المغرب أو توفر التأشيرة.',
'agency_link' => 'قائمة وظائف سائقي الشاحنات لدى Arktis',
'how_title' => 'ما الذي نتحقق منه في كل إعلان؟',
'how' => ['اسم صاحب العمل ومصدر الإعلان الأصلي','تاريخ النشر وآخر أجل للتقديم','C أو C+E والاعتراف بالرخصة المغربية','CAP / Code 95 وبطاقة التاكوغراف','اللغة والخبرة ونوع العقد والأجر الإجمالي','قبول المتقدم من خارج الاتحاد الأوروبي ودعم تصريح العمل كتابةً'],
'footer' => 'Edriouche Truck Job لا يبيع عقود العمل ولا يضمن التوظيف أو التأشيرة. تحقق دائماً من صاحب العمل والجهة الحكومية قبل إرسال الوثائق.'
],
'es' => [
'title' => 'Ofertas para conductores de camión en Europa',
'intro' => 'Guía independiente para Francia, Bélgica, Países Bajos, Alemania y Portugal. Esta página está separada de las ofertas de España y distingue entre vacantes concretas, portales de empleo y candidaturas generales.',
'date' => 'Última revisión de las fuentes: 30 de noviembre de 2026',
'notice_title' => 'Aviso antes de solicitar',
'notice' => 'Que exista una oferta o un portal de empleo no significa que la empresa acepte candidatos desde Marruecos ni que tramite un permiso de trabajo. No consideres confirmada una oportunidad para Marruecos salvo que la empresa lo indique expresamente. No pagues a intermediarios por contratos o visados.',
'lic_title' => 'Documentación: no confundir requisitos',
'lic' => 'El permiso marroquí C+E no se convierte automáticamente en un permiso europeo. CAP o Code 95 es la cualificación profesional; la tarjeta de tacógrafo es un documento distinto; y el permiso de trabajo/residencia es un procedimiento legal independiente.',
'status' => 'Estado de verificación',
'not_confirmed' => 'Aceptación de candidatos desde Marruecos: no confirmada',
'fr' => 'Francia',
'fr_text' => 'Consulta France Travail y busca Conducteur routier / poids lourd. Revisa cada anuncio para comprobar el permiso, FIMO/FCO o cualificación exigida, ubicación y aceptación de solicitudes desde fuera de la UE. El portal general no garantiza visado ni contratación internacional.',
'fr_link' => 'Buscar empleos de transporte pesado en France Travail',
'be' => 'Bélgica',
'be_text' => 'Bélgica tiene cuatro servicios públicos de empleo regionales: VDAB en Flandes, Forem en Valonia, Actiris en Bruselas y ADG en la comunidad germanófona. Busca Chauffeur CE o vrachtwagenchauffeur en la región correspondiente. Algunas vacantes exigen Code 95 y el idioma local. Pregunta expresamente por el permiso de trabajo para residentes en Marruecos.',
'be_link' => 'Servicios públicos de empleo: VDAB, Forem, Actiris y ADG',
'nl' => 'Países Bajos',
'nl_text' => 'Consulta Werk.nl, el servicio público de empleo, con las palabras vrachtwagenchauffeur o chauffeur CE. Comprueba el reconocimiento del permiso CE, Code 95 y tarjeta de conductor, y pregunta por escrito si ofrecen patrocinio del permiso de residencia y trabajo. Algunas agencias solo aceptan ciudadanos de la UE.',
'nl_link' => 'Portal oficial Werk.nl',
'de' => 'Alemania',
'de_text' => 'La normativa alemana, conforme al artículo 24a del Reglamento de Empleo, contempla dos vías para conductores de camión de terceros países. La primera se aplica a quienes ya tienen un permiso de conducción UE/EEE de la categoría correspondiente y la cualificación profesional inicial europea exigida; podrán trabajar una vez completados los trámites de residencia y la aprobación de la Agencia Federal de Empleo. La segunda vía es para quienes aún no tienen el permiso y la cualificación europeos: el empleador puede contratarlos durante la formación en tareas que no sean conducir profesionalmente, siempre que el contrato exija obtener el permiso alemán y la cualificación profesional en un máximo de 15 meses, y que exista una oferta concreta como conductor con ese mismo empleador después de completarlos. El candidato debe tener un permiso profesional válido de su país de origen, y deben cumplirse la aprobación laboral y el procedimiento de visado antes de empezar a trabajar. Esta vía puede ser relevante para titulares de un C+E marroquí, pero no supone aceptación automática ni garantiza el visado.',
'de_link' => 'Información oficial alemana para conductores profesionales de terceros países',
'de_employer' => 'Spedition ELAS: menciona apoyo con los trámites de visado, pero su página para candidatos de fuera de la UE indica que actualmente no acepta nuevas solicitudes. Por tanto, no la presentamos como una vacante abierta ni afirmamos que acepte permisos marroquíes.',
'de_age' => 'En la vía específica para conductores del artículo 24a, las personas de 45 años o más necesitan en 2026 un salario bruto anual de al menos 55.770 euros o acreditar una previsión de jubilación suficiente. Es una condición vinculada a esta vía legal, no una regla general para todos los empleos o visados en Alemania; confirma si se aplica a tu caso ante la misión alemana o la autoridad competente.',
'pt' => 'Portugal',
'pt_text' => 'IEFP dispone de una página oficial de vacantes para ciudadanos de terceros países que no residen en Portugal. Se requiere un contrato o una promesa de contrato de una empresa portuguesa y, si el empleador selecciona al candidato, este puede solicitar un visado de trabajo. Verificación del 8 de noviembre de 2026: la lista específica muestra 10 vacantes y ninguna corresponde actualmente a conductores de camión. Esto no excluye otras ofertas fuera de este canal; conviene revisar la lista cuando se actualice.',
'pt_link' => 'Portal IEFP para contratación internacional desde terceros países',
'pt_status' => 'El portal acepta expresamente solicitudes de ciudadanos de terceros países no residentes; entre las 10 vacantes actuales no figura ningún puesto de conductor de camión.',
'pt_current_link' => 'Consultar las vacantes actuales para no residentes',
'agency_title' => 'Agencia de contratación europea – no es el empleador',
'agency_text' => 'Arktis publica puestos de conductor en varios países europeos e indica condiciones, salario y plazo. Sin embargo, también muestra anuncios cuyo plazo ya ha vencido; comprueba que cada vacante siga abierta antes de solicitarla. Es una agencia de contratación y no hay confirmación general de que acepte candidatos desde Marruecos o tramite visados.',
'agency_link' => 'Ofertas de conductores en Arktis',
'how_title' => 'Qué comprobamos en cada oferta',
'how' => ['Nombre del empleador y fuente original','Fecha de publicación y plazo de solicitud','C o C+E y reconocimiento del permiso marroquí','CAP / Code 95 y tarjeta de tacógrafo','Idioma, experiencia, contrato y salario bruto','Aceptación de candidatos extracomunitarios y apoyo escrito para el permiso de trabajo'],
'footer' => 'Edriouche Truck Job no vende contratos ni garantiza empleo o visados. Verifica siempre al empleador y a la autoridad pública antes de enviar documentos.'
],
'fr' => [
'title' => 'Offres pour conducteurs routiers en Europe',
'intro' => 'Guide indépendant pour la France, la Belgique, les Pays-Bas, l’Allemagne et le Portugal. Cette page est distincte des offres en Espagne et différencie les postes précis, les portails d’emploi et les candidatures spontanées.',
'date' => 'Dernière vérification des sources : 30 novembre 2026',
'notice_title' => 'Avertissement avant de postuler',
'notice' => 'La présence d’une annonce ou d’un portail ne signifie pas que l’employeur accepte les candidats résidant au Maroc ou prend en charge un permis de travail. Une possibilité depuis le Maroc n’est confirmée que si l’employeur le précise explicitement. Ne payez aucun intermédiaire pour un contrat ou un visa.',
'lic_title' => 'Documents : ne pas confondre',
'lic' => 'Le permis marocain C+E ne devient pas automatiquement un permis européen. Le CAP ou Code 95 correspond à la qualification professionnelle ; la carte tachygraphe est un document distinct ; le permis de travail et de séjour constitue une procédure légale séparée.',
'status' => 'État de vérification',
'not_confirmed' => 'Acceptation de candidats depuis le Maroc : non confirmée',
'fr' => 'France',
'fr_text' => 'Consultez France Travail avec les mots Conducteur routier / poids lourd. Vérifiez chaque annonce : permis, FIMO/FCO ou qualification exigée, lieu de travail et acceptation des candidatures hors UE. Le portail général ne garantit ni visa ni recrutement international.',
'fr_link' => 'Rechercher des emplois poids lourds sur France Travail',
'be' => 'Belgique',
'be_text' => 'La Belgique dispose de quatre services publics régionaux : VDAB en Flandre, Forem en Wallonie, Actiris à Bruxelles et ADG dans la communauté germanophone. Recherchez Chauffeur CE ou vrachtwagenchauffeur dans la région concernée. Certaines offres exigent le Code 95 et la langue locale. Demandez explicitement si l’employeur peut obtenir un permis de travail pour une personne résidant au Maroc.',
'be_link' => 'Services publics de l’emploi : VDAB, Forem, Actiris et ADG',
'nl' => 'Pays-Bas',
'nl_text' => 'Consultez Werk.nl, le service public de l’emploi, avec vrachtwagenchauffeur ou chauffeur CE. Vérifiez la reconnaissance du permis CE, le Code 95 et la carte conducteur, puis demandez par écrit si l’employeur accompagne la demande de séjour et de travail. Certaines agences n’acceptent que les citoyens de l’UE.',
'nl_link' => 'Portail officiel Werk.nl',
'de' => 'Allemagne',
'de_text' => 'La réglementation allemande, conformément à l’article 24a du règlement sur l’emploi des étrangers, prévoit deux voies pour les conducteurs routiers de pays tiers. La première concerne les personnes qui possèdent déjà un permis UE/EEE de la catégorie requise et la qualification professionnelle initiale européenne exigée ; elles peuvent travailler après les démarches de séjour et l’accord de l’Agence fédérale pour l’emploi. La seconde concerne les personnes qui ne possèdent pas encore ces documents européens : l’employeur peut les embaucher pendant leur formation pour des tâches autres que la conduite professionnelle, à condition que le contrat prévoie l’obtention du permis allemand et de la qualification professionnelle dans un délai maximal de 15 mois, et qu’une offre concrète de poste de conducteur auprès du même employeur soit prévue après leur obtention. Le candidat doit déjà détenir un permis professionnel valide dans son pays d’origine. L’accord de l’autorité du travail et la procédure de visa restent nécessaires avant le début de l’emploi. Cette voie peut concerner un titulaire d’un permis marocain C+E, sans garantir son acceptation ni l’obtention du visa.',
'de_link' => 'Informations officielles allemandes pour les conducteurs de pays tiers',
'de_employer' => 'Spedition ELAS : mentionne une aide aux démarches de visa, mais sa page destinée aux candidats hors UE indique qu’elle ne reçoit actuellement plus de nouvelles candidatures. Nous ne la présentons donc pas comme une offre ouverte et ne confirmons pas qu’elle accepte les permis marocains.',
'de_age' => 'Dans la voie spécifique aux conducteurs prévue à l’article 24a, les personnes âgées de 45 ans ou plus doivent, en 2026, percevoir au moins 55 770 euros bruts par an ou justifier d’une prévoyance retraite suffisante. Cette condition est liée à cette voie juridique et ne constitue pas une règle générale pour tous les emplois ou visas en Allemagne ; vérifiez son application à votre situation auprès de l’autorité compétente.',
'pt' => 'Portugal',
'pt_text' => 'L’IEFP dispose d’une page officielle destinée aux ressortissants de pays tiers qui ne résident pas au Portugal. Un contrat ou une promesse de contrat d’une entreprise portugaise est nécessaire ; en cas de sélection, le candidat peut demander un visa de travail. Vérification du 8 novembre 2026 : la liste dédiée affiche 10 offres et aucune ne concerne actuellement les conducteurs de poids lourds. Cela n’exclut pas d’autres offres en dehors de ce dispositif ; consultez la liste lors de ses mises à jour.',
'pt_link' => 'Portail IEFP de recrutement international depuis les pays tiers',
'pt_status' => 'Le portail accepte explicitement les candidatures de ressortissants de pays tiers non-résidents ; aucune offre de chauffeur poids lourd ne figure parmi les 10 offres affichées actuellement.',
'pt_current_link' => 'Consulter les offres actuelles pour les non-résidents',
'agency_title' => 'Agence de recrutement européenne – pas l’employeur',
'agency_text' => 'Arktis publie des postes de conducteurs dans plusieurs pays européens avec les conditions, le salaire et la date limite. Toutefois, certaines annonces affichent déjà une date limite dépassée ; vérifiez que chaque poste est encore ouvert avant de postuler. Il s’agit d’une agence et rien ne confirme que toutes ses offres acceptent les candidats du Maroc ou prennent en charge un visa.',
'agency_link' => 'Offres de conducteurs chez Arktis',
'how_title' => 'Points vérifiés pour chaque annonce',
'how' => ['Nom de l’employeur et source originale','Date de publication et date limite','C ou C+E et reconnaissance du permis marocain','CAP / Code 95 et carte tachygraphe','Langue, expérience, contrat et salaire brut','Acceptation hors UE et aide écrite pour le permis de travail'],
'footer' => 'Edriouche Truck Job ne vend aucun contrat et ne garantit ni emploi ni visa. Vérifiez toujours l’employeur et l’autorité publique avant d’envoyer des documents.'
],
'en' => [
'title' => 'Truck Driver Opportunities in Europe',
'intro' => 'An independent guide to France, Belgium, the Netherlands, Germany and Portugal. This page is separate from Spain jobs and distinguishes specific vacancies, job portals and general applications.',
'date' => 'Sources last reviewed: 30 November 2026',
'notice_title' => 'Important before applying',
'notice' => 'A vacancy or job portal does not mean the employer accepts applicants from Morocco or sponsors a work permit. Treat an opportunity as open to applicants in Morocco only when the employer explicitly confirms this. Never pay an intermediary for a job contract or visa.',
'lic_title' => 'Understand the documents',
'lic' => 'A Moroccan C+E licence does not automatically become an EU licence. CAP or Code 95 is the professional qualification; the tachograph driver card is a separate document; and a work/residence permit is a separate legal process.',
'status' => 'Verification status',
'not_confirmed' => 'Applicants from Morocco accepted: not confirmed',
'fr' => 'France',
'fr_text' => 'Use the official France Travail portal and search for Conducteur routier / poids lourd. Check each vacancy for the licence, FIMO/FCO or qualification required, location and whether applications from outside the EU are accepted. A general search page does not guarantee a visa or international recruitment.',
'fr_link' => 'Search heavy-goods driving jobs on France Travail',
'be' => 'Belgium',
'be_text' => 'Belgium has four regional public employment services: VDAB in Flanders, Forem in Wallonia, Actiris in Brussels and ADG in the German-speaking Community. Search for Chauffeur CE or vrachtwagenchauffeur in the relevant region. Some roles require Code 95 and the local language. Ask explicitly whether the employer can arrange a work permit for an applicant living in Morocco.',
'be_link' => 'Regional public employment services: VDAB, Forem, Actiris and ADG',
'nl' => 'Netherlands',
'nl_text' => 'Use Werk.nl, the public employment service, and search for vrachtwagenchauffeur or chauffeur CE. Check recognition of the CE licence, Code 95 and driver card, and ask in writing whether the employer sponsors residence and work permission. Some agencies accept EU citizens only.',
'nl_link' => 'Official Werk.nl job portal',
'de' => 'Germany',
'de_text' => 'Under Section 24a of Germany’s Employment Regulation, there are two routes for professional drivers from non-EU countries. The first applies to people who already hold the required EU/EEA driving licence category and the required EU/EEA initial professional qualification; they may work after the residence formalities and Federal Employment Agency approval are completed. The second route is for people who do not yet hold those EU documents: an employer may hire them during training for duties other than professional truck driving, provided the contract requires them to obtain the German driving licence and professional qualification within 15 months, and a concrete truck-driver job is offered by the same employer after they qualify. The applicant must already hold a valid professional driving licence in their home country. Labour approval and the visa procedure must also be completed before employment begins. This route may be relevant to a holder of a Moroccan C+E licence, but it is not automatic acceptance and does not guarantee a visa.',
'de_link' => 'Official German guidance for professional drivers from third countries',
'de_employer' => 'Spedition ELAS: mentions visa assistance, but its page for non-EU applicants currently says it is not accepting new applications. We therefore do not present it as an open vacancy or claim that it accepts Moroccan licences.',
'de_age' => 'Under the specific professional-driver route in Section 24a, applicants aged 45 or older need, in 2026, a gross annual salary of at least €55,770 or proof of adequate pension provision. This condition is linked to this legal route and is not a general rule for every job or visa in Germany; confirm whether it applies to your case with the German mission or competent authority.',
'pt' => 'Portugal',
'pt_text' => 'IEFP has an official vacancies page specifically for non-EU citizens who do not live in Portugal. A Portuguese employer must provide an employment contract or promise of contract; if selected, the applicant can then apply for a work visa. Checked on 8 November 2026: the dedicated list shows 10 vacancies, none currently for truck drivers. This does not rule out other vacancies outside this channel; check the official list again when it is updated.',
'pt_link' => 'IEFP portal for international recruitment from third countries',
'pt_status' => 'This portal explicitly accepts applications from non-EU citizens living outside Portugal; none of the 10 current listings is for a truck driver.',
'pt_current_link' => 'View current vacancies for non-residents',
'agency_title' => 'European recruitment agency – not the employer',
'agency_text' => 'Arktis lists driver jobs in several European countries with requirements, pay and deadlines. However, some listings show application deadlines that have already passed; verify that each role is still open before applying. It is a recruitment agency, and there is no blanket confirmation that its roles accept applicants from Morocco or provide visa sponsorship.',
'agency_link' => 'Truck driver vacancies listed by Arktis',
'how_title' => 'What we check for every vacancy',
'how' => ['Employer name and original source','Publication date and application deadline','C or C+E and recognition of the Moroccan licence','CAP / Code 95 and tachograph driver card','Language, experience, contract and gross pay','Non-EU eligibility and written work-permit support'],
'footer' => 'Edriouche Truck Job does not sell job contracts or guarantee employment or visas. Always verify the employer and public authority before sending documents.'
]
];
$c = $copy[$locale] ?? $copy['ar'];
$items = [
['flag'=>'🇫🇷','key'=>'fr','url'=>'https://candidat.francetravail.fr/offres/recherche?libMetier=conducteur+poids+lourds&offresPartenaires=true'],
['flag'=>'🇧🇪','key'=>'be','url'=>'https://www.vdab.be/vindeenjob/jobs/truck-driver'],
['flag'=>'🇳🇱','key'=>'nl','url'=>'https://www.werk.nl/werkzoekenden/vacatures/'],
['flag'=>'🇩🇪','key'=>'de','url'=>'https://www.make-it-in-germany.com/en/visa-recognition/visa-types/other/professional-drivers'],
['flag'=>'🇵🇹','key'=>'pt','url'=>'https://iefponline.iefp.pt/IEFP/ofertas/emprego/recrutamento-internacional/estados-terceiros.jsp']
];
@endphp
<!doctype html>
<html lang="{{ $locale }}" dir="{{ $rtl ? 'rtl' : 'ltr' }}">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>{{ $c['title'] }} | Edriouche Truck Job</title>
<style>
*{box-sizing:border-box}body{margin:0;background:#f3f6fa;color:#202b38;font:16px/1.8 Arial,sans-serif}.wrap{max-width:960px;margin:auto;padding:18px}.hero,.country,.notice,.docs,.agency,.checks{background:#fff;border-radius:14px;padding:20px;margin:16px 0;box-shadow:0 3px 12px #10243a12}h1,h2{color:#0756a8;line-height:1.4}.hero{text-align:center}.notice{border-inline-start:6px solid #d99a16;background:#fffaf0}.country{border-inline-start:5px solid #168b58}.status{display:inline-block;background:#fff1d6;color:#805300;padding:3px 10px;border-radius:20px;font-size:14px}.links a{display:inline-block;margin:6px 0;color:#0756a8;font-weight:bold}.lang{display:flex;gap:12px;flex-wrap:wrap;justify-content:center;padding:12px}.lang a{color:#0756a8}li{margin:5px 0}footer{text-align:center;color:#586575;padding:25px}
</style>
</head>
<body>
@include('partials.language-switcher')
<main class="wrap">
<section class="hero"><h1>🚛 {{ $c['title'] }}</h1><p>{{ $c['intro'] }}</p><small>{{ $c['date'] }}</small></section>
<section class="notice"><h2>⚠️ {{ $c['notice_title'] }}</h2><p>{{ $c['notice'] }}</p></section>
<section class="docs"><h2>📄 {{ $c['lic_title'] }}</h2><p>{{ $c['lic'] }}</p></section>
@foreach($items as $item)
<section class="country">
<h2>{{ $item['flag'] }} {{ $c[$item['key']] }}</h2>
<p>{{ $c[$item['key'].'_text'] }}</p>
<p><span class="status">{{ $c['status'] }}: {{ $item['key'] === 'pt' ? $c['pt_status'] : $c['not_confirmed'] }}</span></p>
<div class="links"><a href="{{ $item['url'] }}" target="_blank" rel="noopener">{{ $c[$item['key'].'_link'] }} ↗</a></div>
@if($item['key']==='pt')
<div class="links"><a href="https://iefponline.iefp.pt/IEFP/pesquisas/search.do?candEstadosTerceiros=true&amp;cat=ofertaEmprego" target="_blank" rel="noopener">{{ $c['pt_current_link'] }} ↗</a></div>
@endif
@if($item['key']==='be')
<div class="links">
<a href="https://www.leforem.be/" target="_blank" rel="noopener">Forem – Wallonia ↗</a> ·
<a href="https://www.actiris.brussels/" target="_blank" rel="noopener">Actiris – Brussels ↗</a> ·
<a href="https://adg.be/" target="_blank" rel="noopener">ADG – German-speaking Community ↗</a>
</div>
@endif
@if($item['key']==='de')
<p>{{ $c['de_age'] }}</p>
<div class="links"><a href="https://spedition-elas.com/en/karriere/nicht-eu-fahrer" target="_blank" rel="noopener">{{ $c['de_employer'] }} ↗</a></div>
@endif
</section>
@endforeach
<!-- New vacancies verified against original sources on 30 November 2026 -->
<!-- New vacancies verified against original sources on 30 November 2026 -->
<section class="country">
<h2>🇧🇪 Accent Jobs — @if($locale==='en')CE driver, maritime container transport (Mendonk)@elseif($locale==='es')Conductor CE para transporte de contenedores marítimos (Mendonk)@elseif($locale==='fr')Chauffeur CE — transport de conteneurs maritimes (Mendonk)@else سائق CE لنقل الحاويات البحرية (Mendonk)@endif</h2>
<p><strong>@if($locale==='en')Published 19 November 2026 · Checked 30 November 2026 @elseif($locale==='es')Publicado el 19 de noviembre de 2026 · Verificado el 30 de noviembre de 2026 @elseif($locale==='fr')Publié le 19 novembre 2026 · Vérifié le 30 novembre 2026 @else نُشر 19 نوفمبر 2026 · آخر تحقق 30 نوفمبر 2026 @endif</strong></p>
<p>@if($locale==='en')Valid CE licence. ADR (packages) and container experience are advantages. Code 95 and tachograph card are not specified in the advert. @elseif($locale==='es')Permiso CE válido. ADR (bultos) y experiencia con contenedores son ventajas. El anuncio no especifica Code 95 ni tarjeta de tacógrafo. @elseif($locale==='fr')Permis CE valide. ADR colis et expérience des conteneurs sont des atouts. L’annonce ne précise pas le Code 95 ni la carte tachygraphe. @else رخصة CE سارية. ADR للطرود وخبرة الحاويات ميزتان إضافيتان. الإعلان لا يحدد Code 95 أو بطاقة التاكوغراف. @endif</p>
<p>@if($locale==='en')Gross pay: €15.6285/hour; net ARAB allowance: €1.8175/hour; gross overnight allowance: €47.9310/night. Full-time daytime work, temporary agency contract with possibility of permanent employment. Start between 04:00 and 06:00; 15–18 trips daily, sometimes multi-day with overnight stays. @elseif($locale==='es')Salario bruto: 15,6285 €/hora; complemento ARAB neto: 1,8175 €/hora; dieta bruta por pernocta: 47,9310 €/noche. Jornada completa diurna, contrato temporal con posibilidad de indefinido. Inicio entre 04:00 y 06:00; 15–18 trayectos diarios, a veces de varios días con pernocta. @elseif($locale==='fr')Salaire brut : 15,6285 €/h ; indemnité ARAB nette : 1,8175 €/h ; indemnité brute de nuitée : 47,9310 €/nuit. Temps plein de jour, intérim avec possibilité de CDI. Début entre 04h00 et 06h00 ; 15 à 18 trajets par jour, parfois sur plusieurs jours avec nuitée. @else الأجر الإجمالي 15.6285 يورو للساعة؛ تعويض ARAB الصافي 1.8175 يورو للساعة؛ تعويض المبيت الإجمالي 47.9310 يورو لليلة. دوام كامل نهاري، عمل مؤقت مع إمكانية عقد دائم. بداية العمل بين 04:00 و06:00؛ 15–18 رحلة يومياً مع احتمال رحلات متعددة الأيام والمبيت. @endif</p>
<p>@if($locale==='en')Vacancy count and deadline are not stated. Recruitment from Morocco and work-permit support are not stated. @elseif($locale==='es')No se indican el número de puestos ni la fecha límite. Tampoco se indica la contratación desde Marruecos ni el apoyo para obtener permiso de trabajo. @elseif($locale==='fr')Le nombre de postes et la date limite ne sont pas précisés. Le recrutement depuis le Maroc et l’aide au permis de travail ne sont pas indiqués. @else عدد المناصب وآخر أجل غير مذكورين. التوظيف من المغرب ودعم تصريح العمل غير مذكورين. @endif</p>
<div class="links"><a href="https://www.vdab.be/vindeenjob/vacatures/75087192/chauffeur-ce-zeecontainers" target="_blank" rel="noopener">VDAB — @if($locale==='en')original vacancy @elseif($locale==='es')oferta original @elseif($locale==='fr')annonce originale @else الإعلان الأصلي @endif ↗</a> · <a href="https://accentjobs.be/nl/vacature/chauffeur-ce-zeecontainers-579240" target="_blank" rel="noopener">Accent Jobs ↗</a></div>
</section>
<section class="country">
<h2>🇩🇪 ZAG Menschen & Perspektiven — @if($locale==='en')CE truck driver (Staßfurt)@elseif($locale==='es')Conductor de camión CE (Staßfurt)@elseif($locale==='fr')Conducteur poids lourd CE (Staßfurt)@else سائق شاحنة CE (Staßfurt)@endif</h2>
<p><strong>@if($locale==='en')Published approximately 16 November 2026 · Checked 30 November 2026 @elseif($locale==='es')Publicado aproximadamente el 16 de noviembre de 2026 · Verificado el 30 de noviembre de 2026 @elseif($locale==='fr')Publié vers le 16 novembre 2026 · Vérifié le 30 novembre 2026 @else نُشر تقريباً في 16 نوفمبر 2026 · آخر تحقق 30 نوفمبر 2026 @endif</strong></p>
<p>@if($locale==='en')CE licence with Code 95 and relevant professional qualification required; initial freight-transport experience is preferred. Tachograph-card requirement is not stated. @elseif($locale==='es')Se exige permiso CE con Code 95 y la cualificación profesional correspondiente; se valora experiencia inicial en transporte de mercancías. No se especifica la tarjeta de tacógrafo. @elseif($locale==='fr')Permis CE avec Code 95 et qualification professionnelle correspondante exigés ; une première expérience en transport de marchandises est souhaitable. La carte tachygraphe n’est pas précisée. @else رخصة CE مع Code 95 وتأهيل مهني مناسب؛ الخبرة الأولية في نقل البضائع مفضلة. بطاقة التاكوغراف غير مذكورة. @endif</p>
<p>@if($locale==='en')€18.50/hour; the original advert does not explicitly say whether gross or net. Full-time employee-leasing assignment, immediate start. Weekly hours, number of vacancies and deadline are not stated. @elseif($locale==='es')18,50 €/hora; el anuncio original no aclara si el importe es bruto o neto. Jornada completa mediante cesión de trabajadores, incorporación inmediata. No se indican las horas semanales, el número de puestos ni el plazo. @elseif($locale==='fr')18,50 €/h ; l’annonce originale ne précise pas s’il s’agit d’un montant brut ou net. Temps plein en mise à disposition de personnel, début immédiat. Les heures hebdomadaires, le nombre de postes et la date limite ne sont pas précisés. @else 18.50 يورو للساعة؛ الإعلان الأصلي لا يحدد صراحة هل المبلغ إجمالي أم صافٍ. دوام كامل بنظام الإعارة الوظيفية، وبداية فورية. ساعات العمل الأسبوعية وعدد المناصب وآخر أجل غير مذكورة. @endif</p>
<p>@if($locale==='en')Recruitment from Morocco and work-permit support are not stated. @elseif($locale==='es')No se indican la contratación desde Marruecos ni el apoyo para obtener permiso de trabajo. @elseif($locale==='fr')Le recrutement depuis le Maroc et l’aide au permis de travail ne sont pas précisés. @else التوظيف من المغرب ودعم تصريح العمل غير مذكورين. @endif</p>
<div class="links"><a href="https://www.arbeitsagentur.de/jobsuche/jobdetail/12951-41d90c4e-ce6f-4a92--S" target="_blank" rel="noopener">Bundesagentur für Arbeit — @if($locale==='en')official vacancy @elseif($locale==='es')oferta oficial @elseif($locale==='fr')annonce officielle @else الإعلان الرسمي @endif ↗</a> · <a href="https://www.heyjobs.co/de-de/jobs/41d90c4e-ce6f-4a92-a8a2-c424d3be5d5d" target="_blank" rel="noopener">ZAG ↗</a></div>
</section>
@include('partials.europe-weekly-jobs')
<section class="agency"><h2>🌍 {{ $c['agency_title'] }}</h2><p>{{ $c['agency_text'] }}</p><div class="links"><a href="https://arktis.group/jobs/drive/" target="_blank" rel="noopener">{{ $c['agency_link'] }} ↗</a></div></section>
<section class="checks"><h2>✔️ {{ $c['how_title'] }}</h2><ul>@foreach($c['how'] as $line)<li>{{ $line }}</li>@endforeach</ul></section>
<footer>{{ $c['footer'] }}<br>© 2026 Edriouche Truck Job</footer>
</main>
</body></html>