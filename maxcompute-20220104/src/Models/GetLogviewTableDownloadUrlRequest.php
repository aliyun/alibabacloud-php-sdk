<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\MaxCompute\V20220104\Models;

use AlibabaCloud\Dara\Model;

class GetLogviewTableDownloadUrlRequest extends Model
{
    /**
     * @var string
     */
    public $extendParams;

    /**
     * @var bool
     */
    public $useVpcEndpoint;
    protected $_name = [
        'extendParams' => 'extendParams',
        'useVpcEndpoint' => 'useVpcEndpoint',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->extendParams) {
            $res['extendParams'] = $this->extendParams;
        }

        if (null !== $this->useVpcEndpoint) {
            $res['useVpcEndpoint'] = $this->useVpcEndpoint;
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
        if (isset($map['extendParams'])) {
            $model->extendParams = $map['extendParams'];
        }

        if (isset($map['useVpcEndpoint'])) {
            $model->useVpcEndpoint = $map['useVpcEndpoint'];
        }

        return $model;
    }
}
