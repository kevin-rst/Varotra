<?php

function supportedLanguages(): array {
    return [
        'fr' => 'Français',
        'en' => 'English',
        'mg' => 'Malagasy',
    ];
}

function getUserLang(): string {
    init_session();

    if (!empty($_SESSION['user']['lang'])) {
        $lang = strtolower((string) $_SESSION['user']['lang']);
        if (array_key_exists($lang, supportedLanguages())) {
            return $lang;
        }
    }

    if (!empty($_SESSION['user']['id']) && class_exists('Flight')) {
        try {
            $db = \Flight::db();
            $prefModel = new \app\models\UserPreferenceModel($db);
            $lang = $prefModel->getLanguageByUserId((int) $_SESSION['user']['id']);
            $_SESSION['user']['lang'] = $lang;
            return $lang;
        } catch (\Throwable $e) {
            // Fallback to default language if DB is unavailable
        }
    }

    return 'fr';
}

function t(string $key, ?string $lang = null): string {
    static $translations = [
        'fr' => [
            'brand_sub_admin' => 'Administration',
            'brand_sub_gestionnaire' => 'Gestion commerciale',
            'brand_sub_utilisateur' => 'Espace vendeur',
            'nav_section_navigation' => 'Navigation',
            'nav_section_admin' => 'Administration',
            'nav_section_commerce' => 'Commerce',
            'nav_section_account' => 'Compte',
            'nav_home' => 'Accueil',
            'nav_dashboard' => 'Dashboard',
            'nav_users' => 'Utilisateurs',
            'nav_logs' => 'Logs',
            'nav_products' => 'Produits',
            'nav_clients' => 'Clients',
            'nav_commands' => 'Commandes',
            'nav_profile' => 'Profil',
            'nav_logout' => 'Déconnexion',
            'role_admin' => 'Administrateur',
            'role_gestionnaire' => 'Gestionnaire',
            'role_utilisateur' => 'Utilisateur',
            'topbar_admin' => 'Varotra — Administration',
            'topbar_gestionnaire' => 'Varotra — Gestionnaire',
            'topbar_utilisateur' => 'Varotra — Espace utilisateur',

            'title_admin_home' => 'Accueil administrateur',
            'title_admin_dashboard' => 'Dashboard administrateur',
            'title_admin_logs' => 'Logs applicatifs',
            'title_users_list' => 'Liste des utilisateurs',
            'title_users_add' => 'Ajouter un utilisateur',
            'title_users_edit' => 'Modifier un utilisateur',
            'title_users_detail' => 'Détail de l’utilisateur',
            'title_gestionnaire_home' => 'Accueil gestionnaire',
            'title_gestionnaire_dashboard' => 'Dashboard gestionnaire',
            'title_utilisateur_home' => 'Accueil utilisateur',
            'title_products_list' => 'Liste des produits',
            'title_products_add' => 'Ajouter un nouveau produit',
            'title_products_edit' => 'Modifier le produit',
            'title_products_detail' => 'Détails du produit',
            'title_clients_list' => 'Liste des clients',
            'title_clients_add' => 'Ajouter un client',
            'title_clients_edit' => 'Modifier le client',
            'title_clients_detail' => 'Détails du client',
            'title_commands_list' => 'Liste des commandes',
            'title_commands_add' => 'Ajouter une commande',
            'title_commands_edit' => 'Modifier la commande',
            'title_commands_detail' => 'Détails de la commande n°',
            'title_profile' => 'Mon profil',
            'title_profile_edit' => 'Modifier votre profil',
            'title_profile_password' => 'Modifier votre mot de passe',

            'pref_title' => 'Préférences',
            'pref_language_label' => 'Langue préférée',
            'pref_save' => 'Enregistrer la préférence',
            'pref_help' => "Seuls le menu latéral et les titres principaux s'affichent dans la langue choisie.",
        ],
        'en' => [
            'brand_sub_admin' => 'Administration',
            'brand_sub_gestionnaire' => 'Sales Management',
            'brand_sub_utilisateur' => 'Seller Space',
            'nav_section_navigation' => 'Navigation',
            'nav_section_admin' => 'Administration',
            'nav_section_commerce' => 'Commerce',
            'nav_section_account' => 'Account',
            'nav_home' => 'Home',
            'nav_dashboard' => 'Dashboard',
            'nav_users' => 'Users',
            'nav_logs' => 'Logs',
            'nav_products' => 'Products',
            'nav_clients' => 'Customers',
            'nav_commands' => 'Orders',
            'nav_profile' => 'Profile',
            'nav_logout' => 'Logout',
            'role_admin' => 'Administrator',
            'role_gestionnaire' => 'Manager',
            'role_utilisateur' => 'User',
            'topbar_admin' => 'Varotra — Administration',
            'topbar_gestionnaire' => 'Varotra — Manager',
            'topbar_utilisateur' => 'Varotra — User Space',

            'title_admin_home' => 'Administrator Home',
            'title_admin_dashboard' => 'Administrator Dashboard',
            'title_admin_logs' => 'Application Logs',
            'title_users_list' => 'User List',
            'title_users_add' => 'Add User',
            'title_users_edit' => 'Edit User',
            'title_users_detail' => 'User Details',
            'title_gestionnaire_home' => 'Manager Home',
            'title_gestionnaire_dashboard' => 'Manager Dashboard',
            'title_utilisateur_home' => 'User Home',
            'title_products_list' => 'Product List',
            'title_products_add' => 'Add New Product',
            'title_products_edit' => 'Edit Product',
            'title_products_detail' => 'Product Details',
            'title_clients_list' => 'Customer List',
            'title_clients_add' => 'Add Customer',
            'title_clients_edit' => 'Edit Customer',
            'title_clients_detail' => 'Customer Details',
            'title_commands_list' => 'Order List',
            'title_commands_add' => 'Add Order',
            'title_commands_edit' => 'Edit Order',
            'title_commands_detail' => 'Order Details #',
            'title_profile' => 'My Profile',
            'title_profile_edit' => 'Edit Your Profile',
            'title_profile_password' => 'Change Your Password',

            'pref_title' => 'Preferences',
            'pref_language_label' => 'Preferred language',
            'pref_save' => 'Save preference',
            'pref_help' => 'Only the sidebar and main titles are displayed in the selected language.',
        ],
        'mg' => [
            'brand_sub_admin' => 'Fitantanana',
            'brand_sub_gestionnaire' => 'Fitantanana varotra',
            'brand_sub_utilisateur' => 'Sehatra mpivarotra',
            'nav_section_navigation' => 'Fikarohana',
            'nav_section_admin' => 'Fitantanana',
            'nav_section_commerce' => 'Varotra',
            'nav_section_account' => 'Kaonty',
            'nav_home' => 'Fandraisana',
            'nav_dashboard' => 'Tabilao',
            'nav_users' => 'Mpampiasa',
            'nav_logs' => 'Tantaran’ny hetsika',
            'nav_products' => 'Vokatra',
            'nav_clients' => 'Mpanjifa',
            'nav_commands' => 'Kaomandy',
            'nav_profile' => 'Mombamomba',
            'nav_logout' => 'Hivoaka',
            'role_admin' => 'Mpandrindra',
            'role_gestionnaire' => 'Mpitantana',
            'role_utilisateur' => 'Mpampiasa',
            'topbar_admin' => 'Varotra — Fitantanana',
            'topbar_gestionnaire' => 'Varotra — Mpitantana',
            'topbar_utilisateur' => 'Varotra — Sehatra mpampiasa',

            'title_admin_home' => 'Fandraisana mpandrindra',
            'title_admin_dashboard' => 'Tabilao mpandrindra',
            'title_admin_logs' => 'Tantaran’ny rafitra',
            'title_users_list' => 'Lisitry ny mpampiasa',
            'title_users_add' => 'Hanampy mpampiasa',
            'title_users_edit' => 'Hanova mpampiasa',
            'title_users_detail' => 'Antsipirian’ny mpampiasa',
            'title_gestionnaire_home' => 'Fandraisana mpitantana',
            'title_gestionnaire_dashboard' => 'Tabilao mpitantana',
            'title_utilisateur_home' => 'Fandraisana mpampiasa',
            'title_products_list' => 'Lisitry ny vokatra',
            'title_products_add' => 'Hanampy vokatra vaovao',
            'title_products_edit' => 'Hanova vokatra',
            'title_products_detail' => 'Antsipirian’ny vokatra',
            'title_clients_list' => 'Lisitry ny mpanjifa',
            'title_clients_add' => 'Hanampy mpanjifa',
            'title_clients_edit' => 'Hanova mpanjifa',
            'title_clients_detail' => 'Antsipirian’ny mpanjifa',
            'title_commands_list' => 'Lisitry ny kaomandy',
            'title_commands_add' => 'Hanampy kaomandy',
            'title_commands_edit' => 'Hanova kaomandy',
            'title_commands_detail' => 'Antsipirian’ny kaomandy laharana faha-',
            'title_profile' => 'Ny mombamomba ahy',
            'title_profile_edit' => 'Hanova ny mombamomba anao',
            'title_profile_password' => 'Hanova ny tenimiafina',

            'pref_title' => 'Safidy manokana',
            'pref_language_label' => 'Fiteny tiana',
            'pref_save' => 'Tehirizo ny safidy',
            'pref_help' => 'Ny sakafo an-daniny sy ny lohateny lehibe ihany no hiseho amin’ny fiteny nofidina.',
        ],
    ];

    $activeLang = $lang ?? getUserLang();
    if (!isset($translations[$activeLang])) {
        $activeLang = 'fr';
    }

    return $translations[$activeLang][$key] ?? $translations['fr'][$key] ?? $key;
}
