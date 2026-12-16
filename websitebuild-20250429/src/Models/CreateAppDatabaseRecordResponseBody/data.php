<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\CreateAppDatabaseRecordResponseBody;

use AlibabaCloud\Dara\Model;

class data extends Model
{
    /**
     * @var bool
     */
    public $created;

    /**
     * @var mixed[]
     */
    public $record;
    protected $_name = [
        'created' => 'Created',
        'record' => 'Record',
    ];

    public function validate()
    {
        if (\is_array($this->record)) {
            Model::validateArray($this->record);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->created) {
            $res['Created'] = $this->created;
        }

        if (null !== $this->record) {
            if (\is_array($this->record)) {
                $res['Record'] = [];
                foreach ($this->record as $key1 => $value1) {
                    $res['Record'][$key1] = $value1;
                }
            }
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
        if (isset($map['Created'])) {
            $model->created = $map['Created'];
        }

        if (isset($map['Record'])) {
            if (!empty($map['Record'])) {
                $model->record = [];
                foreach ($map['Record'] as $key1 => $value1) {
                    $model->record[$key1] = $value1;
                }
            }
        }

        return $model;
    }
}
