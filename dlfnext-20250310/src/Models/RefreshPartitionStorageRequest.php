<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\DlfNext\V20250310\Models;

use AlibabaCloud\Dara\Model;

class RefreshPartitionStorageRequest extends Model
{
    /**
     * @var string
     */
    public $partitionName;
    protected $_name = [
        'partitionName' => 'partitionName',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->partitionName) {
            $res['partitionName'] = $this->partitionName;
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
        if (isset($map['partitionName'])) {
            $model->partitionName = $map['partitionName'];
        }

        return $model;
    }
}
