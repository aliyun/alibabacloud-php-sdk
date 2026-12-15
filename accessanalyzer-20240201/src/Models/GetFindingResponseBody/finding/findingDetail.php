<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models\GetFindingResponseBody\finding;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models\GetFindingResponseBody\finding\findingDetail\externalAccessDetail;
use AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models\GetFindingResponseBody\finding\findingDetail\inactiveRoleDetail;
use AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models\GetFindingResponseBody\finding\findingDetail\inactiveUserDetail;
use AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models\GetFindingResponseBody\finding\findingDetail\overPrivilegedRoleDetail;
use AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models\GetFindingResponseBody\finding\findingDetail\overPrivilegedUserDetail;
use AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models\GetFindingResponseBody\finding\findingDetail\privilegeEscalationRoleDetail;
use AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models\GetFindingResponseBody\finding\findingDetail\privilegeEscalationUserDetail;
use AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models\GetFindingResponseBody\finding\findingDetail\superRoleDetail;
use AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models\GetFindingResponseBody\finding\findingDetail\superUserDetail;

class findingDetail extends Model
{
    /**
     * @var externalAccessDetail
     */
    public $externalAccessDetail;

    /**
     * @var inactiveRoleDetail
     */
    public $inactiveRoleDetail;

    /**
     * @var inactiveUserDetail
     */
    public $inactiveUserDetail;

    /**
     * @var overPrivilegedRoleDetail
     */
    public $overPrivilegedRoleDetail;

    /**
     * @var overPrivilegedUserDetail
     */
    public $overPrivilegedUserDetail;

    /**
     * @var privilegeEscalationRoleDetail
     */
    public $privilegeEscalationRoleDetail;

    /**
     * @var privilegeEscalationUserDetail
     */
    public $privilegeEscalationUserDetail;

    /**
     * @var superRoleDetail
     */
    public $superRoleDetail;

    /**
     * @var superUserDetail
     */
    public $superUserDetail;
    protected $_name = [
        'externalAccessDetail' => 'ExternalAccessDetail',
        'inactiveRoleDetail' => 'InactiveRoleDetail',
        'inactiveUserDetail' => 'InactiveUserDetail',
        'overPrivilegedRoleDetail' => 'OverPrivilegedRoleDetail',
        'overPrivilegedUserDetail' => 'OverPrivilegedUserDetail',
        'privilegeEscalationRoleDetail' => 'PrivilegeEscalationRoleDetail',
        'privilegeEscalationUserDetail' => 'PrivilegeEscalationUserDetail',
        'superRoleDetail' => 'SuperRoleDetail',
        'superUserDetail' => 'SuperUserDetail',
    ];

    public function validate()
    {
        if (null !== $this->externalAccessDetail) {
            $this->externalAccessDetail->validate();
        }
        if (null !== $this->inactiveRoleDetail) {
            $this->inactiveRoleDetail->validate();
        }
        if (null !== $this->inactiveUserDetail) {
            $this->inactiveUserDetail->validate();
        }
        if (null !== $this->overPrivilegedRoleDetail) {
            $this->overPrivilegedRoleDetail->validate();
        }
        if (null !== $this->overPrivilegedUserDetail) {
            $this->overPrivilegedUserDetail->validate();
        }
        if (null !== $this->privilegeEscalationRoleDetail) {
            $this->privilegeEscalationRoleDetail->validate();
        }
        if (null !== $this->privilegeEscalationUserDetail) {
            $this->privilegeEscalationUserDetail->validate();
        }
        if (null !== $this->superRoleDetail) {
            $this->superRoleDetail->validate();
        }
        if (null !== $this->superUserDetail) {
            $this->superUserDetail->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->externalAccessDetail) {
            $res['ExternalAccessDetail'] = null !== $this->externalAccessDetail ? $this->externalAccessDetail->toArray($noStream) : $this->externalAccessDetail;
        }

        if (null !== $this->inactiveRoleDetail) {
            $res['InactiveRoleDetail'] = null !== $this->inactiveRoleDetail ? $this->inactiveRoleDetail->toArray($noStream) : $this->inactiveRoleDetail;
        }

        if (null !== $this->inactiveUserDetail) {
            $res['InactiveUserDetail'] = null !== $this->inactiveUserDetail ? $this->inactiveUserDetail->toArray($noStream) : $this->inactiveUserDetail;
        }

        if (null !== $this->overPrivilegedRoleDetail) {
            $res['OverPrivilegedRoleDetail'] = null !== $this->overPrivilegedRoleDetail ? $this->overPrivilegedRoleDetail->toArray($noStream) : $this->overPrivilegedRoleDetail;
        }

        if (null !== $this->overPrivilegedUserDetail) {
            $res['OverPrivilegedUserDetail'] = null !== $this->overPrivilegedUserDetail ? $this->overPrivilegedUserDetail->toArray($noStream) : $this->overPrivilegedUserDetail;
        }

        if (null !== $this->privilegeEscalationRoleDetail) {
            $res['PrivilegeEscalationRoleDetail'] = null !== $this->privilegeEscalationRoleDetail ? $this->privilegeEscalationRoleDetail->toArray($noStream) : $this->privilegeEscalationRoleDetail;
        }

        if (null !== $this->privilegeEscalationUserDetail) {
            $res['PrivilegeEscalationUserDetail'] = null !== $this->privilegeEscalationUserDetail ? $this->privilegeEscalationUserDetail->toArray($noStream) : $this->privilegeEscalationUserDetail;
        }

        if (null !== $this->superRoleDetail) {
            $res['SuperRoleDetail'] = null !== $this->superRoleDetail ? $this->superRoleDetail->toArray($noStream) : $this->superRoleDetail;
        }

        if (null !== $this->superUserDetail) {
            $res['SuperUserDetail'] = null !== $this->superUserDetail ? $this->superUserDetail->toArray($noStream) : $this->superUserDetail;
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
        if (isset($map['ExternalAccessDetail'])) {
            $model->externalAccessDetail = externalAccessDetail::fromMap($map['ExternalAccessDetail']);
        }

        if (isset($map['InactiveRoleDetail'])) {
            $model->inactiveRoleDetail = inactiveRoleDetail::fromMap($map['InactiveRoleDetail']);
        }

        if (isset($map['InactiveUserDetail'])) {
            $model->inactiveUserDetail = inactiveUserDetail::fromMap($map['InactiveUserDetail']);
        }

        if (isset($map['OverPrivilegedRoleDetail'])) {
            $model->overPrivilegedRoleDetail = overPrivilegedRoleDetail::fromMap($map['OverPrivilegedRoleDetail']);
        }

        if (isset($map['OverPrivilegedUserDetail'])) {
            $model->overPrivilegedUserDetail = overPrivilegedUserDetail::fromMap($map['OverPrivilegedUserDetail']);
        }

        if (isset($map['PrivilegeEscalationRoleDetail'])) {
            $model->privilegeEscalationRoleDetail = privilegeEscalationRoleDetail::fromMap($map['PrivilegeEscalationRoleDetail']);
        }

        if (isset($map['PrivilegeEscalationUserDetail'])) {
            $model->privilegeEscalationUserDetail = privilegeEscalationUserDetail::fromMap($map['PrivilegeEscalationUserDetail']);
        }

        if (isset($map['SuperRoleDetail'])) {
            $model->superRoleDetail = superRoleDetail::fromMap($map['SuperRoleDetail']);
        }

        if (isset($map['SuperUserDetail'])) {
            $model->superUserDetail = superUserDetail::fromMap($map['SuperUserDetail']);
        }

        return $model;
    }
}
