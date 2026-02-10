<?php

namespace Elmostafa\Mvc;

class View {
    public static function render($fileName,$data=[]) {

        // datat -> عشان ابعتلو الكاستومارس ويظهرو مع الريندار 

        $viewPath = __DIR__ . DIRECTORY_SEPARATOR . "view" . DIRECTORY_SEPARATOR . $fileName;

        if (file_exists($viewPath)) {
            include $viewPath;
        } else {
            echo "View file not found: " . $viewPath;
        }
    }
}

/// عشان يقرأ الملفات بتاعتي الي جايه 