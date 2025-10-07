<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

// 🔹 Uutiset (News)
$routes->get('news', 'News::index');

// 🔹 Luo uutinen (lomakkeen näyttö ja käsittely)
$routes->match(['get', 'post'], 'news/create', 'News::create');

// 🔹 Tämä tarvitaan, jotta lomake voi lähettää POST-pyynnön osoitteeseen /news
$routes->post('news', 'News::create');

// 🔹 Näytä yksittäinen uutinen
$routes->get('news/(:segment)', 'News::show/$1');



