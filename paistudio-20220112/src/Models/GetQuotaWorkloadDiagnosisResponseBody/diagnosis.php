<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\PaiStudio\V20220112\Models\GetQuotaWorkloadDiagnosisResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\PaiStudio\V20220112\Models\GetQuotaWorkloadDiagnosisResponseBody\diagnosis\resourceDiagnosis;
use AlibabaCloud\SDK\PaiStudio\V20220112\Models\GetQuotaWorkloadDiagnosisResponseBody\diagnosis\schedulingDiagnosis;

class diagnosis extends Model
{
    /**
     * @var resourceDiagnosis
     */
    public $resourceDiagnosis;

    /**
     * @var schedulingDiagnosis
     */
    public $schedulingDiagnosis;

    /**
     * @var string
     */
    public $workloadId;
    protected $_name = [
        'resourceDiagnosis' => 'ResourceDiagnosis',
        'schedulingDiagnosis' => 'SchedulingDiagnosis',
        'workloadId' => 'WorkloadId',
    ];

    public function validate()
    {
        if (null !== $this->resourceDiagnosis) {
            $this->resourceDiagnosis->validate();
        }
        if (null !== $this->schedulingDiagnosis) {
            $this->schedulingDiagnosis->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->resourceDiagnosis) {
            $res['ResourceDiagnosis'] = null !== $this->resourceDiagnosis ? $this->resourceDiagnosis->toArray($noStream) : $this->resourceDiagnosis;
        }

        if (null !== $this->schedulingDiagnosis) {
            $res['SchedulingDiagnosis'] = null !== $this->schedulingDiagnosis ? $this->schedulingDiagnosis->toArray($noStream) : $this->schedulingDiagnosis;
        }

        if (null !== $this->workloadId) {
            $res['WorkloadId'] = $this->workloadId;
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
        if (isset($map['ResourceDiagnosis'])) {
            $model->resourceDiagnosis = resourceDiagnosis::fromMap($map['ResourceDiagnosis']);
        }

        if (isset($map['SchedulingDiagnosis'])) {
            $model->schedulingDiagnosis = schedulingDiagnosis::fromMap($map['SchedulingDiagnosis']);
        }

        if (isset($map['WorkloadId'])) {
            $model->workloadId = $map['WorkloadId'];
        }

        return $model;
    }
}
