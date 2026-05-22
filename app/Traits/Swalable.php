<?php

namespace App\Traits;

trait Swalable {
    public function flashSuccess($message) {
        $this->setupFlash("Sukses", $message, 'success');
    }

    public function flashError($message) {
        $this->setupFlash("Gagal", $message, 'error');
    }

    public function flashInfo($message) {
        $this->setupFlash("Info", $message, 'info');
    }

    public function toastSuccess($title) {
        $this->setupToast('success', $title);
    }

    private function setupFlash($title, $message, $type) {
        $this->dispatch('swal-fired', [
            'title' => $title,
            'type' => $type,
            'message' => $message
        ]);
    }

    private function setupToast($icon, $title) {
        $this->dispatch('toast-fired', [
            'icon' => $icon,
            'title' => $title
        ]);
    }
}