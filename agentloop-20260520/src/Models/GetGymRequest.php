<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AgentLoop\V20260520\Models;

use AlibabaCloud\Dara\Model;

class GetGymRequest extends Model
{
    /**
     * @var bool
     */
    public $includeAssets;
    protected $_name = [
        'includeAssets' => 'includeAssets',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->includeAssets) {
            $res['includeAssets'] = $this->includeAssets;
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
        if (isset($map['includeAssets'])) {
            $model->includeAssets = $map['includeAssets'];
        }

        return $model;
    }
}
