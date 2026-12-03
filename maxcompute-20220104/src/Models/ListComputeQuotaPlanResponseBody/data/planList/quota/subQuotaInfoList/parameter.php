<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListComputeQuotaPlanResponseBody\data\planList\quota\subQuotaInfoList;

use AlibabaCloud\Dara\Model;

class parameter extends Model
{
    /**
     * @var int
     */
    public $autoScaleCPULimit;

    /**
     * @var int
     */
    public $elasticReservedCU;

    /**
     * @var int
     */
    public $maxCU;

    /**
     * @var int
     */
    public $minCU;
    protected $_name = [
        'autoScaleCPULimit' => 'autoScaleCPULimit',
        'elasticReservedCU' => 'elasticReservedCU',
        'maxCU' => 'maxCU',
        'minCU' => 'minCU',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->autoScaleCPULimit) {
            $res['autoScaleCPULimit'] = $this->autoScaleCPULimit;
        }

        if (null !== $this->elasticReservedCU) {
            $res['elasticReservedCU'] = $this->elasticReservedCU;
        }

        if (null !== $this->maxCU) {
            $res['maxCU'] = $this->maxCU;
        }

        if (null !== $this->minCU) {
            $res['minCU'] = $this->minCU;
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
        if (isset($map['autoScaleCPULimit'])) {
            $model->autoScaleCPULimit = $map['autoScaleCPULimit'];
        }

        if (isset($map['elasticReservedCU'])) {
            $model->elasticReservedCU = $map['elasticReservedCU'];
        }

        if (isset($map['maxCU'])) {
            $model->maxCU = $map['maxCU'];
        }

        if (isset($map['minCU'])) {
            $model->minCU = $map['minCU'];
        }

        return $model;
    }
}
