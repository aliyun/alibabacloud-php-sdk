<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dataphinpublic\V20230630\Models;

use AlibabaCloud\Dara\Model;

class ListDerivedIndexShrinkRequest extends Model
{
    /**
     * @var int
     */
    public $bizUnitId;

    /**
     * @var string
     */
    public $derivedIndexFilterCriteriaShrink;

    /**
     * @var string
     */
    public $env;

    /**
     * @var int
     */
    public $opTenantId;

    /**
     * @var string
     */
    public $opUserId;

    /**
     * @var string
     */
    public $paginationCriteriaShrink;

    /**
     * @var int
     */
    public $projectId;

    /**
     * @var string
     */
    public $searchCriteriaShrink;
    protected $_name = [
        'bizUnitId' => 'BizUnitId',
        'derivedIndexFilterCriteriaShrink' => 'DerivedIndexFilterCriteria',
        'env' => 'Env',
        'opTenantId' => 'OpTenantId',
        'opUserId' => 'OpUserId',
        'paginationCriteriaShrink' => 'PaginationCriteria',
        'projectId' => 'ProjectId',
        'searchCriteriaShrink' => 'SearchCriteria',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->bizUnitId) {
            $res['BizUnitId'] = $this->bizUnitId;
        }

        if (null !== $this->derivedIndexFilterCriteriaShrink) {
            $res['DerivedIndexFilterCriteria'] = $this->derivedIndexFilterCriteriaShrink;
        }

        if (null !== $this->env) {
            $res['Env'] = $this->env;
        }

        if (null !== $this->opTenantId) {
            $res['OpTenantId'] = $this->opTenantId;
        }

        if (null !== $this->opUserId) {
            $res['OpUserId'] = $this->opUserId;
        }

        if (null !== $this->paginationCriteriaShrink) {
            $res['PaginationCriteria'] = $this->paginationCriteriaShrink;
        }

        if (null !== $this->projectId) {
            $res['ProjectId'] = $this->projectId;
        }

        if (null !== $this->searchCriteriaShrink) {
            $res['SearchCriteria'] = $this->searchCriteriaShrink;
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
        if (isset($map['BizUnitId'])) {
            $model->bizUnitId = $map['BizUnitId'];
        }

        if (isset($map['DerivedIndexFilterCriteria'])) {
            $model->derivedIndexFilterCriteriaShrink = $map['DerivedIndexFilterCriteria'];
        }

        if (isset($map['Env'])) {
            $model->env = $map['Env'];
        }

        if (isset($map['OpTenantId'])) {
            $model->opTenantId = $map['OpTenantId'];
        }

        if (isset($map['OpUserId'])) {
            $model->opUserId = $map['OpUserId'];
        }

        if (isset($map['PaginationCriteria'])) {
            $model->paginationCriteriaShrink = $map['PaginationCriteria'];
        }

        if (isset($map['ProjectId'])) {
            $model->projectId = $map['ProjectId'];
        }

        if (isset($map['SearchCriteria'])) {
            $model->searchCriteriaShrink = $map['SearchCriteria'];
        }

        return $model;
    }
}
