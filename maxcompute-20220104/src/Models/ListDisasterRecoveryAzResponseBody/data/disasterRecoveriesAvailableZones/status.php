<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListDisasterRecoveryAzResponseBody\data\disasterRecoveriesAvailableZones;

use AlibabaCloud\Dara\Model;

class status extends Model
{
    /**
     * @var string
     */
    public $computeAzStatus;

    /**
     * @var string
     */
    public $storageAzStatus;
    protected $_name = [
        'computeAzStatus' => 'computeAzStatus',
        'storageAzStatus' => 'storageAzStatus',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->computeAzStatus) {
            $res['computeAzStatus'] = $this->computeAzStatus;
        }

        if (null !== $this->storageAzStatus) {
            $res['storageAzStatus'] = $this->storageAzStatus;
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
        if (isset($map['computeAzStatus'])) {
            $model->computeAzStatus = $map['computeAzStatus'];
        }

        if (isset($map['storageAzStatus'])) {
            $model->storageAzStatus = $map['storageAzStatus'];
        }

        return $model;
    }
}
