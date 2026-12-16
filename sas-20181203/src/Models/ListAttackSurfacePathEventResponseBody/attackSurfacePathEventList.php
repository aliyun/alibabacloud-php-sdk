<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sas\V20181203\Models\ListAttackSurfacePathEventResponseBody;

use AlibabaCloud\Dara\Model;

class attackSurfacePathEventList extends Model
{
    /**
     * @var int
     */
    public $eventId;

    /**
     * @var int
     */
    public $lastTime;

    /**
     * @var int
     */
    public $pathLength;

    /**
     * @var string
     */
    public $pathNameDesc;

    /**
     * @var string[]
     */
    public $pathType;

    /**
     * @var string[]
     */
    public $pathTypeDesc;

    /**
     * @var string
     */
    public $riskLevel;

    /**
     * @var int
     */
    public $riskNodeCount;

    /**
     * @var float
     */
    public $securityScore;
    protected $_name = [
        'eventId' => 'EventId',
        'lastTime' => 'LastTime',
        'pathLength' => 'PathLength',
        'pathNameDesc' => 'PathNameDesc',
        'pathType' => 'PathType',
        'pathTypeDesc' => 'PathTypeDesc',
        'riskLevel' => 'RiskLevel',
        'riskNodeCount' => 'RiskNodeCount',
        'securityScore' => 'SecurityScore',
    ];

    public function validate()
    {
        if (\is_array($this->pathType)) {
            Model::validateArray($this->pathType);
        }
        if (\is_array($this->pathTypeDesc)) {
            Model::validateArray($this->pathTypeDesc);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->eventId) {
            $res['EventId'] = $this->eventId;
        }

        if (null !== $this->lastTime) {
            $res['LastTime'] = $this->lastTime;
        }

        if (null !== $this->pathLength) {
            $res['PathLength'] = $this->pathLength;
        }

        if (null !== $this->pathNameDesc) {
            $res['PathNameDesc'] = $this->pathNameDesc;
        }

        if (null !== $this->pathType) {
            if (\is_array($this->pathType)) {
                $res['PathType'] = [];
                $n1 = 0;
                foreach ($this->pathType as $item1) {
                    $res['PathType'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->pathTypeDesc) {
            if (\is_array($this->pathTypeDesc)) {
                $res['PathTypeDesc'] = [];
                $n1 = 0;
                foreach ($this->pathTypeDesc as $item1) {
                    $res['PathTypeDesc'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->riskLevel) {
            $res['RiskLevel'] = $this->riskLevel;
        }

        if (null !== $this->riskNodeCount) {
            $res['RiskNodeCount'] = $this->riskNodeCount;
        }

        if (null !== $this->securityScore) {
            $res['SecurityScore'] = $this->securityScore;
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
        if (isset($map['EventId'])) {
            $model->eventId = $map['EventId'];
        }

        if (isset($map['LastTime'])) {
            $model->lastTime = $map['LastTime'];
        }

        if (isset($map['PathLength'])) {
            $model->pathLength = $map['PathLength'];
        }

        if (isset($map['PathNameDesc'])) {
            $model->pathNameDesc = $map['PathNameDesc'];
        }

        if (isset($map['PathType'])) {
            if (!empty($map['PathType'])) {
                $model->pathType = [];
                $n1 = 0;
                foreach ($map['PathType'] as $item1) {
                    $model->pathType[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['PathTypeDesc'])) {
            if (!empty($map['PathTypeDesc'])) {
                $model->pathTypeDesc = [];
                $n1 = 0;
                foreach ($map['PathTypeDesc'] as $item1) {
                    $model->pathTypeDesc[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['RiskLevel'])) {
            $model->riskLevel = $map['RiskLevel'];
        }

        if (isset($map['RiskNodeCount'])) {
            $model->riskNodeCount = $map['RiskNodeCount'];
        }

        if (isset($map['SecurityScore'])) {
            $model->securityScore = $map['SecurityScore'];
        }

        return $model;
    }
}
