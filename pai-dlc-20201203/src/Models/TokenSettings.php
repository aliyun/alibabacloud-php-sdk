<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Paidlc\V20201203\Models;

use AlibabaCloud\Dara\Model;

class TokenSettings extends Model
{
    /**
     * @var bool
     */
    public $enableCrossAccountAccess;

    /**
     * @var bool
     */
    public $enableLogDownloadJob;

    /**
     * @var string
     */
    public $shareType;
    protected $_name = [
        'enableCrossAccountAccess' => 'EnableCrossAccountAccess',
        'enableLogDownloadJob' => 'EnableLogDownloadJob',
        'shareType' => 'ShareType',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->enableCrossAccountAccess) {
            $res['EnableCrossAccountAccess'] = $this->enableCrossAccountAccess;
        }

        if (null !== $this->enableLogDownloadJob) {
            $res['EnableLogDownloadJob'] = $this->enableLogDownloadJob;
        }

        if (null !== $this->shareType) {
            $res['ShareType'] = $this->shareType;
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
        if (isset($map['EnableCrossAccountAccess'])) {
            $model->enableCrossAccountAccess = $map['EnableCrossAccountAccess'];
        }

        if (isset($map['EnableLogDownloadJob'])) {
            $model->enableLogDownloadJob = $map['EnableLogDownloadJob'];
        }

        if (isset($map['ShareType'])) {
            $model->shareType = $map['ShareType'];
        }

        return $model;
    }
}
