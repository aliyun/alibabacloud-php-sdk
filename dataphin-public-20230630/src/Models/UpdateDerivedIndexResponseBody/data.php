<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\UpdateDerivedIndexResponseBody;

use AlibabaCloud\Dara\Model;

class data extends Model
{
    /**
     * @var int
     */
    public $derivedIndexId;
    protected $_name = [
        'derivedIndexId' => 'DerivedIndexId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->derivedIndexId) {
            $res['DerivedIndexId'] = $this->derivedIndexId;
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
        if (isset($map['DerivedIndexId'])) {
            $model->derivedIndexId = $map['DerivedIndexId'];
        }

        return $model;
    }
}
