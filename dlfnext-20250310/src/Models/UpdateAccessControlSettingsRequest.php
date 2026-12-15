<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\DlfNext\V20250310\Models;

use AlibabaCloud\Dara\Model;

class UpdateAccessControlSettingsRequest extends Model
{
    /**
     * @var bool
     */
    public $catalogVisibilityEnabled;
    protected $_name = [
        'catalogVisibilityEnabled' => 'catalogVisibilityEnabled',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->catalogVisibilityEnabled) {
            $res['catalogVisibilityEnabled'] = $this->catalogVisibilityEnabled;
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
        if (isset($map['catalogVisibilityEnabled'])) {
            $model->catalogVisibilityEnabled = $map['catalogVisibilityEnabled'];
        }

        return $model;
    }
}
