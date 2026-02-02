<?php

namespace App\Controllers;

use App\Models\Radusergroup;
use CodeIgniter\Controller;

class RadusergroupController extends Controller
{
    protected $radusergroupModel;

    public function __construct()
    {
        $this->radusergroupModel = new Radusergroup();
    }

   public function index()
{
    if (session()->get('usertype') !== 'superadmin') {
        return redirect()->to('/dashboard')->with('error', 'Access denied');
    }

    $username  = $this->request->getGet('username');
    $groupname = $this->request->getGet('groupname');

    $builder = $this->radusergroupModel;

    if (!empty($username)) {
        $builder = $builder->like('username', $username);
    }

    if (!empty($groupname)) {
        $builder = $builder->like('groupname', $groupname);
    }

    $data['radusergroup'] = $builder->findAll();

    return view('radusergroup/index', $data);
}


    public function create()
    {
        if (session()->get('usertype') !== 'superadmin') {
            return redirect()->to('/dashboard')->with('error', 'Access denied');
        }

        return view('radusergroup/create');
    }

    public function store()
    {
        if (session()->get('usertype') !== 'superadmin') {
            return redirect()->to('/dashboard')->with('error', 'Access denied');
        }

        $data = [
            'username' => $this->request->getPost('username'),
            'groupname' => $this->request->getPost('groupname'),
            'priority' => $this->request->getPost('priority'),
        ];

        if ($this->radusergroupModel->insert($data)) {
            return redirect()->to('/radusergroup')->with('success', 'Radusergroup created successfully');
        } else {
            return redirect()->back()->withInput()->with('errors', $this->radusergroupModel->errors());
        }
    }

    public function edit($id)
    {
        if (session()->get('usertype') !== 'superadmin') {
            return redirect()->to('/dashboard')->with('error', 'Access denied');
        }

        $data['radusergroup'] = $this->radusergroupModel->find($id);
        if (!$data['radusergroup']) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Radusergroup not found');
        }

        return view('radusergroup/edit', $data);
    }

    public function update($id)
    {
        if (session()->get('usertype') !== 'superadmin') {
            return redirect()->to('/dashboard')->with('error', 'Access denied');
        }

        $data = [
            'username' => $this->request->getPost('username'),
            'groupname' => $this->request->getPost('groupname'),
            'priority' => $this->request->getPost('priority'),
        ];

        if ($this->radusergroupModel->update($id, $data)) {
            return redirect()->to('/radusergroup')->with('success', 'Radusergroup updated successfully');
        } else {
            return redirect()->back()->withInput()->with('errors', $this->radusergroupModel->errors());
        }
    }

    public function delete($id)
    {
        if (session()->get('usertype') !== 'superadmin') {
            return redirect()->to('/dashboard')->with('error', 'Access denied');
        }

        if ($this->radusergroupModel->delete($id)) {
            return redirect()->to('/radusergroup')->with('success', 'Radusergroup deleted successfully');
        } else {
            return redirect()->to('/radusergroup')->with('error', 'Failed to delete radusergroup');
        }
    }
    public function search()
{
    if (session()->get('usertype') !== 'superadmin') {
        return $this->response->setJSON([]);
    }

    $username  = $this->request->getGet('username');
    $groupname = $this->request->getGet('groupname');

    $builder = $this->radusergroupModel;

    if (!empty($username)) {
        $builder->like('username', $username);
    }

    if (!empty($groupname)) {
        $builder->like('groupname', $groupname);
    }

    return $this->response->setJSON($builder->findAll());
}
}



