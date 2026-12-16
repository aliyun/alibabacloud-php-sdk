<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sas\V20181203\Models;

use AlibabaCloud\Dara\Model;

class ListPluginSupportKernelStatusRequest extends Model
{
    /**
     * @var string
     */
    public $kernel;

    /**
     * @var string
     */
    public $os;
    protected $_name = [
        'kernel' => 'Kernel',
        'os' => 'Os',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->kernel) {
            $res['Kernel'] = $this->kernel;
        }

        if (null !== $this->os) {
            $res['Os'] = $this->os;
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
        if (isset($map['Kernel'])) {
            $model->kernel = $map['Kernel'];
        }

        if (isset($map['Os'])) {
            $model->os = $map['Os'];
        }

        return $model;
    }
}
