<?php

$role = auth_user()['role'];

$links = $role === 'employee'
    ? [
        'dashboard'    => 'Tableau de bord',
        'offers'       => 'Découvrir les offres',
        'applications' => 'Mes demandes',
        'favorites'    => 'Mes favoris',
        'profile'      => 'Mon profil'
    ]
    : (
        $role === 'partner'
            ? [
                'dashboard'    => 'Tableau de bord',
                'offers'       => 'Mes offres',
                'applications' => 'Demandes reçues',
                'profile'      => 'Mon profil'
            ]
            : [
                'dashboard'    => 'Vue d’ensemble',
                'employees'    => 'Employés',
                'partners'     => 'Partenaires',
                'offers'       => 'Validation des offres',
                'applications' => 'Demandes',
                'categories'   => 'Catégories'
            ]
    );

$currentPath = trim(
    parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '',
    '/'
);

$isTicketsSection = preg_match(
    '#(?:^|/)tickets(?:/|$)#',
    $currentPath
) === 1;
?>

<aside class="sidebar">
    <a
        class="brand"
        href="<?= e(url($role . '/dashboard')) ?>"
    >
        <span class="logo">tt</span>

        <span>
            Tunisie Telecom

            <small>Avantages & partenaires</small>
        </span>
    </a>

    <span class="caption">MON ESPACE</span>

    <nav>
        <?php foreach ($links as $path => $label): ?>
            <?php
            $isActive = preg_match(
                '#(?:^|/)'
                . preg_quote($role, '#')
                . '/'
                . preg_quote($path, '#')
                . '(?:/|$)#',
                $currentPath
            ) === 1;
            ?>

            <a
                href="<?= e(url($role . '/' . $path)) ?>"
                class="<?= $isActive ? 'active' : '' ?>"
            >
                <?= e($label) ?>
            </a>
        <?php endforeach; ?>

        <a
            href="<?= e(url('tickets')) ?>"
            class="<?= $isTicketsSection ? 'active' : '' ?>"
        >
            Assistance
        </a>
    </nav>
</aside>