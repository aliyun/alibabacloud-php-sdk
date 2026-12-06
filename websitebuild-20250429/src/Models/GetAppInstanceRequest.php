<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WebsiteBuild\V20250429\Models;

use AlibabaCloud\Dara\Model;

class GetAppInstanceRequest extends Model
{
    /**
     * @var string
     */
    public $bizId;

    /**
     * @var bool
     */
    public $includeInstanceLoginUrl;
    protected $_name = [
        'bizId' => 'BizId',
        'includeInstanceLoginUrl' => 'IncludeInstanceLoginUrl',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->bizId) {
            $res['BizId'] = $this->bizId;
        }

        if (null !== $this->includeInstanceLoginUrl) {
            $res['IncludeInstanceLoginUrl'] = $this->includeInstanceLoginUrl;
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
        if (isset($map['BizId'])) {
            $model->bizId = $map['BizId'];
        }

        if (isset($map['IncludeInstanceLoginUrl'])) {
            $model->includeInstanceLoginUrl = $map['IncludeInstanceLoginUrl'];
        }

        return $model;
    }
}
