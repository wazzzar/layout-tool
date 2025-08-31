<?php

namespace App;

class Builder
{
    static function build(array $filesList, string $parent, int $root = 1): string
    {
        $date = date("Y-m-d H:i:s");
        $build = '';
        foreach ($filesList as $key => $file){
            if (is_array($file)) {
                $build .= self::build($file, $parent."/$key", 0);
            }else{
                $build .= "/** region File $parent/$file */\n";
                $build .= preg_replace("#@import .*\n#", '', file_get_contents(ROOT."/$parent/$file"))."\n\n";
                $build .= "/** endregion */\n\n\n";
            }
        }
        if ($root) $build = "/*
                                Сборка $parent $date 
                            */\n\n". $build;

        if (isset($_GET['system'])){
            $file = "./$_GET[build]/build.$_GET[build]";
            if ($_GET['system'] == 'opencart') {
                if ($_GET['build'] == 'css') $file = './catalog/view/theme/default/stylesheet/new/build.css';
                if ($_GET['build'] == 'js' ) $file = './catalog/view/javascript/new/build.js';
            }
            $path = pathinfo($file);
            if (!file_exists($path['dirname'])){
                mkdir($path['dirname'], 0777, 1);
            }
            if (!file_exists($file)){
                touch($file);
            }
            file_put_contents($file, $build);
            header('Location: /');
        }

        return $build;
    }
}