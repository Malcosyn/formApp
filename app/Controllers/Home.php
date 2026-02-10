<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        return view('input_siswa');
    }

    public function addData() {
        $data = [
            'name' => $this->request->getPost('name'),
            'email' => $this->request->getPost('email')
        ];

        return view('detail_siswa', $data);
    }
}
