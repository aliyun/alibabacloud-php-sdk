<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WebsiteBuild\V20250429\Models;

use AlibabaCloud\Dara\Model;

class BatchUpsertAppDatabaseRecordsRequest extends Model
{
    /**
     * @var string
     */
    public $bizId;

    /**
     * @var string
     */
    public $conflictKey;

    /**
     * @var int
     */
    public $limit;

    /**
     * @var string
     */
    public $onExisting;

    /**
     * @var mixed[][]
     */
    public $records;

    /**
     * @var string
     */
    public $table;
    protected $_name = [
        'bizId' => 'BizId',
        'conflictKey' => 'ConflictKey',
        'limit' => 'Limit',
        'onExisting' => 'OnExisting',
        'records' => 'Records',
        'table' => 'Table',
    ];

    public function validate()
    {
        if (\is_array($this->records)) {
            Model::validateArray($this->records);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->bizId) {
            $res['BizId'] = $this->bizId;
        }

        if (null !== $this->conflictKey) {
            $res['ConflictKey'] = $this->conflictKey;
        }

        if (null !== $this->limit) {
            $res['Limit'] = $this->limit;
        }

        if (null !== $this->onExisting) {
            $res['OnExisting'] = $this->onExisting;
        }

        if (null !== $this->records) {
            if (\is_array($this->records)) {
                $res['Records'] = [];
                $n1 = 0;
                foreach ($this->records as $item1) {
                    if (\is_array($item1)) {
                        $res['Records'][$n1] = [];
                        foreach ($item1 as $key2 => $value2) {
                            $res['Records'][$n1][$key2] = $value2;
                        }
                    }
                    ++$n1;
                }
            }
        }

        if (null !== $this->table) {
            $res['Table'] = $this->table;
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
        if (isset($map['BizId'])) {
            $model->bizId = $map['BizId'];
        }

        if (isset($map['ConflictKey'])) {
            $model->conflictKey = $map['ConflictKey'];
        }

        if (isset($map['Limit'])) {
            $model->limit = $map['Limit'];
        }

        if (isset($map['OnExisting'])) {
            $model->onExisting = $map['OnExisting'];
        }

        if (isset($map['Records'])) {
            if (!empty($map['Records'])) {
                $model->records = [];
                $n1 = 0;
                foreach ($map['Records'] as $item1) {
                    if (!empty($item1)) {
                        $model->records[$n1] = [];
                        foreach ($item1 as $key2 => $value2) {
                            $model->records[$n1][$key2] = $value2;
                        }
                    }
                    ++$n1;
                }
            }
        }

        if (isset($map['Table'])) {
            $model->table = $map['Table'];
        }

        return $model;
    }
}
