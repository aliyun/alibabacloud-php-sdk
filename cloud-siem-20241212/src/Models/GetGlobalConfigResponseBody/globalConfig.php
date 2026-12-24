<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cloudsiem\V20241212\Models\GetGlobalConfigResponseBody;

use AlibabaCloud\Dara\Model;

class globalConfig extends Model
{
    /**
     * @var string
     */
    public $globalConfigName;

    /**
     * @var string
     */
    public $globalConfigValue;
    protected $_name = [
        'globalConfigName' => 'GlobalConfigName',
        'globalConfigValue' => 'GlobalConfigValue',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->globalConfigName) {
            $res['GlobalConfigName'] = $this->globalConfigName;
        }

        if (null !== $this->globalConfigValue) {
            $res['GlobalConfigValue'] = $this->globalConfigValue;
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
        if (isset($map['GlobalConfigName'])) {
            $model->globalConfigName = $map['GlobalConfigName'];
        }

        if (isset($map['GlobalConfigValue'])) {
            $model->globalConfigValue = $map['GlobalConfigValue'];
        }

        return $model;
    }
}
