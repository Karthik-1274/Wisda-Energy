<?php

namespace App\Controllers\Admin;

use App\Models\SettingsModel;

class Settings extends Admin
{
    protected $settingsModel;

    public function __construct()
    {
        parent::__construct();
        $this->settingsModel = new SettingsModel();

        // Only admin can access
        if (!$this->adminAuth->hasPermission('admin')) {
            return redirect()->to('/dashboard')->with('error', 'You do not have permission to access this page');
        }
    }

    /**
     * Settings index
     */
    public function index()
    {
        if ($this->request->getMethod() === 'post') {
            $rules = [
                'site_name' => 'required|trim',
                'site_email' => 'required|trim|valid_email',
                'meta_title' => 'permit_empty|trim',
                'meta_description' => 'permit_empty|trim',
                'meta_keywords' => 'permit_empty|trim',
            ];

            if (!$this->validate($rules)) {
                $data = [
                    'page_title' => 'Settings',
                    'settings' => $this->settingsModel->getAll(),
                    'validation' => $this->validator
                ];
                return $this->loadAdminView('admin/settings/index', $data);
            }

            $settings = [
                'site_name' => $this->request->getPost('site_name'),
                'site_description' => $this->request->getPost('site_description'),
                'site_email' => $this->request->getPost('site_email'),
                'meta_title' => $this->request->getPost('meta_title'),
                'meta_description' => $this->request->getPost('meta_description'),
                'meta_keywords' => $this->request->getPost('meta_keywords')
            ];

            $this->settingsModel->setMultiple($settings);
            session()->setFlashdata('success', 'Settings saved successfully');
            return redirect()->to('/admin/settings');
        }

        $data = [
            'page_title' => 'Settings',
            'settings' => $this->settingsModel->getAll()
        ];

        return $this->loadAdminView('admin/settings/index', $data);
    }
}
