<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListProjectDrProgressResponseBody\data;

use AlibabaCloud\Dara\Model;

class disasterRecoveriesProgress extends Model
{
    /**
     * @var string
     */
    public $drStatus;

    /**
     * @var float
     */
    public $progress;

    /**
     * @var string
     */
    public $projectName;
    protected $_name = [
        'drStatus' => 'drStatus',
        'progress' => 'progress',
        'projectName' => 'projectName',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->drStatus) {
            $res['drStatus'] = $this->drStatus;
        }

        if (null !== $this->progress) {
            $res['progress'] = $this->progress;
        }

        if (null !== $this->projectName) {
            $res['projectName'] = $this->projectName;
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
        if (isset($map['drStatus'])) {
            $model->drStatus = $map['drStatus'];
        }

        if (isset($map['progress'])) {
            $model->progress = $map['progress'];
        }

        if (isset($map['projectName'])) {
            $model->projectName = $map['projectName'];
        }

        return $model;
    }
}
