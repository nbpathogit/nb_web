<?php

require_once __DIR__ . '/Env.php';

/**
 * Database
 *
 *
 * A connection to the database
 *
 */
class Database {

    private string  $db_host="";
    private string  $db_name="";
    private string  $db_user="";
    private string  $db_pass="";
    
    public function __construct() {
        
        // default
        $this->db_host = "xxxx";
        $this->db_name = "xxxx";
        $this->db_user = "xxxx";
        $this->db_pass = "xxxx";

        $httpHost = isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : '';
        $mainDbName = Env::get('DB_NAME', Env::get('MYSQL_DATABASE', 'nbpa_data'));
        $mainDbUser = Env::get('DB_USER', Env::get('MYSQL_USER', ''));
        $mainDbPass = Env::get('DB_PASS', Env::get('MYSQL_PASSWORD', ''));

        if ($httpHost == "localhost") {

            if (Url::getSubfolder() != "") {
                // NOTE: 127.0.0.1 forces TCP. "localhost" would use unix socket
                // and fail inside Docker with SQLSTATE[HY000] [2002].
                $this->db_host = "127.0.0.1";
                $this->db_name = $mainDbName . "_" . Url::getSubfolder();
                $this->db_user = $mainDbUser;
                $this->db_pass = $mainDbPass;
            } else {
                $this->db_host = "127.0.0.1";
                $this->db_name = $mainDbName;
                $this->db_user = $mainDbUser;
                $this->db_pass = $mainDbPass;
            }
        }

        if ($httpHost == "nb_web.localhost") {
            $this->db_host = Env::get('DB_HOST_NB_WEB_LOCAL', 'localhost');
            $this->db_name = Env::get('DB_NAME_NB_WEB_LOCAL', '');
            $this->db_user = Env::get('DB_USER_NB_WEB_LOCAL', 'root');
            $this->db_pass = Env::get('DB_PASS_NB_WEB_LOCAL', '');
        }

        
        if ($httpHost == "nbpatho.iotkiddie.com") {
            $this->db_host = Env::get('DB_HOST_IOTKIDDIE', 'localhost');
            $this->db_name = Env::get('DB_NAME_IOTKIDDIE', '');
            $this->db_user = Env::get('DB_USER_IOTKIDDIE', '');
            $this->db_pass = Env::get('DB_PASS_IOTKIDDIE', '');
        }

        if ($httpHost == "nbpathology.com"  || $httpHost == "www.nbpathology.com") {

            if (Url::getSubfolder() != "") {
                $this->db_host = "localhost";
                $this->db_name = $mainDbName . "_" . Url::getSubfolder();
                $this->db_user = $mainDbUser;
                $this->db_pass = $mainDbPass;
            } else {
                $this->db_host = "localhost";
                $this->db_name = $mainDbName;
                $this->db_user = $mainDbUser;
                $this->db_pass = $mainDbPass;
            }
        }

        if ($httpHost == "nurobot.3bbddns.com"  || $httpHost == "http://nurobot.3bbddns.com"
                || $httpHost == "http://nurobot.3bbddns.com:34560" || $httpHost == "nurobot.3bbddns.com:34560"
                ) {

            if (Url::getSubfolder() != "") {
                $this->db_host = "localhost";
                $this->db_name = $mainDbName . "_" . Url::getSubfolder();
                $this->db_user = $mainDbUser;
                $this->db_pass = $mainDbPass;
            } else {
                $this->db_host = "localhost";
                $this->db_name = $mainDbName;
                $this->db_user = $mainDbUser;
                $this->db_pass = $mainDbPass;
            }
        }
        
        if ($httpHost == "http://nbpathology.thddns.net"  || $httpHost == "nbpathology.thddns.net"
                || $httpHost == "http://nbpathology.thddns.net:34560" || $httpHost == "nbpathology.thddns.net:34560"
                ) {

            if (Url::getSubfolder() != "") {
                $this->db_host = "localhost:3306";
                $this->db_name = $mainDbName . "_" . Url::getSubfolder();
                $this->db_user = $mainDbUser;
                $this->db_pass = $mainDbPass;
            } else {
                $this->db_host = "localhost:3306";
                $this->db_name = $mainDbName;
                $this->db_user = $mainDbUser;
                $this->db_pass = $mainDbPass;
            }
        }

    }

 

    public function getDBHost() {
        return $this->db_host;
    }

    public function getDBName() {
        return $this->db_name; 
    }

    public function getDBUser() {
        return $this->db_user;
    }

    public function getDBPass() {
        return $this->db_pass;
    }

    /**
     * Get the dastabase connection
     *
     *
     *
     * @return object Connection to a MySQL server
     *
     */
    public function getConn() {


        $dsn = 'mysql:host=' . $this->db_host . ';dbname=' . $this->db_name . ';charset=utf8';

        try {
            $db = new PDO($dsn, $this->db_user, $this->db_pass);
            $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            //$db->exec("SET SESSION sql_mode=(SELECT REPLACE(@@sql_mode,'ONLY_FULL_GROUP_BY',''))");
            return $db;
        } catch (PDOException $e) {
            echo $e->getMessage();
            exit;
        }
    }
    
    public function getConnMysqli() {

        try {
            $conn = new mysqli($this->db_host, $this->db_user, $this->db_pass, $this->db_name);
            //$conn->query("SET SESSION sql_mode=(SELECT REPLACE(@@sql_mode,'ONLY_FULL_GROUP_BY',''))");
            return $conn;
        } catch (PDOException $e) {
            echo $e->getMessage();
            exit;
        }
    }

}
