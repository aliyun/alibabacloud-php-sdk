<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\ListInstancesResponseBody\pageResult\data\nodeInfo;

use AlibabaCloud\Dara\Model;

class directoryConfig extends Model
{
    /**
     * @var string
     */
    public $directory;

    /**
     * @var int
     */
    public $treeNodeCategory;
    protected $_name = [
        'directory' => 'Directory',
        'treeNodeCategory' => 'TreeNodeCategory',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->directory) {
            $res['Directory'] = $this->directory;
        }

        if (null !== $this->treeNodeCategory) {
            $res['TreeNodeCategory'] = $this->treeNodeCategory;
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
        if (isset($map['Directory'])) {
            $model->directory = $map['Directory'];
        }

        if (isset($map['TreeNodeCategory'])) {
            $model->treeNodeCategory = $map['TreeNodeCategory'];
        }

        return $model;
    }
}
