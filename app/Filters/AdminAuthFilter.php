<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Ensures only authenticated administrators can access /admin/* routes.
 * Customer sessions are explicitly isolated and cannot satisfy this filter.
 */
class AdminAuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();

        if (! $session->get('admin_logged_in') || ! $session->get('admin_id')) {
            if ($request->isAJAX()) {
                return service('response')
                    ->setStatusCode(401)
                    ->setJSON(['success' => false, 'message' => 'Admin session expired. Please sign in again.']);
            }

            $session->set('admin_redirect_url', current_url());

            return redirect()->to('/admin/login')->with('error', 'Please sign in to access the admin dashboard.');
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Prevent caching of sensitive admin pages
        $response->setHeader('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
    }
}
