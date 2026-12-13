<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeDBInstanceAttributeResponseBody\DBInstance;

use AlibabaCloud\Dara\Model;

class serverlessSummary extends Model
{
    /**
     * @var int
     */
    public $configVersion;

    /**
     * @var string
     */
    public $currentObservedAt;

    /**
     * @var float
     */
    public $currentPcu;

    /**
     * @var float
     */
    public $dnBaselinePcu;

    /**
     * @var float
     */
    public $dnMaxPcu;

    /**
     * @var string
     */
    public $serverlessMode;

    /**
     * @var string
     */
    public $serverlessType;

    /**
     * @var string
     */
    public $status;
    protected $_name = [
        'configVersion' => 'ConfigVersion',
        'currentObservedAt' => 'CurrentObservedAt',
        'currentPcu' => 'CurrentPcu',
        'dnBaselinePcu' => 'DnBaselinePcu',
        'dnMaxPcu' => 'DnMaxPcu',
        'serverlessMode' => 'ServerlessMode',
        'serverlessType' => 'ServerlessType',
        'status' => 'Status',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->configVersion) {
            $res['ConfigVersion'] = $this->configVersion;
        }

        if (null !== $this->currentObservedAt) {
            $res['CurrentObservedAt'] = $this->currentObservedAt;
        }

        if (null !== $this->currentPcu) {
            $res['CurrentPcu'] = $this->currentPcu;
        }

        if (null !== $this->dnBaselinePcu) {
            $res['DnBaselinePcu'] = $this->dnBaselinePcu;
        }

        if (null !== $this->dnMaxPcu) {
            $res['DnMaxPcu'] = $this->dnMaxPcu;
        }

        if (null !== $this->serverlessMode) {
            $res['ServerlessMode'] = $this->serverlessMode;
        }

        if (null !== $this->serverlessType) {
            $res['ServerlessType'] = $this->serverlessType;
        }

        if (null !== $this->status) {
            $res['Status'] = $this->status;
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
        if (isset($map['ConfigVersion'])) {
            $model->configVersion = $map['ConfigVersion'];
        }

        if (isset($map['CurrentObservedAt'])) {
            $model->currentObservedAt = $map['CurrentObservedAt'];
        }

        if (isset($map['CurrentPcu'])) {
            $model->currentPcu = $map['CurrentPcu'];
        }

        if (isset($map['DnBaselinePcu'])) {
            $model->dnBaselinePcu = $map['DnBaselinePcu'];
        }

        if (isset($map['DnMaxPcu'])) {
            $model->dnMaxPcu = $map['DnMaxPcu'];
        }

        if (isset($map['ServerlessMode'])) {
            $model->serverlessMode = $map['ServerlessMode'];
        }

        if (isset($map['ServerlessType'])) {
            $model->serverlessType = $map['ServerlessType'];
        }

        if (isset($map['Status'])) {
            $model->status = $map['Status'];
        }

        return $model;
    }
}
