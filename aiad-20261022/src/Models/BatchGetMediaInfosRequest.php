<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Aiad\V20261022\Models;

use AlibabaCloud\Dara\Model;

class BatchGetMediaInfosRequest extends Model
{
    /**
     * @var string[]
     */
    public $mediaIds;
    protected $_name = [
        'mediaIds' => 'MediaIds',
    ];

    public function validate()
    {
        if (\is_array($this->mediaIds)) {
            Model::validateArray($this->mediaIds);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->mediaIds) {
            if (\is_array($this->mediaIds)) {
                $res['MediaIds'] = [];
                $n1 = 0;
                foreach ($this->mediaIds as $item1) {
                    $res['MediaIds'][$n1] = $item1;
                    ++$n1;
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
        if (isset($map['MediaIds'])) {
            if (!empty($map['MediaIds'])) {
                $model->mediaIds = [];
                $n1 = 0;
                foreach ($map['MediaIds'] as $item1) {
                    $model->mediaIds[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
