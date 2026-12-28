<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models;

use AlibabaCloud\Dara\Model;

class ListAvailableRegionsForSyntheticsRequest extends Model
{
    /**
     * @var string
     */
    public $relatedService;
    protected $_name = [
        'relatedService' => 'relatedService',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->relatedService) {
            $res['relatedService'] = $this->relatedService;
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
        if (isset($map['relatedService'])) {
            $model->relatedService = $map['relatedService'];
        }

        return $model;
    }
}
