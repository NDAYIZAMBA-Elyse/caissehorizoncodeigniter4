<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
// $routes->get('/', 'Home::index');
$routes->get('/', 'Login::index');
$routes->post('check_login', 'Login::check_login');
$routes->get('logout', 'Login::do_logout');
$routes->get('login/session_expired', 'Login::session_expired');

// $routes->group('dashboard', ['namespace' => 'App\Modules\dashboard\Controllers'], function ($routes) {
//     $routes->get('/', 'Dashboard::index');
//     $routes->post('filtrer', 'Dashboard::filtrerDashboard');
//     $routes->post('dessiner', 'Dashboard::dessinerGraphique');
//     $routes->get('statistiques', 'Dashboard::statistiques');
//     $routes->get('exporter_pdf/(:any)/(:any)', 'Dashboard::exporter_pdf/$1/$2');
//  });

$routes->group('dashboard', ['namespace' => 'App\Modules\dashboard\Controllers'], function ($routes) {
    $routes->get('/', 'Dashboard::index');
    
    // Routes pour les statistiques
    $routes->get('statistiques', 'Dashboard::statistiques');
    $routes->post('statistiques', 'Dashboard::statistiques');
    
    // Routes pour les filtres
    $routes->post('filtrer', 'Dashboard::filtrerDashboard');
    
    // Routes pour les graphiques
    $routes->post('dessiner', 'Dashboard::dessinerGraphique');
    $routes->get('graphiques', 'Dashboard::graphiques');
    
    // Routes pour l'export
    $routes->get('exporter_pdf/(:any)/(:any)', 'Dashboard::exporter_pdf/$1/$2');
    $routes->get('exporter', 'Dashboard::exporter');
    $routes->get('exporter_csv', 'Dashboard::exporter_csv');
    
    // Routes pour les pages dédiées
    $routes->get('dettes', 'Dashboard::dettes');
    $routes->get('credits', 'Dashboard::credits');
    
    // Routes pour les alertes
    $routes->get('alertes', 'Dashboard::alertes');
    
    // Route pour les données historiques
    $routes->get('historique/(:any)', 'Dashboard::historique/$1');
});

   $routes->group('membres', ['namespace' => 'App\Modules\administration\Controllers'], function ($routes) {
      $routes->get('/', 'Utilisateurs::index');
      $routes->post('liste', 'Utilisateurs::liste');
      $routes->post('add', 'Utilisateurs::add');
      $routes->get('getOne/(:num)', 'Utilisateurs::getOne/$1');
      $routes->post('update', 'Utilisateurs::update');
      $routes->post('changerStatut', 'Utilisateurs::changerStatut');

      $routes->get('exporter_pdf/(:any)/(:any)', 'Utilisateurs::exporter_pdf/$1/$2');
   });

   $routes->group('epargne', ['namespace' => 'App\Modules\transactions\Controllers'], function ($routes) {
      // gerer les cotisation
      $routes->get('/', 'Cotisation::index');
      $routes->post('add', 'Cotisation::add');
      $routes->post('getDataMembre', 'Cotisation::getDataMembre');
      $routes->get('getOne/(:num)', 'Cotisation::getOne/$1');

   });

   $routes->group('cotisationListe', ['namespace' => 'App\Modules\transactions\Controllers'], function ($routes) {
      // gerer les liste de cotisation
      $routes->get('/', 'ListeCotisation::index');
      $routes->post('liste', 'ListeCotisation::liste');
      $routes->post('getDataCards', 'ListeCotisation::getCountDataCards');
      $routes->get('gener-amend/cotisatio', 'ListeCotisation::genererAmendesCotisations');

   });

   $routes->group('credit', ['namespace' => 'App\Modules\transactions\Controllers'], function ($routes) {
      // gerer les liste de cotisation
      $routes->get('/', 'Credit::index');
      $routes->post('add', 'Credit::add');

   });

   $routes->group('creditListe', ['namespace' => 'App\Modules\transactions\Controllers'], function ($routes) {
      // gerer les liste de cotisation
      $routes->get('/', 'ListeCredit::index');
      $routes->post('add', 'ListeCredit::add');
      $routes->post('liste', 'ListeCredit::liste');
      $routes->post('getDataCards', 'ListeCredit::getCountDataCards');

   });

   $routes->group('remboursse', ['namespace' => 'App\Modules\transactions\Controllers'], function ($routes) {
      // gerer les liste de rembourssement
      $routes->get('/', 'Credit_remboursse::index');
      $routes->post('add', 'Credit_remboursse::add');
      $routes->post('liste', 'Credit_remboursse::liste');
      $routes->post('getDataCards', 'Credit_remboursse::getCountDataCards');
      $routes->get('getDetailRemboursse/(:num)', 'Credit_remboursse::getDetailRemboursse/$1');

   });

   $routes->group('remboursseCrdit', ['namespace' => 'App\Modules\transactions\Controllers'], function ($routes) {
      // gestion de rembourssement
      $routes->get('(:num)', 'Remboursse::index/$1');
      $routes->post('confirmRemboursse/(:num)', 'Remboursse::confirmRemboursse/$1');
   });

   $routes->group('interets', ['namespace' => 'App\Modules\transactions\Controllers'], function ($routes) {
      // gestion de Interets
      $routes->get('/', 'Interets::index');
      $routes->post('liste', 'Interets::liste');
      $routes->get('paieInteretsDetails/(:num)', 'Interets::detailInterets/$1');
      $routes->get('cron/generer-amendes', 'Interets::genererAmendesAutomatiques');
      $routes->post('payerInteret/(:num)', 'Interets::payerInteret/$1');

   });

   $routes->group('amandes', ['namespace' => 'App\Modules\transactions\Controllers'], function ($routes) {
      // gerer les liste de cotisation
      $routes->get('/', 'Amandes::index');
      $routes->post('liste', 'Amandes::liste');
      $routes->get('detailAmandes/(:num)', 'Amandes::detailAmandes/$1');
      $routes->post('payerAmandes/(:num)', 'Amandes::payerAmandes/$1');

   });
  
   $routes->group('presences', ['namespace' => 'App\Modules\administration\Controllers'], function ($routes) {
      // gerer les liste de cotisation
      $routes->get('/', 'Presence::index');
      $routes->post('enreistrePresences', 'Presence::enreistrePresences');
      $routes->get('genererAmandes', 'Presence::genererAmandes');

   });

   $routes->group('presencesListe', ['namespace' => 'App\Modules\administration\Controllers'], function ($routes) {
      // gerer les liste de cotisation
      $routes->get('/', 'ListePresence::index');
      $routes->post('liste', 'ListePresence::liste');
      $routes->get('exportPresence', 'ListePresence::exportPresence');

   });

   $routes->group('cooperative', ['namespace' => 'App\Modules\administration\Controllers'], function ($routes) {
      // gerer les liste de cotisation
      $routes->get('/', 'Cooperative::index');
      $routes->post('sendCooperat', 'Cooperative::sendCooperat');

   });

   $routes->group('ListeCooperative/', ['namespace' => 'App\Modules\administration\Controllers'], function ($routes) {
      // gerer les liste de cotisation
      $routes->get('/', 'ListeCooperative::index');
      $routes->post('liste', 'ListeCooperative::liste');
      $routes->get('Detail_cooperative/(:num)', 'ListeCooperative::detailCooperative/$1');

   });

   $routes->group('depenses', ['namespace' => 'App\Modules\transactions\Controllers'], function($routes) {
    $routes->get('/', 'Depenses::index');
    $routes->post('liste', 'Depenses::liste');
    $routes->post('add', 'Depenses::add');
    $routes->get('getOne/(:num)', 'Depenses::getOne/$1');
    $routes->post('update', 'Depenses::update');
    $routes->post('changerStatut', 'Depenses::changerStatut');
    $routes->get('exportPDF', 'Depenses::exportPDF');
    $routes->get('statistiques', 'Depenses::statistiques');
});