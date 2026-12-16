<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WebsiteBuild\V20250429\Models;

use AlibabaCloud\Dara\Model;

class BatchUpsertAppDatabaseRecordsShrinkRequest extends Model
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
     * @var string
     */
    public $recordsShrink;

    /**
     * @var string
     */
    public $table;
    protected $_name = [
        'bizId' => 'BizId',
        'conflictKey' => 'ConflictKey',
        'limit' => 'Limit',
        'onExisting' => 'OnExisting',
        'recordsShrink' => 'Records',
        'table' => 'Table',
    ];

    public function validate()
    {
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

        if (null !== $this->recordsShrink) {
            $res['Records'] = $this->recordsShrink;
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
            $model->recordsShrink = $map['Records'];
        }

        if (isset($map['Table'])) {
            $model->table = $map['Table'];
        }

        return $model;
    }
}
