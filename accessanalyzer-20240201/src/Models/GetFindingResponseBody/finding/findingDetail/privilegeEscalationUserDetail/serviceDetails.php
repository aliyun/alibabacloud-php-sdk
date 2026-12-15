<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models\GetFindingResponseBody\finding\findingDetail\privilegeEscalationUserDetail;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models\GetFindingResponseBody\finding\findingDetail\privilegeEscalationUserDetail\serviceDetails\actionDetails;
use AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models\GetFindingResponseBody\finding\findingDetail\privilegeEscalationUserDetail\serviceDetails\actionSummary;

class serviceDetails extends Model
{
    /**
     * @var actionDetails[]
     */
    public $actionDetails;

    /**
     * @var actionSummary
     */
    public $actionSummary;

    /**
     * @var string
     */
    public $lastAccessedTime;

    /**
     * @var string
     */
    public $RAMCode;

    /**
     * @var string[]
     */
    public $serviceCodes;
    protected $_name = [
        'actionDetails' => 'ActionDetails',
        'actionSummary' => 'ActionSummary',
        'lastAccessedTime' => 'LastAccessedTime',
        'RAMCode' => 'RAMCode',
        'serviceCodes' => 'ServiceCodes',
    ];

    public function validate()
    {
        if (\is_array($this->actionDetails)) {
            Model::validateArray($this->actionDetails);
        }
        if (null !== $this->actionSummary) {
            $this->actionSummary->validate();
        }
        if (\is_array($this->serviceCodes)) {
            Model::validateArray($this->serviceCodes);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->actionDetails) {
            if (\is_array($this->actionDetails)) {
                $res['ActionDetails'] = [];
                $n1 = 0;
                foreach ($this->actionDetails as $item1) {
                    $res['ActionDetails'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->actionSummary) {
            $res['ActionSummary'] = null !== $this->actionSummary ? $this->actionSummary->toArray($noStream) : $this->actionSummary;
        }

        if (null !== $this->lastAccessedTime) {
            $res['LastAccessedTime'] = $this->lastAccessedTime;
        }

        if (null !== $this->RAMCode) {
            $res['RAMCode'] = $this->RAMCode;
        }

        if (null !== $this->serviceCodes) {
            if (\is_array($this->serviceCodes)) {
                $res['ServiceCodes'] = [];
                $n1 = 0;
                foreach ($this->serviceCodes as $item1) {
                    $res['ServiceCodes'][$n1] = $item1;
                    ++$n1;
                }
            }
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
        if (isset($map['ActionDetails'])) {
            if (!empty($map['ActionDetails'])) {
                $model->actionDetails = [];
                $n1 = 0;
                foreach ($map['ActionDetails'] as $item1) {
                    $model->actionDetails[$n1] = actionDetails::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['ActionSummary'])) {
            $model->actionSummary = actionSummary::fromMap($map['ActionSummary']);
        }

        if (isset($map['LastAccessedTime'])) {
            $model->lastAccessedTime = $map['LastAccessedTime'];
        }

        if (isset($map['RAMCode'])) {
            $model->RAMCode = $map['RAMCode'];
        }

        if (isset($map['ServiceCodes'])) {
            if (!empty($map['ServiceCodes'])) {
                $model->serviceCodes = [];
                $n1 = 0;
                foreach ($map['ServiceCodes'] as $item1) {
                    $model->serviceCodes[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
