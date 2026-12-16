<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WebsiteBuild\V20250429\Models;

use AlibabaCloud\Dara\Model;

class GetAppDatabaseRecordShrinkRequest extends Model
{
    /**
     * @var string
     */
    public $bizId;

    /**
     * @var string
     */
    public $id;

    /**
     * @var string
     */
    public $includeShrink;

    /**
     * @var bool
     */
    public $includeDeleted;

    /**
     * @var bool
     */
    public $includeDeletedChildren;

    /**
     * @var string
     */
    public $lookupKeyShrink;

    /**
     * @var string
     */
    public $table;
    protected $_name = [
        'bizId' => 'BizId',
        'id' => 'Id',
        'includeShrink' => 'Include',
        'includeDeleted' => 'IncludeDeleted',
        'includeDeletedChildren' => 'IncludeDeletedChildren',
        'lookupKeyShrink' => 'LookupKey',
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

        if (null !== $this->id) {
            $res['Id'] = $this->id;
        }

        if (null !== $this->includeShrink) {
            $res['Include'] = $this->includeShrink;
        }

        if (null !== $this->includeDeleted) {
            $res['IncludeDeleted'] = $this->includeDeleted;
        }

        if (null !== $this->includeDeletedChildren) {
            $res['IncludeDeletedChildren'] = $this->includeDeletedChildren;
        }

        if (null !== $this->lookupKeyShrink) {
            $res['LookupKey'] = $this->lookupKeyShrink;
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

        if (isset($map['Id'])) {
            $model->id = $map['Id'];
        }

        if (isset($map['Include'])) {
            $model->includeShrink = $map['Include'];
        }

        if (isset($map['IncludeDeleted'])) {
            $model->includeDeleted = $map['IncludeDeleted'];
        }

        if (isset($map['IncludeDeletedChildren'])) {
            $model->includeDeletedChildren = $map['IncludeDeletedChildren'];
        }

        if (isset($map['LookupKey'])) {
            $model->lookupKeyShrink = $map['LookupKey'];
        }

        if (isset($map['Table'])) {
            $model->table = $map['Table'];
        }

        return $model;
    }
}
