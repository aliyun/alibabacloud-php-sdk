<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Health\V20261215\Models\GetIncidentApiGrayStatusResponseBody;

use AlibabaCloud\Dara\Model;

class data extends Model
{
    /**
     * @var bool
     */
    public $openApiEnabled;

    /**
     * @var string
     */
    public $uid;
    protected $_name = [
        'openApiEnabled' => 'OpenApiEnabled',
        'uid' => 'Uid',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->openApiEnabled) {
            $res['OpenApiEnabled'] = $this->openApiEnabled;
        }

        if (null !== $this->uid) {
            $res['Uid'] = $this->uid;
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
        if (isset($map['OpenApiEnabled'])) {
            $model->openApiEnabled = $map['OpenApiEnabled'];
        }

        if (isset($map['Uid'])) {
            $model->uid = $map['Uid'];
        }

        return $model;
    }
}
