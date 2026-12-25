<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dataphinpublic\V20230630\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\ListBizConditionRequest\bizConditionFilterCriteria;
use AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\ListBizConditionRequest\paginationCriteria;
use AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\ListBizConditionRequest\searchCriteria;

class ListBizConditionRequest extends Model
{
    /**
     * @var bizConditionFilterCriteria
     */
    public $bizConditionFilterCriteria;

    /**
     * @var int
     */
    public $bizUnitId;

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
     * @var paginationCriteria
     */
    public $paginationCriteria;

    /**
     * @var int
     */
    public $projectId;

    /**
     * @var searchCriteria
     */
    public $searchCriteria;
    protected $_name = [
        'bizConditionFilterCriteria' => 'BizConditionFilterCriteria',
        'bizUnitId' => 'BizUnitId',
        'env' => 'Env',
        'opTenantId' => 'OpTenantId',
        'opUserId' => 'OpUserId',
        'paginationCriteria' => 'PaginationCriteria',
        'projectId' => 'ProjectId',
        'searchCriteria' => 'SearchCriteria',
    ];

    public function validate()
    {
        if (null !== $this->bizConditionFilterCriteria) {
            $this->bizConditionFilterCriteria->validate();
        }
        if (null !== $this->paginationCriteria) {
            $this->paginationCriteria->validate();
        }
        if (null !== $this->searchCriteria) {
            $this->searchCriteria->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->bizConditionFilterCriteria) {
            $res['BizConditionFilterCriteria'] = null !== $this->bizConditionFilterCriteria ? $this->bizConditionFilterCriteria->toArray($noStream) : $this->bizConditionFilterCriteria;
        }

        if (null !== $this->bizUnitId) {
            $res['BizUnitId'] = $this->bizUnitId;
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

        if (null !== $this->paginationCriteria) {
            $res['PaginationCriteria'] = null !== $this->paginationCriteria ? $this->paginationCriteria->toArray($noStream) : $this->paginationCriteria;
        }

        if (null !== $this->projectId) {
            $res['ProjectId'] = $this->projectId;
        }

        if (null !== $this->searchCriteria) {
            $res['SearchCriteria'] = null !== $this->searchCriteria ? $this->searchCriteria->toArray($noStream) : $this->searchCriteria;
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
        if (isset($map['BizConditionFilterCriteria'])) {
            $model->bizConditionFilterCriteria = bizConditionFilterCriteria::fromMap($map['BizConditionFilterCriteria']);
        }

        if (isset($map['BizUnitId'])) {
            $model->bizUnitId = $map['BizUnitId'];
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
            $model->paginationCriteria = paginationCriteria::fromMap($map['PaginationCriteria']);
        }

        if (isset($map['ProjectId'])) {
            $model->projectId = $map['ProjectId'];
        }

        if (isset($map['SearchCriteria'])) {
            $model->searchCriteria = searchCriteria::fromMap($map['SearchCriteria']);
        }

        return $model;
    }
}
