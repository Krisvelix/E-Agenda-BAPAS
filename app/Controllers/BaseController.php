<?php

namespace App\Controllers;

use App\Models\NotifikasiModel;
use App\Models\UserModel;
use CodeIgniter\Controller;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

abstract class BaseController extends Controller
{
    /**
     * Helpers yang selalu dimuat otomatis di semua Controller & View
     */
    protected $helpers = ['agenda', 'form', 'url'];

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
    }

    /**
     * Ambil data user aktif dari DB (selalu sinkron foto, nama, jabatan) + notifikasi Admin
     */
    protected function baseViewData(string $activeNav, string $pageTitle, bool $showSubHeader = true): array
    {
        $userId = (int) session()->get('user_id');
        $userModel = new UserModel();
        $currentUser = $userId ? $userModel->find($userId) : null;

        $notifList = [];
        $unreadNotif = 0;
        if ($currentUser && $currentUser['role'] === 'admin') {
            $notifModel = new NotifikasiModel();
            $notifList = $notifModel->getForAdmin(15);
            $unreadNotif = $notifModel->countUnread();
        }

        return [
            'currentUser'   => $currentUser,
            'activeNav'     => $activeNav,
            'pageTitle'     => $pageTitle,
            'showSubHeader' => $showSubHeader,
            'notifList'     => $notifList,
            'unreadNotif'   => $unreadNotif,
        ];
    }
}
