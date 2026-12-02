<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Smc\V20190601\Models\DescribeReplicationJobsResponseBody\replicationJobs\replicationJob\launchCheckInstances;

use AlibabaCloud\Dara\Model;

class launchCheckInstance extends Model
{
    /**
     * @var string
     */
    public $checkInstanceId;

    /**
     * @var string
     */
    public $checkStatus;

    /**
     * @var string
     */
    public $checkTime;

    /**
     * @var string
     */
    public $errorInfo;
    protected $_name = [
        'checkInstanceId' => 'CheckInstanceId',
        'checkStatus' => 'CheckStatus',
        'checkTime' => 'CheckTime',
        'errorInfo' => 'ErrorInfo',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->checkInstanceId) {
            $res['CheckInstanceId'] = $this->checkInstanceId;
        }

        if (null !== $this->checkStatus) {
            $res['CheckStatus'] = $this->checkStatus;
        }

        if (null !== $this->checkTime) {
            $res['CheckTime'] = $this->checkTime;
        }

        if (null !== $this->errorInfo) {
            $res['ErrorInfo'] = $this->errorInfo;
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
        if (isset($map['CheckInstanceId'])) {
            $model->checkInstanceId = $map['CheckInstanceId'];
        }

        if (isset($map['CheckStatus'])) {
            $model->checkStatus = $map['CheckStatus'];
        }

        if (isset($map['CheckTime'])) {
            $model->checkTime = $map['CheckTime'];
        }

        if (isset($map['ErrorInfo'])) {
            $model->errorInfo = $map['ErrorInfo'];
        }

        return $model;
    }
}
