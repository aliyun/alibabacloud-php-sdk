<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\UpdateFactTableRequest\command;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\UpdateFactTableRequest\command\sources\sourceTableFields;

class sources extends Model
{
    /**
     * @var string
     */
    public $aliasName;

    /**
     * @var string
     */
    public $customSql;

    /**
     * @var string
     */
    public $filterClauses;

    /**
     * @var string
     */
    public $fullTableName;

    /**
     * @var bool
     */
    public $primary;

    /**
     * @var string
     */
    public $refMainSourceFieldName;

    /**
     * @var sourceTableFields[]
     */
    public $sourceTableFields;

    /**
     * @var string
     */
    public $sourceTableType;
    protected $_name = [
        'aliasName' => 'AliasName',
        'customSql' => 'CustomSql',
        'filterClauses' => 'FilterClauses',
        'fullTableName' => 'FullTableName',
        'primary' => 'Primary',
        'refMainSourceFieldName' => 'RefMainSourceFieldName',
        'sourceTableFields' => 'SourceTableFields',
        'sourceTableType' => 'SourceTableType',
    ];

    public function validate()
    {
        if (\is_array($this->sourceTableFields)) {
            Model::validateArray($this->sourceTableFields);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->aliasName) {
            $res['AliasName'] = $this->aliasName;
        }

        if (null !== $this->customSql) {
            $res['CustomSql'] = $this->customSql;
        }

        if (null !== $this->filterClauses) {
            $res['FilterClauses'] = $this->filterClauses;
        }

        if (null !== $this->fullTableName) {
            $res['FullTableName'] = $this->fullTableName;
        }

        if (null !== $this->primary) {
            $res['Primary'] = $this->primary;
        }

        if (null !== $this->refMainSourceFieldName) {
            $res['RefMainSourceFieldName'] = $this->refMainSourceFieldName;
        }

        if (null !== $this->sourceTableFields) {
            if (\is_array($this->sourceTableFields)) {
                $res['SourceTableFields'] = [];
                $n1 = 0;
                foreach ($this->sourceTableFields as $item1) {
                    $res['SourceTableFields'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->sourceTableType) {
            $res['SourceTableType'] = $this->sourceTableType;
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
        if (isset($map['AliasName'])) {
            $model->aliasName = $map['AliasName'];
        }

        if (isset($map['CustomSql'])) {
            $model->customSql = $map['CustomSql'];
        }

        if (isset($map['FilterClauses'])) {
            $model->filterClauses = $map['FilterClauses'];
        }

        if (isset($map['FullTableName'])) {
            $model->fullTableName = $map['FullTableName'];
        }

        if (isset($map['Primary'])) {
            $model->primary = $map['Primary'];
        }

        if (isset($map['RefMainSourceFieldName'])) {
            $model->refMainSourceFieldName = $map['RefMainSourceFieldName'];
        }

        if (isset($map['SourceTableFields'])) {
            if (!empty($map['SourceTableFields'])) {
                $model->sourceTableFields = [];
                $n1 = 0;
                foreach ($map['SourceTableFields'] as $item1) {
                    $model->sourceTableFields[$n1] = sourceTableFields::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['SourceTableType'])) {
            $model->sourceTableType = $map['SourceTableType'];
        }

        return $model;
    }
}
