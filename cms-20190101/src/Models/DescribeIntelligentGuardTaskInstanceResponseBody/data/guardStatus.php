<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20190101\Models\DescribeIntelligentGuardTaskInstanceResponseBody\data;

use AlibabaCloud\Dara\Model;

class guardStatus extends Model
{
    /**
     * @var string
     */
    public $guardType;

    /**
     * @var string
     */
    public $jobId;

    /**
     * @var string
     */
    public $status;
    protected $_name = [
        'guardType' => 'GuardType',
        'jobId' => 'JobId',
        'status' => 'Status',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->guardType) {
            $res['GuardType'] = $this->guardType;
        }

        if (null !== $this->jobId) {
            $res['JobId'] = $this->jobId;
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
        if (isset($map['GuardType'])) {
            $model->guardType = $map['GuardType'];
        }

        if (isset($map['JobId'])) {
            $model->jobId = $map['JobId'];
        }

        if (isset($map['Status'])) {
            $model->status = $map['Status'];
        }

        return $model;
    }
}
