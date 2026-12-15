<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models\GetFindingResponseBody\finding\findingDetail;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models\GetFindingResponseBody\finding\findingDetail\privilegeEscalationRoleDetail\identityDetail;
use AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models\GetFindingResponseBody\finding\findingDetail\privilegeEscalationRoleDetail\serviceDetails;
use AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models\GetFindingResponseBody\finding\findingDetail\privilegeEscalationRoleDetail\serviceSummary;

class privilegeEscalationRoleDetail extends Model
{
    /**
     * @var identityDetail
     */
    public $identityDetail;

    /**
     * @var serviceDetails[]
     */
    public $serviceDetails;

    /**
     * @var serviceSummary
     */
    public $serviceSummary;
    protected $_name = [
        'identityDetail' => 'IdentityDetail',
        'serviceDetails' => 'ServiceDetails',
        'serviceSummary' => 'ServiceSummary',
    ];

    public function validate()
    {
        if (null !== $this->identityDetail) {
            $this->identityDetail->validate();
        }
        if (\is_array($this->serviceDetails)) {
            Model::validateArray($this->serviceDetails);
        }
        if (null !== $this->serviceSummary) {
            $this->serviceSummary->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->identityDetail) {
            $res['IdentityDetail'] = null !== $this->identityDetail ? $this->identityDetail->toArray($noStream) : $this->identityDetail;
        }

        if (null !== $this->serviceDetails) {
            if (\is_array($this->serviceDetails)) {
                $res['ServiceDetails'] = [];
                $n1 = 0;
                foreach ($this->serviceDetails as $item1) {
                    $res['ServiceDetails'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->serviceSummary) {
            $res['ServiceSummary'] = null !== $this->serviceSummary ? $this->serviceSummary->toArray($noStream) : $this->serviceSummary;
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
        if (isset($map['IdentityDetail'])) {
            $model->identityDetail = identityDetail::fromMap($map['IdentityDetail']);
        }

        if (isset($map['ServiceDetails'])) {
            if (!empty($map['ServiceDetails'])) {
                $model->serviceDetails = [];
                $n1 = 0;
                foreach ($map['ServiceDetails'] as $item1) {
                    $model->serviceDetails[$n1] = serviceDetails::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['ServiceSummary'])) {
            $model->serviceSummary = serviceSummary::fromMap($map['ServiceSummary']);
        }

        return $model;
    }
}
