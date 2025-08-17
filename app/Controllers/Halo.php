<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class Halo extends Controller
{
    public function index()
    {
        $data['title'] = 'Hallo Unibi';
        $data['msg'] = 'Welcome CI 4';
        return view('halo_view', $data);
    }
}
