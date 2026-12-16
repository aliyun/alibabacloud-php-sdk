<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sas\V20181203\Models\GetAttackSurfaceStatisticsResponseBody\statistics;

use AlibabaCloud\Dara\Model;

class pathInfo extends Model
{
    /**
     * @var int
     */
    public $eventId;

    /**
     * @var int
     */
    public $pathCnt;

    /**
     * @var float
     */
    public $pathScore;

    /**
     * @var string[]
     */
    public $pathType;

    /**
     * @var int
     */
    public $riskAssetId;

    /**
     * @var int
     */
    public $riskCnt;

    /**
     * @var string
     */
    public $riskLevel;
    protected $_name = [
        'eventId' => 'EventId',
        'pathCnt' => 'PathCnt',
        'pathScore' => 'PathScore',
        'pathType' => 'PathType',
        'riskAssetId' => 'RiskAssetId',
        'riskCnt' => 'RiskCnt',
        'riskLevel' => 'RiskLevel',
    ];

    public function validate()
    {
        if (\is_array($this->pathType)) {
            Model::validateArray($this->pathType);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->eventId) {
            $res['EventId'] = $this->eventId;
        }

        if (null !== $this->pathCnt) {
            $res['PathCnt'] = $this->pathCnt;
        }

        if (null !== $this->pathScore) {
            $res['PathScore'] = $this->pathScore;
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

        if (null !== $this->riskAssetId) {
            $res['RiskAssetId'] = $this->riskAssetId;
        }

        if (null !== $this->riskCnt) {
            $res['RiskCnt'] = $this->riskCnt;
        }

        if (null !== $this->riskLevel) {
            $res['RiskLevel'] = $this->riskLevel;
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

        if (isset($map['PathCnt'])) {
            $model->pathCnt = $map['PathCnt'];
        }

        if (isset($map['PathScore'])) {
            $model->pathScore = $map['PathScore'];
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

        if (isset($map['RiskAssetId'])) {
            $model->riskAssetId = $map['RiskAssetId'];
        }

        if (isset($map['RiskCnt'])) {
            $model->riskCnt = $map['RiskCnt'];
        }

        if (isset($map['RiskLevel'])) {
            $model->riskLevel = $map['RiskLevel'];
        }

        return $model;
    }
}
