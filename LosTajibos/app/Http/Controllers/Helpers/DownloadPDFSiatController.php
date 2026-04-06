<?php

namespace App\Http\Controllers\Helpers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DownloadPDFSiatController extends Controller
{
    /* Cookies */
    private $route;
    private $JSESSIONID;
    
    /* FormData */
    private $formIdle = "formIdle";
    private $ViewState;
    private $printType; //1 for rolle and 2 for letter paper

    public function __construct($url, $printType = 2)
    {
        $this->route = $url;
        $this->printType = $printType;

    }

    private function getDataFromRoute(){
        
    }
}
