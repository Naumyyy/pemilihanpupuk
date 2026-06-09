<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DocumentationController extends Controller
{
    /**
     * Tampilkan halaman dokumentasi
     */
    public function index()
    {
        return view('documentation.index');
    }

    /**
     * Tampilkan dokumentasi database
     */
    public function database()
    {
        return view('documentation.database');
    }

    /**
     * Tampilkan dokumentasi metode SAW
     */
    public function sawMethod()
    {
        return view('documentation.saw-method');
    }

    /**
     * Tampilkan ERD dalam format HTML
     */
    public function erd()
    {
        return view('documentation.erd');
    }
}
