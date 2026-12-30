<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\ListInstancesResponseBody\pageResult\data\nodeInfo;

use AlibabaCloud\Dara\Model;

class nodeTaskTagList extends Model
{
    /**
     * @var int
     */
    public $tagId;

    /**
     * @var string
     */
    public $taskTagName;
    protected $_name = [
        'tagId' => 'TagId',
        'taskTagName' => 'TaskTagName',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->tagId) {
            $res['TagId'] = $this->tagId;
        }

        if (null !== $this->taskTagName) {
            $res['TaskTagName'] = $this->taskTagName;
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
        if (isset($map['TagId'])) {
            $model->tagId = $map['TagId'];
        }

        if (isset($map['TaskTagName'])) {
            $model->taskTagName = $map['TaskTagName'];
        }

        return $model;
    }
}
