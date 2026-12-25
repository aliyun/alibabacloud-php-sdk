<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models\ListPrometheusClustersResponseBody;

use AlibabaCloud\Dara\Model;

class prometheusClusters extends Model
{
    /**
     * @var string
     */
    public $createTime;

    /**
     * @var string
     */
    public $etlVersion;

    /**
     * @var string
     */
    public $paymentType;

    /**
     * @var string
     */
    public $prometheusClusterName;

    /**
     * @var string
     */
    public $regionId;

    /**
     * @var int
     */
    public $replicas;

    /**
     * @var string
     */
    public $userId;
    protected $_name = [
        'createTime' => 'createTime',
        'etlVersion' => 'etlVersion',
        'paymentType' => 'paymentType',
        'prometheusClusterName' => 'prometheusClusterName',
        'regionId' => 'regionId',
        'replicas' => 'replicas',
        'userId' => 'userId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->createTime) {
            $res['createTime'] = $this->createTime;
        }

        if (null !== $this->etlVersion) {
            $res['etlVersion'] = $this->etlVersion;
        }

        if (null !== $this->paymentType) {
            $res['paymentType'] = $this->paymentType;
        }

        if (null !== $this->prometheusClusterName) {
            $res['prometheusClusterName'] = $this->prometheusClusterName;
        }

        if (null !== $this->regionId) {
            $res['regionId'] = $this->regionId;
        }

        if (null !== $this->replicas) {
            $res['replicas'] = $this->replicas;
        }

        if (null !== $this->userId) {
            $res['userId'] = $this->userId;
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
        if (isset($map['createTime'])) {
            $model->createTime = $map['createTime'];
        }

        if (isset($map['etlVersion'])) {
            $model->etlVersion = $map['etlVersion'];
        }

        if (isset($map['paymentType'])) {
            $model->paymentType = $map['paymentType'];
        }

        if (isset($map['prometheusClusterName'])) {
            $model->prometheusClusterName = $map['prometheusClusterName'];
        }

        if (isset($map['regionId'])) {
            $model->regionId = $map['regionId'];
        }

        if (isset($map['replicas'])) {
            $model->replicas = $map['replicas'];
        }

        if (isset($map['userId'])) {
            $model->userId = $map['userId'];
        }

        return $model;
    }
}
