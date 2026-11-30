<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Wafopenapi\V20170930\Models;

use AlibabaCloud\Dara\Model;

class DescribeQpsRequest extends Model
{
    /**
     * @var string
     */
    public $domain;

    /**
     * @var int
     */
    public $endMillisecond;

    /**
     * @var string[]
     */
    public $field;

    /**
     * @var string
     */
    public $instanceId;

    /**
     * @var int
     */
    public $interval;

    /**
     * @var string
     */
    public $region;

    /**
     * @var int
     */
    public $resourceOwnerId;

    /**
     * @var int
     */
    public $startMillisecond;
    protected $_name = [
        'domain' => 'Domain',
        'endMillisecond' => 'EndMillisecond',
        'field' => 'Field',
        'instanceId' => 'InstanceId',
        'interval' => 'Interval',
        'region' => 'Region',
        'resourceOwnerId' => 'ResourceOwnerId',
        'startMillisecond' => 'StartMillisecond',
    ];

    public function validate()
    {
        if (\is_array($this->field)) {
            Model::validateArray($this->field);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->domain) {
            $res['Domain'] = $this->domain;
        }

        if (null !== $this->endMillisecond) {
            $res['EndMillisecond'] = $this->endMillisecond;
        }

        if (null !== $this->field) {
            if (\is_array($this->field)) {
                $res['Field'] = [];
                $n1 = 0;
                foreach ($this->field as $item1) {
                    $res['Field'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->instanceId) {
            $res['InstanceId'] = $this->instanceId;
        }

        if (null !== $this->interval) {
            $res['Interval'] = $this->interval;
        }

        if (null !== $this->region) {
            $res['Region'] = $this->region;
        }

        if (null !== $this->resourceOwnerId) {
            $res['ResourceOwnerId'] = $this->resourceOwnerId;
        }

        if (null !== $this->startMillisecond) {
            $res['StartMillisecond'] = $this->startMillisecond;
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
        if (isset($map['Domain'])) {
            $model->domain = $map['Domain'];
        }

        if (isset($map['EndMillisecond'])) {
            $model->endMillisecond = $map['EndMillisecond'];
        }

        if (isset($map['Field'])) {
            if (!empty($map['Field'])) {
                $model->field = [];
                $n1 = 0;
                foreach ($map['Field'] as $item1) {
                    $model->field[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['InstanceId'])) {
            $model->instanceId = $map['InstanceId'];
        }

        if (isset($map['Interval'])) {
            $model->interval = $map['Interval'];
        }

        if (isset($map['Region'])) {
            $model->region = $map['Region'];
        }

        if (isset($map['ResourceOwnerId'])) {
            $model->resourceOwnerId = $map['ResourceOwnerId'];
        }

        if (isset($map['StartMillisecond'])) {
            $model->startMillisecond = $map['StartMillisecond'];
        }

        return $model;
    }
}
