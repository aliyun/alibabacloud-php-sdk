<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WebsiteBuild\V20250429\Models;

use AlibabaCloud\Dara\Model;

class SubmitImageGenerationTaskForPartnerRequest extends Model
{
    /**
     * @var string
     */
    public $clientToken;

    /**
     * @var string
     */
    public $items;

    /**
     * @var bool
     */
    public $measure;

    /**
     * @var string
     */
    public $siteId;
    protected $_name = [
        'clientToken' => 'ClientToken',
        'items' => 'Items',
        'measure' => 'Measure',
        'siteId' => 'SiteId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->clientToken) {
            $res['ClientToken'] = $this->clientToken;
        }

        if (null !== $this->items) {
            $res['Items'] = $this->items;
        }

        if (null !== $this->measure) {
            $res['Measure'] = $this->measure;
        }

        if (null !== $this->siteId) {
            $res['SiteId'] = $this->siteId;
        }

        return $res;
    }

    public function toMap($noStream = false)
    {
        return $this->toArray($noStream);
    }

    public static function fromMap($map = [])
    {
        $model = new self();
        if (isset($map['ClientToken'])) {
            $model->clientToken = $map['ClientToken'];
        }

        if (isset($map['Items'])) {
            $model->items = $map['Items'];
        }

        if (isset($map['Measure'])) {
            $model->measure = $map['Measure'];
        }

        if (isset($map['SiteId'])) {
            $model->siteId = $map['SiteId'];
        }

        return $model;
    }
}
