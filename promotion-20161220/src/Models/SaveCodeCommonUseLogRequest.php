<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Promotion\V20161220\Models;

use AlibabaCloud\Dara\Model;

class SaveCodeCommonUseLogRequest extends Model
{
    /**
     * @var int
     */
    public $codeId;

    /**
     * @var string
     */
    public $memo;

    /**
     * @var int
     */
    public $usedAliyunId;

    /**
     * @var string
     */
    public $usedScene;

    /**
     * @var string
     */
    public $usedTime;
    protected $_name = [
        'codeId' => 'codeId',
        'memo' => 'memo',
        'usedAliyunId' => 'usedAliyunId',
        'usedScene' => 'usedScene',
        'usedTime' => 'usedTime',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->codeId) {
            $res['codeId'] = $this->codeId;
        }

        if (null !== $this->memo) {
            $res['memo'] = $this->memo;
        }

        if (null !== $this->usedAliyunId) {
            $res['usedAliyunId'] = $this->usedAliyunId;
        }

        if (null !== $this->usedScene) {
            $res['usedScene'] = $this->usedScene;
        }

        if (null !== $this->usedTime) {
            $res['usedTime'] = $this->usedTime;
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
        if (isset($map['codeId'])) {
            $model->codeId = $map['codeId'];
        }

        if (isset($map['memo'])) {
            $model->memo = $map['memo'];
        }

        if (isset($map['usedAliyunId'])) {
            $model->usedAliyunId = $map['usedAliyunId'];
        }

        if (isset($map['usedScene'])) {
            $model->usedScene = $map['usedScene'];
        }

        if (isset($map['usedTime'])) {
            $model->usedTime = $map['usedTime'];
        }

        return $model;
    }
}
