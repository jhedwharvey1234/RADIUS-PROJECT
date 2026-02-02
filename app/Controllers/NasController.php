<?php

namespace App\Controllers;

use App\Models\Nas;
use CodeIgniter\Controller;

class NasController extends Controller
{
    protected $nasModel;

    public function __construct()
    {
        $this->nasModel = new Nas();
    }

    public function index()
    {
        if (session()->get('usertype') !== 'superadmin') {
            return redirect()->to('/dashboard')->with('error', 'Access denied');
        }

        $nasname = $this->request->getGet('nasname');
        $shortname = $this->request->getGet('shortname');
        $ports = $this->request->getGet('ports');
        $secret = $this->request->getGet('secret');
        $description = $this->request->getGet('description');

        $builder = $this->nasModel;

        if (!empty($nasname)) {
            $builder = $builder->like('nasname', $nasname);
        }

        if (!empty($shortname)) {
            $builder = $builder->like('shortname', $shortname);
        }

        if (!empty($ports)) {
            $builder = $builder->where('ports', $ports);
        }

        if (!empty($secret)) {
            $builder = $builder->like('secret', $secret);
        }

        if (!empty($description)) {
            $builder = $builder->like('description', $description);
        }

        $data['nas'] = $builder->findAll();

        return view('nas/index', $data);
    }

    public function create()
    {
        if (session()->get('usertype') !== 'superadmin') {
            return redirect()->to('/dashboard')->with('error', 'Access denied');
        }

        return view('nas/create');
    }

    public function store()
    {
        if (session()->get('usertype') !== 'superadmin') {
            return redirect()->to('/dashboard')->with('error', 'Access denied');
        }

        $data = [
            'nasname' => $this->request->getPost('nasname'),
            'shortname' => $this->request->getPost('shortname'),
            'type' => $this->request->getPost('type'),
            'ports' => $this->request->getPost('ports'),
            'secret' => $this->request->getPost('secret'),
            'server' => $this->request->getPost('server'),
            'community' => $this->request->getPost('community'),
            'description' => $this->request->getPost('description'),
        ];

        if ($this->nasModel->insert($data)) {
            return redirect()->to('/nas')->with('success', 'NAS created successfully');
        } else {
            return redirect()->back()->withInput()->with('errors', $this->nasModel->errors());
        }
    }

    public function edit($id)
    {
        if (session()->get('usertype') !== 'superadmin') {
            return redirect()->to('/dashboard')->with('error', 'Access denied');
        }

        $data['nas'] = $this->nasModel->find($id);
        if (!$data['nas']) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('NAS not found');
        }

        return view('nas/edit', $data);
    }

    public function update($id)
    {
        if (session()->get('usertype') !== 'superadmin') {
            return redirect()->to('/dashboard')->with('error', 'Access denied');
        }

        $data = [
            'nasname' => $this->request->getPost('nasname'),
            'shortname' => $this->request->getPost('shortname'),
            'type' => $this->request->getPost('type'),
            'ports' => $this->request->getPost('ports'),
            'secret' => $this->request->getPost('secret'),
            'server' => $this->request->getPost('server'),
            'community' => $this->request->getPost('community'),
            'description' => $this->request->getPost('description'),
        ];

        if ($this->nasModel->update($id, $data)) {
            return redirect()->to('/nas')->with('success', 'NAS updated successfully');
        } else {
            return redirect()->back()->withInput()->with('errors', $this->nasModel->errors());
        }
    }

    public function delete($id)
    {
        if (session()->get('usertype') !== 'superadmin') {
            return redirect()->to('/dashboard')->with('error', 'Access denied');
        }

        if ($this->nasModel->delete($id)) {
            return redirect()->to('/nas')->with('success', 'NAS deleted successfully');
        } else {
            return redirect()->to('/nas')->with('error', 'Failed to delete NAS');
        }
    }

    public function search()
    {
        if (session()->get('usertype') !== 'superadmin') {
            return $this->response->setJSON([]);
        }

        $nasname = $this->request->getGet('nasname');
        $shortname = $this->request->getGet('shortname');
        $ports = $this->request->getGet('ports');
        $secret = $this->request->getGet('secret');
        $description = $this->request->getGet('description');

        $builder = $this->nasModel;

        if (!empty($nasname)) {
            $builder = $builder->like('nasname', $nasname);
        }

        if (!empty($shortname)) {
            $builder = $builder->like('shortname', $shortname);
        }

        if (!empty($ports)) {
            $builder = $builder->where('ports', $ports);
        }

        if (!empty($secret)) {
            $builder = $builder->like('secret', $secret);
        }

        if (!empty($description)) {
            $builder = $builder->like('description', $description);
        }

        return $this->response->setJSON($builder->findAll());
    }
}