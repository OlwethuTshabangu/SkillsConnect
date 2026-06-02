<?php
// =============================================
// LANGUAGE SYSTEM
// Supports: English, Zulu, Afrikaans, Sesotho
// =============================================

// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Set default language to English
if (!isset($_SESSION['lang'])) {
    $_SESSION['lang'] = 'en';
}

// Change language if requested
if (isset($_GET['lang'])) {
    $allowed_langs = ['en', 'zu', 'af', 'st'];
    if (in_array($_GET['lang'], $allowed_langs)) {
        $_SESSION['lang'] = $_GET['lang'];
    }
    // Redirect back to same page without lang in URL
    $redirect = strtok($_SERVER['REQUEST_URI'], '?');
    header("Location: " . $redirect);
    exit();
}

// =============================================
// ALL TRANSLATIONS
// =============================================
$translations = [

    // ENGLISH
    'en' => [
        // Navbar
        'home'          => 'Home',
        'services'      => 'Services',
        'login'         => 'Login',
        'register'      => 'Register',
        'dashboard'     => 'Dashboard',
        'profile'       => 'Profile',
        'logout'        => 'Logout',
        'start_selling' => 'Start Selling',

        // Hero
        'hero_title'    => 'Exchange',
        'hero_strong'   => 'Skills Easily',
        'hero_sub'      => 'Find, book, and offer services within your community.',
        'find_talent'   => 'Find Talent',
        'search_placeholder' => 'What are you looking for?',

        // Categories
        'explore_categories' => 'Explore Categories',
        'browse_categories'  => 'Browse services by categories',
        'view_all'           => 'View All Categories',
        'tutoring'           => 'Tutoring',
        'cleaning'           => 'Cleaning',
        'gardening'          => 'Gardening',
        'sewing'             => 'Sewing',
        'coding'             => 'Coding',

        // Featured Services
        'featured_services'  => 'Featured Services',
        'featured_sub'       => 'Explore some of the most popular services on the platform',
        'book_now'           => 'Book Now',
        'starting_at'        => 'STARTING AT',

        // CTA
        'cta_title'     => 'Ready to start Exchanging skills?',
        'cta_sub'       => 'Join the platform to offer your services or find trusted providers in your community.',
        'get_started'   => 'Get Started',
        'browse_services' => 'Browse Services',

        // Services page
        'services_title' => 'Services',
        'services_sub'   => 'Provides reliable and affordable services within the local community.',
        'sort_by'        => 'SORT BY',
        'most_popular'   => 'Most Popular',
        'price_low'      => 'Price: Low to High',
        'price_high'     => 'Price: High to Low',
        'view_details'   => 'View Details',
        'categories'     => 'Categories',
        'price_range'    => 'Price Range',
        'experience'     => 'Experience Level',
        'beginner'       => 'Beginner',
        'intermediate'   => 'Intermediate',
        'expert'         => 'Expert',

        // Booking
        'book_service'   => 'Book a Service',
        'select_date'    => 'Select Date & Time',
        'project_details'=> 'Project Details',
        'confirm'        => 'Confirm',
        'cancel'         => 'Cancel',
        'booking_summary'=> 'Booking Summary',
        'total'          => 'Total',
        'single_session' => 'Single Session',
        'protection'     => 'Purchase Protection: 100% Refund if the service is not delivered as described.',

        // Login
        'welcome_back'   => 'Welcome Back',
        'enter_creds'    => 'Enter your credentials.',
        'email'          => 'Email Address',
        'password'       => 'Password',
        'forgot_password'=> 'Forgot Password?',
        'keep_signed'    => 'Keep me signed in',
        'sign_in'        => 'Sign In to SkillsConnect',
        'or_continue'    => 'OR CONTINUE WITH',
        'new_here'       => 'New here?',

        // Register
        'create_account' => 'Create Account',
        'full_name'      => 'Full Name',
        'confirm_password' => 'Confirm Password',
        'agree_terms'    => 'I agree to the Terms of Service and Community Guidelines.',
        'create_btn'     => 'Create My Account',
        'begin_journey'  => 'Begin your',
        'creative'       => 'creative',
        'journey'        => 'journey.',

        // Dashboard
        'good_morning'   => 'Good morning',
        'good_afternoon' => 'Good afternoon',
        'good_evening'   => 'Good evening',
        'good_night'     => 'Good night',
        'bookings_today' => 'booking(s) on this account.',
        'view_analytics' => 'View Analytics',
        'overview'       => 'Overview',
        'my_bookings'    => 'My Bookings',
        'my_services'    => 'My Services',
        'add_service'    => 'Add Service',
        'settings'       => 'Settings',
        'sign_out'       => 'Sign Out',
        'upcoming_bookings' => 'Upcoming Bookings',
        'recent_messages'   => 'Recent Messages',
        'see_all'           => 'See all',
        'monthly_earnings'  => 'Monthly Earnings (This Month)',
        'total_bookings'    => 'Total Bookings',
        'avg_rating'        => 'Avg. Rating',
        'no_bookings'       => 'No bookings yet.',
        'browse_services_link' => 'Browse services',

        // Footer
        'footer_text'    => 'SkillsConnect All Rights Reserved',

        // Language selector
        'language'       => 'Language',
    ],

    // ZULU
    'zu' => [
        // Navbar
        'home'          => 'Ikhaya',
        'services'      => 'Izinsizakalo',
        'login'         => 'Ngena',
        'register'      => 'Bhalisa',
        'dashboard'     => 'Ideshibhodi',
        'profile'       => 'Iphrofayili',
        'logout'        => 'Phuma',
        'start_selling' => 'Qala Ukuthengisa',

        // Hero
        'hero_title'    => 'Shintshana',
        'hero_strong'   => 'Izakhono Kalula',
        'hero_sub'      => 'Thola, ubhuke, futhi unikezele izinsizakalo emphakathini wakho.',
        'find_talent'   => 'Thola Ikhono',
        'search_placeholder' => 'Ofuna ini?',

        // Categories
        'explore_categories' => 'Hlola Izigaba',
        'browse_categories'  => 'Phequlula izinsizakalo ngezigaba',
        'view_all'           => 'Bona Zonke Izigaba',
        'tutoring'           => 'Ukufundisa',
        'cleaning'           => 'Ukuhlanza',
        'gardening'          => 'Ukulima',
        'sewing'             => 'Ukuthunga',
        'coding'             => 'Ukuphrogrema',

        // Featured Services
        'featured_services'  => 'Izinsizakalo Ezivelele',
        'featured_sub'       => 'Hlola ezinye izinsizakalo ezidumile kulenkundla',
        'book_now'           => 'Bhuka Manje',
        'starting_at'        => 'IQALA NGE',

        // CTA
        'cta_title'     => 'Ulungele ukuqala ukushintshana ngezakhono?',
        'cta_sub'       => 'Joyina inkundla ukuze unikezele izinsizakalo zakho noma uthole abanikezeli abathembekile emphakathini wakho.',
        'get_started'   => 'Qala',
        'browse_services' => 'Phequlula Izinsizakalo',

        // Services page
        'services_title' => 'Izinsizakalo',
        'services_sub'   => 'Inikeza izinsizakalo ezithembakele futhi ezikhethekile emphakathini wendawo.',
        'sort_by'        => 'HLUNGA NGE',
        'most_popular'   => 'Ezidumile Kakhulu',
        'price_low'      => 'Intengo: Phansi Kuye Phezulu',
        'price_high'     => 'Intengo: Phezulu Kuye Phansi',
        'view_details'   => 'Bona Imininingwane',
        'categories'     => 'Izigaba',
        'price_range'    => 'Ibanga Lentengo',
        'experience'     => 'Izinga Lolwazi',
        'beginner'       => 'Isiqali',
        'intermediate'   => 'Phakathi',
        'expert'         => 'Ungoti',

        // Booking
        'book_service'   => 'Bhuka Insizakalo',
        'select_date'    => 'Khetha Usuku Nesikhathi',
        'project_details'=> 'Imininingwane Yephrojekthi',
        'confirm'        => 'Qinisekisa',
        'cancel'         => 'Khansela',
        'booking_summary'=> 'Isifinyezo Sokubhuka',
        'total'          => 'Isamba',
        'single_session' => 'Iseshini Eyodwa',
        'protection'     => 'Ukuvikelwa Kokuthenga: Ibuyiselwe 100% uma insizakalo inganikezelwanga.',

        // Login
        'welcome_back'   => 'Wamukelekile Futhi',
        'enter_creds'    => 'Faka imininingwane yakho.',
        'email'          => 'Ikheli le-imeyili',
        'password'       => 'Iphasiwedi',
        'forgot_password'=> 'Ukhohlwe Iphasiwedi?',
        'keep_signed'    => 'Ngiggcine ngingene',
        'sign_in'        => 'Ngena ku-SkillsConnect',
        'or_continue'    => 'NOMA QHUBEKA NGE',
        'new_here'       => 'Musha lapha?',

        // Register
        'create_account' => 'Dala I-akhawunti',
        'full_name'      => 'Igama Eligcwele',
        'confirm_password' => 'Qinisekisa Iphasiwedi',
        'agree_terms'    => 'Ngiyavuma ngemigomo yensizakalo neziqondiso zomphakathi.',
        'create_btn'     => 'Dala I-akhawunti Yami',
        'begin_journey'  => 'Qala',
        'creative'       => 'uhambo',
        'journey'        => 'lwakho olwakhayo.',

        // Dashboard
        'good_morning'   => 'Sawubona',
        'good_afternoon' => 'Sawubona Ntambama',
        'good_evening'   => 'Sawubona Kusihlwa',
        'good_night'     => 'Lala Kahle',
        'bookings_today' => 'ukubhuka/s kule-akhawunti.',
        'view_analytics' => 'Bona Ukuhlaziywa',
        'overview'       => 'Ukubuka Konke',
        'my_bookings'    => 'Ukubhuka Kwami',
        'my_services'    => 'Izinsizakalo Zami',
        'add_service'    => 'Engeza Insizakalo',
        'settings'       => 'Izilungiselelo',
        'sign_out'       => 'Phuma',
        'upcoming_bookings' => 'Ukubhuka Okuzayo',
        'recent_messages'   => 'Imilayezo Yamuva',
        'see_all'           => 'Bona Konke',
        'monthly_earnings'  => 'Inzuzo Yenyanga (Le Nyanga)',
        'total_bookings'    => 'Ukubhuka Kokuphelele',
        'avg_rating'        => 'Isilinganiso Sokulinganisa',
        'no_bookings'       => 'Akukho ukubhuka okwenziwe.',
        'browse_services_link' => 'Phequlula izinsizakalo',

        // Footer
        'footer_text'    => 'SkillsConnect Amalungelo Onke Agodliwe',

        // Language selector
        'language'       => 'Ulimi',
    ],

    // AFRIKAANS
    'af' => [
        // Navbar
        'home'          => 'Tuis',
        'services'      => 'Dienste',
        'login'         => 'Teken In',
        'register'      => 'Registreer',
        'dashboard'     => 'Dashboard',
        'profile'       => 'Profiel',
        'logout'        => 'Teken Uit',
        'start_selling' => 'Begin Verkoop',

        // Hero
        'hero_title'    => 'Ruil',
        'hero_strong'   => 'Vaardighede Maklik',
        'hero_sub'      => 'Vind, bespreek en bied dienste aan in jou gemeenskap.',
        'find_talent'   => 'Vind Talent',
        'search_placeholder' => 'Waarna soek jy?',

        // Categories
        'explore_categories' => 'Verken Kategoriee',
        'browse_categories'  => 'Blaai deur dienste per kategorie',
        'view_all'           => 'Sien Alle Kategoriee',
        'tutoring'           => 'Tutorskap',
        'cleaning'           => 'Skoonmaak',
        'gardening'          => 'Tuinmaak',
        'sewing'             => 'Naaldwerk',
        'coding'             => 'Kodering',

        // Featured Services
        'featured_services'  => 'Uitgesoekte Dienste',
        'featured_sub'       => 'Verken sommige van die gewildste dienste op die platform',
        'book_now'           => 'Bespreek Nou',
        'starting_at'        => 'BEGIN BY',

        // CTA
        'cta_title'     => 'Gereed om vaardighede te ruil?',
        'cta_sub'       => 'Sluit aan by die platform om jou dienste aan te bied of vertroude verskaffers in jou gemeenskap te vind.',
        'get_started'   => 'Begin',
        'browse_services' => 'Blaai Dienste',

        // Services page
        'services_title' => 'Dienste',
        'services_sub'   => 'Bied betroubare en bekostigbare dienste binne die plaaslike gemeenskap.',
        'sort_by'        => 'SORTEER OP',
        'most_popular'   => 'Gewildste',
        'price_low'      => 'Prys: Laag na Hoog',
        'price_high'     => 'Prys: Hoog na Laag',
        'view_details'   => 'Sien Besonderhede',
        'categories'     => 'Kategoriee',
        'price_range'    => 'Prysbestek',
        'experience'     => 'Ervaringsvlak',
        'beginner'       => 'Beginner',
        'intermediate'   => 'Intermedier',
        'expert'         => 'Deskundige',

        // Booking
        'book_service'   => 'Bespreek n Diens',
        'select_date'    => 'Kies Datum en Tyd',
        'project_details'=> 'Projekbesonderhede',
        'confirm'        => 'Bevestig',
        'cancel'         => 'Kanselleer',
        'booking_summary'=> 'Besprekingsopsomming',
        'total'          => 'Totaal',
        'single_session' => 'Enkele Sessie',
        'protection'     => 'Aankoopbeskerming: 100% Terugbetaling as die diens nie gelewer word nie.',

        // Login
        'welcome_back'   => 'Welkom Terug',
        'enter_creds'    => 'Voer jou geloofsbriewe in.',
        'email'          => 'E-posadres',
        'password'       => 'Wagwoord',
        'forgot_password'=> 'Wagwoord Vergeet?',
        'keep_signed'    => 'Hou my aangeteken',
        'sign_in'        => 'Teken In by SkillsConnect',
        'or_continue'    => 'OF GAAN VOORT MET',
        'new_here'       => 'Nuut hier?',

        // Register
        'create_account' => 'Skep Rekening',
        'full_name'      => 'Volle Naam',
        'confirm_password' => 'Bevestig Wagwoord',
        'agree_terms'    => 'Ek stem saam met die Diensvoorwaardes en Gemeenskapsriglyne.',
        'create_btn'     => 'Skep My Rekening',
        'begin_journey'  => 'Begin jou',
        'creative'       => 'kreatiewe',
        'journey'        => 'reis.',

        // Dashboard
        'good_morning'   => 'Goeie more',
        'good_afternoon' => 'Goeie middag',
        'good_evening'   => 'Goeie naand',
        'good_night'     => 'Goeie nag',
        'bookings_today' => 'bespreking(s) op hierdie rekening.',
        'view_analytics' => 'Sien Analise',
        'overview'       => 'Oorsig',
        'my_bookings'    => 'My Besprekings',
        'my_services'    => 'My Dienste',
        'add_service'    => 'Voeg Diens By',
        'settings'       => 'Instellings',
        'sign_out'       => 'Teken Uit',
        'upcoming_bookings' => 'Komende Besprekings',
        'recent_messages'   => 'Onlangse Boodskappe',
        'see_all'           => 'Sien Alles',
        'monthly_earnings'  => 'Maandelikse Verdienste (Hierdie Maand)',
        'total_bookings'    => 'Totale Besprekings',
        'avg_rating'        => 'Gemiddelde Gradering',
        'no_bookings'       => 'Nog geen besprekings nie.',
        'browse_services_link' => 'Blaai dienste',

        // Footer
        'footer_text'    => 'SkillsConnect Alle Regte Voorbehou',

        // Language selector
        'language'       => 'Taal',
    ],

    // SESOTHO
    'st' => [
        // Navbar
        'home'          => 'Lapeng',
        'services'      => 'Ditshebeletso',
        'login'         => 'Kena',
        'register'      => 'Ngodisa',
        'dashboard'     => 'Dashibodi',
        'profile'       => 'Profaele',
        'logout'        => 'Tswa',
        'start_selling' => 'Qala Ho Rekisa',

        // Hero
        'hero_title'    => 'Fetolana',
        'hero_strong'   => 'Dikatleho Habonolo',
        'hero_sub'      => 'Fumana, bukelela, le fana ka ditshebeletso setjhabeng sa hao.',
        'find_talent'   => 'Fumana Talente',
        'search_placeholder' => 'O batang?',

        // Categories
        'explore_categories' => 'Hlahloba Mefuta',
        'browse_categories'  => 'Sheba ditshebeletso ka mefuta',
        'view_all'           => 'Bona Mefuta Yohle',
        'tutoring'           => 'Thuto',
        'cleaning'           => 'Hlwekisa',
        'gardening'          => 'Temo',
        'sewing'             => 'Soka',
        'coding'             => 'Khouding',

        // Featured Services
        'featured_services'  => 'Ditshebeletso tse Hlwahlwang',
        'featured_sub'       => 'Hlahloba ditshebeletso tse tumileng ho ena sethala',
        'book_now'           => 'Bukelela Joale',
        'starting_at'        => 'E QALA KA',

        // CTA
        'cta_title'     => 'O Itokiselitse Ho Qala Ho Fetolana ka Dikatleho?',
        'cta_sub'       => 'Kena sethaleng ho fana ka ditshebeletso tsa hao kapa ho fumana bafani ba tshepahala setjhabeng sa hao.',
        'get_started'   => 'Qala',
        'browse_services' => 'Sheba Ditshebeletso',

        // Services page
        'services_title' => 'Ditshebeletso',
        'services_sub'   => 'E fana ka ditshebeletso tse tshepahileng le tse tloaelehileng setjhabeng sa lehae.',
        'sort_by'        => 'HLOPHISA KA',
        'most_popular'   => 'Tse Tumileng Haholo',
        'price_low'      => 'Theko: E Tlase Ho Ya Hodimo',
        'price_high'     => 'Theko: E Hodimo Ho Ya Tlase',
        'view_details'   => 'Bona Dintlha',
        'categories'     => 'Mefuta',
        'price_range'    => 'Tekanyetso ya Theko',
        'experience'     => 'Boemo ba Boiphihlelo',
        'beginner'       => 'Moqali',
        'intermediate'   => 'Bohareng',
        'expert'         => 'Setsebi',

        // Booking
        'book_service'   => 'Bukelela Tshebeletso',
        'select_date'    => 'Khetha Letsatsi le Nako',
        'project_details'=> 'Dintlha tsa Morero',
        'confirm'        => 'Netefatsa',
        'cancel'         => 'Khansela',
        'booking_summary'=> 'Kakaretso ya Pukelelo',
        'total'          => 'Kakaretso',
        'single_session' => 'Sehlopheng se le Seng',
        'protection'     => 'Tshireletso ya Theko: Hoela 100% ha tshebeletso e sa fanwa.',

        // Login
        'welcome_back'   => 'Amohelsehile Hape',
        'enter_creds'    => 'Kenya mantswe a hao a siri.',
        'email'          => 'Aterese ya Imeile',
        'password'       => 'Lentswe la Sephiri',
        'forgot_password'=> 'O Lebetse Lentswe la Sephiri?',
        'keep_signed'    => 'Ntshware ke kentswe',
        'sign_in'        => 'Kena ho SkillsConnect',
        'or_continue'    => 'KAPA TSWELA PELE KA',
        'new_here'       => 'O mosha mona?',

        // Register
        'create_account' => 'Theha Akhaonto',
        'full_name'      => 'Lebitso le Feletseng',
        'confirm_password' => 'Netefatsa Lentswe la Sephiri',
        'agree_terms'    => 'Ke dumela le Melawana ya Tshebeletso le Ditaelo tsa Setjhaba.',
        'create_btn'     => 'Theha Akhaonto ya Ka',
        'begin_journey'  => 'Qala',
        'creative'       => 'leeto',
        'journey'        => 'la hao la boqapi.',

        // Dashboard
        'good_morning'   => 'Dumela',
        'good_afternoon' => 'Dumela motsheare',
        'good_evening'   => 'Dumela mantsboya',
        'good_night'     => 'Robala hantle',
        'bookings_today' => 'pukelelo/s ho ena akhaonto.',
        'view_analytics' => 'Bona Tlhahlobo',
        'overview'       => 'Kakaretso',
        'my_bookings'    => 'Dipukelelo tsa Ka',
        'my_services'     => 'Tshebeletso ya Ka',
        'add_service'    => 'Eketsa Tshebeletso',
        'settings'       => 'Dipeakanyo',
        'sign_out'       => 'Tswa',
        'upcoming_bookings' => 'Dipukelelo tse tlang',
        'recent_messages'   => 'Melaetsa ya Morao Tjena',
        'see_all'           => 'Bona Tsohle',
        'monthly_earnings'  => 'Limpho tsa Kgwedi (Kgwedi ena)',
        'total_bookings'    => 'Dipukelelo Tsohle',
        'avg_rating'        => 'Tekanyetso ya Boemo',
        'no_bookings'       => 'Ha ho dipukelelo ho fihlela joale.',
        'browse_services_link' => 'Sheba ditshebeletso',

        // Footer
        'footer_text'    => 'SkillsConnect Ditokelo Tsohle di Bolokehile',

        // Language selector
        'language'       => 'Puo',
    ],
];

// Get current language translations
$lang = $translations[$_SESSION['lang']];
?>