<?php

namespace App\Controllers\Admin;

use App\Models\CouponModel;
use App\Models\PromotionModel;

class PromotionController extends BaseAdminController
{
    public function index(): string
    {
        return $this->render('admin/promotions/index', [
            'pageTitle'  => 'Promotions & Coupons — Admin',
            'activeMenu' => 'promotions',
            'promotions' => (new PromotionModel())->orderBy('sort_order', 'ASC')->orderBy('id', 'DESC')->findAll(),
            'coupons'    => (new CouponModel())->orderBy('id', 'DESC')->findAll(),
        ]);
    }

    public function saveBanner()
    {
        $id    = (int) ($this->request->getPost('id') ?? 0);
        $rules = [
            'title'               => 'required|min_length[3]|max_length[180]',
            'cta_text'            => 'required|max_length[60]',
            'cta_url'             => 'required|max_length[255]',
            'placement'           => 'required|in_list[hero,clearance_sale,mid_page]',
            'discount_percentage' => 'permit_empty|decimal',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $model = new PromotionModel();
        $data  = [
            'title'               => trim((string) $this->request->getPost('title')),
            'subtitle'            => trim((string) $this->request->getPost('subtitle')) ?: null,
            'badge_text'          => trim((string) $this->request->getPost('badge_text')) ?: null,
            'cta_text'            => trim((string) $this->request->getPost('cta_text')),
            'cta_url'             => trim((string) $this->request->getPost('cta_url')),
            'placement'           => $this->request->getPost('placement'),
            'discount_percentage' => (float) ($this->request->getPost('discount_percentage') ?: 0),
            'starts_at'           => $this->request->getPost('starts_at') ? date('Y-m-d H:i:s', strtotime((string) $this->request->getPost('starts_at'))) : null,
            'ends_at'             => $this->request->getPost('ends_at') ? date('Y-m-d H:i:s', strtotime((string) $this->request->getPost('ends_at'))) : null,
            'is_active'           => $this->request->getPost('is_active') ? 1 : 0,
            'sort_order'          => (int) ($this->request->getPost('sort_order') ?: 0),
        ];

        $file = $this->request->getFile('banner_image');
        if ($file && $file->getError() !== UPLOAD_ERR_NO_FILE) {
            $mime = $file->getMimeType();
            if (! $file->isValid() || ! in_array($mime, ['image/jpeg', 'image/png', 'image/webp'], true) || @getimagesize($file->getTempName()) === false) {
                return redirect()->back()->with('error', 'Banner image must be a valid JPG, PNG, or WEBP file.');
            }
            $dir = FCPATH . 'uploads' . DIRECTORY_SEPARATOR . 'banners';
            if (! is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $name = $file->getRandomName();
            $file->move($dir, $name);
            $data['banner_image'] = 'uploads/banners/' . $name;
        }

        if ($id > 0) {
            $model->update($id, $data);
            $msg = 'Promotional banner updated.';
        } else {
            $model->insert($data);
            $msg = 'Promotional banner created.';
        }

        return redirect()->to('/admin/promotions')->with('success', $msg);
    }

    public function deleteBanner(int $id)
    {
        (new PromotionModel())->delete($id);

        return redirect()->to('/admin/promotions')->with('success', 'Promotional banner deleted.');
    }

    public function saveCoupon()
    {
        $id    = (int) ($this->request->getPost('id') ?? 0);
        $rules = [
            'code'           => 'required|min_length[3]|max_length[60]',
            'discount_type'  => 'required|in_list[percentage,fixed]',
            'discount_value' => 'required|decimal|greater_than[0]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $model = new CouponModel();
        $code  = strtoupper(trim((string) $this->request->getPost('code')));
        $dup   = $model->where('code', $code)->where('id !=', $id)->first();
        if ($dup) {
            return redirect()->back()->with('error', 'Coupon code already exists.');
        }

        $data = [
            'code'                => $code,
            'description'         => trim((string) $this->request->getPost('description')) ?: null,
            'discount_type'       => $this->request->getPost('discount_type'),
            'discount_value'      => (float) $this->request->getPost('discount_value'),
            'min_order_amount'    => (float) ($this->request->getPost('min_order_amount') ?: 0),
            'max_discount_amount' => $this->request->getPost('max_discount_amount') !== '' ? (float) $this->request->getPost('max_discount_amount') : null,
            'usage_limit'         => $this->request->getPost('usage_limit') !== '' ? (int) $this->request->getPost('usage_limit') : null,
            'starts_at'           => $this->request->getPost('starts_at') ? date('Y-m-d H:i:s', strtotime((string) $this->request->getPost('starts_at'))) : null,
            'ends_at'             => $this->request->getPost('ends_at') ? date('Y-m-d H:i:s', strtotime((string) $this->request->getPost('ends_at'))) : null,
            'is_active'           => $this->request->getPost('is_active') ? 1 : 0,
        ];

        if ($id > 0) {
            $model->update($id, $data);
            $msg = "Coupon {$code} updated.";
        } else {
            $model->insert($data);
            $msg = "Coupon {$code} created.";
        }

        return redirect()->to('/admin/promotions')->with('success', $msg);
    }

    public function deleteCoupon(int $id)
    {
        (new CouponModel())->delete($id);

        return redirect()->to('/admin/promotions')->with('success', 'Coupon deleted.');
    }
}
