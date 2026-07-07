<?php
// Sacraments Configuration
// This will later be replaced with database queries

// Dummy data for sacraments
$sacraments = [
    [
        'id' => 1,
        'name' => 'Baptism',
        'slug' => 'baptism',
        'icon' => 'ti-droplet',
        'url' => 'baptism.php',
        'active' => true,
        'order' => 1
    ],
    [
        'id' => 2,
        'name' => 'First Communion',
        'slug' => 'first-communion',
        'icon' => 'ti-glass',
        'url' => 'first-communion.php',
        'active' => true,
        'order' => 2
    ],
    [
        'id' => 3,
        'name' => 'Confirmation',
        'slug' => 'confirmation',
        'icon' => 'ti-hand-finger',
        'url' => 'confirmation.php',
        'active' => true,
        'order' => 3
    ],
    [
        'id' => 4,
        'name' => 'Marriage',
        'slug' => 'marriage',
        'icon' => 'ti-heart',
        'url' => 'marriage.php',
        'active' => true,
        'order' => 4
    ],
    [
        'id' => 5,
        'name' => 'Funeral',
        'slug' => 'funeral',
        'icon' => 'ti-peace',
        'url' => 'funeral.php',
        'active' => true,
        'order' => 5
    ],
    [
        'id' => 6,
        'name' => 'Anointing/Blessings',
        'slug' => 'anointing',
        'icon' => 'ti-medical-cross',
        'url' => 'blessings.php',
        'active' => true,
        'order' => 6
    ]
];

// Function to get active sacraments sorted by order
function getActiveSacraments() {
    global $sacraments;
    $active = array_filter($sacraments, function($sacrament) {
        return $sacrament['active'] === true;
    });
    
    // Sort by order
    usort($active, function($a, $b) {
        return $a['order'] <=> $b['order'];
    });
    
    return $active;
}

// Function to get sacrament by slug
function getSacramentBySlug($slug) {
    global $sacraments;
    foreach ($sacraments as $sacrament) {
        if ($sacrament['slug'] === $slug) {
            return $sacrament;
        }
    }
    return null;
}

