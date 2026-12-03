<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Ververica\V20220718\Models;

use AlibabaCloud\Dara\Model;

class DataDiffsValue extends Model
{
    /**
     * @var string
     */
    public $path;

    /**
     * @var string
     */
    public $diff;

    /**
     * @var string
     */
    public $originalContent;

    /**
     * @var string
     */
    public $changedContent;
    protected $_name = [
        'path' => 'path',
        'diff' => 'diff',
        'originalContent' => 'originalContent',
        'changedContent' => 'changedContent',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->path) {
            $res['path'] = $this->path;
        }

        if (null !== $this->diff) {
            $res['diff'] = $this->diff;
        }

        if (null !== $this->originalContent) {
            $res['originalContent'] = $this->originalContent;
        }

        if (null !== $this->changedContent) {
            $res['changedContent'] = $this->changedContent;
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
        if (isset($map['path'])) {
            $model->path = $map['path'];
        }

        if (isset($map['diff'])) {
            $model->diff = $map['diff'];
        }

        if (isset($map['originalContent'])) {
            $model->originalContent = $map['originalContent'];
        }

        if (isset($map['changedContent'])) {
            $model->changedContent = $map['changedContent'];
        }

        return $model;
    }
}
