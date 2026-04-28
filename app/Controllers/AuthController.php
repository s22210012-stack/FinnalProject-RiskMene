<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\LogActivityModel;

class AuthController extends BaseController
{
    public function index()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to('/dashboard');
        }
        return view('auth/login');
    }

    public function login()
    {
        $session = session();
        $model = new UserModel();

        $username = $this->request->getVar('username');
        $password = $this->request->getVar('password');

        $user = $model->where('username', $username)->first();

        if ($user && password_verify($password, $user['password'])) {
            $sessionData = [
                'user_id'   => $user['id'],
                'username'  => $user['username'],
                'full_name' => $user['full_name'],
                'role'      => $user['role'],
                'isLoggedIn' => true
            ];
            $session->set($sessionData);

            // Update last login
            $model->update($user['id'], ['last_login' => date('Y-m-d H:i:s')]);

            // Log activity dengan try-catch
            try {
                $logModel = new LogActivityModel();
                $logModel->log(
                    $user['id'],
                    'login',
                    'User logged in successfully',
                    $this->request->getIPAddress(),
                    $this->request->getUserAgent()->getAgentString()
                );
            } catch (\Exception $e) {
                // Jika log gagal, tetap lanjutkan proses login
                log_message('error', 'Login logging failed: ' . $e->getMessage());
            }

            return redirect()->to('/dashboard');
        } else {
            $session->setFlashdata('error', 'Username atau password salah');
            return redirect()->to('/login');
        }
    }

    public function logout()
    {
        $session = session();

        if ($session->get('isLoggedIn')) {
            try {
                $logModel = new LogActivityModel();
                $logModel->log(
                    $session->get('user_id'),
                    'logout',
                    'User logged out',
                    $this->request->getIPAddress(),
                    $this->request->getUserAgent()->getAgentString()
                );
            } catch (\Exception $e) {
                log_message('error', 'Logout logging failed: ' . $e->getMessage());
            }
        }

        $session->destroy();
        return redirect()->to('/login');
    }
}
