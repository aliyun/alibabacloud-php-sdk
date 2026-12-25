<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dmsdg\V20230914\Models\ListDatabaseAccessPointResponseBody;

use AlibabaCloud\Dara\Model;

class dbInstanceAccessPointList extends Model
{
    /**
     * @var string
     */
    public $accessAddr;

    /**
     * @var int
     */
    public $accessPort;

    /**
     * @var string
     */
    public $dbInstanceId;

    /**
     * @var int
     */
    public $gmtCreate;

    /**
     * @var int
     */
    public $gmtModified;

    /**
     * @var string
     */
    public $routerId;

    /**
     * @var string
     */
    public $vpcAzoneId;

    /**
     * @var string
     */
    public $vpcId;

    /**
     * @var string
     */
    public $vswitchId;
    protected $_name = [
        'accessAddr' => 'AccessAddr',
        'accessPort' => 'AccessPort',
        'dbInstanceId' => 'DbInstanceId',
        'gmtCreate' => 'GmtCreate',
        'gmtModified' => 'GmtModified',
        'routerId' => 'RouterId',
        'vpcAzoneId' => 'VpcAzoneId',
        'vpcId' => 'VpcId',
        'vswitchId' => 'VswitchId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->accessAddr) {
            $res['AccessAddr'] = $this->accessAddr;
        }

        if (null !== $this->accessPort) {
            $res['AccessPort'] = $this->accessPort;
        }

        if (null !== $this->dbInstanceId) {
            $res['DbInstanceId'] = $this->dbInstanceId;
        }

        if (null !== $this->gmtCreate) {
            $res['GmtCreate'] = $this->gmtCreate;
        }

        if (null !== $this->gmtModified) {
            $res['GmtModified'] = $this->gmtModified;
        }

        if (null !== $this->routerId) {
            $res['RouterId'] = $this->routerId;
        }

        if (null !== $this->vpcAzoneId) {
            $res['VpcAzoneId'] = $this->vpcAzoneId;
        }

        if (null !== $this->vpcId) {
            $res['VpcId'] = $this->vpcId;
        }

        if (null !== $this->vswitchId) {
            $res['VswitchId'] = $this->vswitchId;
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
        if (isset($map['AccessAddr'])) {
            $model->accessAddr = $map['AccessAddr'];
        }

        if (isset($map['AccessPort'])) {
            $model->accessPort = $map['AccessPort'];
        }

        if (isset($map['DbInstanceId'])) {
            $model->dbInstanceId = $map['DbInstanceId'];
        }

        if (isset($map['GmtCreate'])) {
            $model->gmtCreate = $map['GmtCreate'];
        }

        if (isset($map['GmtModified'])) {
            $model->gmtModified = $map['GmtModified'];
        }

        if (isset($map['RouterId'])) {
            $model->routerId = $map['RouterId'];
        }

        if (isset($map['VpcAzoneId'])) {
            $model->vpcAzoneId = $map['VpcAzoneId'];
        }

        if (isset($map['VpcId'])) {
            $model->vpcId = $map['VpcId'];
        }

        if (isset($map['VswitchId'])) {
            $model->vswitchId = $map['VswitchId'];
        }

        return $model;
    }
}
