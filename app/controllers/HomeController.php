<?php

class HomeController {

    // ده الـ default method
    public function index($id = null) {
        echo "أهلا بك في الـ HomeController<br>";
        if ($id) {
            echo "الـ ID اللي جالك = " . $id;
        }
    }

    public function about() {
        echo "دي صفحة الـ About";
    }
}
