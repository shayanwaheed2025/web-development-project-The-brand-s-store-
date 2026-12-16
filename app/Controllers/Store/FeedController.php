<?php

namespace App\Controllers\Store;

use App\Controllers\BaseController;
use App\Services\XmlFeedService;

class FeedController extends BaseController
{
    public function sitemap()
    {
        $xml = (new XmlFeedService())->buildSitemapXml();

        return $this->response
            ->setContentType('application/xml; charset=utf-8')
            ->setBody($xml);
    }

    public function products()
    {
        $xml = (new XmlFeedService())->buildProductFeedXml();

        return $this->response
            ->setContentType('application/xml; charset=utf-8')
            ->setBody($xml);
    }
}
