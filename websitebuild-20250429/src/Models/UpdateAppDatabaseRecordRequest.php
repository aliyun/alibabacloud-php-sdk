<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WebsiteBuild\V20250429\Models;

use AlibabaCloud\Dara\Model;

class UpdateAppDatabaseRecordRequest extends Model
{
    /**
     * @var string
     */
    public $bizId;

    /**
     * @var int
     */
    public $expectedRevision;

    /**
     * @var string
     */
    public $id;

    /**
     * @var mixed[]
     */
    public $patch;

    /**
     * @var string
     */
    public $table;
    protected $_name = [
        'bizId' => 'BizId',
        'expectedRevision' => 'ExpectedRevision',
        'id' => 'Id',
        'patch' => 'Patch',
        'table' => 'Table',
    ];

    public function validate()
    {
        if (\is_array($this->patch)) {
            Model::validateArray($this->patch);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->bizId) {
            $res['BizId'] = $this->bizId;
        }

        if (null !== $this->expectedRevision) {
            $res['ExpectedRevision'] = $this->expectedRevision;
        }

        if (null !== $this->id) {
            $res['Id'] = $this->id;
        }

        if (null !== $this->patch) {
            if (\is_array($this->patch)) {
                $res['Patch'] = [];
                foreach ($this->patch as $key1 => $value1) {
                    $res['Patch'][$key1] = $value1;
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

        if (isset($map['ExpectedRevision'])) {
            $model->expectedRevision = $map['ExpectedRevision'];
        }

        if (isset($map['Id'])) {
            $model->id = $map['Id'];
        }

        if (isset($map['Patch'])) {
            if (!empty($map['Patch'])) {
                $model->patch = [];
                foreach ($map['Patch'] as $key1 => $value1) {
                    $model->patch[$key1] = $value1;
                }
            }
        }

        if (isset($map['Table'])) {
            $model->table = $map['Table'];
        }

        return $model;
    }
}
