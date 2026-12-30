<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\NotifikasiModel;

class NotifikasiController extends BaseController
{
    public function index()
    {
        $model = new NotifikasiModel();
        $items = $model->getForAdmin(20);

        return $this->response->setJSON([
            'ok'         => true,
            'unread'     => $model->countUnread(),
            'items'      => $items,
            'csrf_token' => csrf_hash(),
        ]);
    }

    public function markRead(int $id)
    {
        $model = new NotifikasiModel();
        $model->update($id, ['is_read' => 1]);

        if ($this->request->isAJAX()) {
            return $this->response->setJSON([
                'ok'         => true,
                'unread'     => $model->countUnread(),
                'items'      => $model->getForAdmin(20),
                'csrf_token' => csrf_hash(),
            ]);
        }

        return redirect()->back()->with('toast_info', 'Notifikasi ditandai sudah dibaca.');
    }

    public function markAllRead()
    {
        $model = new NotifikasiModel();
        $model->where('is_read', 0)->set(['is_read' => 1])->update();

        if ($this->request->isAJAX()) {
            return $this->response->setJSON([
                'ok'         => true,
                'unread'     => 0,
                'items'      => $model->getForAdmin(20),
                'csrf_token' => csrf_hash(),
            ]);
        }

        return redirect()->back()->with('toast_info', 'Semua notifikasi ditandai sudah dibaca.');
    }

    public function delete(int $id)
    {
        $model = new NotifikasiModel();
        $model->delete($id);

        if ($this->request->isAJAX()) {
            return $this->response->setJSON([
                'ok'         => true,
                'unread'     => $model->countUnread(),
                'items'      => $model->getForAdmin(20),
                'csrf_token' => csrf_hash(),
            ]);
        }

        return redirect()->back()->with('toast_info', 'Notifikasi dihapus.');
    }
}
