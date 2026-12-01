<?php
declare(strict_types=1);

namespace App\Controller;

use App\Core\Controller;
use App\Models\Counselor;

class HomeController extends Controller
{
    public function index()
    {
        $counselorModel = new Counselor();
        $counselors = $counselorModel->all();
        $this->view('home_page', ['counselors' => $counselors]);
    }
}

