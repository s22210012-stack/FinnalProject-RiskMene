<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */


// ── AUTH ──
// Authentication
$routes->get('/', 'AuthController::index');
$routes->get('/login', 'AuthController::index');
$routes->post('/auth/login', 'AuthController::login');
$routes->get('/logout', 'AuthController::logout');
$routes->get('threats/delete/(:num)', 'ThreatController::delete/$1');
$routes->get('/matrix', 'MatrixController::index');


// Group dengan filter auth
$routes->group('', ['filter' => 'auth'], function ($routes) {
    // Dashboard
    $routes->get('/dashboard', 'DashboardController::index');

    $routes->get('/full-analysis', 'FullAnalysis::index');

    // Assets
    $routes->get('/assets', 'AssetController::index');
    $routes->get('/assets/create', 'AssetController::create');
    $routes->post('/assets/store', 'AssetController::store');
    $routes->get('/assets/edit/(:num)', 'AssetController::edit/$1');
    $routes->put('/assets/update/(:num)', 'AssetController::update/$1');
    $routes->delete('/assets/delete/(:num)', 'AssetController::delete/$1');
    $routes->get('/assets/get-data', 'AssetController::getData');

    // Vulnerabilities
    $routes->get('/vulnerabilities', 'VulnerabilityController::index');
    $routes->get('/vulnerabilities/create', 'VulnerabilityController::create');
    $routes->post('/vulnerabilities/store', 'VulnerabilityController::store');
    $routes->get('/vulnerabilities/edit/(:num)', 'VulnerabilityController::edit/$1');
    $routes->put('/vulnerabilities/update/(:num)', 'VulnerabilityController::update/$1');
    $routes->delete('/vulnerabilities/delete/(:num)', 'VulnerabilityController::delete/$1');
    $routes->get('/vulnerabilities/get-data', 'VulnerabilityController::getData');

    // Threats
    $routes->get('/threats', 'ThreatController::index');
    $routes->get('/threats/create', 'ThreatController::create');
    $routes->post('/threats/store', 'ThreatController::store');
    $routes->get('/threats/edit/(:num)', 'ThreatController::edit/$1');
    $routes->put('/threats/update/(:num)', 'ThreatController::update/$1');
    $routes->delete('/threats/delete/(:num)', 'ThreatController::delete/$1');
    $routes->get('/threats/get-data', 'ThreatController::getData');

    // Controls
    $routes->get('/controls', 'ControlController::index');
    $routes->get('/controls/create', 'ControlController::create');
    $routes->post('/controls/store', 'ControlController::store');
    $routes->get('/controls/edit/(:num)', 'ControlController::edit/$1');
    $routes->put('/controls/update/(:num)', 'ControlController::update/$1');
    $routes->delete('/controls/delete/(:num)', 'ControlController::delete/$1');
    $routes->get('/controls/get-data', 'ControlController::getData');

    // Matrix
    $routes->get('/matrix/asset-vulnerability', 'MatrixController::assetVulnerability');
    // $routes->post('/matrix/asset-vulnerability/save', 'MatrixController::assetVulnerability');
    $routes->post('/matrix/save-asset-vulnerability', 'MatrixController::saveAssetVulnerability');
    $routes->get('/matrix/vulnerability-threat', 'MatrixController::vulnerabilityThreat');
    $routes->post('/matrix/save-vulnerability-threat', 'MatrixController::saveVulnerabilityThreat');
    $routes->get('/matrix/threat-control', 'MatrixController::threatControl');
    $routes->post('/matrix/save-threat-control', 'MatrixController::saveThreatControl');

    // Analysis & Reports
    $routes->get('/report/calculate-impact', 'ReportController::calculateImpact');
    $routes->get('/report/calculate-threat-importance', 'ReportController::calculateThreatImportance');
    $routes->get('/report/calculate-control-value', 'ReportController::calculateControlValue');
    $routes->get('/report/full-analysis', 'ReportController::fullAnalysis');
    $routes->post('/report/save-analysis', 'ReportController::saveAnalysis');
    $routes->get('/report/history', 'ReportController::history');
    $routes->get('/report/view/(:num)', 'ReportController::view/$1');

    // Routes.php
    $routes->get('report/print/(:num)', 'ReportController::printReport/$1');


    // Export
    $routes->get('/export/pdf/(:num)', 'ExportController::pdf/$1');
    $routes->get('/export/excel/(:num)', 'ExportController::excel/$1');
});
