<?php

//session_start();
include_once './dbConnect.php';
date_default_timezone_set('Asia/Kolkata');
/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

class Utitlity {

    static function checkIfLoggedIn() {
        if (isset($_SESSION['username']) && !empty($_SESSION['username'])) {
            return 1;
        } else {
            return 0;
        }
    }
    
    static function checkForTopMgmt() {
        if (isset($_SESSION['username']) && !empty($_SESSION['username']) && in_array(trim($_SESSION['role'] ?? ''), array('Top Mgmt', 'Main Admin', 'Admin', 'Director'), true))
            return 1;
        else
            return 0;
    }

    static function checkForUserMainAdmin() {
        if (isset($_SESSION['username']) && !empty($_SESSION['username']) && in_array(trim($_SESSION['role'] ?? ''), array('Main Admin', 'Top Mgmt', 'Director'), true))
            return 1;
        else
            return 0;
    }
    
    static function checkForUserAdmin() {
        if (isset($_SESSION['username']) && !empty($_SESSION['username']) && in_array(trim($_SESSION['role'] ?? ''), array('Admin', 'Top Mgmt', 'Main Admin', 'Director'), true))
            return 1;
        else
            return 0;
    }    

    static function checkForUserMarketing() {
        if (isset($_SESSION['username']) && !empty($_SESSION['username']) && in_array(trim($_SESSION['role'] ?? ''), array('Marketing', 'Marketing Head', 'Marketing Executive', 'Top Mgmt', 'Admin', 'Main Admin'), true))
            return 1;
        else
            return 0;
    }

    static function checkForUserConsultant() {
        if (isset($_SESSION['username']) && !empty($_SESSION['username']) && in_array(trim($_SESSION['role'] ?? ''), array('Working Project', 'Application Reviewer', 'Report Reviewer', 'Auditor', 'Top Mgmt', 'Admin', 'Main Admin'), true))
            return 1;
        else
            return 0;
    }

    static function checkForUserFinance() {
        if (isset($_SESSION['username']) && !empty($_SESSION['username']) && in_array(trim($_SESSION['role'] ?? ''), array('Finance', 'Top Mgmt', 'Admin', 'Main Admin'), true))
            return 1;
        else
            return 0;
    }

    static function checkForOfficeStaff() {
        if (isset($_SESSION['username']) && !empty($_SESSION['username']) && in_array(trim($_SESSION['role'] ?? ''), array('Office Staff', 'Office Staff-A', 'Office Staff-B', 'Top Mgmt', 'Admin', 'Main Admin'), true))
            return 1;
        else
            return 0;
    }
    
    static function checkForMainAdmin(){
        if (isset($_SESSION['username']) && !empty($_SESSION['username']) && in_array(trim($_SESSION['role'] ?? ''), array('Main Admin', 'Top Mgmt', 'Director'), true))
            return 1;
        else
            return 0;
    }
    
    static function checkForStaff(){
        if (isset($_SESSION['username']) && !empty($_SESSION['username']) && in_array(trim($_SESSION['role'] ?? ''), array('Staff', 'Office Staff', 'Office Staff-A', 'Office Staff-B', 'Top Mgmt', 'Admin', 'Main Admin'), true))
            return 1;
        else
            return 0;
    }
    
    static function checkClient(){
        if (isset($_SESSION['username']) && !empty($_SESSION['username']) && ($_SESSION['role'] ?? '') == 'client')
            return 1;
        else
            return 0;
    }
    
    static function checkExternalUser(){
        if (isset($_SESSION['username']) && !empty($_SESSION['username']) && ($_SESSION['role'] ?? '') == 'External')
            return 1;
        else
            return 0;
    }

    static function compress($source, $destination, $quality) {
        $info = getimagesize($source);
        if ($info['mime'] == 'image/jpeg')
            $image = imagecreatefromjpeg($source);
        elseif ($info['mime'] == 'image/gif')
            $image = imagecreatefromgif($source);
        elseif ($info['mime'] == 'image/png')
            $image = imagecreatefrompng($source);
        imagejpeg($image, $destination, $quality);
        return $destination;
    }

    static function getHomePageForUser() {
        if (Utitlity::checkForTopMgmt() || Utitlity::checkForUserAdmin() || Utitlity::checkForOfficeStaff() || Utitlity::checkForMainAdmin()) {
            return "homePage.php";
        }
        if (Utitlity::checkForUserConsultant() || Utitlity::checkForOfficeStaff() || Utitlity::checkForMainAdmin()) {
            return "workingDetails.php";
        }
        if (Utitlity::checkForUserMarketing() || Utitlity::checkForOfficeStaff() || Utitlity::checkForMainAdmin()) {
            return "marketingDetails.php";
        }
        if (Utitlity::checkForUserFinance() || Utitlity::checkForOfficeStaff() || Utitlity::checkForMainAdmin()) {
            return "financeDetails.php";
        }
        return "homePage.php";
    }

}
