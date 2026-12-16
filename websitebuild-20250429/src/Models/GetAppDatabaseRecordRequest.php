<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WebsiteBuild\V20250429\Models;

use AlibabaCloud\Dara\Model;

class GetAppDatabaseRecordRequest extends Model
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
     * @var string[]
     */
    public $include;

    /**
     * @var bool
     */
    public $includeDeleted;

    /**
     * @var bool
     */
    public $includeDeletedChildren;

    /**
     * @var mixed[]
     */
    public $lookupKey;

    /**
     * @var string
     */
    public $table;
    protected $_name = [
        'bizId' => 'BizId',
        'id' => 'Id',
        'include' => 'Include',
        'includeDeleted' => 'IncludeDeleted',
        'includeDeletedChildren' => 'IncludeDeletedChildren',
        'lookupKey' => 'LookupKey',
        'table' => 'Table',
    ];

    public function validate()
    {
        if (\is_array($this->include)) {
            Model::validateArray($this->include);
        }
        if (\is_array($this->lookupKey)) {
            Model::validateArray($this->lookupKey);
        }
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

        if (null !== $this->include) {
            if (\is_array($this->include)) {
                $res['Include'] = [];
                $n1 = 0;
                foreach ($this->include as $item1) {
                    $res['Include'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->includeDeleted) {
            $res['IncludeDeleted'] = $this->includeDeleted;
        }

        if (null !== $this->includeDeletedChildren) {
            $res['IncludeDeletedChildren'] = $this->includeDeletedChildren;
        }

        if (null !== $this->lookupKey) {
            if (\is_array($this->lookupKey)) {
                $res['LookupKey'] = [];
                foreach ($this->lookupKey as $key1 => $value1) {
                    $res['LookupKey'][$key1] = $value1;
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

        if (isset($map['Id'])) {
            $model->id = $map['Id'];
        }

        if (isset($map['Include'])) {
            if (!empty($map['Include'])) {
                $model->include = [];
                $n1 = 0;
                foreach ($map['Include'] as $item1) {
                    $model->include[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['IncludeDeleted'])) {
            $model->includeDeleted = $map['IncludeDeleted'];
        }

        if (isset($map['IncludeDeletedChildren'])) {
            $model->includeDeletedChildren = $map['IncludeDeletedChildren'];
        }

        if (isset($map['LookupKey'])) {
            if (!empty($map['LookupKey'])) {
                $model->lookupKey = [];
                foreach ($map['LookupKey'] as $key1 => $value1) {
                    $model->lookupKey[$key1] = $value1;
                }
            }
        }

        if (isset($map['Table'])) {
            $model->table = $map['Table'];
        }

        return $model;
    }
}
