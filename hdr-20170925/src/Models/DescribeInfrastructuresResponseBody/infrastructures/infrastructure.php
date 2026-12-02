<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Hdr\V20170925\Models\DescribeInfrastructuresResponseBody\infrastructures;

use AlibabaCloud\Dara\Model;

class infrastructure extends Model
{
    /**
     * @var string
     */
    public $errno;

    /**
     * @var string
     */
    public $infrastructureId;

    /**
     * @var string
     */
    public $ipAddress;

    /**
     * @var string
     */
    public $name;

    /**
     * @var string
     */
    public $status;

    /**
     * @var string
     */
    public $type;
    protected $_name = [
        'errno' => 'Errno',
        'infrastructureId' => 'InfrastructureId',
        'ipAddress' => 'IpAddress',
        'name' => 'Name',
        'status' => 'Status',
        'type' => 'Type',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->errno) {
            $res['Errno'] = $this->errno;
        }

        if (null !== $this->infrastructureId) {
            $res['InfrastructureId'] = $this->infrastructureId;
        }

        if (null !== $this->ipAddress) {
            $res['IpAddress'] = $this->ipAddress;
        }

        if (null !== $this->name) {
            $res['Name'] = $this->name;
        }

        if (null !== $this->status) {
            $res['Status'] = $this->status;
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
        if (isset($map['Errno'])) {
            $model->errno = $map['Errno'];
        }

        if (isset($map['InfrastructureId'])) {
            $model->infrastructureId = $map['InfrastructureId'];
        }

        if (isset($map['IpAddress'])) {
            $model->ipAddress = $map['IpAddress'];
        }

        if (isset($map['Name'])) {
            $model->name = $map['Name'];
        }

        if (isset($map['Status'])) {
            $model->status = $map['Status'];
        }

        if (isset($map['Type'])) {
            $model->type = $map['Type'];
        }

        return $model;
    }
}
