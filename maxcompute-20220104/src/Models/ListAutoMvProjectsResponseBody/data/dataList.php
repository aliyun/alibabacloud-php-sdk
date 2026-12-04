<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListAutoMvProjectsResponseBody\data;

use AlibabaCloud\Dara\Model;

class dataList extends Model
{
    /**
     * @var bool
     */
    public $enable;

    /**
     * @var string
     */
    public $project;

    /**
     * @var int
     */
    public $storageSize;

    /**
     * @var bool
     */
    public $systemGrayscale;
    protected $_name = [
        'enable' => 'enable',
        'project' => 'project',
        'storageSize' => 'storageSize',
        'systemGrayscale' => 'systemGrayscale',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->enable) {
            $res['enable'] = $this->enable;
        }

        if (null !== $this->project) {
            $res['project'] = $this->project;
        }

        if (null !== $this->storageSize) {
            $res['storageSize'] = $this->storageSize;
        }

        if (null !== $this->systemGrayscale) {
            $res['systemGrayscale'] = $this->systemGrayscale;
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
        if (isset($map['enable'])) {
            $model->enable = $map['enable'];
        }

        if (isset($map['project'])) {
            $model->project = $map['project'];
        }

        if (isset($map['storageSize'])) {
            $model->storageSize = $map['storageSize'];
        }

        if (isset($map['systemGrayscale'])) {
            $model->systemGrayscale = $map['systemGrayscale'];
        }

        return $model;
    }
}
