<?php

/*-------------------------------------------------------------------
|
|  _____ _            _
| |  __ (_)          | |
| | |__) | _ __ _   _| |_   _  __ _
| |  ___/ | '__| | | | | | | |/ _` |
| | |   | | |  | |_| | | |_| | (_| |
| |_|   |_|_|   \__,_|_|\__,_|\__, |
|                              __/ |
|                             |___/
|
| Author        : Pirulug
| Author URI    : https://github.com/pirulug
| Project       : short-link
| Version       : 1.0.0
| License       : MIT
---------------------------------------------------------------------*/

// Configuración de la base de datos
const DB_HOST = "HOST_DB";
const DB_NAME = "NAME_DB";
const DB_USER = "USER_DB";
const DB_PASS = "PASS_DB";

// Configuración de la aplicación
const SITE_NAME = "short-link";
const SITE_URL = "http://localhost/short-link"; // Sin "/" al final de la url
const SITE_URL_ADMIN = SITE_URL . "/admin";

// Longitud inicial del hash corto
const LENGTH_HASH = 6;

// Directorio Base
const BASE_DIR = __DIR__;
const BASE_DIR_ADMIN = __DIR__ . "/admin";

// Claves de cifrado (cambiar en producción)
const ENCRYPT_METHOD = "AES-256-CBC";
const SECRET_KEY = 'CHANGE_ME_SECRET_KEY';
const SECRET_IV = 'CHANGE_ME_SECRET_IV';

// Configuración de la zona horaria
date_default_timezone_set("America/Lima");
