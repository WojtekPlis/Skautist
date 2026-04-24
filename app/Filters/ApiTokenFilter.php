<?php

namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;
use App\Models\UserModel;

class ApiTokenFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $token = $request->getHeaderLine('X-Api-Token');
        
        if (empty($token)) {
            return service('response')
                ->setJSON(['error' => 'Missing API token'])
                ->setStatusCode(401);
        }

        $userModel = new UserModel();
        $user = $userModel->where('api_token', $token)->first();

        if (!$user) {
            return service('response')
                ->setJSON(['error' => 'Invalid API token'])
                ->setStatusCode(403);
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // nic nie robimy
    }
}