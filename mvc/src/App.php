<?php
namespace Elmostafa\Mvc;

class App {
    private $url;
    private $controller;
    private $method;

    public function __construct($request) {
        $this->url = $request->QueryString();
        $this->bootUrl();
        $this->callMethod();
    }

    public function bootUrl() {
        $urlArray = explode('/', $this->url);

        // لو مفيش controller في URL → استخدم Home كافتراضي
        $this->controller = !empty($urlArray[0]) ? $urlArray[0] : 'home';

        // لو مفيش method → خليه index
        $this->method = !empty($urlArray[1]) ? $urlArray[1] : 'index';
    }

    public function callMethod() {
        // Elmostafa\Mvc\controller\HomeController
        $this->controller = "Elmostafa\\Mvc\\controller\\" . ucfirst($this->controller) . "Controller";
//ucfirst -> بيحولها لحرف كبير
        if (class_exists($this->controller)) {
            $object = new $this->controller;

            if (method_exists($object, $this->method)) {
                call_user_func([$object, $this->method]);
            } else {
                echo "Method '{$this->method}' not found!";
            }

        } else {
            echo "Class '{$this->controller}' not found!";
        }
    }
}
