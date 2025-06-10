<?php
    class MyClass {
        public $cmd;
        function __destruct() {
            if ($this->cmd) {
                system($this->cmd);
            }
        }
    }
    $serializedData = $_GET['data'];
    unserialize($serializedData); // If data is crafted O:7:"MyClass":1:{s:3:"cmd";s:2:"id";}
    ?>