<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models\GetSiteMonitorResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetSiteMonitorResponseBody\siteMonitor\customSchedule;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetSiteMonitorResponseBody\siteMonitor\ispCities;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetSiteMonitorResponseBody\siteMonitor\tags;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetSiteMonitorResponseBody\siteMonitor\vpcConfig;

class siteMonitor extends Model
{
    /**
     * @var string
     */
    public $address;

    /**
     * @var string
     */
    public $agentGroup;

    /**
     * @var customSchedule
     */
    public $customSchedule;

    /**
     * @var int
     */
    public $interval;

    /**
     * @var string
     */
    public $intervalUnit;

    /**
     * @var ispCities[]
     */
    public $ispCities;

    /**
     * @var string
     */
    public $option;

    /**
     * @var string
     */
    public $regionId;

    /**
     * @var string
     */
    public $resourceGroupId;

    /**
     * @var tags[]
     */
    public $tags;

    /**
     * @var string
     */
    public $taskId;

    /**
     * @var string
     */
    public $taskName;

    /**
     * @var int
     */
    public $taskState;

    /**
     * @var string
     */
    public $taskType;

    /**
     * @var vpcConfig
     */
    public $vpcConfig;
    protected $_name = [
        'address' => 'address',
        'agentGroup' => 'agentGroup',
        'customSchedule' => 'customSchedule',
        'interval' => 'interval',
        'intervalUnit' => 'intervalUnit',
        'ispCities' => 'ispCities',
        'option' => 'option',
        'regionId' => 'regionId',
        'resourceGroupId' => 'resourceGroupId',
        'tags' => 'tags',
        'taskId' => 'taskId',
        'taskName' => 'taskName',
        'taskState' => 'taskState',
        'taskType' => 'taskType',
        'vpcConfig' => 'vpcConfig',
    ];

    public function validate()
    {
        if (null !== $this->customSchedule) {
            $this->customSchedule->validate();
        }
        if (\is_array($this->ispCities)) {
            Model::validateArray($this->ispCities);
        }
        if (\is_array($this->tags)) {
            Model::validateArray($this->tags);
        }
        if (null !== $this->vpcConfig) {
            $this->vpcConfig->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->address) {
            $res['address'] = $this->address;
        }

        if (null !== $this->agentGroup) {
            $res['agentGroup'] = $this->agentGroup;
        }

        if (null !== $this->customSchedule) {
            $res['customSchedule'] = null !== $this->customSchedule ? $this->customSchedule->toArray($noStream) : $this->customSchedule;
        }

        if (null !== $this->interval) {
            $res['interval'] = $this->interval;
        }

        if (null !== $this->intervalUnit) {
            $res['intervalUnit'] = $this->intervalUnit;
        }

        if (null !== $this->ispCities) {
            if (\is_array($this->ispCities)) {
                $res['ispCities'] = [];
                $n1 = 0;
                foreach ($this->ispCities as $item1) {
                    $res['ispCities'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->option) {
            $res['option'] = $this->option;
        }

        if (null !== $this->regionId) {
            $res['regionId'] = $this->regionId;
        }

        if (null !== $this->resourceGroupId) {
            $res['resourceGroupId'] = $this->resourceGroupId;
        }

        if (null !== $this->tags) {
            if (\is_array($this->tags)) {
                $res['tags'] = [];
                $n1 = 0;
                foreach ($this->tags as $item1) {
                    $res['tags'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->taskId) {
            $res['taskId'] = $this->taskId;
        }

        if (null !== $this->taskName) {
            $res['taskName'] = $this->taskName;
        }

        if (null !== $this->taskState) {
            $res['taskState'] = $this->taskState;
        }

        if (null !== $this->taskType) {
            $res['taskType'] = $this->taskType;
        }

        if (null !== $this->vpcConfig) {
            $res['vpcConfig'] = null !== $this->vpcConfig ? $this->vpcConfig->toArray($noStream) : $this->vpcConfig;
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
        if (isset($map['address'])) {
            $model->address = $map['address'];
        }

        if (isset($map['agentGroup'])) {
            $model->agentGroup = $map['agentGroup'];
        }

        if (isset($map['customSchedule'])) {
            $model->customSchedule = customSchedule::fromMap($map['customSchedule']);
        }

        if (isset($map['interval'])) {
            $model->interval = $map['interval'];
        }

        if (isset($map['intervalUnit'])) {
            $model->intervalUnit = $map['intervalUnit'];
        }

        if (isset($map['ispCities'])) {
            if (!empty($map['ispCities'])) {
                $model->ispCities = [];
                $n1 = 0;
                foreach ($map['ispCities'] as $item1) {
                    $model->ispCities[$n1] = ispCities::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['option'])) {
            $model->option = $map['option'];
        }

        if (isset($map['regionId'])) {
            $model->regionId = $map['regionId'];
        }

        if (isset($map['resourceGroupId'])) {
            $model->resourceGroupId = $map['resourceGroupId'];
        }

        if (isset($map['tags'])) {
            if (!empty($map['tags'])) {
                $model->tags = [];
                $n1 = 0;
                foreach ($map['tags'] as $item1) {
                    $model->tags[$n1] = tags::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['taskId'])) {
            $model->taskId = $map['taskId'];
        }

        if (isset($map['taskName'])) {
            $model->taskName = $map['taskName'];
        }

        if (isset($map['taskState'])) {
            $model->taskState = $map['taskState'];
        }

        if (isset($map['taskType'])) {
            $model->taskType = $map['taskType'];
        }

        if (isset($map['vpcConfig'])) {
            $model->vpcConfig = vpcConfig::fromMap($map['vpcConfig']);
        }

        return $model;
    }
}
