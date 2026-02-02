<?php

namespace App\Controllers;

use App\Models\Radgroupreply;
use CodeIgniter\Controller;

class RadgroupreplyController extends Controller
{
    protected $radgroupreplyModel;

    public function __construct()
    {
        $this->radgroupreplyModel = new Radgroupreply();
    }

    public function index()
    {
        if (session()->get('usertype') !== 'superadmin') {
            return redirect()->to('/dashboard')->with('error', 'Access denied');
        }

        $data['radgroupreply'] = $this->radgroupreplyModel->findAll();
        return view('radgroupreply/index', $data);
    }

    public function create()
    {
        if (session()->get('usertype') !== 'superadmin') {
            return redirect()->to('/dashboard')->with('error', 'Access denied');
        }

        return view('radgroupreply/create');
    }

    public function store()
    {
        if (session()->get('usertype') !== 'superadmin') {
            return redirect()->to('/dashboard')->with('error', 'Access denied');
        }

        $data = [
            'groupname' => $this->request->getPost('groupname'),
            'attribute' => $this->request->getPost('attribute'),
            'op' => $this->request->getPost('op'),
            'value' => $this->request->getPost('value'),
        ];

        if ($this->radgroupreplyModel->insert($data)) {
            return redirect()->to('/radgroupreply')->with('success', 'Radgroupreply created successfully');
        } else {
            return redirect()->back()->withInput()->with('errors', $this->radgroupreplyModel->errors());
        }
    }

    public function edit($id)
    {
        if (session()->get('usertype') !== 'superadmin') {
            return redirect()->to('/dashboard')->with('error', 'Access denied');
        }

        $data['radgroupreply'] = $this->radgroupreplyModel->find($id);
        if (!$data['radgroupreply']) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Radgroupreply not found');
        }

        return view('radgroupreply/edit', $data);
    }

    public function update($id)
    {
        if (session()->get('usertype') !== 'superadmin') {
            return redirect()->to('/dashboard')->with('error', 'Access denied');
        }

        $data = [
            'groupname' => $this->request->getPost('groupname'),
            'attribute' => $this->request->getPost('attribute'),
            'op' => $this->request->getPost('op'),
            'value' => $this->request->getPost('value'),
        ];

        if ($this->radgroupreplyModel->update($id, $data)) {
            return redirect()->to('/radgroupreply')->with('success', 'Radgroupreply updated successfully');
        } else {
            return redirect()->back()->withInput()->with('errors', $this->radgroupreplyModel->errors());
        }
    }

    public function delete($id)
    {
        if (session()->get('usertype') !== 'superadmin') {
            return redirect()->to('/dashboard')->with('error', 'Access denied');
        }

        if ($this->radgroupreplyModel->delete($id)) {
            return redirect()->to('/radgroupreply')->with('success', 'Radgroupreply deleted successfully');
        } else {
            return redirect()->to('/radgroupreply')->with('error', 'Failed to delete radgroupreply');
        }
    }
}