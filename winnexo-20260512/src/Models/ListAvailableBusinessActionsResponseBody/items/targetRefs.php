<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WinNexo\V20260512\Models\ListAvailableBusinessActionsResponseBody\items;

use AlibabaCloud\Dara\Model;

class targetRefs extends Model
{
    /**
     * @var string
     */
    public $graphName;

    /**
     * @var string
     */
    public $objectTypeName;
    protected $_name = [
        'graphName' => 'graphName',
        'objectTypeName' => 'objectTypeName',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->graphName) {
            $res['graphName'] = $this->graphName;
        }

        if (null !== $this->objectTypeName) {
            $res['objectTypeName'] = $this->objectTypeName;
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
        if (isset($map['graphName'])) {
            $model->graphName = $map['graphName'];
        }

        if (isset($map['objectTypeName'])) {
            $model->objectTypeName = $map['objectTypeName'];
        }

        return $model;
    }
}
