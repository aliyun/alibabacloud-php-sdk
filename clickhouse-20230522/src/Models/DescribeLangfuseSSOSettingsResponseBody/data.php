<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Clickhouse\V20230522\Models\DescribeLangfuseSSOSettingsResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\DescribeLangfuseSSOSettingsResponseBody\data\ssoConfigs;

class data extends Model
{
    /**
     * @var ssoConfigs[]
     */
    public $ssoConfigs;
    protected $_name = [
        'ssoConfigs' => 'SsoConfigs',
    ];

    public function validate()
    {
        if (\is_array($this->ssoConfigs)) {
            Model::validateArray($this->ssoConfigs);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->ssoConfigs) {
            if (\is_array($this->ssoConfigs)) {
                $res['SsoConfigs'] = [];
                $n1 = 0;
                foreach ($this->ssoConfigs as $item1) {
                    $res['SsoConfigs'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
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
        if (isset($map['SsoConfigs'])) {
            if (!empty($map['SsoConfigs'])) {
                $model->ssoConfigs = [];
                $n1 = 0;
                foreach ($map['SsoConfigs'] as $item1) {
                    $model->ssoConfigs[$n1] = ssoConfigs::fromMap($item1);
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
