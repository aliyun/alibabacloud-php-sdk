<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\PaiStudio\V20220112\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\PaiStudio\V20220112\Models\GetQuotaWorkloadDiagnosisResponseBody\diagnosis;
use AlibabaCloud\SDK\PaiStudio\V20220112\Models\GetQuotaWorkloadDiagnosisResponseBody\schedulingDiagnosis;

class GetQuotaWorkloadDiagnosisResponseBody extends Model
{
    /**
     * @var diagnosis
     */
    public $diagnosis;

    /**
     * @var string
     */
    public $requestId;

    /**
     * @var schedulingDiagnosis
     */
    public $schedulingDiagnosis;
    protected $_name = [
        'diagnosis' => 'Diagnosis',
        'requestId' => 'RequestId',
        'schedulingDiagnosis' => 'SchedulingDiagnosis',
    ];

    public function validate()
    {
        if (null !== $this->diagnosis) {
            $this->diagnosis->validate();
        }
        if (null !== $this->schedulingDiagnosis) {
            $this->schedulingDiagnosis->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->diagnosis) {
            $res['Diagnosis'] = null !== $this->diagnosis ? $this->diagnosis->toArray($noStream) : $this->diagnosis;
        }

        if (null !== $this->requestId) {
            $res['RequestId'] = $this->requestId;
        }

        if (null !== $this->schedulingDiagnosis) {
            $res['SchedulingDiagnosis'] = null !== $this->schedulingDiagnosis ? $this->schedulingDiagnosis->toArray($noStream) : $this->schedulingDiagnosis;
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
        if (isset($map['Diagnosis'])) {
            $model->diagnosis = diagnosis::fromMap($map['Diagnosis']);
        }

        if (isset($map['RequestId'])) {
            $model->requestId = $map['RequestId'];
        }

        if (isset($map['SchedulingDiagnosis'])) {
            $model->schedulingDiagnosis = schedulingDiagnosis::fromMap($map['SchedulingDiagnosis']);
        }

        return $model;
    }
}
