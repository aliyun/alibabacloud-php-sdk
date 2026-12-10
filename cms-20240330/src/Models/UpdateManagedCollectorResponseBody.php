<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Cms\V20240330\Models\UpdateManagedCollectorResponseBody\validation;

class UpdateManagedCollectorResponseBody extends Model
{
    /**
     * @var string
     */
    public $collectorId;

    /**
     * @var string
     */
    public $requestId;

    /**
     * @var int
     */
    public $revision;

    /**
     * @var string
     */
    public $status;

    /**
     * @var validation
     */
    public $validation;
    protected $_name = [
        'collectorId' => 'collectorId',
        'requestId' => 'requestId',
        'revision' => 'revision',
        'status' => 'status',
        'validation' => 'validation',
    ];

    public function validate()
    {
        if (null !== $this->validation) {
            $this->validation->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->collectorId) {
            $res['collectorId'] = $this->collectorId;
        }

        if (null !== $this->requestId) {
            $res['requestId'] = $this->requestId;
        }

        if (null !== $this->revision) {
            $res['revision'] = $this->revision;
        }

        if (null !== $this->status) {
            $res['status'] = $this->status;
        }

        if (null !== $this->validation) {
            $res['validation'] = null !== $this->validation ? $this->validation->toArray($noStream) : $this->validation;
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
        if (isset($map['collectorId'])) {
            $model->collectorId = $map['collectorId'];
        }

        if (isset($map['requestId'])) {
            $model->requestId = $map['requestId'];
        }

        if (isset($map['revision'])) {
            $model->revision = $map['revision'];
        }

        if (isset($map['status'])) {
            $model->status = $map['status'];
        }

        if (isset($map['validation'])) {
            $model->validation = validation::fromMap($map['validation']);
        }

        return $model;
    }
}
