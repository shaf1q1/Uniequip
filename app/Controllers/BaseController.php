<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

abstract class BaseController extends Controller
{
    protected $request;
    protected $helpers = [];

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
    }

    /**
     * Pelindung capaian khusus Admin untuk UniEquip
     */
    protected function requireAdmin()
    {
        $session = session();
        if (!$session->get('isLoggedIn') || strtolower($session->get('role') ?? '') !== 'admin') {
            return redirect()->to('/dashboard')->with('error', 'Unauthorized access. Administrator privileges required.');
        }
    }
}