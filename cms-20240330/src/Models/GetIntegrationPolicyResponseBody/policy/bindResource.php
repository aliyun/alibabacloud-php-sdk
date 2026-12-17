<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models\GetIntegrationPolicyResponseBody\policy;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetIntegrationPolicyResponseBody\policy\bindResource\apiServerAccess;

class bindResource extends Model
{
    /**
     * @var apiServerAccess
     */
    public $apiServerAccess;

    /**
     * @var string
     */
    public $clusterId;

    /**
     * @var string
     */
    public $clusterType;

    /**
     * @var string
     */
    public $entityUserId;

    /**
     * @var string
     */
    public $vpcCidr;

    /**
     * @var string
     */
    public $vpcId;
    protected $_name = [
        'apiServerAccess' => 'apiServerAccess',
        'clusterId' => 'clusterId',
        'clusterType' => 'clusterType',
        'entityUserId' => 'entityUserId',
        'vpcCidr' => 'vpcCidr',
        'vpcId' => 'vpcId',
    ];

    public function validate()
    {
        if (null !== $this->apiServerAccess) {
            $this->apiServerAccess->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->apiServerAccess) {
            $res['apiServerAccess'] = null !== $this->apiServerAccess ? $this->apiServerAccess->toArray($noStream) : $this->apiServerAccess;
        }

        if (null !== $this->clusterId) {
            $res['clusterId'] = $this->clusterId;
        }

        if (null !== $this->clusterType) {
            $res['clusterType'] = $this->clusterType;
        }

        if (null !== $this->entityUserId) {
            $res['entityUserId'] = $this->entityUserId;
        }

        if (null !== $this->vpcCidr) {
            $res['vpcCidr'] = $this->vpcCidr;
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
        if (isset($map['apiServerAccess'])) {
            $model->apiServerAccess = apiServerAccess::fromMap($map['apiServerAccess']);
        }

        if (isset($map['clusterId'])) {
            $model->clusterId = $map['clusterId'];
        }

        if (isset($map['clusterType'])) {
            $model->clusterType = $map['clusterType'];
        }

        if (isset($map['entityUserId'])) {
            $model->entityUserId = $map['entityUserId'];
        }

        if (isset($map['vpcCidr'])) {
            $model->vpcCidr = $map['vpcCidr'];
        }

        if (isset($map['vpcId'])) {
            $model->vpcId = $map['vpcId'];
        }

        return $model;
    }
}
