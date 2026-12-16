<?php

namespace App\Controllers\Store;

use App\Models\ComplaintModel;
use App\Models\ComplaintResponseModel;
use App\Models\ContactMessageModel;

class SupportController extends BaseStoreController
{
    public function contact(): string
    {
        return $this->render('store/support/contact', [
            'pageTitle' => 'Contact Us — ' . $this->brand->name,
        ]);
    }

    public function submitContact()
    {
        $rules = [
            'name'    => 'required|min_length[2]|max_length[120]',
            'email'   => 'required|valid_email|max_length[191]',
            'subject' => 'required|min_length[3]|max_length[180]',
            'message' => 'required|min_length[10]|max_length[3000]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        (new ContactMessageModel())->insert([
            'name'       => trim((string) $this->request->getPost('name')),
            'email'      => strtolower(trim((string) $this->request->getPost('email'))),
            'subject'    => trim((string) $this->request->getPost('subject')),
            'message'    => trim((string) $this->request->getPost('message')),
            'is_read'    => 0,
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to('/contact')->with('success', 'Thank you for reaching out. Our concierge team will respond shortly.');
    }

    public function faq(): string
    {
        $faqs = [
            [
                'q' => 'What payment methods do you currently accept?',
                'a' => 'We currently offer Cash on Delivery (COD) nationwide so you can pay in person upon receiving your parcel. Online card & wallet checkout will be introduced soon.',
            ],
            [
                'q' => 'How much is shipping and how do I qualify for free delivery?',
                'a' => 'Standard courier delivery is ' . $this->brand->formatPrice($this->brand->shippingFee) . ', and orders over ' . $this->brand->formatPrice($this->brand->freeShippingThreshold) . ' qualify automatically for complimentary shipping.',
            ],
            [
                'q' => 'How can I track my order status?',
                'a' => 'Sign in to your Customer Account and open the Orders tab to see live status updates (Pending, Confirmed, Processing, Shipped, Delivered).',
            ],
            [
                'q' => 'What is your return and size exchange policy?',
                'a' => 'Unworn garments with original tags may be exchanged or returned within 14 days of delivery. You can submit an exchange or sizing request directly from our Complaints & Support portal.',
            ],
            [
                'q' => 'How do verified product reviews work?',
                'a' => 'Only customers whose orders have been marked as Delivered can submit a verified review for the items they purchased, ensuring authentic feedback on fit and fabric quality.',
            ],
        ];

        return $this->render('store/support/faq', [
            'pageTitle' => 'Frequently Asked Questions — ' . $this->brand->name,
            'faqs'      => $faqs,
        ]);
    }

    public function complaints(): string
    {
        $session      = session();
        $lookupTicket = trim((string) ($this->request->getGet('ticket') ?? ''));
        $lookupEmail  = strtolower(trim((string) ($this->request->getGet('email') ?? '')));

        $trackedComplaint = null;
        $responses        = [];
        $complaintModel   = new ComplaintModel();

        if ($lookupTicket !== '' && $lookupEmail !== '') {
            $trackedComplaint = $complaintModel
                ->where('ticket_number', $lookupTicket)
                ->where('contact_email', $lookupEmail)
                ->first();
            if ($trackedComplaint) {
                $responses = (new ComplaintResponseModel())->forComplaint((int) $trackedComplaint['id']);
            }
        }

        $myComplaints = [];
        if ($session->get('customer_logged_in')) {
            $myComplaints = $complaintModel
                ->where('customer_id', (int) $session->get('customer_id'))
                ->orderBy('created_at', 'DESC')
                ->findAll();
        }

        return $this->render('store/support/complaints', [
            'pageTitle'        => 'Customer Complaints & Support — ' . $this->brand->name,
            'trackedComplaint' => $trackedComplaint,
            'responses'        => $responses,
            'myComplaints'     => $myComplaints,
            'lookupTicket'     => $lookupTicket,
            'lookupEmail'      => $lookupEmail,
        ]);
    }

    public function submitComplaint()
    {
        $rules = [
            'category'      => 'required|max_length[80]',
            'order_number'  => 'permit_empty|max_length[40]',
            'contact_name'  => 'required|min_length[2]|max_length[120]',
            'contact_email' => 'required|valid_email|max_length[191]',
            'contact_phone' => 'required|min_length[7]|max_length[30]',
            'description'   => 'required|min_length[10]|max_length[3000]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $session      = session();
        $ticketNumber = 'CMP-' . date('Y') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 5));
        $email        = strtolower(trim((string) $this->request->getPost('contact_email')));

        (new ComplaintModel())->insert([
            'ticket_number' => $ticketNumber,
            'customer_id'   => $session->get('customer_logged_in') ? (int) $session->get('customer_id') : null,
            'order_number'  => trim((string) $this->request->getPost('order_number')) ?: null,
            'category'      => trim((string) $this->request->getPost('category')),
            'contact_name'  => trim((string) $this->request->getPost('contact_name')),
            'contact_email' => $email,
            'contact_phone' => trim((string) $this->request->getPost('contact_phone')),
            'description'   => trim((string) $this->request->getPost('description')),
            'status'        => 'Open',
        ]);

        return redirect()->to('/complaints?ticket=' . urlencode($ticketNumber) . '&email=' . urlencode($email))
            ->with('success', "Complaint registered under ticket {$ticketNumber}. Save this number to track updates.");
    }
}
