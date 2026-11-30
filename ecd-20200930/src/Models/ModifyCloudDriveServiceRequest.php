<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Ecd\V20200930\Models;

use AlibabaCloud\Dara\Model;

class ModifyCloudDriveServiceRequest extends Model
{
    /**
     * @var string
     */
    public $allowClientDisplay;

    /**
     * @var string
     */
    public $autoCreateUserEnable;

    /**
     * @var int
     */
    public $autoCreateUserMaxSize;

    /**
     * @var string
     */
    public $cdsId;

    /**
     * @var string
     */
    public $cdsName;

    /**
     * @var int
     */
    public $maxSize;

    /**
     * @var string
     */
    public $regionId;
    protected $_name = [
        'allowClientDisplay' => 'AllowClientDisplay',
        'autoCreateUserEnable' => 'AutoCreateUserEnable',
        'autoCreateUserMaxSize' => 'AutoCreateUserMaxSize',
        'cdsId' => 'CdsId',
        'cdsName' => 'CdsName',
        'maxSize' => 'MaxSize',
        'regionId' => 'RegionId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->allowClientDisplay) {
            $res['AllowClientDisplay'] = $this->allowClientDisplay;
        }

        if (null !== $this->autoCreateUserEnable) {
            $res['AutoCreateUserEnable'] = $this->autoCreateUserEnable;
        }

        if (null !== $this->autoCreateUserMaxSize) {
            $res['AutoCreateUserMaxSize'] = $this->autoCreateUserMaxSize;
        }

        if (null !== $this->cdsId) {
            $res['CdsId'] = $this->cdsId;
        }

        if (null !== $this->cdsName) {
            $res['CdsName'] = $this->cdsName;
        }

        if (null !== $this->maxSize) {
            $res['MaxSize'] = $this->maxSize;
        }

        if (null !== $this->regionId) {
            $res['RegionId'] = $this->regionId;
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
        if (isset($map['AllowClientDisplay'])) {
            $model->allowClientDisplay = $map['AllowClientDisplay'];
        }

        if (isset($map['AutoCreateUserEnable'])) {
            $model->autoCreateUserEnable = $map['AutoCreateUserEnable'];
        }

        if (isset($map['AutoCreateUserMaxSize'])) {
            $model->autoCreateUserMaxSize = $map['AutoCreateUserMaxSize'];
        }

        if (isset($map['CdsId'])) {
            $model->cdsId = $map['CdsId'];
        }

        if (isset($map['CdsName'])) {
            $model->cdsName = $map['CdsName'];
        }

        if (isset($map['MaxSize'])) {
            $model->maxSize = $map['MaxSize'];
        }

        if (isset($map['RegionId'])) {
            $model->regionId = $map['RegionId'];
        }

        return $model;
    }
}
