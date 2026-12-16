<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WebsiteBuild\V20250429\Models;

use AlibabaCloud\Dara\Model;

class BatchUpdateAppDatabaseRecordsShrinkRequest extends Model
{
    /**
     * @var string
     */
    public $bizId;

    /**
     * @var string
     */
    public $expectedRevisionsShrink;

    /**
     * @var string
     */
    public $filtersShrink;

    /**
     * @var string
     */
    public $idsShrink;

    /**
     * @var int
     */
    public $limit;

    /**
     * @var string
     */
    public $patchShrink;

    /**
     * @var string
     */
    public $table;
    protected $_name = [
        'bizId' => 'BizId',
        'expectedRevisionsShrink' => 'ExpectedRevisions',
        'filtersShrink' => 'Filters',
        'idsShrink' => 'Ids',
        'limit' => 'Limit',
        'patchShrink' => 'Patch',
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

        if (null !== $this->expectedRevisionsShrink) {
            $res['ExpectedRevisions'] = $this->expectedRevisionsShrink;
        }

        if (null !== $this->filtersShrink) {
            $res['Filters'] = $this->filtersShrink;
        }

        if (null !== $this->idsShrink) {
            $res['Ids'] = $this->idsShrink;
        }

        if (null !== $this->limit) {
            $res['Limit'] = $this->limit;
        }

        if (null !== $this->patchShrink) {
            $res['Patch'] = $this->patchShrink;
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

        if (isset($map['ExpectedRevisions'])) {
            $model->expectedRevisionsShrink = $map['ExpectedRevisions'];
        }

        if (isset($map['Filters'])) {
            $model->filtersShrink = $map['Filters'];
        }

        if (isset($map['Ids'])) {
            $model->idsShrink = $map['Ids'];
        }

        if (isset($map['Limit'])) {
            $model->limit = $map['Limit'];
        }

        if (isset($map['Patch'])) {
            $model->patchShrink = $map['Patch'];
        }

        if (isset($map['Table'])) {
            $model->table = $map['Table'];
        }

        return $model;
    }
}
