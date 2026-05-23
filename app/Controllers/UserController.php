<?php

namespace App\Controllers;

use App\Models\UserModel;

class UserController extends BaseController
{
    // Fixes the set_value() error automatically
    protected $helpers = ['form']; 

    // 1. Home Dashboard View (The method it couldn't find!)
    public function index()
    {
        $model = new UserModel();
        $keyword = $this->request->getGet('search');

        if (!empty($keyword)) {
            $model->like('name', $keyword);
        }

        $data = [
            'users'  => $model->paginate(5), 
            'pager'  => $model->pager,
            'search' => $keyword
        ];

        return view('users/index', $data);
    }

    // 2. Loads the "Create Profile" form page
    public function create()
    {
        return view('users/create');
    }

    // 3. Saves the profile data and image safely
    public function store()
    {
        $rules = [
            'name'   => 'required',
            'avatar' => 'uploaded[avatar]|max_size[avatar,2048]|ext_in[avatar,png,jpg,jpeg]|mime_in[avatar,image/png,image/jpeg,image/jpg]'
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $file = $this->request->getFile('avatar');

        if ($file->isValid() && ! $file->hasMoved()) {
            $newName = $file->getRandomName(); 
            
            // Uses the clean path to your folder without Windows/XAMPP bugs
            $file->move(ROOTPATH . 'public/uploads', $newName); 

            $model = new UserModel();
            $model->save([
                'name'   => $this->request->getPost('name'),
                'avatar' => 'uploads/' . $newName 
            ]);

            return redirect()->to('/users')->with('success', 'User profile created successfully!');
        }
    }
}