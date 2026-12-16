<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Logout_modal extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        // no extra logic needed; session handled in controller
    }
}