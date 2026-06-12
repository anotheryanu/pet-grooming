<?php

namespace App\Controllers;

class TestController extends BaseController
{
    public function index()
    {
        return "Test Controller is working!";
    }
    
    public function customer()
    {
        return "Customer test is working!";
    }
}