<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\MaxCompute\V20220104\Models;

use AlibabaCloud\Dara\Model;

class DataDisasterRecoveriesAzStatusDetailValue extends Model
{
    /**
     * @var string
     */
    public $storageAzStatus;

    /**
     * @var string
     */
    public $computeAzStatus;
    protected $_name = [
        'storageAzStatus' => 'storageAzStatus',
        'computeAzStatus' => 'computeAzStatus',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->storageAzStatus) {
            $res['storageAzStatus'] = $this->storageAzStatus;
        }

        if (null !== $this->computeAzStatus) {
            $res['computeAzStatus'] = $this->computeAzStatus;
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
        if (isset($map['storageAzStatus'])) {
            $model->storageAzStatus = $map['storageAzStatus'];
        }

        if (isset($map['computeAzStatus'])) {
            $model->computeAzStatus = $map['computeAzStatus'];
        }

        return $model;
    }
}
