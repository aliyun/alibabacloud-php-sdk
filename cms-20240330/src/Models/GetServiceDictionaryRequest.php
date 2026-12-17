<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models;

use AlibabaCloud\Dara\Model;

class GetServiceDictionaryRequest extends Model
{
    /**
     * @var mixed[]
     */
    public $metaKeys;

    /**
     * @var string
     */
    public $metaType;
    protected $_name = [
        'metaKeys' => 'metaKeys',
        'metaType' => 'metaType',
    ];

    public function validate()
    {
        if (\is_array($this->metaKeys)) {
            Model::validateArray($this->metaKeys);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->metaKeys) {
            if (\is_array($this->metaKeys)) {
                $res['metaKeys'] = [];
                foreach ($this->metaKeys as $key1 => $value1) {
                    $res['metaKeys'][$key1] = $value1;
                }
            }
        }

        if (null !== $this->metaType) {
            $res['metaType'] = $this->metaType;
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
        if (isset($map['metaKeys'])) {
            if (!empty($map['metaKeys'])) {
                $model->metaKeys = [];
                foreach ($map['metaKeys'] as $key1 => $value1) {
                    $model->metaKeys[$key1] = $value1;
                }
            }
        }

        if (isset($map['metaType'])) {
            $model->metaType = $map['metaType'];
        }

        return $model;
    }
}
