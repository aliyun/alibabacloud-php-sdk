<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Csas\V20230120\Models\ListPrivateAccessApplicationsResponseBody\applications;

use AlibabaCloud\Dara\Model;

class portalDisplay extends Model
{
    /**
     * @var bool
     */
    public $client;

    /**
     * @var bool
     */
    public $mobile;

    /**
     * @var bool
     */
    public $web;
    protected $_name = [
        'client' => 'Client',
        'mobile' => 'Mobile',
        'web' => 'Web',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->client) {
            $res['Client'] = $this->client;
        }

        if (null !== $this->mobile) {
            $res['Mobile'] = $this->mobile;
        }

        if (null !== $this->web) {
            $res['Web'] = $this->web;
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
        if (isset($map['Client'])) {
            $model->client = $map['Client'];
        }

        if (isset($map['Mobile'])) {
            $model->mobile = $map['Mobile'];
        }

        if (isset($map['Web'])) {
            $model->web = $map['Web'];
        }

        return $model;
    }
}
