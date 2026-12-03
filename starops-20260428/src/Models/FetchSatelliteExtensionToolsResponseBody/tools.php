<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\STAROps\V20260428\Models\FetchSatelliteExtensionToolsResponseBody;

use AlibabaCloud\Dara\Model;

class tools extends Model
{
    /**
     * @var string
     */
    public $name;

    /**
     * @var string
     */
    public $toolJson;
    protected $_name = [
        'name' => 'name',
        'toolJson' => 'toolJson',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->name) {
            $res['name'] = $this->name;
        }

        if (null !== $this->toolJson) {
            $res['toolJson'] = $this->toolJson;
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
        if (isset($map['name'])) {
            $model->name = $map['name'];
        }

        if (isset($map['toolJson'])) {
            $model->toolJson = $map['toolJson'];
        }

        return $model;
    }
}
