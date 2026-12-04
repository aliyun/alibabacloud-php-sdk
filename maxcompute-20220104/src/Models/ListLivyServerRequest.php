<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\MaxCompute\V20220104\Models;

use AlibabaCloud\Dara\Model;

class ListLivyServerRequest extends Model
{
    /**
     * @var string
     */
    public $imageType;

    /**
     * @var string
     */
    public $livyConfig;

    /**
     * @var string
     */
    public $projectName;

    /**
     * @var string
     */
    public $quotaNickName;

    /**
     * @var string
     */
    public $status;
    protected $_name = [
        'imageType' => 'imageType',
        'livyConfig' => 'livyConfig',
        'projectName' => 'projectName',
        'quotaNickName' => 'quotaNickName',
        'status' => 'status',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->imageType) {
            $res['imageType'] = $this->imageType;
        }

        if (null !== $this->livyConfig) {
            $res['livyConfig'] = $this->livyConfig;
        }

        if (null !== $this->projectName) {
            $res['projectName'] = $this->projectName;
        }

        if (null !== $this->quotaNickName) {
            $res['quotaNickName'] = $this->quotaNickName;
        }

        if (null !== $this->status) {
            $res['status'] = $this->status;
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
        if (isset($map['imageType'])) {
            $model->imageType = $map['imageType'];
        }

        if (isset($map['livyConfig'])) {
            $model->livyConfig = $map['livyConfig'];
        }

        if (isset($map['projectName'])) {
            $model->projectName = $map['projectName'];
        }

        if (isset($map['quotaNickName'])) {
            $model->quotaNickName = $map['quotaNickName'];
        }

        if (isset($map['status'])) {
            $model->status = $map['status'];
        }

        return $model;
    }
}
