<?php
namespace App\Controllers;
use App\Models\UserModel;

class Auth extends BaseController
{
    public function register()
    {
        if (session()->has('user_id')) {
            return redirect()->to(site_url('/'));
        }
        return view('auth/register', ['title' => 'Register', 'errors' => [], 'username' => '']);
    }

    public function createAccount()
    {
        if (session()->has('user_id')) {
            return redirect()->to(site_url('/'));
        }
        $data = $this->request->getPost();
        $rules = [
            'username' => 'required|alpha_numeric|min_length[3]|max_length[50]|is_unique[users.username]',
            'password' => 'required|min_length[8]|max_length[72]',
            'confirm_password' => 'required|matches[password]',
        ];
        if (!$this->validateData($data, $rules)) {
            return view('auth/register', [
                'title' => 'Register', 'errors' => $this->validator->getErrors(),
                'username' => is_string($data['username'] ?? null) ? $data['username'] : '',
            ]);
        }
        try {
            $created = (new UserModel())->insert([
                'username' => $data['username'],
                'password_hash' => password_hash($data['password'], PASSWORD_DEFAULT),
            ]);
        } catch (\CodeIgniter\Database\Exceptions\DatabaseException $exception) {
            $created = false;
        }
        if (!$created) {
            return view('auth/register', [
                'title' => 'Register', 'username' => $data['username'],
                'errors' => ['Unable to create the account. Try another username.'],
            ]);
        }
        return redirect()->to(site_url('login'))->with('success', 'Account created. You can now log in.');
    }

    public function login()
    {
        if (session()->has('user_id')) {
            return redirect()->to(site_url('/'));
        }
        return view('auth/login', ['title' => 'Login']);
    }

    public function authenticate()
    {
        if (!$this->validateData($this->request->getPost(), [
            'username' => 'required|max_length[50]',
            'password' => 'required|max_length[200]',
        ])) {
            return redirect()->to(site_url('login'))->with('error', 'Please enter a username and password.');
        }

        // Limit repeated login attempts for the same client.
        $key = 'login-' . sha1($this->request->getIPAddress());
        if (!service('throttler')->check($key, 10, 60)) {
            return redirect()->to(site_url('login'))->with('error', 'Please wait a minute before trying again.');
        }
        $user = (new UserModel())->where('username', $this->request->getPost('username'))->first();
        if (!$user || !password_verify($this->request->getPost('password'), $user['password_hash'])) {
            return redirect()->to(site_url('login'))->with('error', 'Incorrect username or password.');
        }
        session()->regenerate(true);
        session()->set(['user_id' => $user['id'], 'username' => $user['username']]);
        return redirect()->to(site_url('/'));
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to(site_url('login'));
    }
}
