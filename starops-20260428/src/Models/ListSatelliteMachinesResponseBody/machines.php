<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\STAROps\V20260428\Models\ListSatelliteMachinesResponseBody;

use AlibabaCloud\Dara\Model;

class machines extends Model
{
    /**
     * @var string
     */
    public $boundAt;

    /**
     * @var mixed[][]
     */
    public $capabilities;

    /**
     * @var string
     */
    public $lastSeenTime;

    /**
     * @var string
     */
    public $machineId;

    /**
     * @var string[]
     */
    public $machineInfo;

    /**
     * @var string
     */
    public $offlineReason;

    /**
     * @var bool
     */
    public $online;
    protected $_name = [
        'boundAt' => 'boundAt',
        'capabilities' => 'capabilities',
        'lastSeenTime' => 'lastSeenTime',
        'machineId' => 'machineId',
        'machineInfo' => 'machineInfo',
        'offlineReason' => 'offlineReason',
        'online' => 'online',
    ];

    public function validate()
    {
        if (\is_array($this->capabilities)) {
            Model::validateArray($this->capabilities);
        }
        if (\is_array($this->machineInfo)) {
            Model::validateArray($this->machineInfo);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->boundAt) {
            $res['boundAt'] = $this->boundAt;
        }

        if (null !== $this->capabilities) {
            if (\is_array($this->capabilities)) {
                $res['capabilities'] = [];
                $n1 = 0;
                foreach ($this->capabilities as $item1) {
                    if (\is_array($item1)) {
                        $res['capabilities'][$n1] = [];
                        foreach ($item1 as $key2 => $value2) {
                            $res['capabilities'][$n1][$key2] = $value2;
                        }
                    }
                    ++$n1;
                }
            }
        }

        if (null !== $this->lastSeenTime) {
            $res['lastSeenTime'] = $this->lastSeenTime;
        }

        if (null !== $this->machineId) {
            $res['machineId'] = $this->machineId;
        }

        if (null !== $this->machineInfo) {
            if (\is_array($this->machineInfo)) {
                $res['machineInfo'] = [];
                foreach ($this->machineInfo as $key1 => $value1) {
                    $res['machineInfo'][$key1] = $value1;
                }
            }
        }

        if (null !== $this->offlineReason) {
            $res['offlineReason'] = $this->offlineReason;
        }

        if (null !== $this->online) {
            $res['online'] = $this->online;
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
        if (isset($map['boundAt'])) {
            $model->boundAt = $map['boundAt'];
        }

        if (isset($map['capabilities'])) {
            if (!empty($map['capabilities'])) {
                $model->capabilities = [];
                $n1 = 0;
                foreach ($map['capabilities'] as $item1) {
                    if (!empty($item1)) {
                        $model->capabilities[$n1] = [];
                        foreach ($item1 as $key2 => $value2) {
                            $model->capabilities[$n1][$key2] = $value2;
                        }
                    }
                    ++$n1;
                }
            }
        }

        if (isset($map['lastSeenTime'])) {
            $model->lastSeenTime = $map['lastSeenTime'];
        }

        if (isset($map['machineId'])) {
            $model->machineId = $map['machineId'];
        }

        if (isset($map['machineInfo'])) {
            if (!empty($map['machineInfo'])) {
                $model->machineInfo = [];
                foreach ($map['machineInfo'] as $key1 => $value1) {
                    $model->machineInfo[$key1] = $value1;
                }
            }
        }

        if (isset($map['offlineReason'])) {
            $model->offlineReason = $map['offlineReason'];
        }

        if (isset($map['online'])) {
            $model->online = $map['online'];
        }

        return $model;
    }
}
