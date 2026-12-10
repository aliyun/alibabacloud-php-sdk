<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Rds\V20140815\Models\CreateAuditLogExportRequest;

use AlibabaCloud\Dara\Model;

class orderBy extends Model
{
    /**
     * @var string
     */
    public $direction;

    /**
     * @var string
     */
    public $field;
    protected $_name = [
        'direction' => 'Direction',
        'field' => 'Field',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->direction) {
            $res['Direction'] = $this->direction;
        }

        if (null !== $this->field) {
            $res['Field'] = $this->field;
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
        if (isset($map['Direction'])) {
            $model->direction = $map['Direction'];
        }

        if (isset($map['Field'])) {
            $model->field = $map['Field'];
        }

        return $model;
    }
}
