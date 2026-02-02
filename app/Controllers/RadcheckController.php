<?php

namespace App\Controllers;

use App\Models\Radcheck;
use CodeIgniter\Controller;

class RadcheckController extends Controller
{
    protected $radcheckModel;

    public function __construct()
    {
        $this->radcheckModel = new Radcheck();
    }

    public function index()
    {
        if (session()->get('usertype') !== 'superadmin') {
            return redirect()->to('/dashboard')->with('error', 'Access denied');
        }

        $data['radcheck'] = $this->radcheckModel->findAll();
        return view('radcheck/index', $data);
    }

    public function create()
    {
        if (session()->get('usertype') !== 'superadmin') {
            return redirect()->to('/dashboard')->with('error', 'Access denied');
        }

        return view('radcheck/create');
    }

    public function store()
    {
        if (session()->get('usertype') !== 'superadmin') {
            return redirect()->to('/dashboard')->with('error', 'Access denied');
        }

        $data = [
            'username' => $this->request->getPost('username'),
            'attribute' => $this->request->getPost('attribute'),
            'op' => $this->request->getPost('op'),
            'value' => $this->request->getPost('value'),
        ];

        if ($this->radcheckModel->insert($data)) {
            return redirect()->to('/radcheck')->with('success', 'Radcheck created successfully');
        } else {
            return redirect()->back()->withInput()->with('errors', $this->radcheckModel->errors());
        }
    }

    public function edit($id)
    {
        if (session()->get('usertype') !== 'superadmin') {
            return redirect()->to('/dashboard')->with('error', 'Access denied');
        }

        $data['radcheck'] = $this->radcheckModel->find($id);
        if (!$data['radcheck']) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Radcheck not found');
        }

        return view('radcheck/edit', $data);
    }

    public function update($id)
    {
        if (session()->get('usertype') !== 'superadmin') {
            return redirect()->to('/dashboard')->with('error', 'Access denied');
        }

        $data = [
            'username' => $this->request->getPost('username'),
            'attribute' => $this->request->getPost('attribute'),
            'op' => $this->request->getPost('op'),
            'value' => $this->request->getPost('value'),
        ];

        if ($this->radcheckModel->update($id, $data)) {
            return redirect()->to('/radcheck')->with('success', 'Radcheck updated successfully');
        } else {
            return redirect()->back()->withInput()->with('errors', $this->radcheckModel->errors());
        }
    }

    public function delete($id)
    {
        if (session()->get('usertype') !== 'superadmin') {
            return redirect()->to('/dashboard')->with('error', 'Access denied');
        }

        if ($this->radcheckModel->delete($id)) {
            return redirect()->to('/radcheck')->with('success', 'Radcheck deleted successfully');
        } else {
            return redirect()->to('/radcheck')->with('error', 'Failed to delete radcheck');
        }
    }
}