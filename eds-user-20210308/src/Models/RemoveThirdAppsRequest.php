<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Edsuser\V20210308\Models;

use AlibabaCloud\Dara\Model;

class RemoveThirdAppsRequest extends Model
{
    /**
     * @var string[]
     */
    public $appKeys;

    /**
     * @var string
     */
    public $businessChannel;
    protected $_name = [
        'appKeys' => 'AppKeys',
        'businessChannel' => 'BusinessChannel',
    ];

    public function validate()
    {
        if (\is_array($this->appKeys)) {
            Model::validateArray($this->appKeys);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->appKeys) {
            if (\is_array($this->appKeys)) {
                $res['AppKeys'] = [];
                $n1 = 0;
                foreach ($this->appKeys as $item1) {
                    $res['AppKeys'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->businessChannel) {
            $res['BusinessChannel'] = $this->businessChannel;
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
        if (isset($map['AppKeys'])) {
            if (!empty($map['AppKeys'])) {
                $model->appKeys = [];
                $n1 = 0;
                foreach ($map['AppKeys'] as $item1) {
                    $model->appKeys[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['BusinessChannel'])) {
            $model->businessChannel = $map['BusinessChannel'];
        }

        return $model;
    }
}
