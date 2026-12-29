<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dms\V20250414\Models\ListAgenticGlobalSqlExecutionHistoriesResponseBody\data\protectedObjects;

use AlibabaCloud\Dara\Model;

class rows extends Model
{
    /**
     * @var string
     */
    public $catalogUuid;

    /**
     * @var string
     */
    public $database;

    /**
     * @var string
     */
    public $databaseUuid;

    /**
     * @var bool
     */
    public $filterApplied;

    /**
     * @var string
     */
    public $injectedPredicate;

    /**
     * @var string
     */
    public $matchType;

    /**
     * @var string
     */
    public $permissionStatus;

    /**
     * @var string
     */
    public $rowRuleId;

    /**
     * @var string
     */
    public $ruleName;

    /**
     * @var string
     */
    public $tableName;

    /**
     * @var string
     */
    public $unAuthorizedPredicate;
    protected $_name = [
        'catalogUuid' => 'CatalogUuid',
        'database' => 'Database',
        'databaseUuid' => 'DatabaseUuid',
        'filterApplied' => 'FilterApplied',
        'injectedPredicate' => 'InjectedPredicate',
        'matchType' => 'MatchType',
        'permissionStatus' => 'PermissionStatus',
        'rowRuleId' => 'RowRuleId',
        'ruleName' => 'RuleName',
        'tableName' => 'TableName',
        'unAuthorizedPredicate' => 'UnAuthorizedPredicate',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->catalogUuid) {
            $res['CatalogUuid'] = $this->catalogUuid;
        }

        if (null !== $this->database) {
            $res['Database'] = $this->database;
        }

        if (null !== $this->databaseUuid) {
            $res['DatabaseUuid'] = $this->databaseUuid;
        }

        if (null !== $this->filterApplied) {
            $res['FilterApplied'] = $this->filterApplied;
        }

        if (null !== $this->injectedPredicate) {
            $res['InjectedPredicate'] = $this->injectedPredicate;
        }

        if (null !== $this->matchType) {
            $res['MatchType'] = $this->matchType;
        }

        if (null !== $this->permissionStatus) {
            $res['PermissionStatus'] = $this->permissionStatus;
        }

        if (null !== $this->rowRuleId) {
            $res['RowRuleId'] = $this->rowRuleId;
        }

        if (null !== $this->ruleName) {
            $res['RuleName'] = $this->ruleName;
        }

        if (null !== $this->tableName) {
            $res['TableName'] = $this->tableName;
        }

        if (null !== $this->unAuthorizedPredicate) {
            $res['UnAuthorizedPredicate'] = $this->unAuthorizedPredicate;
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
        if (isset($map['CatalogUuid'])) {
            $model->catalogUuid = $map['CatalogUuid'];
        }

        if (isset($map['Database'])) {
            $model->database = $map['Database'];
        }

        if (isset($map['DatabaseUuid'])) {
            $model->databaseUuid = $map['DatabaseUuid'];
        }

        if (isset($map['FilterApplied'])) {
            $model->filterApplied = $map['FilterApplied'];
        }

        if (isset($map['InjectedPredicate'])) {
            $model->injectedPredicate = $map['InjectedPredicate'];
        }

        if (isset($map['MatchType'])) {
            $model->matchType = $map['MatchType'];
        }

        if (isset($map['PermissionStatus'])) {
            $model->permissionStatus = $map['PermissionStatus'];
        }

        if (isset($map['RowRuleId'])) {
            $model->rowRuleId = $map['RowRuleId'];
        }

        if (isset($map['RuleName'])) {
            $model->ruleName = $map['RuleName'];
        }

        if (isset($map['TableName'])) {
            $model->tableName = $map['TableName'];
        }

        if (isset($map['UnAuthorizedPredicate'])) {
            $model->unAuthorizedPredicate = $map['UnAuthorizedPredicate'];
        }

        return $model;
    }
}
