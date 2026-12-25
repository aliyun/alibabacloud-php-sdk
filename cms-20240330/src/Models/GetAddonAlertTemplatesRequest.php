<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models;

use AlibabaCloud\Dara\Model;

class GetAddonAlertTemplatesRequest extends Model
{
    /**
     * @var string
     */
    public $addonVersion;

    /**
     * @var string
     */
    public $aliyunLang;

    /**
     * @var string
     */
    public $environmentType;
    protected $_name = [
        'addonVersion' => 'addonVersion',
        'aliyunLang' => 'aliyunLang',
        'environmentType' => 'environmentType',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->addonVersion) {
            $res['addonVersion'] = $this->addonVersion;
        }

        if (null !== $this->aliyunLang) {
            $res['aliyunLang'] = $this->aliyunLang;
        }

        if (null !== $this->environmentType) {
            $res['environmentType'] = $this->environmentType;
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
        if (isset($map['addonVersion'])) {
            $model->addonVersion = $map['addonVersion'];
        }

        if (isset($map['aliyunLang'])) {
            $model->aliyunLang = $map['aliyunLang'];
        }

        if (isset($map['environmentType'])) {
            $model->environmentType = $map['environmentType'];
        }

        return $model;
    }
}
