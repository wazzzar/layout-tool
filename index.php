<?php
require_once "vendor/autoload.php";
define("ROOT", dirname(__FILE__));

use App\Builder;
use App\Scanner;
use App\Renderer;

$lang = $_GET['lang'] ?? 'ru';
$Lang = require_once (ROOT ."/app/lang/$lang.php");

if (isset($_GET["build"])) {
    $files = Scanner::scanDir("$_GET[build]/components");
    die(Builder::build($files, "/$_GET[build]/components"));
}

if (!empty($_POST["dir_name"])) {
    mkdir(ROOT ."html/$_POST[dir_name]", 0777, true);
}

if (!empty($_POST["file_name"])) {
    touch(ROOT ."html/$_POST[file_name]");
}

?><!doctype html>
<html lang="<?= $lang ?>" class="h-100">
    <head>
        <title><?= $Lang['title'] ?></title>
        <link rel="icon" href="/app/icons/favicon.ico">
        <link rel="stylesheet" href="/app/app.css">
        <script src="/app/app.js" defer></script>
    </head>
    <body class="h-100">
        <div id="components" class="panel abs-top abs-right h-95" data-state="open" data-id="<?= sha1("components") ?>">
            <h4><?= $Lang['components'] ?></h4>
            <?= Renderer::componentsList(Scanner::scanDir('html'), '/html') ?>
            <h4><?= $Lang['build_for'] ?></h4>
            <ul>
                <li class="build">
                    <a href="/?build=css&system=opencart"><?= $Lang['build_css_oc'] ?></a>
                </li>
                <li class="build">
                    <a href="/?build=js&system=opencart"><?= $Lang['build_js_oc'] ?></a>
                </li>
            </ul>
            <h4><?= $Lang['download'] ?></h4>
            <ul>
                <li class="build">
                    <a href="/?build=css" download="build.css"><?= $Lang['download_css'] ?></a>
                </li>
                <li class="build">
                    <a href="/?build=js" download="build.js"><?= $Lang['download_js'] ?></a>
                </li>
            </ul>
        </div>

        <div id="view" class="flex-center h-95">
            <iframe id="frame" class="h-100" src="/app/index.html"></iframe>
        </div>

        <div id="controls" class="panel abs-left abs-bottom abs-right p-1">
            <div class="width-select t-center w-25">
                <button class="width-select__button btn" data-width="320">320</button>
                <button class="width-select__button btn" data-width="360">360</button>
                <button class="width-select__button btn" data-width="414">414</button>
                <button class="width-select__button btn" data-width="480">480</button>
                <button class="width-select__button btn" data-width="660">660</button>
                <button class="width-select__button btn" data-width="768">768</button>
                <button class="width-select__button btn" data-width="1024">1024</button>
                <button class="width-select__button btn" data-width="1280">1280</button>
                <button class="width-select__button btn" data-width="1440">1440</button>
                <button class="width-select__button btn" data-width="1920">1920</button>
            </div>
            <div class="width-slider w-70">
                <label>
                    <input class="w-85" id="width-slider__range" type="range" min="320" max="1920" value=""
                           title="<?= $Lang['width_slider'] ?>">
                </label>
                <span id="width-slider__value"></span> px
            </div>
            <div class="component-select w-5 t-center">
                <button class="component-select__button btn"><?= $Lang['hide_btn'] ?></button>
            </div>
        </div>
    </body>
</html>