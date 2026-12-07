<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Wyota\V20210420\Models\CheckTenantCustomDomainResponseBody;

use AlibabaCloud\Dara\Model;

class data extends Model
{
    /**
     * @var bool
     */
    public $enabledCustomDomain;
    protected $_name = [
        'enabledCustomDomain' => 'EnabledCustomDomain',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->enabledCustomDomain) {
            $res['EnabledCustomDomain'] = $this->enabledCustomDomain;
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
        if (isset($map['EnabledCustomDomain'])) {
            $model->enabledCustomDomain = $map['EnabledCustomDomain'];
        }

        return $model;
    }
}
