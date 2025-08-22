<?php

namespace App\Controller\Admin;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/admin')]
final class MainController extends AbstractController
{
    #[Route(name: 'admin_home')]
    public function index():Response
    {
        return $this->render('admin/index.html.twig');
    }
}
