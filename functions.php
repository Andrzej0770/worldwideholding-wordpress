<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * WorldwideHolding theme functions
 */

/* ---------------------------
   Assets (CSS/JS)
---------------------------- */
add_action('wp_enqueue_scripts', function () {

  // MAIN CSS (дизайн)
  $css_rel  = '/assets/css/main.css';
  $css_path = get_theme_file_path($css_rel);

  if (file_exists($css_path)) {
    wp_enqueue_style(
      'wh-main',
      get_theme_file_uri($css_rel),
      [],
      filemtime($css_path)
    );
  } else {
    // fallback
    $fallback = get_theme_file_path('/style.css');
    wp_enqueue_style(
      'wh-style',
      get_stylesheet_uri(),
      [],
      file_exists($fallback) ? filemtime($fallback) : null
    );
  }

  // JS (если есть)
  $js_rel  = '/assets/js/main.js';
  $js_path = get_theme_file_path($js_rel);

  if (file_exists($js_path)) {
    wp_enqueue_script(
      'wh-main',
      get_theme_file_uri($js_rel),
      [],
      filemtime($js_path),
      true
    );
  }
});


/* ---------------------------
   i18n (RU default)
---------------------------- */

function wh_get_lang() {

  // 1) ?lang=xx
  if (isset($_GET['lang'])) {
    $lang = strtolower(sanitize_text_field($_GET['lang']));
    if (in_array($lang, ['ru','pl','en','uk'], true)) {
      setcookie('wh_lang', $lang, time() + 3600*24*365, '/');
      $_COOKIE['wh_lang'] = $lang; // применить сразу
      return $lang;
    }
  }

  // 2) cookie
  if (isset($_COOKIE['wh_lang'])) {
    $lang = strtolower(sanitize_text_field($_COOKIE['wh_lang']));
    if (in_array($lang, ['ru','pl','en','uk'], true)) {
      return $lang;
    }
  }

  return 'ru';
}

function wh_lang_label($lang = null) {
  $lang = $lang ? strtolower($lang) : wh_get_lang();
  $map = [
    'ru' => 'RU',
    'pl' => 'PL',
    'en' => 'EN',
    'uk' => 'UK',
  ];
  return $map[$lang] ?? 'RU';
}

function wh_set_lang_url($lang) {
  $lang = strtolower($lang);
  if (!in_array($lang, ['ru','pl','en','uk'], true)) $lang = 'ru';

  // у тебя сайт по сути на главной, поэтому можно так:
  return esc_url( add_query_arg('lang', $lang, home_url('/')) );
}

function wh_i18n_dict() {
  return [
    'ru' => [
        'nav_about' => 'О нас',
        'nav_services' => 'Услуги',
        'nav_why' => 'Почему мы',
        'nav_contact' => 'Контакты',

        'hero_kicker' => 'Администрация • Поддержка • Партнёрство',
        'hero_title' => 'Worldwide Holding',
        'hero_subtitle' => 'Мы занимаемся административным сопровождением и решением формальных
		вопросов по всей территории Польши. Все формальности, подача документов,
		взаимодействие с учреждениями и организация процесса - наша работа!',
        'hero_primary' => 'Связаться',
        'hero_secondary' => 'Услуги',

        'stat_1_value' => '3000+',
        'stat_1_label' => 'выполненных задач',
        'stat_2_value' => '2500+',
        'stat_2_label' => 'оформленных доверенностей',
        'stat_3_value' => '50+',
        'stat_3_label' => 'стран охватывает география клиентов',

        'hero_card_title' => 'Сферы работы',
        'hero_card_item1' => 'Административные задачи по доверенности',
        'hero_card_item2' => 'Подача и получение документов',
        'hero_card_item3' => 'Взаимодействие с государственными и частными организациями',
        'hero_card_item4' => 'Координация процессов без личного присутствия клиента',
        'hero_card_text' => 'Где бы вы ни находились - достаточно оформить доверенность.
		Мы берём на себя все формальности и доводим процесс до результата.',
        'hero_card_btn' => 'Передать задачу',

        'about_title' => 'О нас',
        'about_text' => 'Worldwide Holding - компания, специализирующаяся на административном
		сопровождении и выполнении формальных действий от имени клиента в Польше. Мы работаем по доверенности и берём на себя решение административных задач,
		взаимодействие с учреждениями и сопровождение процессов без необходимости
		личного присутствия клиента. Где бы вы ни находились, мы обеспечиваем выполнение формальностей и контроль
		процесса до завершения задачи.',
        'about_b1_title' => 'Исполнение',
        'about_b1_text' => 'Мы не консультируем и не даём рекомендаций - мы выполняем конкретные
		административные действия от имени клиента.',
        'about_b2_title' => 'Доверенность',
        'about_b2_text' => 'Работаем на основании доверенности. Клиенту не требуется личное присутствие или
		участие в процессе.',
        'about_b3_title' => 'Контроль процесса',
        'about_b3_text' => 'Отслеживаем сроки, статус и прохождение формальностей до полного завершения задачи.',

        'services_title' => 'Услуги',
        'srv1_title' => 'Административное сопровождение',
        'srv1_text' => 'Выполнение формальных действий от имени клиента на основании доверенности, без необходимости личного присутствия.',
        'srv2_title' => 'Подача и получение документов',
        'srv2_text' => 'Организация подачи заявлений, получение справок и документов, контроль статуса и сроков выполнения. Работаем четко по актуальным чек 			листам.',
        'srv3_title' => 'Взаимодействие с учреждениями',
        'srv3_text' => 'Контакт с государственными и частными организациями, сопровождение процессов ирешение формальных вопросов. Максимально экономим ваше 			время, просто
		доверьтесь.',
        'srv4_title' => 'Координация административных процессов',
        'srv4_text' => 'ККонтроль этапов, сроков и завершения задач с минимальным вовлечением клиента.
		Работа с десятками дел одновременно без опозданий.',

        'why_title' => 'Почему Worldwide Holding',
        'why_1_title' => 'Профессиональный подход',
        'why_1_text' => 'Мы ежедневно работаем с административными процессами и формальностями. Знаем,
		как они устроены на практике и как доводить задачи до результата.',
        'why_2_title' => 'Тысячи успешно закрытых дел',
        'why_2_text' => 'За время работы мы выполнили большое количество административных задач для клиентов из разных стран. Большинство обращений приходят по 		рекомендациям.',
        'why_3_title' => 'Нам доверяют',
        'why_3_text' => 'Клиенты передают нам задачи по доверенности, потому что уверены в надёжности, конфиденциальности и ответственности.',

		'inst_title' => 'Учреждения и организации',
		'inst_text' => 'Мы взаимодействуем с государственными и частными организациями в рамках выполнения административных формальностей от имени клиента.
Это включает коммуникацию с учреждениями, подачу и получение документов, а также сопровождение процессов на всех этапах.',
		'inst_col1_title' => 'Ужонды и реестры',
		'inst_col2_title' => 'Органы и сервисы',

		'inst_gov' => 'GOV.PL (портал госуслуг)',
		'inst_gov_sub' => 'Официальный портал государства',
		'inst_uw' => 'Urząd Wojewódzki (Mazowieckie)',
		'inst_uw_sub' => 'Воеводское управление',
		'inst_tax' => 'Podatki (налоги)',
		'inst_tax_sub' => 'Налоговые сервисы',
		'inst_zus' => 'ZUS',
		'inst_zus_sub' => 'Социальное страхование',
		'inst_ceidg' => 'CEIDG (реестр бизнеса)',
		'inst_ceidg_sub' => 'Регистрация/данные предпринимателей',
		'inst_gus' => 'GUS',
		'inst_gus_sub' => 'Статистика / справочные данные',

		'inst_nfz' => 'NFZ',
		'inst_nfz_sub' => 'Медицинское страхование',
		'inst_social' => 'Rodzina i polityka społeczna',
		'inst_social_sub' => 'Социальные вопросы/поддержка',
		'inst_court' => 'Sprawiedliwość (суды/право)',
		'inst_court_sub' => 'Правовые сервисы',
		'inst_mswia' => 'MSWiA',
		'inst_mswia_sub' => 'Администрация / внутренние дела',
		'inst_banks' => 'Banki (справочные)',
		'inst_banks_sub' => 'Информация и услуги банков',
		'inst_edu' => 'Edukacja',
		'inst_edu_sub' => 'Образование / учреждения',
		
        'contact_title' => 'Контакты',
        'contact_lead' => 'Передайте задачу — мы сделаем всё остальное.',
        'contact_card_left' => 'Контактные данные',
        'contact_email_label' => 'E-mail',
        'contact_email' => 'sales@worldwideholding.pl',
        'contact_phone_label' => 'Телефон',
        'contact_phone' => '+48 787 787 535',
        'contact_phone_tel' => '+48787787535',
        'contact_location_label' => 'Локация',
        'contact_city' => 'Polska ',

        'contact_card_right' => 'Заявка',
        'contact_right_text' => 'Передайте задачу — мы сделаем всё остальное. Быстро свяжемся и подскажем, что нужно для старт.',
        'contact_btn' => 'Передать задачу!',

        'modal_title' => 'Контактная форма',
        'modal_sub' => 'Передайте задачу — мы сделаем всё остальное.',
        'footer_rights' => 'Все права защищены.',
      ],

      'pl' => [
        'nav_about' => 'O nas',
        'nav_services' => 'Usługi',
        'nav_why' => 'Dlaczego my',
        'nav_contact' => 'Kontakt',

        'hero_kicker' => 'Administracja • Wsparcie • Partnerstwo',
        'hero_title' => 'Worldwide Holding',
        'hero_subtitle' => 'Zajmujemy się obsługą administracyjną i rozwiązywaniem kwestii formalnych
na terenie całej Polski. Wszystkie formalności, składanie dokumentów,
współpraca z instytucjami i organizacja procesu – to nasza praca!',
        'hero_primary' => 'Kontakt',
        'hero_secondary' => 'Usługi',

        'stat_1_value' => '3000+',
        'stat_1_label' => 'zrealizowanych spraw',
        'stat_2_value' => '2500+',
        'stat_2_label' => 'udzielonych pełnomocnictw',
        'stat_3_value' => '50+',
        'stat_3_label' => 'krajów obejmuje geografia klientów',

        'hero_card_title' => 'Zakres działań',
        'hero_card_item1' => 'Obsługa administracyjna na podstawie pełnomocnictwa',
        'hero_card_item2' => 'Wypełnianie formalności w imieniu klienta',
        'hero_card_item3' => 'Składanie i odbieranie dokumentów',
        'hero_card_item4' => 'Współpraca z organizacjami państwowymi i prywatnymi',
        'hero_card_text' => 'Zajmujemy się wszystkimi formalnościami i doprowadzamy proces do końca.',
        'hero_card_btn' => 'Przekazać zadanie',

        'about_title' => 'O nas',
        'about_text' => 'Worldwide Holding to firma, która zajmuje się obsługą administracyjną
i załatwianiem formalności w imieniu klienta w Polsce.
Działamy na podstawie pełnomocnictwa i zajmujemy się rozwiązywaniem zadań administracyjnych,
współpracą z instytucjami oraz obsługą procesów bez konieczności
osobistej obecności klienta.
Niezależnie od tego, gdzie się znajdujesz, zapewniamy dopełnienie formalności i kontrolę
procesu do momentu zakończenia zadania.',
        'about_b1_title' => 'Realizacja',
        'about_b1_text' => 'Nie doradzamy ani nie udzielamy rekomendacji – wykonujemy konkretne
czynności administracyjne w imieniu klienta.',
        'about_b2_title' => 'Pełnomocnictwo',
        'about_b2_text' => 'Pracujemy na podstawie pełnomocnictwa. Klient nie musi być obecny ani
uczestniczyć w procesie.',
        'about_b3_title' => 'Kontrola procesu',
        'about_b3_text' => 'Śledzimy terminy, status i przebieg formalności aż do całkowitego zakończenia
zadania.',

        'services_title' => 'Usługi',
        'srv1_title' => 'Obsługa administracyjna',
        'srv1_text' => 'Wykonanie formalnych czynności w imieniu klienta na podstawie pełnomocnictwa, bez
konieczności osobistej obecności.',
        'srv2_title' => 'Składanie i odbiór dokumentów',
        'srv2_text' => 'Organizacja składania wniosków, uzyskiwanie zaświadczeń i dokumentów, kontrola statusu i
terminów realizacji. Pracujemy zgodnie z aktualnymi listami kontrolnymi.',
        'srv3_title' => 'Kontakt z instytucjami',
        'srv3_text' => 'Kontakt z organizacjami państwowymi i prywatnymi, wsparcie procesów i
rozwiązywanie formalnych kwestii. Oszczędzamy maksymalnie Twój czas, po prostu
zaufaj nam.',
        'srv4_title' => 'Koordynacja procesów administracyjnych',
        'srv4_text' => 'Kontrola etapów, terminów i zakończenia zadań przy minimalnym zaangażowaniu klienta.
Praca nad dziesiątkami spraw jednocześnie bez opóźnień.',

        'why_title' => 'Dlaczego Worldwide Holding',
        'why_1_title' => 'Profesjonalne podejście',
        'why_1_text' => 'Codziennie mamy do czynienia z procesami administracyjnymi i formalnościami. Wiemy,
jak działają one w praktyce i jak doprowadzić zadania do końca.',
        'why_2_title' => 'Tysiące pomyślnie zamkniętych spraw',
        'why_2_text' => 'W trakcie naszej działalności wykonaliśmy wiele zadań administracyjnych dla
klientów z różnych krajów. Większość zleceń otrzymujemy dzięki rekomendacjom.',
        'why_3_title' => 'Zaufanie',
        'why_3_text' => 'Klienci powierzają nam zadania na podstawie pełnomocnictwa, ponieważ są przekonani o naszej rzetelności,
poufności i odpowiedzialności.',

		  'inst_title' => 'Instytucje i organizacje',
		'inst_text' => 'Współpracujemy z instytucjami publicznymi oraz prywatnymi w ramach realizacji czynności administracyjnych w imieniu klienta.
Obejmuje to komunikację z urzędami, składanie i odbiór dokumentów oraz koordynację procesów na wszystkich etapach.',
		'inst_col1_title' => 'Urzędy i rejestry',
		'inst_col2_title' => 'Organy i serwisy',

		'inst_gov' => 'GOV.PL (portal państwowy)',
		'inst_gov_sub' => 'Oficjalny portal administracji',
		'inst_uw' => 'Urząd Wojewódzki (Mazowieckie)',
		'inst_uw_sub' => 'Urzędowe sprawy województwa',
		'inst_tax' => 'Podatki',
		'inst_tax_sub' => 'Serwisy podatkowe',
		'inst_zus' => 'ZUS',
		'inst_zus_sub' => 'Ubezpieczenia społeczne',
		'inst_ceidg' => 'CEIDG',
		'inst_ceidg_sub' => 'Rejestr działalności gospodarczej',
		'inst_gus' => 'GUS',
		'inst_gus_sub' => 'Statystyka i dane',

		'inst_nfz' => 'NFZ',
		'inst_nfz_sub' => 'Ubezpieczenie zdrowotne',
		'inst_social' => 'Rodzina i polityka społeczna',
		'inst_social_sub' => 'Sprawy społeczne',
		'inst_court' => 'Sprawiedliwość',
		'inst_court_sub' => 'Prawo / usługi',
		'inst_mswia' => 'MSWiA',
		'inst_mswia_sub' => 'Administracja / sprawy wewnętrzne',
		'inst_banks' => 'Banki (informacyjnie)',
		'inst_banks_sub' => 'Informacje i usługi bankowe',
		'inst_edu' => 'Edukacja',
		'inst_edu_sub' => 'Oświata / instytucje',
		  
        'contact_title' => 'Kontakt',
        'contact_lead' => 'Przekaż nam zadanie — my zajmiemy się resztą.',
        'contact_card_left' => 'Dane kontaktowe',
        'contact_email_label' => 'E-mail',
        'contact_email' => 'sales@worldwideholding.pl',
        'contact_phone_label' => 'Telefon',
        'contact_phone' => '+48 787 787 535',
        'contact_phone_tel' => '+48787787535',
        'contact_location_label' => 'Lokalizacja',
        'contact_city' => 'Polska ',

        'contact_card_right' => 'Formularz',
        'contact_right_text' => 'Przekaż nam zadanie — my zajmiemy się resztą. Szybko skontaktujemy się z Tobą i podpowiemy, co
jest potrzebne, aby rozpocząć.',
        'contact_btn' => 'Przekazać zadanie!',

        'modal_title' => 'Formularz kontaktowy',
        'modal_sub' => 'Napisz do nas — odpowiemy możliwie szybko.',
        'footer_rights' => 'Wszelkie prawa zastrzeżone.',
      ],

      'en' => [
        'nav_about' => 'About',
        'nav_services' => 'Services',
        'nav_why' => 'Why us',
        'nav_contact' => 'Contact',

        'hero_kicker' => 'Administration • Support • Partnership',
        'hero_title' => 'Worldwide Holding',
        'hero_subtitle' => 'We provide administrative support and resolve formal issues throughout Poland.
All formalities, document submission, interaction with institutions, and organization of the process are our responsibility.
We offer comprehensive support for the entire process of obtaining a residence permit in Poland.',
        'hero_primary' => 'Contact',
        'hero_secondary' => 'Services',

        'stat_1_value' => '3000+',
        'stat_1_label' => 'completed cases',
        'stat_2_value' => '2500+',
        'stat_2_label' => 'issued POAs',
        'stat_3_value' => '50+',
        'stat_3_label' => 'countries covered by customer geography',

        'hero_card_title' => 'Scope of work',
        'hero_card_item1' => 'Administrative support by power of attorney',
        'hero_card_item2' => 'Completing formalities on behalf of the client',
        'hero_card_item3' => 'Submitting and receiving documents',
        'hero_card_item4' => 'Interacting with government and private organizations',
        'hero_card_text' => 'Coordinating processes without the clients personal presence Wherever you are, all you need to do is sign a power of attorney.
		We take care of all the formalities and see the process through to completion.',
        'hero_card_btn' => 'Assign a task',

        'about_title' => 'About us',
        'about_text' => 'Worldwide Holding is a company specializing in administrative support and performing formal actions on behalf of clients in Poland.
		We work on a power of attorney basis and take care of administrative tasks, interaction with institutions, and process support without the need for
		the clients personal presence. Wherever you are, we ensure that formalities are completed and monitor the process until the task is completed.',
        'about_b1_title' => 'Execution',
        'about_b1_text' => 'We do not advise or make recommendations—we perform specific administrative actions on behalf of the client.',
        'about_b2_title' => 'Power of attorney',
        'about_b2_text' => 'We work on the basis of a power of attorney. The client does not need to be present in person or participate in the process.',
        'about_b3_title' => 'Process control',
        'about_b3_text' => 'We track deadlines, status, and the completion of formalities until the task is fully completed.',

        'services_title' => 'Services',
        'srv1_title' => 'Administrative support',
        'srv1_text' => 'Performing formal actions on behalf of the client based on a power of attorney, without the need for personal presence.',
        'srv2_title' => 'Document submission & pickup',
        'srv2_text' => 'Organization of application submission, receipt of certificates and documents, monitoring of status and deadlines.
		We work strictly according to current checklists.',
        'srv3_title' => 'Communication with institutions',
        'srv3_text' => 'Contact with government and private organizations, process support, and resolution of formal issues. We save you as much time as 				possible, just trust us.',
        'srv4_title' => 'Coordination of administrative processes',
        'srv4_text' => 'Monitoring stages, deadlines, and task completion with minimal client involvement. Working on dozens of cases simultaneously without 			delays.',

        'why_title' => 'Why Worldwide Holding',
        'why_1_title' => 'Professional approach',
        'why_1_text' => 'We deal with administrative processes and formalities on a daily basis. We know how they work in practice and how to get things done.',
        'why_2_title' => 'Thousands of successfully closed cases',
        'why_2_text' => 'During our work, we have performed a large number of administrative tasks for clients from different countries. Most requests come 			through recommendations.',
        'why_3_title' => 'We are trusted',
        'why_3_text' => 'Clients entrust us with tasks because they are confident in our reliability, confidentiality, and responsibility.',

		  'inst_title' => 'Institutions & services',
		'inst_text' => 'We cooperate with public and private institutions as part of carrying out administrative formalities on behalf of the client.
		This includes communication with institutions, submission and collection of documents, and coordination of processes at every stage.',
		'inst_col1_title' => 'Offices & registers',
		'inst_col2_title' => 'Authorities & services',

		'inst_gov' => 'GOV.PL (government portal)',
		'inst_gov_sub' => 'Official public services portal',
		'inst_uw' => 'Voivodeship Office (Mazowieckie)',
		'inst_uw_sub' => 'Regional administration',
		'inst_tax' => 'Taxes (Podatki)',
		'inst_tax_sub' => 'Tax services',
		'inst_zus' => 'ZUS',
		'inst_zus_sub' => 'Social insurance',
		'inst_ceidg' => 'CEIDG (business register)',
		'inst_ceidg_sub' => 'Business registration / data',
		'inst_gus' => 'GUS',
		'inst_gus_sub' => 'Statistics / data',

		'inst_nfz' => 'NFZ',
		'inst_nfz_sub' => 'Health insurance',
		'inst_social' => 'Family & social policy',
		'inst_social_sub' => 'Social matters / support',
		'inst_court' => 'Justice services',
		'inst_court_sub' => 'Legal services',
		'inst_mswia' => 'MSWiA',
		'inst_mswia_sub' => 'Administration / internal affairs',
		'inst_banks' => 'Banks (info)',
		'inst_banks_sub' => 'Banking information/services',
		'inst_edu' => 'Education',
		'inst_edu_sub' => 'Education institutions/services',
		  
        'contact_title' => 'Contact',
        'contact_lead' => 'Assign the task — we will take care of the rest.',
        'contact_card_left' => 'Contact details',
        'contact_email_label' => 'E-mail',
        'contact_email' => 'sales@worldwideholding.pl',
        'contact_phone_label' => 'Phone',
        'contact_phone' => '+48 787 787 535',
        'contact_phone_tel' => '+48787787535',
        'contact_location_label' => 'Location',
        'contact_city' => 'Poland ',

        'contact_card_right' => 'Form',
        'contact_right_text' => 'Send us your task — well take care of the rest. Well get back to you quickly and tell you what you need to get started.',
        'contact_btn' => 'Pass on the task!',

        'modal_title' => 'Contact form',
        'modal_sub' => 'Write to us — we’ll respond quickly.',
        'footer_rights' => 'All rights reserved.',
      ],

      'uk' => [
        'nav_about' => 'Про нас',
        'nav_services' => 'Послуги',
        'nav_why' => 'Чому ми',
        'nav_contact' => 'Контакти',

        'hero_kicker' => 'Адміністрація • Підтримка • Партнерство',
        'hero_title' => 'Worldwide Holding',
        'hero_subtitle' => 'Ми займаємося адміністративним супроводом і вирішенням формальних питань по всій території Польщі. Всі формальності, подання 				документів, взаємодія з установами та організація процесу - наша робота!',
        'hero_primary' => 'Звʼязатися',
        'hero_secondary' => 'Послуги',

        'stat_1_value' => '3000+',
        'stat_1_label' => 'виконаних справ',
        'stat_2_value' => '2500+',
        'stat_2_label' => 'оформлених доручень',
        'stat_3_value' => '50+',
        'stat_3_label' => 'країн охоплює географія клієнтів',

        'hero_card_title' => 'Сфери роботи',
        'hero_card_item1' => 'Виконання формальностей від імені клієнта',
        'hero_card_item2' => 'Подання та отримання документів',
        'hero_card_item3' => 'Взаємодія з державними та приватними організаціями',
        'hero_card_item4' => 'Координація процесів без особистої присутності клієнта Де б ви не знаходилися - достатньо оформити довіреність.',
        'hero_card_text' => 'Ми беремо на себе всі формальності і доводимо процес до результату.',
        'hero_card_btn' => 'Передати задачу',

        'about_title' => 'Про нас',
        'about_text' => 'Worldwide Holding - компанія, що спеціалізується на адміністративному
супроводі та виконанні формальних дій від імені клієнта в Польщі.
Ми працюємо за дорученням і беремо на себе вирішення адміністративних завдань,
взаємодію з установами та супровід процесів без необхідності
особистої присутності клієнта.
Де б ви не знаходилися, ми забезпечуємо виконання формальностей і контроль
процесу до завершення завдання.',
        'about_b1_title' => 'Виконання',
        'about_b1_text' => 'Ми не консультуємо і не даємо рекомендацій - ми виконуємо конкретні
адміністративні дії від імені клієнта.',
        'about_b2_title' => 'Доручення',
        'about_b2_text' => 'Працюємо на підставі довіреності. Клієнту не потрібна особиста присутність або
участь у процесі.',
        'about_b3_title' => 'Контроль процесу',
        'about_b3_text' => 'Відстежуємо терміни, статус і проходження формальностей до повного завершення
завдання.',

        'services_title' => 'Послуги',
        'srv1_title' => 'Адміністративний супровід',
        'srv1_text' => 'Виконання формальних дій від імені клієнта на підставі довіреності, без
необхідності особистої присутності.',
        'srv2_title' => 'Подача та отримання документів',
        'srv2_text' => 'Організація подання заяв, отримання довідок і документів, контроль статусу та
термінів виконання. Працюємо чітко за актуальними чек-листами.',
        'srv3_title' => 'Взаємодія з установами',
        'srv3_text' => 'Контакт з державними та приватними організаціями, супровід процесів і
вирішення формальних питань. Максимально економимо ваш час, просто
довіряйте.',
        'srv4_title' => 'Координація адміністративних процесів',
        'srv4_text' => 'Контроль етапів, термінів і завершення завдань з мінімальним залученням клієнта.
Робота з десятками справ одночасно без запізнень.',

        'why_title' => 'Чому Worldwide Holding',
        'why_1_title' => 'Професійний підхід',
        'why_1_text' => 'Ми щодня працюємо з адміністративними процесами та формальностями. Знаємо,
як вони влаштовані на практиці та як доводити завдання до результату.',
        'why_2_title' => 'Тисячі успішно закритих справ',
        'why_2_text' => 'За час роботи ми виконали велику кількість адміністративних завдань для
клієнтів з різних країн. Більшість звернень надходять за рекомендаціями.',
        'why_3_title' => 'Нам довіряють',
        'why_3_text' => 'Клієнти передають нам завдання за дорученням, тому що впевнені в надійності,
конфіденційності та відповідальності.',

		  'inst_title' => 'Установи та сервіси',
		'inst_text' => 'Ми взаємодіємо з державними та приватними організаціями в межах виконання адміністративних формальностей від імені клієнта. 
Це включає комунікацію з установами, подачу та отримання документів, а також супровід процесів на всіх етапах.
',
		'inst_col1_title' => 'Ужонди та реєстри',
		'inst_col2_title' => 'Органи та сервіси',

		'inst_gov' => 'GOV.PL (державний портал)',
		'inst_gov_sub' => 'Офіційні державні послуги',
		'inst_uw' => 'Urząd Wojewódzki (Mazowieckie)',
		'inst_uw_sub' => 'Воєводська адміністрація',
		'inst_tax' => 'Podatki (податки)',
		'inst_tax_sub' => 'Податкові сервіси',
		'inst_zus' => 'ZUS',
		'inst_zus_sub' => 'Соціальне страхування',
		'inst_ceidg' => 'CEIDG (реєстр бізнесу)',
		'inst_ceidg_sub' => 'Реєстрація/дані підприємців',
		'inst_gus' => 'GUS',
		'inst_gus_sub' => 'Статистика / дані',

		'inst_nfz' => 'NFZ',
		'inst_nfz_sub' => 'Медичне страхування',
		'inst_social' => 'Rodzina i polityka społeczna',
		'inst_social_sub' => 'Соціальні питання',
		'inst_court' => 'Sprawiedliwość',
		'inst_court_sub' => 'Правові сервіси',
		'inst_mswia' => 'MSWiA',
		'inst_mswia_sub' => 'Адміністрація / внутрішні справи',
		'inst_banks' => 'Banki (інфо)',
		'inst_banks_sub' => 'Банківська інформація/сервіси',
		'inst_edu' => 'Edukacja',
		'inst_edu_sub' => 'Освіта / установи',
		  
        'contact_title' => 'Контакти',
        'contact_lead' => 'Передайте завдання — ми зробимо все інше.',
        'contact_card_left' => 'Контактні дані',
        'contact_email_label' => 'E-mail',
        'contact_email' => 'sales@worldwideholding.pl',
        'contact_phone_label' => 'Телефон',
        'contact_phone' => '+48 787 787 535',
        'contact_phone_tel' => '+48787787535',
        'contact_location_label' => 'Локація',
        'contact_city' => 'Польща ',

        'contact_card_right' => 'Заявка',
        'contact_right_text' => 'Передайте завдання — ми зробимо все інше. Швидко звяжемося і підкажемо, що потрібно для старту.',
        'contact_btn' => 'Передати завдання!',

        'modal_title' => 'Контактна форма',
        'modal_sub' => 'Напишіть нам — відповімо якнайшвидше.',
        'footer_rights' => 'Усі права захищено.',
    ],
  ];
}

function wh_t($key) {
  $lang = wh_get_lang();
  $dict = wh_i18n_dict();

  if (isset($dict[$lang][$key])) return $dict[$lang][$key];
  if (isset($dict['ru'][$key])) return $dict['ru'][$key];

  return $key;
}