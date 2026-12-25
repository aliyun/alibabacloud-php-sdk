<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dmsdg\V20230914\Models;

use AlibabaCloud\Dara\Model;

class DownloadGatewayProgramRequest extends Model
{
    /**
     * @var string
     */
    public $dgVersion;

    /**
     * @var string
     */
    public $userOS;
    protected $_name = [
        'dgVersion' => 'DgVersion',
        'userOS' => 'UserOS',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->dgVersion) {
            $res['DgVersion'] = $this->dgVersion;
        }

        if (null !== $this->userOS) {
            $res['UserOS'] = $this->userOS;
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
        if (isset($map['DgVersion'])) {
            $model->dgVersion = $map['DgVersion'];
        }

        if (isset($map['UserOS'])) {
            $model->userOS = $map['UserOS'];
        }

        return $model;
    }
}
