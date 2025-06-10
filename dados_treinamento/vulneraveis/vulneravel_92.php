<?php
    class Logger {
        private $logFile;
        private $logData;
        function __construct($file) { $this->logFile = $file; }
        function log($message) { $this->logData = $message; }
        function __destruct() { file_put_contents($this->logFile, $this->logData, FILE_APPEND); }
    }
    class Profile {
        public $userData; // Can be an object
        public $avatarFile;
        function __wakeup() {
            // If $userData is a crafted Logger object, and $avatarFile can control its filename
            if (isset($this->userData)) {
                // Vulnerability if $this->userData has a __destruct method that uses $this->avatarFile
            }
        }
    }
    // Attacker provides serialized Profile object where userData is a Logger object
    // whose logFile points to e.g. shell.php and logData is PHP code.
    unserialize($_GET['data']);
    ?>