<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListNetworkLinksResponseBody\data;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListNetworkLinksResponseBody\data\networkLinkInfoList\passthroughProperties;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListNetworkLinksResponseBody\data\networkLinkInfoList\reverseaccessProperties;

class networkLinkInfoList extends Model
{
    /**
     * @var int
     */
    public $createTime;

    /**
     * @var string
     */
    public $name;

    /**
     * @var passthroughProperties
     */
    public $passthroughProperties;

    /**
     * @var string
     */
    public $region;

    /**
     * @var reverseaccessProperties
     */
    public $reverseaccessProperties;

    /**
     * @var string
     */
    public $status;

    /**
     * @var string
     */
    public $type;

    /**
     * @var string
     */
    public $vpcId;
    protected $_name = [
        'createTime' => 'createTime',
        'name' => 'name',
        'passthroughProperties' => 'passthroughProperties',
        'region' => 'region',
        'reverseaccessProperties' => 'reverseaccessProperties',
        'status' => 'status',
        'type' => 'type',
        'vpcId' => 'vpcId',
    ];

    public function validate()
    {
        if (null !== $this->passthroughProperties) {
            $this->passthroughProperties->validate();
        }
        if (null !== $this->reverseaccessProperties) {
            $this->reverseaccessProperties->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->createTime) {
            $res['createTime'] = $this->createTime;
        }

        if (null !== $this->name) {
            $res['name'] = $this->name;
        }

        if (null !== $this->passthroughProperties) {
            $res['passthroughProperties'] = null !== $this->passthroughProperties ? $this->passthroughProperties->toArray($noStream) : $this->passthroughProperties;
        }

        if (null !== $this->region) {
            $res['region'] = $this->region;
        }

        if (null !== $this->reverseaccessProperties) {
            $res['reverseaccessProperties'] = null !== $this->reverseaccessProperties ? $this->reverseaccessProperties->toArray($noStream) : $this->reverseaccessProperties;
        }

        if (null !== $this->status) {
            $res['status'] = $this->status;
        }

        if (null !== $this->type) {
            $res['type'] = $this->type;
        }

        if (null !== $this->vpcId) {
            $res['vpcId'] = $this->vpcId;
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

        if (isset($map['name'])) {
            $model->name = $map['name'];
        }

        if (isset($map['passthroughProperties'])) {
            $model->passthroughProperties = passthroughProperties::fromMap($map['passthroughProperties']);
        }

        if (isset($map['region'])) {
            $model->region = $map['region'];
        }

        if (isset($map['reverseaccessProperties'])) {
            $model->reverseaccessProperties = reverseaccessProperties::fromMap($map['reverseaccessProperties']);
        }

        if (isset($map['status'])) {
            $model->status = $map['status'];
        }

        if (isset($map['type'])) {
            $model->type = $map['type'];
        }

        if (isset($map['vpcId'])) {
            $model->vpcId = $map['vpcId'];
        }

        return $model;
    }
}
