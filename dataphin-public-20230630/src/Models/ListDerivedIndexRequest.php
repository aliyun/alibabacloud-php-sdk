<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dataphinpublic\V20230630\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\ListDerivedIndexRequest\derivedIndexFilterCriteria;
use AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\ListDerivedIndexRequest\paginationCriteria;
use AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\ListDerivedIndexRequest\searchCriteria;

class ListDerivedIndexRequest extends Model
{
    /**
     * @var int
     */
    public $bizUnitId;

    /**
     * @var derivedIndexFilterCriteria
     */
    public $derivedIndexFilterCriteria;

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
        'bizUnitId' => 'BizUnitId',
        'derivedIndexFilterCriteria' => 'DerivedIndexFilterCriteria',
        'env' => 'Env',
        'opTenantId' => 'OpTenantId',
        'opUserId' => 'OpUserId',
        'paginationCriteria' => 'PaginationCriteria',
        'projectId' => 'ProjectId',
        'searchCriteria' => 'SearchCriteria',
    ];

    public function validate()
    {
        if (null !== $this->derivedIndexFilterCriteria) {
            $this->derivedIndexFilterCriteria->validate();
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
        if (null !== $this->bizUnitId) {
            $res['BizUnitId'] = $this->bizUnitId;
        }

        if (null !== $this->derivedIndexFilterCriteria) {
            $res['DerivedIndexFilterCriteria'] = null !== $this->derivedIndexFilterCriteria ? $this->derivedIndexFilterCriteria->toArray($noStream) : $this->derivedIndexFilterCriteria;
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
        if (isset($map['BizUnitId'])) {
            $model->bizUnitId = $map['BizUnitId'];
        }

        if (isset($map['DerivedIndexFilterCriteria'])) {
            $model->derivedIndexFilterCriteria = derivedIndexFilterCriteria::fromMap($map['DerivedIndexFilterCriteria']);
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
