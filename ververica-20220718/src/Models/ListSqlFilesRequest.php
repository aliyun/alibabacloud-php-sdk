<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Ververica\V20220718\Models;

use AlibabaCloud\Dara\Model;

class ListSqlFilesRequest extends Model
{
    /**
     * @var string
     */
    public $fuzzySqlFileName;

    /**
     * @var string
     */
    public $parentId;
    protected $_name = [
        'fuzzySqlFileName' => 'fuzzySqlFileName',
        'parentId' => 'parentId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->fuzzySqlFileName) {
            $res['fuzzySqlFileName'] = $this->fuzzySqlFileName;
        }

        if (null !== $this->parentId) {
            $res['parentId'] = $this->parentId;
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
        if (isset($map['fuzzySqlFileName'])) {
            $model->fuzzySqlFileName = $map['fuzzySqlFileName'];
        }

        if (isset($map['parentId'])) {
            $model->parentId = $map['parentId'];
        }

        return $model;
    }
}
