<?php
namespace App\Controllers;

use App\Core\Pages;
use App\Repositories\ProductoRepository;

class ProductoController
{

    private Pages $pages;
    private ProductoRepository $repo;


    public function __construct()
    {
        $this->repo = new ProductoRepository();
        $this->pages = new Pages();
    }

    function create()
    {
        $info = $this->repo->findAllActivos();
        //print_r($info);
        //print_r($info[0]);
        $this->pages->render('inicio', ['info' =>$info]);

    }
}