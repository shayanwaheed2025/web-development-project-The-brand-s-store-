<?php

namespace App\Controllers\Admin;

use App\Models\ComplaintModel;
use App\Models\ComplaintResponseModel;
use App\Models\ContactMessageModel;
use App\Models\ReviewModel;

class EngagementController extends BaseAdminController
{
    public function reviews(): string
    {
        $db     = db_connect();
        $status = trim((string) ($this->request->getGet('status') ?? ''));

        $builder = $db->table('reviews r')
            ->select('r.*, p.name AS product_name, p.slug AS product_slug, c.full_name AS customer_name, c.email AS customer_email')
            ->join('products p', 'p.id = r.product_id', 'inner')
            ->join('customers c', 'c.id = r.customer_id', 'inner')
            ->orderBy('r.created_at', 'DESC');

        if ($status !== '') {
            $builder->where('r.status', $status);
        }

        return $this->render('admin/engagement/reviews', [
            'pageTitle'    => 'Review Moderation — Admin',
            'activeMenu'   => 'reviews',
            'reviews'      => $builder->get()->getResultArray(),
            'filterStatus' => $status,
        ]);
    }

    public function updateReviewStatus(int $id)
    {
        $status = (string) $this->request->getPost('status');
        if (! in_array($status, ['pending', 'approved', 'rejected'], true)) {
            return redirect()->back()->with('error', 'Invalid review status.');
        }

        (new ReviewModel())->update($id, ['status' => $status]);

        return redirect()->back()->with('success', "Review marked as {$status}.");
    }

    public function deleteReview(int $id)
    {
        (new ReviewModel())->delete($id);

        return redirect()->back()->with('success', 'Review deleted.');
    }

    public function complaints(): string
    {
        $status  = trim((string) ($this->request->getGet('status') ?? ''));
        $builder = (new ComplaintModel())->orderBy('created_at', 'DESC');
        if ($status !== '') {
            $builder->where('status', $status);
        }

        $complaints    = $builder->findAll();
        $responseModel = new ComplaintResponseModel();
        foreach ($complaints as &$c) {
            $c['responses'] = $responseModel->forComplaint((int) $c['id']);
        }
        unset($c);

        return $this->render('admin/engagement/complaints', [
            'pageTitle'    => 'Customer Complaints — Admin',
            'activeMenu'   => 'complaints',
            'complaints'   => $complaints,
            'filterStatus' => $status,
            'messages'     => (new ContactMessageModel())->orderBy('created_at', 'DESC')->findAll(30),
        ]);
    }

    public function respondComplaint(int $id)
    {
        $complaintModel = new ComplaintModel();
        $complaint      = $complaintModel->find($id);
        if (! $complaint) {
            return redirect()->back()->with('error', 'Complaint ticket not found.');
        }

        $status  = (string) ($this->request->getPost('status') ?? $complaint['status']);
        $message = trim((string) $this->request->getPost('message'));

        if (in_array($status, ['Open', 'In Progress', 'Resolved', 'Closed'], true)) {
            $complaintModel->update($id, ['status' => $status]);
        }

        if ($message !== '') {
            (new ComplaintResponseModel())->insert([
                'complaint_id' => $id,
                'admin_id'     => (int) session()->get('admin_id'),
                'sender_type'  => 'admin',
                'message'      => $message,
                'created_at'   => date('Y-m-d H:i:s'),
            ]);
        }

        return redirect()->back()->with('success', "Complaint {$complaint['ticket_number']} updated.");
    }
}
