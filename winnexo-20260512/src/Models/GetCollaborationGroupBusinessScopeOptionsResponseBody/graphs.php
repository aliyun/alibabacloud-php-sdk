<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WinNexo\V20260512\Models\GetCollaborationGroupBusinessScopeOptionsResponseBody;

use AlibabaCloud\Dara\Model;

class graphs extends Model
{
    /**
     * @var string
     */
    public $displayName;

    /**
     * @var string
     */
    public $graphName;
    protected $_name = [
        'displayName' => 'displayName',
        'graphName' => 'graphName',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->displayName) {
            $res['displayName'] = $this->displayName;
        }

        if (null !== $this->graphName) {
            $res['graphName'] = $this->graphName;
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
        if (isset($map['displayName'])) {
            $model->displayName = $map['displayName'];
        }

        if (isset($map['graphName'])) {
            $model->graphName = $map['graphName'];
        }

        return $model;
    }
}
