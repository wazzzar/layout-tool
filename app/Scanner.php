<?php

namespace App;

class Scanner
{
    static function scanDir(string $path): array
    {
        $files = scandir(ROOT . '/' . $path, SCANDIR_SORT_ASCENDING);
        array_shift($files);
        array_shift($files);

        foreach ($files as $key => $item) {
            //var_dump($item);
            if (is_dir(ROOT . '/' . $path . '/' . $item)) {
                unset($files[$key]);
                $files[$item] = self::scanDir($path . '/' . $item);
            }
        }
        //echo "<pre>";
        //var_dump($files);
        //asort($files, SORT_NATURAL);
        return $files;
    }
}