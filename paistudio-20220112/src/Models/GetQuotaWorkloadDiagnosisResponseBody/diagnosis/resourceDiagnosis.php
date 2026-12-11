<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\PaiStudio\V20220112\Models\GetQuotaWorkloadDiagnosisResponseBody\diagnosis;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\PaiStudio\V20220112\Models\ResourceDiagnosisDetail;

class resourceDiagnosis extends Model
{
    /**
     * @var ResourceDiagnosisDetail
     */
    public $ancestorQuotaLimit;

    /**
     * @var ResourceDiagnosisDetail
     */
    public $queueStrategyLimit;

    /**
     * @var ResourceDiagnosisDetail
     */
    public $selfQuotaLimit;

    /**
     * @var ResourceDiagnosisDetail
     */
    public $userLimit;
    protected $_name = [
        'ancestorQuotaLimit' => 'AncestorQuotaLimit',
        'queueStrategyLimit' => 'QueueStrategyLimit',
        'selfQuotaLimit' => 'SelfQuotaLimit',
        'userLimit' => 'UserLimit',
    ];

    public function validate()
    {
        if (null !== $this->ancestorQuotaLimit) {
            $this->ancestorQuotaLimit->validate();
        }
        if (null !== $this->queueStrategyLimit) {
            $this->queueStrategyLimit->validate();
        }
        if (null !== $this->selfQuotaLimit) {
            $this->selfQuotaLimit->validate();
        }
        if (null !== $this->userLimit) {
            $this->userLimit->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->ancestorQuotaLimit) {
            $res['AncestorQuotaLimit'] = null !== $this->ancestorQuotaLimit ? $this->ancestorQuotaLimit->toArray($noStream) : $this->ancestorQuotaLimit;
        }

        if (null !== $this->queueStrategyLimit) {
            $res['QueueStrategyLimit'] = null !== $this->queueStrategyLimit ? $this->queueStrategyLimit->toArray($noStream) : $this->queueStrategyLimit;
        }

        if (null !== $this->selfQuotaLimit) {
            $res['SelfQuotaLimit'] = null !== $this->selfQuotaLimit ? $this->selfQuotaLimit->toArray($noStream) : $this->selfQuotaLimit;
        }

        if (null !== $this->userLimit) {
            $res['UserLimit'] = null !== $this->userLimit ? $this->userLimit->toArray($noStream) : $this->userLimit;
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
        if (isset($map['AncestorQuotaLimit'])) {
            $model->ancestorQuotaLimit = ResourceDiagnosisDetail::fromMap($map['AncestorQuotaLimit']);
        }

        if (isset($map['QueueStrategyLimit'])) {
            $model->queueStrategyLimit = ResourceDiagnosisDetail::fromMap($map['QueueStrategyLimit']);
        }

        if (isset($map['SelfQuotaLimit'])) {
            $model->selfQuotaLimit = ResourceDiagnosisDetail::fromMap($map['SelfQuotaLimit']);
        }

        if (isset($map['UserLimit'])) {
            $model->userLimit = ResourceDiagnosisDetail::fromMap($map['UserLimit']);
        }

        return $model;
    }
}
