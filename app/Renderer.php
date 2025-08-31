<?php

namespace App;

class Renderer
{
    static function componentsList(array $components, string $parent): string
    {
        global $Lang;
        $html = '<ul class="components-list" data-id="'. sha1($parent) .'">';
        foreach ($components as $key => $component) {
            if (is_array($component)) {
                $html .= '<li class="components-list__item folder" data-state="close" data-id="'.sha1($key).'">';
                $html .= "<span>$key</span> ";
                $html .= "<button class='btn del_folder_btn'>--</button> ";
                $html .= "<button class='btn add_item_btn'>+</button> ";
                $html .= self::componentsList($component, "$parent/$key");
            } else {
                $array = explode('.', $component);
                $ext = array_pop($array);
                $html .= "<li class='components-list__item file $ext'>";
                $html .= "<a class='components-list__link' href='$parent/$component' data-id='".sha1("$parent/$component")."'>$component</a>";
            }
            $html .= '</li>';
        }
        $html .= '<li class="auto-hide" data-id="'. sha1($parent) .'">';
        $html .= '<form action="/" method="post" data-id="'. sha1($parent) .'">
                    <input type="text" name="file_name" '. ($parent ? "value='$parent/'" : '') .' class="w-50" required>
                    <button>'. $Lang['add_file_btn'] .'</button><br>
                    <input type="text" name="dir_name" '. ($parent ? "value='$parent/'" : '') .' class="w-50" required>
                    <button>'. $Lang['add_dir_btn'] .'</button>
                  </form>';
        $html .= '</li>';
        $html .= '</ul>';
        return $html;
    }
}