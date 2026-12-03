<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\ATS\V20261111\Models\GetSessionRunEventStreamResponseBody\event\snapshot\pendingInterrupt;

use AlibabaCloud\Dara\Model;

class businessTaskRef extends Model
{
    /**
     * @var string
     */
    public $id;

    /**
     * @var int
     */
    public $planRevision;

    /**
     * @var string
     */
    public $type;
    protected $_name = [
        'id' => 'Id',
        'planRevision' => 'PlanRevision',
        'type' => 'Type',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->id) {
            $res['Id'] = $this->id;
        }

        if (null !== $this->planRevision) {
            $res['PlanRevision'] = $this->planRevision;
        }

        if (null !== $this->type) {
            $res['Type'] = $this->type;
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
        if (isset($map['Id'])) {
            $model->id = $map['Id'];
        }

        if (isset($map['PlanRevision'])) {
            $model->planRevision = $map['PlanRevision'];
        }

        if (isset($map['Type'])) {
            $model->type = $map['Type'];
        }

        return $model;
    }
}
