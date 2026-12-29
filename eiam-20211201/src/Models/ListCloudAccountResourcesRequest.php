<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Eiam\V20211201\Models;

use AlibabaCloud\Dara\Model;

class ListCloudAccountResourcesRequest extends Model
{
    /**
     * @var string
     */
    public $cloudAccountId;

    /**
     * @var string
     */
    public $cloudAccountResourceEntityType;

    /**
     * @var string[]
     */
    public $cloudAccountResourceIds;

    /**
     * @var string
     */
    public $cloudAccountResourceNameContains;

    /**
     * @var string
     */
    public $cloudAccountResourceNamePrefix;

    /**
     * @var string
     */
    public $instanceId;

    /**
     * @var int
     */
    public $maxResults;

    /**
     * @var string
     */
    public $nextToken;
    protected $_name = [
        'cloudAccountId' => 'CloudAccountId',
        'cloudAccountResourceEntityType' => 'CloudAccountResourceEntityType',
        'cloudAccountResourceIds' => 'CloudAccountResourceIds',
        'cloudAccountResourceNameContains' => 'CloudAccountResourceNameContains',
        'cloudAccountResourceNamePrefix' => 'CloudAccountResourceNamePrefix',
        'instanceId' => 'InstanceId',
        'maxResults' => 'MaxResults',
        'nextToken' => 'NextToken',
    ];

    public function validate()
    {
        if (\is_array($this->cloudAccountResourceIds)) {
            Model::validateArray($this->cloudAccountResourceIds);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->cloudAccountId) {
            $res['CloudAccountId'] = $this->cloudAccountId;
        }

        if (null !== $this->cloudAccountResourceEntityType) {
            $res['CloudAccountResourceEntityType'] = $this->cloudAccountResourceEntityType;
        }

        if (null !== $this->cloudAccountResourceIds) {
            if (\is_array($this->cloudAccountResourceIds)) {
                $res['CloudAccountResourceIds'] = [];
                $n1 = 0;
                foreach ($this->cloudAccountResourceIds as $item1) {
                    $res['CloudAccountResourceIds'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->cloudAccountResourceNameContains) {
            $res['CloudAccountResourceNameContains'] = $this->cloudAccountResourceNameContains;
        }

        if (null !== $this->cloudAccountResourceNamePrefix) {
            $res['CloudAccountResourceNamePrefix'] = $this->cloudAccountResourceNamePrefix;
        }

        if (null !== $this->instanceId) {
            $res['InstanceId'] = $this->instanceId;
        }

        if (null !== $this->maxResults) {
            $res['MaxResults'] = $this->maxResults;
        }

        if (null !== $this->nextToken) {
            $res['NextToken'] = $this->nextToken;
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
        if (isset($map['CloudAccountId'])) {
            $model->cloudAccountId = $map['CloudAccountId'];
        }

        if (isset($map['CloudAccountResourceEntityType'])) {
            $model->cloudAccountResourceEntityType = $map['CloudAccountResourceEntityType'];
        }

        if (isset($map['CloudAccountResourceIds'])) {
            if (!empty($map['CloudAccountResourceIds'])) {
                $model->cloudAccountResourceIds = [];
                $n1 = 0;
                foreach ($map['CloudAccountResourceIds'] as $item1) {
                    $model->cloudAccountResourceIds[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['CloudAccountResourceNameContains'])) {
            $model->cloudAccountResourceNameContains = $map['CloudAccountResourceNameContains'];
        }

        if (isset($map['CloudAccountResourceNamePrefix'])) {
            $model->cloudAccountResourceNamePrefix = $map['CloudAccountResourceNamePrefix'];
        }

        if (isset($map['InstanceId'])) {
            $model->instanceId = $map['InstanceId'];
        }

        if (isset($map['MaxResults'])) {
            $model->maxResults = $map['MaxResults'];
        }

        if (isset($map['NextToken'])) {
            $model->nextToken = $map['NextToken'];
        }

        return $model;
    }
}
